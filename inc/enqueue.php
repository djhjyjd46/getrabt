<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove unnecessary WordPress styles and scripts.
 */
function stashevsky_remove_bloat() {
	if ( is_admin() ) {
		return;
	}

	// Remove WordPress-generated global styles
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );

	// Remove jQuery
	wp_dequeue_script( 'jquery' );
	wp_dequeue_script( 'jquery-core' );
	wp_dequeue_script( 'jquery-migrate' );

	// Remove emoji detection script
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
}
add_action( 'wp_enqueue_scripts', 'stashevsky_remove_bloat', 11 );

/**
 * Enqueue scripts and styles.
 */
function stashevsky_scripts() {
	$dist = get_template_directory() . '/assets/dist/assets';
	$dist_uri = get_template_directory_uri() . '/assets/dist/assets';

	$css = $dist . '/style.css';
	if ( file_exists( $css ) ) {
		wp_enqueue_style( 'stashevsky-app', $dist_uri . '/style.css', array(), filemtime( $css ) );
	}

	$js = $dist . '/app.js';
	if ( file_exists( $js ) ) {
		wp_enqueue_script( 'stashevsky-app', $dist_uri . '/app.js', array(), filemtime( $js ), true );
	}


}
add_action( 'wp_enqueue_scripts', 'stashevsky_scripts' );
