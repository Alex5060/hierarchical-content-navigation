# Hierarchical Content Navigation

A standalone WordPress plugin that renders accessible, configurable two-level
navigation for post type archives and hierarchical taxonomies.

## Requirements

- WordPress 6.0 or later
- PHP 7.4 or later

## Installation

Download or clone this repository into:

```text
wp-content/plugins/hierarchical-content-navigation
```

Activate **Hierarchical Content Navigation** in the WordPress administration.

## Usage

```text
[hierarchical_content_navigation
    post_type="book"
    taxonomy="book_topic"
    all_label="All books"
    refine_label="Refine:"
    aria_label="Book navigation"
    hide_empty="true"
]
```

Available attributes:

| Attribute | Default | Purpose |
| --- | --- | --- |
| `post_type` | `post` | Post type associated with the archive |
| `taxonomy` | `category` | Hierarchical taxonomy to navigate |
| `parent` | empty | Numeric base term ID |
| `parent_slug` | empty | Base term slug; takes priority over `parent` |
| `archive_url` | detected | Explicit URL for the “all content” link (absolute URL or path relative to the site home) |
| `all_label` | `All content` | Label of the archive link |
| `refine_label` | `Refine:` | Label preceding second-level links |
| `aria_label` | `Content navigation` | Accessible navigation label |
| `hide_empty` | `true` | Whether empty terms are hidden |

The rendering API is also public:

```php
echo hierarchical_content_navigation_render(
	array(
		'post_type' => 'book',
		'taxonomy'  => 'book_topic',
	)
);
```

## Styling

The plugin ships with a small responsive stylesheet. Override these custom
properties from your theme:

```css
.hierarchical-content-navigation {
	--hcn-accent-color: #30318d;
	--hcn-focus-color: #54595f;
}
```

## License

GPL-2.0-or-later.
