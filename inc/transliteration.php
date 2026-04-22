<?php
/**
 * Polish Transliteration and Slug Management
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Transliterate Polish characters before sanitizing titles.
 */
function stashevsky_polish_transliteration( $title, $raw_title = '', $context = 'query' ) {
	$chars = [
		// Polish
		'ą' => 'a', 'ć' => 'c', 'ę' => 'e', 'ł' => 'l', 'ń' => 'n', 'ó' => 'o', 'ś' => 's', 'ź' => 'z', 'ż' => 'z',
		'Ą' => 'a', 'Ć' => 'c', 'Ę' => 'e', 'Ł' => 'l', 'Ń' => 'n', 'Ó' => 'o', 'Ś' => 's', 'Ź' => 'z', 'Ż' => 'z',
		// Ukrainian
		'і' => 'i', 'ї' => 'i', 'є' => 'ie', 'ґ' => 'g',
		'І' => 'i', 'Ї' => 'i', 'Є' => 'ie', 'Ґ' => 'g',
	];

	// Use raw title if available to catch original characters before they are stripped
	$text = $raw_title ?: $title;
	
	// Perform replacement
	$text = strtr( $text, $chars );

	return $text;
}
// Priority 0 to run before almost everything
add_filter( 'sanitize_title', 'stashevsky_polish_transliteration', 0, 3 );

/**
 * Utility function to regenerate slugs for all services and pages.
 * Run this once by adding ?regenerate_slugs=1 to any admin URL.
 */
function stashevsky_handle_slug_regeneration() {
	if ( ! is_admin() || ! current_user_can( 'manage_options' ) || ! isset( $_GET['regenerate_slugs'] ) ) {
		return;
	}

	$post_types = [ 'service', 'page' ];
	$count = 0;

	foreach ( $post_types as $post_type ) {
		$posts = get_posts( [
			'post_type'      => $post_type,
			'posts_per_page' => -1,
			'post_status'    => 'any',
		] );

		foreach ( $posts as $post ) {
			// Call our transliteration explicitly first, then sanitize with dashes
			$processed_title = stashevsky_polish_transliteration( $post->post_title );
			$new_slug = sanitize_title_with_dashes( $processed_title );
			
			if ( $new_slug !== $post->post_name ) {
				wp_update_post( [
					'ID'        => $post->ID,
					'post_name' => $new_slug,
				] );
				$count++;
			}
		}
	}

	// Also update service categories
	$terms = get_terms( [
		'taxonomy'   => 'service_cat',
		'hide_empty' => false,
	] );

	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$processed_name = stashevsky_polish_transliteration( $term->name );
			$new_slug = sanitize_title_with_dashes( $processed_name );
			
			if ( $new_slug !== $term->slug ) {
				wp_update_term( $term->term_id, 'service_cat', [
					'slug' => $new_slug,
				] );
				$count++;
			}
		}
	}
	
	flush_rewrite_rules();

	wp_die( sprintf( 'Success! Updated %d items (posts/terms) and flushed rewrite rules. <a href="%s">Back</a>', $count, admin_url() ) );
}
add_action( 'admin_init', 'stashevsky_handle_slug_regeneration' );

/**
 * Redirect old /service/ URLs to new /services/ URLs to prevent 404s.
 */
function stashevsky_redirect_old_service_slug() {
	if ( is_404() && isset( $_SERVER['REQUEST_URI'] ) ) {
		$uri = $_SERVER['REQUEST_URI'];
		
		// Check if URL contains /service/ but not /services/
		if ( strpos( $uri, '/service/' ) !== false && strpos( $uri, '/services/' ) === false ) {
			$new_uri = str_replace( '/service/', '/services/', $uri );
			wp_redirect( home_url( $new_uri ), 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'stashevsky_redirect_old_service_slug' );
