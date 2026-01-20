<?php
/*
Plugin Name: Simple Maintenance Mode
Description: Show maintenance page to visitors while allowing admin access.
Version: 1.0
Author: Shailja
*/

if (!defined('ABSPATH')) exit;

/* ---------- ACTIVATE MAINTENANCE MODE ---------- */
add_action('template_redirect', 'smm_maintenance_mode');

function smm_maintenance_mode(){

    if (current_user_can('manage_options')) {
        return; // admin can access site
    }

    if (!is_user_logged_in()) {
        wp_die(
            '<h1>We are under maintenance</h1>
            <p>Our website is currently under maintenance. Please check back later.</p>',
            'Maintenance Mode',
            array('response' => 503)
        );
    }
}

/* ---------- ADMIN NOTICE ---------- */
add_action('admin_notices', 'smm_admin_notice');

function smm_admin_notice(){
    echo '<div class="notice notice-warning">
        <p><strong>Maintenance Mode is ON</strong> — Visitors cannot view the website.</p>
    </div>';
}
