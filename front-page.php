<?php
get_header();
$img_dir = get_template_directory_uri() . '/assets/img/';
$hero_heading = function_exists('get_field') ? get_field('hero_heading') : '';
$hero_description = function_exists('get_field') ? get_field('hero_description') : '';
$hero_primary_label = function_exists('get_field') ? get_field('hero_primary_label') : '';
$hero_primary_note = function_exists('get_field') ? get_field('hero_primary_note') : '';
$hero_secondary_label = function_exists('get_field') ? get_field('hero_secondary_label') : '';
$hero_about_label = function_exists('get_field') ? get_field('hero_about_label') : '';
$hero_partner_note = function_exists('get_field') ? get_field('hero_partner_note') : '';
$partner_heading = function_exists('get_field') ? get_field('partner_heading') : '';
$partner_logos = function_exists('get_field') ? get_field('partner_logos') : array();
$adv_cards = function_exists('get_field') ? get_field('adv_cards') : array();
$hero_bg_mobile = function_exists('get_field') ? get_field('hero_bg_mobile') : '';
$hero_bg_tablet = function_exists('get_field') ? get_field('hero_bg_tablet') : '';
$hero_bg_laptop = function_exists('get_field') ? get_field('hero_bg_laptop') : '';
$hero_bg_desktop = function_exists('get_field') ? get_field('hero_bg_desktop') : '';
$hero_bg_fallback = $hero_bg_desktop ?: $img_dir . 'hero-bg.jpg';
?>
<div class="hero relative isolate text-white">
    <picture class="hero-bg absolute inset-0 z-0 pointer-events-none h-full w-full overflow-hidden">
        <?php if ($hero_bg_desktop) : ?>
            <source media="(min-width: 1920px)" srcset="<?= esc_url($hero_bg_desktop) ?>">
        <?php endif; ?>
        <?php if ($hero_bg_tablet) : ?>
            <source media="(min-width: 768px)" srcset="<?= esc_url($hero_bg_tablet) ?>">
        <?php endif; ?>
        <?php if ($hero_bg_mobile) : ?>
            <source media="(max-width: 767px)" srcset="<?= esc_url($hero_bg_mobile) ?>">
        <?php endif; ?>
        <img src="<?= esc_url($hero_bg_fallback) ?>" alt="Фон" class="block h-full w-full object-cover">
    </picture>
    <div class="hero-content relative z-10 pt-16 md:pt-[75px] xl:pt-[89px] w-full">
        <div class="flex flex-col gap-0 md:gap-15 lg:flex-row container mx-auto">
            <div
                class="flex flex-col items-center md:items-start gap-[128px] md:gap-10 pt-10 md:pt-15 grow px-4 md:px-0">
                <div class="flex flex-col items-center md:items-start lg:max-w-[784px] xl:max-w-[1029px]">
                    <h1 class="md:text-left">
                        <?= esc_html($hero_heading ?: '5000+ автомобилей обслужены там, где заботятся не только о машине, но и о клиенте') ?>
                    </h1>
                    <p class="hero-description md:max-w-[539px] max-md:text-center md:text-base">
                        <?= esc_html($hero_description ?: 'Фото каждого этапа, согласование работ до начала, цена не меняется без вашего подтверждения, гарантия до 12 месяцев') ?>
                    </p>
                </div>
                <div
                    class="btns flex flex-col items-center gap-8 w-full md:flex-row md:items-start mb-3 md:gap-5 lg:mb-15">
                    <div class="flex flex-col gap-4 w-full md:w-auto">
                        <a href="#section-diagnostic"
                            class="btn md:w-[284px] xl:w-[333px] js-scroll-to"><?= esc_html($hero_primary_label ?: 'Записаться на диагностику') ?></a>
                        <span
                            class="text-sm text-center opacity-55"><?= esc_html($hero_primary_note ?: '(бесплатно)') ?></span>
                    </div>
                    <button
                        class="btn btn--white md:w-[197px] xl:w-[235px] js-open-callback-modal"><?= esc_html($hero_secondary_label ?: 'Оставить заявку') ?></button>
                </div>
            </div>
            <div
                class="partner hidden md:flex  bg-[#0F0F0F] px-4 py-15 flex-col gap-10 md:max-w-[728px] md:mx-auto md:flex-row-reverse md:gap-10 md:py-5 md:px-5 md:justify-between md:mb-15 md:min-w-[296px] lg:w-[295px] lg:flex-col lg:gap-16 xl:gap-19 lg:justify-start lg:mt-15 lg:items-end lg:h-[348px] xl:w-[405px] xl:h-[363px] xl:shrink-0">
                <div class="flex flex-col items-center">
                    <span
                        class="text-sm text-center opacity-55 mb-4 xl:text-lg"><?= esc_html($partner_heading ?: 'официальный партнер') ?></span>
                    <div class="flex justify-center items-center gap-5">
                        <?php if (! empty($partner_logos) && is_iterable($partner_logos)) : ?>
                            <?php foreach ($partner_logos as $index => $partner_logo) : ?>
                                <?php $logo_url = $partner_logo['logo_image'] ?? ''; ?>
                                <img class="aspect-square w-11 xl:w-[52px]" src="<?= esc_url($logo_url) ?>"
                                    alt="Партнер <?= esc_attr((string) ($index + 1)) ?>">
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="flex flex-col items-center gap-6  md:items-start md:max-w-[450px] lg:items-end">
                    <p class="text-center md:text-left text-lg font-medium md:text-xl lg:text-right xl:text-2xl">
                        <?= esc_html($hero_partner_note ?: 'Полное сервисное сопровождение и поддержка на всём сроке ремонта') ?>
                    </p>
                    <div class="flex gap-[2px] items-start justify-center">
                        <a href="<?= esc_url(trailingslashit(get_permalink(get_queried_object_id())) . user_trailingslashit('about-company')) ?>"
                            class="hero-about uppercase font-medium"><?= esc_html($hero_about_label ?: 'о компании') ?></a>
                        <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.33398 5.66683L5.66732 2.3335M5.66732 2.3335H2.33398M5.66732 2.3335V5.66683"
                                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        <div
            class="adv-laptop container mx-auto pt-9 md:pb-14 lg:pb-16 xl:pb-[120px] max-md:hidden md:grid md:grid-cols-2 lg:grid-cols-4 gap-x-5 gap-y-10 border-solid border-t-2 border-[#FFFFFF47] text-white">
            <?php if (! empty($adv_cards) && is_iterable($adv_cards)) : ?>
                <?php foreach ($adv_cards as $adv_card) : ?>
                    <div class="flex flex-col gap-6 max-w-[255px] min-h-[88px] items-start">
                        <img class="h-[10px] w-auto" src="<?= esc_url($img_dir . 'decor/decor-horiz-white.svg') ?>" alt="decor">
                        <div class="text flex flex-col gap-3">
                            <p class="text-[22px] font-medium"><?= esc_html($adv_card['card_title'] ?? '') ?></p>
                            <p class="text-base"><?= esc_html(str_replace('-', "\u{2011}", $adv_card['card_text'] ?? '')) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</div>
<div class="flex flex-col md:hidden overflow-hidden">
    <div
        class="partner bg-[#0F0F0F] px-4 py-15 flex flex-col gap-10 md:max-w-[728px] md:mx-auto md:flex-row-reverse md:gap-10 md:py-5 md:px-5 md:justify-between md:mb-15 lg:w-[295px] lg:flex-col lg:gap-16 xl:gap-19 lg:justify-start lg:mt-15 lg:items-end lg:h-[348px] xl:w-[405px] xl:h-[363px] xl:shrink-0">
        <div class="flex flex-col items-center">
            <span
                class="text-sm text-center opacity-55 mb-4 xl:text-lg"><?= esc_html($partner_heading ?: 'официальный партнер') ?></span>
            <div class="flex justify-center items-center gap-5">
                <?php if (! empty($partner_logos) && is_iterable($partner_logos)) : ?>
                    <?php foreach ($partner_logos as $index => $partner_logo) : ?>
                        <?php $logo_url = $partner_logo['logo_image'] ?? ''; ?>
                        <img class="aspect-square w-11 xl:w-[52px]" src="<?= esc_url($logo_url) ?>"
                            alt="Партнер <?= esc_attr((string) ($index + 1)) ?>">
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="adv text-black mt-15 pl-4 block overflow-hidden">
        <?php if (! empty($adv_cards)) : ?>
            <div class="splide adv-splide">
                <div class="splide__track">
                    <div class="splide__list">
                        <?php foreach ($adv_cards as $adv_card) : ?>
                            <div class="splide__slide">
                                <div class="flex flex-col gap-6 max-w-[255px] min-h-[88px] items-start">
                                    <img class="h-[10px] w-auto"
                                        src="<?= esc_url($img_dir . 'decor/decor-horiz-red.svg') ?>" alt="decor">
                                    <div class="text flex flex-col gap-3">
                                        <p class="text-lg font-medium"><?= esc_html($adv_card['card_title'] ?? '') ?></p>
                                        <p class="text-sm"><?= esc_html(str_replace('-', "\u{2011}", $adv_card['card_text'] ?? '')) ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<main class="">
    <?php get_template_part('template-parts/front-page/trust-steps'); ?>
    <?php get_template_part('template-parts/front-page/advantage'); ?>
    <?php get_template_part('template-parts/front-page/quize'); ?>
    <?php get_template_part('template-parts/front-page/year-practic'); ?>
    <?php get_template_part('template-parts/front-page/counters'); ?>
    <?php get_template_part('template-parts/sections/big-slider'); ?>
    <?php get_template_part('template-parts/front-page/steps-process'); ?>
    <?php get_template_part('template-parts/front-page/diagnostic'); ?>
    <?php get_template_part('template-parts/front-page/reviews'); ?>
    <?php get_template_part('template-parts/sections/faq'); ?>
    <?php get_template_part('template-parts/front-page/certificates'); ?>
    <?php get_template_part('template-parts/front-page/problem-form'); ?>

    

</main>
<?php
get_footer();
