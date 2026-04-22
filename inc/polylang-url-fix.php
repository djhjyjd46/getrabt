<?php
/**
 * Полная эмуляция функционала Polylang Pro для работы с одинаковыми slugами
 * 
 * В Polylang Pro есть возможность использовать одинаковые slugи для переводов.
 * Этот файл эмулирует это поведение в бесплатной версии.
 * 
 * @author Custom
 * @version 2.1
 */

// Очищаем кэш OPCache для разработки
if (function_exists('opcache_reset')) {
    @opcache_reset();
}

/**
 * ОЧЕНЬ РАННЕЕ определение языка для страниц пагинации блога
 * Устанавливаем cookie ДО инициализации Polylang
 */
function stashevsky_early_blog_lang_fix() {
    if (isset($_SERVER['REQUEST_URI'])) {
        $uri = $_SERVER['REQUEST_URI'];
        
        // Паттерн: /en/blog/page/2/
        if (preg_match('#^/([a-z]{2})/blog/page/([0-9]+)#', $uri, $matches)) {
            $lang_slug = $matches[1];
            
            // Устанавливаем cookie языка до инициализации Polylang
            if (!isset($_COOKIE['pll_language']) || $_COOKIE['pll_language'] !== $lang_slug) {
                setcookie('pll_language', $lang_slug, time() + YEAR_IN_SECONDS, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true);
                $_COOKIE['pll_language'] = $lang_slug;
            }
        }
    }
}
// Самый ранний возможный хук - до загрузки плагинов
add_action('setup_theme', 'stashevsky_early_blog_lang_fix', 1);

/**
 * Фильтр для принудительной установки языка на страницах пагинации блога
 * Этот фильтр вызывается Polylang в методе set_language()
 */
function stashevsky_force_blog_pagination_lang($curlang) {
    if (!function_exists('PLL') || !PLL()) {
        return $curlang;
    }
    
    // Проверяем URL
    if (isset($_SERVER['REQUEST_URI'])) {
        $uri = $_SERVER['REQUEST_URI'];
        
        // Паттерн: /en/blog/page/2/
        if (preg_match('#^/([a-z]{2})/blog/page/([0-9]+)#', $uri, $matches)) {
            $lang_slug = $matches[1];
            
            // Получаем объект языка
            $lang = PLL()->model->get_language($lang_slug);
            if ($lang) {
                return $lang;
            }
        }
    }
    
    return $curlang;
}
// Приоритет 1 - сработает первым
add_filter('pll_get_current_language', 'stashevsky_force_blog_pagination_lang', 1);

function stashevsky_get_language_home_url($lang_code, $default_lang = '') {
    if (empty($lang_code)) {
        return home_url('/');
    }

    if (function_exists('pll_home_url')) {
        $home_url = pll_home_url($lang_code);
        if (!empty($home_url)) {
            return $home_url;
        }
    }

    if ($default_lang && $lang_code === $default_lang) {
        return home_url('/');
    }

    return home_url('/' . trim($lang_code, '/') . '/');
}

function stashevsky_fix_front_page_switcher_urls($pll_langs, $default_lang = '') {
    foreach ($pll_langs as $lang_code => &$link_data) {
        $link_data['url'] = stashevsky_get_language_home_url($lang_code, $default_lang);
        $link_data['disabled'] = false;
    }
    unset($link_data);

    return $pll_langs;
}

/**
 * Получает правильные URL переводов для текущей страницы
 * Работает как pll_get_post_translations() в Pro версии
 * 
 * @param array $pll_langs Массив ссылок от pll_the_languages(['raw' => 1])
 * @return array Исправленный массив ссылок
 */
function stashevsky_fix_polylang_switcher_urls($pll_langs) {
    // Если массив пустой - возвращаем как есть
    if (empty($pll_langs)) {
        return $pll_langs;
    }
    
    // Если Polylang не активен
    if (!function_exists('pll_get_post_language')) {
        return $pll_langs;
    }

    $default_lang = function_exists('stashevsky_get_default_lang') ? stashevsky_get_default_lang() : '';
    $front_page_id = (int) get_option('page_on_front');
    
    global $wpdb;
    
    // Получаем текущий объект (страница, запись, и т.д.)
    $queried_object = get_queried_object();
    
    // Если это не singular (не страница/запись) - возвращаем как есть
    if (!is_singular() || !$queried_object) {
        if (is_front_page()) {
            return stashevsky_fix_front_page_switcher_urls($pll_langs, $default_lang);
        }
        return $pll_langs;
    }
    
    $current_id = $queried_object->ID;
    $current_slug = get_post_field('post_name', $current_id);
    $post_type = get_post_field('post_type', $current_id);
    $is_front_page_switch = is_front_page() || ($front_page_id > 0 && (int) $current_id === $front_page_id);

    if ($is_front_page_switch) {
        return stashevsky_fix_front_page_switcher_urls($pll_langs, $default_lang);
    }
    
    // Проверяем, что это поддерживаемый тип поста
    $supported_types = ['page', 'post', 'service'];
    if (!in_array($post_type, $supported_types)) {
        if ($is_front_page_switch && $default_lang && isset($pll_langs[$default_lang])) {
            $pll_langs[$default_lang]['url'] = home_url('/');
        }
        return $pll_langs;
    }
    
    if (empty($current_slug)) {
        if ($is_front_page_switch && $default_lang && isset($pll_langs[$default_lang])) {
            $pll_langs[$default_lang]['url'] = home_url('/');
        }
        return $pll_langs;
    }
    
    // Находим ВСЕ записи с этим slug и типом поста
    $posts = $wpdb->get_results($wpdb->prepare("
        SELECT ID, post_type
        FROM {$wpdb->posts}
        WHERE post_name = %s
        AND post_type = %s
        AND post_status = 'publish'
    ", $current_slug, $post_type));
    
    // Для post — slug разные на каждом языке, ищем через post_translations taxonomy
    if ($post_type === 'post') {
        $terms = wp_get_object_terms($current_id, 'post_translations');
        if (!empty($terms) && !is_wp_error($terms)) {
            $term_id = $terms[0]->term_id;
            $translated_ids = $wpdb->get_col($wpdb->prepare("
                SELECT p.ID
                FROM {$wpdb->posts} p
                INNER JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id
                WHERE tr.term_taxonomy_id = %d
                AND p.post_status = 'publish'
            ", $term_id));
            
            // Создаём маппинг: язык → ID
            $lang_to_id = [];
            foreach ($translated_ids as $tid) {
                $lang = pll_get_post_language($tid);
                if ($lang) {
                    $lang_to_id[$lang] = $tid;
                }
            }
            
            // Исправляем URL для каждого языка
            foreach ($pll_langs as $lang_code => &$link_data) {
                if (isset($lang_to_id[$lang_code])) {
                    $link_data['url'] = get_permalink($lang_to_id[$lang_code]);
                } else {
                    // Перевода нет — помечаем как disabled
                    $link_data['url'] = '#';
                    $link_data['disabled'] = true;
                }
            }
        }
        return $pll_langs;
    }
    
    // Для page/service — одинаковые slug
    if (count($posts) <= 1) {
        return $pll_langs;
    }
    
    // Создаём маппинг: язык → ID записи
    $lang_to_id = [];
    foreach ($posts as $post) {
        $lang = pll_get_post_language($post->ID);
        if ($lang) {
            $lang_to_id[$lang] = $post->ID;
        }
    }
    
    // Исправляем URL для каждого языка
    foreach ($pll_langs as $lang_code => &$link_data) {
        if (isset($lang_to_id[$lang_code])) {
            $correct_url = get_permalink($lang_to_id[$lang_code]);
            if ($is_front_page_switch && $default_lang && $lang_code === $default_lang) {
                $correct_url = home_url('/');
            }
            $link_data['url'] = $correct_url;
        } else {
            // Перевода нет — помечаем как disabled
            $link_data['url'] = '#';
            $link_data['disabled'] = true;
        }
    }
    
    return $pll_langs;
}

/**
 * Исправляет URL пагинации для мультиязычности Polylang
 * Убирает дублирование языкового префикса
 * 
 * @param string $link URL пагинации
 * @return string Исправленный URL
 */
function stashevsky_fix_pagination_lang($link) {
    // Если Polylang не активен - возвращаем как есть
    if (!function_exists('pll_current_language') || !function_exists('pll_default_language')) {
        return $link;
    }
    
    // Отладка: логируем вызовы
    // error_log('PAGINATION FILTER CALLED: ' . $link);
    
    // Проверяем на дублирование языкового префикса /en/en/ или /ru/ru/ и т.д.
    if (function_exists('PLL') && PLL() && isset(PLL()->model)) {
        foreach (PLL()->model->get_languages_list() as $lang) {
            $double_prefix = '/' . $lang->slug . '/' . $lang->slug . '/';
            if (strpos($link, $double_prefix) !== false) {
                // Убираем дублирование
                $original_link = $link;
                $link = str_replace($double_prefix, '/' . $lang->slug . '/', $link);
                // error_log('PAGINATION FIX: ' . $original_link . ' -> ' . $link);
                break;
            }
        }
    }
    
    return $link;
}

// Используем фильтр get_pagenum_link с высоким приоритетом
add_filter('get_pagenum_link', 'stashevsky_fix_pagination_lang', 100);

/**
 * Принудительно устанавливает язык для страниц пагинации блога
 * Когда URL вида /en/blog/page/2/, Polylang может не определить язык
 */
function stashevsky_fix_blog_pagination_language() {
    if (!function_exists('PLL') || !PLL()) {
        return;
    }
    
    global $wp;
    
    // Паттерн: /en/blog/page/2/
    $request = '/' . trim($wp->request, '/');
    
    if (preg_match('#^/([a-z]{2})/blog/page/([0-9]+)$#', $request, $matches)) {
        $lang_slug = $matches[1];
        $page_num = (int)$matches[2];
        
        // Устанавливаем язык из URL
        $lang = PLL()->model->get_language($lang_slug);
        if ($lang) {
            PLL()->curlang = $lang;
            
            // Также устанавливаем query var для lang
            set_query_var('lang', $lang_slug);
        }
    }
}
// Используем более ранний хук - parse_query
add_action('parse_query', 'stashevsky_fix_blog_pagination_language', 1);
