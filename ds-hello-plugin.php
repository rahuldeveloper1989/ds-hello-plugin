<?php
/**
 * Plugin Name: DS Hello Plugin
 * Description: Shows a custom message and reading time at the end of posts, pages or products.
 * Version: 1.3
 * Author: Debasish Singha Roy
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// 1. Menu item under Settings
add_action( 'admin_menu', function () {
    add_options_page( 'DS Hello Settings', 'DS Hello', 'manage_options', 'ds-hello', 'ds_hello_settings_page' );
} );

// 2. Register settings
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

    register_setting( 'ds_hello_group', 'ds_hello_post_types', [
        'type'              => 'array',
        'sanitize_callback' => 'ds_hello_sanitize_post_types',
        'default'           => [ 'post' ],
    ] );
} );

// Only allow real, public post types (security: never trust form input)
function ds_hello_sanitize_post_types( $input ) {
    if ( ! is_array( $input ) ) {
        return [];
    }
    $allowed = get_post_types( [ 'public' => true ] );
    $clean   = array_map( 'sanitize_key', $input );
    return array_values( array_intersect( $clean, $allowed ) );
}

// 3. Settings page
function ds_hello_settings_page() {
    $selected = (array) get_option( 'ds_hello_post_types', [ 'post' ] );
    ?>
    <div class="wrap">
        <h1>DS Hello Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields( 'ds_hello_group' ); ?>
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="ds_hello_message">Message</label></th>
                    <td>
                        <input type="text" id="ds_hello_message" name="ds_hello_message" class="regular-text"
                               value="<?php echo esc_attr( get_option( 'ds_hello_message', 'Thanks for reading!' ) ); ?>">
                    </td>
                </tr>
                <tr>
                    <th scope="row">Show reading time</th>
                    <td>
                        <label>
                            <input type="checkbox" name="ds_hello_show_time" value="1"
                                <?php checked( get_option( 'ds_hello_show_time', true ) ); ?>> Yes
                        </label>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Show on</th>
                    <td>
                        <?php foreach ( get_post_types( [ 'public' => true ], 'objects' ) as $pt ) :
                            if ( 'attachment' === $pt->name ) continue; ?>
                            <label style="display:block;margin-bottom:4px;">
                                <input type="checkbox" name="ds_hello_post_types[]"
                                       value="<?php echo esc_attr( $pt->name ); ?>"
                                    <?php checked( in_array( $pt->name, $selected, true ) ); ?>>
                                <?php echo esc_html( $pt->labels->name ); ?>
                            </label>
                        <?php endforeach; ?>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

// 4. Show the message on the selected post types
add_filter( 'the_content', function ( $content ) {
    $types = (array) get_option( 'ds_hello_post_types', [ 'post' ] );

    // Only on the main content of the chosen post types
    if ( empty( $types ) || ! is_singular( $types ) || ! in_the_loop() || ! is_main_query() ) {
        return $content;
    }

    $message = get_option( 'ds_hello_message', 'Thanks for reading!' );
    $output  = '<p><strong>' . esc_html( $message ) . '</strong>';

    if ( get_option( 'ds_hello_show_time', true ) ) {
        $words   = str_word_count( wp_strip_all_tags( $content ) );
        $minutes = max( 1, ceil( $words / 200 ) );
        $output .= ' Reading time: ' . esc_html( $minutes ) . ' min';
    }

    return $content . $output . '</p>';
} );