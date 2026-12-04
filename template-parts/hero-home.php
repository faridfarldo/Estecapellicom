<?php
/**
 * Homepage hero — 3-slide carousel.
 *
 *   Slide 1 (default): "most experienced" expert slide with patient photo + reviews badge.
 *   Slide 2: interactive Exosome/VITA diagonal split (estecapelli_signature_split).
 *   Slide 3: Estecapelli Dental — a full-bleed patient portrait with animated copy.
 *
 * The expert slide reads from estecapelli_hero_slides(). Arrows + dots.
 *
 * @package Estecapelli
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$split  = estecapelli_signature_split();
$intro  = $split['intro'];
$panels = $split['panels'];

$slides = estecapelli_hero_slides();
$exp    = $slides['expert'];

// Patient before/after sets that rotate in this slide (see
// estecapelli_hero_results() in inc/template-tags.php).
$results = estecapelli_hero_results();
?>

<section class="hero-x" aria-label="<?php esc_attr_e( 'Highlights', 'estecapelli' ); ?>" data-hero-carousel>
	<div class="hero-x__viewport">
		<div class="hero-x__track" data-hero-track>

			<!-- ===== Slide 1 — Most experienced (default) ===== -->
			<div class="hero-x__slide hero-x__slide--expert" data-hero-slide data-hero-title="<?php esc_attr_e( 'World-Class Experience', 'estecapelli' ); ?>" data-hero-thumb="<?php echo esc_url( estecapelli_hero_thumb( $results[0]['srcset'] ? str_replace( 'after-920.webp', 'after-480.webp', $results[0]['after'] ) : ( $results[0]['after'] ?? $exp['photo'] ) ) ); ?>">
				<div class="hero-x__bg" aria-hidden="true">
					<span class="hero-x__glow hero-x__glow--a"></span>
					<span class="hero-x__glow hero-x__glow--b"></span>
				</div>

				<div class="shell hero-exp">
					<div class="hero-exp__copy">
						<?php if ( ! empty( $exp['eyebrow'] ) ) : ?>
							<span class="hero-exp__eyebrow"><?php echo esc_html( $exp['eyebrow'] ); ?></span>
						<?php endif; ?>
						<h1 class="hero-exp__title"><?php echo esc_html( $exp['headline'] ); ?></h1>
						<p class="hero-exp__lead"><?php echo esc_html( $exp['body'] ); ?></p>
						<?php if ( ! empty( $exp['cta']['url'] ) ) : ?>
							<a class="btn btn-accent btn-lg" href="<?php echo esc_url( $exp['cta']['url'] ); ?>">
								<?php echo esc_html( $exp['cta']['label'] ); ?>
								<?php estecapelli_icon( 'arrow-right', array( 'width' => 18, 'height' => 18 ) ); ?>
							</a>
						<?php endif; ?>
					</div>

					<div class="hero-exp__media" data-hero-results="<?php echo esc_attr( wp_json_encode( $results ) ); ?>">
						<figure class="hero-exp__photo">
							<img data-result-after src="<?php echo esc_url( $results[0]['after'] ); ?>"<?php if ( $results[0]['srcset'] ) : ?> srcset="<?php echo esc_attr( $results[0]['srcset'] ); ?>" sizes="<?php echo esc_attr( estecapelli_hero_result_sizes() ); ?>"<?php endif; ?> width="460" height="613" alt="<?php esc_attr_e( 'Estecapelli patient result', 'estecapelli' ); ?>" style="object-position: <?php echo esc_attr( $results[0]['pos'] ); ?>;<?php if ( 1.0 !== (float) $results[0]['scale'] ) : ?> transform: scale(<?php echo esc_attr( $results[0]['scale'] ); ?>); transform-origin: <?php echo esc_attr( $results[0]['origin'] ); ?>;<?php endif; ?>" loading="eager" fetchpriority="high" decoding="async" />

							<?php if ( ! empty( $exp['badge'] ) ) : ?>
								<span class="hero-exp__reviews">
									<span class="hero-exp__stars" aria-hidden="true">
										<?php for ( $i = 0; $i < 5; $i++ ) {
											estecapelli_icon( 'star', array( 'width' => 14, 'height' => 14 ) );
										} ?>
									</span>
									<strong><?php echo esc_html( $exp['badge']['value'] ); ?></strong>
									<span><?php echo esc_html( $exp['badge']['label'] ); ?></span>
								</span>
							<?php endif; ?>
						</figure>

						<div class="hero-exp__controls">
							<button type="button" class="hero-exp__arrow" data-result-prev aria-label="<?php esc_attr_e( 'Previous patient', 'estecapelli' ); ?>">
								<?php estecapelli_icon( 'chevron-left', array( 'width' => 20, 'height' => 20 ) ); ?>
							</button>
							<div class="hero-exp__ba">
								<figure>
									<img data-result-b1 src="<?php echo esc_url( $results[0]['b1'] ); ?>" alt="" decoding="async" />
									<figcaption><?php esc_html_e( 'Before', 'estecapelli' ); ?></figcaption>
								</figure>
								<figure>
									<img data-result-b2 src="<?php echo esc_url( $results[0]['b2'] ); ?>" alt="" decoding="async" />
									<figcaption><?php esc_html_e( 'Before', 'estecapelli' ); ?></figcaption>
								</figure>
							</div>
							<button type="button" class="hero-exp__arrow" data-result-next aria-label="<?php esc_attr_e( 'Next patient', 'estecapelli' ); ?>">
								<?php estecapelli_icon( 'chevron-right', array( 'width' => 20, 'height' => 20 ) ); ?>
							</button>
						</div>

						<?php if ( ! empty( $exp['years'] ) ) : ?>
							<span class="hero-exp__seal" aria-hidden="true">
								<small><?php echo esc_html( $exp['years']['from'] ); ?></small>
								<strong>ESTECAPELLI</strong>
								<small><?php echo esc_html( $exp['years']['label'] ); ?></small>
								<small><?php echo esc_html( $exp['years']['to'] ); ?></small>
							</span>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<!-- ===== Slide 2 — Exosome / VITA split ===== -->
			<div class="hero-x__slide" data-hero-slide data-hero-title="<?php esc_attr_e( 'Signature Methods', 'estecapelli' ); ?>" data-hero-thumb="<?php echo esc_url( estecapelli_hero_thumb( $panels['exosome']['cover'] ?? '' ) ); ?>">
				<div class="hero-split" aria-labelledby="hero-split-title">

					<div class="hero-split__bg" aria-hidden="true">
						<span class="hero-split__glow hero-split__glow--a"></span>
						<span class="hero-split__glow hero-split__glow--b"></span>
						<span class="hero-split__grid"></span>
					</div>

					<?php
					// Compact header: just the headline + a small "tap to play" cue.
					// The eyebrow, marketing lead and the old "Learn more" button were
					// removed so the interactive Exosome/VITA stage below gets the
					// height — the panels themselves are the call to action.
					$hs_hint = ! empty( $intro['hint'] ) ? $intro['hint'] : __( 'Select a method to play', 'estecapelli' );
					?>
					<div class="shell hero-split__intro">
						<h2 id="hero-split-title" class="hero-split__headline"><?php echo esc_html( $intro['headline'] ); ?></h2>
						<span class="hero-split__hint">
							<?php estecapelli_icon( 'sparkles', array( 'width' => 14, 'height' => 14 ) ); ?>
							<?php echo esc_html( $hs_hint ); ?>
						</span>
					</div>

					<div class="hero-split__stage" data-split-stage data-split-active="">
						<?php foreach ( $panels as $key => $p ) : ?>
							<div class="hero-split__panel hero-split__panel--<?php echo esc_attr( $key ); ?>" data-split-panel="<?php echo esc_attr( $key ); ?>" data-open="false">

								<?php if ( ! empty( $p['cover'] ) ) : ?>
									<?php
									// Slide 2, off screen at load. Native lazy loading still fetched
									// these (the slide is only one screen to the right), so the src
									// waits in data-hero-defer until the first visitor input
									// (initHeroDeferredImages in main.js).
									?>
									<img class="hero-split__cover" data-hero-defer="<?php echo esc_url( $p['cover'] ); ?>" alt="<?php echo esc_attr( $p['name'] . ' ' . $p['tag'] ); ?>" decoding="async" />
								<?php endif; ?>

								<?php if ( ! empty( $p['video'] ) ) : ?>
									<div class="hero-split__video" data-split-video data-video-id="<?php echo esc_attr( $p['video'] ); ?>" aria-hidden="true"></div>
									<button type="button" class="hero-split__close" data-split-close="<?php echo esc_attr( $key ); ?>" aria-label="<?php esc_attr_e( 'Close video', 'estecapelli' ); ?>">&times;</button>
								<?php endif; ?>

								<span class="hero-split__scrim" aria-hidden="true"></span>
								<span class="hero-split__seam" aria-hidden="true"></span>

								<?php if ( ! empty( $p['video'] ) ) : ?>
									<span class="hero-split__play" aria-hidden="true">
										<?php estecapelli_icon( 'play', array( 'width' => 22, 'height' => 22 ) ); ?>
									</span>
								<?php endif; ?>

								<button type="button" class="hero-split__toggle" data-split-toggle="<?php echo esc_attr( $key ); ?>" aria-pressed="false">
									<span class="sr-only"><?php
										/* translators: %s: technique name. */
										printf( esc_html__( 'Play %s video', 'estecapelli' ), esc_html( $p['name'] ) );
									?></span>
								</button>

								<div class="hero-split__content">
									<span class="hero-split__name">
										<?php echo esc_html( $p['name'] ); ?><sup class="hero-split__tm"><?php echo esc_html( $p['trademark'] ); ?></sup>
										<span class="hero-split__tag"><?php echo esc_html( $p['tag'] ); ?></span>
									</span>
								</div>
							</div>
						<?php endforeach; ?>
					</div>


				</div>
			</div>

			<!-- ===== Slide 3 — Estecapelli Dental (full-bleed photo) ===== -->
			<?php
			// Full-screen patient portrait: the smile is the hero. Subject sits on
			// the left, so the copy + CTA sit over the dark negative space on the
			// right. Entrance animations replay each time the slide becomes active.
			$dental_img    = get_template_directory_uri() . '/assets/images/hero/dental-hero.webp';
			$dental_before = get_template_directory_uri() . '/assets/images/hero/dental-before.webp';
			$dental_cta    = estecapelli_indexed_url( '/en/dental-treatment' );
			?>
			<div class="hero-x__slide hero-x__slide--dental" data-hero-slide data-hero-title="<?php esc_attr_e( 'Estecapelli Dental', 'estecapelli' ); ?>" data-hero-thumb="<?php echo esc_url( estecapelli_hero_thumb( $dental_img ) ); ?>">
				<?php // Off screen at load: src waits for the first visitor input (see slide 2). ?>
				<img class="hero-dnt__bg" data-hero-defer="<?php echo esc_url( $dental_img ); ?>" alt="<?php esc_attr_e( 'Estecapelli dental patient smiling', 'estecapelli' ); ?>" decoding="async" />
				<span class="hero-dnt__scrim" aria-hidden="true"></span>

				<figure class="hero-dnt__before" aria-hidden="true">
					<img data-hero-defer="<?php echo esc_url( $dental_before ); ?>" alt="" decoding="async" />
					<figcaption><?php esc_html_e( 'Before', 'estecapelli' ); ?></figcaption>
				</figure>

				<div class="shell hero-dnt">
					<div class="hero-dnt__copy">
						<span class="hero-dnt__eyebrow">
							<?php estecapelli_icon( 'sparkles', array( 'width' => 14, 'height' => 14 ) ); ?>
							<?php esc_html_e( 'Estecapelli Dental', 'estecapelli' ); ?>
						</span>
						<h2 class="hero-dnt__title"><?php esc_html_e( 'A Smile Designed Around You', 'estecapelli' ); ?></h2>
						<p class="hero-dnt__lead"><?php esc_html_e( 'Hollywood smiles, veneers and full-mouth restorations — crafted by our specialists for a natural, confident result that lasts.', 'estecapelli' ); ?></p>
						<ul class="hero-dnt__points">
							<li><?php estecapelli_icon( 'check-circle', array( 'width' => 18, 'height' => 18 ) ); ?><?php esc_html_e( 'Hollywood Smile & porcelain veneers', 'estecapelli' ); ?></li>
							<li><?php estecapelli_icon( 'check-circle', array( 'width' => 18, 'height' => 18 ) ); ?><?php esc_html_e( 'Implants & full-mouth restoration', 'estecapelli' ); ?></li>
							<li><?php estecapelli_icon( 'check-circle', array( 'width' => 18, 'height' => 18 ) ); ?><?php esc_html_e( 'One trusted clinic, all-inclusive care', 'estecapelli' ); ?></li>
						</ul>
						<a class="btn btn-accent btn-lg" href="<?php echo esc_url( $dental_cta ); ?>">
							<?php esc_html_e( 'Explore Dental Treatments', 'estecapelli' ); ?>
							<?php estecapelli_icon( 'arrow-right', array( 'width' => 18, 'height' => 18 ) ); ?>
						</a>
					</div>
				</div>
			</div>

		</div>
	</div>

	<button type="button" class="hero-x__nav hero-x__nav--prev" data-hero-prev aria-label="<?php esc_attr_e( 'Previous slide', 'estecapelli' ); ?>">
		<span class="hero-x__nav-thumb" data-hero-prev-thumb aria-hidden="true"></span>
		<span class="hero-x__nav-chevron"><?php estecapelli_icon( 'chevron-left', array( 'width' => 24, 'height' => 24 ) ); ?></span>
	</button>
	<button type="button" class="hero-x__nav hero-x__nav--next" data-hero-next aria-label="<?php esc_attr_e( 'Next slide', 'estecapelli' ); ?>">
		<span class="hero-x__nav-thumb" data-hero-next-thumb aria-hidden="true"></span>
		<span class="hero-x__nav-chevron"><?php estecapelli_icon( 'chevron-right', array( 'width' => 24, 'height' => 24 ) ); ?></span>
	</button>

	<div class="hero-x__dots" role="tablist" aria-label="<?php esc_attr_e( 'Choose slide', 'estecapelli' ); ?>">
		<?php for ( $i = 0; $i < 3; $i++ ) : ?>
			<button type="button" class="hero-x__dot" data-hero-dot="<?php echo (int) $i; ?>" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-label="<?php
				/* translators: %d: slide number. */
				printf( esc_attr__( 'Slide %d', 'estecapelli' ), (int) $i + 1 );
			?>"></button>
		<?php endfor; ?>
	</div>
</section>
