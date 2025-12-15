<?php

// Rename Uncategorized category to News
//add_action('init', function () {
//    $default_category_id = get_option('default_category');
//
//    if ($default_category_id) {
//        wp_update_term($default_category_id, 'category', [
//            'name' => 'News',
//            'slug' => 'news'
//        ]);
//    }
//});

function custom_js_css()
{
	wp_register_style(
		'kick-style',
		dirname(get_bloginfo('stylesheet_url')) . '/assets/css/style.css',
		['hello-elementor'],
		filemtime(get_theme_file_path('assets/css/style.css'))
	);
	wp_enqueue_style('kick-style');

	wp_register_script(
		'kick-script',
		dirname(get_bloginfo('stylesheet_url')) . '/assets/js/scripts.js',
		['jquery', 'jquery-ui-core'],
		filemtime(get_theme_file_path('assets/js/scripts.js'))
	);
	wp_enqueue_script('kick-script');
}

add_action('wp_enqueue_scripts', 'custom_js_css', 999);


include_once('inc/shortcodes.php');
include_once('inc/tweaks.php');

/* disable email notifications after WP update */
add_filter('auto_core_update_send_email', 'kick_stop_update_emails', 10, 4);
function kick_stop_update_emails($send, $type, $core_update, $result)
{
	if ( ! empty($type) && $type === 'success') {
		return false;
	}

	return true;
}

add_filter('auto_plugin_update_send_email', '__return_false');
add_filter('auto_theme_update_send_email', '__return_false');


// add GTM4WP code if need
add_action('wp_head', 'gtm4wp_header_hook');
function gtm4wp_header_hook()
{
	if (function_exists('gtm4wp_the_gtm_tag')) {
		gtm4wp_the_gtm_tag();
	}
}

//Remove Gutenberg Block Library CSS from loading on the frontend
function smartwp_remove_wp_block_library_css()
{
	wp_dequeue_style('wp-block-library');
	wp_dequeue_style('wp-block-library-theme');
	wp_dequeue_style('wc-blocks-style'); // Remove WooCommerce block CSS
}

add_action('wp_enqueue_scripts', 'smartwp_remove_wp_block_library_css', 100);

add_filter('radio_buttons_for_taxonomies_no_term_variants', '__return_false');
