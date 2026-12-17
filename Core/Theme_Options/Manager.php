<?php
namespace Core\Theme_Options;

define ('THEME_OPTIONS_PATH', get_template_directory_uri() . '/Core/Theme_Options');

class Manager {
    private static $instance = null;

    private function __construct() {}

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function register_metabox() {
        add_submenu_page(
            'theme-options',
            __('Export/Import','mv23theme'),
            __('Export/Import Options','mv23theme'),
            'manage_options',              
            'theme-options-manager', 
            array($this, 'render_metabox'),
            60                            
        );
    }

    public function render_metabox() {
        // Generar nonce para las solicitudes AJAX
        $nonce = wp_create_nonce('theme_options_manager_nonce');
        $site_title = get_bloginfo( 'name' );
        ?>
        <div class="wrap">
            <h1>Theme Options Manager</h1>
            <div id="status-message"></div>
            <form id="export-import-form" method="post">
                <h2>Export Theme Options</h2>
                <button id="export-options" class="button button-primary">Export Options</button>
                <br>
                <br>
                <h2>Import Theme Options</h2>
                <input type="file" id="import-file" accept=".json" />
                <br>
                <button id="import-options" class="button button-secondary">Import Options</button>
            </form>
        </div>
        <script type="text/javascript">
            window.theme_options_manager_nonce = '<?php echo $nonce; ?>';
            window.project_name = '<?php echo $site_title; ?>';
        </script>
        <?php
    }

    public function enqueue_script() {
        wp_enqueue_script(
            'theme-options-manager',
            THEME_OPTIONS_PATH . '/scripts/theme-options-manager.js',
            array('jquery'),
            '1.0',
            true
        );
    }

    private const OPTIONS_LIST = array('theme_colors','fonts','typography_settings','headings_settings','links_settings','containers_settings');

    // Export options using AJAX
    public function export_options_via_ajax() {
        check_ajax_referer('theme_options_manager_nonce', 'nonce');

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'no_permissions', 403 );
        }

        $options = array();

        foreach (self::OPTIONS_LIST as $opttion_name) {
            $options[$opttion_name] = get_option($opttion_name);
        }

        wp_send_json_success(json_encode($options));
    }

    // Import options using AJAX
    public function import_options_via_ajax() {
        check_ajax_referer('theme_options_manager_nonce', 'nonce');

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'no_permissions', 403 );
        }

        if (isset($_POST['options']) && is_string($_POST['options'])) {
            $options = json_decode(stripslashes($_POST['options']), true);

            if (is_array($options)) {
                // Only theme options can be written; never arbitrary WordPress options
                foreach ($options as $key => $value) {
                    if ( in_array( $key, self::OPTIONS_LIST, true ) ) {
                        update_option($key, $value);
                    }
                }
                wp_send_json_success('Options imported successfully.');
            }
        }
        wp_send_json_error('Failed to import options.');
    }
}