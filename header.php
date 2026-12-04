<?php
/**
 * The header for the theme.
 *
 * @package Estecapelli
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php estecapelli_gtm_head(); ?>
	<?php // DM Sans is self-hosted (see estecapelli_font_face_css) — no Google
	      // Fonts preconnect needed any more. ?>
	<?php // intl-tel-input (phone field CSS + JS) is the last third party left on
	      // the page — open the connection early rather than paying DNS+TLS when
	      // the parser reaches it. ?>
	<link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin />
	<?php // YouTube poster frames (patient stories, ~19 on the homepage). ?>
	<link rel="dns-prefetch" href="//i.ytimg.com" />
	<?php
	// The homepage LCP is the first patient photo in hero slide 1 (the expert
	// slide). It sits far down the document, so even an eager <img> is only
	// discovered once the parser gets past the header, nav and language menu.
	// Preloading starts the fetch in the very first round trip. Only on the
	// homepage (any language). (This used to preload the Exosome/VITA covers, which moved to
	// slide 2 — off screen at load — so they stole bandwidth from the real LCP.)
	if ( ( is_front_page() || is_page_template( 'home-page.php' ) ) && function_exists( 'estecapelli_hero_results' ) ) {
		$hero_results = estecapelli_hero_results();
		$hero_first   = $hero_results[0] ?? null;
		if ( $hero_first && ! empty( $hero_first['srcset'] ) ) {
			printf(
				"\t<link rel=\"preload\" as=\"image\" href=\"%s\" imagesrcset=\"%s\" imagesizes=\"%s\" fetchpriority=\"high\" />\n",
				esc_url( $hero_first['after'] ),
				esc_attr( $hero_first['srcset'] ),
				esc_attr( estecapelli_hero_result_sizes() )
			);
		} elseif ( $hero_first ) {
			printf( "\t<link rel=\"preload\" as=\"image\" href=\"%s\" fetchpriority=\"high\" />\n", esc_url( $hero_first['after'] ) );
		}
	}
	?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php estecapelli_gtm_body(); ?>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'estecapelli' ); ?></a>

<?php
$header_languages = estecapelli_header_languages();
$current_language = reset( $header_languages );
foreach ( $header_languages as $header_language ) {
	if ( ! empty( $header_language['active'] ) ) {
		$current_language = $header_language;
		break;
	}
}
$current_language_slug = estecapelli_indexed_language_code( $current_language['language_code'] ?? 'en' );
$current_language_code = strtoupper( $current_language_slug );
$current_language_name = (string) ( $current_language['native_name'] ?? $current_language_code );
$current_language_flag = (string) ( $current_language['country_flag_url'] ?? '' );
$language_home_url     = estecapelli_language_root_url( $current_language_slug );
?>

<header class="site-header" data-site-header>

	<div class="mainbar">
		<div class="mainbar-inner">

			<a class="brand-link" href="<?php echo esc_url( $language_home_url ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php estecapelli_brand_mark( 'header' ); ?>
			</a>

			<nav class="site-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'estecapelli' ); ?>" data-site-nav>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'site-nav__list',
						'fallback_cb'    => 'estecapelli_primary_menu_fallback',
						'walker'         => new Estecapelli_Walker_Nav_Menu(),
						'depth'          => 2,
					)
				);
				?>

				<a class="btn btn-primary site-nav__mobile-cta" href="<?php echo esc_url( estecapelli_nav_url( '/en/contact' ) ); ?>">
					<?php esc_html_e( 'Free Consultation', 'estecapelli' ); ?>
				</a>
			</nav>

			<div class="mainbar-actions">
				<div class="lang-switch" data-lang-switch>
					<button
						type="button"
						class="lang-switch__toggle"
						aria-expanded="false"
						aria-controls="header-language-menu"
						aria-label="<?php echo esc_attr( sprintf( __( 'Choose language. Current language: %s', 'estecapelli' ), $current_language_name ) ); ?>"
					>
						<?php if ( $current_language_flag ) : ?>
							<img class="lang-switch__current-flag" src="<?php echo esc_url( $current_language_flag ); ?>" width="20" height="14" alt="" loading="eager" decoding="async" data-no-lazy="1" />
						<?php else : ?>
							<?php estecapelli_icon( 'globe', array( 'width' => 16, 'height' => 16 ) ); ?>
						<?php endif; ?>
						<span class="lang-switch__current"><?php echo esc_html( $current_language_code ); ?></span>
						<?php estecapelli_icon( 'chevron-down', array( 'width' => 12, 'height' => 12, 'class' => 'chev' ) ); ?>
					</button>
					<ul class="lang-switch__menu" id="header-language-menu" hidden>
						<?php foreach ( $header_languages as $language ) :
							$code      = sanitize_key( $language['language_code'] ?? '' );
							$name      = (string) ( $language['native_name'] ?? strtoupper( $code ) );
							$url       = (string) ( $language['url'] ?? '' );
							$is_active = ! empty( $language['active'] );
							$flag      = (string) ( $language['country_flag_url'] ?? '' );
							?>
							<li class="<?php echo $is_active ? 'is-active' : ''; ?>">
								<a
									href="<?php echo esc_url( $url ); ?>"
									lang="<?php echo esc_attr( $code ); ?>"
									hreflang="<?php echo esc_attr( $code ); ?>"
									<?php echo $is_active ? 'aria-current="page"' : ''; ?>
								>
									<?php if ( $flag ) : ?>
										<img class="lang-switch__flag" src="<?php echo esc_url( $flag ); ?>" width="18" height="12" alt="" loading="eager" decoding="async" data-no-lazy="1" />
									<?php endif; ?>
									<span class="lang-code"><?php echo esc_html( strtoupper( $code ) ); ?></span>
									<span class="lang-switch__name"><?php echo esc_html( $name ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="mainbar-cta">
					<a class="btn btn-primary" href="<?php echo esc_url( estecapelli_nav_url( '/en/contact' ) ); ?>">
						<?php esc_html_e( 'Free Consultation', 'estecapelli' ); ?>
						<?php estecapelli_icon( 'arrow-right', array( 'width' => 16, 'height' => 16 ) ); ?>
					</a>
				</div>

				<button
					class="nav-toggle"
					type="button"
					aria-expanded="false"
					aria-controls="primary-nav"
					aria-label="<?php esc_attr_e( 'Toggle menu', 'estecapelli' ); ?>"
					data-nav-toggle
				>
					<?php estecapelli_icon( 'menu',  array( 'width' => 24, 'height' => 24, 'class' => 'icon-open' ) ); ?>
					<?php estecapelli_icon( 'close', array( 'width' => 24, 'height' => 24, 'class' => 'icon-close' ) ); ?>
				</button>
			</div>

		</div>
	</div>
</header>

<main id="main" class="site-main">
