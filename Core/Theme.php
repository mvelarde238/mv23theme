<?php
/**
 * This class definse all hooks.
 */

namespace Core;

use Core\Includes\Theme_Header_Data;
use Core\Includes\Theme_Version;
use Core\Includes\Loader;
use Core\Frontend\Frontend;
use Core\Frontend\WooCommerce_Support;
use Core\Frontend\Archive_Search;
use Core\Admin\Admin;
use Core\Admin\Duplicate_Page;
use Core\Cleanup\Cleanup;
use Core\Admin\Ajax_Load_Posts;
use Core\Admin\Hardening_WP;
use Core\Admin\TinyMCE;
use Core\Admin\Classic_Editor;
use Core\Admin\Polylang_Support;
use Core\Admin\WP_Media_Folder_Support;
use Core\Frontend\Page;
use Core\Theme_Options\Theme_Options;
use Core\Theme_Options\Manager;
use Core\Posttype\Templates_Library;
use Core\Posttype\Document;
use Core\Posttype\Post;
use Core\Posttype\Menu_Item;
use Core\Posttype\Megamenu;
use Core\Posttype\Footer;
use Core\Posttype\Header;
use Core\Posttype\Single_Template;
use Core\Posttype\Archive_Template;
use Core\Posttype\Postcard;
use Core\Posttype\Reusable_Section_CPT;
use Core\Builder\Core as Builder;
use Core\Offcanvas_Elements\Core as Offcanvas_Elements;
use Core\Builder\Duplicate as Builder_Duplicate;
use Core\Migrator\Core as Migrator;
use Core\Theme_Options\UF_Container\Posts_Subscription;
use Core\Theme_Options\UF_Container\Track_Posts_Data;

class Theme extends Theme_Header_Data {

    protected $loader;
    
    public function __construct() {
        parent::__construct();
        $this->loader = new Loader();
    }
    
    public function init(){
        $theme_version = Theme_Version::getInstance();
        $theme_version->maybe_upgrade();

        // stamp fresh installs immediately, no migrations needed
        $this->loader->add_action( 'after_switch_theme', $theme_version, 'stamp_on_theme_activation' );

        // init migrator module
        Migrator::getInstance();
        
        $this->define_frontend_hooks();
        $this->define_admin_hooks();
        $this->define_cleanup_hooks();
    
        $this->loader->run();
    }

    private function define_frontend_hooks() {
        $frontend = new Frontend();

        // Enqueue styles and scripts.
        $this->loader->add_action( 'wp_enqueue_scripts', $frontend, 'enqueue_styles', 10 , 1 );
        $this->loader->add_action( 'wp_enqueue_scripts', $frontend, 'enqueue_scripts', 10 , 1  );

        // Add theme support.
        $this->loader->add_action( 'init', $frontend, 'add_theme_support', 1 , 1 );

        // Register thumbnail sizes.
        $this->loader->add_action( 'init', $frontend, 'register_thumbnail_sizes', 1 );

        // A better title
        $this->loader->add_filter( 'wp_title', $frontend, 'title_meta_tag', 10, 3 );
        $this->loader->add_filter( 'get_the_archive_title', $frontend, 'archive_title_meta_tag', 10, 1 );

        // Filter body class and style
        $this->loader->add_filter( 'body_class', $frontend, 'body_class');
        $this->loader->add_action( 'body_attributes', $frontend, 'body_attributes');
        $this->loader->add_action( 'body_id', $frontend, 'body_id');

        // Responsive video
        $this->loader->add_filter( 'embed_oembed_html', $frontend, 'responsive_video', 10, 4 ); 

        // Include shortcodes
        $this->loader->add_action( 'after_setup_theme', $frontend, 'include_shortcodes', 1 );

        // Add custom meta tags
        $this->loader->add_action( 'wp_head', $frontend, 'add_custom_meta_tags');

        // Load theme's translated strings.
        $this->loader->add_action( 'init', $frontend, 'load_theme_textdomain', 1 );

        // Filter the theme header post option to allow page specific headers
        $this->loader->add_filter( 'pre_option_theme_header_post', $frontend, 'filter_theme_header_post_option', 1 );

        $page = new Page();

        $this->loader->add_filter( 'the_content', $page, 'filter_the_content', 100 );
        $this->loader->add_filter( 'rest_prepare_page', $page, 'add_page_content_to_rest_api', 10, 3 );

        if( WOOCOMMERCE_IS_ACTIVE ){
            $woocommerce_support = new WooCommerce_Support();
            $this->loader->add_action( 'after_setup_theme', $woocommerce_support, 'add_theme_support' );
            $this->loader->add_action( 'woocommerce_before_main_content', $woocommerce_support, 'before_main_content', 10);
            $this->loader->add_action( 'woocommerce_after_main_content', $woocommerce_support, 'after_main_content', 10);
            $this->loader->add_action( 'woocommerce_before_shop_loop', $woocommerce_support, 'show_shop_header_sidebar', 15);
            $this->loader->add_action( 'wp_ajax_get_cart_quantity', $woocommerce_support, 'get_cart_unique_items_count');
            $this->loader->add_action( 'wp_ajax_nopriv_get_cart_quantity', $woocommerce_support, 'get_cart_unique_items_count');
            $this->loader->add_filter( 'template_include', $woocommerce_support, 'override_woo_templates', 40, 1 );
            $this->loader->add_action( $this->text_domain.'_add_additional_styles', $woocommerce_support, 'add_styles', 10 );
            $this->loader->add_filter( 'filter_ultimate_builder_handlebars_context', $woocommerce_support, 'add_product_meta_to_context', 10, 1 );
            $this->loader->add_action( 'wp', $woocommerce_support, 'set_up_global_product_on_single', 10 );
            $this->loader->add_action( 'theme_init_components', $woocommerce_support, 'init_components', 10 );
            $this->loader->add_filter( 'filter_mv23_globals', $woocommerce_support, 'add_woocommerce_globals', 10, 1 );
            $this->loader->add_action( 'widgets_init', $woocommerce_support, 'register_sidebar' );
        }

        if( POSTS_SUBSCRIPTION['enabled'] ){
            $posts_subscription = Posts_Subscription::getInstance();
            $this->loader->add_filter( 'post_link', $posts_subscription, 'filter_post_card_permalink', 20, 2 );
            $this->loader->add_filter( 'post_type_link', $posts_subscription, 'filter_post_card_permalink', 20, 2 );
        }

        // Initialize the Track_Posts_Data instance in the frontend:
        $track_posts_data = Track_Posts_Data::getInstance();

        // add custom scripts fields
        $theme_options = Theme_Options::getInstance();
        $this->loader->add_action( 'wp_head', $theme_options, 'print_head_scripts', 1000 );
        $this->loader->add_action( 'wp_body_open', $theme_options, 'print_body_scripts' );
        $this->loader->add_action( 'wp_footer', $theme_options, 'print_footer_scripts', 1000 );

        // Initialize the Archive_Search instance in the frontend:
        $archive_search = new Archive_Search();
        $this->loader->add_filter( 'posts_where', $archive_search, 'post_content_to_meta_queries', 10, 2 );
        $this->loader->add_action( 'pre_get_posts', $archive_search, 'customize_main_query', 10, 1 );
    }

    private function define_admin_hooks() {	
        // Classic Editor (runs its own add_filter/add_action in constructor)
        new Classic_Editor();

        $admin = new Admin();

        // CRITICAL FIX: Sanitize post fields before revision processing
        // This prevents arrays from being passed to normalize_whitespace()
        $this->loader->add_filter( 'wp_save_post_revision_check_for_changes', $admin, 'sanitize_post_before_revision_check', 1, 3 );

        // Enqueue styles and scripts.
        $this->loader->add_action( 'admin_head', $admin, 'enqueue_scripts' );

        // Register frontend styles and scripts for use in the builder.
        $frontend = new Frontend();
        $this->loader->add_action( 'admin_head', $frontend, 'register_styles' );
        $this->loader->add_action( 'admin_head', $frontend, 'register_scripts' );

        // Register navigational menus.
        $this->loader->add_action( 'init', $admin, 'register_nav_menus' );

        // Register widgert areas.
        $this->loader->add_action( 'widgets_init', $admin, 'register_widget_areas' );

        // Allow editor style.
        $this->loader->add_action( 'after_setup_theme', $admin, 'add_editor_style', 1 );
        $this->loader->add_filter( 'tiny_mce_before_init', $admin, 'add_editor_inline_style' );

        // remove WP version from RSS
        $this->loader->add_filter( 'the_generator', $admin, 'remove_rss_version' );

        // removing the dashboard widgets
        $this->loader->add_action( 'wp_dashboard_setup', $admin, 'disable_default_dashboard_widgets' );

        // customize login page
        $this->loader->add_action( 'login_enqueue_scripts', $admin, 'customize_login_css', 10 );
        $this->loader->add_filter( 'login_headerurl', $admin, 'customize_login_url' );
        $this->loader->add_filter( 'login_headertext', $admin, 'customize_login_title' );

        // Init custom posttypes
        $this->loader->add_action( 'after_setup_theme', $admin, 'register_custom_posttypes', 4 );

        // add theme my login plugin multi language support
        $this->loader->add_filter( 'tml_page_id', $admin, 'add_theme_my_login_multi_language_support' );

        // add a brand wrapper around contact form 7 mails
        if( CF7_USE_EMAIL_TEMPLATE ){
            $this->loader->add_action('wpcf7_before_send_mail', $admin, 'contact_form_7_mail_template');
        }

        // remove custom fields meta box
        $this->loader->add_action( 'add_meta_boxes', $admin, 'remove_meta_boxes');

        // add support for fonts mime types
        $this->loader->add_filter( 'upload_mimes', $admin, 'custom_mime_types_support' );

        // Lowers the metabox priority to 'core' for Yoast SEO's metabox
        $this->loader->add_filter( 'wpseo_metabox_prio', $admin, 'lower_yoast_metabox_priority' );

        // Extend Nav Menu Widget
        $this->loader->add_filter( 'widgets_init', $admin, 'extend_nav_widget' );

        // Duplicate post
        $duplicate_page = new Duplicate_Page();
        $this->loader->add_filter( 'post_row_actions', $duplicate_page, 'add_duplicate_link', 10, 2 );
        $this->loader->add_filter( 'page_row_actions', $duplicate_page, 'add_duplicate_link', 10, 2 );
        $this->loader->add_action( 'admin_action_' . Duplicate_Page::ACTION, $duplicate_page, 'handle_duplicate_request' );

        // ajax callback to load posts in listing component
        $ajax_load_posts = new Ajax_Load_Posts();

        $this->loader->add_action( "wp_ajax_load_posts", $ajax_load_posts, "load_posts" );
        $this->loader->add_action( "wp_ajax_nopriv_load_posts", $ajax_load_posts, "load_posts" );

        // Extend TinyMCE
        $tinymce = new TinyMCE;
        
        $this->loader->add_filter( 'mce_buttons', $tinymce, 'filter_buttons_in_first_row' );
        $this->loader->add_filter( 'mce_buttons_2', $tinymce, 'filter_buttons_in_second_row' );
        $this->loader->add_filter( 'tiny_mce_before_init', $tinymce, 'add_font_sizes' );
        $this->loader->add_filter( 'tiny_mce_before_init', $tinymce, 'add_font_families' );
        $this->loader->add_filter( 'tiny_mce_before_init', $tinymce, 'add_style_formats' );
        $this->loader->add_filter( 'tiny_mce_before_init', $tinymce, 'add_theme_colors' );
        $this->loader->add_filter( 'mce_external_plugins', $tinymce, 'add_plugins' );

        // Hardening WordPress
        $hardening_wp = new Hardening_WP;

        // Redirect back to homepage and not allow access to  admin for Subscribers.
        $this->loader->add_action( 'admin_init', $hardening_wp, 'redirect_admin' );

        // Return 403 (instead of the login redirect) for admin actions requested by visitors.
        $this->loader->add_action( 'init', $hardening_wp, 'block_anonymous_admin_actions' );

        // Disable admin bar on the frontend of your website for subscribers.
        $this->loader->add_action( 'after_setup_theme', $hardening_wp, 'disable_admin_bar' );
        
        // Redirect if author is in the query string
        $this->loader->add_action( 'template_redirect', $hardening_wp, 'redirect_author_page' );

        // Avoid user enumeration from the REST API
        $this->loader->add_filter( 'rest_endpoints', $hardening_wp, 'disable_rest_endpoints' );

        // Theme Options
        $theme_options = Theme_Options::getInstance();
        $theme_options_manager = Manager::getInstance();
        
        // add options page
        $this->loader->add_action( 'uf.init', $theme_options, 'init_options_page' );

        // re arrange the theme options sub menu
        $this->loader->add_filter( 'custom_menu_order', $theme_options, 'rearrange_submenu_order' );

        // Add theme colors in color picker
        $this->loader->add_action( 'admin_enqueue_scripts', $theme_options, 'enqueue_admin_scripts' );

        // int scripts for the customizer
        // $this->loader->add_action( 'customize_preview_init', $theme_options, 'enqueue_uf_customize_preview_script' );

        // show post types count
        // $this->loader->add_action( 'init', $theme_options, 'show_cpt_count', 999 );

        // add theme options export / import manager
        $this->loader->add_action( 'admin_menu', $theme_options_manager, 'register_metabox' );
        $this->loader->add_action( 'admin_enqueue_scripts', $theme_options_manager, 'enqueue_script' );
        $this->loader->add_action( 'wp_ajax_export_theme_options', $theme_options_manager, 'export_options_via_ajax' );
        $this->loader->add_action( 'wp_ajax_import_theme_options', $theme_options_manager, 'import_options_via_ajax' );

        // Builder
        $builder = Builder::getInstance();

        // $this->loader->add_action( 'after_setup_theme', $builder, 'init_components', 15 ); // theme launch at 10
        // these two methods are set to init hook (in replace of 'uf.init') and 23 priority to make sure all -plugin- post types 
        // are registered before we try to use them in some components (Listing, Listing_Filter) of the builder
        $this->loader->add_action( 'init', $builder, 'init_components', 23);
        $this->loader->add_action( 'init', $builder, 'add_meta_boxes', 23);

        $this->loader->add_action( 'uf.register_scripts', $builder, 'register_popup_containers', 20);
        $this->loader->add_action( 'uf.ajax', $builder, 'perform_popup_containers_ajax', 10, 2);
        $this->loader->add_action( 'admin_init', $builder, 'set_initial_values');
        $this->loader->add_action( 'admin_init', $builder, 'hide_editor');
        $this->loader->add_action( 'wp_ajax_get_component_view', $builder, 'ajax_get_component_view');
        $this->loader->add_filter( 'page_row_actions', $builder, 'add_ultimate_builder_link', 10, 2 );
        $this->loader->add_filter( 'post_row_actions', $builder, 'add_ultimate_builder_link', 10, 2 );

        // Off Canvas Elements
        $offcanvas_elements = Offcanvas_Elements::getInstance();

        $this->loader->add_action( 'after_setup_theme', $offcanvas_elements, 'register_post_type', 4 );
        $this->loader->add_action( 'wp_loaded', $offcanvas_elements, 'register_settings' );
        $this->loader->add_action( 'wp_enqueue_scripts', $offcanvas_elements, 'enqueue_scripts', 1000);
        $this->loader->add_action( 'wp_footer', $offcanvas_elements, 'print_elements' );

        // Regenerate all builder IDs when a builder-powered post is duplicated
        $builder_duplicate = new Builder_Duplicate( [ 'offcanvas_element', 'postcard', 'reusable_section', 'megamenu' ] );
        $this->loader->add_action( 'mv_after_duplicate_post', $builder_duplicate, 'on_duplicate', 10, 4 );

        // Templates Library
        $templates_library = Templates_Library::getInstance();
        $this->loader->add_action( 'uf.init', $templates_library, 'add_meta_boxes' );

        // Document
        if( USE_DOCUMENT_CPT ){
            $document = Document::getInstance();
            $this->loader->add_action( 'uf.init', $document, 'add_meta_boxes' );
            $this->loader->add_action( 'single_template', $document, 'single_template' );
            $this->loader->add_filter( 'filter_postcard', $document, 'filter_postcard', 10, 3 );
            $this->loader->add_filter( 'filter_ultimate_builder_handlebars_context', $document, 'add_document_data_to_handlebars_context', 10, 3 );
        }

        // ajax functions for Templates Library CPT
        $this->loader->add_action( 'wp_ajax_templates_library_save_item', $templates_library, 'save_item' );
		$this->loader->add_action( 'wp_ajax_load_templates_library_gallery', $templates_library, 'load_gallery' );
		$this->loader->add_action( 'wp_ajax_templates_library_item_action', $templates_library, 'library_item_action' );

        // Post
        $post = Post::getInstance();
        $this->loader->add_action( 'uf.init', $post, 'add_meta_boxes' );
        $this->loader->add_filter( 'post_link', $post, 'filter_the_permalink', 10, 2 );
        $this->loader->add_filter( 'post_type_link', $post, 'filter_the_permalink', 10, 2 );

        // Menu_Item
        $menu_item = Menu_Item::getInstance();
        // Add the meta boxes.
        // Use wp_loaded to make sure some post types are registered before we try to use them in the meta boxes fields (like the product post type).
        $this->loader->add_action( 'wp_loaded', $menu_item, 'add_meta_boxes' );

        // Megamenu
        $megamenu = Megamenu::getInstance();
        $this->loader->add_action( 'uf.init', $megamenu, 'add_meta_boxes' );
        
        // Footer
        $footer = Footer::getInstance();
        $this->loader->add_action( 'uf.init', $footer, 'add_meta_boxes' );

        // Header
        $header = Header::getInstance();
        $this->loader->add_action( 'uf.init', $header, 'add_meta_boxes' );

        // Single Template
        $single_template = Single_Template::getInstance();
        $this->loader->add_action( 'wp_loaded', $single_template, 'add_meta_boxes' );
        // redirect single template page to connected posttype
        $this->loader->add_action( 'template_redirect', $single_template, 'redirect_single' );

        // Archive Template
        $archive_template = Archive_Template::getInstance();
        $this->loader->add_action( 'wp_loaded', $archive_template, 'add_meta_boxes' );
        // redirect single archive page to connected posttype / taxonomy / term
        $this->loader->add_action( 'template_redirect', $archive_template, 'redirect_single' );
        
        // filter archive content if needed
        $this->loader->add_action( 'wp_head', $archive_template, 'wp_head_archive' );
        $this->loader->add_action( 'pre_get_posts', $archive_template, 'pre_get_posts' );
        
        // Postcard
        $postcard = Postcard::getInstance();
        $this->loader->add_action( 'uf.init', $postcard, 'add_meta_boxes');

        // Reusable Section
        $reusable_section = Reusable_Section_CPT::getInstance();
        $this->loader->add_action( 'uf.init', $reusable_section, 'add_meta_boxes');

        // Polylang Support
        $polylang_support = Polylang_Support::getInstance();
        $this->loader->add_filter( 'pll_get_post_types', $polylang_support, 'add_posttypes_to_pll', 10, 2 );

        // WP Media Folder Support
        if ( WPMEDIAFOLDER_IS_ACTIVE ) {
            $wp_media_folder_support = WP_Media_Folder_Support::getInstance();
            $this->loader->add_filter( 'filter_gallery_sources', $wp_media_folder_support, 'add_wp_media_folder_source' );
            $this->loader->add_filter( 'filter_gallery_content_tab_fields', $wp_media_folder_support, 'add_wp_media_folder_content_tab_fields' );
            $this->loader->add_action( 'before_gallery_process', $wp_media_folder_support, 'stop_gallery_process_if_wp_media_folder_is_empty' );
            $this->loader->add_filter( 'filter_gallery_settings', $wp_media_folder_support, 'filter_gallery_settings', 10, 2 );
            $this->loader->add_filter( 'filter_gallery_attachments', $wp_media_folder_support, 'filter_gallery_attachments', 10, 3 );
            $this->loader->add_filter( 'filter_gallery_attachment_data', $wp_media_folder_support, 'filter_gallery_attachment_data', 10, 4 );
            $this->loader->add_filter( 'filter_gallery_attachment_link_attributes', $wp_media_folder_support, 'filter_gallery_attachment_link_attributes', 10, 4 );
        }
    }

    private function define_cleanup_hooks() {
        $cleanup = new Cleanup();

        // Remove emoji's header.
        $this->loader->add_action( 'init', $cleanup, 'disable_emoji_dequeue_script' );

        // Remove junk from header.
        $this->loader->add_action( 'init', $cleanup, 'clean_up_header' );

        // Remove wpembed scripts.
        $this->loader->add_action( 'wp_footer', $cleanup, 'remove_wpembed_scripts' );

        // remove pesky injected css for recent comments widget
        $this->loader->add_filter( 'wp_head', $cleanup, 'remove_wp_widget_recent_comments_style', 1 );

        // clean up comment styles in the head
        $this->loader->add_action( 'wp_head', $cleanup, 'remove_recent_comments_style', 1 );

        // clean up gallery output in wp
        $this->loader->add_filter( 'gallery_style', $cleanup, 'clean_gallery_style' );

        // cleaning up excerpt
        $this->loader->add_filter( 'excerpt_more', $cleanup, 'clean_excerpt_more' );

        // clean styles
        $this->loader->add_action( 'wp_print_styles', $cleanup, 'clean_head_styles', 100 );
    }
}
