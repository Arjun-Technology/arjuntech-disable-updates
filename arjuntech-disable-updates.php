<?php
/**
 * Plugin Name: Arjuntech Disable All Updates
 * Description: Plugin untuk menonaktifkan semua update WordPress (core, plugin, dan tema) agar instalasi tetap stabil untuk project yang telah dimodifikasi.
 * Version: 1.0.0
 * Author: Arjuntech Indonesia
 * Author URI: https://arjuntech.id
 * Plugin URI: https://arjuntech.id
 * Text Domain: arjuntech-disable-updates
 * Requires at least: 5.0
 * Requires PHP: 7.0
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

// Cegah akses langsung ke file ini
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * CATATAN PENTING:
 * Plugin ini sengaja menonaktifkan SEMUA jenis update WordPress (core, plugin, dan tema).
 * Digunakan khusus untuk project WordPress yang telah banyak dimodifikasi secara custom
 * dan tidak ingin terganggu oleh update otomatis yang bisa merusak fungsionalitas.
 * 
 * PERINGATAN:
 * Menonaktifkan update dapat menimbulkan risiko keamanan. Pastikan Anda memahami
 * konsekuensinya dan menggunakan plugin ini hanya jika benar-benar diperlukan.
 */

class Arjuntech_Disable_All_Updates {
    
    /**
     * Instance tunggal dari class ini
     *
     * @var Arjuntech_Disable_All_Updates
     */
    private static $instance = null;
    
    /**
     * Mendapatkan instance tunggal dari class ini (Singleton Pattern)
     *
     * @return Arjuntech_Disable_All_Updates
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor - Inisialisasi semua hook dan filter
     */
    private function __construct() {
        // Disable WordPress Core Updates
        $this->disable_core_updates();
        
        // Disable Plugin Updates
        $this->disable_plugin_updates();
        
        // Disable Theme Updates
        $this->disable_theme_updates();
        
        // Disable All Auto Updates
        $this->disable_auto_updates();
        
        // Hide Update Notifications
        $this->hide_update_notifications();
        
        // Disable Update Checks
        $this->disable_update_checks();
    }
    
    /**
     * Menonaktifkan semua update WordPress Core
     */
    private function disable_core_updates() {
        // Disable core update checks
        add_filter( 'pre_site_transient_update_core', array( $this, 'remove_core_updates' ) );
        
        // Disable core update emails
        add_filter( 'auto_update_core', '__return_false' );
        add_filter( 'allow_major_auto_core_updates', '__return_false' );
        add_filter( 'allow_minor_auto_core_updates', '__return_false' );
        add_filter( 'allow_dev_auto_core_updates', '__return_false' );
        
        // Disable core update nag
        add_action( 'admin_init', array( $this, 'remove_core_update_nag' ) );
        
        // Disable version check completely
        remove_action( 'wp_version_check', 'wp_version_check' );
        remove_action( 'admin_init', '_maybe_update_core' );
    }
    
    /**
     * Menonaktifkan semua update Plugin
     */
    private function disable_plugin_updates() {
        // Disable plugin update checks
        add_filter( 'pre_site_transient_update_plugins', array( $this, 'remove_plugin_updates' ) );
        
        // Disable plugin auto updates
        add_filter( 'auto_update_plugin', '__return_false' );
        
        // Remove plugin update count from menu
        add_action( 'admin_menu', array( $this, 'remove_plugin_update_count' ) );
        
        // Disable plugin update checks completely
        remove_action( 'load-update-core.php', 'wp_update_plugins' );
        remove_action( 'load-plugins.php', 'wp_update_plugins' );
        remove_action( 'load-update.php', 'wp_update_plugins' );
        remove_action( 'wp_update_plugins', 'wp_update_plugins' );
        remove_action( 'admin_init', '_maybe_update_plugins' );
        
        // Hide plugin update columns
        add_filter( 'manage_plugins_columns', array( $this, 'remove_plugin_update_column' ) );
    }
    
    /**
     * Menonaktifkan semua update Theme
     */
    private function disable_theme_updates() {
        // Disable theme update checks
        add_filter( 'pre_site_transient_update_themes', array( $this, 'remove_theme_updates' ) );
        
        // Disable theme auto updates
        add_filter( 'auto_update_theme', '__return_false' );
        
        // Remove theme update count from menu
        add_action( 'admin_menu', array( $this, 'remove_theme_update_count' ) );
        
        // Disable theme update checks completely
        remove_action( 'load-update-core.php', 'wp_update_themes' );
        remove_action( 'load-themes.php', 'wp_update_themes' );
        remove_action( 'load-update.php', 'wp_update_themes' );
        remove_action( 'wp_update_themes', 'wp_update_themes' );
        remove_action( 'admin_init', '_maybe_update_themes' );
    }
    
    /**
     * Menonaktifkan semua auto updates
     */
    private function disable_auto_updates() {
        // Disable all automatic updates
        add_filter( 'automatic_updater_disabled', '__return_true' );
        
        // Disable auto updates for translations
        add_filter( 'auto_update_translation', '__return_false' );
        
        // Disable background updates
        add_filter( 'wp_auto_update_core', '__return_false' );
    }
    
    /**
     * Menyembunyikan semua notifikasi update
     */
    private function hide_update_notifications() {
        // Remove update nag
        add_action( 'admin_menu', array( $this, 'remove_update_nag' ) );
        
        // Remove admin footer version
        add_filter( 'update_footer', '__return_empty_string', 11 );
        
        // Hide update notice for all users except administrators
        add_action( 'admin_head', array( $this, 'hide_update_notice_css' ), 1 );
    }
    
    /**
     * Menonaktifkan pengecekan update
     */
    private function disable_update_checks() {
        // Disable HTTP requests for updates
        add_filter( 'http_request_args', array( $this, 'disable_update_http_requests' ), 10, 2 );
        
        // Clear scheduled update events
        wp_clear_scheduled_hook( 'wp_version_check' );
        wp_clear_scheduled_hook( 'wp_update_plugins' );
        wp_clear_scheduled_hook( 'wp_update_themes' );
        wp_clear_scheduled_hook( 'wp_maybe_auto_update' );
    }
    
    /**
     * Callback: Menghapus data update core
     *
     * @param mixed $transient
     * @return mixed
     */
    public function remove_core_updates( $transient ) {
        if ( ! is_object( $transient ) ) {
            return $transient;
        }
        
        if ( isset( $transient->updates ) && is_array( $transient->updates ) ) {
            $transient->updates = array();
        }
        
        if ( isset( $transient->version_checked ) ) {
            unset( $transient->version_checked );
        }
        
        $transient->last_checked = time();
        
        return $transient;
    }
    
    /**
     * Callback: Menghapus data update plugin
     *
     * @param mixed $transient
     * @return mixed
     */
    public function remove_plugin_updates( $transient ) {
        if ( ! is_object( $transient ) ) {
            return $transient;
        }
        
        if ( isset( $transient->response ) && is_array( $transient->response ) ) {
            $transient->response = array();
        }
        
        if ( isset( $transient->no_update ) && is_array( $transient->no_update ) ) {
            $transient->no_update = array();
        }
        
        $transient->last_checked = time();
        
        return $transient;
    }
    
    /**
     * Callback: Menghapus data update theme
     *
     * @param mixed $transient
     * @return mixed
     */
    public function remove_theme_updates( $transient ) {
        if ( ! is_object( $transient ) ) {
            return $transient;
        }
        
        if ( isset( $transient->response ) && is_array( $transient->response ) ) {
            $transient->response = array();
        }
        
        if ( isset( $transient->no_update ) && is_array( $transient->no_update ) ) {
            $transient->no_update = array();
        }
        
        $transient->last_checked = time();
        
        return $transient;
    }
    
    /**
     * Callback: Menghapus notifikasi update core
     */
    public function remove_core_update_nag() {
        remove_action( 'admin_notices', 'update_nag', 3 );
        remove_action( 'network_admin_notices', 'update_nag', 3 );
    }
    
    /**
     * Callback: Menghapus notifikasi update dari menu
     */
    public function remove_update_nag() {
        remove_action( 'admin_notices', 'update_nag', 3 );
        remove_action( 'network_admin_notices', 'update_nag', 3 );
        remove_action( 'admin_notices', 'maintenance_nag' );
        remove_action( 'network_admin_notices', 'maintenance_nag' );
    }
    
    /**
     * Callback: Menghapus counter update plugin dari menu
     */
    public function remove_plugin_update_count() {
        global $menu, $submenu;
        
        // Remove update count bubble from Plugins menu
        if ( isset( $menu ) && is_array( $menu ) ) {
            foreach ( $menu as $key => $value ) {
                if ( isset( $value[0] ) && false !== strpos( $value[0], 'update-plugins' ) ) {
                    $menu[ $key ][0] = preg_replace( '/ <span.*<\/span>/', '', $menu[ $key ][0] );
                }
            }
        }
        
        // Remove from plugins submenu
        if ( isset( $submenu['index.php'] ) ) {
            foreach ( $submenu['index.php'] as $key => $value ) {
                if ( isset( $value[0] ) && false !== strpos( $value[0], 'update-plugins' ) ) {
                    $submenu['index.php'][ $key ][0] = preg_replace( '/ <span.*<\/span>/', '', $submenu['index.php'][ $key ][0] );
                }
            }
        }
    }
    
    /**
     * Callback: Menghapus counter update theme dari menu
     */
    public function remove_theme_update_count() {
        global $menu, $submenu;
        
        // Remove update count bubble from Appearance menu
        if ( isset( $menu ) && is_array( $menu ) ) {
            foreach ( $menu as $key => $value ) {
                if ( isset( $value[0] ) && false !== strpos( $value[0], 'update-themes' ) ) {
                    $menu[ $key ][0] = preg_replace( '/ <span.*<\/span>/', '', $menu[ $key ][0] );
                }
            }
        }
        
        // Remove from appearance submenu
        if ( isset( $submenu['themes.php'] ) ) {
            foreach ( $submenu['themes.php'] as $key => $value ) {
                if ( isset( $value[0] ) && false !== strpos( $value[0], 'update-themes' ) ) {
                    $submenu['themes.php'][ $key ][0] = preg_replace( '/ <span.*<\/span>/', '', $submenu['themes.php'][ $key ][0] );
                }
            }
        }
    }
    
    /**
     * Callback: Menghapus kolom update dari halaman plugins
     *
     * @param array $columns
     * @return array
     */
    public function remove_plugin_update_column( $columns ) {
        if ( isset( $columns['update'] ) ) {
            unset( $columns['update'] );
        }
        return $columns;
    }
    
    /**
     * Callback: Menyembunyikan notifikasi update dengan CSS
     */
    public function hide_update_notice_css() {
        echo '<style>
            .update-nag, 
            .updated, 
            .notice.is-dismissible,
            .update-plugins,
            .update-themes,
            #update-nag,
            .notice-warning.notice-alt,
            div.error.is-dismissible,
            div.notice.notice-warning.is-dismissible,
            .notice-warning {
                display: none !important;
            }
            
            /* Hide update column in plugins/themes list */
            .plugins .update,
            .themes .update,
            .plugin-update-tr,
            .theme-update {
                display: none !important;
            }
            
            /* Hide update button */
            .update-message,
            .updating-message,
            .updated-message,
            .notice-update,
            .plugin-card .update-now,
            .theme-card .update-now {
                display: none !important;
            }
        </style>';
    }
    
    /**
     * Callback: Memblokir HTTP request untuk update
     *
     * @param array  $r   HTTP request arguments
     * @param string $url URL being requested
     * @return array
     */
    public function disable_update_http_requests( $r, $url ) {
        // Block requests to WordPress API for updates
        if ( false !== strpos( $url, 'api.wordpress.org' ) ) {
            // Check if it's an update check
            if ( false !== strpos( $url, 'update-check' ) || 
                 false !== strpos( $url, 'version-check' ) ||
                 false !== strpos( $url, 'browse-happy' ) ||
                 false !== strpos( $url, 'serve-happy' ) ) {
                return array();
            }
        }
        return $r;
    }
}

/**
 * Inisialisasi plugin
 */
function arjuntech_disable_updates_init() {
    Arjuntech_Disable_All_Updates::get_instance();
}
add_action( 'plugins_loaded', 'arjuntech_disable_updates_init', 1 );

/**
 * Activation hook - Clear scheduled update events
 */
function arjuntech_disable_updates_activation() {
    // Clear all scheduled update events
    wp_clear_scheduled_hook( 'wp_version_check' );
    wp_clear_scheduled_hook( 'wp_update_plugins' );
    wp_clear_scheduled_hook( 'wp_update_themes' );
    wp_clear_scheduled_hook( 'wp_maybe_auto_update' );
    
    // Clear update transients
    delete_site_transient( 'update_core' );
    delete_site_transient( 'update_plugins' );
    delete_site_transient( 'update_themes' );
}
register_activation_hook( __FILE__, 'arjuntech_disable_updates_activation' );

/**
 * Deactivation hook - Restore WordPress update functionality
 */
function arjuntech_disable_updates_deactivation() {
    // Re-schedule update checks
    if ( ! wp_next_scheduled( 'wp_version_check' ) ) {
        wp_schedule_event( time(), 'twicedaily', 'wp_version_check' );
    }
    
    if ( ! wp_next_scheduled( 'wp_update_plugins' ) ) {
        wp_schedule_event( time(), 'twicedaily', 'wp_update_plugins' );
    }
    
    if ( ! wp_next_scheduled( 'wp_update_themes' ) ) {
        wp_schedule_event( time(), 'twicedaily', 'wp_update_themes' );
    }
    
    // Clear transients to force fresh check
    delete_site_transient( 'update_core' );
    delete_site_transient( 'update_plugins' );
    delete_site_transient( 'update_themes' );
}
register_deactivation_hook( __FILE__, 'arjuntech_disable_updates_deactivation' );
