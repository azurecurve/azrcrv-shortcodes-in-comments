<?php
/*
	settings tab - lets the admin define the allowed-shortcodes list used to
	restrict shortcode expansion in comments.
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\ShortcodesInComments;

/**
 * Prevent direct access.
 */
if ( ! defined( 'ABSPATH' ) ) {
	die();
}

$settings = get_settings();
?>

<p><?php esc_html_e( 'This plugin allows shortcodes to be used in comments. Changes apply immediately after saving.', 'azrcrv-sic' ); ?></p>

<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

	<input type="hidden" name="action" value="<?php echo esc_attr( PLUGIN_UNDERSCORE ); ?>_save_settings" />
	<?php wp_nonce_field( PLUGIN_HYPHEN . '-save-settings', PLUGIN_HYPHEN . '-nonce' ); ?>

	<table class="form-table azrcrv-sic-settings" role="presentation">
		<tbody>
			<tr>
				<th scope="row"><?php esc_html_e( 'Allowed Shortcodes', 'azrcrv-sic' ); ?></th>
				<td>
					<textarea name="allowed-shortcodes" rows="10" cols="50" id="allowed-shortcodes" class="large-text code"><?php echo esc_textarea( $settings['allowed-shortcodes'] ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Enter shortcodes, separated by commas, which are to be allowed in comments. Leave blank to allow every registered shortcode.', 'azrcrv-sic' ); ?></p>
				</td>
			</tr>
		</tbody>
	</table>

	<?php submit_button( __( 'Save Settings', 'azrcrv-sic' ) ); ?>
</form>
