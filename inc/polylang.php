<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Polylang integration for Stashevsky theme.
 */

/**
 * When a translated post is saved, force its slug to match
 * the default-language version so URL structure is:
 *   /pl/glavnaya/  instead of  /pl/glavnaya-polski/
 */
add_action( 'save_post', 'stashevsky_pll_sync_slug', 20, 2 );
function stashevsky_pll_sync_slug( int $post_id, WP_Post $post ): void {
    if (
        ! function_exists( 'pll_default_language' ) ||
        ! function_exists( 'pll_get_post' ) ||
        ! function_exists( 'pll_get_post_language' )
    ) {
        return;
    }

    // Prevent infinite loop when wp_update_post triggers save_post again.
    static $syncing = false;
    if ( $syncing ) {
        return;
    }

    // Skip auto-saves, revisions, trashed posts.
    if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) || $post->post_status === 'trash' ) {
        return;
    }

    $default_lang = pll_default_language();
    $post_lang    = pll_get_post_language( $post_id );

    // Only act on non-default language posts.
    if ( ! $post_lang || $post_lang === $default_lang ) {
        return;
    }

    $default_post_id = pll_get_post( $post_id, $default_lang );
    if ( ! $default_post_id || $default_post_id === $post_id ) {
        return;
    }

    $default_post = get_post( $default_post_id );
    if ( ! $default_post || $post->post_name === $default_post->post_name ) {
        return;
    }

    $syncing = true;
    wp_update_post( [
        'ID'        => $post_id,
        'post_name' => $default_post->post_name,
    ] );
    $syncing = false;
}
