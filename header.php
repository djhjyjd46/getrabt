<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<?php

$logo_url = get_field('logo', 'option');
$img_dir = get_template_directory_uri() . '/assets/img/';
$phones = get_field('phones', 'option');
$phones_first = $phones[0]['phone_number'] ?? '+1234567890';
$languages    = function_exists('stashevsky_get_languages') ? stashevsky_get_languages() : [];
$current_lang = function_exists('stashevsky_get_current_lang') ? stashevsky_get_current_lang() : 'ru';
// Polylang: get translation URLs for the current page (correct per-page links).
$pll_langs    = function_exists('pll_the_languages') ? pll_the_languages(['raw' => 1]) : [];

// FIX: исправляем URL для страниц с одинаковыми slugами
if (function_exists('stashevsky_fix_polylang_switcher_urls')) {
    $pll_langs = stashevsky_fix_polylang_switcher_urls($pll_langs);
}
?>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <style>
        @font-face {
            font-family: 'Inter';
            src: url('<?= get_template_directory_uri() . '/assets/fonts/Inter-VariableFont.woff2' ?>') format('woff2');
            font-weight: 100 900;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: 'Inter Tight';
            src: url('<?= get_template_directory_uri() . '/assets/fonts/InterTight-VariableFont.woff2' ?>') format('woff2');
            font-weight: 100 900;
            font-style: normal;
            font-display: swap;
        }
    </style>
    <meta name="google-site-verification" content="hrNiveCNVY5vLPGGQEU11lJdifmNihvPr5D0SX3jMtI" />
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>


    <header class="site-header w-full mb-10 px-4 md:px-5 fixed top-0 left-0 z-50 bg-[#0f0f0fbf] ">
        <div
            class="mobmenu flex items-center justify-between h-14 md:h-[75px] border-solid border-b-2 border-[#FFFFFF47] container mx-auto">
            <div class="site-branding">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-title h-[26px] md:h-[35px]">
                    <img src="<?= esc_url($logo_url) ?>" alt="логотип" class="size-full site-logo">
                </a>
            </div>
            <div class="flex gap-[160px] items-center">
                <nav class="hidden lg:flex" role="navigation" aria-label="Главное меню">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container' => false,
                        'menu_class' => 'flex gap-9 text-base xl:text-lg font-regular text-white',
                        'fallback_cb' => false,
                    ));
                    ?>
                </nav>
                <div class="header-actions flex gap-6 md:gap-8 lg:gap-15 items-center font-bold  text-white">
                    <a class="flex gap-3 items-center font-bold text-base" href="tel:<?= esc_attr($phones_first) ?>">
                        <img class="icon size-5 md:size-6" src="<?= esc_url($img_dir . 'phone.svg') ?>" alt="Телефон">
                        <span class="hidden md:inline-block">
                            <?= esc_html($phones_first) ?>
                        </span>
                    </a>
                    <?php if (count($languages) > 1) : ?>
                        <div class="lang relative group hidden md:block">
                            <div class="lang-current flex items-center gap-1.5 cursor-pointer uppercase font-bold text-white hover:text-red transition-colors">
                                <span><?= esc_html(strtoupper($current_lang)) ?></span>
                                <svg width="10" height="6" viewBox="0 0 10 6" fill="none" class="transition-transform group-hover:rotate-180">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="absolute top-[calc(100%+15px)] right-0 py-3 bg-[#0a0a0ae6] backdrop-blur-md border border-white/10 rounded-sm opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 min-w-[70px] z-[100] flex flex-col gap-2">
                                <?php foreach ($languages as $lang) :
                                    $code    = $lang['lang_code'] ?? '';
                                    $is_curr = ($code === $current_lang);
                                    $url     = $pll_langs[$code]['url'] ?? (empty($code) || $code === stashevsky_get_default_lang() ? home_url('/') : home_url('/' . $code . '/'));
                                    $disabled = $pll_langs[$code]['disabled'] ?? false;
                                ?>
                                    <?php if ($disabled) : ?>
                                        <span class="px-4 py-1 text-center font-bold text-white/20 cursor-not-allowed select-none">
                                            <?= esc_html(strtoupper($code)) ?>
                                        </span>
                                    <?php else : ?>
                                        <a href="<?= esc_url($url) ?>" class="px-4 py-1 text-center hover:text-red transition-colors font-bold <?= $is_curr ? 'text-red' : 'text-white/70' ?>">
                                            <?= esc_html(strtoupper($code)) ?>
                                        </a>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <button class="burger lg:hidden!" type="button" aria-label="Открыть меню"
                        aria-controls="site-navigation" aria-expanded="false" data-menu-toggle>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>
        <div class="menu-overlay" data-menu-overlay hidden></div>
        <nav class="fixed top-0 right-0 w-full h-screen bg-darkblue z-50 transition-transform duration-300 ease-out"
            id="rightMenu" role="navigation" aria-label="Главное меню" data-mobile-menu>

            <!-- Background Track Pattern -->
            <div class="absolute inset-x-0 bottom-0 top-0 z-0 opacity-20 pointer-events-none flex items-center justify-center">
                <img src="<?= esc_url($img_dir . 'decor/doroga-big.svg') ?>" alt="" class="w-full h-full object-cover">
            </div>

            <div class="relative z-10 flex flex-col h-full p-6 md:p-15">
                <!-- Close Button -->
                <div class="flex justify-end mb-10">
                    <button class="text-white hover:text-red transition-colors cursor-pointer" data-menu-toggle aria-label="Закрыть меню">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>

                <!-- Menu Navigation -->
                <div class="flex flex-col items-end gap-20 mb-auto text-right overflow-y-auto scrollbar-hide">
                    <nav>
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'primary',
                            'container' => false,
                            'menu_class' => 'flex flex-col gap-9 text-[32px] font-medium text-white items-end',
                            'fallback_cb' => false,
                        ));
                        ?>
                    </nav>

                    <!-- Language Switcher -->
                    <?php if (count($languages) > 1) : ?>
                        <div class="lang-mob flex flex-col items-end gap-4">
                            <div class="lang-current flex items-center gap-3 cursor-pointer uppercase font-medium text-white text-[32px]">
                                <span><?= esc_html(strtoupper($current_lang)) ?></span>
                                <svg width="20" height="12" viewBox="0 0 10 6" fill="none" class="transition-transform group-hover:rotate-180">
                                    <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="flex flex-col items-start gap-3 w-full">
                                <?php foreach ($languages as $lang) :
                                    $code    = $lang['lang_code'] ?? '';
                                    if ($code === $current_lang) continue;
                                    $url     = $pll_langs[$code]['url'] ?? (empty($code) || $code === stashevsky_get_default_lang() ? home_url('/') : home_url('/' . $code . '/'));
                                    $disabled = $pll_langs[$code]['disabled'] ?? false;
                                ?>
                                    <?php if ($disabled) : ?>
                                        <span class="text-white/20 font-bold text-2xl uppercase cursor-not-allowed select-none">
                                            <?= esc_html(strtoupper($code)) ?>
                                        </span>
                                    <?php else : ?>
                                        <a href="<?= esc_url($url) ?>" class="text-white hover:text-red transition-colors font-bold text-2xl uppercase">
                                            <?= esc_html(strtoupper($code)) ?>
                                        </a>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Phone at bottom -->
                <div class="flex justify-end pt-10 border-t border-white/10">
                    <a class="flex gap-4 items-center font-medium text-white text-2xl md:text-3xl hover:text-red transition-colors" href="tel:<?= esc_attr($phones_first) ?>">
                        <img class="icon size-7 md:size-8" src="<?= esc_url($img_dir . 'phone.svg') ?>" alt="Телефон">
                        <span><?= esc_html($phones_first) ?></span>
                    </a>
                </div>
            </div>
        </nav>
    </header>