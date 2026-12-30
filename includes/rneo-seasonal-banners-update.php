<?php
if (!defined('ABSPATH')) exit;
define('RNEOWP_BANNER_REPO', 'https://github.com/rneo/rneo-seasonal-banners');
function rneowp_banner_update_info() {
    $info = get_site_transient('rneowp_banner_update');
    if (is_array($info)) return $info;
    $info = [];
    $response = wp_remote_get(RNEOWP_BANNER_REPO . '/releases/latest/download/update.json', ['timeout' => 8, 'limit_response_size' => 262144, 'user-agent' => 'rneo-seasonal-banners/' . RNEOWP_BANNER_VERSION]);
    if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
        $data = json_decode(wp_remote_retrieve_body($response), true);
        if (is_array($data) && isset($data['version']) && is_string($data['version']) && preg_match('/^[0-9]+([.][0-9]+){1,3}$/D', $data['version'])) {
            $info = ['version' => $data['version']];
            foreach (['requires', 'requires_php', 'tested', 'date'] as $key) $info[$key] = isset($data[$key]) && is_string($data[$key]) ? sanitize_text_field($data[$key]) : '';
            $info['changelog'] = isset($data['changelog']) && is_string($data['changelog']) ? wp_kses_post($data['changelog']) : '';
        }
    }
    set_site_transient('rneowp_banner_update', $info, $info ? 6 * HOUR_IN_SECONDS : 30 * MINUTE_IN_SECONDS);
    return $info;
}
function rneowp_banner_update_package($version) {
    return RNEOWP_BANNER_REPO . '/releases/download/v' . $version . '/rneo-seasonal-banners.zip';
}
add_filter('pre_set_site_transient_update_plugins', function($updates) {
    $file = plugin_basename(RNEOWP_BANNER_FILE);
    if (!is_object($updates) || $file !== 'rneo-seasonal-banners/rneo-seasonal-banners.php') return $updates;
    $info = rneowp_banner_update_info();
    if (!$info) return $updates;
    // The version is read from the file, because during an update the constant still holds the old one.
    $current = get_file_data(RNEOWP_BANNER_FILE, ['version' => 'Version'])['version'];
    $new = version_compare($info['version'], $current, '>');
    foreach (['response', 'no_update'] as $list) {
        if (!isset($updates->$list) || !is_array($updates->$list)) $updates->$list = [];
        unset($updates->$list[$file]);
    }
    $updates->{$new ? 'response' : 'no_update'}[$file] = (object) ['id' => RNEOWP_BANNER_REPO, 'slug' => 'rneo-seasonal-banners', 'plugin' => $file, 'new_version' => $info['version'], 'url' => RNEOWP_BANNER_REPO, 'package' => rneowp_banner_update_package($info['version']), 'icons' => [], 'banners' => [], 'banners_rtl' => [], 'requires' => $info['requires'], 'requires_php' => $info['requires_php'], 'tested' => $info['tested'], 'compatibility' => new stdClass()];
    return $updates;
});
add_filter('plugins_api', function($result, $action, $args) {
    if ($action !== 'plugin_information' || !isset($args->slug) || $args->slug !== 'rneo-seasonal-banners') return $result;
    $info = rneowp_banner_update_info();
    if (!$info) return $result;
    return (object) ['name' => 'Rneo Seasonal Banners', 'slug' => 'rneo-seasonal-banners', 'version' => $info['version'], 'author' => '<a href="https://rneo.pl">Rneo.pl</a>', 'homepage' => RNEOWP_BANNER_REPO, 'requires' => $info['requires'], 'requires_php' => $info['requires_php'], 'tested' => $info['tested'], 'last_updated' => $info['date'], 'download_link' => rneowp_banner_update_package($info['version']), 'external' => true, 'banners' => [], 'sections' => ['changelog' => $info['changelog']]];
}, 10, 3);
add_action('load-update-core.php', function() {
    if (!empty($_GET['force-check']) && current_user_can('update_plugins')) delete_site_transient('rneowp_banner_update'); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only clears the cached version check, as WordPress does for this link.
}, 1);