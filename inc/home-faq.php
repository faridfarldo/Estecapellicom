<?php
/**
 * Homepage FAQ: content per language + FAQPage schema.
 *
 * Content lives in inc/data/home-faq/{lang}.json (lang = public URL code: en,
 * fr, it, es, pl, pt, ro, tr). A language without a file shows no FAQ and no
 * FAQPage schema — never the English copy on a translated homepage. To add a
 * language, copy en.json, translate it, and point the links at that
 * language's URLs.
 *
 * File shape: { eyebrow, title, lead, items: [ { q, a } ] } — "a" is HTML.
 *
 * @package Estecapelli
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The FAQ for the homepage language being served, or null.
 *
 * @return array|null { eyebrow, title, lead, items: [ { question, answer } ] }
 */
function estecapelli_home_faq() {
	static $resolved = false;
	static $faq      = null;
	if ( $resolved ) {
		return $faq;
	}
	$resolved = true;

	$lang = function_exists( 'estecapelli_request_language_code' ) ? estecapelli_request_language_code() : '';
	if ( '' === $lang ) {
		$lang = 'en';
	}

	$file = get_template_directory() . '/inc/data/home-faq/' . sanitize_key( $lang ) . '.json';
	if ( ! is_readable( $file ) ) {
		return $faq;
	}

	$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! is_array( $data ) || empty( $data['items'] ) || ! is_array( $data['items'] ) ) {
		return $faq;
	}

	$items = array();
	foreach ( $data['items'] as $item ) {
		$q = trim( (string) ( $item['q'] ?? '' ) );
		$a = trim( (string) ( $item['a'] ?? '' ) );
		if ( '' !== $q && '' !== $a ) {
			$items[] = array(
				'question' => $q,
				'answer'   => $a,
			);
		}
	}
	if ( ! $items ) {
		return $faq;
	}

	$faq = array(
		'eyebrow' => (string) ( $data['eyebrow'] ?? '' ),
		'title'   => (string) ( $data['title'] ?? '' ),
		'lead'    => (string) ( $data['lead'] ?? '' ),
		'items'   => $items,
	);
	return $faq;
}

/**
 * Add a FAQPage node for the homepage FAQ to Rank Math's schema graph.
 *
 * @param array $data Rank Math JSON-LD graph.
 * @return array
 */
function estecapelli_home_faq_schema( $data ) {
	if ( ! is_array( $data ) || ! is_front_page() ) {
		return $data;
	}
	$faq = estecapelli_home_faq();
	if ( ! $faq ) {
		return $data;
	}

	$entities = array();
	foreach ( $faq['items'] as $item ) {
		$entities[] = array(
			'@type'          => 'Question',
			'name'           => $item['question'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $item['answer'] ) ) ),
			),
		);
	}

	$page_url = trailingslashit( home_url( '/' . ( estecapelli_request_language_code() ?: 'en' ) ) );

	$data['HomeFAQ'] = array(
		'@type'      => 'FAQPage',
		'@id'        => $page_url . '#faq',
		'url'        => $page_url,
		'inLanguage' => get_bloginfo( 'language' ),
		'mainEntity' => $entities,
	);
	return $data;
}
add_filter( 'rank_math/json_ld', 'estecapelli_home_faq_schema', 100 );
