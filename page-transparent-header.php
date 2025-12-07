<?php
/*
Template Name: Transparent header
*/


if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

add_filter('body_class', function ($classes) {
    $classes[] = 'transparent-header';
    return $classes;
});

get_header();

get_template_part( 'template-parts/single' );

get_footer();
