<?php
/**
 * Template tags — reusable presentational helpers.
 *
 * @package Estecapelli
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'estecapelli_gtm_id' ) ) {
	/**
	 * The Google Tag Manager container for this request, or '' when tracking
	 * should not fire.
	 *
	 * Loads on every front-end page for every visitor, including logged-in
	 * staff — otherwise an administrator testing the site sees no container and
	 * concludes it is broken. To exclude staff instead, filter it:
	 *
	 *   add_filter( 'estecapelli_gtm_id', fn( $id ) => current_user_can( 'edit_posts' ) ? '' : $id );
	 *
	 * @return string
	 */
	function estecapelli_gtm_id() {
		if ( ! defined( 'ESTECAPELLI_GTM_ID' ) || ! ESTECAPELLI_GTM_ID || is_admin() ) {
			return '';
		}
		return (string) apply_filters( 'estecapelli_gtm_id', ESTECAPELLI_GTM_ID );
	}
}

if ( ! function_exists( 'estecapelli_gtm_head' ) ) {
	/**
	 * GTM loader. Printed directly in header.php rather than hooked to wp_head
	 * so it sits as high in <head> as Google asks — wp_head fires after the
	 * theme's stylesheets, which would delay every tag in the container.
	 */
	function estecapelli_gtm_head() {
		$id = estecapelli_gtm_id();
		if ( ! $id ) {
			return;
		}

		// Consent defaults and page context, in that order, immediately above
		// the container. Both are useless once GTM has loaded: a consent default
		// set afterwards has already been ignored by the first tag, and page
		// context pushed afterwards is missing from the first page_view.
		if ( function_exists( 'estecapelli_analytics_bootstrap' ) ) {
			estecapelli_analytics_bootstrap();
		}
		?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?php echo esc_js( $id ); ?>');</script>
<!-- End Google Tag Manager -->
		<?php
	}
}

if ( ! function_exists( 'estecapelli_gtm_body' ) ) {
	/** GTM <noscript> fallback, required immediately after the opening <body>. */
	function estecapelli_gtm_body() {
		$id = estecapelli_gtm_id();
		if ( ! $id ) {
			return;
		}
		printf(
			'<!-- Google Tag Manager (noscript) -->' .
			'<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=%s"' .
			' height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>' .
			'<!-- End Google Tag Manager (noscript) -->',
			esc_attr( $id )
		);
	}
}

if ( ! function_exists( 'estecapelli_icon' ) ) {
	/**
	 * Inline SVG icons (single source of truth, no external sprite).
	 *
	 * @param string $name  Icon name: whatsapp, phone, globe, chevron-down, star, menu, close.
	 * @param array  $args  Optional attrs (class, width, height, aria-label).
	 */
	function estecapelli_icon( $name, $args = array() ) {
		$args = wp_parse_args( $args, array(
			'class'      => '',
			'width'      => 20,
			'height'     => 20,
			'aria-label' => '',
		) );

		$attr = sprintf(
			'class="icon icon--%1$s %2$s" width="%3$d" height="%4$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" %5$s',
			esc_attr( $name ),
			esc_attr( $args['class'] ),
			(int) $args['width'],
			(int) $args['height'],
			$args['aria-label'] ? sprintf( 'role="img" aria-label="%s"', esc_attr( $args['aria-label'] ) ) : 'aria-hidden="true" focusable="false"'
		);

		$paths = array(
			'whatsapp'     => '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.297-.497.1-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.872.118.57-.085 1.758-.719 2.006-1.413.247-.694.247-1.289.173-1.413-.074-.124-.272-.198-.57-.347zM12.05 21.785h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.002-5.45 4.437-9.884 9.888-9.884a9.82 9.82 0 0 1 6.988 2.898 9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884zm8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z" fill="currentColor" stroke="none"/>',
			'phone'        => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.37 1.9.72 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.35 1.85.59 2.81.72A2 2 0 0 1 22 16.92Z"/>',
			'globe'        => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
			'chevron-down' => '<polyline points="6 9 12 15 18 9"/>',
			'arrow-left'   => '<line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>',
			'send'         => '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>',
			'check-double' => '<polyline points="1 12 5.5 16.5 13 9"/><polyline points="9 15 11 17 22 6"/>',
			'link'         => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
			'star'         => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" fill="currentColor" stroke="none"/>',
			'menu'         => '<line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/>',
			'close'        => '<line x1="6" y1="6" x2="18" y2="18"/><line x1="6" y1="18" x2="18" y2="6"/>',
			'arrow-right'  => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
			'mail'         => '<rect x="2" y="4" width="20" height="16" rx="2"/><polyline points="22 6 12 13 2 6"/>',
			'map-pin'      => '<path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 1 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
			'instagram'    => '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
			'facebook'     => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
			'youtube'      => '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="currentColor" stroke="none"/>',
			'tiktok'       => '<path d="M16 8a5 5 0 0 0 5 5V8.5a4.5 4.5 0 0 1-4.5-4.5H13v12a3 3 0 1 1-3-3v-3a6 6 0 1 0 6 6V8z" fill="currentColor" stroke="none"/>',
			'hair'         => '<path d="M3 21h18"/><path d="M6 21V13"/><path d="M10 21V8"/><path d="M14 21V6"/><path d="M18 21V11"/>',
			'face'         => '<path d="M12 3c4.5 0 8 3.5 8 8 0 3-1 5-1 7v2c0 1-1 2-2 2H9c-1 0-2-1-2-2v-2c0-2-3-4-3-7 0-4.5 3.5-8 8-8z"/><path d="M9 10h.01"/><path d="M15 10h.01"/><path d="M9.5 14c1 1 4 1 5 0"/>',
			'tooth'        => '<path d="M8 3C5.5 3 4 4.5 4 7.5c0 3 .8 6 1.8 9 .5 1.5 1 4 2.2 4 1 0 1.3-2 1.7-4 .3-1.5.8-2.5 2.3-2.5s2 1 2.3 2.5c.4 2 .7 4 1.7 4 1.2 0 1.7-2.5 2.2-4 1-3 1.8-6 1.8-9C20 4.5 18.5 3 16 3c-1.5 0-2.5.7-4 .7S9.5 3 8 3z"/>',
			'medical-plus' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v10"/><path d="M7 12h10"/>',
			'bed'          => '<path d="M3 18v-7a2 2 0 0 1 2-2h11a4 4 0 0 1 4 4v5"/><path d="M3 14h18"/><path d="M3 18v3"/><path d="M21 18v3"/><circle cx="8" cy="11.5" r="1.5"/>',
			'car'          => '<path d="M5 17h14"/><path d="M5 17v-4l2-5a2 2 0 0 1 1.8-1.2h6.4A2 2 0 0 1 17 8l2 5v4"/><circle cx="8" cy="17.5" r="1.6"/><circle cx="16" cy="17.5" r="1.6"/>',
			'languages'    => '<path d="M4 5h7"/><path d="M9 3v2c0 4.4-3 7-6 7"/><path d="M5 9c0 2.5 3 5 7 6"/><path d="M13 21l4-9 4 9"/><path d="M14.5 17h5"/>',
			'sparkles'     => '<path d="M12 3l1.5 4.5L18 9l-4.5 1.5L12 15l-1.5-4.5L6 9l4.5-1.5z" fill="currentColor" stroke="none"/><path d="M19 14l.7 2L22 17l-2.3.7L19 20l-.7-2.3L16 17l2.3-.7z" fill="currentColor" stroke="none"/>',
			'target'       => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.4" fill="currentColor" stroke="none"/>',
			'cpu'          => '<rect x="6" y="6" width="12" height="12" rx="2"/><rect x="9.5" y="9.5" width="5" height="5" rx="1"/><path d="M9 2v2M15 2v2M9 20v2M15 20v2M2 9h2M2 15h2M20 9h2M20 15h2"/>',
			'atom'         => '<circle cx="12" cy="12" r="1.5" fill="currentColor" stroke="none"/><ellipse cx="12" cy="12" rx="10" ry="4"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="10" ry="4" transform="rotate(120 12 12)"/>',
			'dna'          => '<path d="M5 4c0 4 14 4 14 8"/><path d="M5 20c0-4 14-4 14-8"/><path d="M7 6h10"/><path d="M7 18h10"/><path d="M9 10h6"/><path d="M9 14h6"/>',
			'shield-check' => '<path d="M12 3l8 3v5c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z"/><polyline points="9 12 11.5 14.5 16 10"/>',
			'check-circle' => '<circle cx="12" cy="12" r="10"/><polyline points="8 12.5 11 15.5 16 9.5"/>',
			'x-circle'     => '<circle cx="12" cy="12" r="10"/><line x1="9" y1="9" x2="15" y2="15"/><line x1="15" y1="9" x2="9" y2="15"/>',
			'headset'      => '<path d="M4 15v-3a8 8 0 0 1 16 0v3"/><path d="M4 15h2a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1z"/><path d="M20 15h-2a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h1a3 3 0 0 0 3-3z"/>',
			'image'        => '<rect x="3" y="4" width="18" height="16" rx="2.5"/><circle cx="9" cy="10" r="1.6"/><polyline points="3 17 9 12 13 16 17 12 21 16"/>',
			'clipboard'    => '<rect x="6" y="4" width="12" height="17" rx="2"/><path d="M9 4h6v3h-6z" fill="currentColor" stroke="none"/><polyline points="9 13 11 15 15 11"/>',
			'plane'        => '<path d="M21 13l-9-1.5-3-7.5h-2l1.5 8L3 13.5v1.5l6-1.5 1.5 5h1.5l1-5L21 12z" fill="currentColor" stroke="none"/>',
			'hands-heart'  => '<path d="M12 8.5l-1.2-1.3a2.2 2.2 0 1 0-3.1 3.1L12 14.8l4.3-4.5a2.2 2.2 0 1 0-3.1-3.1L12 8.5z" fill="currentColor" stroke="none"/><path d="M4 17l4-1 4 4 4-4 4 1"/><path d="M3 21h18"/>',
			'quote'        => '<path d="M7 7h4v4H7zm0 4c0 3-2 5-4 5M17 7h4v4h-4zm0 4c0 3-2 5-4 5" fill="currentColor" stroke="none"/>',
			'play'         => '<polygon points="7 5 19 12 7 19 7 5" fill="currentColor" stroke="none"/>',
			'chevron-right' => '<polyline points="9 6 15 12 9 18"/>',
			'chevron-left'  => '<polyline points="15 6 9 12 15 18"/>',
			'building'      => '<rect x="4" y="3" width="16" height="18" rx="1.5"/><line x1="8" y1="7" x2="10" y2="7"/><line x1="14" y1="7" x2="16" y2="7"/><line x1="8" y1="11" x2="10" y2="11"/><line x1="14" y1="11" x2="16" y2="11"/><line x1="8" y1="15" x2="10" y2="15"/><line x1="14" y1="15" x2="16" y2="15"/>',
			'wifi'          => '<path d="M2 9c5-5 15-5 20 0"/><path d="M5 12c4-3 10-3 14 0"/><path d="M8 15c2-1.5 6-1.5 8 0"/><circle cx="12" cy="18" r="1" fill="currentColor" stroke="none"/>',
			'utensils'      => '<path d="M7 2v10a2 2 0 0 1-2 2H4"/><path d="M11 2v20"/><path d="M5 2v8"/><path d="M9 2v8"/><path d="M17 8a4 4 0 0 1 4 4v3h-4v7"/>',
			'concierge'     => '<circle cx="12" cy="7" r="3"/><path d="M4 21c1.5-4 4.5-6 8-6s6.5 2 8 6"/><line x1="3" y1="21" x2="21" y2="21"/>',
			'calendar'      => '<rect x="3" y="5" width="18" height="16" rx="2"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="8" y1="3" x2="8" y2="7"/><line x1="16" y1="3" x2="16" y2="7"/>',
			'tag'           => '<path d="M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9z"/><circle cx="8" cy="8" r="1.5" fill="currentColor" stroke="none"/>',
			'book-open'     => '<path d="M12 5v16"/><path d="M3 5a14 14 0 0 1 9 2v14a14 14 0 0 0-9-2z"/><path d="M21 5a14 14 0 0 0-9 2v14a14 14 0 0 1 9-2z"/>',
		);

		$path = $paths[ $name ] ?? '';

		echo '<svg ' . $attr . '>' . $path . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

if ( ! function_exists( 'estecapelli_country_code' ) ) {
	/**
	 * Reduce a flag value to a lowercase country code.
	 *
	 * Content authors write flags as emoji (🇬🇧). Windows has no glyphs for the
	 * regional-indicator range, so Chrome and Edge there render the two letters
	 * instead of a flag — which is why the same page looks right on a phone and
	 * wrong on a desktop. Everything that displays a flag therefore goes through
	 * a code first and draws its own SVG.
	 *
	 * Accepts a regional-indicator emoji, a tag-sequence emoji (England,
	 * Scotland), or a plain code already ("GB", "GB-ENG").
	 *
	 * @param string $value Flag emoji or country code.
	 * @return string Lowercase code, or '' when it cannot be read.
	 */
	function estecapelli_country_code( $value ) {
		$value = trim( (string) $value );
		if ( '' === $value ) {
			return '';
		}

		// Already a code: "gb", "gb-eng".
		if ( preg_match( '/^[A-Za-z]{2}(?:-[A-Za-z]{2,3})?$/', $value ) ) {
			return strtolower( $value );
		}

		/*
		 * Decode straight from the UTF-8 bytes rather than through mbstring,
		 * which is not guaranteed to be loaded. Both ranges are fixed-width
		 * 4-byte sequences whose final byte carries the letter:
		 *   U+1F1E6..U+1F1FF (regional indicator A-Z) = F0 9F 87 A6..BF
		 *   U+E0061..U+E007A (tag letter a-z)         = F3 A0 81 A1..BA
		 */
		$letters = '';
		if ( preg_match_all( '/\xF0\x9F\x87([\xA6-\xBF])/', $value, $matches ) ) {
			foreach ( $matches[1] as $byte ) {
				$letters .= chr( ord( $byte ) - 0xA6 + 65 );
			}
		}
		if ( 2 === strlen( $letters ) ) {
			return strtolower( $letters );
		}

		// Tag sequences spell the whole subdivision: "gbeng" → "gb-eng".
		$tags = '';
		if ( preg_match_all( '/\xF3\xA0\x81([\xA1-\xBA])/', $value, $matches ) ) {
			foreach ( $matches[1] as $byte ) {
				$tags .= chr( ord( $byte ) - 0xA1 + 97 );
			}
		}
		if ( 5 === strlen( $tags ) ) {
			return substr( $tags, 0, 2 ) . '-' . substr( $tags, 2 );
		}

		return '';
	}
}

if ( ! function_exists( 'estecapelli_flag_shapes' ) ) {
	/**
	 * Inline flag artwork, drawn in a 24×16 box.
	 *
	 * Deliberately simplified — at 22px wide a flag reads by its colours and
	 * layout, not by the detail of a coat of arms. Only the countries the site
	 * actually names are here; anything else falls back to a code chip.
	 *
	 * @return array<string,string>
	 */
	function estecapelli_flag_shapes() {
		static $shapes = null;
		if ( null !== $shapes ) {
			return $shapes;
		}

		// US stripes: 13 bands over the full height, 7 of them red.
		$us_stripes = '';
		for ( $i = 0; $i < 7; $i++ ) {
			$us_stripes .= sprintf( '<rect y="%.3f" width="24" height="1.231" fill="#B22234"/>', $i * 2.462 );
		}
		// A hint of the star field: 4 rows of 5 dots, offset every other row.
		$us_stars = '';
		for ( $row = 0; $row < 4; $row++ ) {
			for ( $col = 0; $col < 5; $col++ ) {
				$us_stars .= sprintf(
					'<circle cx="%.2f" cy="%.2f" r="0.34" fill="#fff"/>',
					1.1 + $col * 2.05 + ( $row % 2 ? 1.02 : 0 ),
					1.15 + $row * 2.1
				);
			}
		}

		// Venezuela: an arc of white stars across the blue band.
		$ve_stars = '';
		$ve_arc   = array( 0, -0.28, -0.55, -0.28, 0 ); // lift towards the middle.
		foreach ( $ve_arc as $i => $lift ) {
			$ve_stars .= sprintf(
				'<circle cx="%.2f" cy="%.2f" r="0.42" fill="#fff"/>',
				8.4 + $i * 1.8,
				8.6 + $lift
			);
		}

		$shapes = array(
			'us' => '<rect width="24" height="16" fill="#fff"/>' . $us_stripes
				. '<rect width="10.4" height="8.615" fill="#3C3B6E"/>' . $us_stars,

			'gb' => '<rect width="24" height="16" fill="#012169"/>'
				. '<path d="M0 0 24 16M24 0 0 16" stroke="#fff" stroke-width="3.2"/>'
				. '<path d="M0 0 24 16M24 0 0 16" stroke="#C8102E" stroke-width="1.7"/>'
				. '<path d="M12 0v16M0 8h24" stroke="#fff" stroke-width="5.3"/>'
				. '<path d="M12 0v16M0 8h24" stroke="#C8102E" stroke-width="3.2"/>',

			'gb-eng' => '<rect width="24" height="16" fill="#fff"/>'
				. '<path d="M12 0v16M0 8h24" stroke="#CE1124" stroke-width="3.2"/>',

			'gb-sct' => '<rect width="24" height="16" fill="#005EB8"/>'
				. '<path d="M0 0 24 16M24 0 0 16" stroke="#fff" stroke-width="3"/>',

			'ca' => '<rect width="24" height="16" fill="#fff"/>'
				. '<rect width="6" height="16" fill="#D52B1E"/><rect x="18" width="6" height="16" fill="#D52B1E"/>'
				. '<polygon fill="#D52B1E" points="12,2.6 12.8,4.6 14.4,4.2 14,6 15.6,5.6 15.2,7.2 17,7 16,8.4 17.2,9.4 14,10.6 14.6,12.2 12.6,11.9 12.6,13.6 11.4,13.6 11.4,11.9 9.4,12.2 10,10.6 6.8,9.4 8,8.4 7,7 8.8,7.2 8.4,5.6 10,6 9.6,4.2 11.2,4.6"/>',

			'de' => '<rect width="24" height="5.333" fill="#000"/>'
				. '<rect y="5.333" width="24" height="5.334" fill="#DD0000"/>'
				. '<rect y="10.667" width="24" height="5.333" fill="#FFCE00"/>',

			'fr' => '<rect width="8" height="16" fill="#002395"/><rect x="8" width="8" height="16" fill="#fff"/>'
				. '<rect x="16" width="8" height="16" fill="#ED2939"/>',

			'it' => '<rect width="8" height="16" fill="#008C45"/><rect x="8" width="8" height="16" fill="#F4F5F0"/>'
				. '<rect x="16" width="8" height="16" fill="#CD212A"/>',

			'ie' => '<rect width="8" height="16" fill="#169B62"/><rect x="8" width="8" height="16" fill="#fff"/>'
				. '<rect x="16" width="8" height="16" fill="#FF883E"/>',

			'es' => '<rect width="24" height="16" fill="#AA151B"/><rect y="4" width="24" height="8" fill="#F1BF00"/>',

			'pl' => '<rect width="24" height="16" fill="#fff"/><rect y="8" width="24" height="8" fill="#DC143C"/>',

			'ro' => '<rect width="8" height="16" fill="#002B7F"/><rect x="8" width="8" height="16" fill="#FCD116"/>'
				. '<rect x="16" width="8" height="16" fill="#CE1126"/>',

			'pt' => '<rect width="24" height="16" fill="#DA291C"/><rect width="9.6" height="16" fill="#046A38"/>'
				. '<circle cx="9.6" cy="8" r="3.1" fill="#FFE900"/><circle cx="9.6" cy="8" r="2" fill="#fff"/>'
				. '<rect x="8.6" y="6.6" width="2" height="2.8" rx="0.4" fill="#DA291C"/>',

			'tr' => '<rect width="24" height="16" fill="#E30A17"/>'
				. '<circle cx="9.6" cy="8" r="4" fill="#fff"/><circle cx="11.1" cy="8" r="3.2" fill="#E30A17"/>'
				. '<polygon fill="#fff" points="15.4,5.9 16.1,7.8 18.1,7.8 16.5,9 17.1,10.9 15.4,9.8 13.7,10.9 14.3,9 12.7,7.8 14.7,7.8"/>',

			've' => '<rect width="24" height="5.333" fill="#FFCE00"/>'
				. '<rect y="5.333" width="24" height="5.334" fill="#00247D"/>'
				. '<rect y="10.667" width="24" height="5.333" fill="#CF142B"/>' . $ve_stars,
		);

		return $shapes;
	}
}

if ( ! function_exists( 'estecapelli_flag' ) ) {
	/**
	 * Print a country flag that renders identically on every platform.
	 *
	 * @param string $value Flag emoji or country code.
	 * @param array  $args  Optional: 'class' extra classes, 'label' accessible name.
	 */
	function estecapelli_flag( $value, $args = array() ) {
		$code = estecapelli_country_code( $value );
		if ( '' === $code ) {
			return;
		}

		$args   = wp_parse_args( $args, array( 'class' => '', 'label' => '' ) );
		$class  = trim( 'flag ' . $args['class'] );
		$shapes = estecapelli_flag_shapes();

		// No artwork for this country: show the code itself rather than nothing.
		if ( empty( $shapes[ $code ] ) ) {
			printf(
				'<span class="%1$s flag--code"%2$s>%3$s</span>',
				esc_attr( $class ),
				$args['label'] ? sprintf( ' role="img" aria-label="%s"', esc_attr( $args['label'] ) ) : ' aria-hidden="true"',
				esc_html( strtoupper( str_replace( '-', ' ', $code ) ) )
			);
			return;
		}

		printf(
			'<svg class="%1$s" viewBox="0 0 24 16" width="22" height="15" %2$s>%3$s</svg>',
			esc_attr( $class ),
			$args['label'] ? sprintf( 'role="img" aria-label="%s"', esc_attr( $args['label'] ) ) : 'aria-hidden="true" focusable="false"',
			$shapes[ $code ] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static artwork.
		);
	}
}

if ( ! function_exists( 'estecapelli_render_item_icon' ) ) {
	/**
	 * Render an item's icon: an uploaded custom icon wins; otherwise the built-in
	 * icon selected in the (hidden) dropdown / seeded default. Used by the
	 * icon+text repeaters (stats, steps, stepbook, candidate, form points).
	 *
	 * @param array $item Repeater row (expects 'icon' string and/or 'icon_file').
	 * @param array $args Passed through to estecapelli_icon() (width/height/class).
	 */
	function estecapelli_render_item_icon( $item, $args = array() ) {
		$file = is_array( $item ) ? ( $item['icon_file'] ?? null ) : null;

		if ( is_array( $file ) && ! empty( $file['ID'] ) ) {
			$path = get_attached_file( (int) $file['ID'] );
			$prepared = ( $path && is_readable( $path ) ) ? estecapelli_prepare_custom_svg( (string) file_get_contents( $path ) ) : null; // phpcs:ignore
			if ( $prepared ) {
				$w = (int) ( $args['width'] ?? 22 );
				$h = (int) ( $args['height'] ?? 22 );
				printf(
					'<svg class="icon icon--custom %1$s" width="%2$d" height="%3$d" viewBox="%4$s" fill="currentColor" stroke="none" aria-hidden="true" focusable="false">%5$s</svg>',
					esc_attr( $args['class'] ?? '' ),
					$w,
					$h,
					esc_attr( $prepared['viewbox'] ),
					$prepared['inner'] // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				);
				return;
			}
			// Non-SVG (e.g. PNG) upload: fall back to a plain <img>.
			if ( ! empty( $file['url'] ) ) {
				printf(
					'<img class="icon icon--custom %1$s" src="%2$s" alt="" width="%3$d" height="%4$d" style="object-fit:contain" loading="lazy" decoding="async" />',
					esc_attr( $args['class'] ?? '' ),
					esc_url( $file['url'] ),
					(int) ( $args['width'] ?? 22 ),
					(int) ( $args['height'] ?? 22 )
				);
				return;
			}
		}

		$name = is_array( $item ) ? (string) ( $item['icon'] ?? '' ) : (string) $item;
		if ( '' !== $name ) {
			estecapelli_icon( $name, $args );
		}
	}
}

if ( ! function_exists( 'estecapelli_sanitize_icon_svg' ) ) {
	/**
	 * Sanitise pasted SVG markup for use as an icon. Keeps only the inner shape
	 * elements (our wrapper supplies the <svg> tag, viewBox, size and colour) and
	 * strips scripts, event handlers and anything not on the allow-list.
	 *
	 * @param string $svg Raw pasted markup (full <svg> or inner shapes).
	 * @return string Safe inner-SVG markup.
	 */
	function estecapelli_sanitize_icon_svg( $svg ) {
		$svg = (string) $svg;
		// If a whole <svg> was pasted, keep only its inner markup.
		if ( false !== stripos( $svg, '<svg' ) && preg_match( '#<svg[^>]*>(.*?)</svg>#is', $svg, $m ) ) {
			$svg = $m[1];
		}
		$common  = array(
			'fill' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true,
			'stroke-linejoin' => true, 'opacity' => true, 'transform' => true, 'fill-rule' => true, 'clip-rule' => true,
		);
		$allowed = array(
			'path'     => $common + array( 'd' => true ),
			'circle'   => $common + array( 'cx' => true, 'cy' => true, 'r' => true ),
			'ellipse'  => $common + array( 'cx' => true, 'cy' => true, 'rx' => true, 'ry' => true ),
			'rect'     => $common + array( 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true ),
			'line'     => $common + array( 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true ),
			'polyline' => $common + array( 'points' => true ),
			'polygon'  => $common + array( 'points' => true ),
			'g'        => $common,
		);
		return wp_kses( $svg, $allowed );
	}
}

if ( ! function_exists( 'estecapelli_prepare_custom_svg' ) ) {
	/**
	 * Turn raw SVG markup into a safe payload for estecapelli_icon(): the inner
	 * shapes (sanitised) plus the original viewBox, so any icon size/ratio works.
	 *
	 * @param string $raw Raw SVG file contents or pasted markup.
	 * @return array{inner:string,viewbox:string}|null
	 */
	function estecapelli_prepare_custom_svg( $raw ) {
		$raw = (string) $raw;
		if ( function_exists( 'estecapelli_sanitize_svg_markup' ) ) {
			$raw = estecapelli_sanitize_svg_markup( $raw );
		}
		if ( false === stripos( $raw, '<svg' ) ) {
			return null;
		}
		$viewbox = '0 0 24 24';
		if ( preg_match( '/viewBox\s*=\s*["\']([^"\']+)["\']/i', $raw, $m ) ) {
			$viewbox = trim( $m[1] );
		}
		$inner = $raw;
		if ( preg_match( '#<svg[^>]*>(.*)</svg>#is', $raw, $m ) ) {
			$inner = $m[1];
		}
		$inner = estecapelli_sanitize_icon_svg( $inner ); // allow-list the shapes
		if ( '' === trim( $inner ) ) {
			return null;
		}
		return array( 'inner' => trim( $inner ), 'viewbox' => $viewbox );
	}
}

if ( ! function_exists( 'estecapelli_trustpilot_badge' ) ) {
	/**
	 * Trustpilot-style 5-star "Excellent" badge. Inline-rendered; replace with
	 * the real Trustpilot embed when an account is connected.
	 */
	function estecapelli_trustpilot_badge() {
		?>
		<span class="trustpilot" aria-label="<?php esc_attr_e( 'Trustpilot rating: 5 out of 5, Excellent', 'estecapelli' ); ?>">
			<span class="trustpilot__label"><?php esc_html_e( 'Excellent', 'estecapelli' ); ?></span>
			<span class="trustpilot__stars" aria-hidden="true">
				<?php for ( $i = 0; $i < 5; $i++ ) : ?>
					<?php estecapelli_icon( 'star', array( 'width' => 14, 'height' => 14, 'class' => 'trustpilot__star' ) ); ?>
				<?php endfor; ?>
			</span>
			<span class="trustpilot__name">Trustpilot</span>
		</span>
		<?php
	}
}

if ( ! function_exists( 'estecapelli_whatsapp_intro_message' ) ) {
	/**
	 * The opening line every WhatsApp thread from this site arrives with.
	 *
	 * Client-supplied copy, one entry per public language, each naming its own
	 * language root so the inbound thread says which site the visitor came from.
	 *
	 * Deliberately NOT a gettext string: sales routes threads by this exact
	 * wording, so it must arrive verbatim and must not drift through WPML
	 * String Translation. Edit it here or nowhere.
	 *
	 * @param string $language Optional indexed language code; current if empty.
	 * @return string
	 */
	function estecapelli_whatsapp_intro_message( $language = '' ) {
		$language = function_exists( 'estecapelli_indexed_language_code' )
			? estecapelli_indexed_language_code( $language )
			: 'en';

		$messages = array(
			'en' => 'Hello, I am contacting you via https://estecapelli.com/en/ Can you give me more information?',
			'pl' => 'Witam, kontaktuję się przez https://estecapelli.com/pl/ Czy możecie podać mi więcej informacji?',
			'fr' => 'Bonjour, je vous contacte via https://estecapelli.com/fr/ Pouvez-vous me donner plus d\'informations?',
			'it' => 'Ciao, ti sto contattando tramite https://estecapelli.com/it/ Puoi darmi maggiori informazioni?',
			'pt' => 'Olá, estou a entrar em contacto convosco através do https://estecapelli.com/pt/ Pode dar-me mais informações?',
			'ro' => 'Bună ziua, vă contactez prin https://estecapelli.com/ro/ Îmi puteți da mai multe informații?',
			'es' => 'Hola, me pongo en contacto con ustedes a través de https://estecapelli.com/es/ ¿Podrían darme más información?',
			'tr' => 'Merhaba, sizinle https://estecapelli.com/tr/ üzerinden iletişime geçiyorum. Bana daha fazla bilgi verebilir misiniz?',
		);

		return isset( $messages[ $language ] ) ? $messages[ $language ] : $messages['en'];
	}
}

if ( ! function_exists( 'estecapelli_whatsapp_url' ) ) {
	/**
	 * Build a wa.me URL from the configured WhatsApp number.
	 *
	 * @param string|null $message Prefilled text. Omit for the language's
	 *                             standard opening line; pass '' for a bare
	 *                             link (importers bake those, so the line is
	 *                             added at render time in the right language).
	 */
	function estecapelli_whatsapp_url( $message = null ) {
		$number = preg_replace( '/[^0-9]/', '', ESTECAPELLI_WHATSAPP );
		$url    = 'https://wa.me/' . $number;
		if ( null === $message ) {
			$message = estecapelli_whatsapp_intro_message();
		}
		if ( '' !== (string) $message ) {
			$url .= '?text=' . rawurlencode( (string) $message );
		}
		return $url;
	}
}

if ( ! function_exists( 'estecapelli_whatsapp_prefill_url' ) ) {
	/**
	 * Add the language's opening line to a bare WhatsApp link.
	 *
	 * Hero and section CTAs store their WhatsApp URL in ACF, baked bare by the
	 * importers. Filling the message in at render time means every language gets
	 * its own line without a re-import, and a link that already carries text
	 * (the article share button, the photo CTA) is left alone.
	 */
	function estecapelli_whatsapp_prefill_url( $url ) {
		$url = (string) $url;
		if ( ! preg_match( '#^https?://(?:wa\.me|api\.whatsapp\.com)/#i', $url ) ) {
			return $url;
		}
		$url = estecapelli_whatsapp_force_number( $url );
		if ( false !== strpos( $url, 'text=' ) ) {
			return $url;
		}
		$separator = false === strpos( $url, '?' ) ? '?' : '&';
		return $url . $separator . 'text=' . rawurlencode( estecapelli_whatsapp_intro_message() );
	}
}

if ( ! function_exists( 'estecapelli_whatsapp_force_number' ) ) {
	/**
	 * Point every WhatsApp link at ESTECAPELLI_WHATSAPP, whatever number it
	 * was saved with. Business rule: no CTA in any language may reach another
	 * line — an old number lived on in ACF hero buttons on live. Number-less
	 * share links (wa.me/?text=…) are left alone.
	 *
	 * Works on a single URL or a whole HTML document.
	 */
	function estecapelli_whatsapp_force_number( $html ) {
		$number = preg_replace( '/[^0-9]/', '', ESTECAPELLI_WHATSAPP );
		if ( '' === $number ) {
			return $html;
		}
		$html = preg_replace( '#(wa\.me/)(?:%2B|\+)?[0-9]+#i', '${1}' . $number, (string) $html );
		return preg_replace( '#((?:whatsapp\.com|whatsapp:/)/send/?\?(?:[^"\'\s<>]*?(?:&amp;|&))?phone=)(?:%2B|\+)?[0-9]+#i', '${1}' . $number, $html );
	}
}

/**
 * Safety net for WhatsApp links outside ACF (post content, menus, widgets,
 * options): rewrite the finished front-end page so none can carry another
 * number.
 */
add_action( 'template_redirect', 'estecapelli_whatsapp_number_buffer', 0 );
function estecapelli_whatsapp_number_buffer() {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_feed() ) {
		return;
	}
	ob_start( 'estecapelli_whatsapp_force_number' );
}

/** Fill the opening line into ACF-stored WhatsApp links on the front end. */
add_filter( 'acf/format_value/type=url', 'estecapelli_whatsapp_acf_url', 1000 );
function estecapelli_whatsapp_acf_url( $value ) {
	return is_admin() ? $value : estecapelli_whatsapp_prefill_url( $value );
}

add_filter( 'acf/format_value/type=link', 'estecapelli_whatsapp_acf_link', 1000 );
function estecapelli_whatsapp_acf_link( $value ) {
	if ( ! is_admin() && is_array( $value ) && ! empty( $value['url'] ) ) {
		$value['url'] = estecapelli_whatsapp_prefill_url( $value['url'] );
	}
	return $value;
}

if ( ! function_exists( 'estecapelli_youtube_id' ) ) {
	/**
	 * Extract the 11-character YouTube video ID from any common URL form,
	 * or return the input unchanged if it is already a bare ID.
	 *
	 * Accepts: youtube.com/watch?v=ID, youtu.be/ID, youtube.com/embed/ID,
	 * youtube.com/shorts/ID, with or without extra query params — and a
	 * plain ID pasted on its own.
	 *
	 * @param string $input URL or video ID.
	 * @return string The video ID, or '' if none could be found.
	 */
	function estecapelli_youtube_id( $input ) {
		$input = trim( (string) $input );
		if ( '' === $input ) {
			return '';
		}

		// Already a bare ID (no slashes, no dots) — accept as-is.
		if ( preg_match( '/^[A-Za-z0-9_-]{11}$/', $input ) ) {
			return $input;
		}

		if ( preg_match( '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $input, $m ) ) {
			return $m[1];
		}

		return '';
	}
}

if ( ! function_exists( 'estecapelli_footer_contact' ) ) {
	/**
	 * Footer contact block data (location, address, phone, email, social).
	 * ACF override: option 'footer_contact' takes precedence when set.
	 */
	function estecapelli_footer_contact() {
		if ( function_exists( 'get_field' ) ) {
			$acf = get_field( 'footer_contact', 'option' );
			if ( ! empty( $acf ) ) {
				// Force the canonical TikTok/Facebook handles even if a stale URL is saved in ACF.
				$canonical = array(
					'tiktok.com'   => 'https://tiktok.com/@estecapellii',
					'facebook.com' => 'https://www.facebook.com/estecapellii/',
				);
				if ( ! empty( $acf['socials'] ) && is_array( $acf['socials'] ) ) {
					foreach ( $acf['socials'] as &$social ) {
						foreach ( $canonical as $host => $url ) {
							if ( ! empty( $social['url'] ) && false !== stripos( $social['url'], $host ) ) {
								$social['url'] = $url;
							}
						}
					}
					unset( $social );
				}
				return $acf;
			}
		}
		return array(
			'heading'  => __( 'Visit Us', 'estecapelli' ),
			// Street line matches the Google Business Profile word for word (NAP
			// consistency); only the country name is translated.
			'address'  => 'Cevahir AVM Arkası, 19 Mayıs Caddesi, Dr. Hüsnü İsmet Öztürk Sk. Şişli Plaza E Blok, 34360 Şişli/İstanbul, ' . __( 'Türkiye', 'estecapelli' ),
			'phone'    => '+90 541 541 0041',
			'whatsapp' => ESTECAPELLI_WHATSAPP,
			'email'    => 'info@estecapelli.com',
			'socials'  => array(
				array( 'label' => 'Instagram', 'icon' => 'instagram', 'url' => 'https://instagram.com/estecapelli' ),
				array( 'label' => 'Facebook',  'icon' => 'facebook',  'url' => 'https://www.facebook.com/estecapellii/' ),
				array( 'label' => 'YouTube',   'icon' => 'youtube',   'url' => 'https://youtube.com/@estecapelli' ),
				array( 'label' => 'TikTok',    'icon' => 'tiktok',    'url' => 'https://tiktok.com/@estecapellii' ),
			),
		);
	}
}

if ( ! function_exists( 'estecapelli_footer_treatments' ) ) {
	/**
	 * Hair-transplant treatment links shown in the footer column 2.
	 * Curated subset of the full mega-menu list (per user selection).
	 */
	function estecapelli_footer_treatments() {
		if ( function_exists( 'get_field' ) ) {
			$acf = get_field( 'footer_treatments', 'option' );
			if ( ! empty( $acf ) ) {
				foreach ( $acf as &$item ) {
					if ( ! empty( $item['url'] ) ) {
						$item['url'] = estecapelli_localize_theme_url( $item['url'] );
					}
				}
				unset( $item );
				return $acf;
			}
		}
		return array(
			array( 'label' => __( 'Sapphire FUE Hair Transplant', 'estecapelli' ), 'url' => estecapelli_indexed_url( '/en/hair-transplant/sapphire-fue-hair-transplant' ) ),
			array( 'label' => __( 'Exosome FUE Hair Transplant', 'estecapelli' ),  'url' => estecapelli_indexed_url( '/en/hair-transplant/exosome-fue-hair-transplant' ) ),
			array( 'label' => __( 'DHI Hair Transplant', 'estecapelli' ),          'url' => estecapelli_indexed_url( '/en/hair-transplant/dhi-hair-transplant' ) ),
			array( 'label' => __( 'VITA Treatment', 'estecapelli' ),               'url' => estecapelli_indexed_url( '/en/hair-transplant/vita-treatment' ) ),
			array( 'label' => __( 'Female Hair Transplant', 'estecapelli' ),       'url' => estecapelli_indexed_url( '/en/hair-transplant/female-hair-transplant' ) ),
			array( 'label' => __( 'Beard Transplant', 'estecapelli' ),             'url' => estecapelli_indexed_url( '/en/hair-transplant/beard-transplant' ) ),
		);
	}
}

if ( ! function_exists( 'estecapelli_footer_sitemap' ) ) {
	/**
	 * Sitemap-style link group for footer column 3.
	 */
	function estecapelli_footer_sitemap() {
		if ( function_exists( 'get_field' ) ) {
			$acf = get_field( 'footer_sitemap', 'option' );
			if ( ! empty( $acf ) ) {
				foreach ( $acf as &$item ) {
					if ( ! empty( $item['url'] ) ) {
						$item['url'] = estecapelli_localize_theme_url( $item['url'] );
					}
				}
				unset( $item );
				return $acf;
			}
		}
		return array(
			array( 'label' => __( 'Home', 'estecapelli' ),             'url' => estecapelli_indexed_url( '/en' ) ),
			array( 'label' => __( 'About Us', 'estecapelli' ),         'url' => estecapelli_indexed_url( '/en/about-us' ) ),
			array( 'label' => __( 'Our Doctors', 'estecapelli' ),      'url' => estecapelli_indexed_url( '/en/about-us/our-doctors' ) ),
			array( 'label' => __( 'Before & After', 'estecapelli' ),   'url' => estecapelli_indexed_url( '/en/before-after' ) ),
			array( 'label' => __( 'Treatments', 'estecapelli' ),       'url' => estecapelli_indexed_url( '/en/hair-transplant' ) ),
			array( 'label' => __( 'Blog', 'estecapelli' ),             'url' => estecapelli_indexed_url( '/en/blog' ) ),
			array( 'label' => __( 'Contact', 'estecapelli' ),          'url' => estecapelli_indexed_url( '/en/contact' ) ),
		);
	}
}

if ( ! function_exists( 'estecapelli_footer_badges' ) ) {
	/**
	 * Returns paths to certification badge images found in assets/images/badges/.
	 * User drops files into that folder; renderer iterates whatever's present.
	 */
	function estecapelli_footer_badges() {
		$dir = get_template_directory() . '/assets/images/badges';
		$uri = get_template_directory_uri() . '/assets/images/badges';

		if ( ! is_dir( $dir ) ) {
			return array();
		}

		$files = glob( $dir . '/*.{png,jpg,jpeg,webp,svg}', GLOB_BRACE );
		if ( ! $files ) {
			return array();
		}

		sort( $files ); // 01-foo.png, 02-bar.png ... define order via filename prefix
		$badges = array();
		foreach ( $files as $f ) {
			$basename = basename( $f );
			$alt      = ucwords( str_replace( array( '-', '_' ), ' ', pathinfo( $basename, PATHINFO_FILENAME ) ) );
			$alt      = preg_replace( '/^\d+\s+/', '', $alt ); // strip "01 " prefix from alt
			$badges[] = array(
				'src' => $uri . '/' . $basename,
				'alt' => $alt,
			);
		}
		return $badges;
	}
}

if ( ! function_exists( 'estecapelli_megamenu_data' ) ) {
	/**
	 * Hardcoded mega-menu data keyed by parent slug.
	 * Returns null when the key has no mega data (item renders as a simple link).
	 *
	 * Each mega-menu has:
	 *   - columns: an array of columns, each column is an array of items
	 *     each item has: label, url, description, optional badge
	 *   - feature: right-side promo block with image, title, description, CTA
	 */
	function estecapelli_megamenu_data( $key ) {
		$menus = array(
			'hair-transplant' => array(
				'columns' => array(
					array(
						array(
							'label'       => __( 'Sapphire FUE Hair Transplant', 'estecapelli' ),
							'url'         => estecapelli_nav_url( '/en/hair-transplant/sapphire-fue-hair-transplant' ),
							'description' => __( 'A natural and permanent hair transplant technique where follicles are placed via sapphire blades.', 'estecapelli' ),
						),
						array(
							'label'       => __( 'DHI Hair Transplant', 'estecapelli' ),
							'url'         => estecapelli_nav_url( '/en/hair-transplant/dhi-hair-transplant' ),
							'description' => __( 'A modern hair transplantation method performed with a Choi pen that allows precise placement.', 'estecapelli' ),
						),
						array(
							'label'       => __( 'Exosome FUE Hair Transplant', 'estecapelli' ),
							'url'         => estecapelli_nav_url( '/en/hair-transplant/exosome-fue-hair-transplant' ),
							'description' => __( 'Supported by cell-regenerating exosomes, it keeps hair follicles alive for longer-lasting density.', 'estecapelli' ),
							'badge'       => __( 'POPULAR', 'estecapelli' ),
						),
					),
					array(
						array(
							'label'       => __( 'VITA Treatment', 'estecapelli' ),
							'url'         => estecapelli_nav_url( '/en/hair-transplant/vita-treatment' ),
							'description' => __( "Estecapelli's signature method that revitalizes the scalp and strengthens hair.", 'estecapelli' ),
							'badge'       => __( 'POPULAR', 'estecapelli' ),
						),
						array(
							'label'       => __( 'Female Hair Transplant', 'estecapelli' ),
							'url'         => estecapelli_nav_url( '/en/hair-transplant/female-hair-transplant' ),
							'description' => __( 'Special for women, dense and natural-looking hair transplant without shaving.', 'estecapelli' ),
						),
						array(
							'label'       => __( 'Hair Mesotherapy', 'estecapelli' ),
							'url'         => estecapelli_nav_url( '/en/hair-transplant/hair-mesotherapy' ),
							'description' => __( 'A vitamin and mineral injection treatment that revitalizes hair follicles.', 'estecapelli' ),
						),
					),
					array(
						array(
							'label'       => __( 'Beard Transplant', 'estecapelli' ),
							'url'         => estecapelli_nav_url( '/en/hair-transplant/beard-transplant' ),
							'description' => __( 'Natural beard and mustache transplantation for sparse or non-existing growth.', 'estecapelli' ),
						),
						array(
							'label'       => __( 'Eyebrow Transplant', 'estecapelli' ),
							'url'         => estecapelli_nav_url( '/en/hair-transplant/eyebrow-transplant' ),
							'description' => __( 'Eyebrow transplantation that gives a naturally curved and full eyebrow shape.', 'estecapelli' ),
						),
					),
				),
				// Care & technology: part of hair transplant, but not a treatment in itself —
				// rendered below a divider, visually set apart from the treatments above.
				'extra' => array(
					'heading' => __( 'Hair Transplant Care & Technology', 'estecapelli' ),
					'items'   => array(
						array(
							'label'       => __( 'Pre-Hair Transplant Period', 'estecapelli' ),
							'url'         => estecapelli_nav_url( '/en/hair-transplant/pre-hair-transplant-period' ),
							'description' => __( 'The preparation and analysis process before hair transplantation.', 'estecapelli' ),
						),
						array(
							'label'       => __( 'Post-Hair Transplant Period', 'estecapelli' ),
							'url'         => estecapelli_nav_url( '/en/hair-transplant/post-hair-transplant-period' ),
							'description' => __( 'The post-procedure recovery and hair care period.', 'estecapelli' ),
						),
						array(
							'label'       => __( 'TrichoLab', 'estecapelli' ),
							'url'         => estecapelli_nav_url( '/en/hair-transplant/tricholab' ),
							'description' => __( 'Advanced AI-powered hair analysis system that examines the hair and scalp in detail.', 'estecapelli' ),
						),
					),
				),
				'feature' => array(
					'eyebrow'     => __( 'ESTECAPELLI AI', 'estecapelli' ),
					'title'       => __( 'AI Analysis by Estecapelli', 'estecapelli' ),
					'description' => __( 'We have trained an AI to guide every patient to the best next step — get a first, personalised hair-loss assessment in seconds.', 'estecapelli' ),
					'cta_label'   => __( 'Start AI Analysis', 'estecapelli' ),
					'cta_url'     => estecapelli_nav_url( '/en/' ) . '#ai-analysis',
					'video'       => '',
					'image'       => 'hair-analysis/ailogo.webp',
					'caption'     => '',
				),
			),

			'plastic-surgery' => array(
				'columns' => array(
					array(
						array( 'label' => __( 'Rhinoplasty', 'estecapelli' ),               'url' => estecapelli_nav_url( '/en/plastic-surgery/rhinoplasty' ),                                         'description' => __( 'Nose reshaping surgery that refines proportions and function.', 'estecapelli' ) ),
						array( 'label' => __( 'BBL (Brazilian Butt Lift)', 'estecapelli' ), 'url' => estecapelli_nav_url( '/en/plastic-surgery/bbl' ),                                                 'description' => __( 'Natural body contouring with fat transfer to the buttocks.', 'estecapelli' ) ),
						array( 'label' => __( 'Liposuction', 'estecapelli' ),               'url' => estecapelli_nav_url( '/en/plastic-surgery/liposuction' ),                                         'description' => __( 'Removes localized fat deposits to reshape the body.', 'estecapelli' ) ),
					),
					array(
						array( 'label' => __( 'Breast Aesthetics', 'estecapelli' ),         'url' => estecapelli_nav_url( '/en/plastic-surgery/breast-aesthetics-breast-surgery' ),                    'description' => __( 'Augmentation, lift, and reduction tailored to your goals.', 'estecapelli' ) ),
						array( 'label' => __( 'Abdominoplasty (Tummy Tuck)', 'estecapelli' ),'url' => estecapelli_nav_url( '/en/plastic-surgery/abdominoplasty-tummy-tuck' ),                          'description' => __( 'Flattens and tightens the abdomen for a smoother profile.', 'estecapelli' ) ),
						array( 'label' => __( 'Gynecomastia', 'estecapelli' ),              'url' => estecapelli_nav_url( '/en/plastic-surgery/gynecomastia' ),                                        'description' => __( 'Surgical treatment of enlarged male breast tissue.', 'estecapelli' ) ),
					),
					array(
						array( 'label' => __( 'Face & Neck Lift Surgery', 'estecapelli' ),  'url' => estecapelli_nav_url( '/en/plastic-surgery/face-and-neck-lift-surgery' ),                          'description' => __( 'Restores facial contour and reduces visible signs of aging.', 'estecapelli' ) ),
						array( 'label' => __( 'Obesity Surgeries (Bariatric)', 'estecapelli' ),'url' => estecapelli_nav_url( '/en/plastic-surgery/obesity-surgeries-bariatric-surgery-and-gastric-balloon' ), 'description' => __( 'Bariatric surgery and gastric balloon for sustainable weight loss.', 'estecapelli' ) ),
					),
				),
			),

			'dental-treatment' => array(
				'columns' => array(
					array(
						array( 'label' => __( 'Dental Implant', 'estecapelli' ),  'url' => estecapelli_nav_url( '/en/dental-treatment/dental-implant' ),  'description' => __( 'Permanent replacement for missing teeth with titanium roots.', 'estecapelli' ) ),
						array( 'label' => __( 'Hollywood Smile', 'estecapelli' ), 'url' => estecapelli_nav_url( '/en/dental-treatment/hollywood-smile' ), 'description' => __( 'A bespoke makeover that reshapes your smile aesthetic.', 'estecapelli' ) ),
					),
				),
			),

			'about-us' => array(
				'columns' => array(
					array(
						array( 'label' => __( 'About Estecapelli', 'estecapelli' ),'url' => estecapelli_nav_url( '/en/about-us' ),            'description' => __( 'Who we are and what drives our clinic forward.', 'estecapelli' ) ),
						array( 'label' => __( 'Our Doctors', 'estecapelli' ),     'url' => estecapelli_nav_url( '/en/about-us/our-doctors' ), 'description' => __( 'Meet the surgeons leading every procedure.', 'estecapelli' ) ),
					),
					array(
						array( 'label' => __( 'Our Team', 'estecapelli' ),        'url' => estecapelli_nav_url( '/en/about-us/our-team' ),    'description' => __( 'The full medical and patient-care team behind your treatment.', 'estecapelli' ) ),
						// Every language links to the English posting on purpose: the
						// roles are written and answered in English, so sending a French
						// visitor to /fr/… would only promise a translation that is not
						// there. The label is still theirs — see inc/nav-translations.php.
						array( 'label' => __( 'Join Us', 'estecapelli' ),         'url' => estecapelli_indexed_url( '/en/about-us/careers', 'en' ), 'description' => __( 'Open positions at the clinic, and how to apply.', 'estecapelli' ) ),
					),
				),
			),
		);

		return $menus[ $key ] ?? null;
	}
}

if ( ! function_exists( 'estecapelli_render_megamenu' ) ) {
	/**
	 * Render the mega-menu HTML for a given parent key.
	 */
	function estecapelli_render_megamenu( $key ) {
		$data = estecapelli_megamenu_data( $key );
		if ( ! $data ) {
			return;
		}
		?>
		<div class="megamenu<?php echo empty( $data['feature'] ) ? ' megamenu--no-feature' : ''; ?>" role="menu" aria-label="<?php echo esc_attr( $key ); ?>" data-mega-key="<?php echo esc_attr( $key ); ?>">
			<div class="megamenu__inner">
				<div class="megamenu__main">
					<div class="megamenu__cols">
						<?php foreach ( $data['columns'] as $col ) : ?>
							<div class="megamenu__col">
								<?php foreach ( $col as $item ) : ?>
									<a class="megamenu__item" href="<?php echo esc_url( $item['url'] ); ?>" role="menuitem">
										<span class="megamenu__item-head">
											<span class="megamenu__item-label"><?php echo esc_html( $item['label'] ); ?></span>
											<?php if ( ! empty( $item['badge'] ) ) : ?>
												<span class="megamenu__item-badge"><?php echo esc_html( $item['badge'] ); ?></span>
											<?php endif; ?>
										</span>
										<?php if ( ! empty( $item['description'] ) ) : ?>
											<span class="megamenu__item-desc"><?php echo esc_html( $item['description'] ); ?></span>
										<?php endif; ?>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endforeach; ?>
					</div>

					<?php if ( ! empty( $data['extra']['items'] ) ) : $ex = $data['extra']; ?>
						<div class="megamenu__extra">
							<?php if ( ! empty( $ex['heading'] ) ) : ?>
								<span class="megamenu__extra-heading"><?php echo esc_html( $ex['heading'] ); ?></span>
							<?php endif; ?>
							<div class="megamenu__extra-items">
								<?php foreach ( $ex['items'] as $item ) : ?>
									<a class="megamenu__item megamenu__item--care" href="<?php echo esc_url( $item['url'] ); ?>" role="menuitem">
										<span class="megamenu__item-head">
											<span class="megamenu__item-label"><?php echo esc_html( $item['label'] ); ?></span>
											<?php if ( ! empty( $item['badge'] ) ) : ?>
												<span class="megamenu__item-badge"><?php echo esc_html( $item['badge'] ); ?></span>
											<?php endif; ?>
										</span>
										<?php if ( ! empty( $item['description'] ) ) : ?>
											<span class="megamenu__item-desc"><?php echo esc_html( $item['description'] ); ?></span>
										<?php endif; ?>
									</a>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $data['feature'] ) ) : $f = $data['feature']; ?>
					<?php
					$base_dir = get_template_directory() . '/assets/images/';
					$base_uri = get_template_directory_uri() . '/assets/images/';

					$video_url = '';
					if ( ! empty( $f['video'] ) && file_exists( $base_dir . $f['video'] ) ) {
						$video_url = $base_uri . $f['video'];
					}

					$image_url = '';
					if ( ! empty( $f['image'] ) && file_exists( $base_dir . $f['image'] ) ) {
						$image_url = $base_uri . $f['image'];
					}

					$has_media = ( $video_url || $image_url );
					?>
					<div class="megamenu__feature">
						<div class="megamenu__feature-art <?php echo $has_media ? 'megamenu__feature-art--has-media' : ''; ?>" aria-hidden="true">
							<?php if ( $video_url ) : ?>
								<video class="megamenu__feature-media" autoplay muted loop playsinline preload="metadata"<?php echo $image_url ? ' poster="' . esc_url( $image_url ) . '"' : ''; ?>>
									<source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4" />
								</video>
							<?php elseif ( $image_url ) : ?>
								<img class="megamenu__feature-media" src="<?php echo esc_url( $image_url ); ?>" alt="" loading="lazy" />
							<?php endif; ?>
							<?php if ( $has_media && ! empty( $f['caption'] ) ) : ?>
								<span class="megamenu__feature-caption"><?php echo esc_html( $f['caption'] ); ?></span>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $f['eyebrow'] ) ) : ?>
							<span class="megamenu__feature-eyebrow"><?php echo esc_html( $f['eyebrow'] ); ?></span>
						<?php endif; ?>
						<h3 class="megamenu__feature-title"><?php echo esc_html( $f['title'] ); ?></h3>
						<p class="megamenu__feature-desc"><?php echo esc_html( $f['description'] ); ?></p>
						<a class="btn btn-primary btn-sm megamenu__feature-cta" href="<?php echo esc_url( $f['cta_url'] ); ?>">
							<?php echo esc_html( $f['cta_label'] ); ?>
							<?php estecapelli_icon( 'arrow-right', array( 'width' => 14, 'height' => 14 ) ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'estecapelli_primary_menu_fallback' ) ) {
	/**
	 * Fallback nav shown when no menu is assigned to the "primary" location.
	 * Renders top-level items and mega-menus for items keyed in
	 * estecapelli_megamenu_data().
	 */
	function estecapelli_primary_menu_fallback() {
		$items = array(
			array( 'label' => __( 'Hair Transplant', 'estecapelli' ),  'url' => estecapelli_nav_url( '/en/hair-transplant' ),  'mega' => 'hair-transplant' ),
			array( 'label' => __( 'Plastic Surgery', 'estecapelli' ),  'url' => estecapelli_nav_url( '/en/plastic-surgery' ),  'mega' => 'plastic-surgery' ),
			array( 'label' => __( 'Dental Treatment', 'estecapelli' ), 'url' => estecapelli_nav_url( '/en/dental-treatment' ), 'mega' => 'dental-treatment' ),
			array( 'label' => __( 'Before & After', 'estecapelli' ),   'url' => estecapelli_nav_url( '/en/before-after' ) ),
			array( 'label' => __( 'About Us', 'estecapelli' ),         'url' => estecapelli_nav_url( '/en/about-us' ),         'mega' => 'about-us' ),
			array( 'label' => __( 'Blog', 'estecapelli' ),             'url' => estecapelli_nav_url( '/en/blog' ) ),
			array( 'label' => __( 'Contact Us', 'estecapelli' ),       'url' => estecapelli_nav_url( '/en/contact' ) ),
		);
		if ( function_exists( 'estecapelli_is_turkish_request' ) && estecapelli_is_turkish_request() ) {
			$items = array_values(
				array_filter(
					$items,
					static function ( $item ) {
						return ! function_exists( 'estecapelli_tr_revision_is_before_after_url' ) || ! estecapelli_tr_revision_is_before_after_url( $item['url'] );
					}
				)
			);
		}

		echo '<ul class="site-nav__list">';
		foreach ( $items as $item ) {
			$has_mega = ! empty( $item['mega'] ) && estecapelli_megamenu_data( $item['mega'] );

			$badge = ! empty( $item['badge'] )
				? sprintf( '<span class="nav-badge">%s</span>', esc_html( $item['badge'] ) )
				: '';

			$chevron = $has_mega
				? '<svg class="chev" width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="M2 4 L6 8 L10 4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>'
				: '';

			$li_class = $has_mega ? ' class="has-megamenu"' : '';

			printf(
				'<li%1$s><a href="%2$s">%3$s%4$s%5$s</a>',
				$li_class, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				esc_url( $item['url'] ),
				esc_html( $item['label'] ),
				$badge, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				$chevron // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);

			if ( $has_mega ) {
				estecapelli_render_megamenu( $item['mega'] );
			}

			echo '</li>';
		}
		echo '</ul>';
	}
}

if ( ! function_exists( 'estecapelli_acf_overlay' ) ) {
	/**
	 * Overlay ACF values onto built-in defaults without ever losing data.
	 *
	 * - Empty scalars (''/null) keep the default — so an editor only changes what
	 *   they actually fill in.
	 * - Associative arrays are merged recursively (edit one nested field, the rest
	 *   stay default).
	 * - List/repeater arrays replace the default only when the editor added rows;
	 *   an empty repeater keeps the current list.
	 */
	function estecapelli_acf_overlay( $defaults, $acf ) {
		if ( ! is_array( $acf ) ) {
			return $defaults;
		}
		$out = is_array( $defaults ) ? $defaults : array();
		foreach ( $acf as $k => $v ) {
			if ( is_array( $v ) ) {
				$is_list = ( array() === $v ) || ( array_keys( $v ) === range( 0, count( $v ) - 1 ) );
				if ( $is_list ) {
					if ( ! empty( $v ) ) {
						$out[ $k ] = $v;
					}
				} elseif ( isset( $out[ $k ] ) && is_array( $out[ $k ] ) ) {
					$out[ $k ] = estecapelli_acf_overlay( $out[ $k ], $v );
				} elseif ( ! empty( $v ) ) {
					$out[ $k ] = $v;
				}
			} elseif ( '' !== $v && null !== $v ) {
				$out[ $k ] = $v;
			}
		}
		return $out;
	}
}

if ( ! function_exists( 'estecapelli_home_hero' ) ) {
	/**
	 * Homepage hero content. ACF (Homepage Content → Hero) overlays the defaults
	 * per-field; empty fields keep the built-in value.
	 */
	function estecapelli_home_hero() {
		$defaults = estecapelli_home_hero_defaults();
		if ( ! function_exists( 'get_field' ) ) {
			return $defaults;
		}
		return estecapelli_acf_overlay( $defaults, estecapelli_home_field( 'home_hero' ) );
	}
}

if ( ! function_exists( 'estecapelli_home_hero_defaults' ) ) {
	/** Built-in hero content — the base the ACF editor overlays. */
	function estecapelli_home_hero_defaults() {
		return array(
			'eyebrow'    => __( 'EST. 2010 · ISTANBUL, TÜRKİYE', 'estecapelli' ),
			'headline'   => __( 'Aesthetic Excellence, Backed by Medical Trust.', 'estecapelli' ),
			'body'       => __( "From hair restoration to plastic, dental and non-surgical aesthetics — Estecapelli's board-certified doctors deliver hospital-grade care with the precision your transformation deserves.", 'estecapelli' ),
			'rating'     => array(
				'trustpilot_label' => __( 'Excellent', 'estecapelli' ),
				'trustpilot_count' => __( 'on Trustpilot', 'estecapelli' ),
				'google_score'     => '4.9',
				'google_count'     => __( 'Google Reviews', 'estecapelli' ),
			),
			'certs'      => array(
				'image'   => get_template_directory_uri() . '/assets/images/certs.png',
				'alt'     => __( 'Internationally accredited — Ministry of Health, HRSA, NACo, ISO 13485, Certified Medical Travel Agent', 'estecapelli' ),
				'caption' => __( 'Internationally Accredited & Certified', 'estecapelli' ),
			),
			'cta_primary' => array(
				'label' => __( 'Free Consultation', 'estecapelli' ),
				'url'   => home_url( '/en/contact' ),
			),
			'cta_whatsapp' => array(
				'label' => __( 'Chat on WhatsApp', 'estecapelli' ),
				'url'   => estecapelli_whatsapp_url(),
			),
			'doctor'     => array(
				'image'    => get_template_directory_uri() . '/assets/images/doctors/mehmet-hanifi-kutlar.jpg',
				'name'     => __( 'Dr. Mehmet Hanifi Kutlar', 'estecapelli' ),
				'role'     => __( 'Medical Director & Co-Founder', 'estecapelli' ),
				'subline'  => __( '15+ years in aesthetic medicine', 'estecapelli' ),
			),
			'credential' => array(
				'eyebrow' => __( 'ACCREDITED CLINIC', 'estecapelli' ),
				'lines'   => array(
					__( 'Ministry of Health Licensed', 'estecapelli' ),
					__( 'ISO 9001 · TURSAB Certified', 'estecapelli' ),
				),
			),
		);
	}
}

/**
 * Homepage hero, slide 1: the real patient before/after sets it rotates.
 *
 * Shared by template-parts/hero-home.php (markup + rotation data) and
 * header.php (preload of the first photo), so both always name the same file.
 *
 * Each result has 'after' (src), 'srcset' ('' when no WebP copies exist), 'b1',
 * 'b2' and the per-patient framing 'pos' / 'scale' / 'origin'.
 *
 * @return array[]
 */
function estecapelli_hero_results() {
	static $results = null;
	if ( null !== $results ) {
		return $results;
	}
	// Real patient before/after sets for the "experience" slide. Each folder under
	// /assets/images/hero-results/{id}/ holds after.jpeg (the big result) plus
	// b1.jpeg / b2.jpeg (the two "before" angles). The slide auto-rotates through
	// these every few seconds (see initHeroResults in main.js).
	$result_ids  = array( 2, 4, 5, 8, 10, 12 );
	$result_base = get_template_directory_uri() . '/assets/images/hero-results/';
	// Per-patient framing for the big "after" shot (the photos have different
	// orientations and the face sits at a different height in each). The box is a
	// 3/4 portrait crop, so `pos` (object-position) only has room to slide the
	// crop along the axis where the photo overspills the box: a wide (landscape)
	// shot slides horizontally, a tall one vertically.
	$result_pos  = array(
		2  => '50% 30%',
		4  => '50% 12%',
		5  => '58% 30%', // 16:9 shot — bias the horizontal crop so the face sits left of centre
		8  => '50% 50%',
		10 => '50% 35%',
		12 => '50% 30%',
	);
	// Some photos are already ~3/4, so object-position alone can't recentre them —
	// a gentle zoom crops the empty margins and gives the framing room to move.
	// 'origin' is the scale pivot: a pivot ABOVE the face pushes the face DOWN, a
	// pivot to its LEFT pushes it RIGHT.
	$result_zoom = array(
		8  => array( 'scale' => 1.28, 'origin' => '28% 8%' ), // pull the head down + right to centre it
	);
	// Responsive WebP copies made by tools/optimize-hero-images.js. Each one is
	// used only when its file exists, so a newly added patient still works (as
	// JPEG) until the script is re-run.
	$result_dir  = get_template_directory() . '/assets/images/hero-results/';
	$results     = array();
	foreach ( $result_ids as $rid ) {
		$srcset = '';
		if ( file_exists( $result_dir . $rid . '/after-480.webp' ) && file_exists( $result_dir . $rid . '/after-920.webp' ) ) {
			$srcset = $result_base . $rid . '/after-480.webp 480w, ' . $result_base . $rid . '/after-920.webp 920w';
		}
		$results[] = array(
			'after'  => $srcset ? $result_base . $rid . '/after-920.webp' : $result_base . $rid . '/after.jpeg',
			'srcset' => $srcset,
			'b1'     => $result_base . $rid . ( file_exists( $result_dir . $rid . '/b1.webp' ) ? '/b1.webp' : '/b1.jpeg' ),
			'b2'     => $result_base . $rid . ( file_exists( $result_dir . $rid . '/b2.webp' ) ? '/b2.webp' : '/b2.jpeg' ),
			'pos'    => isset( $result_pos[ $rid ] ) ? $result_pos[ $rid ] : '50% 25%',
			'scale'  => isset( $result_zoom[ $rid ]['scale'] )  ? (float) $result_zoom[ $rid ]['scale'] : 1.0,
			'origin' => isset( $result_zoom[ $rid ]['origin'] ) ? $result_zoom[ $rid ]['origin'] : '50% 50%',
		);
	}

	return $results;
}

/**
 * Small preview for the hero carousel's prev/next arrows: the image's
 * "-thumb.webp" sibling made by tools/optimize-hero-images.js, when it exists.
 * The arrow box is ~80x100, so the full slide image (up to 280 KB) is waste.
 *
 * @param string $url A theme image URL.
 * @return string
 */
function estecapelli_hero_thumb( $url ) {
	$base = get_template_directory_uri();
	if ( '' === (string) $url || 0 !== strpos( $url, $base ) ) {
		return (string) $url;
	}
	$thumb = preg_replace( '/.(webp|jpe?g|png)$/i', '-thumb.webp', $url );
	if ( $thumb !== $url && file_exists( get_template_directory() . substr( $thumb, strlen( $base ) ) ) ) {
		return $thumb;
	}
	return $url;
}

/**
 * The 'sizes' attribute for the hero "after" photo: its box is capped at 460px
 * (.hero-exp__media) and spans the screen width minus padding on small phones.
 */
function estecapelli_hero_result_sizes() {
	return '(max-width: 520px) 90vw, 460px';
}

if ( ! function_exists( 'estecapelli_signature_split' ) ) {
	/**
	 * Interactive diagonal split-hero for the two in-house, trademarked
	 * techniques. Returns a fixed intro plus two panels (VITA on the right,
	 * Exosome on the left) — each panel expands over the other on click.
	 *
	 * ACF override: option 'signature_split' returns the full payload below.
	 */
	function estecapelli_signature_split() {
		$defaults = estecapelli_signature_split_defaults();
		$payload  = $defaults;
		if ( function_exists( 'get_field' ) ) {
			$payload = estecapelli_acf_overlay( $defaults, estecapelli_home_field( 'signature_split' ) );
		}
		// The option is shared by WPML, so force both signature panels to the
		// active language after the ACF overlay has supplied its values.
		if ( function_exists( 'estecapelli_vita_video_id' ) && isset( $payload['panels']['vita'] ) ) {
			$payload['panels']['vita']['video'] = estecapelli_vita_video_id();
		}
		if ( function_exists( 'estecapelli_exosome_video_id' ) && isset( $payload['panels']['exosome'] ) ) {
			$payload['panels']['exosome']['video'] = estecapelli_exosome_video_id();
		}

		return function_exists( 'estecapelli_localize_home_hero_payload' )
			? estecapelli_localize_home_hero_payload( $payload )
			: $payload;
	}
}

if ( ! function_exists( 'estecapelli_signature_split_defaults' ) ) {
	/** Built-in Exosome/VITA split content — the base the ACF editor overlays. */
	function estecapelli_signature_split_defaults() {
		$cta = home_url( '/en/contact' );
		$img = get_template_directory_uri() . '/assets/images/techniques/';

		return array(
			'intro' => array(
				'eyebrow'  => __( 'OUR SIGNATURE METHODS', 'estecapelli' ),
				'headline' => __( 'Two techniques. Registered to our name.', 'estecapelli' ),
				'body'     => __( 'Two exclusive, trademarked protocols — developed in-house.', 'estecapelli' ),
				'hint'     => __( 'Select a method to play', 'estecapelli' ),
			),
			// Order in the array is render order; CSS places exosome left, vita right.
			// 'video' is a YouTube ID; collapsed panels show 'cover', open ones play it.
			'panels' => array(
				'vita' => array(
					'key'       => 'vita',
					'name'      => __( 'VITA', 'estecapelli' ),
					'trademark' => '®',
					'tag'       => __( 'Treatment', 'estecapelli' ),
					'cover'     => $img . 'vita-cover.webp',
					'video'     => '8C9DLaNJynU',
					'cta'       => array(
						'label' => __( 'Explore VITA®', 'estecapelli' ),
						'url'   => $cta,
					),
				),
				'exosome' => array(
					'key'       => 'exosome',
					'name'      => __( 'Exosome', 'estecapelli' ),
					'trademark' => '®',
					'tag'       => __( 'Treatment', 'estecapelli' ),
					'cover'     => $img . 'exosome-cover.webp',
					'video'     => '6_OK4rQ9cxE',
					'cta'       => array(
						'label' => __( 'Explore Exosome®', 'estecapelli' ),
						'url'   => $cta,
					),
				),
			),
		);
	}
}

if ( ! function_exists( 'estecapelli_hero_slides' ) ) {
	/**
	 * Extra hero slides (2 and 3) for the 3-slide hero carousel. Slide 1 is the
	 * Exosome/VITA split (estecapelli_signature_split). All content is
	 * placeholder-friendly and ACF-overridable via option 'hero_slides'.
	 */
	function estecapelli_hero_slides() {
		$defaults = estecapelli_hero_slides_defaults();
		$payload  = $defaults;
		if ( function_exists( 'get_field' ) ) {
			$payload = estecapelli_acf_overlay( $defaults, estecapelli_home_field( 'hero_slides' ) );
		}

		return function_exists( 'estecapelli_localize_home_hero_payload' )
			? estecapelli_localize_home_hero_payload( $payload )
			: $payload;
	}
}

if ( ! function_exists( 'estecapelli_hero_slides_defaults' ) ) {
	/** Built-in hero slides 2 & 3 content — the base the ACF editor overlays. */
	function estecapelli_hero_slides_defaults() {
		$img      = get_template_directory_uri() . '/assets/images/';
		$contact  = home_url( '/en/contact' );
		$whatsapp = function_exists( 'estecapelli_whatsapp_url' ) ? estecapelli_whatsapp_url() : $contact;

		return array(
			// Slide 2 — "most experienced expert" (Bosley-style).
			'expert' => array(
				'eyebrow'  => __( 'EST. 2010 · ISTANBUL', 'estecapelli' ),
				'headline' => __( 'One of the World’s Most Experienced Hair Restoration Teams', 'estecapelli' ),
				'body'     => __( 'Join the thousands who have come to Estecapelli to regain their confidence.', 'estecapelli' ),
				'cta'      => array( 'label' => __( 'Schedule a Free Consultation', 'estecapelli' ), 'url' => $contact ),
				'photo'    => $img . 'doctors/mehmet-hanifi-kutlar.jpg',
				'badge'    => array(
					'value' => __( 'Over 50,000+', 'estecapelli' ),
					'label' => __( '5-Star Results', 'estecapelli' ),
				),
				'caption'  => __( 'Actual Estecapelli patient. Individual results may vary.', 'estecapelli' ),
				'patient'  => __( 'Devin H.', 'estecapelli' ),
				'before'   => $img . 'techniques/exosome-cover.webp',
				'after'    => $img . 'techniques/vita-cover.webp',
				'years'    => array( 'from' => '2010', 'to' => '2025', 'label' => __( 'FIFTEEN YEARS', 'estecapelli' ) ),
			),

			// Slide 3 — women's hair transplant, with an auto-playing intro video.
			'women' => array(
				'eyebrow'  => __( 'FOR WOMEN · DISCREET & NATURAL', 'estecapelli' ),
				'headline' => __( 'Women’s Hair Transplant in Istanbul', 'estecapelli' ),
				'body'     => __( 'Thinning along the parting, a receding hairline or overall loss of density affects women too. Our female-focused approach restores fullness with unshaven techniques, complete privacy and natural, permanent results.', 'estecapelli' ),
				'points'   => array(
					__( 'Unshaven, discreet techniques', 'estecapelli' ),
					__( 'Natural hairline & density design', 'estecapelli' ),
					__( 'Female patient privacy at every step', 'estecapelli' ),
				),
				'cta'      => array( 'label' => __( 'Free Consultation', 'estecapelli' ), 'url' => $contact ),
				'video'    => 'eT6ep9dk4BM', // Women's hair transplant intro (YouTube ID)
			),
		);
	}
}

if ( ! function_exists( 'estecapelli_trust_stats' ) ) {
	/**
	 * Quiet trust-stats strip rendered below the hero.
	 * Intentionally minimal: 4 metrics inline, no icons, no cards.
	 * ACF override: option 'trust_stats' returns an array of {value,label}.
	 */
	function estecapelli_trust_stats() {
		$defaults = estecapelli_trust_stats_defaults();
		if ( ! function_exists( 'get_field' ) ) {
			return $defaults;
		}
		$acf = estecapelli_home_field( 'trust_stats' );
		return ( ! empty( $acf ) && is_array( $acf ) ) ? $acf : $defaults;
	}
}

if ( ! function_exists( 'estecapelli_trust_stats_defaults' ) ) {
	/** Built-in trust-stats — the base the ACF editor overlays. */
	function estecapelli_trust_stats_defaults() {
		return array(
			array( 'icon' => 'calendar', 'value' => '15+',                           'label' => __( 'Years of Experience', 'estecapelli' ) ),
			array( 'icon' => 'hair',     'value' => '+' . ESTECAPELLI_PATIENT_COUNT,  'label' => __( 'Happy Patients', 'estecapelli' ) ),
			array( 'icon' => 'globe',    'value' => '+' . ESTECAPELLI_COUNTRY_COUNT,  'label' => __( 'Countries Served', 'estecapelli' ) ),
			array( 'icon' => 'headset',  'value' => '24/7',                           'label' => __( 'Support Team', 'estecapelli' ) ),
		);
	}
}

if ( ! function_exists( 'estecapelli_home_services_from_treatments' ) ) {
	/**
	 * Build the homepage services payload from real `treatment` posts.
	 *
	 * Tabs are the `treatment_category` terms (ordered by a known field-of-care
	 * sequence); each card is a treatment in that category, with its cover =
	 * featured image, title = post title, description = excerpt and link =
	 * permalink. Returns an empty array when no treatments are published yet,
	 * so the caller can fall back to the curated defaults.
	 */
	function estecapelli_home_services_from_treatments() {
		if ( ! post_type_exists( 'treatment' ) || ! taxonomy_exists( 'treatment_category' ) ) {
			return array();
		}

		// Icons aren't stored on terms — map the known category slugs.
		$icons = array(
			'hair-transplant'   => 'hair',
			'plastic-surgery'   => 'sparkles',
			'dental-treatment'  => 'tooth',
			'medical-treatment' => 'medical-plus',
		);
		// Preferred tab order; unknown categories fall in after these.
		$order   = array( 'hair-transplant', 'plastic-surgery', 'dental-treatment', 'medical-treatment' );
		// Show more than the 4 visible at once; the rest page in via the carousel.
		$per_tab = 12;

		$terms = get_terms( array(
			'taxonomy'   => 'treatment_category',
			'hide_empty' => true,
		) );
		if ( empty( $terms ) || is_wp_error( $terms ) ) {
			return array();
		}

		// Order by each term's English source slug so translated categories keep
		// the same field-of-care sequence as the English homepage.
		usort( $terms, function ( $a, $b ) use ( $order ) {
			$ia = array_search( estecapelli_wpml_source_term_slug( $a ), $order, true );
			$ib = array_search( estecapelli_wpml_source_term_slug( $b ), $order, true );
			$ia = ( false === $ia ) ? PHP_INT_MAX : $ia;
			$ib = ( false === $ib ) ? PHP_INT_MAX : $ib;
			return $ia <=> $ib;
		} );

		$categories = array();

		foreach ( $terms as $term ) {
			$query = new WP_Query( array(
				'post_type'           => 'treatment',
				'post_status'         => 'publish',
				'posts_per_page'      => $per_tab,
				'orderby'             => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'tax_query'           => array(
					array(
						'taxonomy'         => 'treatment_category',
						'field'            => 'term_id',
						'terms'            => $term->term_id,
						'include_children' => false,
					),
				),
			) );

			if ( ! $query->have_posts() ) {
				continue;
			}

			// Apply the fixed hair-transplant display order (others keep query
			// order). Rank on the English source slug so translated treatments
			// sort identically to the English homepage.
			$posts = $query->posts;
			if ( function_exists( 'estecapelli_treatment_order_rank' ) ) {
				usort(
					$posts,
					function ( $a, $b ) {
						$ra = estecapelli_treatment_order_rank( estecapelli_wpml_source_post_slug( $a ) );
						$rb = estecapelli_treatment_order_rank( estecapelli_wpml_source_post_slug( $b ) );
						return ( $ra !== $rb ) ? $ra - $rb : 0;
					}
				);
			}

			$items = array();
			foreach ( $posts as $post ) {
				$items[] = array(
					'tag'         => $term->name,
					'title'       => get_the_title( $post ),
					'description' => wp_trim_words( get_the_excerpt( $post ), 16, '…' ),
					'image'       => (string) get_the_post_thumbnail_url( $post, 'large' ),
					'url'         => get_permalink( $post ),
					// Optional editorial flag (POPULAR / SIGNATURE …) via post meta.
					'badge'       => (string) get_post_meta( $post->ID, '_home_card_badge', true ),
				);
			}

			// English source slug drives the icon (SVG file + fallback glyph) so
			// every translated category shows the same icon as the English tab.
			$source_slug  = estecapelli_wpml_source_term_slug( $term );
			$categories[] = array(
				'key'      => $term->slug,
				'icon_key' => $source_slug,
				'icon'     => $icons[ $source_slug ] ?? 'medical-plus',
				'label'    => $term->name,
				'items'    => $items,
			);
		}
		wp_reset_postdata();

		if ( empty( $categories ) ) {
			return array();
		}

		return array(
			'eyebrow'    => __( 'What We Treat', 'estecapelli' ),
			'headline'   => __( 'Pick a field. See our signature treatments.', 'estecapelli' ),
			'lead'       => __( 'Switch between tabs to explore the methods we are best known for in each field of care.', 'estecapelli' ),
			'categories' => $categories,
		);
	}
}

if ( ! function_exists( 'estecapelli_home_services' ) ) {
	/**
	 * Tabbed featured-services block for the homepage.
	 *
	 * Source of truth, in order: an ACF option override, then the real
	 * `treatment` posts (covers + cards read from the service section), then a
	 * curated hardcoded fallback so the block always renders something.
	 */
	function estecapelli_home_services() {
		if ( function_exists( 'get_field' ) ) {
			$acf = estecapelli_home_field( 'home_services' );
			if ( ! empty( $acf ) ) {
				return $acf;
			}
		}

		$from_cpt = estecapelli_home_services_from_treatments();
		if ( ! empty( $from_cpt['categories'] ) ) {
			return $from_cpt;
		}

		$img = get_template_directory_uri() . '/assets/images/services/';

		$hair_tag    = __( 'Hair Transplant', 'estecapelli' );
		$plastic_tag = __( 'Plastic Surgery', 'estecapelli' );
		$dental_tag  = __( 'Dental Treatment', 'estecapelli' );
		$medical_tag = __( 'Medical Treatment', 'estecapelli' );

		return array(
			'eyebrow'    => __( 'What We Treat', 'estecapelli' ),
			'headline'   => __( 'Pick a field. See our signature treatments.', 'estecapelli' ),
			'lead'       => __( 'Switch between tabs to explore the methods we are best known for in each field of care.', 'estecapelli' ),
			'categories' => array(
				array(
					'key'   => 'hair-transplant',
					'icon'  => 'hair',
					'label' => $hair_tag,
					'items' => array(
						array(
							'tag'         => $hair_tag,
							'title'       => __( 'Micro Sapphire FUE', 'estecapelli' ),
							'description' => __( 'Sapphire-blade precision for natural density and faster healing.', 'estecapelli' ),
							'image'       => $img . 'sapphire-fue.jpg',
							'url'         => home_url( '/en/hair-transplant/sapphire-fue-hair-transplant' ),
						),
						array(
							'tag'         => $hair_tag,
							'title'       => __( 'DHI', 'estecapelli' ),
							'description' => __( 'Choi-pen implantation for precise angle and direction control.', 'estecapelli' ),
							'image'       => $img . 'dhi.jpg',
							'url'         => home_url( '/en/hair-transplant/dhi-hair-transplant' ),
						),
						array(
							'tag'         => $hair_tag,
							'title'       => __( 'Exosome Treatment', 'estecapelli' ),
							'description' => __( 'Cell-regenerating exosomes that keep follicles alive longer.', 'estecapelli' ),
							'image'       => $img . 'exosome.jpg',
							'url'         => home_url( '/en/hair-transplant/exosome-fue-hair-transplant' ),
							'badge'       => __( 'POPULAR', 'estecapelli' ),
						),
						array(
							'tag'         => $hair_tag,
							'title'       => __( 'VITA Treatment', 'estecapelli' ),
							'description' => __( "Estecapelli's signature protocol that revitalises scalp & strands.", 'estecapelli' ),
							'image'       => $img . 'vita.jpg',
							'url'         => home_url( '/en/hair-transplant/vita-treatment' ),
							'badge'       => __( 'SIGNATURE', 'estecapelli' ),
						),
					),
				),
				array(
					'key'   => 'plastic-surgery',
					'icon'  => 'sparkles',
					'label' => $plastic_tag,
					'items' => array(
						array(
							'tag'         => $plastic_tag,
							'title'       => __( 'Rhinoplasty', 'estecapelli' ),
							'description' => __( 'Nose reshaping that refines proportions and function.', 'estecapelli' ),
							'url'         => home_url( '/en/plastic-surgery/rhinoplasty' ),
						),
						array(
							'tag'         => $plastic_tag,
							'title'       => __( 'BBL', 'estecapelli' ),
							'description' => __( 'Brazilian Butt Lift — natural contouring with fat transfer.', 'estecapelli' ),
							'url'         => home_url( '/en/plastic-surgery/bbl' ),
							'badge'       => __( 'POPULAR', 'estecapelli' ),
						),
						array(
							'tag'         => $plastic_tag,
							'title'       => __( 'Facelift', 'estecapelli' ),
							'description' => __( 'Restores facial contour and reduces visible signs of aging.', 'estecapelli' ),
							'url'         => home_url( '/en/plastic-surgery/face-and-neck-lift-surgery' ),
						),
						array(
							'tag'         => $plastic_tag,
							'title'       => __( 'Breast Aesthetics', 'estecapelli' ),
							'description' => __( 'Augmentation, lift and reduction tailored to your goals.', 'estecapelli' ),
							'url'         => home_url( '/en/plastic-surgery/breast-aesthetics-breast-surgery' ),
						),
					),
				),
				array(
					'key'   => 'dental-treatment',
					'icon'  => 'tooth',
					'label' => $dental_tag,
					'items' => array(
						array(
							'tag'         => $dental_tag,
							'title'       => __( 'Dental Implants', 'estecapelli' ),
							'description' => __( 'Permanent replacement for missing teeth with titanium roots.', 'estecapelli' ),
							'url'         => home_url( '/en/dental-treatment/dental-implant' ),
							'badge'       => __( 'POPULAR', 'estecapelli' ),
						),
						array(
							'tag'         => $dental_tag,
							'title'       => __( 'Smile Design', 'estecapelli' ),
							'description' => __( 'A bespoke makeover that reshapes your entire smile.', 'estecapelli' ),
							'url'         => home_url( '/en/dental-treatment/hollywood-smile' ),
						),
						array(
							'tag'         => $dental_tag,
							'title'       => __( 'Veneers', 'estecapelli' ),
							'description' => __( 'Thin porcelain shells for a flawless front-of-tooth finish.', 'estecapelli' ),
							'url'         => home_url( '/en/dental-treatment' ),
						),
						array(
							'tag'         => $dental_tag,
							'title'       => __( 'Teeth Whitening', 'estecapelli' ),
							'description' => __( 'Professional bleaching for noticeably brighter teeth.', 'estecapelli' ),
							'url'         => home_url( '/en/dental-treatment' ),
						),
					),
				),
				array(
					'key'   => 'medical-treatment',
					'icon'  => 'medical-plus',
					'label' => $medical_tag,
					'items' => array(
						array(
							'tag'         => $medical_tag,
							'title'       => __( 'Botox', 'estecapelli' ),
							'description' => __( 'Smooths expression lines for a refreshed, rested look.', 'estecapelli' ),
							'url'         => home_url( '/en/contact' ),
							'badge'       => __( 'POPULAR', 'estecapelli' ),
						),
						array(
							'tag'         => $medical_tag,
							'title'       => __( 'Dermal Fillers', 'estecapelli' ),
							'description' => __( 'Restores volume to cheeks, jawline and under-eye areas.', 'estecapelli' ),
							'url'         => home_url( '/en/contact' ),
						),
						array(
							'tag'         => $medical_tag,
							'title'       => __( 'PRP Treatment', 'estecapelli' ),
							'description' => __( 'Platelet-rich plasma therapy for skin and hair regeneration.', 'estecapelli' ),
							'url'         => home_url( '/en/contact' ),
							'badge'       => __( 'POPULAR', 'estecapelli' ),
						),
						array(
							'tag'         => $medical_tag,
							'title'       => __( 'Skin Rejuvenation', 'estecapelli' ),
							'description' => __( 'Non-surgical protocols for firmer, brighter, healthier skin.', 'estecapelli' ),
							'url'         => home_url( '/en/contact' ),
						),
					),
				),
			),
		);
	}
}

if ( ! function_exists( 'estecapelli_why_choose' ) ) {
	/**
	 * Homepage "Why Choose Estecapelli" — comparison verdict board.
	 *
	 * Returns a single payload the renderer iterates; can be overridden via
	 * ACF option 'home_why_choose' without touching the template.
	 */
	function estecapelli_why_choose() {
		$defaults = estecapelli_why_choose_defaults();
		if ( ! function_exists( 'get_field' ) ) {
			return $defaults;
		}
		return estecapelli_acf_overlay( $defaults, estecapelli_home_field( 'home_why_choose' ) );
	}
}

if ( ! function_exists( 'estecapelli_why_choose_defaults' ) ) {
	/** Built-in "Why Choose" content — the base the ACF editor overlays. */
	function estecapelli_why_choose_defaults() {
		return array(
			'eyebrow'  => __( 'The Comparison', 'estecapelli' ),
			'headline' => __( 'Global standards, Turkish expertise.', 'estecapelli' ),
			'lead'     => __( 'See how our comprehensive approach and advanced techniques set us apart from other clinics.', 'estecapelli' ),

			'intro'    => array(
				'title'   => __( 'Built for patients who refuse to compromise.', 'estecapelli' ),
				'body'    => __( 'At Estecapelli, we go beyond expectations to deliver personalised, high-quality care backed by years of experience and international standards. Our expert team combines innovative methods with a patient-first approach to deliver results that look natural and feel confident.', 'estecapelli' ),
				'caption' => __( 'Experience the Estecapelli difference — advanced techniques, patient-focused care.', 'estecapelli' ),
				'cta'     => array(
					'label' => __( 'Get a Free Consultation', 'estecapelli' ),
					'url'   => home_url( '/en/contact' ),
				),
			),

			'us_label'   => __( 'Estecapelli', 'estecapelli' ),
			'them_label' => __( 'Other Clinics', 'estecapelli' ),
			'us_tag'     => __( 'Premium Care', 'estecapelli' ),
			'them_tag'   => __( 'Standard Care', 'estecapelli' ),

			'features'   => array(
				array(
					'icon'  => 'bed',
					'label' => __( '5-Star Hotel Accommodation', 'estecapelli' ),
					'us'    => true,
					'them'  => true,
				),
				array(
					'icon'  => 'car',
					'label' => __( 'VIP Transfer Service', 'estecapelli' ),
					'us'    => true,
					'them'  => true,
				),
				array(
					'icon'  => 'languages',
					'label' => __( 'Personal Translator', 'estecapelli' ),
					'us'    => true,
					'them'  => true,
				),
				array(
					'icon'  => 'sparkles',
					'label' => __( 'Latest Technology Implementation', 'estecapelli' ),
					'us'    => true,
					'them'  => false,
				),
				array(
					'icon'  => 'target',
					'label' => __( 'Success-Oriented Treatment Planning', 'estecapelli' ),
					'us'    => true,
					'them'  => false,
				),
				array(
					'icon'  => 'atom',
					'label' => __( 'Innovative Techniques (Exosome, FUE, DHI, VITA)', 'estecapelli' ),
					'us'    => true,
					'them'  => false,
				),
				array(
					'icon'  => 'dna',
					'label' => __( 'Regenerative Stem Cell Therapy', 'estecapelli' ),
					'us'    => true,
					'them'  => false,
				),
				array(
					'icon'  => 'headset',
					'label' => __( 'Dedicated Post-Op Follow-Up Team', 'estecapelli' ),
					'us'    => true,
					'them'  => true,
				),
				array(
					'icon'  => 'shield-check',
					'label' => __( 'Pain-Free Anaesthesia', 'estecapelli' ),
					'us'    => true,
					'them'  => false,
				),
			),

			'footnote'   => __( 'Nine details where every choice matters.', 'estecapelli' ),
		);
	}
}

if ( ! function_exists( 'estecapelli_signature_methods' ) ) {
	/**
	 * Homepage "Signature Methods" — three flip cards that auto-rotate.
	 *
	 * Front: photo + eyebrow + title + tease.
	 * Back:  stat + body + two CTAs.
	 *
	 * ACF override: option 'home_signature_methods' returns the full payload.
	 */
	function estecapelli_signature_methods() {
		$defaults = estecapelli_signature_methods_defaults();
		if ( ! function_exists( 'get_field' ) ) {
			return $defaults;
		}
		return estecapelli_acf_overlay( $defaults, estecapelli_home_field( 'home_signature_methods' ) );
	}
}

if ( ! function_exists( 'estecapelli_signature_methods_defaults' ) ) {
	/** Built-in "Signature Methods" content — the base the ACF editor overlays. */
	function estecapelli_signature_methods_defaults() {
		$img = get_template_directory_uri() . '/assets/images/expertise/';

		return array(
			'eyebrow'  => __( 'Our Expertise', 'estecapelli' ),
			'headline' => __( 'Three methods that shape every treatment.', 'estecapelli' ),
			'lead'     => __( 'Two are exclusively ours. One sets the standard for personalised planning. All three power the results our patients trust us for.', 'estecapelli' ),

			'cta_secondary' => array(
				'label' => __( 'Schedule a Free Consultation', 'estecapelli' ),
				'url'   => home_url( '/en/contact' ),
			),

			'cards' => array(
				array(
					'key'        => 'exosome',
					'eyebrow'    => __( 'Patented · Estecapelli Exclusive', 'estecapelli' ),
					'title'      => __( 'Exosome FUE', 'estecapelli' ),
					'subtitle'   => __( 'Premium Hair Transplant Method', 'estecapelli' ),
					'tease'      => __( 'Mesenchymal stem-cell support that keeps follicles alive longer.', 'estecapelli' ),
					'image'      => $img . 'exosome.png',
					'icon'       => 'atom',
					'stat'       => '98%',
					'stat_label' => __( 'Follicle survival over 72 hours', 'estecapelli' ),
					'body'       => __( 'Our patented Exosome Treatment is derived from mesenchymal stem cells found in the umbilical cord — designed to lift hair-follicle survival to 98% over 72 hours, with faster recovery, stronger growth, and naturally lasting results.', 'estecapelli' ),
					'cta'        => array(
						'label' => __( 'Learn about Exosome FUE', 'estecapelli' ),
						'url'   => home_url( '/en/hair-transplant/exosome-fue-hair-transplant' ),
					),
				),
				array(
					'key'        => 'tricholab',
					'eyebrow'    => __( 'AI-Powered Diagnosis', 'estecapelli' ),
					'title'      => __( 'TrichoLab', 'estecapelli' ),
					'subtitle'   => __( 'Millimetric Hair & Scalp Analysis', 'estecapelli' ),
					'tease'      => __( 'AI maps your scalp before a single graft is planned.', 'estecapelli' ),
					'image'      => $img . 'tricholab.webp',
					'icon'       => 'target',
					'stat'       => __( 'Millimetric', 'estecapelli' ),
					'stat_label' => __( 'Precision per scalp scan', 'estecapelli' ),
					'body'       => __( 'TrichoLab examines your hair and scalp with millimetric accuracy — measuring follicle density, thickness, donor capacity, and loss patterns — so every graft is planned for your unique anatomy and the result feels naturally yours.', 'estecapelli' ),
					'cta'        => array(
						'label' => __( 'Learn more about TrichoLab', 'estecapelli' ),
						'url'   => home_url( '/en/hair-transplant/tricholab' ),
					),
				),
				array(
					'key'        => 'vita',
					'eyebrow'    => __( 'Signature Protocol · Estecapelli Exclusive', 'estecapelli' ),
					'title'      => __( 'VITA Treatment', 'estecapelli' ),
					'subtitle'   => __( 'Power Derived from Vitamins', 'estecapelli' ),
					'tease'      => __( 'A vitamin-cooled bath that keeps grafts strong out of the body.', 'estecapelli' ),
					'image'      => get_template_directory_uri() . '/assets/images/techniques/vita-cover.webp',
					'icon'       => 'sparkles',
					'stat'       => __( 'Cool-Vapor', 'estecapelli' ),
					'stat_label' => __( 'Vitamin-nourished grafts', 'estecapelli' ),
					'body'       => __( 'Grafts lose strength the moment they leave the body. Our VITA Protocol bathes them in a specially formulated vitamin cocktail with cool-vapor application — keeping every follicle alive, nourished, and resilient until placement.', 'estecapelli' ),
					'cta'        => array(
						'label' => __( 'Learn more about VITA', 'estecapelli' ),
						'url'   => home_url( '/en/hair-transplant/vita-treatment' ),
					),
				),
			),
		);
	}
}

if ( ! function_exists( 'estecapelli_patient_stories' ) ) {
	/**
	 * Homepage "Real Stories" — cinematic patient-testimonial stage.
	 *
	 * Each story carries a YouTube ID, a hero pre-title, a long editorial
	 * body, a 5-star rating, and three meta pills (grafts / technique /
	 * country). The renderer shows one story as the hero and the rest in a
	 * vertical "poster wall" the visitor can click to swap.
	 *
	 * ACF (Homepage Content options page) overlays the defaults per-field: any
	 * empty field or image keeps the built-in value, matched by patient Key.
	 */
	function estecapelli_patient_stories() {
		$lang = estecapelli_stories_current_lang();

		// Languages that publish no patient stories at all:
		//
		// - Turkish: testimonials must not be published for legal reasons.
		// - Romanian: only the eyebrow and headline have Romanian fallbacks, so
		//   the lead and every patient story would still be the English
		//   defaults. Hidden until a Romanian patient set is authored.
		//
		// Empty stories makes the whole section render nothing — the template
		// (template-parts/patient-stories.php) returns early when 'stories' is empty.
		if ( in_array( $lang, array( 'tr', 'ro' ), true ) ) {
			return estecapelli_patient_stories_filter( array( 'eyebrow' => '', 'headline' => '', 'lead' => '', 'stories' => array() ) );
		}

		// A language with its own authored patient set takes over completely for
		// that language (its own patients, country, flag, grafts, video, story).
		$localized = estecapelli_patient_stories_localized();
		if ( isset( $localized[ $lang ] ) ) {
			return estecapelli_patient_stories_filter( $localized[ $lang ] );
		}

		$defaults = estecapelli_patient_stories_defaults();
		if ( ! function_exists( 'get_field' ) ) {
			return estecapelli_patient_stories_filter( $defaults );
		}

		$out = $defaults;

		// Section text — overlay only the fields the editor actually filled in.
		foreach ( array(
			'eyebrow'  => 'home_stories_eyebrow',
			'headline' => 'home_stories_headline',
			'lead'     => 'home_stories_lead',
		) as $k => $field ) {
			$v = estecapelli_home_field( $field );
			if ( is_string( $v ) && '' !== $v ) {
				$out[ $k ] = $v;
			}
		}

		// Patient list — overlay each row onto the default with the same Key, so an
		// empty field or image keeps the current value. No rows = pure defaults.
		$rows = estecapelli_home_field( 'home_patient_stories_list' );
		if ( ! empty( $rows ) && is_array( $rows ) ) {
			$by_key = array();
			foreach ( $defaults['stories'] as $s ) {
				$by_key[ $s['key'] ] = $s;
			}
			$merged = array();
			foreach ( $rows as $row ) {
				$key  = ! empty( $row['key'] ) ? sanitize_title( $row['key'] ) : ( ! empty( $row['name'] ) ? sanitize_title( $row['name'] ) : '' );
				$base = isset( $by_key[ $key ] ) ? $by_key[ $key ] : array(
					'key'         => $key ? $key : 'patient',
					'name'        => '',
					'country'     => '',
					'country_iso' => '',
					'flag'        => '',
					'grafts'      => '',
					'technique'   => '',
					'rating'      => 5,
					'video_id'    => '',
					'pre_title'   => '',
					'body'        => '',
				);
				foreach ( array( 'name', 'country', 'flag', 'grafts', 'technique', 'video_id', 'pre_title', 'body', 'poster_pos', 'photo_pos' ) as $f ) {
					if ( isset( $row[ $f ] ) && is_string( $row[ $f ] ) && '' !== $row[ $f ] ) {
						$base[ $f ] = $row[ $f ];
					}
				}
				if ( isset( $row['rating'] ) && '' !== $row['rating'] && null !== $row['rating'] ) {
					$base['rating'] = (int) $row['rating'];
				}
				if ( ! empty( $row['poster'] ) ) {
					$base['poster'] = is_array( $row['poster'] ) ? ( isset( $row['poster']['url'] ) ? $row['poster']['url'] : '' ) : $row['poster'];
				}
				if ( ! empty( $row['photo'] ) ) {
					$base['photo'] = is_array( $row['photo'] ) ? ( isset( $row['photo']['url'] ) ? $row['photo']['url'] : '' ) : $row['photo'];
				}
				$merged[] = $base;
			}
			if ( ! empty( $merged ) ) {
				$out['stories'] = $merged;
			}
		}

		return estecapelli_patient_stories_filter( $out );
	}
}

if ( ! function_exists( 'estecapelli_patient_stories_filter' ) ) {
	/**
	 * Last stop before the stories renderer reads the data.
	 *
	 * The stage is reused outside the homepage — the `stories` page-builder
	 * section drops it into any page — and that section may carry its own
	 * heading. Filtering here keeps every return path of
	 * estecapelli_patient_stories() (Turkish, per-language, ACF-overlaid) under
	 * the same override, so a caller never has to know which one it hit.
	 *
	 * @param array $data Story stage data.
	 * @return array
	 */
	function estecapelli_patient_stories_filter( array $data ) {
		/**
		 * Filter the patient-stories stage data.
		 *
		 * @param array $data Story stage data (eyebrow, headline, lead, stories).
		 */
		$filtered = apply_filters( 'estecapelli_patient_stories', $data );

		return is_array( $filtered ) ? $filtered : $data;
	}
}

if ( ! function_exists( 'estecapelli_patient_stories_defaults' ) ) {
	/**
	 * Built-in Patient Stories content — the base the ACF editor overlays.
	 */
	function estecapelli_patient_stories_defaults() {
		return array(
			'eyebrow'  => __( 'Real Stories', 'estecapelli' ),
			'headline' => __( 'Their results speak louder than any ad ever could.', 'estecapelli' ),
			'lead'     => __( 'Hear, in their own words, how patients from around the world describe their Estecapelli journey — from first consultation to long-term result.', 'estecapelli' ),

			// Real patient stories — added one by one. Each may set 'image' (a real
			// photo used for the poster + wall thumbnail); without it the renderer
			// falls back to the YouTube thumbnail.
			'stories' => array(
				array(
					'key'         => 'alexandre-t',
					'name'        => __( 'Alexandre T.', 'estecapelli' ),
					'country'     => __( 'Ireland', 'estecapelli' ),
					'country_iso' => 'IE',
					'flag'        => '🇮🇪',
					'grafts'      => '5,000',
					'technique'   => 'DHI Vita',
					'rating'      => 5,
					'video_id'    => 'NJhvWUPd370',
					// Big stage box = the YouTube video thumbnail; side playlist = the
					// patient's own after-photo.
					'poster'      => 'https://i.ytimg.com/vi/NJhvWUPd370/oardefault.jpg',
					'photo'       => get_template_directory_uri() . '/assets/images/stories/alexandre-t-after.jpg',
					'pre_title'   => __( 'Hairline redesigned, density restored from front to crown.', 'estecapelli' ),
					'body'        => __( 'Alexandre came to our clinic from Ireland to redesign his hairline and improve density across the frontal area, mid-scalp and crown. Based on his desired hair model and donor capacity, we prioritised a natural, face-appropriate hairline first, then a balanced, homogeneous distribution through the mid-scalp and crown. The procedure was performed with the DHI Vita technique in a single session, transplanting 5,000 grafts in total — around 3,000 in the frontal area and hairline and roughly 2,000 across the mid-scalp and crown. The operation progressed normally, with PRP support applied at the end.', 'estecapelli' ),
				),
				array(
					'key'         => 'craig-n',
					'name'        => __( 'Craig N.', 'estecapelli' ),
					'country'     => __( 'Scotland', 'estecapelli' ),
					'country_iso' => 'GB-SCT',
					'flag'        => '🏴󠁧󠁢󠁳󠁣󠁴󠁿',
					'grafts'      => '5,400',
					'technique'   => 'FUE Vita',
					'rating'      => 5,
					'video_id'    => 'YrZleFBZ9j8',
					'poster'      => 'https://i.ytimg.com/vi/YrZleFBZ9j8/oardefault.jpg',
					'photo'       => get_template_directory_uri() . '/assets/images/stories/craig-n-after.jpg',
					'pre_title'   => __( 'A denser frontal hairline and a fuller crown.', 'estecapelli' ),
					'body'        => __( 'Craig came to our clinic from Scotland to improve his hairline and increase density across the frontal area and crown. Based on his hair model and consultation plan, we prioritised a denser, more natural frontal hairline first, then a homogeneous graft distribution through the top and crown to cover the visible gaps. The procedure was performed with the FUE Vita technique in a single session, transplanting 5,400 grafts in total. Grafts were extracted evenly from the donor area with good quality, then implanted with attention to natural direction, density balance and overall coverage. The operation progressed normally, with PRP support applied at the end.', 'estecapelli' ),
				),
				array(
					'key'         => 'dale-f',
					'name'        => __( 'Dale F.', 'estecapelli' ),
					'country'     => __( 'England', 'estecapelli' ),
					'country_iso' => 'GB-ENG',
					'flag'        => '🏴󠁧󠁢󠁥󠁮󠁧󠁿',
					'grafts'      => '4,500',
					'technique'   => 'Vita Protocol',
					'rating'      => 5,
					'video_id'    => 'crCXBnCyKNA',
					'poster'      => 'https://i.ytimg.com/vi/crCXBnCyKNA/oardefault.jpg',
					'photo'       => get_template_directory_uri() . '/assets/images/stories/dale-f-after.jpg',
					'pre_title'   => __( 'Stronger density across front, mid-scalp and crown.', 'estecapelli' ),
					'body'        => __( 'Dale came to our clinic from England to increase density across the frontal area, mid-scalp and crown. Based on his consultation plan and donor capacity, we focused on building stronger density in the front and crown first, while balancing the mid-scalp for an even result. The procedure was performed with the Vita protocol in a single session, transplanting 4,500 grafts in total. With a good-density donor area, the grafts were distributed to the planned coverage needs — higher density prioritised in the frontal area and crown, and the mid-scalp reinforced for a more homogeneous overall look. PRP support was applied at the end of the procedure.', 'estecapelli' ),
				),
				array(
					'key'         => 'danny-j',
					'name'        => __( 'Danny J.', 'estecapelli' ),
					'country'     => __( 'England', 'estecapelli' ),
					'country_iso' => 'GB-ENG',
					'flag'        => '🏴󠁧󠁢󠁥󠁮󠁧󠁿',
					'grafts'      => '5,000',
					'technique'   => 'FUE Vita',
					'rating'      => 5,
					'video_id'    => '9R4HJY_PKJI',
					'poster'      => 'https://i.ytimg.com/vi/9R4HJY_PKJI/oardefault.jpg',
					'photo'       => get_template_directory_uri() . '/assets/images/stories/danny-j-after.jpg',
					'pre_title'   => __( 'Frontal density extended through the mid-scalp.', 'estecapelli' ),
					'body'        => __( 'Danny came to our clinic from England to improve density in his frontal area and extend coverage toward the mid-scalp. Based on his consultation plan, we prioritised harvesting the maximum number of grafts and building a dense, natural-looking result in the thinning zones, aiming for good density up to the midsection. The procedure was performed with the FUE Vita technique in a single session, transplanting 5,000 grafts in total. Grafts were extracted homogeneously from the donor area with good quality, then implanted with attention to natural direction, density balance and frontal-to-mid-scalp coverage. The operation progressed normally, with PRP support applied at the end.', 'estecapelli' ),
				),
				array(
					'key'         => 'pascal-s',
					'name'        => __( 'Pascal S.', 'estecapelli' ),
					'country'     => __( 'Canada', 'estecapelli' ),
					'country_iso' => 'CA',
					'flag'        => '🇨🇦',
					'grafts'      => '5,000',
					'technique'   => 'Exosome FUE',
					'rating'      => 5,
					'video_id'    => 'qeFHkZVpK1o',
					// This video's default thumbnail shows the presenter, not Pascal, so the
					// big box uses an actual frame from the video where Pascal waves (sd3).
					// The side thumbnail keeps his after-photo, framed onto his face (which
					// sits low in that shot).
					'poster'      => get_template_directory_uri() . '/assets/images/stories/pascal-s-poster.jpg',
					'photo'       => get_template_directory_uri() . '/assets/images/stories/pascal-s-after.jpg',
					'photo_pos'   => 'center 72%',
					'pre_title'   => __( 'Frontal density extended toward the mid-scalp.', 'estecapelli' ),
					'body'        => __( 'Pascal came to our clinic from Canada to improve density in his frontal area and extend coverage toward the mid-scalp. Based on his consultation plan and donor capacity, we planned maximum graft extraction to cover the frontal area up to the midsection with good density, with a second session planned for full coverage. The procedure was performed with the Exosome FUE technique, transplanting 5,000 grafts in this session. Grafts were extracted homogeneously from the donor area with good hair quality, then implanted with attention to natural direction, density balance and frontal-to-mid-scalp coverage. PRP support was applied at the end of the procedure.', 'estecapelli' ),
				),
				array(
					'key'         => 'ricardo-d',
					'name'        => __( 'Ricardo D.', 'estecapelli' ),
					'country'     => __( 'Ireland', 'estecapelli' ),
					'country_iso' => 'IE',
					'flag'        => '🇮🇪',
					'grafts'      => '4,200',
					'technique'   => 'DHI Vita',
					'rating'      => 5,
					'video_id'    => '63VpV8fHm70',
					'poster'      => 'https://i.ytimg.com/vi/63VpV8fHm70/oardefault.jpg',
					'photo'       => get_template_directory_uri() . '/assets/images/stories/ricardo-d-after.jpg',
					'pre_title'   => __( 'A natural hairline with balanced front-to-crown density.', 'estecapelli' ),
					'body'        => __( 'Ricardo came to our clinic from Ireland to restore a natural hairline and improve density across the frontal area, temples and a small thinning area on the crown. Based on his consultation plan and his wish for a natural-looking result, we adjusted the frontal line to his facial structure and planned dense implantation in the front, with additional grafts placed in the temples and crown for overall balance. The procedure was performed with the DHI Vita technique in a single session, transplanting approximately 4,200 grafts. The grafts were extracted with good hair quality, then implanted with attention to natural direction, symmetry, density balance and frontal-to-crown coverage. The operation progressed normally, with PRP support at the end.', 'estecapelli' ),
				),
				array(
					'key'         => 'sam-c',
					'name'        => __( 'Sam C.', 'estecapelli' ),
					'country'     => __( 'Ireland', 'estecapelli' ),
					'country_iso' => 'IE',
					'flag'        => '🇮🇪',
					'grafts'      => '6,200',
					'technique'   => 'FUE Vita',
					'rating'      => 5,
					'video_id'    => 'A6TO--UisSg',
					'poster'      => 'https://i.ytimg.com/vi/A6TO--UisSg/oardefault.jpg',
					'photo'       => get_template_directory_uri() . '/assets/images/stories/sam-c-after.jpg',
					'pre_title'   => __( 'Full-coverage restoration in a single session.', 'estecapelli' ),
					'body'        => __( 'Sam came to our clinic from Ireland to improve his hairline and increase overall density across the frontal area, mid-scalp and crown. Based on his consultation plan and his wish for full coverage in a single session, we planned maximum graft extraction and focused on building good density in the frontal hairline first, then distributed the remaining grafts through the mid-scalp and crown for balanced coverage. The procedure was performed with the FUE Vita technique in a single session, transplanting 6,200 grafts in total. Grafts were extracted homogeneously from the donor area with good quality, then implanted with attention to natural direction, density balance and overall coverage. The operation progressed normally, with PRP support at the end.', 'estecapelli' ),
				),
			),
		);
	}
}

if ( ! function_exists( 'estecapelli_stories_current_lang' ) ) {
	/**
	 * Current display language for the Patient Stories section, normalised to the
	 * public indexed code (en/tr/fr/it/es/pl/pt/ro). WPML may store Portuguese as
	 * "pt-pt"; everything else already matches the indexed code.
	 *
	 * The URL is read first: WPML answers with the site's DEFAULT language
	 * wherever it cannot resolve a request, which would show the English story
	 * set on a language that publishes none. When the URL states a language,
	 * that is the contract.
	 */
	function estecapelli_stories_current_lang() {
		if ( function_exists( 'estecapelli_request_language_code' ) ) {
			$requested = estecapelli_request_language_code();
			if ( '' !== $requested ) {
				return $requested;
			}
		}

		$lang = apply_filters( 'wpml_current_language', null );
		if ( ! $lang && defined( 'ICL_LANGUAGE_CODE' ) ) {
			$lang = ICL_LANGUAGE_CODE;
		}
		$lang = is_string( $lang ) ? strtolower( $lang ) : '';
		if ( 'pt-pt' === $lang ) {
			$lang = 'pt';
		}
		return $lang;
	}
}

if ( ! function_exists( 'estecapelli_patient_stories_localized' ) ) {
	/**
	 * Per-language authored Patient Stories.
	 *
	 * Each language listed here fully replaces the English default set with its
	 * own real patients — same structure/fields as English (name, country, flag,
	 * grafts, technique, video, caption, story), only the patient and their
	 * country change. Video is always the YouTube (Shorts) id. Languages NOT
	 * listed keep the English defaults; Turkish is handled separately (hidden).
	 *
	 * Images live in /assets/images/stories/{lang}/. Patients without a usable
	 * photo use a still frame pulled from their own testimonial video.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	function estecapelli_patient_stories_localized() {
		$img = function ( $file ) {
			return get_template_directory_uri() . '/assets/images/stories/' . $file;
		};

		$localized = array(
			'es' => array(
				'eyebrow'  => 'Historias reales',
				'headline' => 'Sus resultados hablan más alto que cualquier anuncio.',
				'lead'     => 'Escucha, en sus propias palabras, cómo pacientes de todo el mundo describen su experiencia con Estecapelli, desde la primera consulta hasta el resultado a largo plazo.',
				'stories'  => array(
					array(
						'key'         => 'jose-luis-p',
						'name'        => 'José Luis P.',
						'country'     => 'España',
						'country_iso' => 'ES',
						'flag'        => '🇪🇸',
						'grafts'      => '4,700',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'ootaBdwLjvc',
						'poster'      => $img( 'es/jose-luis-p.jpg' ),
						'poster_pos'  => 'center 32%',
						'photo'       => $img( 'es/jose-luis-p.jpg' ),
						'photo_pos'   => 'center 32%',
						'pre_title'   => 'Línea frontal densa y cobertura hasta la zona media.',
						'body'        => 'José Luis llegó desde España a Estecapelli para realizarse un trasplante capilar con la técnica FUE Vita. Tras una evaluación detallada de la zona donante y de las áreas afectadas por la pérdida de cabello, se diseñó un plan de tratamiento personalizado dividido en dos sesiones. Durante la primera intervención se planificó extraer el mayor número de injertos posible de forma segura. La implantación comenzó en la zona frontal y continuó hacia la parte media del cuero cabelludo, con el objetivo de cubrir la mayor superficie posible y mejorar la densidad de manera equilibrada. Se recomendó una segunda sesión para completar las áreas restantes y conseguir una cobertura más uniforme. Después del procedimiento, José Luis recibió todas las indicaciones postoperatorias necesarias y comenzó su recuperación bajo el seguimiento del equipo médico de Estecapelli.',
					),
					array(
						'key'         => 'silvio-r',
						'name'        => 'Silvio R.',
						'country'     => 'Venezuela',
						'country_iso' => 'VE',
						'flag'        => '🇻🇪',
						'grafts'      => '5,600',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'Uq84U2zkbr8',
						'poster'      => $img( 'es/silvio-r.jpg' ),
						'poster_pos'  => 'center 38%',
						'photo'       => $img( 'es/silvio-r.jpg' ),
						'photo_pos'   => 'center 38%',
						'pre_title'   => 'Trasplante capilar y de barba con densidad frontal alta.',
						'body'        => 'Silvio Rafael llegó desde Venezuela a Estecapelli para someterse a un trasplante capilar y de barba con la técnica FUE Vita. Tras una evaluación detallada de la zona donante y de las áreas que requerían mayor cobertura, se diseñó un plan de tratamiento personalizado según sus necesidades. Durante el procedimiento se planificó extraer el máximo número de injertos posible de forma segura. La prioridad se centró en la zona frontal del cuero cabelludo, donde se realizó una implantación de alta densidad para mejorar la línea capilar y conseguir una apariencia más definida y natural. Además, también se planificó aumentar la densidad de la barba y de las cejas, distribuyendo los injertos de acuerdo con la cantidad disponible y manteniendo un resultado armónico con los rasgos faciales del paciente. Después del procedimiento, Silvio Rafael recibió todas las indicaciones postoperatorias necesarias y comenzó su recuperación bajo el seguimiento del equipo médico de Estecapelli.',
					),
					array(
						'key'         => 'tony-a',
						'name'        => 'Tony A.',
						'country'     => 'Estados Unidos',
						'country_iso' => 'US',
						'flag'        => '🇺🇸',
						'grafts'      => '5,800',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'SAkP6s_XX7k',
						'poster'      => $img( 'es/tony-a.jpg' ),
						'poster_pos'  => 'center 30%',
						'photo'       => $img( 'es/tony-a.jpg' ),
						'photo_pos'   => 'center 30%',
						'pre_title'   => 'Cobertura completa en una sola sesión.',
						'body'        => 'Tony llegó desde Estados Unidos a Estecapelli para someterse a un trasplante capilar con la técnica FUE Vita. Tras una evaluación detallada de la zona donante y de las áreas afectadas por la pérdida de cabello, se diseñó un plan de tratamiento personalizado según sus preferencias. Durante el procedimiento, la zona frontal recibió la mayor prioridad, con una implantación de alta densidad para mejorar la línea capilar y crear una apariencia más definida y natural. En la zona media, los injertos se distribuyeron con una densidad moderada, mientras que en la coronilla se realizó una cobertura más ligera. Aunque el equipo médico recomendó completar el tratamiento en dos sesiones, Tony prefirió tratar todas las zonas en una sola intervención. Después del procedimiento, recibió todas las indicaciones postoperatorias necesarias y comenzó su recuperación bajo el seguimiento del equipo médico de Estecapelli.',
					),
				),
			),
			'it' => array(
				'eyebrow'  => "Storie reali",
				'headline' => "I loro risultati parlano più forte di qualsiasi pubblicità.",
				'lead'     => "Ascolta, con le loro parole, come i pazienti da tutto il mondo raccontano la loro esperienza con Estecapelli, dalla prima consulenza al risultato a lungo termine.",
				'stories'  => array(
					array(
						'key'         => 'federico-p',
						'name'        => 'Federico P.',
						'country'     => 'Italia',
						'country_iso' => 'IT',
						'flag'        => '🇮🇹',
						'grafts'      => '5,000',
						'technique'   => 'FUE',
						'rating'      => 5,
						'video_id'    => '6b8UhFaPxug',
						'poster'      => 'https://i.ytimg.com/vi/6b8UhFaPxug/sd3.jpg',
						'poster_pos'  => 'center center',
						'photo'       => 'https://i.ytimg.com/vi/6b8UhFaPxug/sd3.jpg',
						'photo_pos'   => 'center center',
						'pre_title'   => "Densità frontale e copertura uniforme verso la parte superiore.",
						'body'        => "Federico è arrivato dall'Italia presso Estecapelli per sottoporsi a un trapianto di capelli con la tecnica FUE. Dopo una valutazione dettagliata dell'area donatrice e delle zone interessate dal diradamento, è stato definito un piano di trattamento personalizzato in base alle sue esigenze e alla disponibilità degli innesti. L'intervento è stato pianificato utilizzando il massimo numero di innesti prelevabili in sicurezza. Nella zona frontale è stata prevista una maggiore densità per ottenere un'attaccatura più definita e naturale, mentre nella parte superiore del cuoio capelluto gli innesti sono stati distribuiti in modo più leggero e uniforme per migliorare la copertura complessiva. Al termine della procedura, Federico ha ricevuto tutte le indicazioni necessarie per il periodo post-operatorio e ha iniziato il suo percorso di recupero sotto il controllo del team medico di Estecapelli.",
					),
					array(
						'key'         => 'francesco-d',
						'name'        => 'Francesco D.',
						'country'     => 'Italia',
						'country_iso' => 'IT',
						'flag'        => '🇮🇹',
						'grafts'      => '4,000',
						'technique'   => 'DHI Vita',
						'rating'      => 5,
						'video_id'    => 'tudQiFcGxIE',
						'poster'      => $img( 'it/francesco-d.jpg' ),
						'poster_pos'  => 'center 30%',
						'poster_transform' => 'translateX(7%) scale(1.16)',
						'photo'       => $img( 'it/francesco-d.jpg' ),
						'photo_pos'   => 'center 30%',
						'photo_transform' => 'translateX(7%) scale(1.16)',
						'pre_title'   => "Trapianto in un'unica sessione, rispettando l'attaccatura naturale.",
						'body'        => "Francesco è arrivato dall'Italia presso Estecapelli per sottoporsi a un trapianto di capelli con la tecnica DHI Vita. Dopo un'attenta valutazione dell'area donatrice e delle zone interessate dal diradamento, è stato sviluppato un piano di trattamento personalizzato in base alle sue esigenze. Durante l'intervento è stato prelevato il massimo numero di innesti disponibile in condizioni di sicurezza. Su richiesta del paziente, il trattamento è stato pianificato e completato in un'unica sessione, distribuendo i follicoli dalla zona frontale verso la parte superiore del cuoio capelluto. Non è stata creata una nuova attaccatura: il trapianto è stato eseguito rispettando la linea naturale già esistente di Francesco. Al termine dell'intervento, Francesco ha ricevuto tutte le indicazioni necessarie per il periodo post-operatorio e ha iniziato il suo percorso di recupero con il supporto del team medico di Estecapelli.",
					),
					array(
						'key'         => 'giuseppe-c',
						'name'        => 'Giuseppe C.',
						'country'     => 'Italia',
						'country_iso' => 'IT',
						'flag'        => '🇮🇹',
						'grafts'      => '4,500',
						'technique'   => 'Vita',
						'rating'      => 5,
						'video_id'    => 'w4vvrg7DqUM',
						'poster'      => $img( 'it/giuseppe-c.jpg' ),
						'poster_pos'  => 'center 30%',
						'photo'       => $img( 'it/giuseppe-c.jpg' ),
						'photo_pos'   => 'center 30%',
						'pre_title'   => "Densità frontale e attaccatura naturale disegnata sul viso.",
						'body'        => "Giuseppe è arrivato dall'Italia presso Estecapelli per sottoporsi a un trapianto di capelli con la tecnica Vita. Dopo una consulenza dettagliata e un'attenta analisi dell'area donatrice e delle zone diradate, è stato definito un piano di trattamento personalizzato. L'intervento è stato pianificato concentrando una maggiore densità nella zona frontale e distribuendo gli innesti in modo più leggero e uniforme verso la parte superiore e il vertice. Particolare attenzione è stata dedicata alla progettazione di un'attaccatura naturale e alla corretta direzione dei follicoli, in armonia con i lineamenti del viso e con la struttura dei capelli esistenti. Al termine della procedura, Giuseppe ha ricevuto tutte le indicazioni necessarie per il periodo post-operatorio e ha iniziato il suo percorso di recupero sotto la supervisione del team medico di Estecapelli.",
					),
					array(
						'key'         => 'luigi-r',
						'name'        => 'Luigi R.',
						'country'     => 'Italia',
						'country_iso' => 'IT',
						'flag'        => '🇮🇹',
						'grafts'      => '4,000',
						'technique'   => 'DHI Vita',
						'rating'      => 5,
						'video_id'    => 'jM5t4lwSSIA',
						'poster'      => $img( 'it/luigi-r.jpg' ),
						'poster_pos'  => 'center 42%',
						'photo'       => $img( 'it/luigi-r.jpg' ),
						'photo_pos'   => 'center 42%',
						'pre_title'   => "Attaccatura ricostruita con densità nella zona frontale.",
						'body'        => "Luigi è arrivato dall'Italia presso Estecapelli per sottoporsi a un trapianto di capelli con la tecnica DHI Vita. Dopo una valutazione approfondita dell'area donatrice e delle diverse zone interessate dal diradamento, è stato elaborato un piano di trattamento personalizzato da completare in un'unica sessione. Durante la procedura è stato previsto il prelievo del numero massimo di innesti ottenibile in sicurezza. La priorità è stata assegnata alla zona frontale, dove gli innesti sono stati posizionati con maggiore densità per ricostruire l'attaccatura e migliorare la cornice del viso. Nella zona centrale e nell'area del vertice, i follicoli sono stati distribuiti in modo più leggero e uniforme, in base alla disponibilità degli innesti. Al termine dell'intervento, Luigi ha ricevuto tutte le istruzioni necessarie per il periodo post-operatorio e ha iniziato il suo percorso di recupero con il supporto del team medico di Estecapelli.",
					),
					array(
						'key'         => 'marco-m',
						'name'        => 'Marco M.',
						'country'     => 'Italia',
						'country_iso' => 'IT',
						'flag'        => '🇮🇹',
						'grafts'      => '5,500',
						'technique'   => 'Exosome FUE',
						'rating'      => 5,
						'video_id'    => '3AJ7tX4mdyc',
						'poster'      => $img( 'it/marco-m.jpg' ),
						'poster_pos'  => 'center 38%',
						'photo'       => $img( 'it/marco-m.jpg' ),
						'photo_pos'   => 'center 38%',
						'pre_title'   => "Densità frontale e infoltimento uniforme verso il vertice.",
						'body'        => "Marco è arrivato dall'Italia presso Estecapelli per sottoporsi a un trapianto di capelli con la tecnica Exosome FUE. Dopo un'attenta valutazione dell'area donatrice e delle zone interessate dal diradamento, è stato elaborato un piano di trattamento personalizzato. Durante la procedura è stato previsto il prelievo del massimo numero di innesti ottenibile in sicurezza. Nella zona frontale gli innesti sono stati impiantati con una maggiore densità per migliorare la definizione dell'attaccatura e ottenere un aspetto più naturale. Nella parte superiore e nel vertice è stato pianificato un infoltimento distribuendo gli innesti rimanenti in modo uniforme. Al termine dell'intervento, Marco ha ricevuto tutte le indicazioni necessarie per il periodo post-operatorio e ha iniziato il suo percorso di recupero con il supporto del team medico di Estecapelli.",
					),
					array(
						'key'         => 'michele-m',
						'name'        => 'Michele M.',
						'country'     => 'Italia',
						'country_iso' => 'IT',
						'flag'        => '🇮🇹',
						'grafts'      => '6,500',
						'technique'   => 'Vita',
						'rating'      => 5,
						'video_id'    => 'nD-oDyHRAbE',
						'poster'      => $img( 'it/michele-m.jpg' ),
						'poster_pos'  => 'center 30%',
						'photo'       => $img( 'it/michele-m.jpg' ),
						'photo_pos'   => 'center 30%',
						'pre_title'   => "Zona frontale e tempie infoltite con un'attaccatura armoniosa.",
						'body'        => "Michele è arrivato dall'Italia presso Estecapelli per sottoporsi a un trapianto di capelli con la tecnica Vita. Dopo un'attenta valutazione dell'area donatrice e delle zone interessate dal diradamento, è stato sviluppato un piano di trattamento personalizzato suddiviso in due sessioni. Durante la prima sessione è stato previsto il prelievo del massimo numero di innesti ottenibile in sicurezza. La priorità è stata assegnata alla zona frontale e alle tempie, dove i follicoli sono stati impiantati con maggiore densità, seguendo il disegno concordato durante la consulenza per ottenere un'attaccatura naturale e armoniosa. La seconda sessione permetterà di completare il trattamento delle aree rimanenti e migliorare ulteriormente la copertura complessiva. Al termine della procedura, Michele ha ricevuto tutte le indicazioni post-operatorie necessarie e ha iniziato il suo percorso di recupero con il supporto del team medico di Estecapelli.",
					),
					array(
						'key'         => 'nicola-l',
						'name'        => 'Nicola L.',
						'country'     => 'Italia',
						'country_iso' => 'IT',
						'flag'        => '🇮🇹',
						'grafts'      => '5,000',
						'technique'   => 'FUE',
						'rating'      => 5,
						'video_id'    => '5pA40DJuW9M',
						'poster'      => $img( 'it/nicola-l.jpg' ),
						'poster_pos'  => 'center 30%',
						'photo'       => $img( 'it/nicola-l.jpg' ),
						'photo_pos'   => 'center 30%',
						'pre_title'   => "Attaccatura frontale ricostruita con densità equilibrata.",
						'body'        => "Nicola è arrivato dall'Italia presso Estecapelli per sottoporsi al suo trapianto di capelli. Dopo una consulenza medica dettagliata e un'analisi approfondita dei capelli, è stato creato un piano di trattamento personalizzato per ricostruire l'attaccatura frontale e aumentare la densità nella zona frontale e centrale del cuoio capelluto. L'intervento è stato pianificato attentamente in base alla struttura dei suoi capelli e alle sue esigenze a lungo termine, prestando particolare attenzione alla creazione di un'attaccatura naturale, a una densità equilibrata e a una corretta distribuzione degli innesti. Al termine della procedura, Nicola ha ricevuto tutte le istruzioni post-operatorie necessarie e ha iniziato il percorso di recupero sotto la supervisione del team medico di Estecapelli.",
					),
				),
			),
			'fr' => array(
				'eyebrow'  => "Histoires vraies",
				'headline' => "Leurs résultats parlent plus fort que n'importe quelle publicité.",
				'lead'     => "Écoutez, avec leurs propres mots, comment des patients du monde entier racontent leur expérience chez Estecapelli, de la première consultation au résultat à long terme.",
				'stories'  => array(
					array(
						'key'         => 'adan-l',
						'name'        => 'Adan L.',
						'country'     => 'Canada',
						'country_iso' => 'CA',
						'flag'        => '🇨🇦',
						'grafts'      => '3,500',
						'technique'   => 'DHI Vita',
						'rating'      => 5,
						'video_id'    => 'olwg-XRXuIw',
						'poster'      => $img( 'fr/adan-l.jpg' ),
						'poster_pos'  => 'center 30%',
						'photo'       => $img( 'fr/adan-l.jpg' ),
						'photo_pos'   => 'center 30%',
						'pre_title'   => "Ligne frontale redessinée pour un résultat naturel.",
						'body'        => "Adan est venu du Canada chez Estecapelli pour réaliser une greffe de cheveux avec la technique DHI Vita. Après une évaluation détaillée de la zone donneuse et des régions touchées par la perte de cheveux, un plan de traitement personnalisé a été établi en fonction de ses besoins. Le nombre de greffons à prélever a été déterminé pendant l'intervention, en tenant compte de la capacité de la zone donneuse. Une implantation plus dense a été planifiée au niveau de la ligne frontale afin d'améliorer sa définition et d'obtenir un résultat naturel, harmonieux et adapté aux traits du visage. Les follicules ont été implantés en respectant l'orientation naturelle des cheveux existants. À la fin de l'intervention, Adan a reçu toutes les consignes nécessaires pour la période postopératoire et a commencé son processus de récupération avec le suivi de l'équipe médicale d'Estecapelli.",
					),
					array(
						'key'         => 'alain-c',
						'name'        => 'Alain C.',
						'country'     => 'France',
						'country_iso' => 'FR',
						'flag'        => '🇫🇷',
						'grafts'      => '4,700',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'dEtzRXgAk-A',
						'poster'      => $img( 'fr/alain-c.jpg' ),
						'poster_pos'  => 'center 30%',
						'photo'       => $img( 'fr/alain-c.jpg' ),
						'photo_pos'   => 'center 30%',
						'pre_title'   => "Ligne capillaire redessinée avec plus de densité.",
						'body'        => "Alain est venu de France chez Estecapelli pour réaliser une greffe de cheveux avec la technique FUE Vita. Après une évaluation détaillée de la zone donneuse et des zones touchées par la perte de cheveux, un plan de traitement personnalisé en deux séances a été établi. Lors de la première séance, le nombre maximal de greffons pouvant être prélevés en toute sécurité a été extrait. La priorité a été donnée à la zone frontale afin de redessiner la ligne capillaire et d'améliorer la densité, tout en respectant l'orientation naturelle des cheveux existants. Une deuxième séance a été planifiée afin de compléter le traitement des zones restantes et d'améliorer la couverture globale. Après l'intervention, Alain a reçu toutes les consignes postopératoires nécessaires et a commencé sa récupération avec le suivi de l'équipe médicale d'Estecapelli.",
					),
					array(
						'key'         => 'biagio-p',
						'name'        => 'Biagio P.',
						'country'     => 'France',
						'country_iso' => 'FR',
						'flag'        => '🇫🇷',
						'grafts'      => '',
						'technique'   => 'FUE',
						'rating'      => 5,
						'video_id'    => 'VsgKJgTgbNA',
						'poster'      => $img( 'fr/biagio-p.jpg' ),
						'poster_pos'  => 'center 25%',
						'photo'       => $img( 'fr/biagio-p.jpg' ),
						'photo_pos'   => 'center 25%',
						'pre_title'   => "Ligne frontale reconstruite avec une meilleure densité.",
						'body'        => "Biagio est venu de France chez Estecapelli pour réaliser une greffe de cheveux avec la technique FUE. Après une évaluation détaillée de sa zone donneuse et de la région frontale touchée par la perte de cheveux, un plan de traitement personnalisé a été établi. Au cours de l'intervention, le nombre maximal de greffons pouvant être prélevés en toute sécurité a été extrait, en tenant compte de la qualité et de la disponibilité des follicules dans la zone donneuse. Les greffons ont ensuite été implantés dans la région frontale afin de reconstruire la ligne capillaire et d'améliorer la densité, tout en respectant l'orientation naturelle des cheveux. Après la procédure, Biagio a reçu toutes les consignes nécessaires pour la période postopératoire et a commencé sa récupération sous le suivi de l'équipe médicale d'Estecapelli.",
					),
					array(
						'key'         => 'dorian-g',
						'name'        => 'Dorian G.',
						'country'     => 'France',
						'country_iso' => 'FR',
						'flag'        => '🇫🇷',
						'grafts'      => '5,100',
						'technique'   => 'Vita',
						'rating'      => 5,
						'video_id'    => 'U9m7TjjGT3s',
						'poster'      => $img( 'fr/dorian-g.jpg' ),
						'poster_pos'  => 'center 25%',
						'poster_transform' => 'translateY(-7%) scale(1.15)',
						'photo'       => $img( 'fr/dorian-g.jpg' ),
						'photo_pos'   => 'center 25%',
						'photo_transform' => 'translateY(-7%) scale(1.15)',
						'pre_title'   => "Densité frontale et couverture homogène jusqu'à la couronne.",
						'body'        => "Dorian est venu de France chez Estecapelli pour réaliser une greffe de cheveux avec la technique Vita. Après une évaluation détaillée de la zone donneuse et des différentes zones touchées par la perte de cheveux, un plan de traitement personnalisé a été établi selon ses besoins. Au cours de l'intervention, le nombre maximal de greffons pouvant être prélevés en toute sécurité a été extrait. Une implantation plus dense a été réalisée dans la zone frontale afin d'améliorer la définition de la ligne capillaire et d'obtenir une meilleure densité. Les greffons restants ont été répartis de manière homogène sur la partie supérieure du cuir chevelu et au niveau de la couronne, afin d'assurer une couverture équilibrée et naturelle. Après l'intervention, Dorian a reçu toutes les consignes postopératoires nécessaires et a commencé sa récupération avec le suivi de l'équipe médicale d'Estecapelli.",
					),
					array(
						'key'         => 'florian-g',
						'name'        => 'Florian G.',
						'country'     => 'France',
						'country_iso' => 'FR',
						'flag'        => '🇫🇷',
						'grafts'      => '',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'X_yRP5-EnI8',
						'poster'      => $img( 'fr/florian-g.jpg' ),
						'poster_pos'  => 'center 32%',
						'photo'       => $img( 'fr/florian-g.jpg' ),
						'photo_pos'   => 'center 32%',
						'pre_title'   => "Greffe de cheveux et de barbe pour une densité homogène.",
						'body'        => "Florian est venu de France chez Estecapelli pour réaliser une greffe de cheveux et de barbe avec la technique FUE Vita. Après une évaluation détaillée de ses cheveux, de sa zone donneuse et des zones clairsemées de sa barbe, un plan de traitement personnalisé a été établi. Les greffons ont été répartis sur l'ensemble de la partie supérieure du cuir chevelu, depuis la zone frontale jusqu'à la couronne, afin d'améliorer la densité générale et d'obtenir une couverture plus homogène. Une partie des follicules a également été implantée dans les zones localisées de la barbe présentant des espaces ou une densité insuffisante. Après l'intervention, Florian a reçu toutes les consignes postopératoires nécessaires et a commencé sa récupération sous le suivi de l'équipe médicale d'Estecapelli.",
					),
					array(
						'key'         => 'jean-marc-c',
						'name'        => 'Jean-Marc C.',
						'country'     => 'France',
						'country_iso' => 'FR',
						'flag'        => '🇫🇷',
						'grafts'      => '2,700',
						'technique'   => 'FUE',
						'rating'      => 5,
						'video_id'    => '5pLFMJfLe54',
						'poster'      => $img( 'fr/jean-marc-c.jpg' ),
						'poster_pos'  => 'center 30%',
						'photo'       => $img( 'fr/jean-marc-c.jpg' ),
						'photo_pos'   => 'center 30%',
						'pre_title'   => "Densité renforcée dans la zone centrale du cuir chevelu.",
						'body'        => "Jean-Marc est venu de France chez Estecapelli pour réaliser une nouvelle greffe de cheveux avec la technique FUE, après avoir déjà bénéficié d'une première intervention en 2019. À la suite d'une évaluation détaillée, un plan de traitement personnalisé a été établi en tenant compte de l'état actuel de sa zone donneuse. La zone donneuse étant limitée, l'intervention a été planifiée avec prudence afin de prélever le nombre maximal de greffons possible en toute sécurité, tout en préservant les follicules disponibles. La priorité a été donnée à la zone centrale du cuir chevelu, où les greffons ont été répartis de manière ciblée afin d'améliorer la densité et la couverture. À la fin de l'intervention, Jean-Marc a reçu toutes les consignes nécessaires pour la période postopératoire et a commencé son processus de récupération sous le suivi de l'équipe médicale d'Estecapelli.",
					),
					array(
						'key'         => 'victor-g',
						'name'        => 'Victor G.',
						'country'     => 'France',
						'country_iso' => 'FR',
						'flag'        => '🇫🇷',
						'grafts'      => '4,600',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'CPRfCGi0fTk',
						'poster'      => $img( 'fr/victor-g.jpg' ),
						'poster_pos'  => 'center 35%',
						'photo'       => $img( 'fr/victor-g.jpg' ),
						'photo_pos'   => 'center 35%',
						'pre_title'   => "Ligne frontale dense en une seule séance.",
						'body'        => "Victor est venu de France chez Estecapelli pour réaliser une greffe de cheveux avec la technique FUE Vita. Après une évaluation détaillée de la zone donneuse et des différentes zones touchées par la perte de cheveux, un plan de traitement personnalisé a été établi selon ses attentes. À la demande du patient, l'intervention a été planifiée en une seule séance, avec le prélèvement du nombre maximal de greffons pouvant être extrait en toute sécurité. Une densité plus importante a été prévue au niveau de la ligne frontale afin de mieux encadrer le visage et d'obtenir un résultat naturel. Les greffons restants ont été répartis de manière homogène sur la partie supérieure du cuir chevelu jusqu'à la couronne, avec une densité moyenne adaptée à la capacité de la zone donneuse. Après l'intervention, Victor a reçu toutes les recommandations postopératoires nécessaires et a commencé sa récupération sous le suivi de l'équipe médicale d'Estecapelli.",
					),
				),
			),
			'pl' => array(
				'eyebrow'  => 'Prawdziwe historie',
				'headline' => 'Ich rezultaty mówią głośniej niż jakakolwiek reklama.',
				'lead'     => 'Posłuchaj, ich własnymi słowami, jak pacjenci z całego świata opisują swoje doświadczenia z Estecapelli — od pierwszej konsultacji po długoterminowy efekt.',
				'stories'  => array(
					array(
						'key'         => 'adrian-o',
						'name'        => 'Adrian O.',
						'country'     => 'Polska',
						'country_iso' => 'PL',
						'flag'        => '🇵🇱',
						'grafts'      => '4,500',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => '3F8tG200Iqs',
						'poster'      => $img( 'pl/adrian-o.jpg' ),
						'poster_pos'  => 'center 28%',
						'photo'       => $img( 'pl/adrian-o.jpg' ),
						'photo_pos'   => 'center 28%',
						'pre_title'   => 'Zagęszczenie przedniej części głowy i naturalna linia włosów.',
						'body'        => 'Adrian przyjechał z Polski do kliniki Estecapelli, aby poddać się przeszczepowi włosów metodą FUE Vita. Po dokładnej ocenie obszaru dawczego oraz miejsc objętych przerzedzeniem opracowano indywidualny plan leczenia, podzielony na dwie sesje. Podczas pierwszego zabiegu zaplanowano pobranie maksymalnej liczby graftów, możliwej do bezpiecznego pozyskania z obszaru dawczego. Priorytetem było zagęszczenie przedniej części skóry głowy oraz poprawa wyglądu linii włosów, z zachowaniem naturalnego kierunku wzrostu i proporcji twarzy. Druga sesja została zaplanowana w celu uzupełnienia pozostałych obszarów i uzyskania bardziej równomiernego pokrycia. Po zabiegu Adrian otrzymał szczegółowe zalecenia pooperacyjne i rozpoczął proces rekonwalescencji pod opieką zespołu medycznego Estecapelli.',
					),
					array(
						'key'         => 'artur-c',
						'name'        => 'Artur C.',
						'country'     => 'Polska',
						'country_iso' => 'PL',
						'flag'        => '🇵🇱',
						'grafts'      => '3,500',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'QdbOW48YFXk',
						'poster'      => $img( 'pl/artur-c.jpg' ),
						'poster_pos'  => 'center 25%',
						'photo'       => $img( 'pl/artur-c.jpg' ),
						'photo_pos'   => 'center 25%',
						'pre_title'   => 'Druga sesja z dodatkowym zagęszczeniem przedniej linii.',
						'body'        => 'Artur przyjechał z Polski do kliniki Estecapelli, aby poddać się drugiej sesji przeszczepu włosów metodą FUE Vita. Po dokładnej ocenie obszaru dawczego oraz efektów wcześniejszego zabiegu opracowano indywidualny plan leczenia. Podczas zabiegu pobrano maksymalną liczbę graftów możliwą do bezpiecznego pozyskania. Dodatkowe zagęszczenie wykonano w lewej części przedniej linii włosów, natomiast pozostałe grafty równomiernie rozmieszczono w górnej części skóry głowy, aby poprawić ogólną gęstość i uzyskać naturalne pokrycie. Po zakończeniu procedury Artur otrzymał szczegółowe zalecenia pooperacyjne i rozpoczął rekonwalescencję pod opieką zespołu medycznego Estecapelli.',
					),
					array(
						'key'         => 'damian-m',
						'name'        => 'Damian M.',
						'country'     => 'Polska',
						'country_iso' => 'PL',
						'flag'        => '🇵🇱',
						'grafts'      => '2,800',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'mKvNkmI-nG8',
						'poster'      => $img( 'pl/damian-m.jpg' ),
						'poster_pos'  => 'center 28%',
						'poster_transform' => 'translateY(-7%) scale(1.15)',
						'photo'       => $img( 'pl/damian-m.jpg' ),
						'photo_pos'   => 'center 28%',
						'photo_transform' => 'translateY(-7%) scale(1.15)',
						'pre_title'   => 'Naturalny kierunek i równomierne rozmieszczenie graftów.',
						'body'        => 'Damian przyjechał z Polski do kliniki Estecapelli, aby poddać się przeszczepowi włosów metodą FUE Vita. Po dokładnej ocenie obszaru dawczego oraz stopnia utraty włosów opracowano indywidualny plan zabiegu dostosowany do jego potrzeb. Procedurę rozpoczęto od precyzyjnego przygotowania kanałów w obszarze biorczym, aby zapewnić naturalny kierunek oraz odpowiednie rozmieszczenie nowych włosów. Następnie z obszaru dawczego pobrano zaplanowaną liczbę graftów, dostosowaną do jakości włosów i zakresu obszaru wymagającego uzupełnienia. Po zakończeniu zabiegu Damian otrzymał szczegółowe zalecenia pooperacyjne i rozpoczął proces rekonwalescencji pod opieką zespołu medycznego Estecapelli.',
					),
					array(
						'key'         => 'kamil-b',
						'name'        => 'Kamil B.',
						'country'     => 'Polska',
						'country_iso' => 'PL',
						'flag'        => '🇵🇱',
						'grafts'      => '4,000',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'Qpv-NxhS0-w',
						'poster'      => $img( 'pl/kamil-b.jpg' ),
						'poster_pos'  => 'center 25%',
						'photo'       => $img( 'pl/kamil-b.jpg' ),
						'photo_pos'   => 'center 25%',
						'pre_title'   => 'Odbudowa przedniej linii włosów aż po koronę.',
						'body'        => 'Kamil przyjechał z Polski do kliniki Estecapelli, aby poddać się przeszczepowi włosów metodą FUE Vita. Po dokładnej ocenie obszaru dawczego oraz stopnia utraty włosów opracowano indywidualny plan leczenia podzielony na dwie sesje. Podczas pierwszego zabiegu zaplanowano pobranie maksymalnej liczby graftów możliwej do bezpiecznego pozyskania z obszaru dawczego. Implantację rozpoczęto od przedniej linii włosów, a następnie grafty rozmieszczono w kierunku tylnej części skóry głowy, obejmując obszar aż do środkowej części korony. Druga sesja została zalecona w celu uzupełnienia pozostałych obszarów i uzyskania bardziej równomiernej gęstości. Po zabiegu Kamil otrzymał szczegółowe zalecenia pooperacyjne i rozpoczął rekonwalescencję pod opieką zespołu medycznego Estecapelli.',
					),
					array(
						'key'         => 'lukasz-m',
						'name'        => 'Łukasz M.',
						'country'     => 'Polska',
						'country_iso' => 'PL',
						'flag'        => '🇵🇱',
						'grafts'      => '5,000',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'r3kUxv1xwdY',
						'poster'      => $img( 'pl/lukasz-m.jpg' ),
						'poster_pos'  => 'center 40%',
						'photo'       => $img( 'pl/lukasz-m.jpg' ),
						'photo_pos'   => 'center 40%',
						'pre_title'   => 'Gęstsza przednia linia i naturalna oprawa twarzy.',
						'body'        => 'Łukasz przyjechał z Polski do kliniki Estecapelli, aby poddać się kolejnemu przeszczepowi włosów metodą FUE Vita. Po szczegółowej ocenie wcześniejszego zabiegu, obszaru dawczego oraz miejsc wymagających uzupełnienia przygotowano indywidualny plan leczenia. Podczas zabiegu zaplanowano pobranie maksymalnej liczby graftów możliwej do bezpiecznego pozyskania. Największy priorytet nadano przedniej linii włosów, gdzie wykonano gęstszą implantację w celu poprawy jej wyglądu i uzyskania naturalnej oprawy twarzy. Pozostałe grafty rozmieszczono bardziej równomiernie w górnej części skóry głowy oraz w kierunku korony, dostosowując ich liczbę do możliwości obszaru dawczego. Po zakończeniu procedury Łukasz otrzymał szczegółowe zalecenia pooperacyjne i rozpoczął rekonwalescencję pod opieką zespołu medycznego Estecapelli.',
					),
					array(
						'key'         => 'piotr-s',
						'name'        => 'Piotr S.',
						'country'     => 'Polska',
						'country_iso' => 'PL',
						'flag'        => '🇵🇱',
						'grafts'      => '3,500',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'nsefvOOpZlo',
						'poster'      => $img( 'pl/piotr-s.jpg' ),
						'poster_pos'  => 'center 25%',
						'photo'       => $img( 'pl/piotr-s.jpg' ),
						'photo_pos'   => 'center 25%',
						'pre_title'   => 'Zagęszczenie środkowej części głowy i okolicy korony.',
						'body'        => 'Piotr przyjechał z Polski do kliniki Estecapelli, aby poddać się drugiej sesji przeszczepu włosów metodą FUE Vita. Po dokładnej ocenie rezultatów wcześniejszego zabiegu, obszaru dawczego oraz miejsc wymagających dodatkowego zagęszczenia opracowano indywidualny plan leczenia. Podczas zabiegu zaplanowano pobranie maksymalnej liczby graftów możliwej do bezpiecznego pozyskania. Przeszczepione mieszki włosowe rozmieszczono głównie w środkowej części skóry głowy oraz w okolicy korony, aby poprawić ogólną gęstość i uzyskać bardziej równomierne pokrycie. Dodatkowo uzupełniono miejscowe przerzedzenia pozostałe po pierwszej operacji. Po zakończeniu zabiegu Piotr otrzymał szczegółowe zalecenia pooperacyjne i rozpoczął rekonwalescencję pod opieką zespołu medycznego Estecapelli.',
					),
					array(
						'key'         => 'tomasz-t',
						'name'        => 'Tomasz T.',
						'country'     => 'Polska',
						'country_iso' => 'PL',
						'flag'        => '🇵🇱',
						'grafts'      => '4,600',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => '5FzXkv3n36o',
						'poster'      => $img( 'pl/tomasz-t.jpg' ),
						'poster_pos'  => 'center 25%',
						'photo'       => $img( 'pl/tomasz-t.jpg' ),
						'photo_pos'   => 'center 25%',
						'pre_title'   => 'Najgęstsze wszczepienie w strefie numer 1.',
						'body'        => 'Tomasz przyjechał z Polski do kliniki Estecapelli, aby poddać się przeszczepowi włosów metodą FUE Vita. Po dokładnej ocenie obszaru dawczego oraz stopnia przerzedzenia w różnych częściach skóry głowy opracowano indywidualny plan zabiegu, dopasowany do jego potrzeb. Podczas procedury zaplanowano pobranie maksymalnej liczby graftów możliwej do bezpiecznego pozyskania. Najwyższy priorytet nadano obszarowi oznaczonemu numerem 1, gdzie wykonano najgęstsze wszczepienie. W strefie numer 2 grafty rozmieszczono w sposób bardziej równomierny, z umiarkowaną gęstością, natomiast w obszarze numer 3 zaplanowano lżejsze uzupełnienie, aby poprawić ogólne pokrycie i zachować naturalny efekt. Cały zabieg został zaplanowany z uwzględnieniem ogólnej harmonii oraz właściwego rozłożenia graftów. Po zakończeniu procedury Tomasz otrzymał szczegółowe zalecenia pooperacyjne i rozpoczął rekonwalescencję pod opieką zespołu medycznego Estecapelli.',
					),
				),
			),
			'pt' => array(
				'eyebrow'  => 'Histórias reais',
				'headline' => 'Os resultados deles falam mais alto do que qualquer anúncio.',
				'lead'     => 'Ouça, nas suas próprias palavras, como pacientes de todo o mundo descrevem a sua experiência na Estecapelli — da primeira consulta ao resultado a longo prazo.',
				'stories'  => array(
					array(
						'key'         => 'antonello-p',
						'name'        => 'Antonello P.',
						'country'     => 'Itália',
						'country_iso' => 'IT',
						'flag'        => '🇮🇹',
						'grafts'      => '3,000',
						'technique'   => 'DHI Vita',
						'rating'      => 5,
						'video_id'    => 'qIf4jRfYC7w',
						'poster'      => $img( 'pt/antonello-p.jpg' ),
						'poster_pos'  => 'center 30%',
						'photo'       => $img( 'pt/antonello-p.jpg' ),
						'photo_pos'   => 'center 30%',
						'pre_title'   => 'Cobertura densa da região frontal, sem rapar o cabelo.',
						'body'        => 'Antonello veio de Itália até à Estecapelli para realizar o seu transplante capilar com a técnica DHI Vita, sem necessidade de rapar completamente o cabelo. Após uma avaliação detalhada da área doadora e das diferentes zonas afetadas pela queda de cabelo, foi preparado um plano de tratamento personalizado. Durante o procedimento, foi extraído o número máximo de enxertos possível em segurança. As zonas identificadas com os números 1 e 2 receberam prioridade, com uma implantação mais densa para melhorar a cobertura da região frontal e da parte superior do couro cabeludo. Na zona número 3, correspondente à coroa, os enxertos foram distribuídos de forma homogénea para proporcionar uma cobertura equilibrada e natural. Após o procedimento, Antonello recebeu todas as orientações pós-operatórias necessárias e iniciou a sua recuperação com o acompanhamento da equipa médica da Estecapelli.',
					),
					array(
						'key'         => 'daniel-f',
						'name'        => 'Daniel F.',
						'country'     => 'Espanha',
						'country_iso' => 'ES',
						'flag'        => '🇪🇸',
						'grafts'      => '4,200',
						'technique'   => 'Vita',
						'rating'      => 5,
						'video_id'    => 'bfkAbaK8vJk',
						'poster'      => $img( 'pt/daniel-f.jpg' ),
						'poster_pos'  => 'center 30%',
						'photo'       => $img( 'pt/daniel-f.jpg' ),
						'photo_pos'   => 'center 30%',
						'pre_title'   => 'Linha frontal densa para enquadrar melhor o rosto.',
						'body'        => 'Daniel veio de Espanha até à Estecapelli para realizar o seu transplante capilar com a técnica Vita. Após uma avaliação detalhada da área doadora e da extensão da zona com perda de cabelo, foi definido um plano de tratamento personalizado, de acordo com as suas necessidades. Durante o procedimento, foi planeada a extração do número máximo de enxertos possível em segurança. Como a área doadora era mais limitada e a zona a tratar era bastante ampla, a prioridade foi concentrar os folículos na região frontal, onde foi realizada uma implantação mais densa para melhorar a linha capilar e criar um enquadramento mais forte e natural do rosto. Os enxertos foram distribuídos de forma estratégica para obter o melhor aproveitamento possível da área doadora e um resultado equilibrado. Após o procedimento, Daniel recebeu todas as orientações pós-operatórias necessárias e iniciou a sua recuperação com o acompanhamento da equipa médica da Estecapelli.',
					),
					array(
						'key'         => 'diogo-s',
						'name'        => 'Diogo S.',
						'country'     => 'Portugal',
						'country_iso' => 'PT',
						'flag'        => '🇵🇹',
						'grafts'      => '5,000',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'XdAm8xL15Fs',
						'poster'      => $img( 'pt/diogo-s.jpg' ),
						'poster_pos'  => 'center 28%',
						'photo'       => $img( 'pt/diogo-s.jpg' ),
						'photo_pos'   => 'center 28%',
						'pre_title'   => 'Definição reforçada nos primeiros centímetros da linha capilar.',
						'body'        => 'Diogo veio de Portugal até à Estecapelli para realizar o seu transplante capilar com a técnica FUE Vita. Após uma avaliação detalhada da área doadora e da zona afetada pela queda de cabelo, foi definido um plano de tratamento personalizado de acordo com as suas necessidades. Durante o procedimento, foi planeada a extração do número de enxertos necessário para alcançar a melhor cobertura possível. A prioridade foi dada à região frontal, especialmente aos primeiros centímetros da linha capilar, onde foi prevista uma implantação mais densa para melhorar a definição e proporcionar um resultado natural. Os folículos foram distribuídos de forma estratégica para reforçar a parte frontal e criar uma densidade equilibrada, respeitando a estrutura natural do cabelo. Após o procedimento, Diogo recebeu todas as orientações pós-operatórias necessárias e iniciou a sua recuperação com o acompanhamento da equipa médica da Estecapelli.',
					),
					array(
						'key'         => 'jhonne-q',
						'name'        => 'Jhonne Q.',
						'country'     => 'Inglaterra',
						'country_iso' => 'GB-ENG',
						'flag'        => '🏴󠁧󠁢󠁥󠁮󠁧󠁿',
						'grafts'      => '4,750',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => '-bFjkGvMGLU',
						'poster'      => $img( 'pt/jhonne-q.jpg' ),
						'poster_pos'  => 'center 40%',
						'poster_transform' => 'scale(0.84)',
						'photo'       => $img( 'pt/jhonne-q.jpg' ),
						'photo_pos'   => 'center 40%',
						'photo_transform' => 'scale(0.84)',
						'pre_title'   => 'Linha capilar definida e cobertura harmoniosa até à coroa.',
						'body'        => 'Jhonne veio de Inglaterra até à Estecapelli para realizar o seu transplante capilar com a técnica FUE Vita. Após uma avaliação detalhada da área doadora e das diferentes zonas afetadas pela queda de cabelo, foi elaborado um plano de tratamento personalizado. Durante o procedimento, foi planeada a extração do número máximo de enxertos possível em segurança. A implantação começou na região frontal, com maior densidade, para melhorar a definição da linha capilar e proporcionar um enquadramento mais natural do rosto. De acordo com o número de enxertos disponíveis, os folículos restantes foram distribuídos pela parte superior do couro cabeludo e pela zona da coroa, com o objetivo de alcançar uma cobertura equilibrada e harmoniosa. Após o procedimento, Jhonne recebeu todas as orientações pós-operatórias necessárias e iniciou a sua recuperação com o acompanhamento da equipa médica da Estecapelli.',
					),
					array(
						'key'         => 'jose-miguel-f',
						'name'        => 'José Miguel F.',
						'country'     => 'Portugal',
						'country_iso' => 'PT',
						'flag'        => '🇵🇹',
						'grafts'      => '5,500',
						'technique'   => 'DHI Vita',
						'rating'      => 5,
						'video_id'    => '7C8iR1tZtnU',
						'poster'      => $img( 'pt/jose-miguel-f.jpg' ),
						'poster_pos'  => 'center 30%',
						'photo'       => $img( 'pt/jose-miguel-f.jpg' ),
						'photo_pos'   => 'center 30%',
						'pre_title'   => 'Maior densidade na região frontal e no topo da cabeça.',
						'body'        => 'José Miguel veio de Portugal até à Estecapelli para realizar o seu transplante capilar com a técnica DHI Vita. Após uma avaliação detalhada da área doadora e das zonas afetadas pela queda de cabelo, foi elaborado um plano de tratamento personalizado. Durante o procedimento, foi planeada a extração do número máximo de enxertos possível em segurança. A prioridade foi dada à região frontal e à parte superior do couro cabeludo, onde os folículos foram implantados com maior densidade para melhorar a cobertura e proporcionar um resultado mais natural e equilibrado. A distribuição dos enxertos foi cuidadosamente planeada para respeitar a direção natural do cabelo e manter uma transição harmoniosa entre as diferentes áreas. Após o procedimento, José Miguel recebeu todas as orientações pós-operatórias necessárias e iniciou a sua recuperação com o acompanhamento da equipa médica da Estecapelli.',
					),
					array(
						'key'         => 'wellington-p',
						'name'        => 'Wellington P.',
						'country'     => 'Inglaterra',
						'country_iso' => 'GB-ENG',
						'flag'        => '🏴󠁧󠁢󠁥󠁮󠁧󠁿',
						'grafts'      => '5,000',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => 'BlRc3wCMsQg',
						'poster'      => $img( 'pt/wellington-p.jpg' ),
						'poster_pos'  => 'center 30%',
						'photo'       => $img( 'pt/wellington-p.jpg' ),
						'photo_pos'   => 'center 30%',
						'pre_title'   => 'Reforço frontal com acompanhamento dermatológico.',
						'body'        => 'Wellington veio de Inglaterra até à Estecapelli para realizar o seu transplante capilar com a técnica FUE Vita. Após uma avaliação detalhada da área doadora e das zonas afetadas pela queda de cabelo, foi elaborado um plano de tratamento personalizado. Durante o procedimento, foi planeada a extração do número máximo de enxertos possível em segurança. A implantação começou na região frontal e avançou para a parte superior do couro cabeludo, de acordo com a quantidade de folículos disponíveis e com a capacidade da área doadora. Como foram observados sinais de dermatite nas zonas doadora e recetora, Wellington foi também orientado a realizar um acompanhamento dermatológico. Após o procedimento, recebeu todas as recomendações pós-operatórias necessárias e iniciou a sua recuperação com o acompanhamento da equipa médica da Estecapelli.',
					),
					array(
						'key'         => 'antonio-m',
						'name'        => 'António M.',
						'country'     => 'Portugal',
						'country_iso' => 'PT',
						'flag'        => '🇵🇹',
						'grafts'      => '6,200',
						'technique'   => 'FUE Vita',
						'rating'      => 5,
						'video_id'    => '92edrqyOG68',
						'poster'      => $img( 'pt/antonio-m.jpg' ),
						'poster_pos'  => 'center 30%',
						'poster_transform' => 'translateY(-7%) scale(1.15)',
						'photo'       => $img( 'pt/antonio-m.jpg' ),
						'photo_pos'   => 'center 30%',
						'photo_transform' => 'translateY(-7%) scale(1.15)',
						'pre_title'   => 'Zona frontal e central densas, em duas sessões.',
						'body'        => 'António veio de Portugal até à Estecapelli para realizar o seu transplante capilar com a técnica FUE Vita. Após uma avaliação detalhada da área doadora e das zonas com maior rarefação, foi definido um plano de tratamento personalizado, organizado em duas sessões. Durante o procedimento, foi planeada a extração do número máximo de enxertos possível em segurança. A prioridade foi dada à zona frontal e à parte central do couro cabeludo, onde os folículos foram implantados com maior densidade para melhorar a cobertura e proporcionar um resultado natural e harmonioso. Com a segunda sessão, o objetivo é completar o tratamento e reforçar ainda mais a densidade global. Após o procedimento, António recebeu todas as orientações necessárias para o período pós-operatório e iniciou a sua recuperação com o acompanhamento da equipa médica da Estecapelli.',
					),
				),
			),
		);

		// Videos reported as broken must be removed from both the stage and the
		// playlist. Keep the exclusions next to the authored sets so they cannot
		// be reintroduced by an unrelated ACF/shared-option update.
		$excluded_story_keys = array(
			'es' => array( 'tony-a' ),
			'fr' => array( 'alain-c' ),
			'it' => array( 'luigi-r' ),
			'pl' => array( 'artur-c', 'kamil-b' ),
		);

		foreach ( $excluded_story_keys as $language => $keys ) {
			$localized[ $language ]['stories'] = array_values(
				array_filter(
					$localized[ $language ]['stories'],
					function ( $story ) use ( $keys ) {
						return ! in_array( $story['key'], $keys, true );
					}
				)
			);
		}

		return $localized;
	}
}

if ( ! function_exists( 'estecapelli_facilities' ) ) {
	/**
	 * Homepage "Our Facilities" — hotel + clinic editorial cards.
	 *
	 * Image lookup is extension-agnostic: drop `hotel.{png,webp,jpg,jpeg}`
	 * or `clinic.{png,webp,jpg,jpeg}` into /assets/images/facilities/ and
	 * the renderer will find it.
	 *
	 * ACF override: option 'home_facilities' returns the full payload.
	 */
	function estecapelli_facilities() {
		$defaults = estecapelli_facilities_defaults();
		$data     = function_exists( 'get_field' )
			? estecapelli_acf_overlay( $defaults, estecapelli_home_field( 'home_facilities' ) )
			: $defaults;

		/**
		 * Filter the facilities payload.
		 *
		 * The photo wall is reused outside the homepage — the `clinic`
		 * page-builder section drops it into any page — where it needs its own
		 * heading and usually no partner-hotel strip.
		 *
		 * @param array $data Facilities data (eyebrow, headline, lead, gallery, partners, cta).
		 */
		$filtered = apply_filters( 'estecapelli_facilities', $data );

		return is_array( $filtered ) ? $filtered : $data;
	}
}

if ( ! function_exists( 'estecapelli_facilities_defaults' ) ) {
	/** Built-in "Our Facilities" content — the base the ACF editor overlays. */
	function estecapelli_facilities_defaults() {
		$img     = get_template_directory_uri() . '/assets/images/';
		$contact = home_url( '/en/contact' );

		return array(
			'eyebrow'  => __( 'Our Clinic', 'estecapelli' ),
			'headline' => __( 'Step inside our Istanbul clinic', 'estecapelli' ),
			'lead'     => __( 'A Ministry-of-Health licensed, hospital-grade facility in the heart of Istanbul — modern operation rooms, sterile theatres and a permanent on-site medical team.', 'estecapelli' ),
			'cta'      => array(
				'label' => __( 'Book a Free Consultation', 'estecapelli' ),
				'url'   => $contact,
			),

			// Mixed photo + video gallery of the clinic. type: image | video
			// (video opens the shared patient-stories lightbox).
			// Big video tile (left blank for now — swap in the clinic video later),
			// then four room tiles. Each room tile carries a gallery of photos:
			// the first is the cover; clicking opens the lightbox to browse them.
			'gallery' => array(
				array( 'type' => 'video', 'image' => $img . 'facilities/clinic-cover.webp', 'video' => 'uP3r9sn-EtM', 'caption' => __( 'Clinic walkthrough', 'estecapelli' ) ),
				array(
					'type'    => 'image',
					'caption' => __( 'Hair Transplant Surgery Room', 'estecapelli' ),
					'images'  => array(
						$img . 'clinic/surgery/surgery-1.webp',
						$img . 'clinic/surgery/surgery-2.webp',
						$img . 'clinic/surgery/surgery-3.webp',
						$img . 'clinic/surgery/surgery-4.webp',
						$img . 'clinic/surgery/surgery-5.webp',
					),
				),
				array(
					'type'    => 'image',
					'caption' => __( 'TrichoLab Room', 'estecapelli' ),
					'images'  => array(
						$img . 'clinic/tricolab/tricolab-1.webp',
						$img . 'clinic/tricolab/tricolab-2.webp',
					),
				),
				array(
					'type'    => 'image',
					'caption' => __( 'Lobby', 'estecapelli' ),
					'images'  => array(
						$img . 'clinic/lobby/lobby-1.webp',
						$img . 'clinic/lobby/lobby-2.webp',
						$img . 'clinic/lobby/lobby-3.webp',
					),
				),
				array(
					'type'    => 'image',
					'caption' => __( 'Dental Clinic', 'estecapelli' ),
					'images'  => array(
						$img . 'clinic/dental/dental-1.webp',
					),
				),
			),

			// Partner hotels — a rotating strip. Add 'image' => url to a logo entry
			// to show a real logo instead of the text wordmark. 'stars' shows a small
			// rating under the name (0/omit = hide). Source: partner-hotels sheet.
			'partners' => array(
				'title' => __( 'Our partner hotels', 'estecapelli' ),
				'logos' => array(
					array( 'label' => 'Hilton',             'stars' => 5, 'image' => $img . 'hotels/hilton.webp' ),
					array( 'label' => 'Grand Cevahir',      'stars' => 5, 'image' => $img . 'hotels/grand-cevahir.webp' ),
					array( 'label' => 'Crowne Plaza',       'stars' => 5, 'image' => $img . 'hotels/crowne-plaza.webp' ),
					array( 'label' => 'Craton',             'stars' => 5, 'image' => $img . 'hotels/craton.webp' ),
					array( 'label' => 'The Elysium Taksim', 'stars' => 5, 'image' => $img . 'hotels/elysium.webp' ),
					array( 'label' => 'La Quinta',          'stars' => 5, 'image' => $img . 'hotels/la-quinta.webp' ),
					array( 'label' => 'Days Inn',           'stars' => 4, 'image' => $img . 'hotels/days-inn.webp' ),
					array( 'label' => 'Naz City',           'stars' => 4, 'image' => $img . 'hotels/naz-city.webp' ),
					array( 'label' => 'Perahill',           'stars' => 4, 'image' => $img . 'hotels/perahill.webp' ),
					array( 'label' => 'Halifaks',           'stars' => 4, 'image' => $img . 'hotels/halifaks.webp' ),
					array( 'label' => 'Urban',              'stars' => 4, 'image' => $img . 'hotels/urban.webp' ),
					array( 'label' => 'Boursier',           'stars' => 4, 'image' => $img . 'hotels/boursier.webp' ),
				),
			),
		);
	}
}

if ( ! function_exists( 'estecapelli_resolve_image' ) ) {
	/**
	 * Find an image under /assets/images/{folder}/{base}.{png|webp|jpg|jpeg}.
	 * Returns the URL, or '' if no candidate exists.
	 */
	function estecapelli_resolve_image( $folder, $base ) {
		$dir = get_template_directory() . '/assets/images/' . $folder . '/';
		$uri = get_template_directory_uri() . '/assets/images/' . $folder . '/';
		foreach ( array( 'png', 'webp', 'jpg', 'jpeg' ) as $ext ) {
			if ( file_exists( $dir . $base . '.' . $ext ) ) {
				return $uri . $base . '.' . $ext;
			}
		}
		return '';
	}
}

if ( ! function_exists( 'estecapelli_brand_mark' ) ) {
	/**
	 * Render the brand mark (logo image if present, else styled text wordmark).
	 * Picks the first available file from /assets/images/ in this order:
	 *   logo.svg, logo-horizontal.svg, logo.png, logo-horizontal.png
	 *
	 * @param string $context 'header' or 'footer'.
	 */
	function estecapelli_brand_mark( $context = 'header' ) {
		$base_dir   = get_template_directory() . '/assets/images/';
		$base_uri   = get_template_directory_uri() . '/assets/images/';

		$candidates = array( 'logo.webp', 'logo.png' );

		$logo_url = '';
		foreach ( $candidates as $file ) {
			if ( file_exists( $base_dir . $file ) ) {
				$logo_url = $base_uri . $file;
				break;
			}
		}

		$img_class  = ( 'footer' === $context ) ? 'site-footer__logo' : 'brand-logo';
		$text_class = ( 'footer' === $context ) ? 'site-footer__wordmark' : 'brand-wordmark';

		if ( $logo_url ) {
			$is_footer = ( 'footer' === $context );
			printf(
				'<img class="%1$s" src="%2$s" alt="%3$s" width="%4$d" height="%5$d" />',
				esc_attr( $img_class ),
				esc_url( $logo_url ),
				esc_attr( get_bloginfo( 'name' ) ),
				$is_footer ? 210 : 170,
				$is_footer ? 60  : 48
			);
			return;
		}

		printf(
			'<span class="%1$s"><span>Este</span><span>capelli</span></span>',
			esc_attr( $text_class )
		);
	}
}

if ( ! function_exists( 'estecapelli_wrap_content_tables' ) ) {
	/**
	 * Wrap each table in a rendered article body in a scroll container.
	 *
	 * Articles are written with plain <table> markup and no classes. Without a
	 * wrapper a wide table cannot scroll on its own on a phone, so it either
	 * squeezes its cells together or pushes the page sideways.
	 *
	 * @param string $html Rendered content (already run through the_content filters).
	 * @return string
	 */
	function estecapelli_wrap_content_tables( $html ) {
		if ( ! is_string( $html ) || false === stripos( $html, '<table' ) ) {
			return (string) $html;
		}
		return preg_replace(
			'#<table\b.*?</table>#is',
			'<div class="single-post__table">$0</div>',
			$html
		);
	}
}

/**
 * Doctors removed from the site, by slug (the same slug in every language).
 * The roster hides them everywhere, and Tools → New Doctors moves every
 * language's copy to the trash. Do not add these doctors back.
 *
 * @return string[]
 */
function estecapelli_retired_doctor_slugs() {
	return array( 'op-dr-ali-durmus', 'op-dr-hasan-celik' );
}

/**
 * Mehmet Hanifi Kutlar's title, fixed at render time in every language.
 *
 * His title is "Medical Director & Co-Founder" (user decision, 2026-12-01). The
 * doctor posts on live still hold the older "Hair Transplant Specialist &
 * Co-Founder", and the doctor importers never overwrite a live position, so
 * the roster and the profile page swap it here instead. Matching is by name,
 * so the static roster fallback is covered as well as the doctor posts.
 *
 * @param string $name     Doctor name as displayed.
 * @param string $position Position as stored.
 * @return string
 */
function estecapelli_doctor_display_position( $name, $position ) {
	if ( false === stripos( (string) $name, 'Kutlar' ) ) {
		return $position;
	}

	$labels = array(
		'en' => 'Medical Director & Co-Founder',
		'tr' => 'Tıbbi Direktör ve Kurucu Ortak',
		'fr' => 'Directeur médical et cofondateur',
		'it' => 'Direttore medico e cofondatore',
		'es' => 'Director médico y cofundador',
		'pt' => 'Diretor médico e cofundador',
		'pl' => 'Dyrektor medyczny i współzałożyciel',
		'ro' => 'Director medical și cofondator',
	);

	$lang = function_exists( 'estecapelli_request_language_code' ) ? estecapelli_request_language_code() : '';
	if ( '' === $lang ) {
		$lang = strtolower( (string) apply_filters( 'wpml_current_language', null ) );
		$lang = 'pt-pt' === $lang ? 'pt' : $lang;
	}

	return $labels[ $lang ] ?? $labels['en'];
}

/**
 * Team member name => bundled portrait file in assets/images/team/.
 *
 * Used by the Our Team grid (template-parts/sections/team.php) when a card has
 * no uploaded photo or photo URL, and by the admin runner that fills the URL
 * into the live rows. Front end and admin both load this file.
 *
 * @return string[]
 */
function estecapelli_team_photo_map() {
	return array( 'Sandra' => 'sandra.webp' );
}

/**
 * Kutlar's résumé text: "hair-transplant specialist" becomes Medical Director.
 *
 * The bio and credentials on the live doctor posts still carry the old
 * wording and the importers never overwrite them, so the profile page swaps
 * the phrases here. Each phrase is unique to its language, so one map covers
 * all eight; typographic apostrophes and HTML entities are matched too.
 *
 * @param string       $name  Doctor name as displayed.
 * @param string|array $value Bio string, or credentials (strings or rows).
 * @return string|array
 */
function estecapelli_doctor_display_text( $name, $value ) {
	if ( false === stripos( (string) $name, 'Kutlar' ) ) {
		return $value;
	}
	if ( is_array( $value ) ) {
		foreach ( $value as $k => $v ) {
			$value[ $k ] = estecapelli_doctor_display_text( $name, $v );
		}
		return $value;
	}
	if ( ! is_string( $value ) || '' === $value ) {
		return $value;
	}

	$pairs = array(
		'is a hair-transplant specialist and co-founder of Estecapelli' => 'is the Medical Director and co-founder of Estecapelli',
		'Hair-transplant specialist — trainer of specialists worldwide' => 'Medical Director — trainer of hair-transplant specialists worldwide',
		'es especialista en trasplante capilar y cofundador de Estecapelli' => 'es director médico y cofundador de Estecapelli',
		'Especialista en trasplante capilar — formador de profesionales a escala internacional' => 'Director médico — formador de especialistas en trasplante capilar a escala internacional',
		'est spécialiste de la greffe de cheveux et cofondateur d\'Estecapelli' => 'est directeur médical et cofondateur d\'Estecapelli',
		'Spécialiste de la greffe de cheveux — formateur de spécialistes à l\'international' => 'Directeur médical — formateur de spécialistes de la greffe de cheveux à l\'international',
		'è specialista in trapianto di capelli e cofondatore di Estecapelli' => 'è direttore medico e cofondatore di Estecapelli',
		'Specialista in trapianto di capelli — formatore di professionisti a livello internazionale' => 'Direttore medico — formatore di specialisti in trapianto di capelli a livello internazionale',
		'jest specjalistą przeszczepu włosów i współzałożycielem Estecapelli' => 'jest dyrektorem medycznym i współzałożycielem Estecapelli',
		'Specjalista przeszczepu włosów — szkoli specjalistów na całym świecie' => 'Dyrektor medyczny — szkoli specjalistów przeszczepu włosów na całym świecie',
		'é especialista em transplante capilar e cofundador da Estecapelli' => 'é diretor médico e cofundador da Estecapelli',
		'Especialista em transplante capilar — formador de profissionais à escala internacional' => 'Diretor médico — formador de especialistas em transplante capilar à escala internacional',
		'este un specialist în transplant de păr și cofondator al Estecapelli' => 'este directorul medical și cofondatorul Estecapelli',
		'Specialist în transplant de păr — trainer de specialiști la nivel mondial' => 'Director medical — trainer de specialiști în transplant de păr la nivel mondial',
		'saç ekimi uzmanı ve Estecapelli\'nin kurucu ortağıdır' => 'Estecapelli\'nin tıbbi direktörü ve kurucu ortağıdır',
		'Saç ekimi uzmanı — uluslararası uzman eğitimi' => 'Tıbbi Direktör — uluslararası saç ekimi uzmanı eğitimi',
	);

	foreach ( $pairs as $old => $new ) {
		foreach ( array( "'", '’', '&#039;', '&#8217;' ) as $apos ) {
			$value = str_replace( str_replace( "'", $apos, $old ), str_replace( "'", $apos, $new ), $value );
		}
	}
	return $value;
}
