<?php
/**
 * Plugin Name: DS Hello Plugin
 * Description: Shows a custom message and reading time at the end of every post.
 * Version: 1.2
 * Author: Debasish Singha Roy
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// 1. Add a menu item under Settings
add_action( 'admin_menu', function () {
    add_options_page(
        'DS Hello Settings',      // Page title
        'DS Hello',               // Menu title
        'manage_options',         // Only admins can see it
        'ds-hello',               // Page slug
        'ds_hello_settings_page'  // Function that shows the page
    );
} );

// 2. Register the settings (saved in wp_options table)
add_action( 'admin_init', function () {
    register_setting( 'ds_hello_group', 'ds_hello_message', [
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default'           => 'Thanks for reading!',
    ] );

    register_setting( 'ds_hello_group', 'ds_hello_show_time', [
        'type'              => 'boolean',
        'sanitize_callback' => 'rest_sanitize_boolean',
        'default'           => true,
    ] );
} );

// 3. The settings page HTML
function ds_hello_settings_page() {
    ?>
    <div class="wrap">
        <h1>DS Hello Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields( 'ds_hello_group' ); ?>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="ds_hello_message">Message</label></th>
                    <td>
                        <input type="text" id="ds_hello_message" name="ds_hello_message"
                               class="regular-text"
                               value="<?php echo esc_attr( get_option( 'ds_hello_message', 'Thanks for reading!' ) ); ?>">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Show reading time</th>
                    <td>
                        <label>
                            <input type="checkbox" name="ds_hello_show_time" value="1"
                                <?php checked( get_option( 'ds_hello_show_time', true ) ); ?>>
                            Yes
                        </label>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// 4. Show the message on single posts
add_filter( 'the_content', function ( $content ) {
    if ( ! is_single() ) {
        return $content;
    }

    $message = get_option( 'ds_hello_message', 'Thanks for reading!' );
    $output  = '<p><strong>' . esc_html( $message ) . '</strong>';

    if ( get_option( 'ds_hello_show_time', true ) ) {
        $words   = str_word_count( wp_strip_all_tags( $content ) );
        $minutes = max( 1, ceil( $words / 200 ) );
        $output .= ' Reading time: ' . esc_html( $minutes ) . ' min';
    }

    $output .= '</p>';
    return $content . $output;
} );