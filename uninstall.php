<?php
if (!defined('WP_UNINSTALL_PLUGIN')) exit;
$rneowp_banner_copies = array_merge((array) glob(WP_PLUGIN_DIR . '/*/rneowp_banner.php'), (array) glob(WP_PLUGIN_DIR . '/*/rneowp-banner.php'), (array) glob(WP_PLUGIN_DIR . '/*/rneo-seasonal-banners.php'));
if (count(array_filter($rneowp_banner_copies)) > 1) return;
foreach (['items', 'next', 'stats', 'sticky', 'header', 'sticked', 'version'] as $rneowp_banner_name) delete_option('rneowp_banner_' . $rneowp_banner_name);
delete_site_transient('rneowp_banner_update');
wp_unschedule_hook('rneowp_banner_purge');
global $wpdb;
$wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like('rneowp_banner_stat_') . '%')); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Removes all counters at once.