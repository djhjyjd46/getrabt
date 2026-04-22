<?php

/**
 * Single Service Template
 */

get_header();
get_template_part('template-parts/sections/hero-page');

// Get the first category of the service
$terms = get_the_terms(get_the_ID(), 'service_cat');
$cat_name = $terms ? $terms[0]->name : 'услуг';

// Get service page options
$reason_title = get_field('reason_title', 'options');
$reason_slider = get_field('reason_slider', 'options');

?>

<main id="primary" class="site-main">
    <section id="service-<?php the_ID(); ?>" class="container py-15 px-4 md:py-20 lg:py-[120px] ">
        <h2 class="md:whitespace-pre-line mb-8 md:mb-10 xl:mb-13">
            <?php echo esc_html($reason_title ?: get_field('reason_title', 'options') ?: 'Почему диагностика сегодня, экономит деньги завтра'); ?>
        </h2>

        <?php
        $slider_data = $reason_slider ?: get_field('reason_slider', 'options');
        if ($slider_data):
        ?>
            <div id="reason-splide" class="splide reason-splide">
                <div class="splide__track">
                    <ul class="splide__list">
                        <?php foreach ($slider_data as $index => $item):
                            $img_desktop = $item['slide_image_desktop'] ?? null;
                            $img_mobile = $item['slide_image_mobile'] ?? null;
                            $number = $item['slide_number'] ?? '';
                            $title = $item['slide_title'] ?? '';
                            $text = $item['slide_text'] ?? '';
                        ?>
                            <li class="splide__slide h-auto">
                                <div
                                    class="slide p-4 md:p-5 relative flex flex-col justify-between h-full md:h-[356px] lg:h-[373px] bg-white border border-gray-100 overflow-hidden">
                                    <?php if ($img_desktop || $img_mobile): ?>
                                        <picture class="absolute inset-0 size-full">
                                            <?php if ($img_mobile): ?>
                                                <source media="(max-width: 767px)" srcset="<?= esc_url($img_mobile['url']) ?>">
                                            <?php endif; ?>
                                            <?php if ($img_desktop): ?>
                                                <img class="object-cover size-full" src="<?= esc_url($img_desktop['url']) ?>"
                                                    alt="<?= esc_attr($img_desktop['alt'] ?: $title) ?>">
                                            <?php elseif ($img_mobile): ?>
                                                <img class="object-cover size-full" src="<?= esc_url($img_mobile['url']) ?>"
                                                    alt="<?= esc_attr($img_mobile['alt'] ?: $title) ?>">
                                            <?php endif; ?>
                                        </picture>
                                    <?php else: ?>
                                        <up class="flex items-center justify-between mb-5 bot-border border-gray-100 pb-4">
                                            <p class="font-semibold text-sm md:text-base xl:text-lg text-red uppercase">
                                                <?= esc_html($number ?: 'причина ' . ($index + 1)) ?></p>
                                            <div class="flex">
                                                <?php
                                                $total_slides = count($slider_data);
                                                preg_match('/\d+/', $number, $_m);
                                                $причина_num = $_m ? (int)$_m[0] : ($index + 1);
                                                for ($i = 0; $i < $total_slides; $i++):
                                                ?>
                                                    <svg width="11" height="10" viewBox="0 0 11 10" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-auto">
                                                        <path d="M0 10L5.50001 0H11L5.50001 10H0Z"
                                                            fill="<?= $i < $причина_num ? '#E01E2E' : '#D9D9D9' ?>" />
                                                    </svg>
                                                <?php endfor; ?>
                                            </div>
                                        </up>
                                        <div class="down flex flex-col gap-4 xl:gap-5">
                                            <?php if ($title): ?><p class="h4"><?= esc_html($title) ?></p><?php endif; ?>
                                            <?php if ($text): ?><p><?= wpautop($text) ?></p><?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </section>
    <?php
    $img_dir = get_template_directory_uri() . '/assets/img/decor/';

    // Get CTA fields from Services Settings options page
    $service_diag_title = get_field('service_diag_title', 'options') ?: __('Начни ремонт с точной диагностики', 'stashevsky');
    $service_diag_subtitle = get_field('service_diag_subtitle', 'options') ?: __('Бесплатная диагностика автомобиля за 30 минут. Выявим проблемы и сэкономим вам тысячи на ремонте', 'stashevsky');
    $service_diag_btn_text = get_field('service_diag_btn_text', 'options') ?: __('Записаться на диагностику', 'stashevsky');
    $service_diag_image_desktop = get_field('service_diag_image_desktop', 'options');
    $service_diag_image_tablet = get_field('service_diag_image_tablet', 'options');
    $service_diag_image_fallback = $service_diag_image_desktop ?: $service_diag_image_tablet ?: get_template_directory_uri() . '/assets/img/front-page/diagnostic-main.jpg';
   $consent_text       = get_field('consent_text','option') ?: 'Я соглашаюсь с';
$privacy_link_text  = get_field('privacy_link_text','option') ?: 'Политикой конфиденциальности';
$privacy_link_url   = get_field('privacy_link_url','option') ?: '#';
   ?>

    <section class="diagnostic-cta-service bg-[#F7F7F7] overflow-hidden relative">
        <div class="grid grid-cols-1 lg:grid-cols-2 items-stretch min-h-0 relative">
            <!-- Side: Image -->
            <div
                class="diagnostic-cta__image relative min-h-[350px] md:min-h-[500px] lg:min-h-[600px] xl:min-h-[700px] overflow-hidden order-2 lg:order-1">
                <picture class="absolute inset-0 w-full h-full">
                    <?php if ($service_diag_image_desktop) : ?>
                        <source media="(min-width: 1024px)" srcset="<?= esc_url($service_diag_image_desktop) ?>">
                    <?php endif; ?>
                    <?php if ($service_diag_image_tablet) : ?>
                        <source media="(max-width: 1023px)" srcset="<?= esc_url($service_diag_image_tablet) ?>">
                    <?php endif; ?>
                    <img src="<?= esc_url($service_diag_image_fallback) ?>" alt="<?= esc_attr($service_diag_title) ?>"
                        class="block w-full h-full object-cover">
                </picture>
            </div>

            <!-- Side: Content and Form -->
            <div
                class="diagnostic-cta__content relative flex flex-col justify-center py-12 px-4 md:px-15 lg:px-20 xl:px-[100px] xl:py-[120px] bg-darkblue z-10 order-1 lg:order-2">
                <!-- Background Pattern -->
                <div class="absolute inset-0 pointer-events-none z-0 overflow-hidden select-none opacity-10">
                    <img src="<?= esc_url($img_dir) ?>doroga-lite.svg" alt="pattern"
                        class="absolute inset-0 w-full h-full object-cover">
                </div>

                <div class="relative z-10 text-white">
                    <h2 class="h2 mb-4 md:mb-6 lg:mb-8 text-white text-left"><?= esc_html($service_diag_title) ?></h2>
                    <?php if ($service_diag_subtitle) : ?>
                        <p class="p mb-8 md:mb-10 xl:mb-12 text-white/80 text-left max-w-[500px]">
                            <?= esc_html($service_diag_subtitle) ?>
                        </p>
                    <?php endif; ?>

                    <form action="#" class="w-full flex flex-col gap-4 md:gap-5 js-diagnostic-cta-form">
                        <div class="flex flex-col gap-4">
                            <input type="tel" name="phone" placeholder="<?= esc_attr__('Телефон', 'stashevsky') ?>"
                                required
                                class="w-full h-16 md:h-[69px] xl:h-[85px] px-8 bg-white/10 border-none outline-none focus:ring-1 focus:ring-red text-white placeholder:text-white/50 text-base md:text-lg js-mask-phone">

                            <button type="submit" class="btn"><?= esc_html($service_diag_btn_text) ?></button>
                        </div>
  <input type="hidden" name="action" value="mail_to">

                        <label class="flex items-start gap-3 mt-4 cursor-pointer group">
                            <input type="checkbox" required checked>
                            <span
                                class="text-xs md:text-sm text-white/60 transition-colors group-hover:text-white text-left">
                                <?= esc_html($consent_text) ?> <a
                                    href="<?= esc_url($privacy_link_url) ?>"
                                    class="text-red transition-all hover:underline"><?= esc_html($privacy_link_text) ?></a>
                            </span>
                        </label>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <?php
    $price_list_title = get_field('price_list_title') ?: __('Стоимость диагностики', 'stashevsky');
    $price_list = get_field('price_list');
    ?>

    <?php if ($price_list) : ?>
        <section class="container py-15 px-4 md:py-20 lg:py-[120px]">
            <div class="flex flex-col gap-7 md:gap-10 xl:flex-row xl:gap-[156px] xl:items-center mb-8 md:mb-4">
                <h2 class=""><?= esc_html($price_list_title) ?></h2>
            </div>
            <div data-services-wrapper class="services-wrapper relative">
                <div class="services-list flex flex-col">
                    <?php foreach ($price_list as $item) :
                        $item_title = $item['item_title'] ?? '';
                        $item_price = $item['item_price'] ?? '';
                    ?>
                        <div
                            class="service-row group border-b border-black border-opacity-10 flex items-start xl:gap-x-[400px] lg:gap-x-[300px] md:gap-x-5 md:items-center gap-6 lg:gap-10 visible">
                            <!-- Left Column: Icon -->
                            <div class="max-md:mt-5 w-2 md:w-4 lg:w-5 xl:w-6 aspect-square bg-red mt-2 md:mt-0 flex-shrink-0"></div>

                            <!-- Right Column: Content (Title + Price) -->
                            <div
                                class="flex flex-col md:flex-row md:items-center justify-between flex-grow gap-3 md:gap-10 py-3 md:py-7">
                                <h3 class="h3 m-0 text-left   tracking-wider">
                                    <?= esc_html($item_title) ?>
                                </h3>

                                <span
                                    class="flex items-center gap-2 font-semibold text-sm md:text-base xl:text-lg uppercase tracking-wider whitespace-nowrap">
                                    <?= esc_html($item_price) ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <?php
    $counters_label = function_exists('get_field') ? get_field('counters_label', 'options') : 'преимущества';
    $counters_heading = function_exists('get_field') ? get_field('counters_heading', 'options') : 'Один сервис — и сразу несколько задач решены в одном месте';
    $counters_duration = function_exists('get_field') ? get_field('counters_duration', 'options') : 2;
    $counters_list = function_exists('get_field') ? get_field('counters_list', 'options') : array();
    ?>
    <section id="counters" class="container pt-15 mx-auto mb-5 px-4 overflow-hidden pb-6 md:pb-10 lg:pb-13 xl:pb-[70px]"
        data-duration="<?= esc_attr($counters_duration) ?>">
        <div
            class="grid grid-cols-1 lg:grid-cols-2 items-center justify-items-center lg:justify-items-start lg:items-start gap-5 md:gap-6 lg:gap-10 xl:gap-12 ">
            <p class="text-center text-[#0D2C41] opacity-50 xl:text-lg">[ <?= esc_html($counters_label) ?> ]</p>
            <h2 class="mb-5 md:mb-8 lg:mb-0 md:max-w-[526px] lg:max-w-[720px] md:text-center lg:text-left">
                <?= esc_html($counters_heading) ?></h2>
        </div>
        <!-- Desktop (lg+) & Mobile (<md) Grid -->
        <div class="counters-grid grid md:hidden lg:grid grid-cols-1 lg:grid-cols-4 gap-7 md:gap-5 pt-10 lg:pt-12">
            <?php foreach ($counters_list as $item) : ?>
                <div
                    class="card flex flex-col items-center gap-3 md:min-h-[200px] lg:min-h-[285px] xl:min-h-[400px] lg:justify-between">
                    <div
                        class="flex flex-col border-solid border-b border-[#D6D6D6] items-center md:items-start w-full grow-0 lg:min-h-[151px] xl:min-h-[169px] ">
                        <span class="h2 text-red mb-2 js-counter-number md:text-left"
                            data-start="<?= esc_attr($item['start_value'] ?? '0') ?>"
                            data-end="<?= esc_attr($item['end_value'] ?? '0') ?>">
                            <?= esc_html($item['start_value'] ?? '0') ?>
                        </span>
                        <p class="font-medium text-lg lg:text-[22px] text-center md:text-left mb-3">
                            <?= esc_html($item['label'] ?? '') ?></p>
                    </div>
                    <p class="w-full opacity-60 text-sm text-center lg:text-left md:text-base xl:text-lg">
                        <?= $item['description'] ?? '' ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Tablet (md to lg) Slider -->
        <div id="counters-splide" class="splide hidden md:block lg:hidden pt-10">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php foreach ($counters_list as $item) : ?>
                        <li class="splide__slide h-auto">
                            <div
                                class="card flex flex-col items-center gap-3 md:min-h-[200px] lg:min-h-[285px] xl:min-h-[400px] lg:justify-between">
                                <div
                                    class="flex flex-col border-solid border-b border-[#D6D6D6] items-center md:items-start w-full grow-0 lg:min-h-[151px] xl:min-h-[169px] ">
                                    <span class="h2 text-red mb-2 js-counter-number"
                                        data-start="<?= esc_attr($item['start_value'] ?? '0') ?>"
                                        data-end="<?= esc_attr($item['end_value'] ?? '0') ?>">
                                        <?= esc_html($item['start_value'] ?? '0') ?>
                                    </span>
                                    <p class="font-medium text-lg lg:text-[22px] text-center md:text-left">
                                        <?= esc_html($item['label'] ?? '') ?></p>
                                </div>
                                <p class="opacity-60 text-sm text-center lg:text-left md:text-base xl:text-lg w-full">
                                    <?= esc_html($item['description'] ?? '') ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>
    <?php get_template_part('template-parts/sections/big-slider'); ?>
    <?php get_template_part('template-parts/front-page/reviews'); ?>
    <?php


    $global_faq_title = get_field('faq_title', 'options');
    $local_faq_title = get_field('faq_title');
    $faq_title = $global_faq_title;

    $global_faq_list = get_field('faq_list', 'options') ?: [];
    $local_faq_list = get_field('faq_list') ?: [];
    $faq_list = array_merge((array)$global_faq_list, (array)$local_faq_list);

    // Filter FAQ by current page language
    $current_lang = function_exists('pll_current_language') ? pll_current_language() : '';
    if ($current_lang && !empty($faq_list)) {
        $filtered_faq = [];
        foreach ($faq_list as $item) {
            $question = $item['question'] ?? '';
            if (empty($question)) continue;
            
            $has_cyrillic = preg_match('/[а-яА-ЯёЁ]/u', $question);
            $has_latin = preg_match('/[a-zA-Z]/u', $question);
            $has_ukrainian = preg_match('/[їєіґЇЄІҐ]/u', $question);
            $has_polish = preg_match('/[ąćęłńóśźżĄĆĘŁŃÓŚŹŻ]/u', $question);
            
            $include = false;
            if ($current_lang === 'pl') {
                $include = ($has_polish || ($has_latin && !$has_cyrillic));
            } elseif ($current_lang === 'uk' || $current_lang === 'ua') {
                $include = ($has_ukrainian || $has_cyrillic);
            } elseif ($current_lang === 'ru') {
                $include = ($has_cyrillic && !$has_ukrainian);
            } elseif ($current_lang === 'en') {
                $include = ($has_latin && !$has_polish && !$has_cyrillic);
            } else {
                $include = true;
            }
            
            if ($include) {
                $filtered_faq[] = $item;
            }
        }
        $faq_list = $filtered_faq;
    }

    if ($faq_list) :
        // Prepare Schema.org data
        $schema_items = [];
        foreach ($faq_list as $item) {
            if (!empty($item['question']) && !empty($item['answer'])) {
                $schema_items[] = [
                    "@type" => "Question",
                    "name" => esc_html($item['question']),
                    "acceptedAnswer" => [
                        "@type" => "Answer",
                        "text" => wp_kses_post($item['answer'])
                    ]
                ];
            }
        }
    ?>
        <section id="faq" class="faq bg-darkblue py-15 md:py-20 xl:py-[120px] relative overflow-hidden">
            <div class="container mx-auto px-4 md:px-0 relative z-10">
                <h2 class="h2 text-white mb-10 md:mb-15 md:mx-0 xl:whitespace-pre-line">
                    <?= esc_html($faq_title) ?>
                </h2>

                <div class="faq-accordion flex flex-col gap-3 xl:gap-5 f-full">
                    <?php foreach ($faq_list as $index => $item) :
                        $question = $item['question'] ?? '';
                        $answer = $item['answer'] ?? '';
                        if (!$question || !$answer) continue;
                    ?>
                        <div class="faq-item group bg-blue mb-0.5 last:mb-0 transition-colors duration-300" data-aos="fade-up" data-aos-delay="<?= $index * 50 ?>">
                            <button class="faq-trigger w-full flex items-center justify-between py-4 px-4 md:py-7 md:px-8 text-left cursor-pointer" aria-expanded="false">
                                <span class="faq-question h4 text-white pr-8">
                                    <?= esc_html($question) ?>
                                </span>
                                <div class="faq-icon-wrapper flex-shrink-0 relative w-6 h-6 md:w-8 md:h-8 flex items-center justify-center">
                                    <span class="faq-plus-h absolute w-full h-0.5 bg-red transition-transform duration-300"></span>
                                    <span class="faq-plus-v absolute h-full w-0.5 bg-red transition-transform duration-300"></span>
                                </div>
                            </button>

                            <div class="faq-content overflow-hidden max-h-0 transition-all duration-500 ease-in-out">
                                <div class="faq-answer-inner px-6 pb-6 md:px-10 md:pb-10 text-white/80 text-sm md:text-base xl:text-lg leading-relaxed">
                                    <?= wp_kses_post($answer) ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php
                    $faq_download_text = get_field('faq_download_text') ?: get_field('faq_download_text', 'options') ?: '';
                    $faq_download_file = get_field('faq_download_file') ?: get_field('faq_download_file', 'options') ?: null;
                    if ($faq_download_text && $faq_download_file) :
                        $file_url  = $faq_download_file['url'] ?? '';
                        $file_name = $faq_download_file['filename'] ?? '';
                    ?>
                        <div class="faq-item group bg-blue mb-0.5 last:mb-0" data-aos="fade-up" data-aos-delay="<?= count($faq_list) * 50 ?>">
                            <a href="<?= esc_url($file_url) ?>" download="<?= esc_attr($file_name) ?>"
                               class="btn flex items-center justify-between px-4 md:px-8 w-full text-left no-underline">
                                <span class="h4 text-white pr-8">
                                    <?= esc_html($faq_download_text) ?>
                                </span>
                                <svg class="flex-shrink-0 w-6 h-6 md:w-8 md:h-8" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 3v13m0 0l-4-4m4 4l4-4M5 21h14" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <?php if (!empty($schema_items)) : ?>
            <script type="application/ld+json">
                {
                    "@context": "https://schema.org",
                    "@type": "FAQPage",
                    "mainEntity": <?= json_encode($schema_items) ?>
                }
            </script>
        <?php endif; ?>
    <?php endif; ?>
    <?php
    $page_id = get_the_ID();
    $heading = get_field('advantage_heading', 'options');
    $cards = get_field('cards', 'options');
    $desktop_image = get_field('single-service_image_desktop', 'options');
    $mobile_image = get_field('single-service_image_mobile', 'options');
    $img_dir = get_template_directory_uri() . '/assets/img/';
    
    if ($cards) :
    ?>
    <section id="advantage" class="grid grid-cols-1 lg:grid-cols-2 bg-white text-black lg:min-h-[850px] overflow-hidden">
        <!-- Left: Image -->
        <div class="advantage-image order-2 lg:order-1 relative h-[300px] md:h-[500px] lg:h-full">
            <picture class="block h-full">
                <?php if ($desktop_image) : ?>
                    <source media="(min-width: 1024px)" srcset="<?= esc_url($desktop_image['url']) ?>">
                <?php endif; ?>
                <?php if ($mobile_image) : ?>
                    <source media="(max-width: 1023px)" srcset="<?= esc_url($mobile_image['url']) ?>">
                <?php endif; ?>
                <img class="w-full h-full object-cover object-center"
                    src="<?= esc_url($desktop_image['url'] ?? $mobile_image['url'] ?? '') ?>"
                    alt="<?= esc_attr($heading) ?>" loading="lazy">
            </picture>
        </div>

        <!-- Right: Content Area -->
        <div class="content relative px-4 md:px-10 lg:px-[60px] xl:px-[120px] py-15 md:py-20 lg:py-[100px] flex flex-col justify-center w-full bg-white order-1 lg:order-2">
            <div class="max-w-[568px] mx-auto lg:mx-0 w-full flex flex-col h-full min-h-[500px]">
                
                <!-- Main Heading (Static) -->
                <h2 class="h2 mb-10 md:mb-20 text-black">
                    <?= esc_html($heading) ?>
                </h2>

                <div class="advantage-splide splide min-w-0 flex-grow">
                    <!-- Navigation & Counter (Now on top/side of sliders in mockup) -->
                    <div class="flex justify-end mb-4">
                        <div class="flex items-center gap-3">
                            <span class="advantage-counter text-xs text-black/40">001</span>
                            <div class="advantage-dots flex gap-1"></div>
                        </div>
                    </div>

                    <div class="splide__track overflow-hidden">
                        <ul class="splide__list">
                            <?php foreach ($cards as $card) : ?>
                                <li class="splide__slide">
                                    <div class="flex flex-col">
                                        <h3 class="h3 mb-6 md:mb-8 font-medium text-black"><?= esc_html($card['title'] ?? '') ?></h3>
                                        
                                        <?php if (!empty($card['items'])) : ?>
                                            <ul class="flex flex-col gap-4">
                                                <?php foreach ($card['items'] as $item) : ?>
                                                    <li class="flex gap-4 items-start text-sm md:text-base xl:text-lg ">
                                                        <span class="w-2 h-2 bg-black mt-2 shrink-0"></span>
                                                        <span><?= esc_html($item['text'] ?? '') ?></span>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Footer area (Static) -->
                <div class="mt-10 md:mt-15 flex flex-col md:flex-row md:items-center justify-between gap-8">
                    <button class="btn md:w-[253px] xl:w-[273px] js-open-callback-modal">
                        <?= esc_html($cards[0]['btn_text'] ?: 'Записаться в сервис') ?>
                    </button>                 
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>
<?php
get_footer();
