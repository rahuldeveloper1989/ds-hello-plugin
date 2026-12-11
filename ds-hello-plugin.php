<?php
/**
 * Plugin Name: DS Hello Plugin
 * Description: Shows a custom message at the end of every post.
 * Version: 1.0
 * Author: Debasish Singha Roy
 */

if ( ! defined( 'ABSPATH' ) ) exit;
add_filter( 'the_content', function ( $content ) {
    if ( is_single() ) {
        $words   = str_word_count( wp_strip_all_tags( $content ) );
        $minutes = max( 1, ceil( $words / 200 ) );
        $content .= '<p><strong>Thanks for reading!</strong> Reading time: '
                  . esc_html( $minutes ) . ' min</p>';
    }
    return $content;
} );


