<?php
/**
 * Plugin Name: WordPress Diagnostics Toolkit
 * Description: Read-only administrator health snapshot with prioritized checks.
 * Version: 0.1.0
 * Requires at least: 6.3
 * Requires PHP: 8.0
 * License: GPL-2.0-or-later
 */
namespace Portfolio\Diagnostics;

if (!defined('ABSPATH')) { exit; }
require_once __DIR__ . '/checks.php';

add_action('admin_menu', static function (): void {
    add_management_page('Diagnostics Toolkit', 'Diagnostics Toolkit', 'manage_options', 'portfolio-diagnostics', __NAMESPACE__ . '\\render_page');
});

function render_page(): void {
    if (!current_user_can('manage_options')) {
        wp_die('Access denied.', '', ['response' => 403]);
        return;
    }
    $updates = get_site_transient('update_plugins');
    $pending = is_object($updates) && isset($updates->response) && is_array($updates->response) ? count($updates->response) : null;
    $checks = evaluate([
        'https' => wp_parse_url(home_url(), PHP_URL_SCHEME) === 'https',
        'debug_display' => defined('WP_DEBUG') && WP_DEBUG && defined('WP_DEBUG_DISPLAY') && WP_DEBUG_DISPLAY,
        'file_edit_disabled' => defined('DISALLOW_FILE_EDIT') && DISALLOW_FILE_EDIT,
        'cron_disabled' => defined('DISABLE_WP_CRON') && DISABLE_WP_CRON,
        'pending_updates' => $pending,
    ]);
    echo '<div class="wrap"><h1>Diagnostics Toolkit</h1><p>Read-only snapshot. Review findings before making changes.</p><table class="widefat striped"><thead><tr><th scope="col">Check</th><th scope="col">Status</th><th scope="col">Recommendation</th></tr></thead><tbody>';
    foreach ($checks as $row) {
        echo '<tr><th scope="row">' . esc_html($row[0]) . '</th><td>' . esc_html($row[1]) . '</td><td>' . esc_html($row[2]) . '</td></tr>';
    }
    echo '</tbody></table></div>';
}
