<?php
/*
	shortcode-in-comments filter - restricts do_shortcode() expansion in
	comment content to the admin-defined allow-list (PRD s6), then expands
	it, all within a single 'comment_text' filter callback.

	This deliberately replaces the pre-2.0.0 plugin's design, which spread
	the same job across three separate hooks:
	  - 'comments_template' (misused as an action; it's actually a filter
	    that must return the template path, so a callback that returns
	    nothing here risked breaking comment rendering entirely)
	  - 'comment_text' (do_shortcode())
	  - 'dynamic_sidebar' (misused as a filter; it's actually an action) to
	    restore the full shortcode list afterwards

	...with the restriction only ever being undone if 'dynamic_sidebar'
	happened to fire later in the same request - which many themes/contexts
	(AMP pages, REST responses, sidebar-less templates, AJAX comment
	loading) never do, silently leaving every non-allowed shortcode disabled
	site-wide for the rest of that request.

	Backing up and restoring $shortcode_tags within a single function call,
	scoped to just the one do_shortcode() call it wraps, removes both the
	misused-hook problem and the restoration-timing problem at once.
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

/**
 * Build the allow-list as a trimmed, non-empty array of shortcode tags.
 *
 * Fixes two related bugs in the pre-2.0.0 plugin: entries were only ever
 * split on commas (so a multi-line textarea value - which is how the
 * settings are actually stored, one sanitized line at a time - would not
 * have its line breaks treated as separators), and entries were never
 * trimmed (so the natural admin input "b, i, u" only ever matched "b";
 * " i" and " u" failed to match the registered "i" and "u" tags because of
 * the leading space).
 */
function get_allowed_shortcodes() {

	$settings = get_settings();

	if ( empty( $settings['allowed-shortcodes'] ) ) {
		return array();
	}

	$normalised = str_replace( array( "\r\n", "\n", "\r" ), ',', $settings['allowed-shortcodes'] );
	$tags       = array_map( 'trim', explode( ',', $normalised ) );
	$tags       = array_filter(
		$tags,
		static function ( $tag ) {
			return '' !== $tag;
		}
	);

	return array_values( $tags );
}

/**
 * Restrict do_shortcode() to the allow-list, run it, and restore every
 * registered shortcode immediately afterwards - self-contained, so nothing
 * elsewhere on the same page load (widgets, post content, other comments)
 * is ever affected.
 *
 * When the allow-list is empty, this matches the pre-2.0.0 plugin's
 * behaviour of applying no restriction at all (every registered shortcode
 * is expanded), rather than expanding none.
 */
function do_shortcode_in_comment( $content ) {

	$allowed = get_allowed_shortcodes();

	if ( empty( $allowed ) ) {
		return do_shortcode( $content );
	}

	global $shortcode_tags;

	$backup = $shortcode_tags;

	foreach ( $shortcode_tags as $tag => $function ) {
		if ( ! in_array( $tag, $allowed, true ) ) {
			unset( $shortcode_tags[ $tag ] );
		}
	}

	$content = do_shortcode( $content );

	$shortcode_tags = $backup;

	return $content;
}
add_filter( 'comment_text', __NAMESPACE__ . '\\do_shortcode_in_comment' );
