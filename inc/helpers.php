<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Safely escape URLs including custom schemes (whatsapp://, tg://, tel://, etc.)
 * 
 * WordPress esc_url() only allows http, https, mailto, ftp, etc. by default.
 * This function allows additional custom schemes used in social links.
 *
 * @param string $url The URL to escape
 * @return string The escaped URL
 */
function stashevsky_esc_social_url( string $url ): string {
    if ( empty( $url ) ) {
        return '';
    }

    // List of allowed schemes
    $allowed_schemes = array(
        'http', 'https', 'mailto', 'ftp', 'ftps',
        'tel', 'sms',
        'whatsapp', 'whatsapp://send',
        'tg', 'telegram', 'tg://resolve',
        'viber', 'viber://chat',
        'signal', 'signal://',
    );

    // Check if URL starts with an allowed scheme
    $url_lower = strtolower( trim( $url ) );
    $has_allowed_scheme = false;
    
    foreach ( $allowed_schemes as $scheme ) {
        if ( strpos( $url_lower, $scheme . '://' ) === 0 || strpos( $url_lower, $scheme . ':' ) === 0 ) {
            $has_allowed_scheme = true;
            break;
        }
    }

    // If has allowed scheme, use esc_url_raw which is less restrictive
    if ( $has_allowed_scheme ) {
        $escaped = esc_url_raw( $url, $allowed_schemes );
        return $escaped ?: esc_attr( $url );
    }

    // Otherwise use default esc_url
    return esc_url( $url );
}

/**
 * Returns the list of active site languages from ACF options.
 * Each item: ['lang_code' => 'ru', 'lang_name' => 'Русский', 'lang_is_default' => true]
 */
function stashevsky_get_languages(): array {
    if ( ! function_exists( 'get_field' ) ) {
        return [];
    }
    return (array) get_field( 'languages', 'options' ) ?: [];
}

/**
 * Returns the default language code (first with is_default=true, or first in list, or 'ru').
 */
function stashevsky_get_default_lang_by_host(): ?string {
    if ( empty( $_SERVER['HTTP_HOST'] ) ) {
        return null;
    }

    $host = strtolower( preg_replace( '/^www\./', '', $_SERVER['HTTP_HOST'] ) );
    if ( in_array( $host, [ 'remzone.pl', 'rem' ], true ) ) {
        return 'pl';
    }

    return null;
}

function stashevsky_get_default_lang(): string {
    $host_default = stashevsky_get_default_lang_by_host();
    if ( $host_default ) {
        return $host_default;
    }

    if ( function_exists( 'pll_default_language' ) ) {
        return pll_default_language();
    }

    $langs = stashevsky_get_languages();
    foreach ( $langs as $lang ) {
        if ( ! empty( $lang['lang_is_default'] ) ) {
            return $lang['lang_code'];
        }
    }
    return ! empty( $langs[0]['lang_code'] ) ? $langs[0]['lang_code'] : 'ru';
}

/**
 * Returns the current language code from URL prefix or default lang.
 * Useful until a multilingual plugin (Polylang / WPML) is installed.
 */
function stashevsky_get_current_lang(): string {
    $host_default = stashevsky_get_default_lang_by_host();

    if ( function_exists( 'pll_current_language' ) ) {
        $current = pll_current_language();
        if ( $current ) {
            return $current;
        }
    }

    $langs  = array_column( stashevsky_get_languages(), 'lang_code' );
    $path   = trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) ?? '', '/' );
    $prefix = strtolower( explode( '/', $path )[0] ?? '' );

    if ( in_array( $prefix, $langs, true ) ) {
        return $prefix;
    }

    if ( $host_default ) {
        return $host_default;
    }

    return stashevsky_get_default_lang();
}

function stashevsky_strip_default_lang_prefix_from_path( string $path, ?string $default_lang = null ): string {
    $default_lang = $default_lang ?: stashevsky_get_default_lang();
    if ( empty( $default_lang ) ) {
        return $path;
    }

    $normalized_path = preg_replace( '#^/' . preg_quote( $default_lang, '#' ) . '(?=/|$)#i', '', $path, 1 );
    if ( ! is_string( $normalized_path ) || '' === $normalized_path ) {
        return '/';
    }

    return '/' === $normalized_path[0] ? $normalized_path : '/' . $normalized_path;
}

function stashevsky_build_url_from_parts( array $parts ): string {
    $url = '';

    if ( ! empty( $parts['scheme'] ) ) {
        $url .= $parts['scheme'] . '://';
    }

    if ( ! empty( $parts['user'] ) ) {
        $url .= $parts['user'];
        if ( isset( $parts['pass'] ) ) {
            $url .= ':' . $parts['pass'];
        }
        $url .= '@';
    }

    if ( ! empty( $parts['host'] ) ) {
        $url .= $parts['host'];
    }

    if ( ! empty( $parts['port'] ) ) {
        $url .= ':' . $parts['port'];
    }

    $url .= $parts['path'] ?? '/';

    if ( isset( $parts['query'] ) && '' !== $parts['query'] ) {
        $url .= '?' . $parts['query'];
    }

    if ( isset( $parts['fragment'] ) && '' !== $parts['fragment'] ) {
        $url .= '#' . $parts['fragment'];
    }

    return $url;
}

function stashevsky_normalize_default_lang_url( string $url, ?string $default_lang = null ): string {
    if ( '' === $url ) {
        return $url;
    }

    $parts = wp_parse_url( $url );
    if ( false === $parts ) {
        return $url;
    }

    $home_host = wp_parse_url( (string) get_option( 'home' ), PHP_URL_HOST );
    $url_host  = $parts['host'] ?? null;

    if ( $home_host && $url_host && strtolower( $home_host ) !== strtolower( $url_host ) ) {
        return $url;
    }

    $parts['path'] = stashevsky_strip_default_lang_prefix_from_path( $parts['path'] ?? '/', $default_lang );

    return stashevsky_build_url_from_parts( $parts );
}

/**
 * ACF get_field() wrapper with Polylang fallback to the default-language post.
 *
 * Usage: replace get_field() with stashevsky_get_field() in templates.
 *
 * - For options ('options' / 'option'): returns as-is — options pages are shared.
 * - For post fields: if value is empty and Polylang is active, fetches the same
 *   field from the default-language translation of the same post.
 *
 * @param string     $selector     ACF field name or key.
 * @param mixed      $post_id      Post ID, 'options', false (current post), etc.
 * @param bool       $format_value Whether to apply ACF formatting.
 * @return mixed
 */
function stashevsky_get_field( string $selector, $post_id = false, bool $format_value = true ) {
    $value = get_field( $selector, $post_id, $format_value );

    // No fallback needed: value present, options pages, or Polylang not active.
    if (
        ! empty( $value ) ||
        in_array( $post_id, [ 'options', 'option' ], true ) ||
        ! function_exists( 'pll_default_language' ) ||
        ! function_exists( 'pll_current_language' ) ||
        ! function_exists( 'pll_get_post' )
    ) {
        return $value;
    }

    $default_lang = pll_default_language();
    $current_lang = pll_current_language();

    // Already on default language — nothing to fall back to.
    if ( ! $default_lang || $current_lang === $default_lang ) {
        return $value;
    }

    $pid = $post_id ?: get_the_ID();
    if ( ! $pid ) {
        return $value;
    }

    $fallback_id = pll_get_post( (int) $pid, $default_lang );
    if ( $fallback_id && $fallback_id !== (int) $pid ) {
        $fallback = get_field( $selector, $fallback_id, $format_value );
        if ( ! empty( $fallback ) ) {
            return $fallback;
        }
    }

    return $value;
}

/**
 * Outputs LocalBusiness and Organization JSON-LD on homepage, contact and about pages.
 */
function stashevsky_print_business_structured_data(): void {
    if ( ! function_exists( 'is_front_page' ) || ! function_exists( 'is_page_template' ) ) {
        return;
    }

    if ( ! is_front_page() && ! is_page_template( 'templates/template-contact.php' ) && ! is_page_template( 'templates/template-about.php' ) ) {
        return;
    }

    $businesses = [
        [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => 'RemZone Mokotów - Warsztat Samochodowy',
            'image' => 'https://remzone.pl/wp-content/uploads/2025/07/main-logo.svg',
            'url' => 'https://remzone.pl/?utm_source=googlebusinessprofile&utm_medium=organic&utm_campaign=ojcowska',
            'telephone' => '+48-500-400-124',
            'priceRange' => '100–1000 zł',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Ojcowska 2',
                'addressLocality' => 'Warszawa',
                'postalCode' => '02-918',
                'addressCountry' => 'PL',
            ],
            'openingHours' => [
                'Mo 08:00-18:00',
                'Tu 08:00-18:00',
                'We 08:00-18:00',
                'Th 08:00-18:00',
                'Fr 08:00-18:00',
                'Sa 09:00-15:00',
                'Su 10:00-15:00',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 52.180870946942619,
                'longitude' => 21.071198030657442,
            ],
            'sameAs' => [
                'https://www.tiktok.com/@remzone_warszawa_pl',
                'https://www.instagram.com/warsztat_remzone/',
                'https://www.facebook.com/profile.php?id=61578724119975',
            ],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => 'RemZone Warsztat samochodowy i detaling',
            'image' => 'https://remzone.pl/wp-content/uploads/2025/07/main-logo.svg',
            'url' => 'https://remzone.pl/?utm_source=googlebusinessprofile&utm_medium=organic&utm_campaign=brzeziny',
            'telephone' => '+48-509-225-555',
            'priceRange' => '100–1000 zł',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Brzeziny 6',
                'addressLocality' => 'Warszawa',
                'postalCode' => '03-256',
                'addressCountry' => 'PL',
            ],
            'openingHours' => [
                'Mo 09:00-18:00',
                'Tu 09:00-18:00',
                'We 09:00-18:00',
                'Th 09:00-18:00',
                'Fr 09:00-18:00',
                'Sa 09:00-15:00',
                'Su 10:00-16:00',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 52.330358560623949,
                'longitude' => 21.034778113492617,
            ],
            'sameAs' => [
                'https://www.tiktok.com/@remzone_warszawa_pl',
                'https://www.instagram.com/warsztat_remzone/',
                'https://www.facebook.com/profile.php?id=61578724119975',
            ],
        ],
    ];

    $organization = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'RemZone',
        'url' => 'https://remzone.pl/',
        'logo' => 'https://remzone.pl/wp-content/uploads/2025/07/main-logo.svg',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Brzeziny 6',
        ],
        'contactPoint' => [
            [
                '@type' => 'ContactPoint',
                'telephone' => '+48509225555',
                'contactType' => 'customer service',
                'areaServed' => 'Worldwide',
                'availableLanguage' => ['uk', 'pl', 'ru'],
            ],
            [
                '@type' => 'ContactPoint',
                'email' => 'remzone.wawa@gmail.com',
                'contactType' => 'customer support',
                'availableLanguage' => ['uk', 'pl', 'ru'],
            ],
        ],
    ];

    foreach ( $businesses as $business ) {
        printf(
            "<script type=\"application/ld+json\">%s</script>\n",
            wp_json_encode( $business, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT )
        );
    }

    printf(
        "<script type=\"application/ld+json\">%s</script>\n",
        wp_json_encode( $organization, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT )
    );
}
add_action( 'wp_head', 'stashevsky_print_business_structured_data' );
