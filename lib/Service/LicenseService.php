<?php

declare(strict_types=1);

namespace OCA\CareCheck\Service;

use OCA\CareCheck\Config\InstanceId;
use OCA\CareCheck\Config\VendorPublicKey;
use OCA\CareCheck\Db\LicenseState;
use OCA\CareCheck\Db\LicenseStateMapper;
use OCA\CareCheck\Exception\ApiException;
use OCA\CareCheck\License\Cck2Codec;
use OCA\CareCheck\License\LicenseFingerprint;
use OCA\CareCheck\Support\LockGuard;
use OCP\AppFramework\Utility\ITimeFactory;
use OCP\L10N\IFactory;
use OCP\Lock\ILockingProvider;
use OCP\Lock\LockedException;
use Psr\Log\LoggerInterface;

/**
 * CCK2 org license. The WEB app is never gated — licensing gates the paid
 * companion surface only (mobile seats + NH-09 station devices), per the
 * product model. applyLicenseKey is atomic under a named lock.
 */
class LicenseService
{
	private const APPLY_LOCK = 'carecheck/license_apply';
	private string $lastApplyError = '';

	public function __construct(
		private readonly LicenseStateMapper $licenseStateMapper,
		private readonly ITimeFactory $timeFactory,
		private readonly LoggerInterface $logger,
		private readonly InstanceId $instanceId,
		private readonly ILockingProvider $locking,
		private readonly ?IFactory $l10nFactory = null,
	) {
	}

	private function t(string $msgid): string
	{
		return ($this->l10nFactory ?? \OCP\Server::get(IFactory::class))->get('carecheck')->t($msgid);
	}

	public function getLastApplyErrorCode(): string
	{
		return $this->lastApplyError;
	}

	public function applyLicenseKey(string $wireKey): bool
	{
		$this->lastApplyError = '';
		$error = Cck2Codec::classifyApplyError($wireKey);
		if ($error !== '') {
			$this->lastApplyError = $error;
			$this->logger->warning('CCK2 license apply rejected', ['code' => $error]);
			return false;
		}
		$parsed = Cck2Codec::parseAndVerify($wireKey);
		if ($parsed === null) {
			$this->lastApplyError = Cck2Codec::ERROR_INVALID_FORMAT;
			return false;
		}
		$payload = $parsed['payload'];
		$fingerprint = LicenseFingerprint::fromWireParts($parsed['payloadB64'], $parsed['signatureB64']);
		$now = $this->timeFactory->getDateTime();

		$state = new LicenseState();
		$state->setCustomerId((string)$payload['customerId']);
		$state->setValidUntil(new \DateTime((string)$payload['validUntil']));
		$state->setMobileSeats((int)$payload['mobileSeats']);
		$state->setStations((int)$payload['stations']);
		$state->setBundle(!empty($payload['bundle']) ? 1 : 0);
		$state->setKeyAppliedAt($now);
		$state->setPayloadB64($parsed['payloadB64']);
		$state->setSignatureB64($parsed['signatureB64']);
		$state->setLicenseFingerprint($fingerprint);
		$state->setBoundInstanceId($this->instanceId->get());

		try {
			LockGuard::run($this->locking, self::APPLY_LOCK, fn () => $this->licenseStateMapper->upsert($state));
		} catch (LockedException) {
			$this->lastApplyError = 'license_busy';
			$this->logger->warning('CCK2 license apply busy');
			return false;
		}
		$this->logger->info('CCK2 license applied', ['customerId' => $payload['customerId']]);
		return true;
	}

	public function clearLicense(): void
	{
		try {
			LockGuard::run($this->locking, self::APPLY_LOCK, function (): void {
				$this->licenseStateMapper->deleteAll();
				$this->logger->info('CCK2 license cleared');
			});
		} catch (LockedException) {
			throw new ApiException('LICENSE_BUSY', $this->t('License update in progress.'), [], 409);
		}
	}

	private function isLicenseValid(LicenseState $state): bool
	{
		$until = $state->getValidUntil();
		if ($until === null) {
			return false;
		}
		$today = new \DateTime('today');
		return $until >= $today;
	}

	/** Tamper check: stored payload bytes must re-hash to the stored fingerprint. */
	private function isStateCryptographicallyValid(LicenseState $state): bool
	{
		$payloadB64 = (string)$state->getPayloadB64();
		$sigB64 = (string)$state->getSignatureB64();
		if ($payloadB64 === '' || $sigB64 === '') {
			return false;
		}
		$expected = LicenseFingerprint::fromWireParts($payloadB64, $sigB64);
		if (!hash_equals($expected, (string)$state->getLicenseFingerprint())) {
			return false;
		}
		// Re-verify the signature over the stored payload — a forged row with a
		// recomputed fingerprint still fails Ed25519.
		$payloadBytes = VendorPublicKey::base64urlDecode($payloadB64);
		$sig = VendorPublicKey::base64urlDecode($sigB64);
		if ($payloadBytes === false || $sig === false || strlen($sig) !== SODIUM_CRYPTO_SIGN_BYTES) {
			return false;
		}
		return sodium_crypto_sign_verify_detached($sig, $payloadBytes, VendorPublicKey::bytes());
	}

	private function isBoundToThisInstance(LicenseState $state): bool
	{
		return hash_equals((string)$state->getBoundInstanceId(), $this->instanceId->get());
	}

	private function getCurrentStateIfFullyValid(): ?LicenseState
	{
		$state = $this->licenseStateMapper->findCurrent();
		if ($state === null) {
			return null;
		}
		if (!$this->isLicenseValid($state) || !$this->isStateCryptographicallyValid($state) || !$this->isBoundToThisInstance($state)) {
			return null;
		}
		return $state;
	}

	public function isMobilePlanActive(): bool
	{
		$state = $this->getCurrentStateIfFullyValid();
		return $state !== null && (int)$state->getMobileSeats() > 0;
	}

	public function isStationPlanActive(): bool
	{
		$state = $this->getCurrentStateIfFullyValid();
		return $state !== null && (int)$state->getStations() > 0;
	}

	public function getMobileSeatLimit(): int
	{
		$state = $this->getCurrentStateIfFullyValid();
		return $state === null ? 0 : max(0, (int)$state->getMobileSeats());
	}

	public function getStationLimit(): int
	{
		$state = $this->getCurrentStateIfFullyValid();
		return $state === null ? 0 : max(0, (int)$state->getStations());
	}

	public function hasStoredLicense(): bool
	{
		return $this->licenseStateMapper->findCurrent() !== null;
	}

	/** @return array<string,mixed>|null admin-facing summary (never blocks web access) */
	public function getLicenseSummary(): ?array
	{
		$state = $this->licenseStateMapper->findCurrent();
		if ($state === null) {
			return null;
		}
		$dateValid = $this->isLicenseValid($state);
		$cryptoValid = $this->isStateCryptographicallyValid($state);
		$instanceValid = $this->isBoundToThisInstance($state);
		return [
			'customerId' => $state->getCustomerId(),
			'validUntil' => $state->getValidUntil()?->format('Y-m-d'),
			'mobileSeats' => (int)$state->getMobileSeats(),
			'stations' => (int)$state->getStations(),
			'bundle' => (int)$state->getBundle() === 1,
			'active' => $dateValid && $cryptoValid && $instanceValid,
			'dateValid' => $dateValid,
			'cryptographicallyValid' => $cryptoValid,
			'instanceValid' => $instanceValid,
			'keyAppliedAt' => $state->getKeyAppliedAt()?->format('c'),
		];
	}

	/** Companion-facing state (never admin detail like bound instance id). */
	public function companionBlock(int $seatsUsed): array
	{
		$state = $this->getCurrentStateIfFullyValid();
		$total = $state !== null ? (int)$state->getMobileSeats() : 0;
		return [
			'active' => $state !== null,
			'mobileSeats' => $total,
			'seatsUsed' => $seatsUsed,
			'validUntil' => $state !== null ? $state->getValidUntil()?->format('Y-m-d') : null,
		];
	}

	/**
	 * Companion gate: a paired/logged-in device needs an active plan AND an
	 * unclaimed mobile seat. Seat count is enforced at redemption —
	 * over-limit pair rows must never brick already-paired devices
	 * (self-DoS via spare member rows).
	 */
	public function requireMobileLicense(): void
	{
		if (!$this->isMobilePlanActive()) {
			throw new ApiException('LICENSE_REQUIRED', $this->t('A CareCheck mobile license is required for the companion app.'), [], 402);
		}
	}
}
