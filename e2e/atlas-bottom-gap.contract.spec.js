// ATLAS_SHELL_BOTTOM_GAP_CONTRACT: shell bottom padding must survive
// overflowing content (shell_wrapper_shrink_bottom_gap).
import { test } from '@playwright/test';
import helper from '../../_shared/e2e/atlas-bottom-gap-contract.js';

const { atlasShellBottomGapBody, atlasFormLogin } = helper;

test('ATLAS_SHELL_BOTTOM_GAP_CONTRACT', atlasShellBottomGapBody({
	test,
	appId: 'carecheck',
	basePath: '/index.php/apps/carecheck',
	main: '#cck-main-content',
	login: (page) => atlasFormLogin(page),
}));
