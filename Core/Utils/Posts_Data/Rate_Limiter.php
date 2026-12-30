<?php
namespace Core\Utils\Posts_Data;

/**
 * Per IP/post rate limiting for the public counter actions (likes, downloads, previsualizations).
 * Uses a fixed window stored in a transient.
 */
trait Rate_Limiter {

    /**
     * Returns true when the request is allowed (and registers it), false when the limit was reached.
     *
     * @param string $action  Counter action key (post_like, download_count, ...)
     * @param int    $post_id
     * @param int    $limit   Max requests per window
     * @param int    $window  Window length in seconds
     */
    private static function rate_limit_allows( $action, $post_id, $limit, $window ) {
        $limit  = (int) apply_filters( 'mv23_counter_rate_limit', $limit, $action, $post_id );
        $window = (int) apply_filters( 'mv23_counter_rate_limit_window', $window, $action, $post_id );

        if ( $limit <= 0 || $window <= 0 ) return true;

        $key   = 'mv23_rl_' . md5( $action . '|' . self::get_request_ip() . '|' . (int) $post_id );
        $data  = get_transient( $key );
        $now   = time();

        if ( ! is_array( $data ) || empty( $data['expires'] ) || $data['expires'] <= $now ) {
            $data = array( 'count' => 0, 'expires' => $now + $window );
        }

        if ( $data['count'] >= $limit ) return false;

        $data['count']++;
        set_transient( $key, $data, max( 1, $data['expires'] - $now ) );

        return true;
    }

    // REMOTE_ADDR only: forwarded headers are client-controlled. Behind a proxy use the filter.
    private static function get_request_ip() {
        $ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
        return (string) apply_filters( 'mv23_counter_rate_limit_ip', $ip );
    }

    private static function send_rate_limit_error() {
        status_header( 429 );
        wp_send_json_error( 'Too many requests.', 429 );
    }
}
