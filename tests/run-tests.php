<?php
/**
 * Lightweight CLI unit tests for Starlight Notices.
 * Run with: php tests/run-tests.php
 */

require_once __DIR__ . '/wp-stubs.php';
require_once __DIR__ . '/../starlight-notices.php';

$passed = 0;
$failed = 0;

function sln_assert( $condition, $label ) {
	global $passed, $failed;
	if ( $condition ) {
		$passed++;
	} else {
		$failed++;
		fwrite( STDERR, "[FAIL] {$label}\n" );
	}
}

// 1. Settings defaults.
$settings = sln_get_settings();
sln_assert( is_array( $settings ) && ! empty( $settings ), 'sln_get_settings returns default array' );

// 2. GitHub updater & standardized plugin row meta.
set_site_transient(
	SLN_Updater::TRANSIENT_KEY,
	array(
		'tag_name'     => 'v9.9.9',
		'version'      => '9.9.9',
		'name'         => 'v9.9.9',
		'body'         => 'Test release notes',
		'download_url' => 'https://github.com/remarkablepc/Starlight-Notices/releases/download/v9.9.9/starlight-notices.zip',
		'published_at' => '2026-12-20',
		'html_url'     => 'https://github.com/remarkablepc/Starlight-Notices/releases/tag/v9.9.9',
	)
);
$updater = SLN_Updater::instance();
$avail   = $updater->is_update_available();
sln_assert( is_array( $avail ) && '9.9.9' === $avail['version'], 'SLN_Updater detects newer GitHub release' );
$tr = $updater->filter_update_plugins( new stdClass() );
sln_assert( isset( $tr->response[ plugin_basename( SLN_PLUGIN_FILE ) ] ), 'SLN_Updater injects update transient response' );
$api = $updater->filter_plugins_api( false, 'plugin_information', (object) array( 'slug' => 'starlight-notices' ) );
sln_assert( is_object( $api ) && '9.9.9' === $api->version, 'SLN_Updater serves plugins_api details' );

$row_meta = sln_add_plugin_row_meta( array(), plugin_basename( SLN_PLUGIN_FILE ) );
$joined   = implode( ' ', $row_meta );
sln_assert( false !== strpos( $joined, 'Sponsor on GitHub' ) && false !== strpos( $joined, 'utm_source=starlight-notices' ), 'Row meta includes Sponsor on GitHub link' );
sln_assert( false !== strpos( $joined, 'Donate via PayPal / Venmo' ), 'Row meta includes PayPal/Venmo donate link' );
sln_assert( false === strpos( $joined, 'v9.9.9 Available' ) && false === strpos( $joined, 'View Notes' ), 'Row meta omits redundant inline update pill' );
sln_assert( false === strpos( $joined, 'Check for updates' ), 'Row meta hides Check for updates when an update is available' );

set_site_transient( SLN_Updater::TRANSIENT_KEY, 'no_update' );
$row_meta_current = sln_add_plugin_row_meta( array(), plugin_basename( SLN_PLUGIN_FILE ) );
sln_assert( false !== strpos( implode( ' ', $row_meta_current ), 'Check for updates' ), 'Row meta shows Check for updates when up to date' );
delete_site_transient( SLN_Updater::TRANSIENT_KEY );

// 3. Settings quick-action link.
$action_links = sln_add_plugin_action_links( array( '<a href="#">Deactivate</a>' ) );
sln_assert( false !== strpos( $action_links[0] ?? '', 'admin.php?page=starlight-notices-settings' ) && false !== strpos( $action_links[0] ?? '', 'Settings' ), 'Action links prepend Settings link' );

if ( $failed > 0 ) {
	fwrite( STDERR, "Tests failed: {$failed} failed, {$passed} passed.\n" );
	exit( 1 );
}

echo "[PASS] Starlight Notices unit tests passed ({$passed} assertions)\n";
exit( 0 );
