<?php
namespace Core\Builder;

use Core\Builder\Template_Engine\Id;
use Core\Builder\Template_Engine\Style;
use Core\Builder\Template_Engine\Actions;
use Core\Builder\Template_Engine\Classes;
use Core\Builder\Template_Engine\Video;
use Core\Builder\Template_Engine\Scroll_Animations;
use Core\Frontend\Page;
use Core\Builder\Core as Builder_Core;
use Core\Builder\Conditional_Rendering;

class Template_Engine{
	private static $instance = null;
    
    /**
     * Holds a key value reference of Repeater_Group[__type] => Component Class
     * that will be processed by the engine
     */
    private static $components = array();

    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Template_Engine();
            Video::filter_oembed_result();
        }
        return self::$instance;
    }
    
    // Constructor privado para evitar la creación directa de la instancia
    private function __construct(){}

    public function handle( $component_data ){
        $template = '';

        foreach (self::$components as $key => $class_name) {
            if( $key === $component_data['type'] ){
                $template = $class_name::display( $component_data );
            }     
        }

        return $template;
    }

    public static function register_component( $id, $class_name ){
        self::$components[ $id ] = $class_name;
    }

    public static function get_components(){
        return self::$components;
    }

    public static function generate_attributes( $args ){
        $attributes = array();
        
        $id = Id::get_id( $args );
        $style_data = Style::get_data( $args );
        $classes = Classes::get_classes( $args );

        if( $id ) $attributes['id'] = $id;
        if( $classes ) $attributes['class'] = implode(' ', $classes);
        if( $style_data['inline_styles'] ) $attributes['style'] = $style_data['inline_styles'];
        if( SCROLL_ANIMATIONS ){
            if( 
                isset($args['scroll_animations_settings']) && 
                is_array($args['scroll_animations_settings']) && 
                isset($args['scroll_animations_settings']['groups']) && 
                is_array($args['scroll_animations_settings']['groups']) )
            {
                $animations_settings = $args['scroll_animations_settings'];
                $attributes['data-scroll-animations'] = Scroll_Animations::get_animations( $animations_settings );
            }
        } 
        if (isset($args['additional_attributes']) && is_array($args['additional_attributes']) && !empty($args['additional_attributes'])){
            $attributes = array_merge( $attributes, $args['additional_attributes'] );
        }
        
        $attributes_string = '';
        if( !empty($attributes) ){
            foreach( $attributes as $key => $value ){
                // Attribute names can come from component data: reject invalid names and inline event handlers
                if ( ! is_string( $key ) || ! preg_match( '/^[a-zA-Z_:][-a-zA-Z0-9_:.]*$/', $key ) || stripos( $key, 'on' ) === 0 ) continue;
                if ($value !== null && ! is_array( $value )){
                    $escaped = in_array( strtolower( $key ), array( 'href', 'src', 'action', 'formaction', 'poster', 'xlink:href' ), true ) ? esc_url( $value ) : esc_attr( $value );
                    $attributes_string .= $key.'="'.$escaped.'" ';
                }
            }
        }
        return $attributes_string;
    }

    /**
     * Returns a safe HTML tag name. Tags come from component data, so only known tags are allowed.
     */
    public static function sanitize_html_tag( $tag, $default = 'div' ){
        $allowed = array(
            'div', 'section', 'article', 'aside', 'header', 'footer', 'main', 'nav', 'span', 'p',
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'a', 'button', 'form', 'ul', 'ol', 'li', 'figure', 'figcaption', 'blockquote',
        );
        $tag = is_string( $tag ) ? strtolower( trim( $tag ) ) : '';
        return in_array( $tag, $allowed, true ) ? $tag : $default;
    }

    public static function component_wrapper( $key, $args ){
        $attributes = self::generate_attributes( $args );

        $html_tag = self::sanitize_html_tag( $args['html_tag'] ?? '' );
        $action = Actions::get_code( $args );
        $clickable_area = ( isset($action['clickable_area']) ) ? $action['clickable_area'] : 'inner_content';

        ob_start();
        if ($key == 'start'){
            if( $clickable_area === 'entire_component' ) echo self::check_actions( $action, 'start' );
            echo '<'.$html_tag.' '.$attributes.'>';
            self::check_hooks( $args, 'start' );
            do_action( 'after_component_wrapper_start', $args );
            echo self::check_video_background( $args );
            echo self::check_slider_background( $args );
            if( $clickable_area === 'inner_content' || $clickable_area === 'extra_layer' ) echo self::check_actions( $action, 'start' );
        }
        if ($key == 'end'){
            if( $clickable_area === 'inner_content' ) echo self::check_actions( $action, 'end' );
            do_action( 'before_component_wrapper_end', $args );
            self::check_hooks( $args, 'end' );
            echo '</'.$html_tag.'>';
            if( $clickable_area === 'entire_component' ) echo self::check_actions( $action, 'end' );
        } 
        return ob_get_clean();
    }

    public static function check_components( $args ){
        if( isset($args['components']) ){
            $components = $args['components'];
            ob_start();
			foreach ($components as $component) {
                echo Template_Engine::getInstance()->handle( $component );
            }
            return ob_get_clean();
		}
    }

    public static function check_actions( $action, $key ){
        if( $action && $key == 'start' ) echo $action['start'];
        if( $action && $key == 'end' ) echo $action['end'];
    }

    public static function check_video_background( $args ){
        $video = '';
        
        if ( isset($args['settings']['video_background']) ) {
            $args['settings']['video_background']['video_settings']['classes'] = 'video-background'; 
            $video_data = Video::get_video_data( $args['settings']['video_background'] );
            if($video_data['code']) $video = $video_data['code'];
        }
        
        return $video;
    }

    public static function check_slider_background( $args ){
        $slider_background = '';
        if( isset($args['settings']['slider_background']) ){
            $slider_background_settings = $args['settings']['slider_background'];
            if($slider_background_settings['use'] && !empty($slider_background_settings['shortcode'])){
                $slider_background = '<div id="slider-background" class="slider-background">'.do_shortcode($slider_background_settings['shortcode']).'</div>';
            }
        }
        return $slider_background;
    }

    public static function is_restricted( $args ){
        $is_restricted = false;

        $visibility_settings = $args['visibility_settings'] ?? array();
        $is_restricted_by_rules = Conditional_Rendering::instance()->should_hide_element( $visibility_settings );
        if( $is_restricted_by_rules ) $is_restricted = true;
    
        return $is_restricted;
    }

    public static function check_hooks( $args, $position = 'start' ){
        $settings = $args['settings'] ?? array();
        $hooks = $settings['hooks'] ?? array();
        if( is_array($hooks) ){
            foreach( $hooks as $hook ){
                $hook_position = ( isset($hook['hook_position']) && $hook['hook_position'] === 'end' ) ? 'end' : 'start';
                if( $hook_position !== $position || empty($hook['hook_name']) ) continue;
                do_action( $hook['hook_name'] );
            }
        }
    }
}