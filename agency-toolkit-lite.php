<?php
/**
 * Plugin Name: Agency Toolkit Lite
 * Description: A simple toolkit for WordPress agencies.
 * Version: 1.0.0
 * Author: Your Company
 * License: GPL-2.0-or-later
 * Text Domain: agency-toolkit-lite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Add admin menu.
function atl_add_admin_menu() {
    add_menu_page(
        'Agency Toolkit',
        'Agency Toolkit',
        'manage_options',
        'agency-toolkit-lite',
        'atl_dashboard_page',
        'dashicons-admin-tools',
        30
    );
}
add_action( 'admin_menu', 'atl_add_admin_menu' );

// Display dashboard page.
function atl_dashboard_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    ?>
    <div class="wrap">
        <h1>Welcome to Agency Toolkit Lite</h1>
        <p>Your WordPress agency toolkit is ready!</p>

        <div class="card">
            <h2>Website Information</h2>
            <p><strong>WordPress Version:</strong>
                <?php echo esc_html( get_bloginfo( 'version' ) ); ?>
            </p>
            <p><strong>PHP Version:</strong>
                <?php echo esc_html( PHP_VERSION ); ?>
            </p>
            <p><strong>Website URL:</strong>
                <?php echo esc_html( home_url() ); ?>
            </p>
        </div>
    </div>
    <?php
}
