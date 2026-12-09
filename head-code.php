<?php
/**
 * Plugin Name:       Head Code
 * Plugin URI:        https://github.com/JosVelasco/head-code
 * Description:       Adds a Head code field to Settings › General for verification meta tags and analytics snippets. It works with any theme, including block themes.
 * Version:           0.1.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Jos Velasco
 * Author URI:        https://josvelasco.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       head-code
 *
 * @package head-code
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the head code option.
 */
function head_code_register_setting() {
	register_setting(
		'general',
		'head_code',
		array(
			'type'              => 'string',
			'label'             => __( 'Head code', 'head-code' ),
			'description'       => __( 'Markup printed in the <head> of every front-end page.', 'head-code' ),
			'default'           => '',
			'sanitize_callback' => 'head_code_sanitize',
			'show_in_rest'      => false,
		)
	);
}
add_action( 'init', 'head_code_register_setting' );

/**
 * Keeps the stored head code when a logged-in user without `unfiltered_html`
 * tries to change it. Updates without a user, such as from WP-CLI, go through.
 *
 * On multisite, `unfiltered_html` is limited to Super Admins, and it is
 * removed for everyone when DISALLOW_UNFILTERED_HTML is set.
 *
 * @param string $value Submitted head code.
 * @return string Head code to store.
 */
function head_code_sanitize( $value ) {
	if ( is_user_logged_in() && ! current_user_can( 'unfiltered_html' ) ) {
		return (string) get_option( 'head_code', '' );
	}
	return trim( (string) $value );
}

/**
 * Adds the head code field to Settings › General.
 */
function head_code_add_settings_field() {
	if ( ! current_user_can( 'unfiltered_html' ) ) {
		return;
	}
	add_settings_field(
		'head_code',
		__( 'Head code', 'head-code' ),
		'head_code_render_settings_field',
		'general',
		'default',
		array( 'label_for' => 'head_code' )
	);
}
add_action( 'admin_init', 'head_code_add_settings_field' );

/**
 * Renders the head code field.
 */
function head_code_render_settings_field() {
	?>
	<textarea name="head_code" id="head_code" class="large-text code" rows="6" aria-describedby="head-code-description"><?php echo esc_textarea( get_option( 'head_code', '' ) ); ?></textarea>
	<p class="description" id="head-code-description">
		<?php
		echo esc_html__( 'Added to the <head> of every page on your site, whatever the theme. Use it for verification meta tags or analytics scripts from services you trust: code here runs for every visitor and can break your site.', 'head-code' );
		?>
	</p>
	<?php
}

/**
 * Prints the head code on the front end, after Additional CSS (priority 101).
 */
function head_code_print() {
	$head_code = get_option( 'head_code', '' );
	if ( '' === $head_code ) {
		return;
	}
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Only users with unfiltered_html can save it.
	echo $head_code . "\n";
}
add_action( 'wp_head', 'head_code_print', 102 );

/**
 * Adds a Settings link on the Plugins screen that jumps to the field.
 *
 * @param string[] $links Plugin action links.
 * @return string[]
 */
function head_code_action_links( $links ) {
	if ( current_user_can( 'manage_options' ) && current_user_can( 'unfiltered_html' ) ) {
		$url = admin_url( 'options-general.php#head_code' );
		array_unshift( $links, '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'head-code' ) . '</a>' );
	}
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'head_code_action_links' );
