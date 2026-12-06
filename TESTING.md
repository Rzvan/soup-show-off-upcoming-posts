# v2.5 staging checklist

Overlay the replacement files onto the v2.5 branch, retaining the existing workflow and LICENSE. Back up database and files before staging tests.

- Upgrade from v2.4 without uninstalling and confirm saved settings and widget placements persist.
- Repeat v2.4 checkbox, date, sort, subscription, empty-message and password-protection checks.
- Add the basic shortcode and each README example to a page; compare results with widget output.
- Verify category selection, a public scheduled custom post type, unsupported category/type combination and invalid type fallback.
- Check custom subscription labels, date formats, blank title, count boundaries and invalid URLs.
- Hide a scheduled post via the SOUP editor meta box; save, verify absence in both outputs, uncheck and verify it returns. Test classic and block editors.
- Confirm drafts/private/password-protected/hidden posts never appear even when custom query filters request them.
- Enable edit links; test administrator, author of a different post, subscriber and logged-out visitor. Verify page cache does not leak logged-in markup.
- Verify hide-empty removes the complete output, including wrappers and subscription links.
- Confirm existing widget soup_query filter and new soup_shortcode_query hook work for category/order changes.
- Check WP_DEBUG logs and run the existing PHP matrix workflow.

Local tests: PHP 8.4 syntax checks and a limited mocked smoke test (not WordPress integration). Minimum WordPress/PHP compatibility declarations remain unverified at runtime.
