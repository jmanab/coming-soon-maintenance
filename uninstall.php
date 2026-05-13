<?php

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

/**
 * ----------------------------------------
 * Remove Options
 * ----------------------------------------
 */

delete_option('csm_enabled');
delete_option('csm_mode');