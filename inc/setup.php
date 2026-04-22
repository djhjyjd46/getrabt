<?php
if (! defined('ABSPATH')) {
	exit;
}

/**
 * Theme setup.
 */
function stashevsky_setup()
{
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support(
		'html5',
		array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script')
	);

	register_nav_menus(
		array(
			'primary' => __('Primary Menu', 'stashevsky'),
			'footer'  => __('Footer Menu', 'stashevsky'),
		)
	);
}
add_action('after_setup_theme', 'stashevsky_setup');

/**
 * Remove unnecessary WordPress frontend extras.
 */
function stashevsky_cleanup_frontend()
{

	if (function_exists('acf_add_options_page')) {
		acf_add_options_page(
			array(
				'page_title' => 'Theme Options',
				'menu_title' => 'Theme Options',
				'menu_slug'  => 'stashevsky-theme-options',
				'capability' => 'edit_posts',
				'redirect'   => false,
			)
		);
	}
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('wp_print_styles', 'print_emoji_styles');
	remove_action('admin_print_scripts', 'print_emoji_detection_script');
	remove_action('admin_print_styles', 'print_emoji_styles');
	remove_action('wp_head', 'wp_generator');
	remove_action('wp_head', 'rsd_link');
	remove_action('wp_head', 'wlwmanifest_link');
	remove_action('wp_head', 'wp_shortlink_wp_head');
	remove_action('wp_head', 'rest_output_link_wp_head');
	remove_action('wp_head', 'wp_oembed_add_host_js');
	add_filter('emoji_svg_url', '__return_false');
}
add_action('init', 'stashevsky_cleanup_frontend');

// Disable Admin Bar on frontend.
add_filter('show_admin_bar', '__return_false');
