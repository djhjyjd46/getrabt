<?php

/**
 * Diagnostic CTA Section for About Page
 * 
 * Simple 2-column layout: Image | Form
 */

$img_dir = get_template_directory_uri() . '/assets/img/';

// Section Fields (ACF) - Local per-page with Global fallback
$cta_title = get_field('cta_title') ?: get_field('cta_title', 'option') ?: 'Начните ремонт с точной диагностики';
$cta_subtitle = get_field('cta_subtitle') ?: get_field('cta_subtitle', 'option') ?: 'Компьютерная диагностика автомобиля за 30 минут. Выявим проблемы и сэкономим вам тысячи на ремонте';
$cta_btn_text = get_field('cta_btn_text') ?: get_field('cta_btn_text', 'option') ?: 'Записаться на бесплатную диагностику';
$cta_image = get_field('cta_image') ?: get_field('cta_image', 'option') ?: $img_dir . 'decor/diagnostic-monitor.jpg';
$consent_text       = get_field('consent_text','option') ?: 'Я соглашаюсь с';
$privacy_link_text  = get_field('privacy_link_text','option') ?: 'Политикой конфиденциальности';
$privacy_link_url   = get_field('privacy_link_url','option') ?: '#';
$pf_name_placeholder = get_field('form_name_placeholder', 'option') ?: 'Имя';
$pf_phone_placeholder = get_field('form_phone_placeholder', 'option') ?: 'Телефон';
if (is_array($cta_image)) {
    $cta_image = $cta_image['url'];
}
?>

<section class="about-cta bg-white overflow-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-2 items-stretch min-h-0 border-t border-[#D6D6D6] xl:relative xl:grid-cols-1 xl:min-h-[903px]">

        <!-- Image Column (Order 2 on mobile, 1 on desktop) -->
        <div class="about-cta__image relative order-2 lg:order-1 min-h-[350px] md:min-h-[450px] lg:min-h-[550px] xl:min-h-[640px] overflow-hidden">
            <img src="<?= esc_url($cta_image) ?>" alt="Диагностика" class="absolute inset-0 w-full h-full object-cover">
        </div>

        <!-- content Column (Order 1 on mobile, 2 on desktop) -->
        <div class="about-cta__content flex flex-col justify-center order-1 lg:order-2 py-15 px-4 md:px-10 lg:px-15 xl:px-20 xl:py-[120px] xl:pt-[110px] bg-white xl:absolute xl:top-0 xl:right-[120px] xl:w-[830px] xl:h-[783px] xl:z-10">
            <div class=" xl:h-full w-full mx-auto lg:ml-0">
                <h2 class="mb-6 md:mb-8 xl:mb-10 max-w-[560px] xl:max-w-[580px]">
                    <?= esc_html($cta_title) ?>
                </h2>

                <p class="h4 mb-8 md:mb-11 xl:mb-13">
                    <?= esc_html($cta_subtitle) ?>
                </p>

                <form action="#" class="about-cta__form w-full flex flex-col gap-4 md:gap-5 js-about-cta-form">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="name" placeholder="<?= esc_attr($pf_name_placeholder) ?>" required
                            class="w-full">
                        <input type="tel" name="phone" placeholder="<?= esc_attr($pf_phone_placeholder) ?>" required
                            class="w-full js-mask-phone">
                    </div>

                    <button type="submit" class="btn w-full">
                        <?= esc_html($cta_btn_text) ?>
                    </button>
  <input type="hidden" name="action" value="mail_to">

                    <label class="flex items-start gap-3 mt-4 cursor-pointer group">
                        <input type="checkbox" required checked>
                        <span class="text-[12px] md:text-sm text-[#2C2C2C]/60 leading-tight transition-colors group-hover:text-black">
                            <?= esc_html($consent_text) ?> <a href="<?= esc_url($privacy_link_url) ?>" class="text-red transition-all hover:underline"><?= esc_html($privacy_link_text) ?></a>
                        </span>
                    </label>
                </form>
            </div>
        </div>
    </div>
</section>