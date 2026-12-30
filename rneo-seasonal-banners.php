<?php
/*
    Plugin Name: Rneo Seasonal Banners
    Description: Your own banners fixed to the top or bottom of the page, each with its own content, look, pages and display dates.
    Version: 2.4.0
    Requires at least: 4.9
    Requires PHP: 7.2
    Author: Rneo.pl
    Author URI: https://rneo.pl
    License: GPLv2 or later
    License URI: https://www.gnu.org/licenses/gpl-2.0.html
    Update URI: https://github.com/rneo/rneo-seasonal-banners
    Text Domain: rneo-seasonal-banners
    Domain Path: /languages
*/
if (!defined('ABSPATH')) exit;
$rneowp_banner_other = ['rneowp_banner/rneowp_banner.php', 'rneowp-banner/rneowp-banner.php'];
$rneowp_banner_active = array_merge((array) get_option('active_plugins', []), array_keys((array) get_site_option('active_sitewide_plugins', [])));
if (defined('RNEOWP_BANNER_VERSION') || array_filter(array_intersect($rneowp_banner_other, $rneowp_banner_active), function($file) {
    return file_exists(WP_PLUGIN_DIR . '/' . $file);
})) {
    add_action('admin_notices', function() {
        if (current_user_can('activate_plugins')) echo '<div class="notice notice-warning"><p>' . esc_html__('Rneo Seasonal Banners: two copies of the plugin are active. Deactivate one of them. The banners are kept.', 'rneo-seasonal-banners') . '</p></div>';
    });
    return;
}
define('RNEOWP_BANNER_VERSION', '2.4.0');
define('RNEOWP_BANNER_FILE', __FILE__);
require __DIR__ . '/includes/rneo-seasonal-banners-core.php';
require __DIR__ . '/includes/rneo-seasonal-banners-update.php';