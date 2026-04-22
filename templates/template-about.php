<?php
/*
Template Name: About
*/

get_header();
?>

<main id="primary" class="site-main page-about">
    <?php
    $page_id = get_queried_object_id();

    // Priority: Local > Global > Default
    $hero_h1 = get_field('hero_h1', $page_id) ?: get_field('hero_h1', 'options') ?: get_the_title($page_id);
    $hero_desc = get_field('hero_desc', $page_id) ?? get_field('hero_desc', 'options');
    $hero_btn = get_field('hero_btn_text', $page_id) ?? get_field('hero_btn_text', 'options');

    // Background images (Priority: Local > Global)
    $hero_bg_desktop = get_field('hero_bg_desktop', $page_id) ?: get_field('hero_bg_desktop', 'options');
    $hero_bg_tablet = get_field('hero_bg_tablet', $page_id) ?: get_field('hero_bg_tablet', 'options');
    $hero_bg_mobile = get_field('hero_bg_mobile', $page_id) ?: get_field('hero_bg_mobile', 'options');

    // Fallback logic for images
    $hero_bg_fallback = $hero_bg_desktop ?: $hero_bg_tablet ?: $hero_bg_mobile;
    ?>
    <section class="hero hero-page relative isolate text-white" aria-label="<?= esc_attr(strip_tags($hero_h1)) ?>">
        <?php if ($hero_bg_fallback) : ?>
            <picture class="hero-bg absolute -z-10 pointer-events-none h-full w-full overflow-hidden">
                <?php if ($hero_bg_desktop) : ?>
                    <source media="(min-width: 1366px)" srcset="<?= esc_url($hero_bg_desktop) ?>">
                <?php endif; ?>
                <?php if ($hero_bg_tablet) : ?>
                    <source media="(max-width: 1365px)" srcset="<?= esc_url($hero_bg_tablet) ?>">
                <?php endif; ?>
                <?php if ($hero_bg_mobile) : ?>
                    <source media="(max-width: 767px)" srcset="<?= esc_url($hero_bg_mobile) ?>">
                <?php endif; ?>
                <img src="<?= esc_url($hero_bg_fallback) ?>" alt="" aria-hidden="true"
                    class="block h-full w-full object-cover">
            </picture>
        <?php endif; ?>

        <div class="hero-content-2 hero-container ">
              <?php get_template_part('template-parts/components/breadcrumbs'); ?>
            <div class=" flex flex-col lg:grid lg:grid-cols-2 lg:h-full gap-6 w-full mt-8 md:pt-10 xl:pt-[124px]">
                <h1 class="hero-title mb-6 md:mb-8 md:max-w-[720px] lg:max-w-[828px] xl:max-w-[1019px]">
                    <?= wp_kses_post($hero_h1) ?></h1>
                <div class="down flex flex-col justify-between lg:justify-end gap-10 max-md:h-full ">
                    <?php if ($hero_desc) : ?>
                        <p class="h4 max-md:text-center lg:max-w-[326px] xl:max-w-[370px]"><?= wp_kses_post($hero_desc) ?>
                        </p>
                    <?php endif; ?>
                    <button class="btn lg:max-w-[273px] md:max-w-[223px] js-open-callback-modal"><?= esc_html($hero_btn) ?></button>
                </div>
            </div>
        </div>
    </section>
    <section class="models bg-darkblue py-15 md:py-20 xl:py-[120px]">
        <div class="container mx-auto px-4 md:px-0 grid grid-cols-1 lg:grid-cols-2 gap-10 xl:gap-20">
            <div class="down order-2 lg:order-1 bg-[#123145] p-6 md:p-8 xl:p-10 flex flex-col justify-between relative lg:max-w-[295px] lg:h-[320px] xl:max-w-[405px] xl:h-[440px]">
                <div class="top flex justify-between items-start mb-10 xl:mb-15">
                    <span class="text-[54px] md:text-[64px] xl:text-[80px] font-medium text-white leading-none">
                        <?= esc_html(get_field('about_rating_value') ?: '4,8') ?>
                    </span>
                    <div class="w-6 h-6 xl:w-8 xl:h-8 bg-red"></div>
                </div>

                <div class="middle mb-10 xl:mb-15">
                    <p class="h4 text-white uppercase tracking-wider leading-snug">
                        <?= esc_html(get_field('about_rating_desc') ?: 'рейтинг по отзывам клиентов') ?>
                    </p>
                </div>

                <div class="bottom flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <a href="#reviews" class="flex items-center gap-3 group w-fit">
                        <span class="text-white text-lg xl:text-xl font-medium uppercase border-b-2 border-white pb-1 group-hover:border-red transition-all">
                            <?= esc_html(get_field('about_rating_btn_text') ?: 'ОТЗЫВЫ') ?>
                        </span>
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg" class="transition-transform group-hover:translate-x-1 group-hover:-translate-y-1">
                            <path d="M1 11L11 1M11 1H1M11 1V11" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>

                    <?php
                    $rating_img = get_field('about_rating_image');
                    if ($rating_img) :
                    ?>
                        <div class="rating-image h-12 xl:h-15 w-auto rounded-sm overflow-hidden border-2 border-[#123145]">
                            <img src="<?= esc_url($rating_img) ?>" alt="Rating Avatars" class="h-full w-auto block">
                        </div>
                    <?php else : ?>
                        <!-- Fallback or placeholder -->
                        <div class="w-32 h-12 xl:h-15 bg-white/10 rounded-sm"></div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="up order-1 lg:order-2 flex flex-col justify-center">
                <h2 class="h2 text-white mb-10 md:mb-15 max-w-[780px]">
                    <?= esc_html(get_field('about_stats_heading') ?: '20+ услуг, 1 автосервис, полная ответственность') ?>
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-10 md:gap-y-15 xl:gap-x-20">
                    <?php if (have_rows('about_stats')) : $i = 1;
                        while (have_rows('about_stats')) : the_row();
                            $stat_val = get_sub_field('stat_value');
                            $stat_desc = get_sub_field('stat_description');
                    ?>
                            <div class="stat-item">
                                <div class="flex items-center gap-4 mb-3 md:mb-4">
                                    <div class="flex gap-[2px]">
                                        <?php for ($s = 0; $s < 4; $s++) : ?>
                                            <svg width="11" height="10" viewBox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M0 10L5.50001 0H11L5.50001 10H0Z" fill="<?= $s < $i ? '#CA003D' : 'white' ?>" <?= $s >= $i ? 'fill-opacity="0.24"' : '' ?> />
                                            </svg>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="h2 text-white leading-none"><?= esc_html($stat_val) ?></span>
                                </div>
                                <p class="h4 text-white max-w-[280px]"><?= nl2br(esc_html($stat_desc)) ?></p>
                            </div>
                        <?php $i++;
                        endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <?php
    $img_dir = get_template_directory_uri() . '/assets/img/';

    $cards_data = get_field('about_year_practic_cards');
    $gaps_data = get_field('about_year_practic_gaps');

    $grid_items = [];
    if ($cards_data) {
        foreach ($cards_data as $card) {
            $grid_items[] = array_merge($card, ['type' => 'card']);
        }
    }

    if ($gaps_data) {
        // Sort gaps by position ascending to correctly place them by index shifted by previous gaps
        usort($gaps_data, function ($a, $b) {
            return (int)$a['position'] - (int)$b['position'];
        });

        foreach ($gaps_data as $gap) {
            $pos = (int)$gap['position'] - 1; // 1-indexed to 0-indexed
            // Cap index at array length
            if ($pos < 0) $pos = 0;
            if ($pos > count($grid_items)) $pos = count($grid_items);

            array_splice($grid_items, $pos, 0, [array_merge($gap, ['type' => 'gap'])]);
        }
    }
    ?>
    <section id="year-practic" class="container px-4 pt-15 md:pt-20 lg:pt-25 xl:pt-[120px] mx-auto overflow-visible relative">
        <h2 class="mb-6 max-w-[780px]">
            <?= esc_html(get_field('about_year_practic_heading') ?: 'Те, кто действительно разбирается в ремонте автомобилей') ?>
        </h2>

        <div class="relative cards grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5 mt-8 md:mt-10 lg:mt-11 xl:mt-13 year-practic-grid">
            <img class="max-md:hidden absolute top-0 bottom-0 left-0 w-full h-full object-cover z-0 pointer-events-none" src="<?= esc_url($img_dir . 'decor/doroga-big.svg') ?>" alt="декор">

            <?php foreach ($grid_items as $item) : ?>
                <?php if ($item['type'] === 'card') :
                    $photo = $item['photo'];
                    $name = $item['name'];
                    $job = $item['job'];
                    $experience = $item['experience'];
                ?>
                    <div class="team-card relative z-10 flex flex-col bg-white h-full will-change-transform">
                        <div class="photo w-full aspect-[4/3] md:aspect-[4/5] bg-gray-100">
                            <?php if ($photo) : ?>
                                <img src="<?= esc_url($photo['url']) ?>" alt="<?= esc_attr($name) ?>" class="w-full h-full object-cover">
                            <?php endif; ?>
                        </div>
                        <div class="p-4 md:p-5 flex flex-col h-full">
                            <h4 class="h4 mb-5"><?= esc_html($name) ?></h4>
                            <div class="w-full h-px bg-[#D6D6D6] mb-5"></div>
                            <div class="mt-auto flex flex-col gap-1">
                                <p class="text-sm md:text-lg"><?= esc_html($job) ?></p>
                                <p class="text-sm md:text-lg"><?= esc_html($experience) ?></p>
                            </div>
                        </div>
                    </div>

                <?php else : // Type Gap 
                    $show_desktop = $item['desktop'];
                    $show_mobile = $item['mobile'];

                    $vis_class = 'is-empty ';
                    if (!$show_desktop) $vis_class .= ' md:hidden'; // Hidden on md (tablet) and lg (desktop)
                    if (!$show_mobile) $vis_class .= ' max-md:hidden';
                ?>
                    <div class="card relative z-10 <?= esc_attr($vis_class) ?> pointer-events-none p-0 min-h-0 md:min-h-[304px] lg:min-h-[377px] xl:min-h-[380px]"></div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>
    <?php get_template_part('template-parts/front-page/reviews'); ?>
    <?php get_template_part('template-parts/sections/cta-about'); ?>
</main>
<?php
get_footer();
