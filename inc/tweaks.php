<?php

// Remove RSD Link
remove_action ('wp_head', 'rsd_link');
// remove wordpress version
remove_action('wp_head', 'wp_generator');
// remove rss feed links (make sure you add them in yourself if youre using feedblitz or an rss service)
remove_action('wp_head', 'feed_links', 2);
// removes all extra rss feed links
remove_action('wp_head', 'feed_links_extra', 3);
// remove wlwmanifest.xml (needed to support windows live writer)
remove_action( 'wp_head', 'wlwmanifest_link');
// Remove shortlink
remove_action( 'wp_head', 'wp_shortlink_wp_head');
// remove random post link
remove_action('wp_head', 'start_post_rel_link', 10, 0);
// remove parent post link
remove_action('wp_head', 'parent_post_rel_link', 10, 0);
// remove the next and previous post links
remove_action('wp_head', 'adjacent_posts_rel_link', 10, 0);
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10, 0 );
// remove emoji
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0); // Remove shortlink


// Remove date archives.
add_action('template_redirect', function() {
	if (is_date()) {
		global $wp_query;
		$wp_query->set_404();
		status_header(404);
		// Optionally redirect to home:
		// wp_redirect(home_url());
		exit();
	}
});

// Remove author archives.
add_action('template_redirect', function() {
	if (is_author()) {
		global $wp_query;
		$wp_query->set_404();
		status_header(404);
		// Optionally redirect to home:
		// wp_redirect(home_url());
		exit();
	}
});

// Remove attachment pages.
add_filter('attachment_link', function($link) {
	return;
});


// Remove ?replytocom.
add_filter('comment_reply_link', function($link) {
	return preg_replace('/\?replytocom=[0-9]+#respond/', '#respond', $link);
});

// Disable the reply to comment functionality to prevent ?replytocom links from being generated.
add_filter('wpseo_remove_reply_to_com', '__return_true');
