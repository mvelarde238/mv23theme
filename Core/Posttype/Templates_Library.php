<?php
namespace Core\Posttype;

use Core\Utils\CPT;
use WP_Query;
use Ultimate_Fields\Container;
use Ultimate_Fields\Field;

class Templates_Library {

	private static $instance = null;

	public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Templates_Library();
        }
        return self::$instance;
    }

    private function __construct(){}

	public function register_posttype(){
		$templates_library = new CPT(
			array(
				'post_type_name' => 'templates_library', 
				'singular' => 'Template',
				'plural' => 'Templates'
			),
			array(
				'show_ui' => false,
				// 'show_in_menu' => 'edit.php?post_type=page',
				"show_in_menu" => false,
				'show_in_nav_menus' => false,
				'show_in_admin_bar' => false,
				'exclude_from_search' => true,
				'supports' => array('title','thumbnail'),
				'menu_icon' => 'dashicons-tagcloud',
				'public' => false,
			)
		);
		
		$templates_library->register_taxonomy(array(
			'taxonomy_name' => 'templates_library_tax',
			'singular' => __('Template Category', 'mv23theme'),
			'plural' => __('Template Categories', 'mv23theme'),
			'slug' => 'templates_library_tax'
		));
	}

	public function add_meta_boxes(){
		Container::create( 'template_data_container' )
			->add_location( 'post_type', array('templates_library') )
			->add_fields(array(
				Field::create( 'textarea', 'template_data' )
					->set_rows(20)
			));
	}

	/**
	 * Validates the builder nonce and the user capability before running a library action.
	 * Responds with an error and stops the request when the check fails.
	 */
	private function authorize( $capability = 'edit_posts', $object_id = null ) {
	    $nonce = isset( $_REQUEST['nonce'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['nonce'] ) ) : '';
	    $nonce_ok = (bool) wp_verify_nonce( $nonce, 'ultimate_builder_preview' );
	    $can = $object_id ? current_user_can( $capability, $object_id ) : current_user_can( $capability );

	    if ( ! $nonce_ok || ! $can ) {
	        wp_send_json( array(
	            'status'  => 'error',
	            'message' => __( 'You are not allowed to perform this action.', 'mv23theme' ),
	        ), 403 );
	    }
	}

	private function is_library_item( $post_id ) {
	    return $post_id > 0 && get_post_type( $post_id ) === 'templates_library';
	}

	public function save_item() {

	    $this->authorize( 'edit_posts' );

	    $title = isset( $_REQUEST['title'] ) ? $_REQUEST['title'] : '';
	    $category = isset( $_REQUEST['category'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['category'] ) ) : '';
	    $template_data = isset( $_REQUEST['template_data'] ) ? $_REQUEST['template_data'] : '';

	    if ( ! is_string( $title ) || ! is_string( $template_data ) ) {
	        $title = $template_data = '';
	    }

	    if ( !empty($title) && !empty($template_data) ) {

	        $params = array(
	            'post_title' => wp_strip_all_tags($title),
	            'post_type'  => 'templates_library',
	            'post_status'   => 'publish',
	            'meta_input' => array(
	                'template_data' => $template_data
	            )
	        );
	        $post_id = wp_insert_post( $params, true );

	        if (!is_wp_error($post_id)) {
				$result['status'] = "success";
				$result['message'] = sprintf(__('The item "%s" has been saved in the library', 'mv23theme'), $title);

	            if($category) {
					$term_response = wp_set_object_terms($post_id, $category, 'templates_library_tax');
				}

				// Save the screenshot as the post's featured image if provided
				if ( !empty($_REQUEST['thumbnail']) && is_string( $_REQUEST['thumbnail'] ) ) {
					$data_url = $_REQUEST['thumbnail'];
					$allowed_thumb_types = array( 'image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp' );
					if ( preg_match( '/^data:(image\/[a-z]+);base64,/i', $data_url, $type ) && isset( $allowed_thumb_types[ strtolower( $type[1] ) ] ) ) {
						$image_data = base64_decode( substr( $data_url, strpos( $data_url, ',' ) + 1 ), true );
						$mime_type  = strtolower( $type[1] );
						$extension  = $allowed_thumb_types[ $mime_type ];
						$filename   = 'template-thumb-' . $post_id . '.' . $extension;

						// The decoded content must really be an image of the declared type
						$image_info = $image_data ? @getimagesizefromstring( $image_data ) : false;
						$upload = ( $image_info && $image_info['mime'] === $mime_type )
							? wp_upload_bits( $filename, null, $image_data )
							: array( 'error' => 'invalid_image' );

						if ( empty( $upload['error'] ) ) {
							$attachment = array(
								'post_mime_type' => $mime_type,
								'post_title'     => $filename,
								'post_content'   => '',
								'post_status'    => 'inherit',
							);
							$attach_id = wp_insert_attachment( $attachment, $upload['file'], $post_id );
							if ( !is_wp_error( $attach_id ) ) {
								require_once( ABSPATH . 'wp-admin/includes/image.php' );
								$attach_meta = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
								wp_update_attachment_metadata( $attach_id, $attach_meta );
								set_post_thumbnail( $post_id, $attach_id );
							}
						}
					}
				}
	        } else {
	            $result['status'] = "error";
	            $result['message'] = __('The item could not be saved in the library', 'mv23theme');
	        }

	    } else {
	        $result['status'] = "error";
	        $result['message'] = __('Incorrect parameters were sent', 'mv23theme');
	    }

	    if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
	        $result = json_encode($result);
	        echo $result;
	    }
	    else {
	        header("Location: ".$_SERVER["HTTP_REFERER"]);
	    }
	    wp_die();
	}

	public function load_gallery() {

	    $this->authorize( 'edit_posts' );

	    $args_query = array( 
	        'post_type' => 'templates_library', 
	        'posts_per_page' => -1
	    );

		if (isset($_REQUEST['categories']) && is_array($_REQUEST['categories']) && count($_REQUEST['categories']) > 0) {
			$args_query['tax_query'] = array(
				array(
					'taxonomy' => 'templates_library_tax',
					'field'    => 'slug',
					'terms' => array_map( 'sanitize_text_field', wp_unslash( $_REQUEST['categories'] ) )
				)
			);
		}

	    $query = new WP_Query( $args_query ); 

	    if ($query->have_posts()) :
	        $result['status'] = "success";

	        ob_start();
	        echo '<div class="templates-library__gallery">';
	        while ( $query->have_posts() ) : 
	            $query->the_post();
	            include( locate_template( 'partials/card/postcard-template-item.php', false, false ) ); 
	        endwhile;
	        echo '</div>';

	        $result['content'] = ob_get_clean();
	    else:
	        $result['status'] = "error";
	        $result['message'] = __('There are no components saved in the library yet.', 'mv23theme');
	    endif;

	    if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
	        $result = json_encode($result);
	        echo $result;
	    } else {
	        header("Location: ".$_SERVER["HTTP_REFERER"]);
	    }
	    wp_die();
	}

	public function library_item_action() {

	    $post_id = isset($_REQUEST['post_id']) ? intval($_REQUEST['post_id']) : 0;
	    $item_action = isset($_REQUEST['item_action']) ? sanitize_text_field(wp_unslash($_REQUEST['item_action'])) : '';

	    // Only library items can be targeted, never arbitrary posts
	    if ( ! $this->is_library_item( $post_id ) ) {
	        wp_send_json( array(
	            'status'  => 'error',
	            'message' => __('Incorrect parameters were sent', 'mv23theme'),
	        ), 400 );
	    }

	    $capability = ( $item_action === 'delete' ) ? 'delete_post' : ( ( $item_action === 'insert' ) ? 'read_post' : 'edit_post' );
	    $this->authorize( $capability, $post_id );

	    if ( !empty($item_action) ) {
	        if ($item_action == 'insert') {
	            $template_data = get_post_meta( $post_id, 'template_data', true );
			
	            if ($template_data) :
	                $result['status'] = "success";
	                $result['template_data'] = $template_data;
	            else:
	                $result['status'] = "error";
	                $result['message'] = __('The requested data could not be found.', 'mv23theme');
	            endif;

	        } else if($item_action == 'delete') {
	            $thumb_id = get_post_thumbnail_id($post_id);
	            if(wp_delete_post($post_id)){
	                // Only remove the image if it was generated for this item
	                if ($thumb_id && (int) wp_get_post_parent_id($thumb_id) === $post_id) {
	                    wp_delete_attachment($thumb_id, true);
	                }
	                $result['status'] = "success";
	            } else {
	                $result['status'] = "error";
	                $result['message'] = __('The selected item could not be deleted.', 'mv23theme');
	            }

	        } else if($item_action == 'add-thumbnail') {
	            $thumb_id = isset($_REQUEST['thumb_id']) ? absint($_REQUEST['thumb_id']) : 0;

	            if ($thumb_id && wp_attachment_is_image($thumb_id) && current_user_can('edit_post', $thumb_id) && update_post_meta( $post_id, '_thumbnail_id', $thumb_id )) {
	                $result['status'] = "success";
	            } else {
	                $result['status'] = "error";
	                $result['message'] = __('The selected image could not be assigned.', 'mv23theme');
	            }

	        } else if($item_action == 'remove-thumbnail') {
	            if (delete_post_thumbnail($post_id)) {
	                $result['status'] = "success";
	            } else {
	                $result['status'] = "error";
	                $result['message'] = __('The selected image could not be removed.', 'mv23theme');
	            }

	        } else {
	            $result['status'] = "error";
	            $result['message'] = __('Incorrect parameters were sent', 'mv23theme');
	        }

	    } else {
	        $result['status'] = "error";
	        $result['message'] = __('Incorrect parameters were sent', 'mv23theme');
	    }

	    if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
	        $result = json_encode($result);
	        echo $result;
	    }
	    else {
	        header("Location: ".$_SERVER["HTTP_REFERER"]);
	    }
	    wp_die();
	}
}
