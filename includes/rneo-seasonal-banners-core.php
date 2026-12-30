<?php
if (!defined('ABSPATH')) exit;
function rneowp_banner_options() {
    return [
        'name' => ['', 'sanitize_text_field'],
        'enabled' => ['0', 'rneowp_banner_sanitize_bool'],
        'date_from' => ['', 'rneowp_banner_sanitize_date'],
        'date_to' => ['', 'rneowp_banner_sanitize_date'],
        'yearly' => ['0', 'rneowp_banner_sanitize_bool'],
        'countdown' => ['0', 'rneowp_banner_sanitize_bool'],
        'position' => ['top', 'rneowp_banner_sanitize_position'],
        'bgcolor' => ['#921510', 'rneowp_banner_sanitize_color'],
        'fontcolor' => ['#fff0d5', 'rneowp_banner_sanitize_color'],
        'bgimage' => ['', 'esc_url_raw'],
        'bgimage_mobile' => ['', 'esc_url_raw'],
        'where' => ['all', 'rneowp_banner_sanitize_where'],
        'pages' => [[], 'rneowp_banner_sanitize_ids'],
        'hide_mobile' => ['0', 'rneowp_banner_sanitize_bool'],
        'hide_desktop' => ['0', 'rneowp_banner_sanitize_bool'],
        'days' => ['30', 'rneowp_banner_sanitize_days'],
        'btn_text' => ['', 'sanitize_text_field'],
        'btn_url' => ['', 'esc_url_raw'],
        'btn_bg' => ['#fff0d5', 'rneowp_banner_sanitize_color'],
        'btn_color' => ['#921510', 'rneowp_banner_sanitize_color'],
        'btn_blank' => ['0', 'rneowp_banner_sanitize_bool'],
        'xcolor' => ['#fff0d5', 'rneowp_banner_sanitize_color'],
        'xcolor_hover' => ['#ffffff', 'rneowp_banner_sanitize_color'],
        'content' => ['<strong>' . __('We wish all our customers a joyful Christmas,', 'rneo-seasonal-banners') . '</strong>' . "\n" . __('a lot of success at work and in private life, and all the best in the coming New Year.', 'rneo-seasonal-banners'), 'wp_kses_post'],
        'container' => ['1', 'rneowp_banner_sanitize_bool'],
        'slide' => ['0', 'rneowp_banner_sanitize_bool'],
        'font_size' => ['16', 'rneowp_banner_sanitize_size'],
        'line_height' => ['26', 'rneowp_banner_sanitize_line'],
        'align' => ['center', 'rneowp_banner_sanitize_align'],
        'padding' => ['26 52', 'rneowp_banner_sanitize_spacing'],
        'breakpoints' => [[['width' => '767', 'font_size' => '14', 'line_height' => '21', 'padding' => '16 40 16 16', 'bg_x' => '', 'bg_width' => '', 'nobreaks' => '0']], 'rneowp_banner_sanitize_breakpoints'],
        'accent_color' => ['', 'rneowp_banner_sanitize_color'],
        'accent_size' => ['0', 'rneowp_banner_sanitize_size'],
        'close_top' => ['18', 'rneowp_banner_sanitize_line'],
        'close_right' => ['18', 'rneowp_banner_sanitize_line'],
        'close_size' => ['14', 'rneowp_banner_sanitize_size'],
    ];
}
function rneowp_banner_globals() {
    return [
        'stats' => ['0', 'rneowp_banner_sanitize_bool'],
        'sticky' => ['.header-top-sticker', 'rneowp_banner_sanitize_selector'],
        'header' => ['header[style*="height"]', 'rneowp_banner_sanitize_selector'],
        'sticked' => ['.header-top-sticked', 'rneowp_banner_sanitize_selector'],
    ];
}
function rneowp_banner_get($name) {
    return get_option('rneowp_banner_' . $name, rneowp_banner_globals()[$name][0]);
}
function rneowp_banner_templates() {
    return [
        'xmas' => [__('Christmas', 'rneo-seasonal-banners'), []],
        'newyear' => [__('New Year', 'rneo-seasonal-banners'), ['bgcolor' => '#14213d', 'fontcolor' => '#ffffff', 'btn_bg' => '#f4c95d', 'btn_color' => '#14213d', 'xcolor' => '#ffffff', 'xcolor_hover' => '#f4c95d', 'content' => '<strong>' . __('Happy New Year!', 'rneo-seasonal-banners') . '</strong>' . "\n" . __('Thank you for being with us.', 'rneo-seasonal-banners'), 'accent_color' => '#f4c95d']],
        'valentine' => [__('Valentine Day', 'rneo-seasonal-banners'), ['bgcolor' => '#b3214f', 'fontcolor' => '#ffffff', 'btn_bg' => '#ffffff', 'btn_color' => '#b3214f', 'xcolor' => '#ffffff', 'xcolor_hover' => '#ffd3df', 'content' => '<strong>' . __('Valentine is coming!', 'rneo-seasonal-banners') . '</strong>' . "\n" . __('Give someone you love something special.', 'rneo-seasonal-banners')]],
        'easter' => [__('Easter', 'rneo-seasonal-banners'), ['bgcolor' => '#f6f3c9', 'fontcolor' => '#3c5a2a', 'btn_bg' => '#5c8a3c', 'btn_color' => '#ffffff', 'xcolor' => '#3c5a2a', 'xcolor_hover' => '#5c8a3c', 'content' => '<strong>' . __('Happy Easter,', 'rneo-seasonal-banners') . '</strong>' . "\n" . __('full of faith, hope and love.', 'rneo-seasonal-banners')]],
        'holiday' => [__('Vacation', 'rneo-seasonal-banners'), ['bgcolor' => '#ffe9b8', 'fontcolor' => '#6b4100', 'btn_bg' => '#6b4100', 'btn_color' => '#ffffff', 'xcolor' => '#6b4100', 'xcolor_hover' => '#a86a0a', 'content' => '<strong>' . __('We are on vacation.', 'rneo-seasonal-banners') . '</strong>' . "\n" . __('We will reply to messages when we are back. Have a great summer!', 'rneo-seasonal-banners')]],
        'blackfriday' => [__('Black Friday', 'rneo-seasonal-banners'), ['countdown' => '1', 'bgcolor' => '#111111', 'fontcolor' => '#ffffff', 'btn_text' => __('See the offer', 'rneo-seasonal-banners'), 'btn_bg' => '#ffd400', 'btn_color' => '#111111', 'xcolor' => '#ffffff', 'xcolor_hover' => '#ffd400', 'content' => '<strong>BLACK FRIDAY</strong>' . "\n" . __('The best prices for a few days only.', 'rneo-seasonal-banners'), 'accent_color' => '#ffd400', 'accent_size' => '26']],
        'break' => [__('Business break', 'rneo-seasonal-banners'), ['bgcolor' => '#e8eef4', 'fontcolor' => '#22384d', 'btn_bg' => '#22384d', 'btn_color' => '#ffffff', 'xcolor' => '#22384d', 'xcolor_hover' => '#2188cb', 'content' => '<strong>' . __('Business break.', 'rneo-seasonal-banners') . '</strong>' . "\n" . __('Orders placed during this time will be processed after the break.', 'rneo-seasonal-banners')]],
        'custom' => [__('Own banner', 'rneo-seasonal-banners'), ['bgcolor' => '#1f2d3a', 'fontcolor' => '#ffffff', 'btn_bg' => '#ffffff', 'btn_color' => '#1f2d3a', 'xcolor' => '#ffffff', 'xcolor_hover' => '#cccccc', 'content' => __('Banner content', 'rneo-seasonal-banners')]],
    ];
}
function rneowp_banner_legacy_styles() {
    $css = "#rneowp_banner .rneowp_banner-content{font-size:16px;line-height:26px;padding:26px 52px;text-align:center;}\n#rneowp_banner #close-rneowp_banner{background:none;right:18px;top:18px;}\n#rneowp_banner #close-rneowp_banner svg{height:14px;width:14px;}\n/* RWD */\n@media (max-width:767.98px){\n\t#rneowp_banner .rneowp_banner-content{font-size:14px;line-height:21px;padding:16px 40px 16px 16px;}\n}";
    return [
        ["/* Default banner styles */\n#rneowp_banner .rneowp_banner-content{font-size:16px;font-weight:400;letter-spacing:0;line-height:26px;padding:56px 32px 56px 368px;text-align:left;}\n#rneowp_banner .rneowp_banner-content :is(b, strong){font-weight:700;}\n/* Default close button styles */\n#rneowp_banner #close-rneowp_banner{background:none;right:15px;top:21px;}\n#rneowp_banner #close-rneowp_banner svg{height:14px;width:14px;}\n/* RWD */\n@media (max-width:1199.98px){\n\t#rneowp_banner{background-position:-260px bottom;background-size:900px auto;}\n\t#rneowp_banner .rneowp_banner-content{font-size:13px;line-height:19px;padding:17px 25px 19px 70px;}\n\t#rneowp_banner .rneowp_banner-content br{display:none!important;}\n}\n@media (max-width:492.98px){\n\t#rneowp_banner{background-position:-280px bottom;}\n}", ['font_size' => '16', 'line_height' => '26', 'align' => 'left', 'padding' => '56 32 56 368', 'close_top' => '21', 'close_right' => '15', 'breakpoints' => [['width' => '1199', 'font_size' => '13', 'line_height' => '19', 'padding' => '17 25 19 70', 'bg_x' => '-260', 'bg_width' => '900', 'nobreaks' => '1'], ['width' => '492', 'font_size' => '', 'line_height' => '', 'padding' => '', 'bg_x' => '-280', 'bg_width' => '', 'nobreaks' => '0']]]],
        [$css, []],
        [$css . "\n#rneowp_banner strong{color:#f4c95d;}", ['accent_color' => '#f4c95d']],
        [$css . "\n#rneowp_banner strong{color:#ffd400;font-size:26px;letter-spacing:2px;line-height:36px;}", ['accent_color' => '#ffd400', 'accent_size' => '26']],
    ];
}
function rneowp_banner_bare_css($css) {
    return preg_replace(['~/[*].*?[*]/~s', '/[[:space:]]+/'], '', $css);
}
function rneowp_banner_upgrade_style($item) {
    if (!array_key_exists('custom_css', $item)) return $item;
    $old = is_string($item['custom_css']) ? trim($item['custom_css']) : '';
    unset($item['custom_css']);
    $bare = rneowp_banner_bare_css($old);
    if ($bare === '') return $item;
    foreach (rneowp_banner_legacy_styles() as $style) {
        if (rneowp_banner_bare_css($style[0]) === $bare) return array_merge($item, $style[1]);
    }
    $item['legacy_css'] = sanitize_textarea_field($old);
    return $item;
}
function rneowp_banner_upgrade_items() {
    $items = get_option('rneowp_banner_items');
    if (!is_array($items)) return;
    $changed = false;
    foreach ($items as $id => $item) {
        if (!is_array($item) || !array_key_exists('custom_css', $item)) continue;
        $items[$id] = rneowp_banner_upgrade_style($item);
        $changed = true;
    }
    if ($changed) rneowp_banner_store($items);
}
function rneowp_banner_icon($template) {
    $icons = [
        'xmas' => '<path d="M12 2.5 7.5 8.5h2L5.5 13.5h2.5L3.5 19h17L16 13.5h2.5L14.5 8.5h2z"/><path d="M12 19v3"/>',
        'newyear' => '<path d="M12 2.5V8M12 16v5.5M2.5 12H8M16 12h5.5M5.3 5.3l3.6 3.6M15.1 15.1l3.6 3.6M5.3 18.7l3.6-3.6M15.1 8.9l3.6-3.6"/><path d="M12 12h.01M8.2 3.6h.01M15.8 3.6h.01M8.2 20.4h.01M15.8 20.4h.01M3.6 8.2h.01M3.6 15.8h.01M20.4 8.2h.01M20.4 15.8h.01"/>',
        'valentine' => '<path d="M12 20.5C5.5 16 2.5 12.6 2.5 8.8a5 5 0 0 1 9.5-2.2 5 5 0 0 1 9.5 2.2c0 3.8-3 7.2-9.5 11.7z"/>',
        'holiday' => '<path d="M7 14a5 5 0 0 1 10 0M12 4v2.2M4.4 7.2 6 8.8M19.6 7.2 18 8.8M2.5 14H4M20 14h1.5"/><path d="M3 18.7c1.5 0 1.5-1 3-1s1.5 1 3 1 1.5-1 3-1 1.5 1 3 1 1.5-1 3-1 1.5 1 3 1"/>',
        'break' => '<path d="M4 9.5h13v5.5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5z"/><path d="M17 11h1.3a2.6 2.6 0 0 1 0 5.2H17M8 3v3.2M12.8 3v3.2"/>',
        'easter' => '<path d="M12 2.5c3.6 0 7 5.6 7 10.6a7 7 0 0 1-14 0c0-5 3.4-10.6 7-10.6z"/><path d="m5.4 11 2.2 1.8 2.2-1.8 2.2 1.8 2.2-1.8 2.2 1.8 2.2-1.8M6.2 16.6h11.6"/>',
        'blackfriday' => '<path d="M2.8 11.4V3.8a1 1 0 0 1 1-1h7.6a2 2 0 0 1 1.4.6l7.8 7.8a2 2 0 0 1 0 2.8l-6.6 6.6a2 2 0 0 1-2.8 0l-7.8-7.8a2 2 0 0 1-.6-1.4z"/><circle cx="7.3" cy="7.3" r="1.2"/><path d="m10 14.5 5-3"/><path d="M11 11.2h.01M14 14.8h.01"/>',
        'custom' => '<path d="M3 10v4a1 1 0 0 0 1 1h3l9 4.5v-15L7 9H4a1 1 0 0 0-1 1z"/><path d="M19.5 9.5a4 4 0 0 1 0 5M7.5 15l1.2 5h2.6l-1-3.8"/>',
    ];
    return '<svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">' . $icons[isset($icons[$template]) ? $template : 'custom'] . '</svg>';
}
function rneowp_banner_icon_tags() {
    $shape = ['d' => true, 'cx' => true, 'cy' => true, 'r' => true];
    return ['svg' => array_fill_keys(['xmlns', 'width', 'height', 'fill', 'stroke', 'stroke-linecap', 'stroke-linejoin', 'stroke-width', 'viewbox', 'aria-hidden'], true), 'path' => $shape, 'circle' => $shape];
}
function rneowp_banner_defaults() {
    return array_map(function($option) {
        return $option[0];
    }, rneowp_banner_options()) + ['preview' => [], 'template' => 'xmas'];
}
function rneowp_banner_from_template($template) {
    $templates = rneowp_banner_templates();
    if (!isset($templates[$template])) $template = 'custom';
    return array_merge(rneowp_banner_defaults(), ['name' => $templates[$template][0], 'template' => $template], $templates[$template][1]);
}
function rneowp_banner_sanitize_item($values) {
    $item = [];
    foreach (rneowp_banner_options() as $name => $option) {
        $value = isset($values[$name]) ? $values[$name] : '';
        if (is_array($value) !== is_array($option[0])) $value = $option[0];
        $item[$name] = call_user_func($option[1], $value);
    }
    if ($item['name'] === '') $item['name'] = __('Own banner', 'rneo-seasonal-banners');
    return $item;
}
function rneowp_banner_items($raw = false) {
    $items = get_option('rneowp_banner_items', []);
    if ($raw) {
        $options = wp_load_alloptions();
        if (isset($options['rneowp_banner_items'])) $items = maybe_unserialize($options['rneowp_banner_items']);
    }
    $list = [];
    foreach (is_array($items) ? $items : [] as $id => $item) {
        if (is_array($item)) $list[(string) $id] = array_merge(rneowp_banner_defaults(), $item, ['id' => (string) $id]);
    }
    return $list;
}
function rneowp_banner_store($items) {
    foreach ($items as $id => $item) unset($items[$id]['id']);
    update_option('rneowp_banner_items', $items, true);
    rneowp_banner_refresh();
}
function rneowp_banner_new_id() {
    $next = max(1, (int) get_option('rneowp_banner_next', 1));
    update_option('rneowp_banner_next', $next + 1);
    return 'b' . $next;
}
function rneowp_banner_upgrade_text($value) {
    return is_string($value) ? str_replace('rneowp_xmasbaner', 'rneowp_banner', $value) : $value;
}
function rneowp_banner_migrate() {
    global $wpdb;
    if (get_option('rneowp_banner_items') !== false) return;
    $prefix = 'rneowp_xmasbaner_';
    $item = rneowp_banner_from_template('xmas');
    $old = get_option($prefix . 'version') !== false || get_option($prefix . 'custom_css') !== false;
    if ($old) {
        foreach (rneowp_banner_options() as $name => $option) {
            $value = get_option($prefix . $name, null);
            if ($name !== 'name' && $value !== null && is_array($value) === is_array($option[0])) $item[$name] = rneowp_banner_upgrade_text($value);
        }
        $item['custom_css'] = rneowp_banner_upgrade_text(get_option($prefix . 'custom_css', ''));
        $item = rneowp_banner_upgrade_style($item);
        $item['preview'] = array_values(array_filter(array_map('absint', (array) get_option($prefix . 'preview', []))));
        $item['legacy'] = substr(md5(get_option($prefix . 'content', $item['content']) . get_option($prefix . 'btn_text', '') . get_option($prefix . 'btn_url', '')), 0, 8);
        foreach (rneowp_banner_globals() as $name => $option) {
            $value = get_option($prefix . $name, null);
            if (is_string($value)) update_option('rneowp_banner_' . $name, $value);
        }
    }
    $id = rneowp_banner_new_id();
    if ($old) {
        foreach ((array) $wpdb->get_results($wpdb->prepare("SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like($prefix . 'stat_') . '%')) as $row) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Daily counters and moving options need one atomic or bulk query.
            $parts = explode('_', substr($row->option_name, strlen($prefix . 'stat_')));
            if (count($parts) === 2) $wpdb->query($wpdb->prepare("INSERT INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'no')", 'rneowp_banner_stat_' . $parts[0] . '_' . $id . '_' . $parts[1], $row->option_value)); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Daily counters and moving options need one atomic or bulk query.
        }
    }
    rneowp_banner_store([$id => $item]);
}
function rneowp_banner_edited() {
    $id = isset($_GET['banner']) && is_string($_GET['banner']) ? sanitize_key($_GET['banner']) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only, changes nothing.
    $items = $id !== '' ? rneowp_banner_items(true) : [];
    return isset($items[$id]) ? $items[$id] : null;
}
function rneowp_banner_value($name) {
    $item = rneowp_banner_edited();
    return $item && isset($item[$name]) ? $item[$name] : rneowp_banner_get($name);
}
function rneowp_banner_sanitize_bool($value) {
    return $value ? '1' : '0';
}
function rneowp_banner_sanitize_color($value) {
    return (string) sanitize_hex_color((string) $value);
}
function rneowp_banner_sanitize_where($value) {
    return in_array($value, ['all', 'front', 'only', 'except'], true) ? $value : 'all';
}
function rneowp_banner_sanitize_position($value) {
    return $value === 'bottom' ? 'bottom' : 'top';
}
function rneowp_banner_sanitize_align($value) {
    return in_array($value, ['left', 'center', 'right'], true) ? $value : 'center';
}
function rneowp_banner_sanitize_line($value) {
    return (string) min(199, absint($value));
}
function rneowp_banner_sanitize_breakpoints($value) {
    $points = [];
    foreach ((array) $value as $point) {
        if (!is_array($point)) continue;
        $get = function($key) use ($point) {
            return isset($point[$key]) && is_scalar($point[$key]) ? trim((string) $point[$key]) : '';
        };
        $number = function($key, $min, $max) use ($get) {
            return preg_match('/^-?[0-9]+$/', $get($key)) ? (string) max($min, min($max, (int) $get($key))) : '';
        };
        $width = (int) $number('width', 0, 3000);
        if ($width < 200) continue;
        $points[] = ['width' => (string) $width, 'font_size' => $number('font_size', 1, 99), 'line_height' => $number('line_height', 1, 199), 'padding' => $get('padding') === '' ? '' : rneowp_banner_sanitize_spacing($get('padding')), 'bg_x' => $number('bg_x', -3000, 3000), 'bg_width' => $number('bg_width', 1, 3000), 'nobreaks' => $get('nobreaks') === '1' ? '1' : '0'];
    }
    usort($points, function($a, $b) {
        return (int) $b['width'] - (int) $a['width'];
    });
    return array_slice($points, 0, 6);
}
function rneowp_banner_sanitize_size($value) {
    return (string) min(99, absint($value));
}
function rneowp_banner_sanitize_spacing($value) {
    preg_match_all('/[0-9]+/', (string) $value, $numbers);
    return implode(' ', array_map(function($number) {
        return (string) min(999, (int) $number);
    }, array_slice($numbers[0], 0, 4)));
}
function rneowp_banner_spacing_css($value) {
    return $value === '' ? '' : 'padding:' . implode('px ', explode(' ', $value)) . 'px;';
}
function rneowp_banner_sanitize_ids($value) {
    return array_values(array_unique(array_filter(array_map('absint', (array) $value))));
}
function rneowp_banner_sanitize_days($value) {
    return (string) min(365, absint($value));
}
function rneowp_banner_sanitize_selector($value) {
    $value = trim(preg_replace('/[<{}@;\\\\]|\/\*|\*\/|\s+/', ' ', (string) $value));
    $balanced = substr_count($value, '(') === substr_count($value, ')') && substr_count($value, '[') === substr_count($value, ']') && substr_count($value, '"') % 2 === 0 && substr_count($value, "'") % 2 === 0;
    return $balanced ? $value : '';
}
function rneowp_banner_sanitize_date($value) {
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})T([01]\d|2[0-3]):[0-5]\d/', (string) $value, $m) || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) return '';
    return substr($value, 0, 16);
}
function rneowp_banner_shift_date($value, $years) {
    $year = (int) substr($value, 0, 4) + $years;
    $rest = substr($value, 4);
    if (strpos($rest, '-02-29') === 0 && !checkdate(2, 29, $year)) $rest = '-02-28' . substr($rest, 6);
    return sprintf('%04d', $year) . $rest;
}
function rneowp_banner_shift($item) {
    $from = rneowp_banner_sanitize_date($item['date_from']);
    $to = rneowp_banner_sanitize_date($item['date_to']);
    if ($item['yearly'] != '1' || !$from || !$to || $to <= $from || $to >= rneowp_banner_shift_date($from, 1)) return 0;
    $now = current_time('Y-m-d\TH:i');
    $years = 0;
    while ($years < 200 && rneowp_banner_shift_date($to, $years) <= $now) $years++;
    return $years;
}
function rneowp_banner_date($item, $name) {
    $value = rneowp_banner_sanitize_date($item[$name]);
    return $value ? rneowp_banner_shift_date($value, rneowp_banner_shift($item)) : '';
}
function rneowp_banner_timestamp($item, $name) {
    $value = rneowp_banner_date($item, $name);
    return $value ? (int) strtotime(get_gmt_from_date(str_replace('T', ' ', $value) . ':00') . ' UTC') : 0;
}
function rneowp_banner_is_preview($item) {
    return current_user_can('manage_options') && in_array(get_current_user_id(), (array) $item['preview']);
}
function rneowp_banner_is_frame() {
    return isset($_GET['rneowp_banner_frame']) && is_string($_GET['rneowp_banner_frame']) && current_user_can('manage_options') && wp_verify_nonce(sanitize_key($_GET['rneowp_banner_frame']), 'rneowp_banner_frame'); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only, changes nothing.
}
function rneowp_banner_status($item) {
    if ($item['enabled'] != '1') return 'disabled';
    $from = rneowp_banner_timestamp($item, 'date_from');
    $to = rneowp_banner_timestamp($item, 'date_to');
    if ($from && $to && $to <= $from) return 'invalid';
    if ($to && time() >= $to) return 'ended';
    if ($from && time() < $from) return 'scheduled';
    return 'active';
}
function rneowp_banner_pages($item) {
    $pages = [];
    foreach ((array) $item['pages'] as $id) {
        $pages[] = (int) $id;
        $pages[] = (int) apply_filters('wpml_object_id', (int) $id, 'page', true); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Hook of another plugin.
    }
    return $pages;
}
function rneowp_banner_here($item) {
    $where = $item['where'];
    if ($where === 'front') return is_front_page();
    if ($where !== 'only' && $where !== 'except') return true;
    $id = is_singular() || is_home() ? get_queried_object_id() : 0;
    if (function_exists('is_shop') && is_shop()) $id = wc_get_page_id('shop');
    $listed = $id && in_array((int) $id, rneowp_banner_pages($item), true);
    return $where === 'only' ? $listed : !$listed;
}
function rneowp_banner_visible() {
    $items = rneowp_banner_items();
    if (rneowp_banner_is_frame()) {
        $id = isset($_GET['rneowp_banner_id']) && is_string($_GET['rneowp_banner_id']) ? sanitize_key($_GET['rneowp_banner_id']) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only, changes nothing.
        return isset($items[$id]) ? [$items[$id]] : [];
    }
    $preview = [];
    $active = [];
    foreach ($items as $item) {
        if (!rneowp_banner_here($item)) continue;
        if (rneowp_banner_is_preview($item)) $preview[] = $item;
        elseif (rneowp_banner_status($item) === 'active') $active[] = $item;
    }
    return $preview ? $preview : $active;
}
function rneowp_banner_image($url) {
    return str_replace("'", '%27', esc_url_raw($url));
}
function rneowp_banner_content($item) {
    return wpautop(wp_kses_post($item['content']));
}
function rneowp_banner_inline_script($code, $attributes = []) {
    if (function_exists('wp_print_inline_script_tag')) {
        wp_print_inline_script_tag($code, $attributes);
        return;
    }
    $html = '';
    foreach ($attributes as $name => $value) $html .= $value === true ? ' ' . $name : ' ' . $name . '="' . esc_attr($value) . '"';
    echo '<script' . $html . '>' . $code . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Plugin code, data encoded with wp_json_encode().
}
function rneowp_banner_purge_cache() {
    if (function_exists('rocket_clean_domain')) rocket_clean_domain();
    if (function_exists('w3tc_flush_all')) w3tc_flush_all();
    if (function_exists('wp_cache_clear_cache')) wp_cache_clear_cache();
    if (function_exists('wpfc_clear_all_cache')) wpfc_clear_all_cache();
    if (function_exists('sg_cachepress_purge_cache')) sg_cachepress_purge_cache();
    do_action('litespeed_purge_all'); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Hook of another plugin.
    do_action('cache_enabler_clear_complete_cache'); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Hook of another plugin.
}
function rneowp_banner_clear_schedule() {
    wp_unschedule_hook('rneowp_banner_purge');
}
function rneowp_banner_schedule() {
    rneowp_banner_clear_schedule();
    foreach (rneowp_banner_items(true) as $id => $item) {
        if ($item['enabled'] != '1') continue;
        foreach (['date_from', 'date_to'] as $name) {
            $time = rneowp_banner_timestamp($item, $name);
            if ($time > time()) wp_schedule_single_event($time, 'rneowp_banner_purge', [$id, $name]);
        }
    }
}
function rneowp_banner_refresh() {
    static $planned = false;
    if ($planned) return;
    $planned = true;
    add_action('shutdown', function() {
        rneowp_banner_schedule();
        rneowp_banner_purge_cache();
    });
}
// Counts views, closings and button clicks of an active banner. A request with an expired nonce, for example from an old cached page, is not counted.
function rneowp_banner_stat() {
    global $wpdb;
    if (!isset($_POST['nonce']) || !is_string($_POST['nonce']) || !wp_verify_nonce(sanitize_key(wp_unslash($_POST['nonce'])), 'rneowp_banner_stat')) {
        status_header(204);
        exit;
    }
    $type = isset($_POST['type']) && is_string($_POST['type']) ? sanitize_key(wp_unslash($_POST['type'])) : '';
    $id = isset($_POST['banner']) && is_string($_POST['banner']) ? sanitize_key(wp_unslash($_POST['banner'])) : '';
    $items = rneowp_banner_items(true);
    if (in_array($type, ['view', 'close', 'click'], true) && rneowp_banner_get('stats') == '1' && isset($items[$id]) && rneowp_banner_status($items[$id]) === 'active' && !current_user_can('manage_options')) {
        $added = $wpdb->query($wpdb->prepare("INSERT INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, '1', 'no') ON DUPLICATE KEY UPDATE option_value = option_value + 1", 'rneowp_banner_stat_' . current_time('Ymd') . '_' . $id . '_' . $type)); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Daily counters and moving options need one atomic or bulk query.
        if ($added === 1) rneowp_banner_prune_stats();
    }
    status_header(204);
    exit;
}
add_action('wp_ajax_rneowp_banner_stat', 'rneowp_banner_stat');
add_action('wp_ajax_nopriv_rneowp_banner_stat', 'rneowp_banner_stat');
function rneowp_banner_clear_stats($id = '') {
    global $wpdb;
    $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like('rneowp_banner_stat_') . '%' . ($id !== '' ? $wpdb->esc_like('_' . $id . '_') . '%' : ''))); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Daily counters and moving options need one atomic or bulk query.
}
function rneowp_banner_prune_stats() {
    global $wpdb;
    $prefix = 'rneowp_banner_stat_';
    $oldest = gmdate('Ymd', current_time('timestamp') - 89 * DAY_IN_SECONDS);
    $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s AND option_name < %s", $wpdb->esc_like($prefix) . '%', $prefix . $oldest)); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Daily counters and moving options need one atomic or bulk query.
}
function rneowp_banner_stats() {
    global $wpdb;
    rneowp_banner_prune_stats();
    $prefix = 'rneowp_banner_stat_';
    $like = $wpdb->esc_like($prefix) . '%';
    $days = [];
    foreach ($wpdb->get_results($wpdb->prepare("SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE %s ORDER BY option_name DESC", $like)) as $row) { // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Daily counters and moving options need one atomic or bulk query.
        $parts = explode('_', substr($row->option_name, strlen($prefix)));
        if (count($parts) !== 3) continue;
        if (!isset($days[$parts[1]][$parts[0]])) $days[$parts[1]][$parts[0]] = ['view' => 0, 'close' => 0, 'click' => 0];
        $days[$parts[1]][$parts[0]][$parts[2]] = (int) $row->option_value;
    }
    return $days;
}
function rneowp_banner_stats_since($days, $count) {
    $first = (int) gmdate('Ymd', current_time('timestamp') - ($count - 1) * DAY_IN_SECONDS);
    return array_filter($days, function($day) use ($first) {
        return (int) $day >= $first;
    }, ARRAY_FILTER_USE_KEY);
}
function rneowp_banner_stats_row($label, $days) {
    $sum = ['view' => 0, 'close' => 0, 'click' => 0];
    foreach ($days as $day) foreach ($sum as $type => $value) $sum[$type] += $day[$type];
    $percent = function($value) use ($sum) {
        return $sum['view'] ? ' <small>' . number_format_i18n($value / $sum['view'] * 100, 1) . '%</small>' : '';
    };
    return '<tr><th scope="row">' . esc_html($label) . '</th><td>' . number_format_i18n($sum['view']) . '</td><td>' . number_format_i18n($sum['close']) . $percent($sum['close']) . '</td><td>' . number_format_i18n($sum['click']) . $percent($sum['click']) . '</td></tr>';
}
function rneowp_banner_stats_summary($days) {
    $views = array_sum(wp_list_pluck($days, 'view'));
    $clicks = array_sum(wp_list_pluck($days, 'click'));
    /* translators: %1$s: number of views, %2$s: number of clicks */
    return sprintf(__('Last 30 days: views %1$s, clicks %2$s', 'rneo-seasonal-banners'), number_format_i18n($views), number_format_i18n($clicks) . ($views ? ' (' . number_format_i18n($clicks / $views * 100, 1) . '%)' : ''));
}
function rneowp_banner_tool($action, $callback) {
    add_action('admin_post_rneowp_banner_' . $action, function() use ($action, $callback) {
        if (!current_user_can('manage_options')) wp_die(esc_html__('You do not have permission to do this.', 'rneo-seasonal-banners'), '', ['response' => 403]);
        check_admin_referer('rneowp_banner_' . $action);
        $result = $callback();
        $url = add_query_arg('rneowp_done', $result ? $action : ($action === 'import' ? 'error' : 'missing'), admin_url('themes.php?page=rneowp_banner'));
        if (is_string($result)) $url = add_query_arg('banner', $result, $url);
        wp_safe_redirect($url);
        exit;
    });
}
function rneowp_banner_posted($name) {
    return isset($_POST[$name]) && is_string($_POST[$name]) ? sanitize_key($_POST[$name]) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce checked in rneowp_banner_tool().
}
rneowp_banner_tool('save', function() {
    $items = rneowp_banner_items(true);
    $id = rneowp_banner_posted('id');
    if (!isset($items[$id])) return false;
    $values = [];
    foreach (rneowp_banner_options() as $name => $option) {
        if (isset($_POST['rneowp_banner_' . $name])) $values[$name] = wp_unslash($_POST['rneowp_banner_' . $name]); // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce checked in rneowp_banner_tool(), values go through rneowp_banner_sanitize_item().
        else $values[$name] = is_array($option[0]) ? [] : '';
    }
    unset($items[$id]['legacy_css']);
    $users = array_diff((array) $items[$id]['preview'], [get_current_user_id()]);
    if (!empty($_POST['rneowp_banner_preview'])) $users[] = get_current_user_id(); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce checked in rneowp_banner_tool().
    $items[$id] = array_merge($items[$id], rneowp_banner_sanitize_item($values), ['preview' => array_values($users)]);
    rneowp_banner_store($items);
    return $id;
});
rneowp_banner_tool('add', function() {
    $items = rneowp_banner_items(true);
    $id = rneowp_banner_new_id();
    $items[$id] = rneowp_banner_from_template(rneowp_banner_posted('template'));
    rneowp_banner_store($items);
    return $id;
});
rneowp_banner_tool('duplicate', function() {
    $items = rneowp_banner_items(true);
    $id = rneowp_banner_posted('id');
    if (!isset($items[$id])) return false;
    /* translators: %s: banner name */
    $copy = array_merge($items[$id], ['enabled' => '0', 'preview' => [], 'name' => sprintf(__('%s (copy)', 'rneo-seasonal-banners'), $items[$id]['name'])]);
    unset($copy['legacy'], $copy['legacy_css']);
    $new = rneowp_banner_new_id();
    $items[$new] = $copy;
    rneowp_banner_store($items);
    return $new;
});
rneowp_banner_tool('delete', function() {
    $items = rneowp_banner_items(true);
    $id = rneowp_banner_posted('id');
    if (!isset($items[$id])) return false;
    unset($items[$id]);
    rneowp_banner_store($items);
    rneowp_banner_clear_stats($id);
    return true;
});
rneowp_banner_tool('toggle', function() {
    $items = rneowp_banner_items(true);
    $id = rneowp_banner_posted('id');
    if (!isset($items[$id])) return false;
    $items[$id]['enabled'] = $items[$id]['enabled'] == '1' ? '0' : '1';
    rneowp_banner_store($items);
    return true;
});
function rneowp_banner_move($step) {
    $items = rneowp_banner_items(true);
    $ids = array_map('strval', array_keys($items));
    $from = array_search(rneowp_banner_posted('id'), $ids, true);
    if ($from === false || !isset($ids[$from + $step])) return false;
    list($ids[$from], $ids[$from + $step]) = [$ids[$from + $step], $ids[$from]];
    $sorted = [];
    foreach ($ids as $id) $sorted[$id] = $items[$id];
    rneowp_banner_store($sorted);
    return true;
}
rneowp_banner_tool('up', function() {
    return rneowp_banner_move(-1);
});
rneowp_banner_tool('down', function() {
    return rneowp_banner_move(1);
});
rneowp_banner_tool('order', function() {
    $items = rneowp_banner_items(true);
    $order = isset($_POST['order']) && is_string($_POST['order']) ? array_map('sanitize_key', explode(',', sanitize_text_field(wp_unslash($_POST['order'])))) : []; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce checked in rneowp_banner_tool().
    $sorted = [];
    foreach ($order as $id) if (isset($items[$id])) $sorted[$id] = $items[$id];
    if (!$sorted) return false;
    rneowp_banner_store($sorted + $items);
    return true;
});
rneowp_banner_tool('reset', function() {
    $items = rneowp_banner_items(true);
    $id = rneowp_banner_posted('id');
    if (!isset($items[$id])) return false;
    $items[$id] = array_merge(rneowp_banner_from_template($items[$id]['template']), ['name' => $items[$id]['name']]);
    rneowp_banner_store($items);
    return $id;
});
rneowp_banner_tool('export', function() {
    $banners = [];
    foreach (rneowp_banner_items(true) as $item) $banners[] = array_diff_key($item, array_flip(['id', 'enabled', 'preview', 'pages', 'legacy', 'legacy_css']));
    nocache_headers();
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="rneowp_banner-' . current_time('Y-m-d') . '.json"');
    echo wp_json_encode(['plugin' => 'rneowp_banner', 'version' => RNEOWP_BANNER_VERSION, 'banners' => $banners], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
});
rneowp_banner_tool('import', function() {
    if (!isset($_FILES['rneowp_banner_file']['error'], $_FILES['rneowp_banner_file']['size'], $_FILES['rneowp_banner_file']['tmp_name'], $_FILES['rneowp_banner_file']['name'])) return false; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce checked in rneowp_banner_tool().
    $error = absint($_FILES['rneowp_banner_file']['error']); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce checked in rneowp_banner_tool().
    $size = absint($_FILES['rneowp_banner_file']['size']); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce checked in rneowp_banner_tool().
    $name = sanitize_file_name(wp_unslash($_FILES['rneowp_banner_file']['name'])); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce checked in rneowp_banner_tool().
    $tmp = $_FILES['rneowp_banner_file']['tmp_name']; // phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce checked in rneowp_banner_tool(), temporary server path validated with is_uploaded_file().
    if ($error !== UPLOAD_ERR_OK || $size < 1 || $size > 1048576 || strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'json' || !is_string($tmp) || !is_uploaded_file($tmp)) return false;
    $data = json_decode((string) file_get_contents($tmp), true);
    if (!is_array($data) || !isset($data['plugin'])) return false;
    $banners = [];
    if ($data['plugin'] === 'rneowp_banner' && isset($data['banners']) && is_array($data['banners'])) $banners = $data['banners'];
    if ($data['plugin'] === 'rneowp_xmasbaner' && isset($data['options']) && is_array($data['options'])) $banners = [$data['options']];
    $items = rneowp_banner_items(true);
    $count = count($items);
    foreach (array_slice($banners, 0, 50) as $banner) {
        if (!is_array($banner)) continue;
        $template = isset($banner['template']) && is_string($banner['template']) && isset(rneowp_banner_templates()[$banner['template']]) ? $banner['template'] : 'xmas';
        $values = rneowp_banner_from_template($template);
        foreach (rneowp_banner_options() as $name => $option) {
            if (isset($banner[$name]) && gettype($banner[$name]) === gettype($option[0])) $values[$name] = rneowp_banner_upgrade_text($banner[$name]);
        }
        if (isset($banner['custom_css']) && is_string($banner['custom_css'])) $values = rneowp_banner_upgrade_style(array_merge($values, ['custom_css' => rneowp_banner_upgrade_text($banner['custom_css'])]));
        $extra = isset($values['legacy_css']) ? ['legacy_css' => $values['legacy_css']] : [];
        $items[rneowp_banner_new_id()] = array_merge(rneowp_banner_sanitize_item($values), ['enabled' => '0', 'pages' => [], 'preview' => [], 'template' => $template], $extra);
    }
    if (count($items) === $count) return false;
    rneowp_banner_store($items);
    return true;
});
rneowp_banner_tool('stats', function() {
    rneowp_banner_clear_stats();
    return true;
});
add_action('rneowp_banner_purge', 'rneowp_banner_refresh', 10, 0);
register_activation_hook(RNEOWP_BANNER_FILE, function() {
    load_plugin_textdomain('rneo-seasonal-banners', false, dirname(plugin_basename(RNEOWP_BANNER_FILE)) . '/languages'); // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- Bundled translations.
    rneowp_banner_migrate();
    rneowp_banner_refresh();
});
add_action('pre_uninstall_plugin', function($plugin) {
    global $wpdb;
    if (!in_array($plugin, ['rneowp_banner/rneowp_banner.php', 'rneowp-banner/rneowp-banner.php'], true)) return;
    $rows = (array) $wpdb->get_results($wpdb->prepare("SELECT option_name, option_value, autoload FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like('rneowp_banner_') . '%'), ARRAY_A); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Daily counters and moving options need one atomic or bulk query.
    add_action('deleted_plugin', function($deleted) use ($plugin, $rows) {
        global $wpdb;
        if ($deleted !== $plugin) return;
        foreach ($rows as $row) $wpdb->replace($wpdb->options, $row); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Daily counters and moving options need one atomic or bulk query.
        wp_cache_flush();
        rneowp_banner_refresh();
    });
});
register_deactivation_hook(RNEOWP_BANNER_FILE, function() {
    rneowp_banner_clear_schedule();
    rneowp_banner_purge_cache();
});
function rneowp_banner_base_css() {
    $header = rneowp_banner_sanitize_selector(rneowp_banner_get('header'));
    $sticked = rneowp_banner_sanitize_selector(rneowp_banner_get('sticked'));
    $css = [
        '#rneowp_banner{display:block;left:0;position:fixed;top:0;transition:transform 0.4s ease-out;width:100%;z-index:4999;}',
        '#rneowp_banner.rneowp-closing{transform:translateY(-100%);}',
        'body.rneowp-closing-body{transition:margin-top 0.4s ease-out, margin-bottom 0.4s ease-out;}',
        '.admin-bar #rneowp_banner{top:32px;}',
        '@media screen and (max-width:782px){.admin-bar #rneowp_banner{top:46px;}}',
        '#rneowp_banner.rneowp-bottom, .admin-bar #rneowp_banner.rneowp-bottom{bottom:0;padding-bottom:env(safe-area-inset-bottom);top:auto;}',
        '#rneowp_banner.rneowp-bottom.rneowp-closing{transform:translateY(100%);}',
        '@media (prefers-reduced-motion:reduce){#rneowp_banner, #rneowp_banner *, body.rneowp-closing-body{transition:none!important;}}',
        '#rneowp_banner p{color:inherit;font:inherit;letter-spacing:inherit;margin:0;padding:0;text-align:inherit;text-shadow:inherit;text-transform:inherit;}',
        '#rneowp_banner p:not(:last-of-type){padding-bottom:15px;}',
        '#rneowp_banner .rneowp_banner-button{border-radius:4px;display:inline-block;font-weight:700;line-height:1.4;margin-top:14px;padding:9px 20px;text-decoration:none;transition:opacity 0.2s;}',
        '#rneowp_banner .rneowp_banner-button:hover{opacity:0.85;}',
        '#rneowp_banner .rneowp_banner-countdown{font-variant-numeric:tabular-nums;font-weight:700;line-height:1.4;margin:12px -4px 0;}',
        '#rneowp_banner .rneowp_banner-countdown span{border:1px solid currentColor;border-radius:4px;display:inline-block;margin:0 4px 4px;min-width:62px;padding:4px 10px;text-align:center;}',
        '#rneowp_banner .rneowp_banner-countdown small{font-size:0.75em;font-weight:400;}',
        '#rneowp_banner #close-rneowp_banner{background:none;border:0;cursor:pointer;line-height:0;margin:0;padding:0;position:absolute;right:18px;top:18px;transition:color 0.2s;}',
        '#rneowp_banner #close-rneowp_banner svg{height:14px;width:14px;}',
        '#rneowp_banner .rneowp_banner-text b, #rneowp_banner .rneowp_banner-text strong{font-weight:700;}',
    ];
    if ($header) $css[] = 'body:has(> #rneowp_banner.rneowp-visible:not(.rneowp-bottom)) :is(' . $header . '){box-shadow:none!important;height:auto!important;position:static!important;-moz-box-shadow:none!important;-webkit-box-shadow:none!important;}';
    if ($header && $sticked) $css[] = 'body:has(> #rneowp_banner.rneowp-visible:not(.rneowp-bottom)) :is(' . $header . ') :is(' . $sticked . '){z-index:5000;}';
    return implode("\n", $css);
}
function rneowp_banner_text_css($item) {
    $size = (int) $item['font_size'];
    $line = (int) $item['line_height'];
    $accent = (int) $item['accent_size'];
    $css = '#rneowp_banner .rneowp_banner-content{' . ($size ? 'font-size:' . $size . 'px;' : '') . 'line-height:' . ($line ? $line . 'px' : '1.6') . ';' . rneowp_banner_spacing_css($item['padding']) . 'text-align:' . $item['align'] . ';}';
    if ($item['accent_color'] !== '' || $accent) $css .= "\n" . '#rneowp_banner .rneowp_banner-text b, #rneowp_banner .rneowp_banner-text strong{' . ($item['accent_color'] !== '' ? 'color:' . $item['accent_color'] . ';' : '') . ($accent ? 'font-size:' . $accent . 'px;line-height:1.4;' : '') . '}';
    foreach ((array) $item['breakpoints'] as $point) {
        $background = ($point['bg_x'] !== '' ? 'background-position:' . $point['bg_x'] . 'px bottom;' : '') . ($point['bg_width'] !== '' ? 'background-size:' . $point['bg_width'] . 'px auto;' : '');
        $content = ($point['font_size'] !== '' ? 'font-size:' . $point['font_size'] . 'px;' : '') . ($point['line_height'] !== '' ? 'line-height:' . $point['line_height'] . 'px;' : '') . rneowp_banner_spacing_css($point['padding']);
        $rules = ($background ? '#rneowp_banner{' . $background . '}' : '') . ($content ? '#rneowp_banner .rneowp_banner-content{' . $content . '}' : '') . ($point['nobreaks'] === '1' ? '#rneowp_banner .rneowp_banner-content br{display:none!important;}' : '');
        if ($rules) $css .= "\n" . '@media (max-width:' . $point['width'] . '.98px){' . $rules . '}';
    }
    return $css;
}
function rneowp_banner_css($item) {
    $image = rneowp_banner_image($item['bgimage']);
    $mobile = rneowp_banner_image($item['bgimage_mobile']);
    $hover = $item['xcolor_hover'] !== '' ? $item['xcolor_hover'] : $item['xcolor'];
    $css = [
        '#rneowp_banner{background:' . ($image ? "url('" . $image . "') no-repeat scroll center bottom " : '') . $item['bgcolor'] . ';color:' . $item['fontcolor'] . ';}',
        $item['container'] == '1' ? '#rneowp_banner .container{position:relative;}' : '',
        '#rneowp_banner #close-rneowp_banner{color:' . $item['xcolor'] . ';right:' . (int) $item['close_right'] . 'px;top:' . (int) $item['close_top'] . 'px;}',
        '#rneowp_banner #close-rneowp_banner svg{height:' . ((int) $item['close_size'] ?: 14) . 'px;width:' . ((int) $item['close_size'] ?: 14) . 'px;}',
        '#rneowp_banner #close-rneowp_banner:hover, #rneowp_banner #close-rneowp_banner:focus-visible{color:' . $hover . ';}',
        '#rneowp_banner .rneowp_banner-button{' . ($item['btn_bg'] ? 'background:' . $item['btn_bg'] . ';' : '') . ($item['btn_color'] ? 'color:' . $item['btn_color'] . ';' : '') . '}',
        rneowp_banner_text_css($item),
        $mobile ? "@media (max-width:767.98px){#rneowp_banner{background-image:url('" . $mobile . "');background-position:center bottom;background-size:cover;}}" : '',
        $item['hide_mobile'] == '1' ? '@media (max-width:767.98px){#rneowp_banner{display:none!important;}}' : '',
        $item['hide_desktop'] == '1' ? '@media (min-width:768px){#rneowp_banner{display:none!important;}}' : '',
    ];
    return implode("\n", array_filter($css));
}
function rneowp_banner_markup($item) {
    $content = rneowp_banner_content($item);
    $text = $item['btn_text'];
    $url = $item['btn_url'];
    $button = '';
    if ($text !== '' && $url !== '') $button = '<a class="rneowp_banner-button" href="' . esc_url($url) . '"' . ($item['btn_blank'] == '1' ? ' target="_blank" rel="noopener"' : '') . '>' . esc_html($text) . '</a>';
    $end = $item['countdown'] == '1' ? rneowp_banner_timestamp($item, 'date_to') : 0;
    $countdown = $end ? '<div class="rneowp_banner-countdown" role="timer" data-end="' . $end . '"></div>' : '';
    return '<div id="rneowp_banner"' . ($item['position'] === 'bottom' ? ' class="rneowp-bottom"' : '') . '><div class="container"><button type="button" aria-label="' . esc_attr__('Close', 'rneo-seasonal-banners') . '" id="close-rneowp_banner"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 14 14"><path d="M13.707 1.707A1 1 0 0 0 12.293.293L7 5.586 1.707.293A1 1 0 0 0 .293 1.707L5.586 7 .293 12.293a1 1 0 1 0 1.414 1.414L7 8.414l5.293 5.293a1 1 0 0 0 1.414-1.414L8.414 7z"/></svg></button><div class="rneowp_banner-content"><div class="rneowp_banner-text">' . $content . '</div>' . $countdown . $button . '</div></div></div>';
}
add_action('init', function() {
    load_plugin_textdomain('rneo-seasonal-banners', false, dirname(plugin_basename(RNEOWP_BANNER_FILE)) . '/languages'); // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- Bundled translations.
    rneowp_banner_migrate();
    rneowp_banner_upgrade_items();
});
add_filter('show_admin_bar', function($show) {
    return rneowp_banner_is_frame() ? false : $show;
});
add_action('admin_menu', function(){
    add_theme_page(__('Seasonal Banners', 'rneo-seasonal-banners'), __('Seasonal Banners', 'rneo-seasonal-banners'), 'manage_options', 'rneowp_banner', 'rneowp_banner_settings_page');
});
add_action('admin_init', function() {
    if (get_option('rneowp_banner_version') !== RNEOWP_BANNER_VERSION . '@' . plugin_basename(RNEOWP_BANNER_FILE)) {
        update_option('rneowp_banner_version', RNEOWP_BANNER_VERSION . '@' . plugin_basename(RNEOWP_BANNER_FILE));
        rneowp_banner_refresh();
    }
    foreach (rneowp_banner_globals() as $name => $option) {
        register_setting('rneowp_banner_options', 'rneowp_banner_' . $name, ['sanitize_callback' => $option[1]]);
        add_action('update_option_rneowp_banner_' . $name, 'rneowp_banner_refresh', 10, 0);
        add_action('add_option_rneowp_banner_' . $name, 'rneowp_banner_refresh', 10, 0);
    }
});
add_action('admin_enqueue_scripts', function($hook) {
    if ($hook !== 'appearance_page_rneowp_banner') return;
    wp_enqueue_style('wp-color-picker');
    wp_enqueue_media();
    $item = rneowp_banner_edited();
	wp_enqueue_style( 'rneowp_banner-admin', plugins_url('assets/css/rneo-seasonal-banners.css', RNEOWP_BANNER_FILE), [], rneowp_banner_asset_version('assets/css/rneo-seasonal-banners.css'));
    wp_enqueue_script('rneowp_banner-admin', plugins_url('assets/js/rneo-seasonal-banners.js', RNEOWP_BANNER_FILE), ['wp-color-picker', 'jquery', 'jquery-ui-sortable'], rneowp_banner_asset_version('assets/js/rneo-seasonal-banners.js'), true);
    wp_localize_script('rneowp_banner-admin', 'rneowp_banner_l10n', [
        'title' => __('Choose an image from the media library', 'rneo-seasonal-banners'),
        'button' => __('Use this image', 'rneo-seasonal-banners'),
        'sample' => $item ? ['url' => add_query_arg(['rneowp_banner_frame' => wp_create_nonce('rneowp_banner_frame'), 'rneowp_banner_id' => $item['id']], home_url('/')), 'css' => rneowp_banner_base_css(), 'html' => rneowp_banner_markup($item), 'now' => current_time('Y-m-d\TH:i:s')] : [],
    ]);
});
function rneowp_banner_field_switch($name, $label, $checked, $description = '') {
?>
    <div class="rneowp-row">
        <label class="rneowp-label" for="rneowp_banner_<?php echo esc_attr($name); ?>"><?php echo esc_html($label); ?></label>
        <div class="rneowp-field">
            <label class="rneowp-switch"><input type="checkbox" id="rneowp_banner_<?php echo esc_attr($name); ?>" name="rneowp_banner_<?php echo esc_attr($name); ?>" value="1" <?php checked($checked); ?> /><span class="rneowp-slider"></span></label>
            <?php if ($description): ?><p class="description"><?php echo esc_html($description); ?></p><?php endif; ?>
        </div>
    </div>
<?php
}
function rneowp_banner_field_color($name, $label, $description = '') {
?>
    <div class="rneowp-row">
        <div class="rneowp-label"><?php echo esc_html($label); ?></div>
        <div class="rneowp-field">
            <input type="text" id="rneowp_banner_<?php echo esc_attr($name); ?>" name="rneowp_banner_<?php echo esc_attr($name); ?>" class="rneowp-color-field" value="<?php echo esc_attr(rneowp_banner_value($name)); ?>" data-default-color="<?php echo esc_attr(rneowp_banner_options()[$name][0]); ?>" />
            <?php if ($description): ?><p class="description"><?php echo esc_html($description); ?></p><?php endif; ?>
        </div>
    </div>
<?php
}
function rneowp_banner_field_date($name, $label, $description) {
?>
    <div class="rneowp-row">
        <label class="rneowp-label" for="rneowp_banner_<?php echo esc_attr($name); ?>"><?php echo esc_html($label); ?></label>
        <div class="rneowp-field">
            <input type="datetime-local" id="rneowp_banner_<?php echo esc_attr($name); ?>" name="rneowp_banner_<?php echo esc_attr($name); ?>" value="<?php echo esc_attr(rneowp_banner_value($name)); ?>" />
            <p class="description"><?php echo esc_html($description); ?></p>
        </div>
    </div>
<?php
}
function rneowp_banner_field_image($name, $label, $description = '') {
    $url = esc_url(rneowp_banner_value($name));
?>
    <div class="rneowp-row">
        <label class="rneowp-label" for="rneowp_banner_<?php echo esc_attr($name); ?>"><?php echo esc_html($label); ?></label>
        <div class="rneowp-field">
            <div class="rneowp-image">
                <input type="text" id="rneowp_banner_<?php echo esc_attr($name); ?>" name="rneowp_banner_<?php echo esc_attr($name); ?>" value="<?php echo esc_url($url); ?>" />
                <button type="button" class="button rneowp-upload"><?php esc_html_e('Choose from library', 'rneo-seasonal-banners'); ?></button>
                <button type="button" class="button rneowp-remove"<?php echo $url ? '' : ' style="display:none;"'; ?>><?php esc_html_e('Delete', 'rneo-seasonal-banners'); ?></button>
            </div>
            <?php if ($description): ?><p class="description"><?php echo esc_html($description); ?></p><?php endif; ?>
        </div>
    </div>
<?php
}
function rneowp_banner_breakpoint($index, $point) {
    $fields = [
        'width' => [__('Up to screen width (px):', 'rneo-seasonal-banners'), 'number', '200', '3000'],
        'font_size' => [__('Font size (px):', 'rneo-seasonal-banners'), 'number', '1', '99'],
        'line_height' => [__('Line height (px):', 'rneo-seasonal-banners'), 'number', '1', '199'],
        'padding' => [__('Inner spacing (px):', 'rneo-seasonal-banners'), 'text', '', ''],
        'bg_x' => [__('Background image shift (px):', 'rneo-seasonal-banners'), 'number', '-3000', '3000'],
        'bg_width' => [__('Background image width (px):', 'rneo-seasonal-banners'), 'number', '1', '3000'],
    ];
    $id = 'rneowp_banner_point_' . $index . '_';
    $name = 'rneowp_banner_breakpoints[' . $index . ']';
?>
    <div class="rneowp-breakpoint">
        <?php foreach ($fields as $key => $field): ?>
            <div class="rneowp-row">
                <label class="rneowp-label" for="<?php echo esc_attr($id . $key); ?>"><?php echo esc_html($field[0]); ?></label>
                <div class="rneowp-field"><input type="<?php echo esc_attr($field[1]); ?>" id="<?php echo esc_attr($id . $key); ?>" name="<?php echo esc_attr($name . '[' . $key . ']'); ?>" data-key="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($point[$key]); ?>"<?php if ($field[1] === 'number'): ?> min="<?php echo esc_attr($field[2]); ?>" max="<?php echo esc_attr($field[3]); ?>" step="1"<?php endif; ?><?php echo $key === 'width' ? ' required' : ''; ?> /><?php if ($key === 'padding'): ?><p class="description"><?php esc_html_e('1 to 4 numbers, like in CSS: top right bottom left.', 'rneo-seasonal-banners'); ?></p><?php endif; ?><?php if ($key === 'bg_x'): ?><p class="description"><?php esc_html_e('Negative: to the left. The background image on phones is used instead up to 767 px, if set.', 'rneo-seasonal-banners'); ?></p><?php endif; ?></div>
            </div>
        <?php endforeach; ?>
        <div class="rneowp-row">
            <label class="rneowp-label" for="<?php echo esc_attr($id . 'nobreaks'); ?>"><?php esc_html_e('Ignore line breaks:', 'rneo-seasonal-banners'); ?></label>
            <div class="rneowp-field"><label class="rneowp-switch"><input type="checkbox" id="<?php echo esc_attr($id . 'nobreaks'); ?>" name="<?php echo esc_attr($name . '[nobreaks]'); ?>" data-key="nobreaks" value="1" <?php checked($point['nobreaks'], '1'); ?> /><span class="rneowp-slider"></span></label></div>
        </div>
        <p class="rneowp-actions"><button type="button" class="button rneowp-remove-point"><?php esc_html_e('Remove breakpoint', 'rneo-seasonal-banners'); ?></button></p>
    </div>
<?php
}
function rneowp_banner_field_number($name, $label, $description, $max = 99) {
?>
    <div class="rneowp-row">
        <label class="rneowp-label" for="rneowp_banner_<?php echo esc_attr($name); ?>"><?php echo esc_html($label); ?></label>
        <div class="rneowp-field">
            <input type="number" id="rneowp_banner_<?php echo esc_attr($name); ?>" name="rneowp_banner_<?php echo esc_attr($name); ?>" min="0" max="<?php echo (int) $max; ?>" step="1" value="<?php echo esc_attr(rneowp_banner_value($name)); ?>" />
            <p class="description"><?php echo esc_html($description); ?></p>
        </div>
    </div>
<?php
}
function rneowp_banner_field_text($name, $label, $description) {
?>
    <div class="rneowp-row">
        <label class="rneowp-label" for="rneowp_banner_<?php echo esc_attr($name); ?>"><?php echo esc_html($label); ?></label>
        <div class="rneowp-field">
            <input type="text" class="rneowp-wide" id="rneowp_banner_<?php echo esc_attr($name); ?>" name="rneowp_banner_<?php echo esc_attr($name); ?>" value="<?php echo esc_attr(rneowp_banner_value($name)); ?>" placeholder="<?php echo esc_attr($name === 'name' ? '' : (isset(rneowp_banner_globals()[$name]) ? rneowp_banner_globals()[$name][0] : rneowp_banner_options()[$name][0])); ?>" />
            <?php if ($description): ?><p class="description"><?php echo esc_html($description); ?></p><?php endif; ?>
        </div>
    </div>
<?php
}
function rneowp_banner_asset_version($file) {
    return RNEOWP_BANNER_VERSION . '.' . (int) @filemtime(dirname(RNEOWP_BANNER_FILE) . '/' . $file);
}
function rneowp_banner_changelog() {
    $file = dirname(RNEOWP_BANNER_FILE) . '/CHANGELOG.md';
    $lines = is_readable($file) ? file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
    $html = '';
    $started = false;
    $list = false;
    foreach ($lines as $line) {
        $line = trim($line);
        if (strpos($line, '## ') === 0) $started = true;
        if (!$started || $line === '') continue;
        $item = strpos($line, '- ') === 0;
        if ($list && !$item) $html .= '</ul>';
        if (!$list && $item) $html .= '<ul>';
        $list = $item;
        if ($item) $html .= '<li>' . esc_html(substr($line, 2)) . '</li>';
        elseif (strpos($line, '### ') === 0) $html .= '<h4>' . esc_html(substr($line, 4)) . '</h4>';
        elseif (strpos($line, '## ') === 0) $html .= '<h3>' . esc_html(str_replace(['[', ']'], '', substr($line, 3))) . '</h3>';
        else $html .= '<p>' . esc_html($line) . '</p>';
    }
    return $html . ($list ? '</ul>' : '');
}
function rneowp_banner_statuses() {
    return [
        'disabled' => __('Disabled', 'rneo-seasonal-banners'),
        'invalid' => __('End date before the start date', 'rneo-seasonal-banners'),
        'ended' => __('Ended', 'rneo-seasonal-banners'),
        'scheduled' => __('Waiting for the start date', 'rneo-seasonal-banners'),
        'active' => __('Visible to visitors', 'rneo-seasonal-banners'),
    ];
}
function rneowp_banner_page_head($title, $badges, $item = null) {
    $messages = [
        'save' => __('Settings saved.', 'rneo-seasonal-banners'),
        'add' => __('Banner added. It is disabled.', 'rneo-seasonal-banners'),
        'duplicate' => __('Copy created. It is disabled.', 'rneo-seasonal-banners'),
        'delete' => __('Banner deleted.', 'rneo-seasonal-banners'),
        'toggle' => __('Banner status changed.', 'rneo-seasonal-banners'),
        'up' => __('Order changed.', 'rneo-seasonal-banners'),
        'down' => __('Order changed.', 'rneo-seasonal-banners'),
        'order' => __('Order changed.', 'rneo-seasonal-banners'),
        'reset' => __('Default settings restored.', 'rneo-seasonal-banners'),
        'import' => __('Banners imported. They are disabled.', 'rneo-seasonal-banners'),
        'stats' => __('Statistics cleared.', 'rneo-seasonal-banners'),
        'error' => __('The file could not be imported. Choose a file exported from this plugin.', 'rneo-seasonal-banners'),
        'missing' => __('This banner no longer exists.', 'rneo-seasonal-banners'),
    ];
    $done = !isset($_GET['settings-updated']) && isset($_GET['rneowp_done']) && is_string($_GET['rneowp_done']) ? sanitize_key(wp_unslash($_GET['rneowp_done'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only, changes nothing.
    if (!isset($messages[$done])) $done = '';
?>
        <?php rneowp_banner_inline_script((string) file_get_contents(dirname(RNEOWP_BANNER_FILE) . '/assets/js/rneo-seasonal-banners-colors.js')); ?>
        <h1 class="screen-reader-text"><?php echo esc_html($title); ?></h1>
        <hr class="wp-header-end">
        <?php settings_errors(); ?>
        <?php if ($done): ?><div class="notice notice-<?php echo in_array($done, ['error', 'missing'], true) ? 'error' : 'success'; ?> is-dismissible"><p><?php echo esc_html($messages[$done]); ?></p></div><?php endif; ?>
        <div class="rneowp-header"<?php if ($item): ?> style="background:<?php echo esc_attr($item['bgcolor']); ?>;color:<?php echo esc_attr($item['fontcolor']); ?>;"<?php endif; ?>>
            <?php if ($item): ?><span class="rneowp-logo rneowp-logo-item" style="background:<?php echo esc_attr($item['fontcolor']); ?>;color:<?php echo esc_attr($item['bgcolor']); ?>;"><?php echo wp_kses(rneowp_banner_icon($item['template']), rneowp_banner_icon_tags()); ?></span>
            <?php else: ?><span class="dashicons dashicons-format-image rneowp-logo"></span><?php endif; ?>
            <div class="rneowp-heading">
                <div class="rneowp-title"><?php echo esc_html($title); ?> <span class="rneowp-version"><?php echo esc_html(RNEOWP_BANNER_VERSION); ?></span></div>
                <div class="rneowp-badges">
                    <?php foreach ($badges as $class => $badge): ?><span class="rneowp-badge rneowp-<?php echo esc_attr($class); ?>"><?php echo esc_html($badge); ?></span> <?php endforeach; ?>
                </div>
            </div>
            <?php if ($item): ?><a class="rneowp-visit" href="<?php echo esc_url(admin_url('themes.php?page=rneowp_banner')); ?>"><span class="dashicons dashicons-arrow-left-alt"></span> <?php esc_html_e('All banners', 'rneo-seasonal-banners'); ?></a><?php endif; ?>
            <a class="rneowp-visit" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener"><span class="dashicons dashicons-external"></span> <?php esc_html_e('View site', 'rneo-seasonal-banners'); ?></a>
        </div>
<?php
}
function rneowp_banner_settings_page() {
    $item = rneowp_banner_edited();
    if ($item) rneowp_banner_edit_page($item);
    else rneowp_banner_list_page();
}
function rneowp_banner_same_place($a, $b) {
    $pages = [array_map('intval', (array) $a['pages']), array_map('intval', (array) $b['pages'])];
    $where = [$a['where'], $b['where']];
    if (in_array('all', $where, true)) return !($where[0] === 'only' && !$pages[0]) && !($where[1] === 'only' && !$pages[1]);
    $front = (int) get_option('page_on_front');
    foreach ([0, 1] as $i) {
        if ($where[$i] !== 'front') continue;
        $other = 1 - $i;
        if ($where[$other] === 'front') return true;
        $listed = $front && in_array($front, $pages[$other], true);
        return $where[$other] === 'only' ? $listed : !$listed;
    }
    if ($where[0] === 'only' && $where[1] === 'only') return (bool) array_intersect($pages[0], $pages[1]);
    if ($where[0] === 'only') return (bool) array_diff($pages[0], $pages[1]);
    if ($where[1] === 'only') return (bool) array_diff($pages[1], $pages[0]);
    return true;
}
function rneowp_banner_overlaps($items) {
    $overlaps = [];
    $checked = [];
    foreach ($items as $id => $item) {
        if (!in_array(rneowp_banner_status($item), ['active', 'scheduled'], true)) continue;
        $from = rneowp_banner_timestamp($item, 'date_from');
        $to = rneowp_banner_timestamp($item, 'date_to');
        foreach ($checked as $other) {
            $dates = (!$to || $other['from'] < $to) && (!$other['to'] || $from < $other['to']);
            $phone = $item['hide_mobile'] != '1' && $other['item']['hide_mobile'] != '1';
            $desktop = $item['hide_desktop'] != '1' && $other['item']['hide_desktop'] != '1';
            if ($dates && ($phone || $desktop) && rneowp_banner_same_place($item, $other['item'])) $overlaps[$id][] = $other['item']['name'];
        }
        $checked[] = ['item' => $item, 'from' => $from, 'to' => $to];
    }
    return $overlaps;
}
function rneowp_banner_list_page() {
    $items = rneowp_banner_items(true);
    $overlaps = rneowp_banner_overlaps($items);
    $statuses = rneowp_banner_statuses();
    $stats = rneowp_banner_stats();
    $counts = array_count_values(array_map('rneowp_banner_status', $items));
    $active = isset($counts['active']) ? $counts['active'] : 0;
    /* translators: %d: number of banners */
    $badges = [$active ? 'active' : 'disabled' => sprintf(__('Visible to visitors: %d', 'rneo-seasonal-banners'), $active)];
    /* translators: %d: number of banners */
    if (isset($counts['scheduled'])) $badges['scheduled'] = sprintf(__('Scheduled: %d', 'rneo-seasonal-banners'), $counts['scheduled']);
    $tabs = [
        'banners' => ['images-alt2', __('Banners', 'rneo-seasonal-banners')],
        'theme' => ['admin-appearance', __('Theme header', 'rneo-seasonal-banners')],
        'stats' => ['chart-bar', __('Statistics', 'rneo-seasonal-banners')],
        'tools' => ['admin-tools', __('Tools', 'rneo-seasonal-banners')],
        'changes' => ['list-view', __('Changes', 'rneo-seasonal-banners')],
        'info' => ['info', __('Information', 'rneo-seasonal-banners')],
    ];
?>
    <div id="rneowp_banner_option" class="wrap" data-page="list">
        <?php rneowp_banner_page_head(__('Seasonal Banners', 'rneo-seasonal-banners'), $badges); ?>
        <form method="post" action="options.php" id="rneowp_banner_form">
            <?php settings_fields('rneowp_banner_options'); ?>
            <div class="rneowp-tabs" role="tablist">
                <?php foreach ($tabs as $id => $tab): ?>
                    <button type="button" role="tab" class="rneowp-tab" id="rneowp-tab-<?php echo esc_attr($id); ?>" data-tab="<?php echo esc_attr($id); ?>" aria-controls="rneowp-panel-<?php echo esc_attr($id); ?>"><span class="dashicons dashicons-<?php echo esc_attr($tab[0]); ?>"></span> <?php echo esc_html($tab[1]); ?></button>
                <?php endforeach; ?>
            </div>
            <div class="rneowp-panels">
                <div class="rneowp-panel" role="tabpanel" id="rneowp-panel-banners" data-tab="banners" aria-labelledby="rneowp-tab-banners">
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Your banners', 'rneo-seasonal-banners'); ?> <small><?php esc_html_e('One banner is shown at a time: the first on the list that fits the page, the device and the dates and was not closed.', 'rneo-seasonal-banners'); ?></small></h2>
                        <?php if (!$items): ?><p class="description"><?php esc_html_e('No banners yet. Add the first one below.', 'rneo-seasonal-banners'); ?></p><?php endif; ?>
                        <div class="rneowp-items">
                        <?php $position = 0; foreach ($items as $id => $item): $position++; $status = rneowp_banner_status($item); ?>
                            <div class="rneowp-item" data-id="<?php echo esc_attr($id); ?>">
                                <?php if (count($items) > 1): ?><span class="dashicons dashicons-move rneowp-handle" title="<?php esc_attr_e('Drag to change the order', 'rneo-seasonal-banners'); ?>" aria-hidden="true"></span><?php endif; ?>
                                <span class="rneowp-color" style="background:<?php echo esc_attr($item['bgcolor']); ?>;color:<?php echo esc_attr($item['fontcolor']); ?>;"><?php echo wp_kses(rneowp_banner_icon($item['template']), rneowp_banner_icon_tags()); ?></span>
                                <div class="rneowp-item-main">
                                    <a class="rneowp-item-name" href="<?php echo esc_url(admin_url('themes.php?page=rneowp_banner&banner=' . $id)); ?>"><?php echo esc_html($item['name']); ?></a>
                                    <span class="rneowp-badge rneowp-<?php echo esc_attr($status); ?>"><?php echo esc_html($statuses[$status]); ?></span>
                                    <?php if (rneowp_banner_is_preview($item)): ?><span class="rneowp-badge rneowp-preview"><?php esc_html_e('Preview for me', 'rneo-seasonal-banners'); ?></span><?php endif; ?>
                                    <?php if ($item['date_from'] || $item['date_to']): ?><div class="rneowp-item-dates"><?php echo esc_html(str_replace('T', ' ', ($item['date_from'] ? rneowp_banner_date($item, 'date_from') : '…') . ' – ' . ($item['date_to'] ? rneowp_banner_date($item, 'date_to') : '…'))); ?><?php if ($item['yearly'] == '1' && $item['date_from'] && $item['date_to']): ?> · <?php esc_html_e('every year', 'rneo-seasonal-banners'); ?><?php endif; ?></div><?php endif; ?>
                                    <?php if (isset($stats[$id])): ?><div class="rneowp-item-dates"><?php echo esc_html(rneowp_banner_stats_summary(rneowp_banner_stats_since($stats[$id], 30))); ?></div><?php endif; ?>
                                    <?php if (isset($overlaps[$id])): ?><div class="rneowp-item-warning"><?php /* translators: %s: banner names */ echo esc_html(sprintf(__('Overlaps with: %s. The banner higher on the list is shown first.', 'rneo-seasonal-banners'), implode(', ', $overlaps[$id]))); ?></div><?php endif; ?>
                                </div>
                                <div class="rneowp-item-actions">
                                    <a class="button rneowp-main" href="<?php echo esc_url(admin_url('themes.php?page=rneowp_banner&banner=' . $id)); ?>"><?php esc_html_e('Edit', 'rneo-seasonal-banners'); ?></a>
                                    <button type="submit" class="button" form="rneowp_banner_toggle" name="id" value="<?php echo esc_attr($id); ?>"><?php echo esc_html($item['enabled'] == '1' ? __('Disable', 'rneo-seasonal-banners') : __('Enable', 'rneo-seasonal-banners')); ?></button>
                                    <?php if (count($items) > 1): ?>
                                        <button type="submit" class="button rneowp-icon" form="rneowp_banner_up" name="id" value="<?php echo esc_attr($id); ?>" title="<?php esc_attr_e('Move up', 'rneo-seasonal-banners'); ?>" aria-label="<?php esc_attr_e('Move up', 'rneo-seasonal-banners'); ?>" <?php disabled($position, 1); ?>><span class="dashicons dashicons-arrow-up-alt2"></span></button>
                                        <button type="submit" class="button rneowp-icon" form="rneowp_banner_down" name="id" value="<?php echo esc_attr($id); ?>" title="<?php esc_attr_e('Move down', 'rneo-seasonal-banners'); ?>" aria-label="<?php esc_attr_e('Move down', 'rneo-seasonal-banners'); ?>" <?php disabled($position, count($items)); ?>><span class="dashicons dashicons-arrow-down-alt2"></span></button>
                                    <?php endif; ?>
                                    <button type="submit" class="button rneowp-icon" form="rneowp_banner_duplicate" name="id" value="<?php echo esc_attr($id); ?>" title="<?php esc_attr_e('Duplicate', 'rneo-seasonal-banners'); ?>" aria-label="<?php esc_attr_e('Duplicate', 'rneo-seasonal-banners'); ?>"><span class="dashicons dashicons-admin-page"></span></button>
                                    <button type="submit" class="button rneowp-icon rneowp-delete" form="rneowp_banner_delete" name="id" value="<?php echo esc_attr($id); ?>" title="<?php esc_attr_e('Delete banner', 'rneo-seasonal-banners'); ?>" aria-label="<?php esc_attr_e('Delete banner', 'rneo-seasonal-banners'); ?>" data-confirm="<?php esc_attr_e('Delete this banner? This cannot be undone.', 'rneo-seasonal-banners'); ?>"><span class="dashicons dashicons-trash"></span></button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Add a banner', 'rneo-seasonal-banners'); ?> <small><?php esc_html_e('Choose a template. Everything can be changed later.', 'rneo-seasonal-banners'); ?></small></h2>
                        <div class="rneowp-templates">
                            <?php foreach (rneowp_banner_templates() as $template => $data): $colors = array_merge(rneowp_banner_defaults(), $data[1]); ?>
                                <button type="submit" class="rneowp-template" form="rneowp_banner_add" name="template" value="<?php echo esc_attr($template); ?>" style="background:<?php echo esc_attr($colors['bgcolor']); ?>;color:<?php echo esc_attr($colors['fontcolor']); ?>;"><?php echo wp_kses(rneowp_banner_icon($template), rneowp_banner_icon_tags()); ?><span><?php echo esc_html($data[0]); ?></span></button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="rneowp-panel" role="tabpanel" id="rneowp-panel-theme" data-tab="theme" aria-labelledby="rneowp-tab-theme">
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Theme header', 'rneo-seasonal-banners'); ?> <small><?php esc_html_e('CSS selectors. Empty: off.', 'rneo-seasonal-banners'); ?></small></h2>
                        <?php rneowp_banner_field_text('sticky', __('Sticky element:', 'rneo-seasonal-banners'), __('Moved below the banner while it is visible.', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_text('header', __('Header with a fixed height:', 'rneo-seasonal-banners'), __('Gets automatic height and a static position.', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_text('sticked', __('Sticky bar in the header:', 'rneo-seasonal-banners'), __('Displayed above the banner.', 'rneo-seasonal-banners')); ?>
                    </div>
                </div>
                <div class="rneowp-panel" role="tabpanel" id="rneowp-panel-stats" data-tab="stats" aria-labelledby="rneowp-tab-stats">
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Statistics', 'rneo-seasonal-banners'); ?></h2>
                        <?php rneowp_banner_field_switch('stats', __('Count views and closings:', 'rneo-seasonal-banners'), rneowp_banner_get('stats') == '1', __('Only daily totals are stored, without personal data or cookies. Each view sends one request to the server. Administrators are not counted.', 'rneo-seasonal-banners')); ?>
                    </div>
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Results', 'rneo-seasonal-banners'); ?> <small><?php esc_html_e('Last 30 days', 'rneo-seasonal-banners'); ?></small></h2>
                        <?php if ($stats): ?>
                            <table class="rneowp-stats">
                                <thead><tr><th scope="col"><?php esc_html_e('Banner', 'rneo-seasonal-banners'); ?></th><th scope="col"><?php esc_html_e('Views', 'rneo-seasonal-banners'); ?></th><th scope="col"><?php esc_html_e('Closings', 'rneo-seasonal-banners'); ?></th><th scope="col"><?php esc_html_e('Button clicks', 'rneo-seasonal-banners'); ?></th></tr></thead>
                                <tbody>
                                    <?php foreach ($items as $id => $item) echo wp_kses_post(rneowp_banner_stats_row($item['name'], isset($stats[$id]) ? rneowp_banner_stats_since($stats[$id], 30) : [])); ?>
                                </tbody>
                            </table>
                            <p class="rneowp-actions"><button type="submit" class="button" form="rneowp_banner_stats_clear" data-confirm="<?php esc_attr_e('Clear all statistics?', 'rneo-seasonal-banners'); ?>"><?php esc_html_e('Clear statistics', 'rneo-seasonal-banners'); ?></button></p>
                        <?php else: ?>
                            <p class="description"><?php esc_html_e('No data yet.', 'rneo-seasonal-banners'); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="rneowp-panel" role="tabpanel" id="rneowp-panel-tools" data-tab="tools" aria-labelledby="rneowp-tab-tools">
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Export', 'rneo-seasonal-banners'); ?></h2>
                        <p class="description"><?php esc_html_e('Saves all banners to a file. Enabling, the lists of pages and statistics are not included.', 'rneo-seasonal-banners'); ?></p>
                        <p class="rneowp-actions"><button type="submit" class="button" form="rneowp_banner_export"><?php esc_html_e('Download file', 'rneo-seasonal-banners'); ?></button></p>
                    </div>
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Import', 'rneo-seasonal-banners'); ?></h2>
                        <p class="description"><?php esc_html_e('Adds the banners from the file to the list as disabled. Existing banners stay unchanged. Images keep the addresses from the source site. Files from the Xmas Banner plugin are also accepted.', 'rneo-seasonal-banners'); ?></p>
                        <p class="rneowp-actions"><input type="file" name="rneowp_banner_file" accept=".json,application/json" form="rneowp_banner_import" required> <button type="submit" class="button" form="rneowp_banner_import"><?php esc_html_e('Import banners', 'rneo-seasonal-banners'); ?></button></p>
                    </div>
                </div>
                <div class="rneowp-panel" role="tabpanel" id="rneowp-panel-changes" data-tab="changes" aria-labelledby="rneowp-tab-changes">
                    <div class="rneowp-card rneowp-changelog">
                        <h2><?php esc_html_e('Changes', 'rneo-seasonal-banners'); ?></h2>
                        <?php echo wp_kses_post(rneowp_banner_changelog()); ?>
                    </div>
                </div>
                <div class="rneowp-panel" role="tabpanel" id="rneowp-panel-info" data-tab="info" aria-labelledby="rneowp-tab-info">
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Information', 'rneo-seasonal-banners'); ?></h2>
                        <div class="rneowp-row"><div class="rneowp-label"><?php esc_html_e('Version:', 'rneo-seasonal-banners'); ?></div><div class="rneowp-field"><?php echo esc_html(RNEOWP_BANNER_VERSION); ?></div></div>
                        <div class="rneowp-row"><div class="rneowp-label"><?php esc_html_e('Manual:', 'rneo-seasonal-banners'); ?></div><div class="rneowp-field"><a href="<?php echo esc_url(plugins_url('readme_pl.pdf', RNEOWP_BANNER_FILE)); ?>" target="_blank" rel="noopener">PDF (PL)</a> &nbsp; <a href="<?php echo esc_url(plugins_url('readme_en.pdf', RNEOWP_BANNER_FILE)); ?>" target="_blank" rel="noopener">PDF (EN)</a></div></div>
                    </div>
                </div>
            </div>
            <div class="rneowp-save" data-tabs="theme stats"><?php submit_button(__('Save settings', 'rneo-seasonal-banners'), 'primary', 'submit', false); ?></div>
        </form>
        <?php foreach (['add' => 'add', 'toggle' => 'toggle', 'up' => 'up', 'down' => 'down', 'order' => 'order', 'duplicate' => 'duplicate', 'delete' => 'delete', 'export' => 'export', 'import' => 'import', 'stats_clear' => 'stats'] as $form => $action): ?>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="rneowp_banner_<?php echo esc_attr($form); ?>" class="rneowp-tool" data-action="<?php echo esc_attr($action); ?>"<?php echo $action === 'import' ? ' enctype="multipart/form-data"' : ''; ?>>
                <input type="hidden" name="action" value="rneowp_banner_<?php echo esc_attr($action); ?>">
                <?php if ($action === 'order'): ?><input type="hidden" name="order" value=""><?php endif; ?>
                <?php wp_nonce_field('rneowp_banner_' . $action, '_wpnonce', false); ?>
            </form>
        <?php endforeach; ?>
    </div>
<?php
}
function rneowp_banner_edit_page($item) {
    $statuses = rneowp_banner_statuses();
    $status = rneowp_banner_status($item);
    $badges = [$status => $statuses[$status]];
    if (rneowp_banner_is_preview($item)) $badges['preview'] = __('Preview is on: you can see the banner.', 'rneo-seasonal-banners');
    $all = rneowp_banner_stats();
    $stats = isset($all[$item['id']]) ? $all[$item['id']] : [];
    $tabs = [
        'display' => ['visibility', __('Display', 'rneo-seasonal-banners')],
        'schedule' => ['calendar-alt', __('Schedule', 'rneo-seasonal-banners')],
        'look' => ['art', __('Appearance', 'rneo-seasonal-banners')],
        'content' => ['edit', __('Content', 'rneo-seasonal-banners')],
        'stats' => ['chart-bar', __('Statistics', 'rneo-seasonal-banners')],
        'tools' => ['admin-tools', __('Tools', 'rneo-seasonal-banners')],
    ];
    $where = $item['where'];
    $pages = array_map('intval', (array) $item['pages']);
    $list = get_pages(['post_status' => 'publish,private']);
    $list = is_array($list) ? $list : [];
    foreach (array_diff($pages, array_map('intval', wp_list_pluck($list, 'ID'))) as $id) {
        $page = get_post($id);
        if ($page && $page->post_status !== 'trash') $list[] = $page;
    }
?>
    <div id="rneowp_banner_option" class="wrap" data-page="edit">
        <?php rneowp_banner_page_head($item['name'], $badges, $item); ?>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="rneowp_banner_form">
            <input type="hidden" name="action" value="rneowp_banner_save">
            <input type="hidden" name="id" value="<?php echo esc_attr($item['id']); ?>">
            <?php wp_nonce_field('rneowp_banner_save'); ?>
            <div class="rneowp-tabs" role="tablist">
                <?php foreach ($tabs as $id => $tab): ?>
                    <button type="button" role="tab" class="rneowp-tab" id="rneowp-tab-<?php echo esc_attr($id); ?>" data-tab="<?php echo esc_attr($id); ?>" aria-controls="rneowp-panel-<?php echo esc_attr($id); ?>"><span class="dashicons dashicons-<?php echo esc_attr($tab[0]); ?>"></span> <?php echo esc_html($tab[1]); ?></button>
                <?php endforeach; ?>
            </div>
            <div class="rneowp-card rneowp-sample-card">
                <div class="rneowp-sample-head">
                    <h2><?php esc_html_e('Banner preview', 'rneo-seasonal-banners'); ?> <small id="rneowp_banner_note_site" style="display:none;"><?php esc_html_e('Exactly as on the site, with the theme styles.', 'rneo-seasonal-banners'); ?></small><small id="rneowp_banner_note_plain" style="display:none;"><?php esc_html_e('The site could not be loaded: preview without the theme styles.', 'rneo-seasonal-banners'); ?></small></h2>
                    <div class="rneowp-devices">
                        <button type="button" class="rneowp-device" data-width="1920" aria-pressed="false"><span class="dashicons dashicons-welcome-view-site"></span> <?php esc_html_e('Large screen', 'rneo-seasonal-banners'); ?> <small>1920px</small></button>
                        <button type="button" class="rneowp-device" data-width="1200" aria-pressed="true"><span class="dashicons dashicons-desktop"></span> <?php esc_html_e('Desktop', 'rneo-seasonal-banners'); ?> <small>1200px</small></button>
                        <button type="button" class="rneowp-device" data-width="768" aria-pressed="false"><span class="dashicons dashicons-tablet"></span> <?php esc_html_e('Tablet', 'rneo-seasonal-banners'); ?> <small>768px</small></button>
                        <button type="button" class="rneowp-device" data-width="390" aria-pressed="false"><span class="dashicons dashicons-smartphone"></span> <?php esc_html_e('Phone', 'rneo-seasonal-banners'); ?> <small>390px</small></button>
                    </div>
                </div>
                <div id="rneowp_banner_sample"><iframe id="rneowp_banner_frame" sandbox="allow-same-origin" title="<?php esc_attr_e('Banner preview', 'rneo-seasonal-banners'); ?>"></iframe><p id="rneowp_banner_hidden" style="display:none;"><?php esc_html_e('The banner is hidden at this width.', 'rneo-seasonal-banners'); ?></p></div>
            </div>
            <?php if (!empty($item['legacy_css'])): ?>
                <div class="notice notice-warning rneowp-legacy">
                    <p><?php esc_html_e('Custom CSS is no longer supported in the banner settings. Your previous code is shown below and is no longer used. You can copy it to Appearance > Customize > Additional CSS. It disappears after you save this banner.', 'rneo-seasonal-banners'); ?></p>
                    <textarea readonly rows="8"><?php echo esc_textarea($item['legacy_css']); ?></textarea>
                </div>
            <?php endif; ?>
            <div class="rneowp-panels">
                <div class="rneowp-panel" role="tabpanel" id="rneowp-panel-display" data-tab="display" aria-labelledby="rneowp-tab-display">
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Visibility', 'rneo-seasonal-banners'); ?></h2>
                        <?php rneowp_banner_field_text('name', __('Banner name:', 'rneo-seasonal-banners'), __('Visible only in the panel.', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_switch('enabled', __('Enable banner:', 'rneo-seasonal-banners'), $item['enabled'] == '1'); ?>
                        <?php rneowp_banner_field_switch('preview', __('Preview only for me:', 'rneo-seasonal-banners'), rneowp_banner_is_preview($item), __('Your account sees the banner even when it is disabled or outside the dates. Each administrator has their own switch. Closing the banner is not remembered in preview.', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_switch('slide', __('Slide in after page load:', 'rneo-seasonal-banners'), $item['slide'] == '1', __('Yes: the banner slides in once the whole page has loaded and moves the content down. No: the banner is visible immediately, without moving the content.', 'rneo-seasonal-banners')); ?>
                    </div>
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Where and for how long', 'rneo-seasonal-banners'); ?></h2>
                        <div class="rneowp-row">
                            <label class="rneowp-label" for="rneowp_banner_where"><?php esc_html_e('Show on:', 'rneo-seasonal-banners'); ?></label>
                            <div class="rneowp-field">
                                <select id="rneowp_banner_where" name="rneowp_banner_where">
                                    <option value="all" <?php selected($where, 'all'); ?>><?php esc_html_e('Whole site', 'rneo-seasonal-banners'); ?></option>
                                    <option value="front" <?php selected($where, 'front'); ?>><?php esc_html_e('Home page only', 'rneo-seasonal-banners'); ?></option>
                                    <option value="only" <?php selected($where, 'only'); ?>><?php esc_html_e('Selected pages only', 'rneo-seasonal-banners'); ?></option>
                                    <option value="except" <?php selected($where, 'except'); ?>><?php esc_html_e('Whole site except selected pages', 'rneo-seasonal-banners'); ?></option>
                                </select>
                                <div id="rneowp_banner_pagelist" class="rneowp-pages">
                                    <?php foreach ($list as $page): ?>
                                        <label><input type="checkbox" name="rneowp_banner_pages[]" value="<?php echo (int) $page->ID; ?>" <?php checked(in_array((int) $page->ID, $pages, true)); ?> /> <?php echo esc_html($page->post_title !== '' ? $page->post_title : '#' . $page->ID); ?></label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php rneowp_banner_field_switch('hide_mobile', __('Hide on phones:', 'rneo-seasonal-banners'), $item['hide_mobile'] == '1', __('Screens up to 767 px.', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_switch('hide_desktop', __('Hide on tablets and computers:', 'rneo-seasonal-banners'), $item['hide_desktop'] == '1', __('Screens from 768 px.', 'rneo-seasonal-banners')); ?>
                        <div class="rneowp-row">
                            <label class="rneowp-label" for="rneowp_banner_days"><?php esc_html_e('Remember closing (days):', 'rneo-seasonal-banners'); ?></label>
                            <div class="rneowp-field">
                                <input type="number" id="rneowp_banner_days" name="rneowp_banner_days" min="0" max="365" step="1" value="<?php echo esc_attr($item['days']); ?>" />
                                <p class="description"><?php esc_html_e('0: until the browser is closed.', 'rneo-seasonal-banners'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rneowp-panel" role="tabpanel" id="rneowp-panel-schedule" data-tab="schedule" aria-labelledby="rneowp-tab-schedule">
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Schedule', 'rneo-seasonal-banners'); ?> <small><?php esc_html_e('Current site time:', 'rneo-seasonal-banners'); ?> <?php echo esc_html(current_time('Y-m-d H:i')); ?></small></h2>
                        <?php rneowp_banner_field_date('date_from', __('Display from:', 'rneo-seasonal-banners'), __('Empty: starts immediately.', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_date('date_to', __('Display to:', 'rneo-seasonal-banners'), __('Empty: no end date.', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_switch('yearly', __('Repeat every year:', 'rneo-seasonal-banners'), $item['yearly'] == '1', __('Needs both dates, less than a year apart. After the end date the banner waits for the same dates next year.', 'rneo-seasonal-banners')); ?>
                        <p class="description"><?php esc_html_e('The page cache (WP Rocket, LiteSpeed, W3 Total Cache, WP Super Cache, WP Fastest Cache, SiteGround, Cache Enabler) is cleared after saving and on both dates.', 'rneo-seasonal-banners'); ?></p>
                    </div>
                </div>
                <div class="rneowp-panel" role="tabpanel" id="rneowp-panel-look" data-tab="look" aria-labelledby="rneowp-tab-look">
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Position', 'rneo-seasonal-banners'); ?></h2>
                        <div class="rneowp-row">
                            <label class="rneowp-label" for="rneowp_banner_position"><?php esc_html_e('Show the banner:', 'rneo-seasonal-banners'); ?></label>
                            <div class="rneowp-field">
                                <select id="rneowp_banner_position" name="rneowp_banner_position">
                                    <option value="top" <?php selected($item['position'], 'top'); ?>><?php esc_html_e('At the top of the page', 'rneo-seasonal-banners'); ?></option>
                                    <option value="bottom" <?php selected($item['position'], 'bottom'); ?>><?php esc_html_e('At the bottom of the screen', 'rneo-seasonal-banners'); ?></option>
                                </select>
                                <p class="description"><?php esc_html_e('The bottom banner does not move the theme header. It adds a space at the end of the page so that the footer is not covered.', 'rneo-seasonal-banners'); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Background', 'rneo-seasonal-banners'); ?></h2>
                        <?php rneowp_banner_field_image('bgimage', __('Background image:', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_image('bgimage_mobile', __('Background image on phones:', 'rneo-seasonal-banners'), __('Up to 767 px, fills the whole banner. Empty: the same image.', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_color('bgcolor', __('Background color:', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_color('fontcolor', __('Font color:', 'rneo-seasonal-banners')); ?>
                    </div>
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Text', 'rneo-seasonal-banners'); ?></h2>
                        <?php rneowp_banner_field_number('font_size', __('Font size (px):', 'rneo-seasonal-banners'), __('0: the size of the theme.', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_number('line_height', __('Line height (px):', 'rneo-seasonal-banners'), __('0: automatic.', 'rneo-seasonal-banners'), 199); ?>
                        <div class="rneowp-row">
                            <label class="rneowp-label" for="rneowp_banner_align"><?php esc_html_e('Text alignment:', 'rneo-seasonal-banners'); ?></label>
                            <div class="rneowp-field">
                                <select id="rneowp_banner_align" name="rneowp_banner_align">
                                    <option value="left" <?php selected($item['align'], 'left'); ?>><?php esc_html_e('Left', 'rneo-seasonal-banners'); ?></option>
                                    <option value="center" <?php selected($item['align'], 'center'); ?>><?php esc_html_e('Center', 'rneo-seasonal-banners'); ?></option>
                                    <option value="right" <?php selected($item['align'], 'right'); ?>><?php esc_html_e('Right', 'rneo-seasonal-banners'); ?></option>
                                </select>
                            </div>
                        </div>
                        <?php rneowp_banner_field_text('padding', __('Inner spacing (px):', 'rneo-seasonal-banners'), __('1 to 4 numbers, like in CSS: top right bottom left. Empty: no spacing.', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_color('accent_color', __('Bold text color:', 'rneo-seasonal-banners'), __('Empty: the font color.', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_number('accent_size', __('Bold text size (px):', 'rneo-seasonal-banners'), __('0: the same as the rest of the text.', 'rneo-seasonal-banners')); ?>
                    </div>
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Smaller screens', 'rneo-seasonal-banners'); ?> <small><?php esc_html_e('Empty fields keep the value from the wider screen.', 'rneo-seasonal-banners'); ?></small></h2>
                        <div id="rneowp_banner_points">
                            <?php foreach ((array) $item['breakpoints'] as $index => $point) rneowp_banner_breakpoint($index, $point); ?>
                        </div>
                        <template id="rneowp_banner_point_template"><?php rneowp_banner_breakpoint('__i__', array_fill_keys(['width', 'font_size', 'line_height', 'padding', 'bg_x', 'bg_width'], '') + ['nobreaks' => '0']); ?></template>
                        <p class="rneowp-actions"><button type="button" class="button" id="rneowp_banner_add_point"><?php esc_html_e('Add breakpoint', 'rneo-seasonal-banners'); ?></button></p>
                    </div>
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Close icon', 'rneo-seasonal-banners'); ?></h2>
                        <?php rneowp_banner_field_number('close_top', __('Distance from the top (px):', 'rneo-seasonal-banners'), __('Measured from the top edge of the banner.', 'rneo-seasonal-banners'), 199); ?>
                        <?php rneowp_banner_field_number('close_right', __('Distance from the right (px):', 'rneo-seasonal-banners'), __('Measured from the right edge of the banner or of the container.', 'rneo-seasonal-banners'), 199); ?>
                        <?php rneowp_banner_field_number('close_size', __('Icon size (px):', 'rneo-seasonal-banners'), __('0: 14 px.', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_switch('container', __('Close inside container:', 'rneo-seasonal-banners'), $item['container'] == '1'); ?>
                        <div id="rneowp_banner_xstyles" class="rneowp-sub">
                            <?php rneowp_banner_field_color('xcolor', __('Close icon color (X):', 'rneo-seasonal-banners')); ?>
                            <?php rneowp_banner_field_color('xcolor_hover', __('Close icon hover color (X):', 'rneo-seasonal-banners'), __('Empty: no change on hover.', 'rneo-seasonal-banners')); ?>
                        </div>
                    </div>
                </div>
                <div class="rneowp-panel" role="tabpanel" id="rneowp-panel-content" data-tab="content" aria-labelledby="rneowp-tab-content">
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Banner content:', 'rneo-seasonal-banners'); ?></h2>
                        <?php if (function_exists('pll_languages_list')): ?>
                            <p class="description"><?php esc_html_e('Polylang: enter the translations in Languages > Translations. Save the settings here first.', 'rneo-seasonal-banners'); ?></p>
                        <?php elseif (defined('ICL_SITEPRESS_VERSION')): ?>
                            <p class="description"><?php esc_html_e('WPML: enter the translations in WPML > String Translation. Save the settings here first.', 'rneo-seasonal-banners'); ?></p>
                        <?php endif; ?>
                        <?php wp_editor($item['content'], 'rneowp_banner_content', ['textarea_name' => 'rneowp_banner_content', 'media_buttons' => true, 'editor_height' => 260]); ?>
                    </div>
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Countdown', 'rneo-seasonal-banners'); ?></h2>
                        <?php rneowp_banner_field_switch('countdown', __('Count down to the end date:', 'rneo-seasonal-banners'), $item['countdown'] == '1', __('Needs the "Display to" date in Schedule. The banner disappears when the time runs out.', 'rneo-seasonal-banners')); ?>
                    </div>
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Button', 'rneo-seasonal-banners'); ?> <small><?php esc_html_e('Shown when the text and the address are filled in.', 'rneo-seasonal-banners'); ?></small></h2>
                        <?php rneowp_banner_field_text('btn_text', __('Button text:', 'rneo-seasonal-banners'), ''); ?>
                        <?php rneowp_banner_field_text('btn_url', __('Button address (URL):', 'rneo-seasonal-banners'), ''); ?>
                        <?php rneowp_banner_field_switch('btn_blank', __('Open in a new tab:', 'rneo-seasonal-banners'), $item['btn_blank'] == '1'); ?>
                        <?php rneowp_banner_field_color('btn_bg', __('Button color:', 'rneo-seasonal-banners')); ?>
                        <?php rneowp_banner_field_color('btn_color', __('Button text color:', 'rneo-seasonal-banners')); ?>
                    </div>
                </div>
                <div class="rneowp-panel" role="tabpanel" id="rneowp-panel-stats" data-tab="stats" aria-labelledby="rneowp-tab-stats">
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Results', 'rneo-seasonal-banners'); ?> <small><?php esc_html_e('Kept for 90 days.', 'rneo-seasonal-banners'); ?></small></h2>
                        <?php if ($stats): ?>
                            <table class="rneowp-stats">
                                <thead><tr><th scope="col"><?php esc_html_e('Period', 'rneo-seasonal-banners'); ?></th><th scope="col"><?php esc_html_e('Views', 'rneo-seasonal-banners'); ?></th><th scope="col"><?php esc_html_e('Closings', 'rneo-seasonal-banners'); ?></th><th scope="col"><?php esc_html_e('Button clicks', 'rneo-seasonal-banners'); ?></th></tr></thead>
                                <tbody>
                                    <?php echo wp_kses_post(rneowp_banner_stats_row(__('Today', 'rneo-seasonal-banners'), rneowp_banner_stats_since($stats, 1)) . rneowp_banner_stats_row(__('Last 7 days', 'rneo-seasonal-banners'), rneowp_banner_stats_since($stats, 7)) . rneowp_banner_stats_row(__('Last 30 days', 'rneo-seasonal-banners'), rneowp_banner_stats_since($stats, 30)) . rneowp_banner_stats_row(__('Last 90 days', 'rneo-seasonal-banners'), $stats)); ?>
                                </tbody>
                                <tbody>
                                    <?php foreach (array_slice($stats, 0, 14, true) as $day => $row) echo wp_kses_post(rneowp_banner_stats_row(substr($day, 0, 4) . '-' . substr($day, 4, 2) . '-' . substr($day, 6, 2), [$row])); ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="description"><?php esc_html_e('No data yet.', 'rneo-seasonal-banners'); ?></p>
                        <?php endif; ?>
                        <?php if (rneowp_banner_get('stats') != '1'): ?><p class="description"><?php esc_html_e('Counting is off. Turn it on in the Statistics tab on the list of banners.', 'rneo-seasonal-banners'); ?></p><?php endif; ?>
                    </div>
                </div>
                <div class="rneowp-panel" role="tabpanel" id="rneowp-panel-tools" data-tab="tools" aria-labelledby="rneowp-tab-tools">
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Copy', 'rneo-seasonal-banners'); ?></h2>
                        <p class="description"><?php esc_html_e('Creates a disabled copy of the last saved version of this banner.', 'rneo-seasonal-banners'); ?></p>
                        <p class="rneowp-actions"><button type="submit" class="button" form="rneowp_banner_duplicate" name="id" value="<?php echo esc_attr($item['id']); ?>"><?php esc_html_e('Duplicate', 'rneo-seasonal-banners'); ?></button></p>
                    </div>
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Default settings', 'rneo-seasonal-banners'); ?></h2>
                        <p class="description"><?php esc_html_e('Restores the settings of the template this banner was created from, including the content and the text settings, and disables the banner. Statistics are kept.', 'rneo-seasonal-banners'); ?></p>
                        <p class="rneowp-actions"><button type="submit" class="button" form="rneowp_banner_reset" name="id" value="<?php echo esc_attr($item['id']); ?>" data-confirm="<?php esc_attr_e('Restore all settings to default? This cannot be undone.', 'rneo-seasonal-banners'); ?>"><?php esc_html_e('Restore defaults', 'rneo-seasonal-banners'); ?></button></p>
                    </div>
                    <div class="rneowp-card">
                        <h2><?php esc_html_e('Deleting', 'rneo-seasonal-banners'); ?></h2>
                        <p class="description"><?php esc_html_e('Deletes the banner with its statistics.', 'rneo-seasonal-banners'); ?></p>
                        <p class="rneowp-actions"><button type="submit" class="button" form="rneowp_banner_delete" name="id" value="<?php echo esc_attr($item['id']); ?>" data-confirm="<?php esc_attr_e('Delete this banner? This cannot be undone.', 'rneo-seasonal-banners'); ?>"><?php esc_html_e('Delete banner', 'rneo-seasonal-banners'); ?></button></p>
                    </div>
                </div>
            </div>
            <div class="rneowp-save"><?php submit_button(__('Save settings', 'rneo-seasonal-banners'), 'primary', 'submit', false); ?></div>
        </form>
        <?php foreach (['duplicate' => 'duplicate', 'reset' => 'reset', 'delete' => 'delete'] as $form => $action): ?>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" id="rneowp_banner_<?php echo esc_attr($form); ?>" class="rneowp-tool" data-action="<?php echo esc_attr($action); ?>"<?php echo $action === 'import' ? ' enctype="multipart/form-data"' : ''; ?>>
                <input type="hidden" name="action" value="rneowp_banner_<?php echo esc_attr($action); ?>">
                <?php wp_nonce_field('rneowp_banner_' . $action, '_wpnonce', false); ?>
            </form>
        <?php endforeach; ?>
    </div>
<?php
}
add_action('wp_head', function() {
    $items = rneowp_banner_is_frame() ? [] : rneowp_banner_visible();
    if (!$items) return;
    $raw = rneowp_banner_items(true);
    $banners = [];
    $counted = false;
    foreach ($items as $item) {
        $preview = rneowp_banner_is_preview($item);
        $source = isset($raw[$item['id']]) ? $raw[$item['id']] : $item;
        $shift = rneowp_banner_shift($item);
        $counted = !$preview && rneowp_banner_get('stats') == '1';
        $banners[] = [
            'id' => $item['id'],
            'html' => rneowp_banner_markup($item),
            'css' => rneowp_banner_css($item),
            'hash' => substr(md5($source['content'] . $source['btn_text'] . $source['btn_url'] . ($shift ? '|' . $shift : '')), 0, 8),
            'legacy' => isset($item['legacy']) ? $item['legacy'] : '',
            'days' => (int) $item['days'],
            'preview' => $preview,
            'end' => $preview ? 0 : rneowp_banner_timestamp($item, 'date_to'),
            'slide' => $item['slide'] == '1',
            'bottom' => $item['position'] === 'bottom',
            'mobile' => $item['hide_mobile'] != '1',
            'desktop' => $item['hide_desktop'] != '1',
        ];
    }
    $config = [
        'banners' => $banners,
        'css' => rneowp_banner_base_css(),
        'sticky' => rneowp_banner_get('sticky'),
        'stats' => $counted ? admin_url('admin-ajax.php', 'relative') : '',
        'nonce' => $counted ? wp_create_nonce('rneowp_banner_stat') : '',
    ];
    $code = (string) file_get_contents(dirname(RNEOWP_BANNER_FILE) . '/assets/js/rneo-seasonal-banners-front.js');
    rneowp_banner_inline_script("(function() {\n" . $code . "\nrneowp_banner_show(" . wp_json_encode($config, JSON_HEX_TAG) . ");\n})();", ['data-cfasync' => 'false', 'data-no-optimize' => '1', 'data-no-defer' => '1', 'nowprocket' => true]);
}, 999);
add_action('wp_footer', function() {
    $items = rneowp_banner_is_frame() ? rneowp_banner_visible() : [];
    if ($items) echo rneowp_banner_markup($items[0]); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in rneowp_banner_markup().
});