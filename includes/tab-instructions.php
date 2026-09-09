<?php
/*
	instructions tab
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
?>

<h2><?php esc_html_e( 'Instructions', 'azrcrv-sic' ); ?></h2>

<p><?php esc_html_e( 'This plugin lets an admin-defined list of shortcodes be expanded when they appear in comments left by visitors, rather than only in post and page content.', 'azrcrv-sic' ); ?></p>

<ol>
	<li><?php esc_html_e( 'Open the Settings tab and enter the shortcode tags you want to allow in comments, separated by commas (for example: b,i,u,url).', 'azrcrv-sic' ); ?></li>
	<li><?php esc_html_e( 'Leave the Allowed Shortcodes field blank to allow every registered shortcode to be expanded in comments.', 'azrcrv-sic' ); ?></li>
	<li><?php esc_html_e( 'Save the settings and view the front end of your site to confirm an allowed shortcode left in a comment expands correctly.', 'azrcrv-sic' ); ?></li>
</ol>

<h3><?php esc_html_e( 'Why an allow-list?', 'azrcrv-sic' ); ?></h3>
<p>
	<?php esc_html_e( 'Comments are usually submitted by site visitors, not trusted authors, so this plugin only expands shortcodes you have explicitly allowed - rather than every shortcode registered on the site - to reduce the risk of a comment triggering something unexpected.', 'azrcrv-sic' ); ?>
</p>

<h3><?php esc_html_e( 'Shortcode support in widgets', 'azrcrv-sic' ); ?></h3>
<p>
	<?php
	printf(
		/* translators: %s: link to the Shortcodes in Widgets plugin. */
		esc_html__( 'This does not affect widgets - for that, see our sister plugin, %s.', 'azrcrv-sic' ),
		'<a href="https://development.azurecurve.co.uk/classicpress-plugins/shortcodes-in-widgets/">Shortcodes in Widgets</a>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static, developer-controlled URL and text.
	);
	?>
</p>
