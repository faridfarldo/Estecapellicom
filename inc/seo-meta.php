<?php
/**
 * Per-page SEO titles and meta descriptions for Rank Math.
 *
 * Most live pages had no meta description and only Rank Math's default
 * "Page - Estecapelli" title. The copy for every indexed page, in every
 * language, lives in inc/data/seo-meta/{lang}.json, keyed by the page's public
 * path (e.g. "/fr/greffe-de-cheveux/greffe-dhi"). It is applied here when
 * Rank Math renders the page:
 *
 *  - Nothing is written to the database and no URL, slug or redirect changes.
 *  - A title or description typed into Rank Math for that page always wins;
 *    this only fills what is empty.
 *  - Doctor profiles use the language's "@doctor" template with the doctor's
 *    name and displayed title, so new doctors are covered automatically.
 *
 * Each entry: { "k": focus keyword (reference only), "t": title, "d": description }.
 *
 * @package Estecapelli
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Normalise a path for lookup: decoded, lower-case, no trailing slash.
 *
 * @param string $path URL path.
 * @return string
 */
function estecapelli_seo_meta_normalize_path( $path ) {
	$path = rawurldecode( (string) $path );
	$path = '/' . trim( $path, '/' );
	return function_exists( 'mb_strtolower' ) ? mb_strtolower( $path, 'UTF-8' ) : strtolower( $path );
}

/**
 * The meta map for one language, keyed by normalised path.
 *
 * @param string $lang Indexed language code.
 * @return array<string,array>
 */
function estecapelli_seo_meta_map( $lang ) {
	static $cache = array();
	$lang = sanitize_key( (string) $lang );
	if ( isset( $cache[ $lang ] ) ) {
		return $cache[ $lang ];
	}

	$cache[ $lang ] = array();
	$file           = get_template_directory() . '/inc/data/seo-meta/' . $lang . '.json';
	if ( '' === $lang || ! is_readable( $file ) ) {
		return $cache[ $lang ];
	}

	$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! is_array( $data ) ) {
		return $cache[ $lang ];
	}

	foreach ( $data as $key => $entry ) {
		if ( ! is_array( $entry ) ) {
			continue;
		}
		$key                    = 0 === strpos( (string) $key, '@' ) ? (string) $key : estecapelli_seo_meta_normalize_path( $key );
		$cache[ $lang ][ $key ] = $entry;
	}

	return $cache[ $lang ];
}

/**
 * The entry for the current request, or null. Resolved once per request.
 *
 * @return array|null { t: string, d: string }
 */
function estecapelli_seo_meta_current() {
	static $resolved = false;
	static $entry    = null;
	if ( $resolved ) {
		return $entry;
	}
	$resolved = true;

	if ( is_admin() || is_feed() || is_search() || is_404() || is_front_page() ) {
		return null;
	}

	$uri  = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$path = estecapelli_seo_meta_normalize_path( (string) wp_parse_url( $uri, PHP_URL_PATH ) );

	// Paginated archives (/blog/page/2) keep Rank Math's own output.
	if ( preg_match( '#/page/\d+$#', $path ) ) {
		return null;
	}

	$lang = function_exists( 'estecapelli_request_language_code' ) ? estecapelli_request_language_code( $uri ) : '';
	if ( '' === $lang ) {
		$lang = 'en'; // English blog categories live at /blog/category/… without /en/.
	}

	$map = estecapelli_seo_meta_map( $lang );
	if ( isset( $map[ $path ] ) ) {
		$entry = $map[ $path ];
		return $entry;
	}

	// Doctor profiles: one template per language.
	if ( isset( $map['@doctor'] ) && is_singular( 'doctor' ) ) {
		$post     = get_queried_object();
		$name     = $post instanceof WP_Post ? get_the_title( $post ) : '';
		$position = ( $post instanceof WP_Post && function_exists( 'get_field' ) ) ? (string) get_field( 'position', $post->ID ) : '';
		if ( '' !== $name && function_exists( 'estecapelli_doctor_display_position' ) ) {
			$position = estecapelli_doctor_display_position( $name, $position );
		}
		if ( '' !== $name && '' !== $position ) {
			$fill  = array(
				'{name}'     => wp_strip_all_tags( $name ),
				'{position}' => wp_strip_all_tags( $position ),
			);
			$entry = array(
				't' => strtr( (string) ( $map['@doctor']['t'] ?? '' ), $fill ),
				'd' => strtr( (string) ( $map['@doctor']['d'] ?? '' ), $fill ),
			);
		}
	}

	return $entry;
}

/**
 * Whether the queried post or term already has any of these Rank Math fields
 * filled in by hand.
 *
 * @param string[] $meta_keys Rank Math meta keys.
 * @return bool
 */
function estecapelli_seo_meta_has_own( array $meta_keys ) {
	$object = get_queried_object();
	foreach ( $meta_keys as $meta_key ) {
		if ( $object instanceof WP_Post && '' !== trim( (string) get_post_meta( $object->ID, $meta_key, true ) ) ) {
			return true;
		}
		if ( $object instanceof WP_Term && '' !== trim( (string) get_term_meta( $object->term_id, $meta_key, true ) ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Supply the mapped value for a Rank Math field unless the page has its own.
 *
 * @param string $value    What Rank Math would print.
 * @param string $field    't' or 'd'.
 * @param string[] $meta_keys Rank Math meta keys whose hand-written value wins.
 * @return string
 */
function estecapelli_seo_meta_value( $value, $field, array $meta_keys ) {
	$entry = estecapelli_seo_meta_current();
	if ( ! $entry || empty( $entry[ $field ] ) || estecapelli_seo_meta_has_own( $meta_keys ) ) {
		return $value;
	}
	return (string) $entry[ $field ];
}

add_filter(
	'rank_math/frontend/title',
	static function ( $title ) {
		return estecapelli_seo_meta_value( $title, 't', array( 'rank_math_title' ) );
	},
	30
);

add_filter(
	'rank_math/frontend/description',
	static function ( $description ) {
		return estecapelli_seo_meta_value( $description, 'd', array( 'rank_math_description' ) );
	},
	30
);

// Social previews (Facebook/WhatsApp/X) follow the same copy unless their own
// Rank Math social fields are filled.
add_filter(
	'rank_math/opengraph/facebook/og_title',
	static function ( $title ) {
		return estecapelli_seo_meta_value( $title, 't', array( 'rank_math_facebook_title', 'rank_math_title' ) );
	},
	30
);
add_filter(
	'rank_math/opengraph/facebook/og_description',
	static function ( $description ) {
		return estecapelli_seo_meta_value( $description, 'd', array( 'rank_math_facebook_description', 'rank_math_description' ) );
	},
	30
);
add_filter(
	'rank_math/opengraph/twitter/twitter_title',
	static function ( $title ) {
		return estecapelli_seo_meta_value( $title, 't', array( 'rank_math_twitter_title', 'rank_math_title' ) );
	},
	30
);
add_filter(
	'rank_math/opengraph/twitter/twitter_description',
	static function ( $description ) {
		return estecapelli_seo_meta_value( $description, 'd', array( 'rank_math_twitter_description', 'rank_math_description' ) );
	},
	30
);
