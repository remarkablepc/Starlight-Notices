<?php
/**
 * Plugin Name: Starlight Notices
 * Plugin URI:  https://github.com/remarkablepc/Starlight-Notices
 * Update URI:  https://github.com/remarkablepc/Starlight-Notices
 * Description: Lightweight multi-zone announcement & notice bar plugin (Top Bar, Below Header, Bottom Bar, Slide-Ins & [starlight_notice]) with countdowns, device visibility, style presets, and starred persistent notices.
 * Version:     2.8.2
 * Author:      RemarkablePC
 * Author URI:  https://remarkablepc.com/
 * License:     GPL-2.0-or-later
 * Text Domain: starlight-notices
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SLN_VERSION', '2.8.2');
define('SLN_PLUGIN_FILE', __FILE__);
define('SLN_OPTION_KEY', 'starlight_notices_items');
define('SLN_SETTINGS_KEY', 'starlight_notices_settings');

function sln_get_settings() {
    $s = get_option(SLN_SETTINGS_KEY, array());
    if (!is_array($s)) $s = array();
    if (!isset($s['theme']))          $s['theme'] = 'urgent';
    if (!isset($s['default_device'])) $s['default_device'] = 'all';
    if (!isset($s['border_radius']))  $s['border_radius'] = '8px';
    if (!isset($s['custom_css']))     $s['custom_css'] = '';
    return $s;
}

function sln_style_options() {
    return array(
        'global'        => 'Global Theme (Default)',
        'urgent'        => 'Urgent Red',
        'info'          => 'Success Green',
        'warning'       => 'Warning Amber',
        'ocean'         => 'Ocean Blue',
        'slate'         => 'Slate Dark',
        'light'         => 'Clean Light',
        'high_contrast' => 'High Contrast',
    );
}

function sln_location_options() {
    return array(
        'topbar'        => 'Top Bar',
        'below_header'  => 'Below Header',
        'bottombar'     => 'Bottom Bar',
        'slidein_right' => 'Slide-In Right',
        'slidein_left'  => 'Slide-In Left',
        'shortcode'     => 'Shortcode',
    );
}

register_activation_hook(__FILE__, function () {
    $items = get_option(SLN_OPTION_KEY, null);
    if ($items === null) {
        update_option(SLN_OPTION_KEY, array(
            array(
                'id'               => 'urgent-meetings',
                'title'            => 'Public Hearings & Meetings Alert',
                'message'          => 'URGENT UPDATE: Stay informed on upcoming public hearings, comment deadlines, and community meetings.',
                'cta_label'        => 'View Calendar →',
                'cta_url'          => home_url('/what-we-do/events/'),
                'cta_style'        => 'solid',
                'cta_new_tab'      => 0,
                'placement'        => 'topbar',
                'severity'         => 'urgent',
                'device'           => 'global',
                'start_date'       => '',
                'end_date'         => '',
                'countdown_label'  => '',
                'countdown_target' => '',
                'active'           => 1,
                'featured'         => 1,
            ),
        ));
    }
});

function sln_get_notices() {
    $items = get_option(SLN_OPTION_KEY, array());
    return is_array($items) ? $items : array();
}

function sln_is_notice_visible($notice) {
    if (empty($notice['active'])) return false;
    $now = current_time('Y-m-d');
    if (!empty($notice['start_date']) && $now < $notice['start_date']) return false;
    if (!empty($notice['end_date']) && $now > $notice['end_date']) return false;
    return true;
}

function sln_severity_colors($style) {
    $s = sln_get_settings();
    if ($style === 'global' || $style === '' || $style === 'match') {
        $style = $s['theme'] ?? 'urgent';
        if ($style === 'match') $style = 'urgent';
    }
    switch ($style) {
        case 'info':
            return array('bg' => '#15803d', 'text' => '#ffffff', 'accent' => '#bbf7d0', 'btn_bg' => '#ffffff', 'btn_text' => '#0f3d2e');
        case 'warning':
            return array('bg' => '#b45309', 'text' => '#ffffff', 'accent' => '#fef08a', 'btn_bg' => '#ffffff', 'btn_text' => '#78350f');
        case 'ocean':
            return array('bg' => '#0369a1', 'text' => '#ffffff', 'accent' => '#bae6fd', 'btn_bg' => '#ffffff', 'btn_text' => '#0c4a6e');
        case 'slate':
        case 'dark':
            return array('bg' => '#0f172a', 'text' => '#f8fafc', 'accent' => '#38bdf8', 'btn_bg' => '#38bdf8', 'btn_text' => '#0f172a');
        case 'light':
            return array('bg' => '#f8fafc', 'text' => '#0f3d2e', 'accent' => '#15803d', 'btn_bg' => '#15803d', 'btn_text' => '#ffffff');
        case 'high_contrast':
            return array('bg' => '#000000', 'text' => '#ffffff', 'accent' => '#facc15', 'btn_bg' => '#facc15', 'btn_text' => '#000000');
        case 'urgent':
        default:
            return array('bg' => '#991b1b', 'text' => '#ffffff', 'accent' => '#fde047', 'btn_bg' => '#fde047', 'btn_text' => '#7f1d1d');
    }
}

function sln_output_css() {
    $s = sln_get_settings();
    ?>
    <style id="starlight-notices-css">
      .sln-topbar { position: fixed; top: 0; left: 0; width: 100%; padding: 10px 44px 10px 20px; text-align: center; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 0.95rem; font-weight: 600; z-index: 100001; box-sizing: border-box; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15); }
      html.sln-has-topbar #main-header { top: calc(var(--sln-admin-h, 0px) + var(--sln-top-h, 42px)) !important; }
      html.sln-has-topbar #page-container { padding-top: calc(var(--sln-header-h, 80px) + var(--sln-top-h, 42px)) !important; }
      .sln-below-header { width: 100%; padding: 11px 44px 11px 20px; text-align: center; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 0.95rem; font-weight: 600; position: relative; z-index: 50; box-sizing: border-box; }
      .sln-bottombar { position: fixed; bottom: 0; left: 0; width: 100%; padding: 11px 44px 11px 20px; text-align: center; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 0.95rem; font-weight: 600; z-index: 100000; box-sizing: border-box; box-shadow: 0 -2px 12px rgba(0, 0, 0, 0.18); }
      .sln-slidein-right, .sln-slidein-left { position: fixed; bottom: 20px; max-width: 370px; padding: 18px 36px 18px 20px; border-radius: 10px; box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25); z-index: 100000; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 0.95rem; line-height: 1.5; }
      .sln-slidein-right { right: 20px; }
      .sln-slidein-left  { left: 20px; }
      .sln-slidein-right .sln-close, .sln-slidein-left .sln-close { top: 14px; transform: none; }
      .sln-inline { padding: 16px 22px; border-radius: <?php echo esc_attr($s['border_radius'] ?: '8px'); ?>; margin: 12px 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 1rem; font-weight: 600; position: relative; }
      .sln-close { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: transparent; border: 0; color: inherit; font-size: 1.25rem; line-height: 1; cursor: pointer; opacity: 0.85; }
      .sln-countdown { display: inline-block; background: rgba(0, 0, 0, 0.28); padding: 3px 10px; border-radius: 999px; font-size: 0.85rem; font-weight: 700; margin: 0 8px; letter-spacing: 0.02em; }
      .sln-cta { display: inline-block; margin-left: 10px; font-weight: 700; text-decoration: none; vertical-align: middle; }
      .sln-cta-link { text-decoration: underline !important; }
      .sln-cta-solid { padding: 5px 14px; border-radius: 999px; font-size: 0.88rem; }
      .sln-cta-outline { padding: 4px 13px; border-radius: 999px; font-size: 0.88rem; border: 2px solid currentColor; background: transparent !important; }
      @media (max-width: 767px) { .sln-dev-desktop { display: none !important; } }
      @media (min-width: 768px) { .sln-dev-mobile  { display: none !important; } }
      <?php if (!empty($s['custom_css'])) echo wp_strip_all_tags($s['custom_css']); ?>
    </style>
    <?php
}
add_action('admin_head', function () {
    if (isset($_GET['page']) && $_GET['page'] === 'starlight-notices-settings') {
        sln_output_css();
    }
});

function sln_is_page_builder_request() {
    $keys = array('et_fb', 'et_bfb', 'et_tb', 'et_pb_preview', 'elementor-preview', 'fl_builder', 'bricks');
    foreach ($keys as $k) {
        if (isset($_GET[$k])) return true;
    }
    if (function_exists('et_core_is_fb_enabled') && et_core_is_fb_enabled()) return true;
    if (function_exists('et_fb_is_enabled') && et_fb_is_enabled()) return true;
    return false;
}

add_action('wp_head', function () {
    if (sln_is_page_builder_request()) return;
    sln_output_css();
    ?>
    <script>
      function slnSyncHeaderOffset() {
        var adminBar = document.getElementById('wpadminbar');
        var adminH = adminBar ? adminBar.offsetHeight : 0;
        var topBars = Array.prototype.slice.call(document.querySelectorAll('.sln-topbar')).filter(function (el) {
          return el.style.display !== 'none' && window.getComputedStyle(el).display !== 'none';
        });
        var totalH = 0;
        topBars.forEach(function (bar) { bar.style.top = (adminH + totalH) + 'px'; totalH += bar.offsetHeight; });
        var root = document.documentElement;
        var mainHeader = document.getElementById('main-header');
        var headerH = mainHeader ? mainHeader.offsetHeight : 80;
        if (totalH > 0) {
          root.classList.add('sln-has-topbar');
          root.style.setProperty('--sln-admin-h', adminH + 'px');
          root.style.setProperty('--sln-top-h', totalH + 'px');
          root.style.setProperty('--sln-header-h', headerH + 'px');
        } else {
          root.classList.remove('sln-has-topbar');
          root.style.removeProperty('--sln-top-h');
        }
      }
      function slnDismiss(id, el) {
        try { sessionStorage.setItem('sln_dismissed_' + id, '1'); } catch(e) {}
        var box = el.closest('[data-sln-id]');
        if (box) box.style.display = 'none';
        slnSyncHeaderOffset();
      }
      function slnTickCountdowns() {
        var now = Date.now();
        document.querySelectorAll('.sln-countdown[data-target]').forEach(function (el) {
          var targetMs = Date.parse(el.getAttribute('data-target'));
          var label = el.getAttribute('data-label') || '';
          if (isNaN(targetMs)) return;
          var diff = Math.max(0, Math.floor((targetMs - now) / 1000));
          if (diff <= 0) { el.textContent = label ? (label + ' Now') : 'Now'; return; }
          var d = Math.floor(diff / 86400), h = Math.floor((diff % 86400) / 3600), m = Math.floor((diff % 3600) / 60), s = diff % 60;
          var parts = [];
          if (d > 0) parts.push(d + 'd');
          parts.push(h + 'h', m + 'm', s + 's');
          el.textContent = (label ? label + ' ' : '') + parts.join(' ');
        });
      }
      document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-sln-id]').forEach(function (el) {
          if (el.getAttribute('data-sln-persistent') === '1') return;
          var id = el.getAttribute('data-sln-id');
          try { if (sessionStorage.getItem('sln_dismissed_' + id) === '1') el.style.display = 'none'; } catch(e) {}
        });
        slnSyncHeaderOffset();
        setTimeout(slnSyncHeaderOffset, 150);
        setTimeout(slnSyncHeaderOffset, 600);
        slnTickCountdowns();
        setInterval(slnTickCountdowns, 1000);
      });
      window.addEventListener('load', slnSyncHeaderOffset);
      window.addEventListener('resize', slnSyncHeaderOffset);
    </script>
    <?php
});

function sln_render_notice_box($notice, $class) {
    $c = sln_severity_colors($notice['severity'] ?? 'global');
    $s = sln_get_settings();
    $dev = $notice['device'] ?? 'global';
    if ($dev === 'global' || $dev === '') $dev = $s['default_device'] ?? 'all';
    $dev_class = ($dev === 'desktop') ? ' sln-dev-desktop' : (($dev === 'mobile') ? ' sln-dev-mobile' : '');

    $id = esc_attr($notice['id']);
    $is_persistent = !empty($notice['featured']);
    $dismiss = !$is_persistent
        ? '<button type="button" class="sln-close" aria-label="Dismiss notice" onclick="slnDismiss(\'' . $id . '\', this)">&times;</button>'
        : '';

    $countdown = '';
    if (!empty($notice['countdown_target'])) {
        $cd_label = !empty($notice['countdown_label']) ? $notice['countdown_label'] : '';
        $countdown = '<span class="sln-countdown" data-target="' . esc_attr($notice['countdown_target']) . '" data-label="' . esc_attr($cd_label) . '"></span>';
    }

    $cta = '';
    $body_html = wp_kses_post($notice['message']) . $countdown;
    $target_attr = !empty($notice['cta_new_tab']) ? ' target="_blank" rel="noopener"' : '';
    if (!empty($notice['cta_url']) && !empty($notice['cta_label'])) {
        $style_type = $notice['cta_style'] ?? 'solid';
        if ($style_type === 'link') {
            $cta = '<a class="sln-cta sln-cta-link" style="color:' . esc_attr($c['accent']) . ';" href="' . esc_url($notice['cta_url']) . '"' . $target_attr . '>' . esc_html($notice['cta_label']) . '</a>';
        } elseif ($style_type === 'outline') {
            $cta = '<a class="sln-cta sln-cta-outline" style="color:' . esc_attr($c['accent']) . ';" href="' . esc_url($notice['cta_url']) . '"' . $target_attr . '>' . esc_html($notice['cta_label']) . '</a>';
        } else {
            $cta = '<a class="sln-cta sln-cta-solid" style="background:' . esc_attr($c['btn_bg']) . ';color:' . esc_attr($c['btn_text']) . ';" href="' . esc_url($notice['cta_url']) . '"' . $target_attr . '>' . esc_html($notice['cta_label']) . '</a>';
        }
    } elseif (!empty($notice['cta_url'])) {
        $body_html = '<a href="' . esc_url($notice['cta_url']) . '"' . $target_attr . ' style="color:inherit;text-decoration:none;display:block;">' . $body_html . '</a>';
    }

    return '<div class="' . esc_attr($class . $dev_class) . '" data-sln-id="' . $id . '" data-sln-persistent="' . ($is_persistent ? '1' : '0') . '" style="background:' . esc_attr($c['bg']) . ';color:' . esc_attr($c['text']) . ';">'
        . $body_html . $cta . $dismiss
        . '</div>';
}

add_action('wp_body_open', function () {
    if (sln_is_page_builder_request()) return;
    foreach (sln_get_notices() as $n) {
        if (($n['placement'] ?? '') === 'topbar' && sln_is_notice_visible($n)) echo sln_render_notice_box($n, 'sln-topbar');
    }
});

add_action('et_before_main_content', function () {
    if (sln_is_page_builder_request()) return;
    foreach (sln_get_notices() as $n) {
        if (($n['placement'] ?? '') === 'below_header' && sln_is_notice_visible($n)) echo sln_render_notice_box($n, 'sln-below-header');
    }
});

add_action('wp_footer', function () {
    if (sln_is_page_builder_request()) return;
    foreach (sln_get_notices() as $n) {
        $p = $n['placement'] ?? '';
        if (!sln_is_notice_visible($n)) continue;
        if ($p === 'bottombar') echo sln_render_notice_box($n, 'sln-bottombar');
        elseif ($p === 'slidein' || $p === 'slidein_right') echo sln_render_notice_box($n, 'sln-slidein-right');
        elseif ($p === 'slidein_left') echo sln_render_notice_box($n, 'sln-slidein-left');
    }
});

add_shortcode('starlight_notice', function ($atts) {
    $atts = shortcode_atts(array('id' => '', 'featured' => '', 'starred' => ''), $atts, 'starlight_notice');
    $only_featured = ($atts['featured'] === 'true' || $atts['starred'] === 'true');
    $out = '';
    foreach (sln_get_notices() as $n) {
        if (!sln_is_notice_visible($n)) continue;
        if ($atts['id'] !== '' && $n['id'] !== $atts['id']) continue;
        if ($only_featured && empty($n['featured'])) continue;
        if ($atts['id'] === '' && !$only_featured && ($n['placement'] ?? '') !== 'shortcode') continue;
        $out .= sln_render_notice_box($n, 'sln-inline');
    }
    return $out;
});

add_action('admin_menu', function () {
    add_menu_page('Starlight Notices', 'Starlight Notices', 'manage_options', 'starlight-notices', 'sln_render_admin_page', 'dashicons-megaphone', 26);
    add_submenu_page('starlight-notices', 'Notice List', 'Notice List', 'manage_options', 'starlight-notices', 'sln_render_admin_page');
    add_submenu_page('starlight-notices', 'Settings', 'Settings', 'manage_options', 'starlight-notices-settings', 'sln_render_settings_page');
});

function sln_render_settings_page() {
    if (!current_user_can('manage_options')) return;
    $s = sln_get_settings();
    if (isset($_POST['sln_save_settings']) && check_admin_referer('sln_settings_form')) {
        $s['theme']          = sanitize_key($_POST['theme'] ?? 'urgent');
        $s['default_device'] = sanitize_key($_POST['default_device'] ?? 'all');
        $s['border_radius']  = sanitize_text_field($_POST['border_radius'] ?? '8px');
        $s['custom_css']     = wp_strip_all_tags(wp_unslash($_POST['custom_css'] ?? ''));
        update_option(SLN_SETTINGS_KEY, $s);
        echo '<div class="notice notice-success is-dismissible"><p>Settings saved.</p></div>';
    }
    $styles = sln_style_options();
    unset($styles['global']);
    ?>
    <div class="wrap">
      <h1 class="wp-heading-inline">&#9733; Starlight &mdash; Notices Settings &amp; Live Preview</h1>
      <a href="<?php echo esc_url(admin_url('admin.php?page=starlight-notices')); ?>" class="page-title-action">&larr; Back to Notice List</a>
      <p style="color:#64748b;margin:4px 0 16px;">Shortcodes: <code>[starlight_notice]</code> &bull; <code>[starlight_notice featured="true"]</code></p>

      <details open style="background:#fff;padding:14px 20px;border:1px solid #ccd0d4;border-radius:6px;margin-bottom:14px;">
        <summary style="font-size:1.05rem;font-weight:700;cursor:pointer;">1. Global Defaults &amp; Custom CSS</summary>
        <form id="sln-settings-main-form" method="post" style="margin-top:14px;">
          <?php wp_nonce_field('sln_settings_form'); ?>
          <p style="display:flex;flex-wrap:wrap;gap:18px;align-items:center;">
            <label><strong>Default Global Style:</strong>
              <select name="theme">
                <?php foreach ($styles as $k => $lbl) : ?>
                  <option value="<?php echo esc_attr($k); ?>" <?php selected($s['theme'], $k); ?>><?php echo esc_html($lbl); ?></option>
                <?php endforeach; ?>
              </select>
            </label>
            <label><strong>Default Device Visibility:</strong>
              <select name="default_device">
                <option value="all" <?php selected($s['default_device'], 'all'); ?>>All Devices</option>
                <option value="desktop" <?php selected($s['default_device'], 'desktop'); ?>>Desktop Only</option>
                <option value="mobile" <?php selected($s['default_device'], 'mobile'); ?>>Mobile Only</option>
              </select>
            </label>
            <label><strong>Inline Radius:</strong> <input type="text" name="border_radius" value="<?php echo esc_attr($s['border_radius']); ?>" style="width:70px;"></label>
          </p>
          <p>
            <label><strong>Custom CSS:</strong></label><br>
            <textarea name="custom_css" rows="4" class="large-text code" placeholder=".sln-topbar { font-size: 1rem; }"><?php echo esc_textarea($s['custom_css']); ?></textarea>
          </p>
          <p><button type="submit" name="sln_save_settings" class="button button-primary">Save Settings</button></p>
        </form>
      </details>

      <div style="background:#fff;padding:18px 20px;border:1px solid #ccd0d4;border-radius:6px;margin-bottom:64px;">
        <h2 style="margin-top:0;">2. Live Preview</h2>
        <div style="border:1px solid #e2e8f0;border-radius:6px;padding:10px 14px;background:#f8fafc;margin-bottom:12px;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
            <strong style="font-size:12px;">Click to Copy Shortcode:</strong>
            <button type="button" class="button button-small" onclick="navigator.clipboard.writeText(document.getElementById('slnCopyCode').innerText);this.innerText='Copied!';setTimeout(()=>this.innerText='Copy',1500);">Copy</button>
          </div>
          <code id="slnCopyCode" style="display:block;padding:8px 10px;background:#fff;border:1px solid #e2e8f0;border-radius:4px;cursor:pointer;" onclick="navigator.clipboard.writeText(this.innerText);">[starlight_notice]</code>
        </div>
        <p style="margin:0 0 12px;">
          <a href="<?php echo esc_url(admin_url('admin.php?page=starlight-notices-settings')); ?>" class="button">&#8635; Refresh Preview</a>
        </p>
        <div style="border:1px solid #e2e8f0;border-radius:8px;padding:14px;background:#ffffff;">
          <?php
          $preview_notices = array_values(array_filter(sln_get_notices(), function ($n) { return !empty($n['active']); }));
          if (empty($preview_notices)) {
              echo '<p>No active notices to preview.</p>';
          } else {
              foreach ($preview_notices as $pn) {
                  echo sln_render_notice_box($pn, 'sln-inline');
              }
          }
          ?>
        </div>
      </div>
      <button type="submit" form="sln-settings-main-form" name="sln_save_settings" style="position:fixed;right:28px;bottom:28px;z-index:9999;background:#2563eb;color:#fff;border:0;border-radius:999px;padding:12px 22px;font-weight:700;font-size:14px;cursor:pointer;box-shadow:0 8px 24px rgba(37,99,235,0.35);">&#10003; Save All Settings</button>
    </div>
    <?php
}

function sln_render_admin_page() {
    if (!current_user_can('manage_options')) return;
    $notices = sln_get_notices();
    $locs    = sln_location_options();
    $styles  = sln_style_options();

    // Row actions
    if (isset($_GET['sln_action'], $_GET['sln_id'], $_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'sln_row_action')) {
        $target_id = sanitize_key($_GET['sln_id']);
        if ($_GET['sln_action'] === 'toggle') {
            foreach ($notices as &$n) { if ($n['id'] === $target_id) $n['active'] = empty($n['active']) ? 1 : 0; }
            unset($n); update_option(SLN_OPTION_KEY, $notices);
        } elseif ($_GET['sln_action'] === 'feature') {
            foreach ($notices as &$n) { if ($n['id'] === $target_id) $n['featured'] = empty($n['featured']) ? 1 : 0; }
            unset($n); update_option(SLN_OPTION_KEY, $notices);
        } elseif ($_GET['sln_action'] === 'delete') {
            $notices = array_values(array_filter($notices, function ($n) use ($target_id) { return $n['id'] !== $target_id; }));
            update_option(SLN_OPTION_KEY, $notices);
        }
        echo '<div class="notice notice-success is-dismissible"><p>Notice updated.</p></div>';
    }

    // Inline on-the-fly Location / Style update
    if (isset($_POST['sln_inline_id'], $_POST['sln_inline_field'], $_POST['sln_inline_val']) && check_admin_referer('sln_inline_edit')) {
        $tid   = sanitize_key($_POST['sln_inline_id']);
        $field = sanitize_key($_POST['sln_inline_field']);
        $val   = sanitize_key($_POST['sln_inline_val']);
        if (in_array($field, array('placement', 'severity'), true)) {
            foreach ($notices as &$n) {
                if ($n['id'] === $tid) $n[$field] = $val;
            }
            unset($n);
            update_option(SLN_OPTION_KEY, $notices);
            echo '<div class="notice notice-success is-dismissible"><p>Updated ' . esc_html($field) . '.</p></div>';
        }
    }

    if (isset($_POST['sln_save_notice']) && check_admin_referer('sln_save_form')) {
        $id = sanitize_key($_POST['id'] ?: sanitize_title($_POST['title']));
        if (!$id) $id = 'notice-' . time();
        $prev_active = 1;
        if (!empty($_POST['id'])) {
            foreach ($notices as $ex) {
                if ($ex['id'] === $id) { $prev_active = !empty($ex['active']) ? 1 : 0; break; }
            }
        }
        $entry = array(
            'id'               => $id,
            'title'            => sanitize_text_field($_POST['title']),
            'message'          => wp_kses_post(wp_unslash($_POST['message'])),
            'cta_label'        => sanitize_text_field($_POST['cta_label']),
            'cta_url'          => esc_url_raw($_POST['cta_url']),
            'cta_style'        => sanitize_key($_POST['cta_style'] ?? 'solid'),
            'cta_new_tab'      => !empty($_POST['cta_new_tab']) ? 1 : 0,
            'placement'        => sanitize_key($_POST['placement']),
            'severity'         => sanitize_key($_POST['severity']),
            'device'           => sanitize_key($_POST['device'] ?? 'global'),
            'start_date'       => sanitize_text_field($_POST['start_date']),
            'end_date'         => sanitize_text_field($_POST['end_date']),
            'countdown_label'  => sanitize_text_field($_POST['countdown_label'] ?? ''),
            'countdown_target' => sanitize_text_field($_POST['countdown_target'] ?? ''),
            'dismissible'      => 1,
            'active'           => $prev_active,
            'featured'         => !empty($_POST['featured']) ? 1 : 0,
        );
        $updated = false;
        foreach ($notices as &$n) { if ($n['id'] === $id) { $n = $entry; $updated = true; } }
        unset($n);
        if (!$updated) $notices[] = $entry;
        update_option(SLN_OPTION_KEY, $notices);
        echo '<div class="notice notice-success is-dismissible"><p>Notice saved.</p></div>';
    }

    if (isset($_POST['sln_apply_bulk']) && check_admin_referer('sln_list_bulk') && !empty($_POST['sln_ids']) && is_array($_POST['sln_ids'])) {
        $act = sanitize_key($_POST['sln_bulk_action'] ?? '');
        $ids = array_map('sanitize_key', wp_unslash($_POST['sln_ids']));
        foreach ($notices as &$n) {
            if (!in_array($n['id'], $ids, true)) continue;
            if ($act === 'on')         $n['active'] = 1;
            elseif ($act === 'off')    $n['active'] = 0;
            elseif ($act === 'star')   $n['featured'] = 1;
            elseif ($act === 'unstar') $n['featured'] = 0;
        }
        unset($n);
        if ($act === 'delete') {
            $notices = array_values(array_filter($notices, function ($n) use ($ids) { return !in_array($n['id'], $ids, true); }));
        }
        update_option(SLN_OPTION_KEY, $notices);
        echo '<div class="notice notice-success is-dismissible"><p>Bulk action applied to ' . count($ids) . ' notice(s).</p></div>';
    }

    $view      = sanitize_key($_GET['view'] ?? 'all');
    $edit_item = null;
    if (isset($_GET['edit'])) {
        $eid = sanitize_key($_GET['edit']);
        foreach ($notices as $n) { if ($n['id'] === $eid) { $edit_item = $n; break; } }
    }
    ?>
    <div class="wrap">
      <h1 class="wp-heading-inline">&#9733; Starlight &mdash; Notices</h1>
      <button type="button" class="page-title-action" onclick="document.getElementById('sln-add-modal').style.display='flex';">+ Add Notice</button>
      <a href="<?php echo esc_url(admin_url('admin.php?page=starlight-notices-settings')); ?>" class="page-title-action">Settings</a>
      <hr class="wp-header-end">

      <div id="sln-add-modal" style="display:<?php echo $edit_item ? 'flex' : 'none'; ?>;position:fixed;inset:0;background:rgba(15,23,42,0.45);z-index:100000;justify-content:flex-end;">
        <div style="background:#fff;width:480px;max-width:95vw;height:100%;padding:28px 24px;box-shadow:-8px 0 30px rgba(0,0,0,0.2);overflow-y:auto;box-sizing:border-box;">
          <form method="post">
            <?php wp_nonce_field('sln_save_form'); ?>
            <input type="hidden" name="id" value="<?php echo esc_attr($edit_item['id'] ?? ''); ?>">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-top:8px;margin-bottom:14px;">
              <h2 style="margin:0;"><?php echo $edit_item ? 'Edit Notice' : 'Add Notice'; ?></h2>
              <label title="Persistent (no close button)" style="cursor:pointer;display:flex;align-items:center;gap:5px;background:#fffbeb;border:1px solid #fde68a;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:600;">
                <input type="checkbox" name="featured" value="1" <?php checked(!empty($edit_item['featured'])); ?>>
                <span style="color:#d97706;font-size:15px;">&#9733;</span> Persistent
              </label>
            </div>

            <p><label><strong>Title (Internal) *</strong></label><br><input type="text" name="title" class="large-text" required value="<?php echo esc_attr($edit_item['title'] ?? ''); ?>"></p>
            <p><label><strong>Notice Message *</strong></label><br><textarea name="message" rows="3" class="large-text" required><?php echo esc_textarea($edit_item['message'] ?? ''); ?></textarea></p>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:12px;">
              <div>
                <p style="margin-bottom:4px;"><label><strong>Link URL</strong></label><br><input type="url" name="cta_url" class="regular-text" style="width:100%;" value="<?php echo esc_attr($edit_item['cta_url'] ?? ''); ?>" placeholder="https://..."></p>
                <label style="font-size:12px;color:#475569;"><input type="checkbox" name="cta_new_tab" value="1" <?php checked(!empty($edit_item['cta_new_tab'])); ?>> Open link in new tab</label>
              </div>
              <div>
                <p style="margin-bottom:4px;"><label><strong>Button Text</strong> <small style="color:#64748b;">(blank = whole banner)</small></label><br><input type="text" name="cta_label" class="regular-text" style="width:100%;" value="<?php echo esc_attr($edit_item['cta_label'] ?? ''); ?>" placeholder="View Calendar →"></p>
              </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:12px;margin-top:10px;">
              <p><label><strong>Location</strong></label><br>
                <select name="placement" style="width:100%;">
                  <?php foreach ($locs as $k => $lbl) : ?><option value="<?php echo esc_attr($k); ?>" <?php selected($edit_item['placement'] ?? 'topbar', $k); ?>><?php echo esc_html($lbl); ?></option><?php endforeach; ?>
                </select>
              </p>
              <p><label><strong>Style</strong></label><br>
                <select name="severity" style="width:100%;">
                  <?php foreach ($styles as $k => $lbl) : ?><option value="<?php echo esc_attr($k); ?>" <?php selected($edit_item['severity'] ?? 'global', $k); ?>><?php echo esc_html($lbl); ?></option><?php endforeach; ?>
                </select>
              </p>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:12px;">
              <p><label><strong>Button Style</strong></label><br>
                <select name="cta_style" style="width:100%;">
                  <option value="solid" <?php selected($edit_item['cta_style'] ?? 'solid', 'solid'); ?>>Solid Pill</option>
                  <option value="outline" <?php selected($edit_item['cta_style'] ?? '', 'outline'); ?>>Outline Pill</option>
                  <option value="link" <?php selected($edit_item['cta_style'] ?? '', 'link'); ?>>Text Link</option>
                </select>
              </p>
              <p><label><strong>Device Visibility</strong></label><br>
                <select name="device" style="width:100%;">
                  <option value="global" <?php selected($edit_item['device'] ?? 'global', 'global'); ?>>Global Default</option>
                  <option value="all" <?php selected($edit_item['device'] ?? '', 'all'); ?>>All Devices</option>
                  <option value="desktop" <?php selected($edit_item['device'] ?? '', 'desktop'); ?>>Desktop Only</option>
                  <option value="mobile" <?php selected($edit_item['device'] ?? '', 'mobile'); ?>>Mobile Only</option>
                </select>
              </p>
            </div>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:12px;">
              <p><label><strong>Countdown Label</strong></label><br><input type="text" name="countdown_label" style="width:100%;" value="<?php echo esc_attr($edit_item['countdown_label'] ?? ''); ?>" placeholder="Starts in"></p>
              <p><label><strong>Countdown Target</strong></label><br><input type="datetime-local" name="countdown_target" style="width:100%;" value="<?php echo esc_attr($edit_item['countdown_target'] ?? ''); ?>"></p>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:12px;">
              <p><label><strong>Start Date</strong></label><br><input type="date" name="start_date" style="width:100%;" value="<?php echo esc_attr($edit_item['start_date'] ?? ''); ?>"></p>
              <p><label><strong>End Date</strong></label><br><input type="date" name="end_date" style="width:100%;" value="<?php echo esc_attr($edit_item['end_date'] ?? ''); ?>"></p>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
              <?php if ($edit_item) : ?>
                <a href="<?php echo esc_url(admin_url('admin.php?page=starlight-notices')); ?>" class="button">Cancel</a>
              <?php else : ?>
                <button type="button" class="button" onclick="document.getElementById('sln-add-modal').style.display='none';">Cancel</button>
              <?php endif; ?>
              <button type="submit" name="sln_save_notice" class="button button-primary">Save Notice</button>
            </div>
          </form>
        </div>
      </div>

      <form method="post" id="slnInlineForm" style="display:none;">
        <?php wp_nonce_field('sln_inline_edit'); ?>
        <input type="hidden" name="sln_inline_id" id="slnInlineId">
        <input type="hidden" name="sln_inline_field" id="slnInlineField">
        <input type="hidden" name="sln_inline_val" id="slnInlineVal">
      </form>
      <script>
        function slnInlineSave(id, field, val) {
          document.getElementById('slnInlineId').value = id;
          document.getElementById('slnInlineField').value = field;
          document.getElementById('slnInlineVal').value = val;
          document.getElementById('slnInlineForm').submit();
        }
      </script>

      <form method="post">
        <?php wp_nonce_field('sln_list_bulk'); ?>
        <div class="tablenav top" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;margin:12px 0;">
          <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
            <span>
              <a href="<?php echo esc_url(admin_url('admin.php?page=starlight-notices&view=all')); ?>" style="text-decoration:none;<?php echo $view === 'all' ? 'font-weight:700;color:#0f172a;' : ''; ?>">All Notices</a> |
              <a href="<?php echo esc_url(admin_url('admin.php?page=starlight-notices&view=starred')); ?>" style="text-decoration:none;<?php echo $view === 'starred' ? 'font-weight:700;color:#0f172a;' : ''; ?>">Starred Only (&#9733;)</a> |
              <a href="<?php echo esc_url(admin_url('admin.php?page=starlight-notices&view=muted')); ?>" style="text-decoration:none;<?php echo $view === 'muted' ? 'font-weight:700;color:#0f172a;' : ''; ?>">Hidden</a>
            </span>
            <select name="sln_bulk_action">
              <option value="">Bulk Actions</option>
              <option value="on">Show (Active)</option>
              <option value="off">Hide</option>
              <option value="star">&#9733; Starred</option>
              <option value="unstar">&#9734; Un-star</option>
              <option value="delete">Delete</option>
            </select>
            <button type="submit" name="sln_apply_bulk" class="button action">Apply</button>
          </div>
          <div>
            <input type="search" id="slnAdminSearch" placeholder="Search notices..." oninput="document.querySelectorAll('#slnAdminTable .sln-row').forEach(r=>r.style.display=(r.innerText.toLowerCase().indexOf(this.value.toLowerCase())!==-1?'':'none'));" style="min-width:210px;">
          </div>
        </div>

        <table class="widefat striped" id="slnAdminTable">
          <thead>
            <tr>
              <td class="manage-column column-cb check-column"><input type="checkbox" onclick="document.querySelectorAll('.sln-row-cb').forEach(c=>c.checked=this.checked);"></td>
              <th title="Persistent (no × button)" style="width:28px;text-align:center;cursor:help;">&#9734;</th>
              <th title="Visible / Hidden" style="width:28px;text-align:center;cursor:help;"><span class="dashicons dashicons-visibility" style="font-size:16px;width:16px;height:16px;"></span></th>
              <th style="width:130px;">Location</th>
              <th style="width:155px;">Style</th>
              <th>Notice Title</th>
              <th>Schedule</th>
              <th>Shortcode</th>
            </tr>
          </thead>
          <tbody>
          <?php
          $filtered_n = array_values(array_filter($notices, function ($n) use ($view) {
              if ($view === 'muted')   return empty($n['active']);
              if ($view === 'starred') return !empty($n['featured']);
              return true;
          }));
          if (empty($filtered_n)) : ?>
            <tr><td colspan="8">No notices found. Click <strong>+ Add Notice</strong> above.</td></tr>
          <?php else : foreach ($filtered_n as $n) :
              $toggle_url  = wp_nonce_url(admin_url('admin.php?page=starlight-notices&sln_action=toggle&sln_id=' . urlencode($n['id'])), 'sln_row_action');
              $feature_url = wp_nonce_url(admin_url('admin.php?page=starlight-notices&sln_action=feature&sln_id=' . urlencode($n['id'])), 'sln_row_action');
              $del_url     = wp_nonce_url(admin_url('admin.php?page=starlight-notices&sln_action=delete&sln_id=' . urlencode($n['id'])), 'sln_row_action');
              $edit_url    = admin_url('admin.php?page=starlight-notices&edit=' . urlencode($n['id']));
              $is_on       = !empty($n['active']);
              $is_feat     = !empty($n['featured']);
          ?>
            <tr class="sln-row" style="<?php echo !$is_on ? 'opacity:0.5;' : ''; ?>">
              <th scope="row" class="check-column"><input type="checkbox" class="sln-row-cb" name="sln_ids[]" value="<?php echo esc_attr($n['id']); ?>"></th>
              <td style="text-align:center;"><a href="<?php echo esc_url($feature_url); ?>" style="text-decoration:none;font-size:18px;color:<?php echo $is_feat ? '#d97706' : '#94a3b8'; ?>;" title="Persistent (no close button)"><?php echo $is_feat ? '&#9733;' : '&#9734;'; ?></a></td>
              <td style="text-align:center;"><a href="<?php echo esc_url($toggle_url); ?>" style="text-decoration:none;color:<?php echo $is_on ? '#15803d' : '#b91c1c'; ?>;" title="<?php echo $is_on ? 'Visible (Click to hide)' : 'Hidden (Click to show)'; ?>"><span class="dashicons <?php echo $is_on ? 'dashicons-visibility' : 'dashicons-hidden'; ?>"></span></a></td>
              <td>
                <select onchange="slnInlineSave('<?php echo esc_js($n['id']); ?>', 'placement', this.value)" style="max-width:125px;font-size:12px;">
                  <?php foreach ($locs as $lk => $ll) : ?><option value="<?php echo esc_attr($lk); ?>" <?php selected($n['placement'] ?? 'topbar', $lk); ?>><?php echo esc_html($ll); ?></option><?php endforeach; ?>
                </select>
              </td>
              <td>
                <select onchange="slnInlineSave('<?php echo esc_js($n['id']); ?>', 'severity', this.value)" style="max-width:150px;font-size:12px;">
                  <?php foreach ($styles as $sk => $sl) : ?><option value="<?php echo esc_attr($sk); ?>" <?php selected($n['severity'] ?? 'global', $sk); ?>><?php echo esc_html($sl); ?></option><?php endforeach; ?>
                </select>
              </td>
              <td>
                <strong><?php echo esc_html($n['title']); ?></strong><br>
                <span style="color:#475569;"><?php echo esc_html(wp_strip_all_tags($n['message'])); ?></span>
                <div class="row-actions">
                  <span class="edit"><a href="<?php echo esc_url($edit_url); ?>">Edit</a></span> |
                  <span class="delete"><a href="<?php echo esc_url($del_url); ?>" onclick="return confirm('Delete this notice?');">Delete</a></span>
                </div>
              </td>
              <td><?php if (!empty($n['countdown_target'])) : ?><strong>&#9201; <?php echo esc_html($n['countdown_target']); ?></strong><br><?php endif; ?><?php echo ($n['start_date'] || $n['end_date']) ? esc_html(($n['start_date'] ?: 'Now') . ' → ' . ($n['end_date'] ?: 'Always')) : 'Always'; ?></td>
              <td><code>[starlight_notice id="<?php echo esc_html($n['id']); ?>"]</code></td>
            </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </form>
    </div>
    <?php
}

// GitHub Releases Updater (remarkablepc/Starlight-Notices)
require_once plugin_dir_path(__FILE__) . 'includes/class-sln-updater.php';
SLN_Updater::instance();

function sln_add_plugin_row_meta($links, $file) {
    $links    = is_array($links) ? $links : (array) $links;
    $basename = plugin_basename(SLN_PLUGIN_FILE);
    if ($basename === $file) {
        $sponsor_link = '<a href="' . esc_url('https://github.com/sponsors/remarkablepc?utm_source=starlight-notices&utm_medium=plugin-row-meta&utm_campaign=sponsor') . '" target="_blank" rel="noopener noreferrer" style="color: #ea4aaa; font-weight: 600;"><span class="dashicons dashicons-heart" style="font-size: 14px; width: 14px; height: 14px; vertical-align: -2px; margin-right: 2px;"></span>' . esc_html__('Sponsor on GitHub', 'starlight-notices') . '</a>';
        $paypal_link  = '<a href="' . esc_url('https://www.paypal.com/ncp/payment/EKH76RTYHH24S?utm_source=starlight-notices&utm_medium=plugin-row-meta&utm_campaign=donate') . '" target="_blank" rel="noopener noreferrer" style="color: #0070ba; font-weight: 600;"><span class="dashicons dashicons-money-alt" style="font-size: 14px; width: 14px; height: 14px; vertical-align: -2px; margin-right: 2px;"></span>' . esc_html__('Donate via PayPal / Venmo', 'starlight-notices') . '</a>';

        $links[] = $sponsor_link;
        $links[] = $paypal_link;
        if (class_exists('SLN_Updater') && !SLN_Updater::instance()->is_update_available()) {
            $links[] = '<a href="' . esc_url(SLN_Updater::instance()->get_check_url()) . '">' . esc_html__('Check for updates', 'starlight-notices') . '</a>';
        }
    }
    return $links;
}
add_filter('plugin_row_meta', 'sln_add_plugin_row_meta', 10, 2);

/**
 * Add a Settings quick-action link on the Plugins list screen.
 *
 * @param string[] $links Existing plugin action links.
 * @return string[]
 */
function sln_add_plugin_action_links($links) {
    $links         = is_array($links) ? $links : (array) $links;
    $settings_link = '<a href="' . esc_url(admin_url('admin.php?page=starlight-notices-settings')) . '">' . esc_html__('Settings', 'starlight-notices') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(SLN_PLUGIN_FILE), 'sln_add_plugin_action_links');
