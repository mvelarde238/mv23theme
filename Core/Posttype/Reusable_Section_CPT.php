<?php
namespace Core\Posttype;

use Core\Builder\Component;
use Ultimate_Fields\Container;
use Ultimate_Fields\Field;
use Core\Builder\Template_Engine;
use Core\Utils\CPT;
use Core\Frontend\Page;
use Core\Builder\Core as Builder_Core;

class Reusable_Section_CPT {

    private static $instance = null;

	public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Reusable_Section_CPT();

            add_action( 'theme_init_components', function(){
                new Reusable_Section();
            });
        }
        return self::$instance;
    }

    private function __construct(){}

	public function register_posttype(){
        new CPT(
            array(
                'post_type_name' => 'reusable_section',
                'singular' => __('Reusable Section', 'mv23theme'),
                'plural' => __('Reusable Sections', 'mv23theme')
            ), 
            array(
                'show_in_menu' => 'theme-options-menu',
                'show_in_nav_menus'   => false,
                'exclude_from_search' => true,
                'supports'            => array('title','page-attributes','revisions'),
                'public'              => false,
                'show_ui'             => true,
                'show_in_admin_bar'   => false,
            )
        );
    }

    public function get_reusable_sections(){
        $reusable_sections = array( 'choose'=>__('Choose','mv23theme') );
        
        $sections = get_posts( array('post_type' => 'reusable_section','posts_per_page' => -1, 'post_status' => 'publish') );

        for ($i=0; $i < count($sections); $i++) { 
	        setup_postdata( $sections[$i] );
	        $reusable_sections[$sections[$i]->ID] = $sections[$i]->post_title;
        };
        wp_reset_postdata();

        return $reusable_sections;
    }

    public function add_meta_boxes(){
        Container::create( 'reusable_section_settings' )
            ->add_location( 'post_type', 'reusable_section' )
            ->set_description_position('label')
		    ->set_title('Reusable Section Settings')
		    ->add_fields(array(
                Field::create( 'ultimate_builder', 'page_content', __('Content','mv23theme') )
                    ->add_groups( Builder_Core::getInstance()->get_groups_for_builder() )
            ));
    }
}

class Reusable_Section extends Component{

    /**
     * Holds the repeater group instantiated by the parent constructor
     */
    private static $the_group;

    public function __construct() {
		self::$the_group = parent::__construct(
			'reusable-section',
			__( 'Reusable Section', 'mv23theme' ),
            array(
                'add_common_settings' => false
            )
		);
	}

    public static function the_group() {
        return self::$the_group;
    }

    public static function get_icon() {
        return 'dashicons dashicons-welcome-widgets-menus';
    }

    public static function get_fields() {
        $fields = array( 
            Field::create( 'select', 'reusable_section', __('Select', 'mv23theme') )
                ->set_default_value('choose')
                ->add_options( Reusable_Section_CPT::getInstance()->get_reusable_sections() )
        );

		return $fields;
	}

    public static function display( $args ){
        if( Template_Engine::is_restricted( $args ) ) return;

        // The ID can come from component data: only published reusable sections can be rendered
        $section_id = is_numeric( $args['reusable_section'] ?? null ) ? absint( $args['reusable_section'] ) : 0;
        if( ! $section_id || get_post_type( $section_id ) !== 'reusable_section' || get_post_status( $section_id ) !== 'publish' ) return;

        $page = new Page();
		$page_content = $page->the_content( $section_id );
        ob_start();
        echo Template_Engine::component_wrapper('start', $args);
        echo $page_content;
        echo Template_Engine::component_wrapper('end', $args);
        return ob_get_clean();
    }
}