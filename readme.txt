=== Hierarchical Content Navigation ===
Contributors: aeeckhout
Tags: taxonomy, archive, navigation, shortcode
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds configurable two-level navigation for hierarchical taxonomy archives.

== Description ==

Hierarchical Content Navigation renders an accessible navigation component for
a post type archive and a hierarchical taxonomy.

It automatically detects the current taxonomy branch, highlights the active
root term and displays direct child terms as a second navigation level.

== Installation ==

1. Copy the `hierarchical-content-navigation` directory to `/wp-content/plugins/`.
2. Activate the plugin in the WordPress administration.
3. Add the shortcode to a page, template or widget.

== Usage ==

Basic usage:

`[hierarchical_content_navigation post_type="post" taxonomy="category"]`

All attributes:

`[hierarchical_content_navigation post_type="book" taxonomy="book_topic" parent="0" parent_slug="" archive_url="" all_label="All books" refine_label="Refine:" aria_label="Book navigation" hide_empty="true"]`

The component exposes `--hcn-accent-color` and `--hcn-focus-color` CSS custom
properties for visual customization.

== Changelog ==

= 1.0.3 =
* First release on the WordPress.org plugin directory. No code change.

= 1.0.2 =
* Readme: contributor set to the plugin author's WordPress.org account.

= 1.0.1 =
* Fix: active link detection on sites installed in a sub-directory.
* Fix: absolute URLs are now accepted in the `archive_url` attribute.
* Security: sanitize the request URI before parsing it.
* Performance: the stylesheet is only loaded on pages that render the navigation.
* Dev: longer, unique prefix for plugin constants.

= 1.0.0 =
* Initial release.
