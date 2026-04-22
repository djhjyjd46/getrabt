<?php
/**
 * Breadcrumbs Component
 */
$items = [];

// Home
$home_page_id = get_option('page_on_front');
$home_title = $home_page_id ? get_the_title($home_page_id) : esc_html__('Home', 'option');
if ( function_exists('pll_get_post') ) {
    $translated_home_id = pll_get_post($home_page_id, pll_current_language());
    if ( $translated_home_id ) {
        $home_title = get_the_title($translated_home_id);
    }
}
$items[] = [
    'title' => $home_title,
    'url'   => home_url('/')
];

// If it's a single service, add link to Services list
if (is_singular('service')) {
    // Получаем ID страницы услуг для текущего языка
    $current_lang = function_exists('pll_current_language') ? pll_current_language() : 'pl';
    
    // Ищем страницу services на всех языках
    $services_pages = get_pages([
        'meta_key' => '_wp_page_template',
        'meta_value' => 'templates/template-services.php',
        'suppress_filters' => true // Отключаем фильтрацию по языку
    ]);
    
    if ($services_pages) {
        // Находим страницу для текущего языка
        $services_page = null;
        foreach ($services_pages as $page) {
            $page_lang = function_exists('pll_get_post_language') ? pll_get_post_language($page->ID) : 'pl';
            if ($page_lang === $current_lang) {
                $services_page = $page;
                break;
            }
        }
        
        // Если не нашли для текущего языка, берем первую
        if (!$services_page) {
            $services_page = $services_pages[0];
        }
        
        $items[] = [
            'title' => get_the_title($services_page->ID),
            'url'   => get_permalink($services_page->ID)
        ];
    }
}

// If it's a single blog post, add link to Blog page
if (is_singular('post')) {
    $current_lang = function_exists('pll_current_language') ? pll_current_language() : 'pl';
    
    // Ищем страницу блога на всех языках
    $blog_pages = get_pages([
        'meta_key' => '_wp_page_template',
        'meta_value' => 'templates/template-blog.php',
        'suppress_filters' => true
    ]);
    
    if (!$blog_pages) {
        // Если нет страницы с шаблоном blog, ищем страницу с slug 'blog'
        $blog_pages = get_pages([
            'name' => 'blog',
            'suppress_filters' => true
        ]);
    }
    
    if ($blog_pages) {
        $blog_page = null;
        foreach ($blog_pages as $page) {
            $page_lang = function_exists('pll_get_post_language') ? pll_get_post_language($page->ID) : 'pl';
            if ($page_lang === $current_lang) {
                $blog_page = $page;
                break;
            }
        }
        
        if (!$blog_page) {
            $blog_page = $blog_pages[0];
        }
        
        $items[] = [
            'title' => get_the_title($blog_page->ID),
            'url'   => get_permalink($blog_page->ID)
        ];
    }
}

// Current Page
$current_title = get_the_title();

// Определяем стили в зависимости от контекста
$bc_is_post = is_singular('post');
$bc_link_class = $bc_is_post ? 'text-red transition-opacity duration-300' : 'text-white hover:opacity-70 transition-opacity duration-300';
$bc_separator_class = $bc_is_post ? 'bg-red' : 'bg-white';
$bc_current_class = $bc_is_post ? 'text-gray' : 'text-white/50';
$bc_wrapper_class = $bc_is_post ? 'breadcrumbs container flex items-center gap-4 text-xm md:text-base xl:text-lg tracking-wider mt-10 xl:mt-12 mb-8 lg:mb-15' : 'breadcrumbs absolute top-0 left-0 px-4 md:px-5 container flex items-center gap-4 text-xm md:text-base xl:text-lg tracking-wider mt-24 mb-8 md:mb-15 md:mt-[115px] xl:mt-[130px]';
?>
<nav aria-label="breadcrumb" class="<?= esc_attr($bc_wrapper_class) ?>" itemscope itemtype="https://schema.org/BreadcrumbList">
    <?php foreach ($items as $index => $item) : ?>
        <span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="flex items-center gap-4">
            <a itemprop="item" href="<?= esc_url($item['url']) ?>" class="<?= esc_attr($bc_link_class) ?>">
                <span itemprop="name"><?= esc_html($item['title']) ?></span>
            </a>
            <meta itemprop="position" content="<?= esc_attr($index + 1) ?>" />
        </span>
        <!-- Separator -->
        <span class="w-1.5 h-1.5 <?= esc_attr($bc_separator_class) ?> shrink-0"></span>
    <?php endforeach; ?>
    
    <?php $current_position = count($items) + 1; ?>
    <span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem" class="<?= esc_attr($bc_current_class) ?>">
        <span itemprop="name"><?= esc_html($current_title) ?></span>
        <meta itemprop="position" content="<?= esc_attr($current_position) ?>" />
    </span>
</nav>

<?php if ( ! is_front_page() ) :
    $ld_items = [];
    foreach ( $items as $index => $item ) {
        $ld_items[] = [
            '@type'    => 'ListItem',
            'position' => $index + 1,
            'name'     => $item['title'],
            'item'     => $item['url'],
        ];
    }
    $ld_items[] = [
        '@type'    => 'ListItem',
        'position' => count( $items ) + 1,
        'name'     => $current_title,
    ];

    $breadcrumb_ld = [
        '@context'       => 'https://schema.org',
        '@type'          => 'BreadcrumbList',
        'itemListElement' => $ld_items,
    ];
    ?>
    <script type="application/ld+json">
        <?= wp_json_encode( $breadcrumb_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT ) ?>
    </script>
<?php endif; ?>
