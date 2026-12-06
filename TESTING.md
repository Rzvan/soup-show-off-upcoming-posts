# v2.4 staging and contribution checklist

This is a replacement-file overlay, not a standalone plugin ZIP. Extract into a clone of the upstream repository; retain LICENSE, assets, screenshots and index.php. Remove the obsolete .travis.yml if desired. Review the README changes against upstream before committing.

- Back up the site and database. Install the original plugin, configure multiple widget instances, then replace files without uninstalling.
- Confirm existing sidebar placements, titles, URLs and settings survive.
- Enable and disable each checkbox; save and reload. Confirm off means hidden.
- Schedule three posts with distinct dates; check earliest-first and random modes, date format, and empty message.
- Schedule a password-protected post; verify its title is absent even if a custom soup_query filter requests password-protected posts.
- Check special characters in titles, URL attributes and translated messages.
- Verify invalid newsletter URLs, blank URLs, invalid sorting and post counts outside 1–50.
- Test a category filter, RSS link, theme wrappers, classic widgets and block-based legacy widget editor. Check PHP logs with WP_DEBUG enabled.
- Test on supported WordPress/PHP combinations before raising Tested up to or publishing.

Local verification: both replacement PHP files passed php -l under PHP 8.4.24. No live WordPress instance or upstream git clone was available in the build environment. The workflow has not been run on GitHub.
