<?php
/**
 * Plugin Name:       WP-UserAgent
 * Plugin URI:        https://www.kyleabaker.com/goodies/coding/wp-useragent/
 * Description:       A simple User-Agent detection plugin that lets you easily insert icons and/or textual web browser and operating system details with each comment.
 * Version:           1.1.9
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            Kyle Baker
 * Author URI:        https://www.kyleabaker.com/
 * License:           GPLv3 or later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       wp-useragent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Copyright 2008-2026  Kyle Baker  (email: kyleabaker@gmail.com)
	//Copyright 2008  Fernando Briano  (email : transformers.es@gmail.com)

This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation; either version 3 of the License, or
any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program; if not, write to the Free Software
Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/

// Include our main UA detection functions.
$wpua_plugin_dir = plugin_dir_path( __FILE__ );
require_once $wpua_plugin_dir . 'wp-useragent-detect-device.php';
require_once $wpua_plugin_dir . 'wp-useragent-detect-os.php';
require_once $wpua_plugin_dir . 'wp-useragent-detect-platform.php';
require_once $wpua_plugin_dir . 'wp-useragent-detect-trackback.php';
require_once $wpua_plugin_dir . 'wp-useragent-detect-webbrowser.php';
require_once $wpua_plugin_dir . 'wp-useragent-detect-webbrowser-version.php';

// Plugin Options.
$wpua_img_url = plugin_dir_url( __FILE__ ) . 'img/';

$wpua_doctype          = get_option('wpua_doctype');
$wpua_icon_size        = get_option('wpua_icon_size');
$wpua_show_text_icons  = get_option('wpua_show_text_icons');
$wpua_icon_style       = get_option('wpua_icon_style');
$wpua_icon_style_input = get_option('wpua_icon_style_input');
$wpua_text_using       = get_option('wpua_text_using');
$wpua_text_on          = get_option('wpua_text_on');
$wpua_text_via         = get_option('wpua_text_via');
$wpua_show_version     = get_option('wpua_show_version');
$wpua_text_links       = get_option('wpua_text_links');
$wpua_show_full_ua     = get_option('wpua_show_full_ua');
$wpua_hide_unknown_ua  = get_option('wpua_hide_unknown_ua');
$wpua_admin_only       = get_option('wpua_admin_only');
$wpua_output_location  = get_option('wpua_output_location');

// Migrate settings from previous database schema if necessary
$wpua_old_output_location = get_option('ua_output_location');
if (empty($wpua_output_location) && !empty($wpua_old_output_location))
{
	// Attempt to retrieve settings stored using previous schema (transform where needed)
	$wpua_doctype          = get_option('ua_doctype');
	$wpua_icon_size        = get_option('ua_comment_size');
	$wpua_show_text_icons  = (get_option('ua_show_text') === '2') ? 'icons' : ((get_option('ua_show_text') === '3') ? 'text' : 'icons_and_text');
	$wpua_icon_style       = (get_option('ua_image_style') === '2') ? 'inline' : ((get_option('ua_image_style') === '3') ? 'css' : 'default');
	$wpua_icon_style_input = get_option('ua_image_css');
	$wpua_text_using       = get_option('ua_text_surfing');
	$wpua_text_on          = get_option('ua_text_on');
	$wpua_text_via         = get_option('ua_text_via');
	$wpua_text_links       = (get_option('ua_text_links') === '1') ? 'true' : 'false';
	$wpua_show_full_ua     = get_option('ua_show_ua_bool');
	$wpua_hide_unknown_ua  = get_option('ua_hide_unknown_bool');
	$wpua_admin_only       = get_option('ua_admin_only_bool');
	$wpua_output_location  = get_option('ua_output_location');

	// Add new options and attempt to specify no autoload
	if ( ! add_option( 'wpua_doctype', $wpua_doctype, '', 'no' ) ) update_option( 'wpua_doctype', $wpua_doctype );
	if ( ! add_option( 'wpua_icon_size', $wpua_icon_size, '', 'no' ) ) update_option( 'wpua_icon_size', $wpua_icon_size );
	if ( ! add_option( 'wpua_show_text_icons', $wpua_show_text_icons, '', 'no' ) ) update_option( 'wpua_show_text_icons', $wpua_show_text_icons );
	if ( ! add_option( 'wpua_icon_style', $wpua_icon_style, '', 'no' ) ) update_option( 'wpua_icon_style', $wpua_icon_style );
	if ( ! add_option( 'wpua_icon_style_input', $wpua_icon_style_input, '', 'no' ) ) update_option( 'wpua_icon_style_input', $wpua_icon_style_input );
	if ( ! add_option( 'wpua_text_using', $wpua_text_using, '', 'no' ) ) update_option( 'wpua_text_using', $wpua_text_using );
	if ( ! add_option( 'wpua_text_on', $wpua_text_on, '', 'no' ) ) update_option( 'wpua_text_on', $wpua_text_on );
	if ( ! add_option( 'wpua_text_via', $wpua_text_via, '', 'no' ) ) update_option( 'wpua_text_via', $wpua_text_via );
	if ( ! add_option( 'wpua_text_links', $wpua_text_links, '', 'no' ) ) update_option( 'wpua_text_links', $wpua_text_links );
	if ( ! add_option( 'wpua_show_full_ua', $wpua_show_full_ua, '', 'no' ) ) update_option( 'wpua_show_full_ua', $wpua_show_full_ua );
	if ( ! add_option( 'wpua_hide_unknown_ua', $wpua_hide_unknown_ua, '', 'no' ) ) update_option( 'wpua_hide_unknown_ua', $wpua_hide_unknown_ua );
	if ( ! add_option( 'wpua_admin_only', $wpua_admin_only, '', 'no' ) ) update_option( 'wpua_admin_only', $wpua_admin_only );
	if ( ! add_option( 'wpua_output_location', $wpua_output_location, '', 'no' ) ) update_option( 'wpua_output_location', $wpua_output_location );

	// New schema is initialized, ready to purge old schema...
	delete_option('ua_doctype');
	delete_option('ua_comment_size');
	delete_option('ua_track_size');
	delete_option('ua_show_text');
	delete_option('ua_image_style');
	delete_option('ua_image_css');
	delete_option('ua_text_surfing');
	delete_option('ua_text_on');
	delete_option('ua_text_via');
	delete_option('ua_text_links');
	delete_option('ua_show_ua_bool');
	delete_option('ua_hide_unknown_bool');
	delete_option('ua_admin_only_bool');
	delete_option('ua_output_location');
}
// Add new feature option for showing version to db if it didn't previously exist
if (empty($wpua_show_version))
{
	$wpua_show_version = 'full';
	if ( ! add_option( 'wpua_show_version', $wpua_show_version, '', 'no' ) ) update_option( 'wpua_show_version', $wpua_show_version );
}

// Set defaults and sanitize loaded options.
$wpua_doctype          = wpua_sanitize_doctype( $wpua_doctype );
$wpua_icon_size        = wpua_sanitize_icon_size( $wpua_icon_size );
$wpua_show_text_icons  = wpua_sanitize_show_text_icons( $wpua_show_text_icons );
$wpua_icon_style       = wpua_sanitize_icon_style( $wpua_icon_style );
$wpua_icon_style_input = wpua_sanitize_icon_style_input( $wpua_icon_style_input );
if ( '' === $wpua_icon_style_input && 'default' === $wpua_icon_style ) {
	$wpua_icon_style_input = 'border:0px;vertical-align:middle;';
}
$wpua_text_using      = wpua_sanitize_text_html( $wpua_text_using );
$wpua_text_on         = wpua_sanitize_text_html( $wpua_text_on );
$wpua_text_via        = wpua_sanitize_text_html( $wpua_text_via );
$wpua_show_version    = wpua_sanitize_show_version( $wpua_show_version );
$wpua_text_links      = wpua_sanitize_bool_false( $wpua_text_links );
$wpua_show_full_ua    = wpua_sanitize_bool_true( $wpua_show_full_ua );
$wpua_hide_unknown_ua = wpua_sanitize_bool_false( $wpua_hide_unknown_ua );
$wpua_admin_only      = wpua_sanitize_bool_false( $wpua_admin_only );
$wpua_output_location = wpua_sanitize_output_location( $wpua_output_location );

/**
 * Allowed inline HTML tags for custom prefix/suffix text options.
 *
 * @return array Allowed HTML tag/attribute map for wp_kses().
 */
function wpua_get_allowed_text_html() {
	return array(
		'span'   => array(
			'class' => true,
			'style' => true,
		),
		'strong' => array(
			'class' => true,
		),
		'b'      => array(
			'class' => true,
		),
		'em'     => array(
			'class' => true,
		),
		'i'      => array(
			'class' => true,
		),
		'small'  => array(
			'class' => true,
		),
		'abbr'   => array(
			'title' => true,
			'class' => true,
		),
		'code'   => array(
			'class' => true,
		),
	);
}

/**
 * Allowed HTML tags for final rendered user agent markup.
 *
 * @return array Allowed HTML tag/attribute map for wp_kses().
 */
function wpua_get_allowed_output_html() {
	return array_merge(
		wpua_get_allowed_text_html(),
		array(
			'div' => array(
				'class' => true,
			),
			'br'  => array(),
			'img' => array(
				'src'    => true,
				'title'  => true,
				'alt'    => true,
				'class'  => true,
				'style'  => true,
				'height' => true,
				'width'  => true,
			),
			'a'   => array(
				'href'  => true,
				'title' => true,
				'rel'   => true,
				'class' => true,
			),
		)
	);
}

/**
 * Validate a string setting against an allowlist of values.
 *
 * @param mixed  $value   Raw option value.
 * @param array  $allowed Allowed string values.
 * @param string $default Default fallback value.
 * @return string Validated option value.
 */
function wpua_sanitize_enum( $value, $allowed, $default ) {
	if ( ! is_scalar( $value ) ) {
		return $default;
	}

	$string_value = (string) $value;
	return in_array( $string_value, $allowed, true ) ? $string_value : $default;
}

/**
 * Sanitize wpua_doctype option.
 *
 * @param mixed $value Raw option value.
 * @return string
 */
function wpua_sanitize_doctype( $value ) {
	return wpua_sanitize_enum( $value, array( 'html', 'xhtml' ), 'html' );
}

/**
 * Sanitize wpua_icon_size option.
 *
 * @param mixed $value Raw option value.
 * @return string
 */
function wpua_sanitize_icon_size( $value ) {
	return wpua_sanitize_enum( $value, array( '16', '24' ), '16' );
}

/**
 * Sanitize wpua_show_text_icons option.
 *
 * @param mixed $value Raw option value.
 * @return string
 */
function wpua_sanitize_show_text_icons( $value ) {
	return wpua_sanitize_enum( $value, array( 'icons_and_text', 'icons', 'text' ), 'icons_and_text' );
}

/**
 * Sanitize wpua_icon_style option.
 *
 * @param mixed $value Raw option value.
 * @return string
 */
function wpua_sanitize_icon_style( $value ) {
	return wpua_sanitize_enum( $value, array( 'default', 'inline', 'css' ), 'default' );
}

/**
 * Sanitize wpua_icon_style_input option (CSS class names or inline style rules).
 *
 * @param mixed $value Raw option value.
 * @return string
 */
function wpua_sanitize_icon_style_input( $value ) {
	if ( ! is_string( $value ) ) {
		return '';
	}

	return sanitize_text_field( $value );
}

/**
 * Sanitize custom prefix/suffix text options while preserving safe inline HTML.
 *
 * @param mixed $value Raw option value.
 * @return string
 */
function wpua_sanitize_text_html( $value ) {
	if ( ! is_string( $value ) ) {
		return '';
	}

	return wp_kses( $value, wpua_get_allowed_text_html() );
}

/**
 * Sanitize wpua_show_version option.
 *
 * @param mixed $value Raw option value.
 * @return string
 */
function wpua_sanitize_show_version( $value ) {
	return wpua_sanitize_enum( $value, array( 'full', 'simple', 'false' ), 'full' );
}

/**
 * Sanitize string-boolean options whose default is 'false'.
 *
 * @param mixed $value Raw option value.
 * @return string
 */
function wpua_sanitize_bool_false( $value ) {
	return wpua_sanitize_enum( $value, array( 'true', 'false' ), 'false' );
}

/**
 * Sanitize string-boolean options whose default is 'true'.
 *
 * @param mixed $value Raw option value.
 * @return string
 */
function wpua_sanitize_bool_true( $value ) {
	return wpua_sanitize_enum( $value, array( 'true', 'false' ), 'true' );
}

/**
 * Sanitize wpua_output_location option.
 *
 * @param mixed $value Raw option value.
 * @return string
 */
function wpua_sanitize_output_location( $value ) {
	return wpua_sanitize_enum( $value, array( 'before', 'after', 'custom' ), 'before' );
}

/**
 * Escape quotes from input string for detection matching.
 *
 * @param mixed $str Raw input string.
 * @return string
 */
function wpua_str_escape( $str ) {
	if ( ! is_string( $str ) ) {
		return '';
	}

	return esc_attr( htmlspecialchars( wp_strip_all_tags( $str, false ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Filter callback for comment_text to prepend or append user agent details.
 *
 * @param string          $comment_text Rendered comment text.
 * @param WP_Comment|null $comment_obj  Current comment object.
 * @return string Filtered comment text.
 */
function wpua_useragent( $comment_text = '', $comment_obj = null ) {
	global $comment, $wpua_output_location;

	$current_comment = is_object( $comment_obj ) ? $comment_obj : $comment;
	if ( ! is_object( $current_comment ) ) {
		return $comment_text;
	}

	if ( 'before' === $wpua_output_location ) {
		return wpua_get_useragent( true, $current_comment ) . $comment_text;
	} elseif ( 'after' === $wpua_output_location ) {
		return $comment_text . wpua_get_useragent( true, $current_comment );
	}

	return $comment_text;
}

/**
 * DEPRECATED: Please use wpua_custom_output() instead.
 * Deprecated in v1.0.9. Will be removed in a future release.
 */
// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Legacy deprecated template tag preserved for backward compatibility.
function useragent_output_custom() {
	wpua_custom_output();
}

/**
 * Custom function for displaying the output in non-standard locations. Can
 * be used to display user agent in a custom area of user's template.
 */
function wpua_custom_output() {
	global $wpua_output_location, $comment;

	if ( 'custom' === $wpua_output_location && is_object( $comment ) ) {
		wpua_display_useragent();
	}
}

/**
 * Builds sanitized HTML markup for final user agent output.
 *
 * @param bool            $wpua_wrapper_div Whether to wrap markup in a .wp-useragent div.
 * @param WP_Comment|null $comment_obj      Optional comment object; falls back to global $comment.
 * @return string Sanitized HTML markup.
 */
function wpua_get_useragent( $wpua_wrapper_div = false, $comment_obj = null ) {
	global $comment, $wpua_useragent, $wpua_show_text_icons, $wpua_text_using, $wpua_text_on, $wpua_text_via, $wpua_show_full_ua, $wpua_hide_unknown_ua, $wpua_doctype;

	$current_comment = is_object( $comment_obj ) ? $comment_obj : $comment;
	if ( ! is_object( $current_comment ) ) {
		return '';
	}

	$raw_agent      = ( isset( $current_comment->comment_agent ) && is_string( $current_comment->comment_agent ) ) ? $current_comment->comment_agent : '';
	$wpua_useragent = wpua_str_escape( $raw_agent );
	$comment_type   = isset( $current_comment->comment_type ) ? $current_comment->comment_type : '';

	// Check if the comment is a trackback or a comment.
	$output = '';
	if ( 'trackback' === $comment_type || 'pingback' === $comment_type ) {
		// We've got a trackback...
		$trackback = wpua_detect_trackback();

		// Should unknown trackbacks be filtered? Display text, icons, or both?
		if ( 'true' !== $wpua_hide_unknown_ua || false === strpos( $trackback, 'Unknown' ) ) {
			$output = ( 'icons_and_text' === $wpua_show_text_icons || 'text' === $wpua_show_text_icons ) ? "$wpua_text_via $trackback" : $trackback;
		}
	} else {
		// We've got a comment...
		$webbrowser = wpua_detect_webbrowser();
		$platform   = wpua_detect_platform();

		// Should unknown browsers/platforms be filtered? Display text, icons, or both?
		$browser_unknown  = ( false !== strpos( $webbrowser, 'Unknown' ) );
		$platform_unknown = ( false !== strpos( $platform, 'Unknown' ) );
		if ( 'true' === $wpua_hide_unknown_ua && $browser_unknown && $platform_unknown ) {
			// Leave the output empty since web browser and platform were unknown and option to hide unknowns is enabled.
			$output = '';
		} elseif ( 'true' === $wpua_hide_unknown_ua && $browser_unknown ) {
			// Web browser was unknown and option to hide unknowns is enabled, only return the platform.
			$output = ( 'icons_and_text' === $wpua_show_text_icons || 'text' === $wpua_show_text_icons ) ? "$wpua_text_on $platform" : $platform;
		} elseif ( 'true' === $wpua_hide_unknown_ua && $platform_unknown ) {
			// Platform was unknown and option to hide unknowns is enabled, only return the web browser.
			$output = ( 'icons_and_text' === $wpua_show_text_icons || 'text' === $wpua_show_text_icons ) ? "$wpua_text_using $webbrowser" : $webbrowser;
		} else {
			$output = ( 'icons_and_text' === $wpua_show_text_icons || 'text' === $wpua_show_text_icons ) ? "$wpua_text_using $webbrowser $wpua_text_on $platform" : $webbrowser . $platform;
		}
	}

	// Does the user want to display the full useragent string?
	if ( 'true' === $wpua_show_full_ua ) {
		// Attach the full ua string to the output.
		$br      = ( strlen( $output ) > 0 ) ? ( ( 'html' === $wpua_doctype ) ? '<br>' : '<br />' ) : '';
		$output .= $br . '<small>' . esc_html( wp_strip_all_tags( $raw_agent, false ) ) . '</small>';
	}

	if ( true === $wpua_wrapper_div ) {
		// Wrap WP-UserAgent output in div.
		$output = "<div class='wp-useragent'>" . $output . '</div>';
	}

	return wp_kses( $output, wpua_get_allowed_output_html() );
}

/**
 * Outputs HTML markup for final user agent output.
 *
 * @param bool $wpua_wrapper_div Whether to wrap markup in a .wp-useragent div.
 */
function wpua_display_useragent( $wpua_wrapper_div = false ) {
	echo wp_kses( wpua_get_useragent( $wpua_wrapper_div ), wpua_get_allowed_output_html() );
}

/**
 * Return icon and/or text.
 */
function wpua_get_icon_text( $link, $title, $code, $type ) {
	$icon = wpua_get_icon( $title, $code, $type );
	$text = wpua_get_text( $link, $title );

	return "$icon $text";
}

/**
 * Generates HTML markup for <img> tags.
 */
function wpua_get_icon( $title, $code, $type ) {
	global $wpua_show_text_icons, $wpua_icon_size, $wpua_icon_style, $wpua_icon_style_input, $wpua_img_url, $wpua_doctype;

	if ( 'icons_and_text' === $wpua_show_text_icons || 'icons' === $wpua_show_text_icons ) {
		// Generate image class or style (most commonly using default style).
		if ( 'css' === $wpua_icon_style ) {
			$img_style = 'class="' . esc_attr( $wpua_icon_style_input ) . '"';
		} elseif ( 'inline' === $wpua_icon_style ) {
			$safe_style = safecss_filter_attr( $wpua_icon_style_input );
			$img_style  = ( '' !== $safe_style ) ? 'style="' . esc_attr( $safe_style ) . '"' : '';
		} else {
			$img_style = 'style="border:0px;vertical-align:middle;"';
		}

		// Set the img to display browser/os/device. Ex. https://blogurl/wp-content/plugins/wp-useragent/img/16/net/code.png
		$img_src = esc_url( $wpua_img_url . $wpua_icon_size . $type . $code . '.png' );

		// Select the correct closing tag based on doctype.
		$img_close = ( 'html' === $wpua_doctype ) ? '' : ' /';

		$escaped_title = esc_attr( $title );
		$escaped_size  = esc_attr( $wpua_icon_size );
		$style_attr    = ( '' !== $img_style ) ? ' ' . $img_style : '';

		return "<img src='{$img_src}' title='{$escaped_title}'{$style_attr} alt='{$escaped_title}' height='{$escaped_size}' width='{$escaped_size}'{$img_close}>";
	}

	return '';
}

/**
 * Generates HTML markup for link <a> tags or returns title if links are disabled.
 */
function wpua_get_text( $link, $title ) {
	global $wpua_show_text_icons, $wpua_text_links;

	if ( ( 'icons_and_text' === $wpua_show_text_icons || 'text' === $wpua_show_text_icons ) && 'true' === $wpua_text_links && 'Unknown' !== $title ) {
		return "<a href='" . esc_url( $link ) . "' title='" . esc_attr( $title ) . "' rel='nofollow'>" . esc_html( $title ) . '</a>';
	} elseif ( 'icons_and_text' === $wpua_show_text_icons || 'text' === $wpua_show_text_icons ) {
		return esc_html( $title );
	}

	return '';
}

/**
 * Register plugin settings using the WordPress Settings API.
 */
add_action( 'admin_init', 'wpua_register_settings' );
function wpua_register_settings() {
	register_setting(
		'wpua_options',
		'wpua_doctype',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_doctype',
			'default'           => 'html',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_icon_size',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_icon_size',
			'default'           => '16',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_show_text_icons',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_show_text_icons',
			'default'           => 'icons_and_text',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_icon_style',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_icon_style',
			'default'           => 'default',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_icon_style_input',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_icon_style_input',
			'default'           => '',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_text_using',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_text_html',
			'default'           => '',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_text_on',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_text_html',
			'default'           => '',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_text_via',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_text_html',
			'default'           => '',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_show_version',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_show_version',
			'default'           => 'full',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_text_links',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_bool_false',
			'default'           => 'false',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_show_full_ua',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_bool_true',
			'default'           => 'true',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_hide_unknown_ua',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_bool_false',
			'default'           => 'false',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_admin_only',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_bool_false',
			'default'           => 'false',
		)
	);
	register_setting(
		'wpua_options',
		'wpua_output_location',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'wpua_sanitize_output_location',
			'default'           => 'before',
		)
	);
}

/**
 * Add a link to our Options page for Admin users.
 */
add_action( 'admin_menu', 'wpua_add_option_page' );
function wpua_add_option_page() {
	add_options_page( 'WP-UserAgent', 'WP-UserAgent', 'manage_options', 'wp-useragent/wp-useragent-options.php' );
}

/**
 * Add quick links to plugins page.
 */
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'wpua_add_action_links' );
function wpua_add_action_links( $links ) {
	// Add a link to this plugin's 'Settings' page.
	$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=wp-useragent/wp-useragent-options.php' ) ) . '">' . esc_html__( 'Settings', 'wp-useragent' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}

// If the user selected to display output in a standard location
// and not a custom location then attach the comment_text filter.
if ( 'custom' !== $wpua_output_location && ( 'true' !== $wpua_admin_only || is_admin() ) ) {
	add_filter( 'comment_text', 'wpua_useragent', 99, 2 );
}

/**
 * Add activation hook to initialize db options with autoload disabled without overwriting existing values.
 */
register_activation_hook( __FILE__, 'wpua_activation' );
function wpua_activation() {
	add_option( 'wpua_doctype', '', '', false );
	add_option( 'wpua_icon_size', '', '', false );
	add_option( 'wpua_show_text_icons', '', '', false );
	add_option( 'wpua_icon_style', '', '', false );
	add_option( 'wpua_icon_style_input', '', '', false );
	add_option( 'wpua_text_using', '', '', false );
	add_option( 'wpua_text_on', '', '', false );
	add_option( 'wpua_text_via', '', '', false );
	add_option( 'wpua_show_version', '', '', false );
	add_option( 'wpua_text_links', '', '', false );
	add_option( 'wpua_show_full_ua', '', '', false );
	add_option( 'wpua_hide_unknown_ua', '', '', false );
	add_option( 'wpua_admin_only', '', '', false );
	add_option( 'wpua_output_location', '', '', false );
}
