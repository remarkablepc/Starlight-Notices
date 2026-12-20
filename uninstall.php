<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}
delete_option('starlight_notices_items');
delete_option('starlight_notices_settings');
delete_site_transient('sln_github_latest_release');
delete_transient('sln_gh_release');
