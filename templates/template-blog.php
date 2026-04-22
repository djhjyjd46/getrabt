<?php
/*
Template Name: Blog
*/

get_header();
$img_dir = get_template_directory_uri() . '/assets/img/decor/';
$title = get_field('breadcrumbs_title', 'option');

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

// Current Page
$current_title = get_the_title();
?>



<section class="blog-hero bg-darkblue text-white py-20 md:py-25 lg:py-[115px] relative isolate">
    <img src="<?= esc_url($img_dir . 'blog-decor.png') ?>" alt="blog-decor"
        class="absolute z-0 pointer-events-none top-0 left-1/2 transform -translate-x-1/2 w-full h-full object-cover">
    <div class="container px-4 md:px-0">
        <nav
            class="breadcrumbs container flex items-center gap-4 text-xm md:text-base xl:text-lg tracking-wider mb-8 lg:mb-15">
            <?php foreach ($items as $index => $item) : ?>
            <a href="<?= esc_url($item['url']) ?>" class="text-white hover:opacity-70 transition-opacity duration-300">
                <?= esc_html($item['title']) ?>
            </a>
            <!-- Separator -->
            <span class="w-1.5 h-1.5 bg-white shrink-0"></span>
            <?php endforeach; ?>

            <!-- Current Page Title (Last item) -->
            <span class="text-white/50">
                <?= esc_html($current_title) ?>
            </span>
        </nav>
        <?php $blog_h1 = get_field('blog_h1'); ?>
        <h1
            class="hero-title mb-0 max-w-[1019px] whitespace-pre-line md:whitespace-normal lg:whitespace-pre-line text-left">
            <?= esc_html($blog_h1) ?></h1>
    </div>
</section>

<main id="primary" class="site-main page-blog bg-[#F7F7F7]">

    <section id="blog" class="container py-15 px-4 md:py-20 lg:py-[120px]">
        <div class="flex flex-col gap-7 md:gap-10 xl:mb-12">

            <?php
            // Get categories for current language only
            $current_lang = function_exists('pll_current_language') ? pll_current_language() : '';
            $categories = get_categories(array(
                'hide_empty' => false, // Set to true if you only want cats with posts
                'lang'       => $current_lang, // Filter by current language
            ));
            ?>

            <!-- Categories Filter -->
             
            <div
                class="blog-filters overflow-x-auto whitespace-nowrap scrollbar-hide flex gap-6 lg:gap-10 mb-8 md:mb-12">
                <?php 
                // Получаем текст кнопки "Все записи" из ACF
                $all_posts_label = get_field('blog_all_posts_label');
                if (!$all_posts_label) {
                    $all_posts_label = esc_html__('All Posts', 'stashevsky');
                }
                ?>
                <button data-filter-btn="all"
                    class="uppercase text-base xl:text-lg font-semibold tracking-wider transition-colors duration-300 hover:text-red cursor-pointer text-red">
                    <?= esc_html($all_posts_label) ?>
                </button>
                
                <?php foreach ($categories as $cat) :
                    if ($cat->slug === 'uncategorized') continue; ?>
                    
                <button data-filter-btn="<?= esc_attr($cat->slug) ?>"
                    class="uppercase text-base xl:text-lg font-semibold tracking-wider transition-colors duration-300 hover:text-red cursor-pointer text-black">
                    <?= esc_html($cat->name) ?>
                </button>
                <?php endforeach; ?>
            </div>

            <!-- Posts Grid -->
            <div class="blog-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5 mb-8 md:mb-12">
                <?php
                $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                $blog_query = new WP_Query(array(
                    'post_type'      => 'post',
                    'posts_per_page' => 8, // Set a standard limit to trigger pagination
                    'paged'          => $paged,
                    'post_status'    => 'publish',
                    'lang'           => $current_lang, // Filter by current language
                ));

                if ($blog_query->have_posts()) :
                    while ($blog_query->have_posts()) : $blog_query->the_post();
                        $post_cats = get_the_category();
                        $cat_slugs = wp_list_pluck($post_cats, 'slug');
                        $cat_slugs_json = json_encode($cat_slugs);
                ?>
                <article data-post-card data-post-cats="<?= esc_attr($cat_slugs_json) ?>"
                    class="blog-card group bg-white flex flex-col h-full transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">

                    <a href="<?php the_permalink(); ?>" class="block overflow-hidden aspect-[4/3] w-full">
                        <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('medium_large', array('class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-105')); ?>
                        <?php else : ?>
                        <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400">Post Image</span>
                        </div>
                        <?php endif; ?>
                    </a>

                    <div class="p-4 md:p-5 flex flex-col justify-between flex-grow xl:h-[181px] lg:h-[170px] h-[134px]">
                        <h4 class="h4 text-left group-hover:text-red transition-colors line-clamp-3">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h4>
                        <div class="mt-auto flex items-center justify-between">
                            <span class="text-sm xl:text-lg text-[#002137]/50 tracking-wider">
                                <?= get_the_date('d.m.Y') ?>
                            </span>
                        </div>
                    </div>
                </article>
                <?php
                    endwhile;
                    // Pagination
                    echo '<div class="pagination-wrapper col-span-full mt-10 md:mt-15 lg:mt-20 flex justify-center">';
                    echo paginate_links(array(
                        'base'      => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
                        'format'    => '',
                        'total'     => $blog_query->max_num_pages,
                        'current'   => $paged,
                        'prev_text' => '<svg width="12" height="12" viewBox="0 0 12 12" fill="none" class="rotate-180"><path d="M1 6H11M11 6L6.5 1.5M11 6L6.5 10.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>',
                        'next_text' => '<svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M1 6H11M11 6L6.5 1.5M11 6L6.5 10.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>',
                        'type'      => 'list',
                    ));
                    echo '</div>';

                    wp_reset_postdata();
                else :
                    ?>
                <p class="col-span-full text-center py-10 opacity-60"><?= esc_html_e('На данный момент статей нет.', 'stashevsky') ?></p>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <!-- The same CTA as on About and services -->
    <?php get_template_part('template-parts/sections/cta-about'); ?>

</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const filterBtns = document.querySelectorAll('[data-filter-btn]');
    const postCards = document.querySelectorAll('[data-post-card]');

    if (!filterBtns.length || !postCards.length) return;

    // Устанавливаем "Все записи" как активный фильтр по умолчанию
    const allBtn = document.querySelector('[data-filter-btn="all"]');
    if (allBtn) {
        allBtn.classList.add('text-red');
        allBtn.classList.remove('text-black');
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.dataset.filterBtn;

            // Update UI - все кнопки чёрные
            filterBtns.forEach(b => {
                b.classList.remove('text-red');
                b.classList.add('text-black');
            });
            // Активная кнопка красная
            btn.classList.remove('text-black');
            btn.classList.add('text-red');

            // Filter logic
            postCards.forEach(card => {
                const cats = JSON.parse(card.dataset.post_cats || card.dataset
                    .postCats || '[]');
                if (filter === 'all' || cats.includes(filter)) {
                    card.style.display = 'flex';
                    // Re-trigger entrance animation if needed
                    setTimeout(() => card.style.opacity = '1', 10);
                } else {
                    card.style.display = 'none';
                    card.style.opacity = '0';
                }
            });
        });
    });
});
</script>

<?php
get_footer();