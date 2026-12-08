=== WP-UserAgent ===
Contributors: kyleabaker
Donate link: https://www.paypal.com/cgi-bin/webscr?cmd=_xclick&business=3S4Q4FH7BH9EG&item_name=Wordpress%20Plugin%20(WP-UserAgent)&no_shipping=1&no_note=1&tax=0&currency_code=USD&bn=PP%2dDonationsBF&charset=UTF%2d8&lc=US
Tags: user-agent, browser, operating system, comments, platform
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.9
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Display web browser, operating system, and device icons and text details alongside WordPress comments.

== Description ==

*WP-UserAgent* is a simple plugin that allows you to display details about a computer's [operating system](https://en.wikipedia.org/wiki/Operating_system) or [web browser](https://en.wikipedia.org/wiki/Web_browser) that your visitors comment from.

It uses the `comment_agent` property to access the [User-Agent string](https://en.wikipedia.org/wiki/User_agent). Through a series of regular expressions, this plugin is able to detect the operating system and browser which can be integrated in comments or placed in custom places through your template(s).

I’m adding new web browsers and operating systems frequently, as well as updating and optimizing the source code. Your feedback is very important, new features have been added by request, so if there’s something you would like to see in *WP-UserAgent*, [leave a comment](https://www.kyleabaker.com/goodies/coding/wp-useragent/), and I’ll see what I can do.

*WP-UserAgent* was written with Geany - [http://www.geany.org/](http://www.geany.org/)
Images created with The Gimp - [http://www.gimp.org/](http://www.gimp.org/)

== Installation ==

1. **Upload** the "wp-useragent" folder to /wp-contents/plugins/
1. **Login** to your WordPress Admin menu, go to Plugins, and activate it.
1. In your WordPress Admin menu, you will find a new menu under **Settings** called WP-UserAgent. There you can choose the displayed icons size, and select where to display the plugin. There are three options for displaying the plugin:

	* Before the comment text. User's WebBrowser and OS will be displayed before comment text.
	* After the comment text.User's WebBrowser and OS will be displayed after comment text.
	* Custom (Advanced). You can specify the location using the wpua_custom_output() function inside the comments loop in your template (Generally in comments.php).

		Example:
		&lt;?php foreach ($comments as $comment) : ?&gt;
		<cite>&lt;?php comment_author_link() ?&gt;</cite> &lt;?php wpua_custom_output(); ?&gt; says:
		&lt;?php comment_text() ?&gt;

	*CAUTION*: If you select "Custom" and don't use &lt;?php wpua_custom_output(); ?&gt; in your template, you won't get the information displayed.

Other options include the text to use when displaying the user's web browser and operating system as well as whether or not to show the full User-Agent string.

== Frequently Asked Questions ==

* Why is my Web Browser or Operating System not detected?

The most likely answer is that your web browser is not using an identifiable user agent string. If your web browser isn't providing the Browser name or Operating System name in the user agent, then this plugin can't detect. If you think you've found an error with this plugin, please reach out to me in the Support section or leave a comment on the [plugin homepage](https://www.kyleabaker.com/goodies/coding/wp-useragent/).

* Why doesn't this plugin support Nationality flags or IP2Geolocation?

This is a commonly requested feature which I'm currently looking into. At this point in time I do not have an ETA on if/when that functionality will be available.

* How can I help?

You can help in a number of ways:

1. If you find a browser that's not being detected or a bug/issue, report it!
1. Speak another language? Help me [translate this plugin](https://translate.wordpress.org/projects/wp-plugins/wp-useragent)!
1. Help me keep the lights on! [Donations are always appreciated](https://www.paypal.com/cgi-bin/webscr?cmd=_xclick&business=3S4Q4FH7BH9EG&item_name=Wordpress%20Plugin%20(WP-UserAgent)&no_shipping=1&no_note=1&tax=0&currency_code=USD&bn=PP%2dDonationsBF&charset=UTF%2d8&lc=US), large or small!

If you have any other questions, please don't hesitate to ask me! The easiest way to ask me a question, comment or suggest something is to post it in the comments on the [plugin homepage](https://www.kyleabaker.com/goodies/coding/wp-useragent/).

== Screenshots ==

Screenshots and live examples are also available at the plugin [home page](https://www.kyleabaker.com/goodies/coding/wp-useragent/).

1. Example of web browser and operating system detection displayed by WP-UserAgent
2. Screenshot of the plugin's Settings page

== Features ==

* Detects most web browsers and popular operative systems (if you find one missing, please [let me know](https://www.kyleabaker.com/goodies/coding/wp-useragent/)!)
* Shows web browser and operating system icons, names, and a link to their homepages (this will be customizable in future versions).
* Shows web browser and operating system in the Admin comments management page (unless you're using “custom” option).
* Customizable, has its own Options Page where you can change the size of the web browser and operating system icons, where you want it to be displayed, and a few other options.
* Option to only display web browser and operating system info in Admin section
* Updated frequently to further extend web browser and operating system detection as well as source code improvements.
* Published under GPLv3


Some of you may compare this to another well-known plugin named browsersniff. WP-UserAgent is a heavily modified and improved version of UserAgent-Spy, with several improvements over browsersniff also:

* Easy standard installation, just upload to wp-plugins and activate it.
* Customizable options.
* No basic knowledge of PHP or editing WordPress templates required.
* Published under GPLv3.


== Changelog ==

= 1.1.9 =
* Migrated plugin settings page to the WordPress Settings API (`register_setting()` / `settings_fields()`) with type-appropriate sanitization callbacks and `manage_options` capability enforcement, preserving all 14 existing `wpua_*` option keys.
* Fixed `comment_text` hook to return filtered markup cleanly instead of echoing directly, removing raw `$_POST['comment_post_ID']` checks and redundant `apply_filters()` calls while maintaining admin comment reply and redirect safety.
* Added proper late escaping across comment output (`wp_kses()`, `esc_url()`, `esc_attr()`, `esc_html()`) and the admin settings page (`esc_html_e()`, `esc_attr_e()`, `esc_js()`, `esc_attr()`), while preserving safe inline HTML in custom text fields via `wp_kses()`.
* Removed the hotlinked PayPal donate image from the settings page in favor of a local WordPress button link.
* Fixed "Reset Defaults" button on the settings page to also reset "Show version numbers" and re-hide the custom icon style input.
* Prefixed global `$useragent` to `$wpua_useragent` across the main plugin and detection functions, and inlined plugin basename in `plugin_action_links_*` hook registration.
* Improved PHP 7.4–8.6 compatibility by guarding nullable/non-string `comment_agent` and option values, checking `isset()` before reading regex capture groups in browser version parsing, and removing trailing `?>` closing tags from `wp-useragent.php` and `uninstall.php`.
* Prevented plugin reactivation from overwriting existing saved options in `wpua_activation()`.
* Updated plugin header and `readme.txt` metadata (`Requires at least: 6.2`, `Tested up to: 7.2`, `Requires PHP: 7.4`, `License: GPLv3 or later`), added short description, trimmed tags to 5, switched Wikipedia links to HTTPS, fixed `comment_agent` typo, and moved older changelog entries (`0.1`–`v1.1.4`) to `CHANGELOG.md`.
* Removed legacy `load_plugin_textdomain()` call (WordPress.org auto-loads translations since WP 4.6) and deleted unused `img/wp-useragent-screenshot.png`.

= v1.1.8 =
* Fixed WP Hook bug introduced by upgrade to WP 5.5+

= v1.1.7 =
* Added Microsoft Edge browser detection

= v1.1.6 =
* Fix detection of UC Browser (props: kissshot)

= v1.1.5 =
* Fix for comments not appearing when replying via admin comments section (props: ebteb)

For older release notes (`0.1`–`v1.1.4`), see [CHANGELOG.md](https://github.com/kyleabaker/wp-useragent/blob/master/CHANGELOG.md).

= TO-DO: =
* Replace png icons with svg for crisp scalable vector graphics
* Investigate adding IP Geolocation/Nationality flags (popular request)
* New web browsers, devices and operating systems are always welcome.

== Upgrade Notice ==

= 1.1.9 =
Compliance, security hardening, WordPress Settings API migration, and PHP 7.4–8.6 compatibility release. Requires WordPress 6.2+ and PHP 7.4+. All existing settings are preserved.
