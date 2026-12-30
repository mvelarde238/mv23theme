<?php
namespace Core\Builder\Template_Engine;

Class Video{
    public static function get_video_data( $args ){
        $video_data = array( 'url' => null, 'code' => null );

        $video_source = ( isset($args['video_source']) ) ? $args['video_source'] : 'selfhosted';

        $defaults = array(
            'bgc' => "",
            'controls' => 1,
            'loop' => 0,
            'muted' => 0,
            'autoplay' => 0,
            'opacity' => 100,
            'classes' => '', // 'class1 class2 ...'
            'styles' => '' // 'property1: value; property2: value; ...'
        );
        // source could be common settings or component Video
        $video_settings_source = (isset($args['video_settings'])) ? $args['video_settings'] : $args;
        $video_settings = wp_parse_args( $video_settings_source, $defaults );        

        // video styles
        $video_styles = array();
        if( $video_settings['bgc'] ) $video_styles[] = 'background-color:'.$video_settings['bgc'];
        if( ($video_settings['opacity'] != 100) ) $video_styles[] = '--video-opacity:'.($video_settings['opacity']/100);

        if( $video_source == 'selfhosted' ){
            $videos = ( isset($args['video']) ) ? $args['video'] : array();
            $video_id = (isset($videos['videos']) &&  is_array($videos['videos']) && count($videos['videos'])) ? $videos['videos'][0] : null;
            if($video_id) {
            	$video_url = wp_get_attachment_url($video_id);
                if($video_url){
                    $poster = ( $videos['poster'] ) ? wp_get_attachment_url( $videos['poster'] ) : null;
                    $video_data['url'] = $video_url;
                    $video_data['code'] = '<video ';

                    $video_settings_classes = ( is_array($video_settings['classes']) ) ? implode(' ', $video_settings['classes']) : $video_settings['classes'];
                    // error_log($video_settings_classes);

                    if( $video_settings['classes'] ) $video_data['code'] .= ' class="'.esc_attr($video_settings_classes).'"';
                    if( $video_settings['controls'] ) $video_data['code'] .= ' controls';
                    if( $video_settings['muted'] ) $video_data['code'] .= ' muted';
                    if( $video_settings['loop'] ) $video_data['code'] .= ' loop';
                    if( $poster ) $video_data['code'] .= ' poster="'.esc_url($poster).'"';
                    if( $video_settings['autoplay'] ) $video_data['code'] .= ' autoplay playsinline';
                    if( $video_settings['styles'] ) $video_styles = array_merge($video_styles, explode(';', $video_settings['styles']));
                    if( count($video_styles) ) $video_data['code'] .= ' style="'.esc_attr(implode(';',$video_styles)).'"';
                    $video_data['code'] .= '><source src="'.esc_url($video_url).'">Your browser does not support the video tag.</video>';
                }
            }
        }

        if( $video_source == 'external' ){
            $video_url = $args['external_url'];
            if( $video_url ){
                $video_data['url'] = $video_url;

                // $video_id = get_video_details_from_url($video_url)['id'];

                $video_args = array(
                    'width' => '100%',
                    'height' => '100%',
                    'noInfo' => '&showinfo=0&rel=0',
                    'autoplay' => '&autoplay=0'
                );
                if( !$video_settings['controls'] ) $video_args['noControls'] = '&controls=0';
                if( $video_settings['muted'] ) $video_args['muted'] = '&mute=1';
                if( $video_settings['autoplay'] ) $video_args['autoplay'] = '&autoplay=1';
                if( $video_settings['loop'] ) $video_args['loop'] = '&loop=1';            
                if( $video_settings['classes'] ) $video_args['classes'] = $video_settings['classes'];
                if( $video_settings['styles'] ) $video_styles = array_merge($video_styles, explode(';', $video_settings['styles']));
                if( count($video_styles) ) $video_args['style'] = implode(';',$video_styles);

                $video_data['code'] = wp_oembed_get( $video_url, $video_args );
            }
        }

        // if there isn't a video, show a placeholder
        if( !$video_data['code'] ){
            $video_data['code'] = '<img class="no-video" src="'.get_stylesheet_directory_uri().'/assets/images/novideo.jpg" />';
            $video_data['video'] = array( "videos" => array() );
        }

    	return $video_data;
    }

    /**
     * Add params to wp_oembed_get() function
     */
    public static function filter_oembed_result(){
        add_filter('oembed_result', function($html, $url, $args) {
            $add_params = 'embed/$1';
            if( isset($args['noControls']) ) $add_params .= $args['noControls'];
            if( isset($args['autoplay']) ) $add_params .= $args['autoplay'];
            if( isset($args['muted']) ) $add_params .= $args['muted'];
            if( isset($args['loop']) ) $add_params .= $args['loop'];
            if( isset($args['noInfo']) ) $add_params .= $args['noInfo'];
        
            $return = preg_replace('@embed/([^"&]*)@', $add_params, $html);

            // Add class and style
            $class = isset($args['classes']) ? esc_attr($args['classes']) : '';
            $style = isset($args['style']) ? esc_attr($args['style']) : '';
            if ($class || $style) {
                $replace = '<iframe';
                if ($class) $replace .= ' class="' . $class . '"';
                if ($style) $replace .= ' style="' . $style . '"';

                $return = preg_replace('/<iframe/', $replace, $return, 1);
            }

            return $return;
        }, 10, 3);
    }
}