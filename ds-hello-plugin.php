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
        $content .= '<p><strong>Thanks for Keep Healping!</strong></p>';
    }
    return $content;
} );