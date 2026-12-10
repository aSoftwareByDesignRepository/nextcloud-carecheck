<?php

declare(strict_types=1);

namespace OCA\CareCheck\Controller;

use OCA\CareCheck\AppInfo\Application;
use OCA\CareCheck\Exception\ApiException;
use OCA\CareCheck\Service\AclService;
use OCA\CareCheck\Service\ShareService;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http;
use OCP\AppFramework\Http\Attribute\AnonRateLimit;
use OCP\AppFramework\Http\Attribute\NoAdminRequired;
use OCP\AppFramework\Http\Attribute\NoCSRFRequired;
use OCP\AppFramework\Http\Attribute\PublicPage;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\IRequest;
use OCP\Util;

class PageController extends Controller
{
	public function __construct(IRequest $request, private AclService $acl, private ShareService $shares,
		private \OCA\CareCheck\Service\InvoiceDraftPushService $invoiceDraftPush,
		private \OCA\CareCheck\ConfigTransfer\TransferReceiptStore $transferReceipts,
		private \OCP\IGroupManager $groupManager,
		private \OCA\CareCheck\Service\LicenseService $license)
	{
		parent::__construct(Application::APP_ID, $request);
	}

	#[NoAdminRequired]
	#[NoCSRFRequired]
	public function index(): TemplateResponse
	{
		try {
			$this->acl->assertAppAccess();
		} catch (ApiException) {
			// Restricted mode: the app behaves as absent for unlisted users —
			// a real missing app renders core 404, and a 403 would leak
			// "installed but you are excluded" (uniform-not-found rule).
			$r = new TemplateResponse('core', '404', [], 'guest');
			$r->setStatus(Http::STATUS_NOT_FOUND);
			return $r;
		}
		Util::addTranslations(Application::APP_ID);
		\OCP\Util::addScript(Application::APP_ID, 'common/app-feedback');
		\OCP\Util::addScript(Application::APP_ID, 'common/mobile-nav');
		\OCP\Util::addScript(Application::APP_ID, 'common/field-errors');
		\OCP\Util::addStyle(Application::APP_ID, 'common/field-errors');
		Util::addScript(Application::APP_ID, 'common/view-components');
		Util::addStyle(Application::APP_ID, 'common/view-components');
		Util::addScript(Application::APP_ID, 'qr');
		Util::addScript(Application::APP_ID, 'carecheck-main');
		Util::addScript(Application::APP_ID, 'common/file-drop');
		Util::addStyle(Application::APP_ID, 'common/file-drop');
		Util::addScript(Application::APP_ID, 'common/license-page');
		Util::addStyle(Application::APP_ID, 'common/license-page');
		Util::addStyle(Application::APP_ID, 'common/tokens');
		Util::addStyle(Application::APP_ID, 'app');
		// Config & data transfer — the section body is rendered into the SPA
		// settings shell for app admins (main.php gates the include); the
		// synced js/transfer.js inits on DOMContentLoaded and no-ops without it.
		Util::addStyle(Application::APP_ID, 'common/transfer');
		Util::addScript(Application::APP_ID, 'transfer-bridge');
		Util::addScript(Application::APP_ID, 'transfer');
		$uid = $this->acl->currentUid();
		return new TemplateResponse(Application::APP_ID, 'main', [
			'isAppAdmin' => $this->acl->isAppAdmin($uid),
			'isSystemAdmin' => $uid !== null && $this->groupManager->isAdmin($uid),
			'transferLastReceipt' => $this->transferReceipts->lastReceipt(),
			'isZentrale' => $this->acl->isZentrale($uid),
			'isBuchhaltung' => $this->acl->isBuchhaltung($uid),
			'invoicePushAvailable' => $this->invoiceDraftPush->available(),
			'licenseSummary' => $this->license->getLicenseSummary(),
		]);
	}

	/**
	 * NH-05 — public Angehörigen share view. Minimal projection (name
	 * fragment + next/last visit) — a bearer-token page, IP-throttled via
	 * AnonRateLimit (PublicPage alone does NOT throttle).
	 * Unknown/revoked/expired tokens render the same 'not found' page.
	 */
	#[PublicPage]
	#[NoCSRFRequired]
	#[NoAdminRequired]
	#[AnonRateLimit(limit: 20, period: 300)]
	public function shareView(string $token): TemplateResponse
	{
		$params = ['ok' => false];
		try {
			if (preg_match('/^[0-9a-f]{48}$/', $token) === 1) {
				$params = ['ok' => true] + $this->shares->view($token);
			}
		} catch (\Throwable $e) {
			// must not throw: a public bearer page renders the uniform 'not
			// found' view for unknown/revoked tokens AND backend failures —
			// a 500 or distinct error branch would be an existence oracle.
			\OCP\Server::get(\Psr\Log\LoggerInterface::class)->warning('share view failed: ' . $e->getMessage(), ['app' => 'carecheck']);
		}
		Util::addStyle(Application::APP_ID, 'common/tokens');
		Util::addStyle(Application::APP_ID, 'app');
		$r = new TemplateResponse(Application::APP_ID, 'share', $params, 'guest');
		if (!$params['ok']) {
			$r->setStatus(Http::STATUS_NOT_FOUND);
		}
		return $r;
	}
}
