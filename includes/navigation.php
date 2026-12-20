<?php
/**
 * Fonctions de navigation hiérarchique.
 *
 * @package HierarchicalContentNavigation
 */

defined( 'ABSPATH' ) || exit;

/**
 * Retourne le terme directement situé sous le parent de référence.
 *
 * @param WP_Term $term           Terme consulté.
 * @param int     $base_parent_id Parent de référence.
 * @return int
 */
function hierarchical_content_navigation_root_term_id( $term, $base_parent_id = 0 ) {
	if ( ! $term instanceof WP_Term ) {
		return 0;
	}

	$current_id = (int) $term->term_id;
	$parent_id  = (int) $term->parent;

	if ( $current_id === (int) $base_parent_id ) {
		return 0;
	}

	while ( $parent_id !== (int) $base_parent_id ) {
		if ( 0 === $parent_id ) {
			return 0;
		}

		$parent = get_term( $parent_id, $term->taxonomy );

		if ( is_wp_error( $parent ) || ! $parent instanceof WP_Term ) {
			return 0;
		}

		$current_id = (int) $parent->term_id;
		$parent_id  = (int) $parent->parent;
	}

	return $current_id;
}

/**
 * Retourne le terme supérieur d'une branche.
 *
 * @param WP_Term $term Terme consulté.
 * @return WP_Term|null
 */
function hierarchical_content_navigation_top_level_term( $term ) {
	if ( ! $term instanceof WP_Term ) {
		return null;
	}

	$ancestors = get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' );

	if ( empty( $ancestors ) ) {
		return $term;
	}

	$top_level = get_term( (int) end( $ancestors ), $term->taxonomy );

	return is_wp_error( $top_level ) || ! $top_level instanceof WP_Term
		? null
		: $top_level;
}

/**
 * Génère un lien de navigation.
 *
 * @param string $url       URL du lien.
 * @param string $label     Libellé.
 * @param bool   $is_active État actif.
 * @return string
 */
function hierarchical_content_navigation_link( $url, $label, $is_active = false ) {
	return sprintf(
		'<a class="hierarchical-content-navigation__link%1$s" href="%2$s"%3$s>%4$s</a>',
		$is_active ? ' is-active' : '',
		esc_url( $url ),
		$is_active ? ' aria-current="page"' : '',
		esc_html( $label )
	);
}

/**
 * Indique si une URL correspond à la requête courante.
 *
 * @param string $url URL cible.
 * @return bool
 */
function hierarchical_content_navigation_url_is_active( $url ) {
	if ( is_admin() || empty( $url ) ) {
		return false;
	}

	// REQUEST_URI already contains the install sub-directory, so it must not
	// be passed through home_url(), which would prepend it a second time.
	$request_uri = isset( $_SERVER['REQUEST_URI'] )
		? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) )
		: '/';
	$current     = wp_parse_url( $request_uri, PHP_URL_PATH );
	$target      = wp_parse_url( $url, PHP_URL_PATH );

	return untrailingslashit( (string) $current )
		=== untrailingslashit( (string) $target );
}

/**
 * Produit une navigation à deux niveaux pour un couple post type/taxonomie.
 *
 * @param array<string, string> $attributes Configuration.
 * @param string                $shortcode  Nom du shortcode appelant.
 * @return string
 */
function hierarchical_content_navigation_render( $attributes, $shortcode = 'hierarchical_content_navigation' ) {
	$attributes = is_array( $attributes ) ? $attributes : array();
	$attributes = shortcode_atts(
		array(
			'post_type'    => 'post',
			'taxonomy'     => 'category',
			'parent'       => '',
			'parent_slug'  => '',
			'archive_url'  => '',
			'all_label'    => __( 'All content', 'hierarchical-content-navigation' ),
			'refine_label' => __( 'Refine:', 'hierarchical-content-navigation' ),
			'aria_label'   => __( 'Content navigation', 'hierarchical-content-navigation' ),
			'hide_empty'   => 'true',
		),
		$attributes,
		$shortcode
	);

	$post_type  = sanitize_key( $attributes['post_type'] );
	$taxonomy   = sanitize_key( $attributes['taxonomy'] );
	$hide_empty = filter_var( $attributes['hide_empty'], FILTER_VALIDATE_BOOLEAN );

	if ( ! post_type_exists( $post_type ) || ! taxonomy_exists( $taxonomy ) ) {
		return '';
	}

	$queried_object = get_queried_object();
	$current_term   = (
		$queried_object instanceof WP_Term
		&& $queried_object->taxonomy === $taxonomy
	) ? $queried_object : null;

	$base_parent_id   = 0;
	$base_parent_term = null;

	if ( '' !== trim( $attributes['parent_slug'] ) ) {
		$base_parent_term = get_term_by(
			'slug',
			sanitize_title( $attributes['parent_slug'] ),
			$taxonomy
		);

		if ( ! $base_parent_term instanceof WP_Term ) {
			return '';
		}

		$base_parent_id = (int) $base_parent_term->term_id;
	} elseif ( '' !== trim( (string) $attributes['parent'] ) ) {
		$base_parent_id = absint( $attributes['parent'] );

		if ( $base_parent_id > 0 ) {
			$base_parent_term = get_term( $base_parent_id, $taxonomy );

			if ( is_wp_error( $base_parent_term ) || ! $base_parent_term instanceof WP_Term ) {
				return '';
			}
		}
	} elseif ( $current_term ) {
		$base_parent_term = hierarchical_content_navigation_top_level_term( $current_term );

		if ( $base_parent_term instanceof WP_Term ) {
			$base_parent_id = (int) $base_parent_term->term_id;
		}
	}

	$custom_archive_url = trim( (string) $attributes['archive_url'] );

	if ( '' !== $custom_archive_url ) {
		$scheme = wp_parse_url( $custom_archive_url, PHP_URL_SCHEME );

		// Absolute URLs are used as is; relative paths are resolved from the site home.
		$archive_url = in_array( strtolower( (string) $scheme ), array( 'http', 'https' ), true )
			? esc_url_raw( $custom_archive_url )
			: home_url( '/' . ltrim( $custom_archive_url, '/' ) );
	} elseif ( $base_parent_term instanceof WP_Term ) {
		$archive_url = get_term_link( $base_parent_term );

		if ( is_wp_error( $archive_url ) ) {
			return '';
		}
	} else {
		$archive_url = get_post_type_archive_link( $post_type );
	}

	if ( ! $archive_url ) {
		return '';
	}

	$root_terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'parent'     => $base_parent_id,
			'hide_empty' => $hide_empty,
			'orderby'    => 'name',
			'order'      => 'ASC',
		)
	);

	if ( is_wp_error( $root_terms ) || empty( $root_terms ) ) {
		return '';
	}

	$active_root_id = $current_term
		? hierarchical_content_navigation_root_term_id( $current_term, $base_parent_id )
		: 0;
	$is_archive_active = (
		$current_term
		&& $base_parent_id > 0
		&& (int) $current_term->term_id === $base_parent_id
	) || (
		! $current_term
		&& is_post_type_archive( $post_type )
	) || hierarchical_content_navigation_url_is_active( $archive_url );

	$main_links = array(
		hierarchical_content_navigation_link(
			$archive_url,
			$attributes['all_label'],
			$is_archive_active
		),
	);

	foreach ( $root_terms as $root_term ) {
		$term_link = get_term_link( $root_term );

		if ( ! is_wp_error( $term_link ) ) {
			$main_links[] = hierarchical_content_navigation_link(
				$term_link,
				$root_term->name,
				(int) $root_term->term_id === $active_root_id
			);
		}
	}

	// Late enqueue: WordPress prints the stylesheet in the footer if the
	// header has already been sent.
	wp_enqueue_style( 'hierarchical-content-navigation' );

	$output  = '<nav class="hierarchical-content-navigation" aria-label="' . esc_attr( $attributes['aria_label'] ) . '">';
	$output .= '<div class="hierarchical-content-navigation__level hierarchical-content-navigation__level--main">';
	$output .= implode( '', $main_links );
	$output .= '</div>';

	if ( $active_root_id ) {
		$child_terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'parent'     => $active_root_id,
				'hide_empty' => $hide_empty,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);

		if ( ! is_wp_error( $child_terms ) && ! empty( $child_terms ) ) {
			$child_links = array();

			foreach ( $child_terms as $child_term ) {
				$term_link = get_term_link( $child_term );

				if ( ! is_wp_error( $term_link ) ) {
					$child_links[] = hierarchical_content_navigation_link(
						$term_link,
						$child_term->name,
						$current_term
						&& (int) $current_term->term_id === (int) $child_term->term_id
					);
				}
			}

			if ( ! empty( $child_links ) ) {
				$output .= '<div class="hierarchical-content-navigation__level hierarchical-content-navigation__level--children">';

				if ( '' !== trim( $attributes['refine_label'] ) ) {
					$output .= '<span class="hierarchical-content-navigation__label">';
					$output .= esc_html( $attributes['refine_label'] );
					$output .= '</span>';
				}

				$output .= implode( '', $child_links );
				$output .= '</div>';
			}
		}
	}

	$output .= '</nav>';

	return $output;
}

/**
 * Point d'entrée WordPress du shortcode générique.
 *
 * @param array<string, string> $attributes Attributs du shortcode.
 * @param string|null           $content    Contenu englobé, inutilisé.
 * @param string                $shortcode  Nom du shortcode.
 * @return string
 */
function hierarchical_content_navigation_shortcode( $attributes, $content = null, $shortcode = '' ) {
	unset( $content );

	return hierarchical_content_navigation_render(
		$attributes,
		$shortcode ? $shortcode : 'hierarchical_content_navigation'
	);
}
