<?php
/*
Plugin Name: Coming Soon & Maintenance
Plugin URI: https://github.com/jmanab/coming-soon-maintenance
Description: Lightweight Coming Soon / Maintenance plugin.
Version: 1.1
Author: Manabendra Jha
Author URI: https://technotizia.com/
Donate Link: https://chai.technotizia.com/
Text Domain: coming-soon-maintenance
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html
*/

if (!defined('ABSPATH')) {
    exit;
}

/**
 * ----------------------------------------
 * Constants
 * ----------------------------------------
 */

define('CSM_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CSM_PLUGIN_PATH', plugin_dir_path(__FILE__));

/**
 * ----------------------------------------
 * Activation
 * ----------------------------------------
 */

register_activation_hook(__FILE__, function () {

    add_option('csm_enabled', 1);

    // coming_soon OR maintenance
    add_option('csm_mode', 'coming_soon');
});

/**
 * ----------------------------------------
 * Deactivation Cleanup
 * ----------------------------------------
 */

register_deactivation_hook(__FILE__, function () {

    delete_option('csm_enabled');
    delete_option('csm_mode');
});

/**
 * ----------------------------------------
 * Admin Settings Page
 * Settings → Coming Soon
 * ----------------------------------------
 */

add_action('admin_menu', function () {

    add_options_page(
        'Coming Soon Settings',
        'Coming Soon',
        'manage_options',
        'csm-settings',
        'csm_settings_page'
    );
});

/**
 * ----------------------------------------
 * Register Settings
 * ----------------------------------------
 */

add_action('admin_init', function () {

    register_setting('csm_settings_group', 'csm_enabled');

    register_setting('csm_settings_group', 'csm_mode');
});

/**
 * ----------------------------------------
 * Settings Page HTML
 * ----------------------------------------
 */

function csm_settings_page()
{
    ?>

    <div class="wrap">

        <h1>Coming Soon & Maintenance</h1>

        <form method="post" action="options.php">

            <?php settings_fields('csm_settings_group'); ?>

            <table class="form-table">

                <!-- Enable -->
                <tr>

                    <th scope="row">
                        Enable Plugin
                    </th>

                    <td>

                        <label>

                            <input
                                type="checkbox"
                                name="csm_enabled"
                                value="1"
                                <?php checked(get_option('csm_enabled'), 1); ?>
                            >

                            Enable Coming Soon / Maintenance Mode

                        </label>

                    </td>

                </tr>

                <!-- Mode -->
                <tr>

                    <th scope="row">
                        Mode
                    </th>

                    <td>

                        <select name="csm_mode">

                            <option
                                value="coming_soon"
                                <?php selected(get_option('csm_mode'), 'coming_soon'); ?>
                            >
                                Coming Soon
                            </option>

                            <option
                                value="maintenance"
                                <?php selected(get_option('csm_mode'), 'maintenance'); ?>
                            >
                                Maintenance
                            </option>

                        </select>

                    </td>

                </tr>

            </table>

            <?php submit_button(); ?>

        </form>

    </div>

    <?php
}

/**
 * ----------------------------------------
 * Plugin Settings Link
 * Plugins Page Shortcut
 * ----------------------------------------
 */

add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {

    $settings_link = '<a href="' . admin_url('options-general.php?page=csm-settings') . '">Settings</a>';

    array_unshift($links, $settings_link);

    return $links;
});

/**
 * ----------------------------------------
 * Admin Bar Notification
 * ----------------------------------------
 */

add_action('admin_bar_menu', function ($admin_bar) {

    if (!current_user_can('manage_options')) {
        return;
    }

    if (!get_option('csm_enabled')) {
        return;
    }

    $mode = get_option('csm_mode', 'coming_soon');

    $label = ($mode === 'maintenance')
        ? '⚠ Maintenance Mode Active'
        : '🚀 Coming Soon Active';

    $admin_bar->add_node([
        'id'    => 'csm_admin_notice',
        'title' => $label,
        'href'  => admin_url('options-general.php?page=csm-settings'),
        'meta'  => [
            'class' => 'csm-admin-bar-alert'
        ]
    ]);

}, 100);

/**
 * ----------------------------------------
 * Admin Bar Red Background
 * ----------------------------------------
 */

add_action('admin_head', 'csm_admin_bar_css');
add_action('wp_head', 'csm_admin_bar_css');

function csm_admin_bar_css()
{
    if (!current_user_can('manage_options')) {
        return;
    }

    if (!get_option('csm_enabled')) {
        return;
    }

    ?>
    <style>

        #wp-admin-bar-csm_admin_notice > .ab-item {

            background: #d63638 !important;
            color: #fff !important;
            font-weight: 700 !important;
        }

        #wp-admin-bar-csm_admin_notice:hover > .ab-item {

            background: #b32d2e !important;
            color: #fff !important;
        }

    </style>
    <?php
}

/**
 * ----------------------------------------
 * Load Coming Soon Page
 * ----------------------------------------
 */

add_action('template_redirect', function () {

    // Plugin disabled
    if (!get_option('csm_enabled')) {
        return;
    }

    // Allow admin access
    if (current_user_can('manage_options')) {
        return;
    }

    // Allow admin/ajax/rest/login
    if (
        is_admin()
        || wp_doing_ajax()
        || (defined('REST_REQUEST') && REST_REQUEST)
        || strpos($_SERVER['REQUEST_URI'], 'wp-login.php') !== false
    ) {
        return;
    }

    $mode = get_option('csm_mode', 'coming_soon');

    /**
     * ----------------------------------------
     * Headers
     * ----------------------------------------
     */

    nocache_headers();

    header('X-Robots-Tag: noindex, nofollow', true);

    // Maintenance mode = proper 503
    if ($mode === 'maintenance') {

        status_header(503);

        header('Retry-After: 3600');
    }

    include CSM_PLUGIN_PATH . 'templates/template.php';

    exit;
});