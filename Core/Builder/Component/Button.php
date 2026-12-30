<?php
namespace Core\Builder\Component;

use Ultimate_Fields\Field;
use Core\Builder\Component;
use Core\Builder\Template_Engine;
use Core\Builder\Template_Engine\Actions;
use Ultimate_Fields\Ultimate_Builder\Handlebars;

class Button extends Component {

    public function __construct() {
		parent::__construct(
			'button',
			__( 'Button', 'mv23theme' )
		);
	}

    public static function get_icon() {
        return 'dashicons-button';
    }

	public static function get_fields() {

        $button_styles = apply_filters( 'filter_core_button_styles', array(
            'btn' => __('Default Button', 'mv23theme'),
            'btn btn--main-color' => __('Corporate Button 1', 'mv23theme'),
            'btn btn--secondary-color' => __('Corporate Button 2', 'mv23theme'),
            'btn btn--outline' => __('Outlined Button', 'mv23theme'),
            'btn btn--outline-main-color' => __('Outlined Button 1', 'mv23theme'),
            'btn btn--outline-secondary-color' => __('Outlined Button 2', 'mv23theme'),
            'btn btn--white' => __('White Button', 'mv23theme'),
            'link' => __('Link', 'mv23theme')
        ));

		$fields = array(
            Field::create( 'tab', __('Content','mv23theme') ), 
            Field::create( 'text', 'text'  )
                ->hide_label()->set_placeholder( __('Enter button text ...', 'mv23theme') )
                ->add_dynamic_data_selector(),
                
            Field::create( 'radio', 'url_type' )
                ->hide_label()->set_prefix( __('Destination', 'mv23theme') )
                ->set_default_value( 'internal' )
                ->set_orientation( 'horizontal' )
                ->add_options( array(
                    'internal' => __('Internal Page', 'mv23theme'),
                    'external' => __('Other', 'mv23theme'),
                ))->add_dependency('download_file',0 , '='),
            Field::create( 'wp_object', 'post', '' )->set_button_text( __('Select Page', 'mv23theme') )
                ->add_dependency('download_file',0 , '=')
                ->add_dependency('url_type','internal','='),
            Field::create( 'text', 'url', '' )
                ->add_dependency('download_file',0 , '=')
                ->add_dependency('url_type','external','=')
                ->add_dynamic_data_selector(),
    
            Field::create( 'checkbox', 'new_tab' )->set_text( __('Open in a new window', 'mv23theme') )
                ->hide_label(),

            Field::create( 'checkbox', 'download_file' )->set_text( __('Download a file', 'mv23theme') )->hide_label(),
            Field::create( 'radio', 'download_file_type' )
                ->hide_label()->set_prefix( __('Choose', 'mv23theme') )
                ->set_orientation( 'horizontal' )
                ->add_options( array(
                    'file' => __('Select File', 'mv23theme'),
                    'url' => __('Enter URL', 'mv23theme')
                ))
                ->set_default_value( 'file' )
                ->add_dependency('download_file'),
            Field::create( 'file', 'file' )->hide_label()->add_dependency('download_file')->add_dependency('download_file_type','file','='),
            Field::create( 'text', 'file_url' )->hide_label()->add_dependency('download_file')->add_dependency('download_file_type','url','='),

            Field::create( 'tab', __('Style', 'mv23theme') ),
            Field::create( 'select', 'button_style' )
                ->hide_label()
                ->add_options( $button_styles )
                ->set_default_value( 'btn btn--main-color' ),

            Field::create( 'checkbox', 'fullwidth' )->set_text( __('Full width button', 'mv23theme') )->hide_label(),

            Field::create( 'tab', __('Icon', 'mv23theme') ),
            Field::create( 'icon', 'icon' )
                ->hide_label()
                ->add_set( 'bootstrap-icons' )
                ->add_set( 'font-awesome' )
                ->set_width( 50 ),
            Field::create( 'radio', 'icon_position', __('Position', 'mv23theme'))->add_options( array(
                'left' => __('Left', 'mv23theme'),
                'right' => __('Right', 'mv23theme')
            ))->set_orientation( 'horizontal' )->set_width(50),

            Field::create( 'tab', '_other_settings', __('Attributes', 'mv23theme') ),
            Field::create( 'repeater', 'button_attributes' )
                ->hide_label()
                ->set_add_text(__('Add', 'mv23theme'))
                ->set_layout( 'grid' )
                ->add_group('item', array(
                    'title_template' => '<%= attribute %> : <%= value %>',
                    'fields' => array(
                        Field::create( 'text', 'attribute' )
                            ->hide_label()->set_prefix( __('Attribute', 'mv23theme') )
                            ->set_placeholder( __('Attribute', 'mv23theme') ),
                        Field::create( 'text', 'value' )
                            ->hide_label()->set_prefix( __('Value', 'mv23theme') )
                            ->set_placeholder( __('Value', 'mv23theme') )
                    )
            ))           
        );

		return $fields;
	}

    public static function display( $args ){
        if( Template_Engine::is_restricted( $args ) ) return;
        
        $args['html_tag'] = 'a';
		$args['additional_classes'][] = 'component';
        $args['__type'] = 'button-cmp';

        $args['additional_classes'][] = $args['button_style'] ?? 'btn btn--main-color';
        $fullwidth = (isset($args['fullwidth'])) ? $args['fullwidth'] : false;
        if($fullwidth) $args['additional_classes'][] = 'btn-block';
            
        $text = (isset($args['text']) && !empty($args['text'])) ? wp_kses_post( Handlebars::parse($args['text']) ) : '';
        $icon = (isset( $args['icon'])) ? $args['icon'] : null;
        if( $icon ) {
            $icon_position = $args['icon_position'] ?: 'left';
            $icon_prefix = (str_starts_with($icon,'fa')) ? 'fa' : 'bi';
            $icon_html = '<i class="'.esc_attr($icon_prefix.' '.$icon).'"></i>';
            $args['additional_classes'][] = 'btn--icon-'.$icon_position;
        
            $text = ( $icon_position === 'left' ) ? $icon_html.$text : $text.$icon_html;
        } 

        $type = (isset($args['download_file']) && $args['download_file']) ? 'download' : 'link';
        $href = '#';
        
        if($type == 'link'){
            $url_type = $args['url_type'];
            switch ($url_type) {
                case 'external':
                    $href = Handlebars::parse($args['url']);
                    break;
                
                case 'internal':
                    if($args['post']){
                        $href = get_permalink( str_replace('post_','',$args['post']) );
                    }
                    break;
            }
            if( isset($args['new_tab']) && $args['new_tab'] == 1) {
                $args['additional_attributes']['target'] = '_blank';
            }   
        }

        if($type == 'download'){
            $download_file_type = (isset($args['download_file_type'])) ? $args['download_file_type'] : 'file';

            switch ($download_file_type) {
                case 'file':
                    if($args['file']){
                        $href = wp_get_attachment_url( $args['file'] );
                    }
                    break;
                case 'url':
                    if($args['file_url']){
                        $href = Handlebars::parse($args['file_url']);
                    }
                    break;
            }

            if( isset($args['new_tab']) && $args['new_tab'] == 1) {
                $args['additional_attributes']['target'] = '_blank';
            } else {
                $args['additional_attributes']['download'] = 'download';
            }
        }
        $args['additional_attributes']['href'] = $href;

        // Process custom attributes
        $attributes = ( isset($args['button_attributes']) ) ? $args['button_attributes'] : array();
        $additional_attrs = ''; 
        if( is_array($attributes) && count($attributes) > 0 ){
            foreach ($attributes as $item) {
                if( $item['attribute'] && $item['value'] ){
                    if( $item['attribute'] == 'class' ){
                        $args['additional_classes'][] = $item['value'];
                    } else {
                        $args['additional_attributes'][$item['attribute']] = $item['value'];
                    }
                }
            }
        }

        // Check action settings
        $action = Actions::get_code( $args );
        if( $action && $action['attributes'] ){
            foreach ($action['attributes'] as $attr_key => $attr_value) {
                if( $attr_key == 'class' ){
                    $args['additional_classes'][] = $attr_value;
                } else {
                    $args['additional_attributes'][$attr_key] = $attr_value;
                }
            }
        }
		
        $attributes = Template_Engine::generate_attributes( $args );
		ob_start();
        echo '<'.$args['html_tag'].' '.$attributes.'>';
        if($text) echo $text;
        echo '</'.$args['html_tag'].'>';
		return ob_get_clean();
	}
}

new Button();