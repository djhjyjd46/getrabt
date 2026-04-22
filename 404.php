<?php
/**
 * The template for displaying 404 pages (not found)
 */

get_header();

// Get 404 page texts from Theme Options (Polylang-aware)
$page_404_title = get_field('page_404_title', 'option') ?: 'Ой, здесь мы не можем записать вас на диагностику';
$page_404_subtitle = get_field('page_404_subtitle', 'option') ?: 'Пожалуйста, вернитесь на главную страницу и попробуйте снова';
$page_404_button_text = get_field('page_404_button_text', 'option') ?: 'На главную страницу';
$page_404_footer_text = get_field('page_404_footer_text', 'option') ?: 'Все права защищены';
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
            <h1 class="h2 mb-6 md:mb-8 text-white max-w-[700px] text-center mx-auto leading-tight">
                <?= esc_html($page_404_title) ?>
            </h1>
            
            <p class="text-white/60 text-sm md:text-lg mb-10 md:mb-12 max-w-xs md:max-w-sm mx-auto">
                <?= esc_html($page_404_subtitle) ?>
            </p>

            <a href="<?= esc_url(home_url('/')); ?>" class="btn px-10 md:px-14">
                <?= esc_html($page_404_button_text) ?>
            </a>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-white/20 text-xs md:text-sm uppercase tracking-widest">
            &copy; <?= date('Y'); ?> <?= esc_html($page_404_footer_text) ?>
        </div>
    </div>
</div>

<?php
get_footer();
