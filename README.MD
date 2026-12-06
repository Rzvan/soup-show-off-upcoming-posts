# SOUP - Show Off Upcoming Posts

A WordPress widget for displaying scheduled post titles and optional publication dates, RSS and newsletter links.

## Proposed 2.4 maintenance release

This update modernizes the widget constructor, fixes settings handling, validates inputs, protects password-protected titles and reduces unnecessary query work. It preserves the `soupwidget` ID, existing setting keys, text domain and `soup_query` filter. The default post count is three; the supported range is 1–50. Custom filters remain responsible for the visibility of posts they explicitly select.

## Requirements and testing

Proposed minimums: WordPress 5.2 and PHP 7.4. Use a currently supported PHP version for production. These minimums are not a certification of runtime compatibility. GitHub Actions checks PHP syntax across the configured versions. WordPress integration tests remain necessary before release.

## Contributing

Fork the [upstream project](https://github.com/theukedge/soup-show-off-upcoming-posts), create a branch, and submit a pull request. Report bugs through the upstream issue tracker.

## License

GPL-2.0. Original copyright Dave Clements (2016). See LICENSE in the upstream repository.
