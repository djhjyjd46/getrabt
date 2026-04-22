<?php
/*
Template Name: Services
*/

get_header();
get_template_part('template-parts/sections/hero-page');

$services_heading    = get_field('services_heading')    ?: __('Все услуги', 'stashevsky');
$services_filter_all = get_field('services_filter_all') ?: __('Все услуги', 'stashevsky');
$services_row_link   = get_field('services_row_link')   ?: __('Подробнее', 'stashevsky');
?>
<main id="primary" class="site-main page-services bg-bg">
    <section id="services" class="container py-15 px-4 md:py-20 lg:py-[120px]">
        <div class="flex flex-col gap-7 md:gap-10 xl:flex-row xl:gap-[156px] xl:items-center xl:mb-9">
            <h2 class=""><?= esc_html($services_heading) ?></h2>

            <?php
            // Get service categories for current language only
            $current_lang = function_exists('pll_current_language') ? pll_current_language() : '';
            $terms = get_terms(array(
                'taxonomy'   => 'service_cat',
                'hide_empty' => true,
                'lang'       => $current_lang, // Filter by current language
            ));
            ?>

            <div class="services-filters overflow-x-auto whitespace-nowrap scrollbar-hide flex gap-6 lg:gap-10 mb-7 md:mb-10 lg:mb-9 xl:mb-0 ">
                <button
                    data-filter-btn="all"
                    class="uppercase text-base xl:text-lg font-semibold tracking-wider transition-colors duration-300 hover:text-red cursor-pointer text-black"><?= esc_html($services_filter_all) ?></button>

                <?php foreach ($terms as $term) : ?>
                    <button
                        data-filter-btn="<?= $term->slug ?>"
                        class="uppercase text-base xl:text-lg font-semibold tracking-wider transition-colors duration-300 hover:text-red cursor-pointer text-black"><?= esc_html($term->name) ?></button>
                <?php endforeach; ?>
            </div>

        </div>
        <div data-services-wrapper class="services-wrapper relative">
            <!-- Filter Bar -->

            <!-- Services List -->
            <div class="services-list flex flex-col ">
                <?php
                $services_query = new WP_Query(array(
                    'post_type'      => 'service',
                    'posts_per_page' => -1,
                    'post_status'    => 'publish',
                    'lang'           => function_exists('pll_current_language') ? pll_current_language() : '', // Filter by current language
                ));

                if ($services_query->have_posts()) :
                    while ($services_query->have_posts()) : $services_query->the_post();
                        $srv_terms = get_the_terms(get_the_ID(), 'service_cat');
                        $srv_slugs = $srv_terms ? wp_list_pluck($srv_terms, 'slug') : array();
                        $srv_slugs_json = json_encode($srv_slugs);
                ?>
                        <div
                            data-service-row
                            data-service-cats="<?= esc_attr($srv_slugs_json) ?>"
                            class="service-row group border-b border-white border-opacity-30 flex items-start md:items-center xl:gap-x-[400px] lg:gap-x-[300px] md:gap-x-5 gap-6 lg:gap-10 visible ">
                            <!-- Left Column: Icon -->
                            <div class="max-md:mt-5 w-2 md:w-4 lg:w-5 xl:w-6 aspect-square bg-black mt-2 md:mt-0 flex-shrink-0"></div>

                            <!-- Right Column: Content (Title + Link) -->
                            <div class="flex flex-col md:flex-row md:items-center justify-between flex-grow gap-3 md:gap-10 py-3 md:py-8">
                                <h3 class="m-0 text-left">
                                    <a href="<?php the_permalink(); ?>" class="hover:text-red transition-colors font-medium">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                                <a href="<?php the_permalink(); ?>" class="flex items-center gap-3 text-red uppercase text-base xl:text-lg font-semibold tracking-wider hover:opacity-80 transition-opacity whitespace-nowrap">
                                    <?= esc_html($services_row_link) ?>
                                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" class="group-hover:translate-x-1 transition-transform">
                                        <path d="M1 6H11M11 6L6.5 1.5M11 6L6.5 10.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
    </section>
    <?php
    get_template_part('template-parts/sections/cta-diagnostic');
    ?>
</main>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/services-filter.js"></script>
<?php
get_footer();
