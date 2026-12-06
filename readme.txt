=== SOUP - Show off Upcoming Posts ===
Contributors: thewanderingbrit
Tags: upcoming, scheduled, posts, widget, rss
Requires at least: 5.2
Requires PHP: 7.4
Tested up to: 5.2.3
Stable tag: 2.5
License: GPLv2
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Display scheduled post titles using a widget or shortcode.

== Description ==
SOUP helps readers discover upcoming posts and subscribe to your RSS feed or newsletter. Configure the widget title, number of posts, scheduled date display, sort order, empty message and subscription links.

Only scheduled posts from public, viewable post types are displayed. Password-protected and individually hidden posts are excluded. The soup_query filter remains available for widgets; soup_shortcode_query is available for shortcodes. Results are restricted to scheduled posts even if a filter requests other statuses.

Development and contributions: https://github.com/theukedge/soup-show-off-upcoming-posts

== Installation ==
1. Upload the plugin folder to /wp-content/plugins/ or update the existing plugin files.
2. Activate SOUP through the Plugins menu.
3. Go to Appearance > Widgets and add Upcoming Posts.
4. Configure and save the widget.

== Shortcodes ==
Use [soup_upcoming_posts number="5" show_date="yes" category="travel"] in a Shortcode block. Category filtering uses the built-in category taxonomy.

== Frequently Asked Questions ==
= How can I limit the widget to one category? =
Select a category in the widget settings, or use the existing soup_query filter. For example:

`add_filter( 'soup_query', function( $args ) {
    $args['cat'] = 3;
    return $args;
} );`

= Can readers open scheduled posts? =
No public preview links are generated. Titles are intentionally unlinked.

== Screenshots ==
1. Example widget.
2. Widget settings.

== Changelog ==
= 2.5 =
* Add shortcode and shared query/rendering functions.
* Add category and public post type selection, custom dates and subscription labels.
* Add optional permission-checked edit links and hide-empty behavior.
* Add per-post visibility controls.
* Restrict public output to scheduled, non-password-protected, non-hidden posts.

= 2.4 =
* Replace the legacy constructor for PHP 8 compatibility.
* Preserve the existing widget ID, setting keys and query filter.
* Fix malformed title field and unchecked checkbox behavior.
* Normalize settings and validate subscription URLs and sorting options.
* Limit the default widget query to between 1 and 50 posts and skip pagination counts.
* Exclude password-protected posts and escape displayed titles.
* Add semantic date markup and direct-access guards.
* Add a GitHub Actions PHP syntax-check workflow.

= 2.3 =
* May 23, 2016: Coding standards, localization and RSS icon improvements.

= 2.2.1 =
* May 20, 2016: Query customization moved to the soup_query filter; language pack support.

= 2.1 =
* January 26, 2016: Removed category, status and post-type settings from the widget form.

= 2.0 =
* October 1, 2015: Refactored the widget to use WP_Query.

== Upgrade Notice ==
= 2.5 =
Existing widget settings are retained. Filters that previously displayed drafts or other statuses will no longer expose those posts. Test on staging.

= 2.4 =
PHP 7.4 or newer is required. Existing widget IDs and settings are retained. Verify on staging before updating production. The tested-up-to value remains the upstream declaration until WordPress runtime testing is completed.
