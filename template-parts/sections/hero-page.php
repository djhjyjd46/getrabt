<?php
$page_id = get_queried_object_id();

// Priority: Local > Global > Default
$hero_h1 = get_field('hero_h1', $page_id) ?: get_field('hero_h1', 'options') ?: get_the_title($page_id);
$hero_desc = get_field('hero_desc', $page_id) ?? get_field('hero_desc', 'options');
$hero_btn = get_field('hero_btn_text', 'option');

// Background images (Priority: Local > Global)
$hero_bg_desktop = get_field('hero_bg_desktop', $page_id) ?: get_field('hero_bg_desktop', 'option');
$hero_bg_tablet = get_field('hero_bg_tablet', $page_id) ?: get_field('hero_bg_tablet', 'option');
$hero_bg_mobile = get_field('hero_bg_mobile', $page_id) ?: get_field('hero_bg_mobile', 'option');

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
            <img src="<?= esc_url($hero_bg_fallback) ?>" alt="" aria-hidden="true" class="block h-full w-full object-cover">
        </picture>
    <?php endif; ?>

    <div class="hero-content-2 hero-container relative">
       <?php get_template_part('template-parts/components/breadcrumbs'); ?>
        <div class=" t-border flex flex-col lg:flex-row lg:justify-between w-full">
            <h1 class="hero-title mb-6 md:mb-8 md:max-w-[720px] lg:max-w-[828px] xl:max-w-[1019px] xl:whitespace-pre-line"><?= wp_kses_post($hero_h1) ?></h1>
            <div class="down flex flex-col justify-between gap-10 max-md:h-full lg:items-end">
                <?php if ($hero_desc) : ?>
                    <p class="h4 max-md:text-center lg:max-w-[326px] xl:max-w-[370px] lg:text-right"><?= wp_kses_post($hero_desc) ?></p>
                <?php endif; ?>
                <button class="btn lg:max-w-[273px] md:max-w-[223px] js-open-callback-modal"><?= esc_html($hero_btn) ?></button>
            </div>
        </div>
    </div>
</section>