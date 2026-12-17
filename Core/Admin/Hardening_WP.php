<?php
namespace Core\Admin;

class Hardening_WP{
    public function redirect_admin(){
        if ( ! current_user_can( 'edit_posts' ) ){
            if (defined( 'DOING_AJAX' ) and DOING_AJAX) {
                // do nothing
            } else {
                // Admin actions (?action=...) must be denied, not silently redirected, so they never look successful
                global $pagenow;
                if ( isset( $_REQUEST['action'] ) && $pagenow !== 'admin-post.php' ) {
                    wp_die( esc_html__( 'You are not allowed to do this.', 'mv23theme' ), '', array( 'response' => 403 ) );
                }
                wp_redirect( home_url() );
                exit;
            }
        }
    }

    /**
     * Visitors who are not logged in get a 403 on admin actions instead of the login redirect.
     * admin-ajax.php and admin-post.php are excluded because they serve public (nopriv) requests.
     */
    public function block_anonymous_admin_actions(){
        global $pagenow;

        if ( ! is_admin() || is_user_logged_in() || ! isset( $_REQUEST['action'] ) ) return;
        if ( in_array( $pagenow, array( 'admin-ajax.php', 'admin-post.php' ), true ) ) return;

        wp_die( esc_html__( 'You are not allowed to do this.', 'mv23theme' ), '', array( 'response' => 403 ) );
    }

    public function disable_admin_bar() {
        if ( ! current_user_can('edit_posts') ) {
            add_filter('show_admin_bar', '__return_false');
        }
    }

    public function redirect_author_page() {
        if (is_author()) {
            wp_redirect(home_url());
            exit;
        }
    }

    public function disable_rest_endpoints($endpoints) {
        if (isset($endpoints['/wp/v2/users'])) {
            unset($endpoints['/wp/v2/users']);
        }
        return $endpoints;
    }
}