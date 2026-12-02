<?php
/**
 * Tools → SEO Meta Sync.
 *
 * Copies the titles, meta descriptions and focus keywords in
 * inc/data/seo-meta/{lang}.json into each page's own Rank Math fields, so they
 * show (and can be edited) in the Rank Math box in the editor.
 *
 * The front end already prints the same copy at render time (inc/seo-meta.php),
 * so running this changes nothing a visitor or Google sees. What it changes is
 * the editor: the fields stop being empty and Rank Math scores the page
 * against the focus keyword.
 *
 * Fill-blanks only: a field that already holds text is never overwritten, so
 * it is safe to press again after anyone edits a page by hand.
 *
 * Pages are matched by their public URL: every published page, treatment,
 * doctor and blog category in every language is asked for its permalink, and
 * that path is looked up in the language's JSON. Anything in the JSON that no
 * post or term produced is listed on the screen instead of being guessed.
 *
 * @package Estecapelli
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'estecapelli_register_seo_meta_sync' );
/** Register the screen under Tools. */
function estecapelli_register_seo_meta_sync() {
	add_management_page(
		__( 'SEO Meta Sync', 'estecapelli' ),
		__( 'SEO Meta Sync', 'estecapelli' ),
		'manage_options',
		'estecapelli-seo-meta-sync',
		'estecapelli_render_seo_meta_sync'
	);
}

/**
 * Every published page, treatment, doctor and blog category with its public
 * language and path.
 *
 * @return array<int,array{kind:string,id:int,lang:string,path:string,label:string}>
 */
function estecapelli_seo_meta_sync_objects() {
	global $wpdb;

	$objects   = array();
	$languages = array();
	$table     = $wpdb->prefix . 'icl_translations';

	// Language of each element straight from WPML's table, so the admin
	// language switcher cannot hide any of them.
	if ( defined( 'ICL_SITEPRESS_VERSION' ) ) {
		$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			"SELECT element_id, element_type, language_code FROM {$table}
			 WHERE element_type IN ('post_page','post_treatment','post_doctor','tax_category')" // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		);
		foreach ( (array) $rows as $row ) {
			$languages[ $row->element_type . ':' . (int) $row->element_id ] = estecapelli_indexed_language_code( (string) $row->language_code );
		}
	}

	$posts = get_posts(
		array(
			'post_type'        => array( 'page', 'treatment', 'doctor' ),
			'post_status'      => 'publish',
			'posts_per_page'   => -1,
			'suppress_filters' => true,
			'orderby'          => 'ID',
			'order'            => 'ASC',
		)
	);
	foreach ( $posts as $post ) {
		$key  = 'post_' . $post->post_type . ':' . $post->ID;
		$lang = $languages[ $key ] ?? ( defined( 'ICL_SITEPRESS_VERSION' ) ? '' : 'en' );
		if ( '' === $lang ) {
			continue;
		}
		$url       = (string) get_permalink( $post );
		$objects[] = array(
			'kind'  => 'doctor' === $post->post_type ? 'doctor' : 'post',
			'id'    => (int) $post->ID,
			'lang'  => $lang,
			'path'  => estecapelli_seo_meta_normalize_path( (string) wp_parse_url( $url, PHP_URL_PATH ) ),
			'label' => get_the_title( $post ),
		);
	}

	$terms = get_terms(
		array(
			'taxonomy'         => 'category',
			'hide_empty'       => false,
			'suppress_filters' => true,
		)
	);
	foreach ( is_array( $terms ) ? $terms : array() as $term ) {
		$key  = 'tax_category:' . $term->term_taxonomy_id;
		$lang = $languages[ $key ] ?? ( defined( 'ICL_SITEPRESS_VERSION' ) ? '' : 'en' );
		$url  = get_term_link( $term );
		if ( '' === $lang || is_wp_error( $url ) ) {
			continue;
		}
		$path = estecapelli_seo_meta_normalize_path( (string) wp_parse_url( $url, PHP_URL_PATH ) );
		// English categories are public at /blog/category/…, without /en/.
		if ( 'en' === $lang ) {
			$path = preg_replace( '#^/en/blog/#', '/blog/', $path );
		}
		$objects[] = array(
			'kind'  => 'term',
			'id'    => (int) $term->term_id,
			'lang'  => $lang,
			'path'  => $path,
			'label' => $term->name,
		);
	}

	return $objects;
}

/**
 * Title, description and keyword for one object, or null when the JSON has
 * nothing for it.
 *
 * @param array $object Row from estecapelli_seo_meta_sync_objects().
 * @return array|null { t, d, k }
 */
function estecapelli_seo_meta_sync_entry( array $object ) {
	$map = estecapelli_seo_meta_map( $object['lang'] );

	if ( isset( $map[ $object['path'] ] ) ) {
		return $map[ $object['path'] ];
	}

	if ( 'doctor' !== $object['kind'] || empty( $map['@doctor'] ) ) {
		return null;
	}

	$name     = wp_strip_all_tags( (string) $object['label'] );
	$position = function_exists( 'get_field' ) ? (string) get_field( 'position', $object['id'] ) : '';
	if ( function_exists( 'estecapelli_doctor_display_position' ) ) {
		$position = estecapelli_doctor_display_position( $name, $position );
	}
	$position = wp_strip_all_tags( $position );
	if ( '' === $name || '' === $position ) {
		return null;
	}

	$fill = array(
		'{name}'     => $name,
		'{position}' => $position,
	);
	return array(
		't' => strtr( (string) ( $map['@doctor']['t'] ?? '' ), $fill ),
		'd' => strtr( (string) ( $map['@doctor']['d'] ?? '' ), $fill ),
		'k' => $name,
	);
}

/**
 * Work out (and optionally write) every field.
 *
 * @param bool $write False for the preview on the screen.
 * @return array Report.
 */
function estecapelli_seo_meta_sync_run( $write ) {
	$fields = array(
		't' => 'rank_math_title',
		'd' => 'rank_math_description',
		'k' => 'rank_math_focus_keyword',
	);

	$report = array(
		'languages' => array(),
		'kept'      => array(),
		'missing'   => array(),
	);
	$seen   = array();

	foreach ( estecapelli_seo_meta_sync_objects() as $object ) {
		$entry = estecapelli_seo_meta_sync_entry( $object );
		if ( ! $entry ) {
			continue;
		}
		$lang = $object['lang'];
		if ( 'doctor' !== $object['kind'] || isset( estecapelli_seo_meta_map( $lang )[ $object['path'] ] ) ) {
			$seen[ $lang ][ $object['path'] ] = true;
		}
		if ( ! isset( $report['languages'][ $lang ] ) ) {
			$report['languages'][ $lang ] = array(
				'pages'  => 0,
				'filled' => 0,
				'kept'   => 0,
			);
		}
		$report['languages'][ $lang ]['pages']++;

		foreach ( $fields as $field => $meta_key ) {
			$value = trim( (string) ( $entry[ $field ] ?? '' ) );
			if ( '' === $value ) {
				continue;
			}
			$current = 'term' === $object['kind']
				? (string) get_term_meta( $object['id'], $meta_key, true )
				: (string) get_post_meta( $object['id'], $meta_key, true );

			if ( '' !== trim( $current ) ) {
				if ( $current !== $value ) {
					$report['languages'][ $lang ]['kept']++;
					$report['kept'][] = array( $lang, $object['path'], $meta_key, $current );
				}
				continue;
			}

			$report['languages'][ $lang ]['filled']++;
			if ( $write ) {
				if ( 'term' === $object['kind'] ) {
					update_term_meta( $object['id'], $meta_key, $value );
				} else {
					update_post_meta( $object['id'], $meta_key, $value );
				}
			}
		}
	}

	// JSON entries that no published page or category produced.
	foreach ( estecapelli_indexed_languages() as $lang ) {
		foreach ( array_keys( estecapelli_seo_meta_map( $lang ) ) as $path ) {
			if ( 0 !== strpos( $path, '@' ) && empty( $seen[ $lang ][ $path ] ) ) {
				$report['missing'][] = array( $lang, $path );
			}
		}
	}

	ksort( $report['languages'] );
	return $report;
}

add_action( 'admin_post_estecapelli_seo_meta_sync', 'estecapelli_handle_seo_meta_sync' );
/** Write the blanks, then return to the screen with the result. */
function estecapelli_handle_seo_meta_sync() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to change SEO settings.', 'estecapelli' ) );
	}
	check_admin_referer( 'estecapelli_seo_meta_sync' );

	$report = estecapelli_seo_meta_sync_run( true );
	$filled = array_sum( wp_list_pluck( $report['languages'], 'filled' ) );
	set_transient( 'estecapelli_seo_meta_sync_done', $filled, 5 * MINUTE_IN_SECONDS );

	wp_safe_redirect( add_query_arg( 'page', 'estecapelli-seo-meta-sync', admin_url( 'tools.php' ) ) );
	exit;
}

/** Render the screen: a dry-run preview plus the button. */
function estecapelli_render_seo_meta_sync() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$done = get_transient( 'estecapelli_seo_meta_sync_done' );
	delete_transient( 'estecapelli_seo_meta_sync_done' );

	$report  = estecapelli_seo_meta_sync_run( false );
	$pending = array_sum( wp_list_pluck( $report['languages'], 'filled' ) );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'SEO Meta Sync', 'estecapelli' ); ?></h1>
		<p><?php esc_html_e( 'Writes the theme’s SEO title, meta description and focus keyword into each page’s Rank Math fields, so they appear in the Rank Math box. Visitors and Google already see this copy; only the editor changes.', 'estecapelli' ); ?></p>
		<p><strong><?php esc_html_e( 'Only empty fields are filled.', 'estecapelli' ); ?></strong> <?php esc_html_e( 'Anything already typed into Rank Math is kept. Safe to run more than once.', 'estecapelli' ); ?></p>

		<?php if ( false !== $done ) : ?>
			<div class="notice notice-success inline"><p>
				<?php
				/* translators: %d: number of fields written. */
				echo esc_html( sprintf( __( 'Done: %d Rank Math fields filled.', 'estecapelli' ), (int) $done ) );
				?>
			</p></div>
		<?php endif; ?>

		<table class="widefat striped" style="max-width:700px;margin-top:1rem;">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Language', 'estecapelli' ); ?></th>
					<th><?php esc_html_e( 'Pages matched', 'estecapelli' ); ?></th>
					<th><?php esc_html_e( 'Empty fields to fill', 'estecapelli' ); ?></th>
					<th><?php esc_html_e( 'Kept (own text)', 'estecapelli' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $report['languages'] as $lang => $row ) : ?>
					<tr>
						<td><code><?php echo esc_html( $lang ); ?></code></td>
						<td><?php echo (int) $row['pages']; ?></td>
						<td><?php echo (int) $row['filled']; ?></td>
						<td><?php echo (int) $row['kept']; ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:1.5rem;">
			<input type="hidden" name="action" value="estecapelli_seo_meta_sync">
			<?php wp_nonce_field( 'estecapelli_seo_meta_sync' ); ?>
			<button type="submit" class="button button-primary button-hero" <?php disabled( 0 === $pending ); ?>>
				<?php
				/* translators: %d: number of fields. */
				echo esc_html( sprintf( __( 'Fill %d empty Rank Math fields', 'estecapelli' ), (int) $pending ) );
				?>
			</button>
		</form>

		<?php if ( $report['kept'] ) : ?>
			<h2 style="margin-top:2rem;"><?php esc_html_e( 'Kept: fields that already had their own text', 'estecapelli' ); ?></h2>
			<table class="widefat striped" style="max-width:1100px;">
				<tbody>
					<?php foreach ( $report['kept'] as $row ) : ?>
						<tr>
							<td><code><?php echo esc_html( $row[0] ); ?></code></td>
							<td><code><?php echo esc_html( $row[1] ); ?></code></td>
							<td><?php echo esc_html( $row[2] ); ?></td>
							<td><?php echo esc_html( $row[3] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>

		<?php if ( $report['missing'] ) : ?>
			<h2 style="margin-top:2rem;"><?php esc_html_e( 'Not matched to any page', 'estecapelli' ); ?></h2>
			<p><?php esc_html_e( 'These URLs have copy in the theme but no published page or category returned that address. The copy still shows on the live page; only the Rank Math box stays empty.', 'estecapelli' ); ?></p>
			<ul style="columns:2;max-width:1100px;">
				<?php foreach ( $report['missing'] as $row ) : ?>
					<li><code><?php echo esc_html( $row[0] ); ?></code> <code><?php echo esc_html( $row[1] ); ?></code></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
	<?php
}
