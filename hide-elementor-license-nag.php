<?php
/**
 * Plugin Name: Hide Elementor License Nag
 * Plugin URI: https://github.com/yourusername/hide-elementor-license-nag
 * Description: Removes the persistent Elementor Pro license inactive notice from the WordPress admin dashboard.
 * Version: 1.0.0
 * Author: computeralex w/ Claude Code
 * Author URI: https://github.com/computeralex/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: hide-elementor-license-nag
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Main class for hiding Elementor license notices
 */
class Hide_Elementor_License_Nag {

    /**
     * Initialize the plugin
     */
    public function __construct() {
        // Hide via CSS and JavaScript
        add_action( 'admin_head', [ $this, 'hide_license_notice_css' ] );

        // Also hook into admin footer to ensure it's hidden
        add_action( 'admin_footer', [ $this, 'hide_license_notice_js' ] );
    }

    /**
     * Hide license notices using CSS
     */
    public function hide_license_notice_css() {
        ?>
        <style type="text/css">
            /* Hide Elementor Pro license inactive notice - be very specific to avoid hiding other notices */
            .notice.e-notice,
            .elementor-notice-license {
                display: none !important;
            }
        </style>
        <?php
    }

    /**
     * Hide license notices using JavaScript
     */
    public function hide_license_notice_js() {
        ?>
        <script type="text/javascript">
            (function() {
                // Function to remove Elementor license notices
                function removeElementorLicenseNotices() {
                    var notices = document.querySelectorAll('.notice, .e-notice, div[class*="notice"]');
                    notices.forEach(function(notice) {
                        var text = notice.textContent || notice.innerText || '';
                        if (text.includes('Your License Is Inactive') ||
                            text.includes('license key has been cancelled') ||
                            text.includes('Elementor Pro') && text.includes('license')) {
                            notice.style.display = 'none';
                            notice.remove();
                        }
                    });
                }

                // Run immediately
                removeElementorLicenseNotices();

                // Run after DOM is fully loaded
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', removeElementorLicenseNotices);
                } else {
                    removeElementorLicenseNotices();
                }

                // Run after a short delay to catch any lazy-loaded notices
                setTimeout(removeElementorLicenseNotices, 500);
                setTimeout(removeElementorLicenseNotices, 1000);
            })();
        </script>
        <?php
    }
}

// Initialize the plugin
new Hide_Elementor_License_Nag();
