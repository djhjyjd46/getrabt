<?php
if (! defined('ABSPATH')) {
	exit;
}

/**
 * ACF JSON save path.
 */
function stashevsky_acf_json_save_point($path)
{
	return get_template_directory() . '/acf-json';
}
add_filter('acf/settings/save_json', 'stashevsky_acf_json_save_point');

/**
 * ACF JSON load path.
 */
function stashevsky_acf_json_load_point($paths)
{
	unset($paths[0]);
	$paths[] = get_template_directory() . '/acf-json';
	return $paths;
}
add_filter('acf/settings/load_json', 'stashevsky_acf_json_load_point');
if (function_exists('acf_add_options_page')) {
	acf_add_options_page(array(
		'page_title'    => 'Настройки услуг',
		'menu_title'    => 'Услуги Настройки',
		'menu_slug'     => 'services-settings',
		'capability'    => 'edit_posts',
		'redirect'      => false,
	));
	acf_add_options_page(array(
		'page_title'    => 'Настройки Diagnostic CTA',
		'menu_title'    => 'Diagnostic CTA',
		'menu_slug'     => 'about-cta-settings',
		'capability'    => 'edit_posts',
		'redirect'      => false,
	));
}

/**
 * Determines whether an ACF value should be treated as empty for sync purposes.
 */
function stashevsky_acf_value_is_empty( $value ): bool {
    if ( is_string( $value ) ) {
        return trim( $value ) === '';
    }

    if ( is_array( $value ) ) {
        return empty( $value );
    }

    return $value === false || $value === null || $value === '';
}

/**
 * Polylang + ACF integration.
 *
 * When a translation is created or saved, copy all empty meaningful ACF fields
 * from the default-language post so translated pages never start blank.
 */
add_action( 'pll_save_post', 'stashevsky_pll_copy_empty_acf_fields', 10, 3 );
function stashevsky_pll_copy_empty_acf_fields( int $post_id, \WP_Post $post, array $translations ): void {
    if ( ! function_exists( 'get_field_objects' ) || ! function_exists( 'pll_default_language' ) ) {
        return;
    }

    $default_lang    = pll_default_language();
    $default_post_id = $translations[ $default_lang ] ?? null;

    // Only copy TO non-default translations FROM the default post.
    if ( ! $default_post_id || $post_id === $default_post_id ) {
        return;
    }

    $ignored_types = array( 'tab', 'accordion', 'message' );
    $fields        = get_field_objects( $default_post_id, false, true, true );
    if ( empty( $fields ) ) {
        return;
    }

    foreach ( $fields as $field ) {
        $field_name = $field['name'] ?? '';
        $field_key  = $field['key'] ?? '';
        $field_type = $field['type'] ?? '';

        if ( ! $field_name || ! $field_key || in_array( $field_type, $ignored_types, true ) ) {
            continue;
        }

        $existing = get_field( $field_name, $post_id, false );
        if ( ! stashevsky_acf_value_is_empty( $existing ) ) {
            continue;
        }

        $value = get_field( $field_name, $default_post_id, false );
        if ( stashevsky_acf_value_is_empty( $value ) ) {
            continue;
        }

        update_field( $field_key, $value, $post_id );
    }
}
