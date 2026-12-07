<?php
/**
 * Plugin Name: Starlight Notices
 * Description: Lightweight multi-zone urgent notices & announcement bars (Top Bar, Below Header, Bottom Bar, Corner Slide-Ins, and [starlight_notice] shortcode) with Divi header auto-offset, live countdown timer, CTA button styles, Theme Presets, Custom CSS, ON/OFF toggle, and 1-click ★ persistent star.
 * Version: 1.4.0
 * Author: RemarkablePC
 * License: GPL-2.0-or-later
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SLN_OPTION_KEY', 'starlight_notices_items');
define('SLN_SETTINGS_KEY', 'starlight_notices_settings');

function sln_get_settings() {
    $s = get_option(SLN_SETTINGS_KEY, array());
    if (!is_array($s)) $s = array();
    if (!isset($s['theme']))      $s['theme'] = 'match';
    if (!isset($s['custom_css'])) $s['custom_css'] = '';
    return $s;
}

register_activation_hook(__FILE__, function () {
    $items = get_option(SLN_OPTION_KEY, null);
    if ($items === null) {
        $default = array(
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
                'targets'          => '',
                'start_date'       => '',
                'end_date'         => '',
                'countdown_label'  => '',
                'countdown_target' => '',
                'dismissible'      => 1,
                'active'           => 1,
                'featured'         => 1,
            ),
        );
        update_option(SLN_OPTION_KEY, $default);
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
    if (!empty($notice['targets'])) {
        $targets = array_filter(array_map('trim', explode(',', strtolower($notice['targets']))));
        if (!empty($targets)) {
            $matched = false;
            if (is_front_page() && in_array('home', $targets, true)) $matched = true;
            if (is_singular()) {
                global $post;
                if ($post && (in_array(strtolower($post->post_name), $targets, true) || in_array((string) $post->ID, $targets, true))) {
                    $matched = true;
                }
            }
            if (!$matched) return false;
        }
    }
    return true;
}

function sln_severity_colors($severity) {
    $s = sln_get_settings();
    if (($s['theme'] ?? 'match') === 'dark') {
        return array('bg' => '#0f172a', 'text' => '#f8fafc', 'accent' => '#38bdf8', 'btn_bg' => '#38bdf8', 'btn_text' => '#0f172a');
    }
    if (($s['theme'] ?? 'match') === 'light') {
        return array('bg' => '#f8fafc', 'text' => '#0f3d2e', 'accent' => '#15803d', 'btn_bg' => '#15803d', 'btn_text' => '#ffffff');
    }
    if (($s['theme'] ?? 'match') === 'high_contrast') {
        return array('bg' => '#000000', 'text' => '#ffffff', 'accent' => '#facc15', 'btn_bg' => '#facc15', 'btn_text' => '#000000');
    }
    switch ($severity) {
        case 'info':
            return array('bg' => '#15803d', 'text' => '#ffffff', 'accent' => '#bbf7d0', 'btn_bg' => '#ffffff', 'btn_text' => '#0f3d2e');
        case 'warning':
            return array('bg' => '#b45309', 'text' => '#ffffff', 'accent' => '#fef08a', 'btn_bg' => '#ffffff', 'btn_text' => '#78350f');
        case 'slate':
            return array('bg' => '#1e293b', 'text' => '#ffffff', 'accent' => '#93c5fd', 'btn_bg' => '#ffffff', 'btn_text' => '#0f172a');
        case 'urgent':
        default:
            return array('bg' => '#991b1b', 'text' => '#ffffff', 'accent' => '#fde047', 'btn_bg' => '#fde047', 'btn_text' => '#7f1d1d');
    }
}

add_action('wp_head', function () {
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
      .sln-inline { padding: 16px 22px; border-radius: 8px; margin: 18px 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 1rem; font-weight: 600; position: relative; }
      .sln-close { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: transparent; border: 0; color: inherit; font-size: 1.25rem; line-height: 1; cursor: pointer; opacity: 0.85; }
      .sln-countdown { display: inline-block; background: rgba(0, 0, 0, 0.28); padding: 3px 10px; border-radius: 999px; font-size: 0.85rem; font-weight: 700; margin: 0 8px; letter-spacing: 0.02em; }
      .sln-cta { display: inline-block; margin-left: 10px; font-weight: 700; text-decoration: none; vertical-align: middle; }
      .sln-cta-link { text-decoration: underline !important; }
      .sln-cta-solid { padding: 5px 14px; border-radius: 999px; font-size: 0.88rem; }
      .sln-cta-outline { padding: 4px 13px; border-radius: 999px; font-size: 0.88rem; border: 2px solid currentColor; background: transparent !important; }
      <?php if (!empty($s['custom_css'])) echo wp_strip_all_tags($s['custom_css']); ?>
    </style>
    <script>
      function slnSyncHeaderOffset() {
        var adminBar = document.getElementById('wpadminbar');
        var adminH = adminBar ? adminBar.offsetHeight : 0;
        var topBars = Array.prototype.slice.call(document.querySelectorAll('.sln-topbar')).filter(function (el) { return el.style.display !== 'none'; });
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
    $c = sln_severity_colors($notice['severity'] ?? 'urgent');
    $id = esc_attr($notice['id']);
    $is_persistent = !empty($notice['featured']);
    $dismiss = (!$is_persistent && !empty($notice['dismissible']))
        ? '<button type="button" class="sln-close" aria-label="Dismiss notice" onclick="slnDismiss(\'' . $id . '\', this)">&times;</button>'
        : '';

    $countdown = '';
    if (!empty($notice['countdown_target'])) {
        $cd_label = !empty($notice['countdown_label']) ? $notice['countdown_label'] : '';
        $countdown = '<span class="sln-countdown" data-target="' . esc_attr($notice['countdown_target']) . '" data-label="' . esc_attr($cd_label) . '"></span>';
    }

    $cta = '';
    if (!empty($notice['cta_label']) && !empty($notice['cta_url'])) {
        $style_type = $notice['cta_style'] ?? 'solid';
        $target_attr = !empty($notice['cta_new_tab']) ? ' target="_blank" rel="noopener"' : '';
        if ($style_type === 'link') {
            $cta = '<a class="sln-cta sln-cta-link" style="color:' . esc_attr($c['accent']) . ';" href="' . esc_url($notice['cta_url']) . '"' . $target_attr . '>' . esc_html($notice['cta_label']) . '</a>';
        } elseif ($style_type === 'outline') {
            $cta = '<a class="sln-cta sln-cta-outline" style="color:' . esc_attr($c['accent']) . ';" href="' . esc_url($notice['cta_url']) . '"' . $target_attr . '>' . esc_html($notice['cta_label']) . '</a>';
        } else {
            $cta = '<a class="sln-cta sln-cta-solid" style="background:' . esc_attr($c['btn_bg']) . ';color:' . esc_attr($c['btn_text']) . ';" href="' . esc_url($notice['cta_url']) . '"' . $target_attr . '>' . esc_html($notice['cta_label']) . '</a>';
        }
    }

    return '<div class="' . esc_attr($class) . '" data-sln-id="' . $id . '" data-sln-persistent="' . ($is_persistent ? '1' : '0') . '" style="background:' . esc_attr($c['bg']) . ';color:' . esc_attr($c['text']) . ';">'
        . wp_kses_post($notice['message']) . $countdown . $cta . $dismiss
        . '</div>';
}

add_action('wp_body_open', function () {
    foreach (sln_get_notices() as $n) {
        if (($n['placement'] ?? '') === 'topbar' && sln_is_notice_visible($n)) echo sln_render_notice_box($n, 'sln-topbar');
    }
});

add_action('et_before_main_content', function () {
    foreach (sln_get_notices() as $n) {
        if (($n['placement'] ?? '') === 'below_header' && sln_is_notice_visible($n)) echo sln_render_notice_box($n, 'sln-below-header');
    }
});

add_action('wp_footer', function () {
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
        $s['theme']      = sanitize_key($_POST['theme'] ?? 'match');
        $s['custom_css'] = wp_strip_all_tags(wp_unslash($_POST['custom_css'] ?? ''));
        update_option(SLN_SETTINGS_KEY, $s);
        echo '<div class="notice notice-success is-dismissible"><p>Settings saved.</p></div>';
    }
    ?>
    <div class="wrap">
      <h1>&#9881; Starlight Notices &mdash; Settings</h1>
      <form method="post" style="max-width:720px;background:#fff;padding:20px;border:1px solid #ccd0d4;border-radius:6px;margin-top:16px;">
        <?php wp_nonce_field('sln_settings_form'); ?>
        <table class="form-table">
          <tr>
            <th><label>Theme Preset</label></th>
            <td>
              <select name="theme">
                <option value="match" <?php selected($s['theme'], 'match'); ?>>Match Severity Colors (Default)</option>
                <option value="light" <?php selected($s['theme'], 'light'); ?>>Clean Light</option>
                <option value="dark" <?php selected($s['theme'], 'dark'); ?>>Dark Slate</option>
                <option value="high_contrast" <?php selected($s['theme'], 'high_contrast'); ?>>High Contrast (Black &amp; Gold)</option>
              </select>
            </td>
          </tr>
          <tr>
            <th><label>Custom CSS</label></th>
            <td><textarea name="custom_css" rows="6" class="large-text code" placeholder=".sln-topbar { font-size: 1rem; }"><?php echo esc_textarea($s['custom_css']); ?></textarea></td>
          </tr>
        </table>
        <p><button type="submit" name="sln_save_settings" class="button button-primary">Save Settings</button></p>
      </form>
    </div>
    <?php
}

function sln_render_admin_page() {
    if (!current_user_can('manage_options')) return;
    $notices = sln_get_notices();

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

    if (isset($_POST['sln_save_notice']) && check_admin_referer('sln_save_form')) {
        $id = sanitize_key($_POST['id'] ?: sanitize_title($_POST['title']));
        if (!$id) $id = 'notice-' . time();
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
            'targets'          => sanitize_text_field($_POST['targets']),
            'start_date'       => sanitize_text_field($_POST['start_date']),
            'end_date'         => sanitize_text_field($_POST['end_date']),
            'countdown_label'  => sanitize_text_field($_POST['countdown_label'] ?? ''),
            'countdown_target' => sanitize_text_field($_POST['countdown_target'] ?? ''),
            'dismissible'      => !empty($_POST['dismissible']) ? 1 : 0,
            'active'           => !empty($_POST['active']) ? 1 : 0,
            'featured'         => !empty($_POST['featured']) ? 1 : 0,
        );
        $updated = false;
        foreach ($notices as &$n) { if ($n['id'] === $id) { $n = $entry; $updated = true; } }
        unset($n);
        if (!$updated) $notices[] = $entry;
        update_option(SLN_OPTION_KEY, $notices);
        echo '<div class="notice notice-success is-dismissible"><p>Notice saved.</p></div>';
    }

    $edit_item = null;
    if (isset($_GET['edit'])) {
        $eid = sanitize_key($_GET['edit']);
        foreach ($notices as $n) { if ($n['id'] === $eid) { $edit_item = $n; break; } }
    }
    ?>
    <div class="wrap">
      <h1 class="wp-heading-inline">&#9733; Starlight Notices</h1>
      <button type="button" class="page-title-action" onclick="document.getElementById('sln-add-drawer').style.display=(document.getElementById('sln-add-drawer').style.display==='none'?'block':'none');">+ Add Notice</button>
      <hr class="wp-header-end">

      <div id="sln-add-drawer" style="display:<?php echo $edit_item ? 'block' : 'none'; ?>;max-width:740px;background:#fff;padding:20px;border:1px solid #ccd0d4;border-radius:6px;margin:14px 0;">
        <h2 style="margin-top:0;"><?php echo $edit_item ? 'Edit Notice' : 'Add New Notice'; ?></h2>
        <form method="post">
          <?php wp_nonce_field('sln_save_form'); ?>
          <input type="hidden" name="id" value="<?php echo esc_attr($edit_item['id'] ?? ''); ?>">
          <table class="form-table">
            <tr><th><label>Title (Internal)</label></th><td><input type="text" name="title" class="regular-text" required value="<?php echo esc_attr($edit_item['title'] ?? ''); ?>"></td></tr>
            <tr><th><label>Notice Message</label></th><td><textarea name="message" rows="3" class="large-text" required><?php echo esc_textarea($edit_item['message'] ?? ''); ?></textarea></td></tr>
            <tr><th><label>Button Text (Optional)</label></th><td><input type="text" name="cta_label" class="regular-text" value="<?php echo esc_attr($edit_item['cta_label'] ?? ''); ?>" placeholder="View Calendar →"></td></tr>
            <tr><th><label>Button URL (Optional)</label></th><td><input type="url" name="cta_url" class="regular-text" value="<?php echo esc_attr($edit_item['cta_url'] ?? ''); ?>" placeholder="https://hiwasseefree.org/wp/what-we-do/events/"></td></tr>
            <tr>
              <th><label>Button Style</label></th>
              <td>
                <select name="cta_style">
                  <option value="solid" <?php selected($edit_item['cta_style'] ?? 'solid', 'solid'); ?>>Solid Pill Button</option>
                  <option value="outline" <?php selected($edit_item['cta_style'] ?? '', 'outline'); ?>>Outline Pill Button</option>
                  <option value="link" <?php selected($edit_item['cta_style'] ?? '', 'link'); ?>>Underlined Text Link</option>
                </select>
                &nbsp; <label><input type="checkbox" name="cta_new_tab" value="1" <?php checked(!empty($edit_item['cta_new_tab'])); ?>> Open in new tab</label>
              </td>
            </tr>
            <tr>
              <th><label>Location / Placement</label></th>
              <td>
                <select name="placement">
                  <option value="topbar" <?php selected($edit_item['placement'] ?? 'topbar', 'topbar'); ?>>Top Bar (Above Header — Auto-Offsets Menu)</option>
                  <option value="below_header" <?php selected($edit_item['placement'] ?? '', 'below_header'); ?>>Below Header (Top of Content)</option>
                  <option value="bottombar" <?php selected($edit_item['placement'] ?? '', 'bottombar'); ?>>Fixed Bottom Bar</option>
                  <option value="slidein_right" <?php selected($edit_item['placement'] ?? '', 'slidein_right'); ?>>Corner Slide-In (Bottom Right)</option>
                  <option value="slidein_left" <?php selected($edit_item['placement'] ?? '', 'slidein_left'); ?>>Corner Slide-In (Bottom Left)</option>
                  <option value="shortcode" <?php selected($edit_item['placement'] ?? '', 'shortcode'); ?>>Inline Shortcode ([starlight_notice])</option>
                </select>
              </td>
            </tr>
            <tr>
              <th><label>Style / Severity</label></th>
              <td>
                <select name="severity">
                  <option value="urgent" <?php selected($edit_item['severity'] ?? 'urgent', 'urgent'); ?>>Urgent Red</option>
                  <option value="info" <?php selected($edit_item['severity'] ?? '', 'info'); ?>>Stewardship Green</option>
                  <option value="warning" <?php selected($edit_item['severity'] ?? '', 'warning'); ?>>Warning Amber</option>
                  <option value="slate" <?php selected($edit_item['severity'] ?? '', 'slate'); ?>>Slate Neutral</option>
                </select>
              </td>
            </tr>
            <tr>
              <th><label>Countdown Timer (Optional)</label></th>
              <td>
                Label: <input type="text" name="countdown_label" class="regular-text" style="width:160px;" value="<?php echo esc_attr($edit_item['countdown_label'] ?? ''); ?>" placeholder="Starts in">
                &nbsp; Target: <input type="datetime-local" name="countdown_target" value="<?php echo esc_attr($edit_item['countdown_target'] ?? ''); ?>">
              </td>
            </tr>
            <tr><th><label>Target Pages (Optional)</label></th><td><input type="text" name="targets" class="regular-text" value="<?php echo esc_attr($edit_item['targets'] ?? ''); ?>" placeholder="Leave blank for all pages, or e.g. home, project-river"></td></tr>
            <tr><th><label>Schedule (Optional)</label></th><td>Start: <input type="date" name="start_date" value="<?php echo esc_attr($edit_item['start_date'] ?? ''); ?>"> &nbsp; End: <input type="date" name="end_date" value="<?php echo esc_attr($edit_item['end_date'] ?? ''); ?>"></td></tr>
            <tr><th><label>Options</label></th><td>
              <label><input type="checkbox" name="active" value="1" <?php checked(!empty($edit_item['active']) || !$edit_item); ?>> Active (ON — Live on site)</label><br>
              <label title="Priority / Persistent Notice — stays visible and cannot be dismissed"><input type="checkbox" name="featured" value="1" <?php checked(!empty($edit_item['featured'])); ?>> <span style="color:#d97706;font-size:16px;">&#9733;</span> <span style="color:#64748b;font-size:12px;">(Persistent — cannot be dismissed)</span></label><br>
              <label><input type="checkbox" name="dismissible" value="1" <?php checked(!isset($edit_item['dismissible']) || !empty($edit_item['dismissible'])); ?>> Allow visitors to dismiss (if not &#9733;)</label>
            </td></tr>
          </table>
          <p>
            <button type="submit" name="sln_save_notice" class="button button-primary">Save Notice</button>
            <?php if ($edit_item) : ?><a href="<?php echo esc_url(admin_url('admin.php?page=starlight-notices')); ?>" class="button" style="margin-left:8px;">Cancel</a><?php endif; ?>
          </p>
        </form>
      </div>

      <table class="widefat striped" style="margin-top:16px;">
        <thead>
          <tr>
            <th>Active</th>
            <th title="Priority / Persistent Notice (cannot be dismissed)" style="cursor:help;">&#9733;</th>
            <th>Title &amp; Message</th>
            <th>Location</th>
            <th>Countdown / Schedule</th>
            <th>Shortcode</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if (empty($notices)) : ?>
          <tr><td colspan="7">No notices yet. Click <strong>+ Add Notice</strong> above.</td></tr>
        <?php else : foreach ($notices as $n) :
            $toggle_url  = wp_nonce_url(admin_url('admin.php?page=starlight-notices&sln_action=toggle&sln_id=' . urlencode($n['id'])), 'sln_row_action');
            $feature_url = wp_nonce_url(admin_url('admin.php?page=starlight-notices&sln_action=feature&sln_id=' . urlencode($n['id'])), 'sln_row_action');
            $del_url     = wp_nonce_url(admin_url('admin.php?page=starlight-notices&sln_action=delete&sln_id=' . urlencode($n['id'])), 'sln_row_action');
            $edit_url    = admin_url('admin.php?page=starlight-notices&edit=' . urlencode($n['id']));
            $is_on       = !empty($n['active']);
            $is_feat     = !empty($n['featured']);
        ?>
          <tr>
            <td><a href="<?php echo esc_url($toggle_url); ?>" style="text-decoration:none;display:inline-block;padding:4px 10px;border-radius:999px;font-weight:700;font-size:12px;background:<?php echo $is_on ? '#dcfce7' : '#f1f5f9'; ?>;color:<?php echo $is_on ? '#166534' : '#475569'; ?>;"><?php echo $is_on ? 'ON' : 'OFF'; ?></a></td>
            <td><a href="<?php echo esc_url($feature_url); ?>" style="text-decoration:none;font-size:18px;color:<?php echo $is_feat ? '#d97706' : '#94a3b8'; ?>;" title="★ Priority / Persistent Notice (cannot be dismissed)"><?php echo $is_feat ? '&#9733;' : '&#9734;'; ?></a></td>
            <td><strong><?php echo esc_html($n['title']); ?></strong><br><span style="color:#475569;"><?php echo esc_html(wp_strip_all_tags($n['message'])); ?></span></td>
            <td><?php echo esc_html($n['placement']); ?> (<?php echo esc_html($n['severity']); ?>)</td>
            <td><?php if (!empty($n['countdown_target'])) : ?><strong>&#9201; <?php echo esc_html($n['countdown_target']); ?></strong><br><?php endif; ?><?php echo ($n['start_date'] || $n['end_date']) ? esc_html(($n['start_date'] ?: 'Now') . ' → ' . ($n['end_date'] ?: 'Always')) : 'Always'; ?></td>
            <td><code>[starlight_notice id="<?php echo esc_html($n['id']); ?>"]</code></td>
            <td><a href="<?php echo esc_url($edit_url); ?>">Edit</a> | <a href="<?php echo esc_url($del_url); ?>" onclick="return confirm('Delete this notice?');" style="color:#b91c1c;">Delete</a></td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
    <?php
}
