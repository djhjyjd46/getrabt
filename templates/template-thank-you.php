<?php
/*
Template Name: Thank You
*/

get_header();

// Get Thank You page texts from ACF — local page fields with Theme Options fallback
$ty_title       = get_field('thank_you_title') ?: get_field('thank_you_title', 'option') ?: 'Спасибо! Ваша заявка отправлена';
$ty_subtitle    = get_field('thank_you_subtitle') ?: get_field('thank_you_subtitle', 'option') ?: 'Мы свяжемся с вами в ближайшее время и ответим на все вопросы';
$ty_button_text = get_field('thank_you_button_text') ?: get_field('thank_you_button_text', 'option') ?: 'Вернуться обратно';
$ty_footer_text = get_field('thank_you_footer_text') ?: get_field('thank_you_footer_text', 'option') ?: 'Все права защищены';
?>

<div class="fixed inset-0 z-[9999] bg-darkblue text-white flex flex-col items-center justify-center p-4">
    <div class="container max-w-2xl text-center flex flex-col items-center overflow-hidden h-full py-10">
        <!-- Logo -->
        <div class="mb-12 md:mb-20">
            <?php $logo_url = get_field('logo', 'option'); ?>
            <a href="<?= esc_url(home_url('/')); ?>" class="block w-40 md:w-52">
                <img src="<?= esc_url($logo_url) ?>" alt="<?= bloginfo('name'); ?>" class="w-full h-auto site-logo">
            </a>
        </div>

        <!-- Content -->
        <div class="flex-grow flex flex-col items-center justify-center -mt-10 md:-mt-20">
            <!-- Success Icon -->
            <div class="mb-8 md:mb-10">
                <div class="w-20 h-20 md:w-24 md:h-24 rounded-full border-2 border-red flex items-center justify-center mx-auto">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="md:w-10 md:h-10">
                        <path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>

            <h1 class="h2 mb-6 md:mb-8 text-white max-w-[700px] text-center mx-auto leading-tight">
                <?= esc_html($ty_title) ?>
            </h1>
            
            <p class="text-white/60 text-sm md:text-lg mb-10 md:mb-12 max-w-xs md:max-w-sm mx-auto">
                <?= esc_html($ty_subtitle) ?>
            </p>

            <button onclick="history.back()" class="btn px-10 md:px-14 cursor-pointer">
                <?= esc_html($ty_button_text) ?>
            </button>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-white/20 text-xs md:text-sm uppercase tracking-widest">
            &copy; <?= date('Y'); ?> <?= esc_html($ty_footer_text) ?>
        </div>
    </div>
</div>

<?php
get_footer();
