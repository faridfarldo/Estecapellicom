<?php
/**
 * Homepage FAQ — reuses the treatment-page accordion (sections/faq.php).
 * Content and language handling: inc/home-faq.php.
 *
 * @package Estecapelli
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$faq = function_exists( 'estecapelli_home_faq' ) ? estecapelli_home_faq() : null;
if ( ! $faq ) {
	return;
}

set_query_var( 'section', $faq );
get_template_part( 'template-parts/sections/faq' );
set_query_var( 'section', null );
