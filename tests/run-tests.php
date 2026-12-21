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

// 4. Visibility & scheduling date window logic.
$GLOBALS['sln_test_today'] = '2026-12-20';
sln_assert( false === sln_is_notice_visible( array( 'active' => 0 ) ), 'Inactive notice is hidden' );
sln_assert( true === sln_is_notice_visible( array( 'active' => 1, 'start_date' => '2026-12-01', 'end_date' => '2026-12-31' ) ), 'Active notice inside date window is visible' );
sln_assert( false === sln_is_notice_visible( array( 'active' => 1, 'start_date' => '2026-12-25' ) ), 'Future-scheduled notice is hidden before start_date' );
sln_assert( false === sln_is_notice_visible( array( 'active' => 1, 'end_date' => '2026-12-19' ) ), 'Expired notice is hidden after end_date' );

// 5. Severity color palettes & global theme inheritance.
$GLOBALS['sln_test_options'][ SLN_SETTINGS_KEY ] = array( 'theme' => 'info', 'default_device' => 'all' );
$global_c = sln_severity_colors( 'global' );
$info_c   = sln_severity_colors( 'info' );
sln_assert( $global_c['bg'] === $info_c['bg'] && '#15803d' === $global_c['bg'], 'global severity inherits configured theme palette' );
sln_assert( '#000000' === sln_severity_colors( 'high_contrast' )['bg'], 'high_contrast palette uses black background' );
sln_assert( '#b45309' === sln_severity_colors( 'warning' )['bg'], 'warning palette uses amber background' );
sln_assert( '#991b1b' === sln_severity_colors( 'urgent' )['bg'], 'urgent palette uses red background' );

// 6. Notice rendering (persistent star, dismiss button, countdown, CTA styles, device classes, XSS stripping).
$std_html = sln_render_notice_box(
	array(
		'id'               => 'n1',
		'message'          => 'Hello <script>alert(1)</script>World',
		'severity'         => 'warning',
		'featured'         => 0,
		'device'           => 'desktop',
		'countdown_target' => '2026-12-31T23:59',
		'countdown_label'  => 'Ends in',
		'cta_url'          => 'https://example.com/go',
		'cta_label'        => 'Read <More>',
		'cta_style'        => 'outline',
		'cta_new_tab'      => 1,
	),
	'sln-topbar'
);
sln_assert( false !== strpos( $std_html, 'sln-close' ) && false !== strpos( $std_html, 'data-sln-persistent="0"' ), 'Standard notice includes dismiss button and persistent=0' );
sln_assert( false !== strpos( $std_html, 'sln-dev-desktop' ), 'Desktop-only device class applied' );
sln_assert( false !== strpos( $std_html, 'sln-countdown' ) && false !== strpos( $std_html, 'data-target="2026-12-31T23:59"' ), 'Countdown markup rendered with target' );
sln_assert( false !== strpos( $std_html, 'sln-cta-outline' ) && false !== strpos( $std_html, 'Read &lt;More&gt;' ) && false !== strpos( $std_html, 'target="_blank"' ), 'CTA outline link escapes label and respects new tab' );
sln_assert( false === strpos( $std_html, '<script>' ), 'Notice message strips script tags' );

$star_html = sln_render_notice_box(
	array( 'id' => 'n2', 'message' => 'Urgent Closure', 'featured' => 1, 'device' => 'mobile', 'cta_url' => 'https://example.com', 'cta_style' => 'solid' ),
	'sln-bottombar'
);
sln_assert( false === strpos( $star_html, 'sln-close' ) && false !== strpos( $star_html, 'data-sln-persistent="1"' ), 'Featured/starred notice omits dismiss button and sets persistent=1' );
sln_assert( false !== strpos( $star_html, 'sln-dev-mobile' ), 'Mobile-only device class applied' );

// 7. [starlight_notice] shortcode filtering (placement, id, starred/featured, expired).
$sc_cb = $GLOBALS['sln_test_shortcodes']['starlight_notice'] ?? null;
sln_assert( is_callable( $sc_cb ), 'starlight_notice shortcode is registered' );
$GLOBALS['sln_test_options'][ SLN_OPTION_KEY ] = array(
	array( 'id' => 'sc_one', 'active' => 1, 'placement' => 'shortcode', 'message' => 'Inline Notice', 'featured' => 0 ),
	array( 'id' => 'top_star', 'active' => 1, 'placement' => 'topbar', 'message' => 'Starred Topbar', 'featured' => 1 ),
	array( 'id' => 'expired_star', 'active' => 1, 'placement' => 'shortcode', 'message' => 'Old Notice', 'featured' => 1, 'end_date' => '2026-01-01' ),
);
$sc_default = $sc_cb( array() );
sln_assert( false !== strpos( $sc_default, 'Inline Notice' ) && false === strpos( $sc_default, 'Starred Topbar' ) && false === strpos( $sc_default, 'Old Notice' ), 'Default shortcode shows only visible shortcode-placement notices' );
$sc_by_id = $sc_cb( array( 'id' => 'top_star' ) );
sln_assert( false !== strpos( $sc_by_id, 'Starred Topbar' ) && false === strpos( $sc_by_id, 'Inline Notice' ), 'Shortcode id filter targets specific notice regardless of placement' );
$sc_starred = $sc_cb( array( 'starred' => 'true' ) );
sln_assert( false !== strpos( $sc_starred, 'Starred Topbar' ) && false === strpos( $sc_starred, 'Inline Notice' ) && false === strpos( $sc_starred, 'Old Notice' ), 'Shortcode starred=true shows only visible featured notices' );

if ( $failed > 0 ) {
	fwrite( STDERR, "Tests failed: {$failed} failed, {$passed} passed.\n" );
	exit( 1 );
}

echo "[PASS] Starlight Notices unit tests passed ({$passed} assertions)\n";
exit( 0 );
