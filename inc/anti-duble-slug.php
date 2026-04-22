<?php
/**
 * Полное решение для Polylang: автофильтрация записей по языку
 * 
 * Решает проблему, когда WordPress добавляет -2, -3 к слагам переводов
 * Работает с любыми типами записей: страницы, посты, произвольные типы
 * 
 * @author Разработчик
 * @version 1.0
 */

// 0. Разрешаем одинаковые slug для разных языковых версий (переводов)
// Без этого WordPress при сохранении страницы добавляет -2, -3 к slug и вся система ломается
add_filter('wp_unique_post_slug', 'allow_duplicate_slug_for_translations', 10, 6);

function allow_duplicate_slug_for_translations($slug, $post_ID, $post_status, $post_type, $post_parent, $original_slug) {
    // Только в поддерживаемых типах
    if (!in_array($post_type, ['page', 'post', 'service'])) {
        return $slug;
    }

    // Если slug не изменился — ничего не делаем
    if ($slug === $original_slug) {
        return $slug;
    }

    // WordPress хочет сделать slug уникальным — проверяем, можно ли это предотвратить
    if (!function_exists('pll_get_post_language')) {
        return $slug;
    }

    global $wpdb;

    // Находим конфликтующие записи с таким же оригинальным slug
    $conflicts = $wpdb->get_col($wpdb->prepare("
        SELECT ID FROM {$wpdb->posts}
        WHERE post_name = %s
        AND post_type = %s
        AND post_status IN ('publish', 'draft', 'pending', 'future')
        AND ID != %d
    ", $original_slug, $post_type, $post_ID));

    if (empty($conflicts)) {
        return $slug;
    }

    $current_post_lang = pll_get_post_language($post_ID);

    // Проверяем: все конфликтующие записи — другие языки?
    $all_different_lang = true;
    foreach ($conflicts as $conflict_id) {
        $conflict_lang = pll_get_post_language($conflict_id);
        // Если язык совпадает или не определён — не разрешаем дубль
        if (!$conflict_lang || $conflict_lang === $current_post_lang) {
            $all_different_lang = false;
            break;
        }
    }

    // Все конфликты — другие языки: разрешаем одинаковый slug
    if ($all_different_lang) {
        return $original_slug;
    }

    return $slug;
}

// 1.5. Принудительно устанавливаем язык из URL для CPT service
add_filter('pll_preferred_language', 'force_language_from_url', 0);

function force_language_from_url($lang) {
    if (is_admin()) return $lang;
    
    $request_uri = $_SERVER['REQUEST_URI'] ?? '';
    $parts = explode('/', trim($request_uri, '/'));
    $first_part = $parts[0] ?? '';
    
    $available_langs = ['pl', 'ru', 'ua', 'en'];
    if (in_array($first_part, $available_langs, true)) {
        return $first_part;
    }

    if (function_exists('stashevsky_get_default_lang_by_host')) {
        $host_default = stashevsky_get_default_lang_by_host();
        if ($host_default) {
            return $host_default;
        }
    }
    
    // Если нет префикса, проверяем если это service
    if (isset($parts[0]) && $parts[0] === 'services') {
        return 'pl'; // Default language
    }
    
    return $lang;
}

// 2. Главный хук: фильтруем запрос по языку ПЕРЕД выполнением (priority 0 - самый первый!)
add_action('parse_request', 'handle_duplicate_slugs_by_language', 0);

/**
 * Обрабатывает запросы к страницам с одинаковыми slugами
 * Фильтрует по языку и показывает правильную страницу
 */
function handle_duplicate_slugs_by_language() {
    global $wp, $wpdb;
    
    // Не в админке
    if (is_admin()) {
        return;
    }
    
    // Если Polylang не активен
    if (!function_exists('pll_current_language') || !function_exists('pll_get_post_language')) {
        return;
    }
    
    // Получаем запрошенный slug
    $requested_path = trim($wp->request, '/');
    $parts = explode('/', $requested_path);
    // Для пагинированных URL типа /en/blog/page/2/ — используем pagename из query_vars,
    // иначе end($parts) вернёт '2' вместо 'blog'.
    if (!empty($wp->query_vars['pagename'])) {
        $slug = $wp->query_vars['pagename'];
    } elseif (!empty($wp->query_vars['name'])) {
        $slug = $wp->query_vars['name'];
    } else {
        $slug = end($parts);
    }
    
    // Если это не singular запрос - выходим
    if (!isset($wp->query_vars['pagename']) && !isset($wp->query_vars['name']) && !isset($wp->query_vars['service']) && !isset($wp->query_vars['services'])) {
        return;
    }
    
    // Определяем язык ИЗ URL (не из Polylang!)
    $current_lang = 'pl'; // По умолчанию
    $first_part = $parts[0];
    $available_langs = ['pl', 'ru', 'ua', 'en'];
    if (in_array($first_part, $available_langs)) {
        $current_lang = $first_part;
    }
    
    // Определяем тип поста
    $post_type = 'page';
    if (isset($wp->query_vars['name'])) {
        // Проверяем если это CPT service
        if (isset($wp->query_vars['post_type']) && $wp->query_vars['post_type'] === 'service') {
            $post_type = 'service';
        } elseif (isset($wp->query_vars['service'])) {
            $post_type = 'service';
        } else {
            $post_type = 'post'; // или кастомный тип
        }
    } elseif (isset($wp->query_vars['service'])) {
        $post_type = 'service';
        $slug = $wp->query_vars['service'];
    } elseif (isset($wp->query_vars['services'])) {
        $post_type = 'service';
        $slug = $wp->query_vars['services'];
    }
    
    // Находим ВСЕ записи с этим slug
    $posts = $wpdb->get_results($wpdb->prepare("
        SELECT ID, post_type
        FROM {$wpdb->posts}
        WHERE post_name = %s
        AND post_type IN ('page', 'post', 'service')
        AND post_status = 'publish'
    ", $slug));
    
    // Если запись одна - не вмешиваемся (блог-посты с уникальными slug)
    if (count($posts) <= 1) {
        // Если это service с одиночным slug - всё равно установим p+curlang
        if (!empty($posts) && $posts[0]->post_type === 'service') {
            $post = $posts[0];
            $wp->query_vars['p'] = $post->ID;
            $wp->query_vars['post_type'] = 'service';
            unset($wp->query_vars['services']);
            unset($wp->query_vars['service']);
            unset($wp->query_vars['name']);
            unset($wp->query_vars['page_id']);
            unset($wp->query_vars['pagename']);
            if (function_exists('PLL') && !is_null(PLL()->curlang)) {
                $lang_obj = PLL()->model->get_language($current_lang);
                if ($lang_obj) PLL()->curlang = $lang_obj;
            }
        }
        return;
    }
    
    // Фильтруем по языку (только для записей с дубликатами slug)
    foreach ($posts as $post) {
        $page_lang = pll_get_post_language($post->ID);
        
        // Если язык совпадает - используем эту запись
        if ($page_lang === $current_lang) {
            if ($post->post_type === 'service') {
                // Указываем конкретный ID - Polylang не сможет заменить
                $wp->query_vars['p'] = $post->ID;
                $wp->query_vars['post_type'] = 'service';
                unset($wp->query_vars['services']);
                unset($wp->query_vars['service']);
                unset($wp->query_vars['name']);
                unset($wp->query_vars['page_id']);
                unset($wp->query_vars['pagename']);
                if (function_exists('PLL') && !is_null(PLL()->curlang)) {
                    $lang_obj = PLL()->model->get_language($current_lang);
                    if ($lang_obj) PLL()->curlang = $lang_obj;
                }
            } elseif ($post->post_type === 'page') {
                // Для page - устанавливаем page_id
                $wp->query_vars['page_id'] = $post->ID;
                unset($wp->query_vars['pagename']);
                unset($wp->query_vars['name']);
            }
            // Для post - не меняем query_vars (WordPress сам разберётся)
            return;
        }
    }
}

// 3. Дополнительно: чиним навигацию (чтобы меню не дублировалось)
add_filter('wp_get_nav_menu_items', 'filter_menu_items_by_language', 10, 3);

/**
 * Фильтрует пункты меню, оставляя только те, чей язык совпадает с текущим
 * 
 * @param array $items Пункты меню
 * @param object $menu Объект меню
 * @param array $args Аргументы
 * @return array Отфильтрованные пункты меню
 */
function filter_menu_items_by_language($items, $menu, $args) {
    // Ничего не делаем в админке
    if (is_admin()) {
        return $items;
    }
    
    // Если функции Polylang нет — выходим
    if (!function_exists('pll_current_language') || !function_exists('pll_get_post_language')) {
        return $items;
    }
    
    $current_lang = pll_current_language();
    if (empty($current_lang)) {
        return $items;
    }
    
    $filtered = array();
    foreach ($items as $item) {
        // Если у пункта меню есть связанный пост
        if (!empty($item->object_id)) {
            $item_lang = pll_get_post_language($item->object_id);
            
            // Если язык не совпадает — пропускаем пункт
            if ($item_lang !== $current_lang) {
                continue;
            }
        }
        $filtered[] = $item;
    }
    
    return $filtered;
}

// 4. Дополнительно: чиним ссылки в навигации (чтобы вели на правильный язык)
add_filter('page_link', 'fix_nav_link_language', 10, 2);
add_filter('post_link', 'fix_nav_link_language', 10, 2);
add_filter('post_type_link', 'fix_nav_link_language', 10, 2);

/**
 * Исправляет ссылки в навигации, чтобы они вели на страницу с правильным языком
 * 
 * @param string $link Ссылка
 * @param int|WP_Post $post Пост или ID
 * @return string Исправленная ссылка
 */
function fix_nav_link_language($link, $post) {
    // Если функции Polylang нет — возвращаем как есть
    if (!function_exists('pll_current_language') || !function_exists('pll_get_post_language')) {
        return $link;
    }
    
    // Если пост передан как ID — получаем объект
    if (is_numeric($post)) {
        $post = get_post($post);
    }
    
    if (!$post || is_wp_error($post)) {
        return $link;
    }
    
    $post_lang = pll_get_post_language($post->ID);
    $current_lang = pll_current_language();
    
    // Если язык поста не совпадает с текущим — пробуем найти перевод
    if ($post_lang !== $current_lang && function_exists('pll_get_post')) {
        $translated_id = pll_get_post($post->ID, $current_lang);
        if ($translated_id && $translated_id !== $post->ID) {
            $translated_post = get_post($translated_id);
            if ($translated_post) {
                return get_permalink($translated_post);
            }
        }
    }
    
    return $link;
}

// 5. Фильтрация таксономий по языку (категории, метки и т.д.)
add_filter('get_terms_args', 'filter_terms_by_language_args', 10, 2);

/**
 * Добавляет параметр языка к запросу таксономий
 * 
 * @param array $args Аргументы запроса
 * @param array $taxonomies Таксономии
 * @return array Изменённые аргументы
 */
function filter_terms_by_language_args($args, $taxonomies) {
    // Ничего не делаем в админке
    if (is_admin()) {
        return $args;
    }
    
    // Если функции Polylang нет — выходим
    if (!function_exists('pll_current_language')) {
        return $args;
    }
    
    $current_lang = pll_current_language();
    if (empty($current_lang)) {
        return $args;
    }
    
    // Polylang поддерживает параметр lang для фильтрации таксономий
    $args['lang'] = $current_lang;
    
    return $args;
}