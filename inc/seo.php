<?php
/**
 * SEO adjustments layered on top of Rank Math.
 *
 * 1. Force the /en/ language prefix onto the canonical and Open Graph URLs for
 *    the default language. WPML's "directory for default language" does not
 *    engage on this install, so Rank Math emits the bare URL
 *    (/hair-transplant/…) instead of the indexed /en/ one. Any URL with no
 *    language directory is normalised to /en/; URLs already under a language
 *    directory (/fr/, /it/…) are left untouched.
 *
 * 2. Serve robots.txt (WordPress's virtual one 404s on this install) — allow
 *    crawling, block wp-admin, and advertise the sitemap.
 *
 * @package Estecapelli
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add a single /en/ prefix to a full URL that has no language directory yet.
 */
function estecapelli_seo_en_url( $url ) {
	if ( ! is_string( $url ) || '' === $url ) {
		return $url;
	}
	$parts = wp_parse_url( $url );
	if ( empty( $parts['host'] ) ) {
		return $url;
	}
	$path = isset( $parts['path'] ) ? ltrim( $parts['path'], '/' ) : '';

	// Already under a language directory — leave it exactly as WPML built it.
	if ( preg_match( '#^(en|tr|fr|it|es|pl|pt|ro)(/|$)#', $path ) ) {
		return $url;
	}

	$scheme = isset( $parts['scheme'] ) ? $parts['scheme'] : 'https';
	$out    = $scheme . '://' . $parts['host'] . '/en/' . $path;
	if ( ! empty( $parts['query'] ) ) {
		$out .= '?' . $parts['query'];
	}
	return $out;
}
add_filter( 'rank_math/frontend/canonical', 'estecapelli_seo_en_url' );
add_filter( 'rank_math/opengraph/url', 'estecapelli_seo_en_url' );

/**
 * Serve robots.txt directly (the virtual WordPress robots.txt 404s here).
 * Allow all, keep crawlers out of wp-admin, and advertise the sitemap.
 */
add_action( 'init', 'estecapelli_serve_robots_txt' );
function estecapelli_serve_robots_txt() {
	$path = isset( $_SERVER['REQUEST_URI'] )
		? (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH )
		: '';

	if ( '/robots.txt' !== $path ) {
		return;
	}

	if ( ! headers_sent() ) {
		header( 'Content-Type: text/plain; charset=utf-8' );
	}
	echo "User-agent: *\n";
	echo "Disallow: /wp-admin/\n";
	echo "Allow: /wp-admin/admin-ajax.php\n\n";
	echo 'Sitemap: ' . esc_url( home_url( '/sitemap_index.xml' ) ) . "\n";
	exit;
}

/**
 * Correct Rank Math's schema graph.
 *
 * Site-wide: the Organization node carries the brand name, MedicalClinic type,
 * contact details and social profiles; a legalName that is really a WordPress
 * login (Rank Math fills it from the account) is dropped; ISO country code.
 *
 * Front page only: the Home pages are ordinary pages whose Rank Math schema
 * defaulted to Article with the admin account as author. A clinic homepage is
 * not an article, so the Article node and that author Person are removed.
 *
 * @param array $data Rank Math JSON-LD graph, keyed by node.
 * @return array
 */
function estecapelli_seo_fix_schema( $data ) {
	if ( ! is_array( $data ) ) {
		return $data;
	}

	$contact = function_exists( 'estecapelli_footer_contact' ) ? (array) estecapelli_footer_contact() : array();
	$same_as = array();
	foreach ( (array) ( $contact['socials'] ?? array() ) as $social ) {
		if ( ! empty( $social['url'] ) ) {
			$same_as[] = esc_url_raw( $social['url'] );
		}
	}

	$fix_country = static function ( &$address ) {
		if ( is_array( $address ) && isset( $address['addressCountry'] ) && 2 === strlen( (string) $address['addressCountry'] ) ) {
			$address['addressCountry'] = strtoupper( $address['addressCountry'] );
		}
	};

	foreach ( $data as $key => &$node ) {
		if ( ! is_array( $node ) ) {
			continue;
		}
		$types = (array) ( $node['@type'] ?? array() );
		$id    = (string) ( $node['@id'] ?? '' );

		if ( is_front_page() ) {
			if ( array_intersect( $types, array( 'Article', 'BlogPosting', 'NewsArticle' ) ) ) {
				unset( $data[ $key ] );
				continue;
			}
			if ( in_array( 'Person', $types, true ) && false !== strpos( $id, '/author/' ) ) {
				unset( $data[ $key ] );
				continue;
			}
		}

		if ( isset( $node['address'] ) ) {
			$fix_country( $node['address'] );
		}

		if ( '#organization' === substr( $id, -13 ) ) {
			$node['@type'] = array( 'MedicalClinic', 'Organization' );
			$node['name']  = 'Estecapelli';
			if ( ! empty( $node['legalName'] ) && get_user_by( 'login', $node['legalName'] ) ) {
				unset( $node['legalName'] );
			}
			if ( ! empty( $contact['phone'] ) ) {
				$node['telephone'] = preg_replace( '/\s+/', '', $contact['phone'] );
			}
			if ( ! empty( $contact['email'] ) && is_email( $contact['email'] ) ) {
				$node['email'] = $contact['email'];
			}
			if ( $same_as ) {
				$node['sameAs'] = array_values( array_unique( array_merge( (array) ( $node['sameAs'] ?? array() ), $same_as ) ) );
			}
			$node['medicalSpecialty'] = array( 'Dermatology', 'PlasticSurgery', 'Dentistry' );
			if ( empty( $node['geo'] ) ) {
				$node['geo'] = array(
					'@type'     => 'GeoCoordinates',
					'latitude'  => 41.0611238,
					'longitude' => 28.9917516,
				);
			}
			if ( empty( $node['hasMap'] ) ) {
				$node['hasMap'] = 'https://maps.google.com/?q=41.0611238,28.9917516';
			}
		}
	}
	unset( $node );

	return $data;
}
add_filter( 'rank_math/json_ld', 'estecapelli_seo_fix_schema', 99 );

/**
 * Give the homepage a share image when Rank Math has none.
 *
 * The Home pages have no featured image or content images and no default
 * OpenGraph image is set in Rank Math, so links to the homepage were shared
 * without a picture. A typed image (Home page's Rank Math social tab, or the
 * global default) always wins; this only fills the gap.
 */
function estecapelli_seo_home_og_image() {
	if ( ! is_front_page() ) {
		return;
	}

	$titles = get_option( 'rank-math-options-titles' );
	if ( is_array( $titles ) && ! empty( $titles['open_graph_image'] ) ) {
		return;
	}
	$home_id = function_exists( 'estecapelli_home_page_id' ) ? (int) estecapelli_home_page_id() : 0;
	if ( $home_id && ( get_post_meta( $home_id, 'rank_math_facebook_image', true ) || has_post_thumbnail( $home_id ) ) ) {
		return;
	}

	$url = get_template_directory_uri() . '/assets/images/og-home.jpg';
	$alt = __( 'Estecapelli hair transplant clinic in Istanbul', 'estecapelli' );

	printf( "<meta property=\"og:image\" content=\"%s\" />\n", esc_url( $url ) );
	printf( "<meta property=\"og:image:secure_url\" content=\"%s\" />\n", esc_url( $url ) );
	echo "<meta property=\"og:image:width\" content=\"1200\" />\n";
	echo "<meta property=\"og:image:height\" content=\"630\" />\n";
	echo "<meta property=\"og:image:type\" content=\"image/jpeg\" />\n";
	printf( "<meta property=\"og:image:alt\" content=\"%s\" />\n", esc_attr( $alt ) );
	printf( "<meta name=\"twitter:image\" content=\"%s\" />\n", esc_url( $url ) );
}
add_action( 'wp_head', 'estecapelli_seo_home_og_image', 2 );

/**
 * Drop Rank Math's "Written by / Time to read" Slack labels on the homepage.
 * The Home pages are plain pages, so the labels showed the admin login as the
 * author of the clinic homepage in every Slack/Facebook/X link preview.
 *
 * @param array $data Label => value pairs.
 * @return array
 */
function estecapelli_seo_home_slack_labels( $data ) {
	return is_front_page() ? array() : $data;
}
add_filter( 'rank_math/opengraph/slack_enhanced_data', 'estecapelli_seo_home_slack_labels', 99 );
