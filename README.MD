# SOUP - Show Off Upcoming Posts

Proposed v2.5 of Dave Clements' GPL-2.0 WordPress plugin. Display scheduled titles with the existing Upcoming Posts widget or a shortcode.

## Shortcode examples

- `[soup_upcoming_posts]`
- `[soup_upcoming_posts number="5" show_date="yes" date_format="F j, Y"]`
- `[soup_upcoming_posts category="travel" number="3"]`
- `[soup_upcoming_posts post_type="events" hide_empty="yes" title="Coming soon"]`
- `[soup_upcoming_posts show_rss="yes" rss_text="Follow our feed"]`
- `[soup_upcoming_posts show_newsletter="yes" newsletter_url="https://example.com/subscribe" newsletter_text="Join our newsletter"]`
- `[soup_upcoming_posts show_edit="yes" post_order="rand" title=""]`

Other attributes: `no_results`, `show_date`, `show_rss`, `show_newsletter`, `post_order` (`date` or `rand`), `date_format` (PHP format, blank uses site default). Boolean values accept yes/on/1/true. Number is limited to 1–50.

## Visibility and compatibility

The widget ID `soupwidget`, existing settings and widget `soup_query` hook remain. The shortcode uses `soup_shortcode_query` instead. Both restrict output to future posts from public, viewable post types, excluding attachments, password-protected posts and posts hidden using the SOUP editor meta box. This intentionally changes behavior for filters selecting drafts or published posts. Scheduled titles are public teasers, not public preview links. Category filtering applies only to the built-in category taxonomy; selecting a category with an unsupported type yields no results. Invalid post types fall back to posts. Optional edit links require edit permission for each post; configure page caches not to serve logged-in HTML to guests. The hide-empty option suppresses widget wrappers and subscription links too.

Minimum declarations remain WordPress 5.2 and PHP 7.4. Runtime compatibility has not been independently verified. Keep the existing GitHub Actions workflow and original LICENSE, assets and screenshots.

## Contributing

Upstream: https://github.com/theukedge/soup-show-off-upcoming-posts
Original copyright Dave Clements (2016). GPL-2.0; see LICENSE.
