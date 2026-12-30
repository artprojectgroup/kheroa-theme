<?php
/**
 * Kheroa bootstrap.
 *
 * All layout controls remain native. No block allowlists, locks or editor roles
 * are imposed. Child themes can extend templates, assets and global styles.
 *
 * @package Kheroa
 * @since 0.1.0
 */

defined( 'ABSPATH' ) || exit;
/** Register standard theme capabilities. @return void */
function kheroa_setup() {
	load_theme_textdomain( 'kheroa', get_template_directory() . '/languages' );
	foreach ( array( 'title-tag', 'post-thumbnails', 'automatic-feed-links', 'responsive-embeds', 'align-wide', 'editor-styles', 'custom-logo' ) as $feature ) {
		add_theme_support( $feature ); }
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'kheroa_setup' );
/**
 * Load the same small stylesheet in the frontend and iframe editor.
 *
 * The version carries a short hash of the file, so browsers, page caches and
 * CSS combiners pick up every change without a theme version bump.
 *
 * @return void
 */
function kheroa_block_assets() {
	$file = get_template_directory() . '/assets/blocks.css';
	wp_enqueue_style( 'kheroa-blocks', get_template_directory_uri() . '/assets/blocks.css', array(), '0.1.0-' . substr( (string) md5_file( $file ), 0, 8 ) );
}
add_action( 'enqueue_block_assets', 'kheroa_block_assets' );
add_filter( 'should_load_separate_core_block_assets', '__return_true' );
/** Register optional, removable block styles. @return void */
function kheroa_register_styles() {
	register_block_style(
		'core/cover',
		array(
			'name'  => 'kheroa-stacked-cover',
			'label' => __( 'Photograph below on mobile', 'kheroa' ),
		)
	);
	register_block_pattern_category( 'kheroa', array( 'label' => __( 'Kheroa layouts', 'kheroa' ) ) );
}
add_action( 'init', 'kheroa_register_styles' );
/**
 * Resolve saved template-part translations through WPML's object-ID API.
 *
 * This uses translation relationships, never locale names or a fixed language
 * list. Theme-file defaults remain available until a part has been saved.
 * Site Editor REST requests are left to WPML's native editor integration.
 *
 * The lookup runs on every header and footer of every page, so the result is
 * cached per theme, slug and language: in a static array for the request and
 * in the object cache across requests. The cache key includes the "posts"
 * last-changed stamp, so saving any template part (or any post) invalidates
 * it without a manual flush. An empty string means "no saved translation".
 *
 * @since 0.1.0
 * @param array<string,mixed> $block Parsed block attributes and children.
 * @return array<string,mixed> Block with the translated part slug, if available.
 */
function kheroa_translate_template_part( $block ) {
	static $resolved = array();
	if ( 'core/template-part' !== $block['blockName'] || is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ! has_filter( 'wpml_object_id' ) ) {
		return $block;
	}
	$slug = $block['attrs']['slug'] ?? '';
	if ( ! $slug ) {
		return $block;
	}
	$theme    = $block['attrs']['theme'] ?? get_stylesheet();
	$language = (string) apply_filters( 'wpml_current_language', null ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML's public API filter.
	$key      = 'kheroa_part_' . md5( $theme . '|' . $slug . '|' . $language . '|' . wp_cache_get_last_changed( 'posts' ) );
	if ( ! isset( $resolved[ $key ] ) ) {
		$cached = wp_cache_get( $key, 'kheroa' );
		if ( false === $cached ) {
			$cached = '';
			$parts  = get_posts(
				array(
					'post_type'              => 'wp_template_part',
					'post_status'            => 'publish',
					'name'                   => $slug,
					'posts_per_page'         => 1,
					'fields'                 => 'ids',
					'no_found_rows'          => true,
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
					'suppress_filters'       => true,
					'tax_query'              => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Cached per language, see above.
						array(
							'taxonomy' => 'wp_theme',
							'field'    => 'name',
							'terms'    => $theme,
						),
					),
				)
			);
			if ( $parts ) {
				$translation = get_post( (int) apply_filters( 'wpml_object_id', $parts[0], 'wp_template_part', true ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML's public API filter.
				if ( $translation && 'publish' === $translation->post_status ) {
					$cached = $translation->post_name;
				}
			}
			wp_cache_set( $key, $cached, 'kheroa', DAY_IN_SECONDS );
		}
		$resolved[ $key ] = $cached;
	}
	if ( '' !== $resolved[ $key ] ) {
		$block['attrs']['slug'] = $resolved[ $key ];
	}
	return $block;
}
add_filter( 'render_block_data', 'kheroa_translate_template_part' );

/**
 * Drop WordPress's default presets when the theme turns them off.
 *
 * The defaultPalette, defaultGradients, defaultDuotone, defaultFontSizes and
 * defaultSpacingSizes flags in theme.json only hide the core presets in the
 * editor: WordPress still prints them as CSS on every page. When the active
 * theme (or a child theme) sets a flag to false, the matching core presets are
 * removed from the default origin, so they are neither printed nor offered.
 * A child theme that sets a flag to true keeps them.
 *
 * @since 0.1.0
 * @param WP_Theme_JSON_Data $theme_json Core (default origin) theme.json data.
 * @return WP_Theme_JSON_Data
 */
function kheroa_drop_core_presets( $theme_json ) {
	$settings = WP_Theme_JSON_Resolver::get_theme_data( array(), array( 'with_supports' => false ) )->get_settings();
	$data     = $theme_json->get_data();
	$changed  = false;
	$presets  = array(
		array( 'color', 'defaultPalette', 'palette' ),
		array( 'color', 'defaultGradients', 'gradients' ),
		array( 'color', 'defaultDuotone', 'duotone' ),
		array( 'typography', 'defaultFontSizes', 'fontSizes' ),
		array( 'spacing', 'defaultSpacingSizes', 'spacingSizes' ),
	);
	foreach ( $presets as $preset ) {
		list( $group, $flag, $key ) = $preset;
		if ( isset( $settings[ $group ][ $flag ] ) && false === $settings[ $group ][ $flag ] ) {
			$data['settings'][ $group ][ $key ] = array();
			$changed                            = true;
			if ( 'spacingSizes' === $key ) {
				// Core builds its spacing sizes from this scale.
				$data['settings']['spacing']['spacingScale'] = array( 'steps' => 0 );
			}
		}
	}
	return $changed ? new WP_Theme_JSON_Data( $data, 'default' ) : $theme_json;
}
add_filter( 'wp_theme_json_data_default', 'kheroa_drop_core_presets' );

/**
 * Label the "last updated" date in post bylines.
 *
 * A Post Date block set to the modified date (legacy displayType or a
 * core/post-data binding to "modified") renders nothing when the post was not
 * changed after publication. When it does render, a translatable prefix is
 * added here, because template and pattern markup cannot carry one.
 *
 * @since 0.1.0
 * @param string              $content Rendered Post Date block.
 * @param array<string,mixed> $block   Parsed block.
 * @return string
 */
function kheroa_label_modified_date( $content, $block ) {
	$attrs    = $block['attrs'] ?? array();
	$modified = 'modified' === ( $attrs['displayType'] ?? '' )
		|| 'modified' === ( $attrs['metadata']['bindings']['datetime']['args']['field'] ?? '' );
	if ( ! $modified || '' === $content ) {
		return $content;
	}
	return preg_replace( '/<time\b/', '<span class="kheroa-date-label">' . esc_html__( 'Updated:', 'kheroa' ) . '</span> <time', $content, 1 );
}
add_filter( 'render_block_core/post-date', 'kheroa_label_modified_date', 10, 2 );

/**
 * Translate the parent theme's strings that WordPress looks up in a child theme's domain.
 *
 * WordPress translates every style variation and section style, including the
 * ones in this theme's styles/ folder, with the active (child) theme's text
 * domain. A child theme does not carry those strings, so their names would stay
 * in English. When a lookup in the child domain finds nothing, this falls back to
 * the parent's translations. It hooks only the child's domain, so other
 * translations are not affected.
 *
 * @since 0.1.0
 * @return void
 */
function kheroa_child_translation_fallback() {
	if ( get_stylesheet() === get_template() ) {
		return;
	}
	$domain = wp_get_theme()->get( 'TextDomain' );
	if ( ! $domain || 'kheroa' === $domain ) {
		return;
	}
	add_filter(
		"gettext_with_context_{$domain}",
		static function ( $translation, $text, $context ) {
			// phpcs:ignore WordPress.WP.I18n -- Runtime fallback for strings already extracted from the parent theme.
			return $translation === $text ? translate_with_gettext_context( $text, $context, 'kheroa' ) : $translation;
		},
		10,
		3
	);
	add_filter(
		"gettext_{$domain}",
		static function ( $translation, $text ) {
			// phpcs:ignore WordPress.WP.I18n -- Runtime fallback for strings already extracted from the parent theme.
			return $translation === $text ? translate( $text, 'kheroa' ) : $translation;
		},
		10,
		2
	);
}
add_action( 'after_setup_theme', 'kheroa_child_translation_fallback' );
