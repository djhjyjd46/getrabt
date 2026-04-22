<?php

/**
 * Problem Form Section Component
 * 
 * Shows a two-column layout: title/description on left, form on right.
 * Background is light gray (#F7F7F7).
 */

$img_dir = get_template_directory_uri() . '/assets/img/';

// Section Fields
$pf_title = get_field('problem_form_title') ?: 'Есть ощущение, что с машиной что-то не так?';
$pf_subtitle = get_field('problem_form_subtitle') ?: 'Проверим автомобиль, объясним причину проблемы и подскажем оптимальный вариант решения';
$pf_note = get_field('problem_form_note') ?: 'Диагностика бесплатная, даже если вы решите ничего не делать';
$pf_bullets = get_field('problem_form_bullets');
if (! is_iterable($pf_bullets)) {
    $pf_bullets = [
        'Без навязывания услуг',
        'Без обязательств',
        'Ответим быстро'
    ];
}
$pf_btn_text = get_field('problem_form_button_text') ?: 'Записаться, чтобы посмотреть';
$pf_upload_text = get_field('problem_form_upload_text') ?: 'Загрузить фото или видео';
$pf_upload_hint = get_field('problem_form_upload_hint') ?: 'Если есть фото, видео или ошибка на приборной панели — приложите, это ускорит оценку';
$pf_name_placeholder = get_field('form_name_placeholder', 'option') ?: 'Имя';
$pf_phone_placeholder = get_field('form_phone_placeholder', 'option') ?: 'Телефон';
$pf_message_placeholder = get_field('form_message_placeholder', 'option') ?: 'Что беспокоит? (Необязательно)';
$consent_text       = get_field('consent_text','option') ?: 'Я соглашаюсь с';
$privacy_link_text  = get_field('privacy_link_text','option') ?: 'Политикой конфиденциальности';
$privacy_link_url   = get_field('privacy_link_url','option') ?: '#';
?>

<section class="problem-form bg-[#F7F7F7] py-15 md:py-20 xl:py-[120px]">
    <div class="container">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-10 xl:gap-[130px] px-4 md:px-5 lg:px-0">

            <!-- Left Side: Content -->
            <div class="flex-1 max-w-[700px] lg:max-w-[800px] xl:max-w-[950px]">
                <h2 class="h2 mb-6 md:mb-10 text-left"><?= esc_html($pf_title) ?></h2>

                <h3 class="h3 mb-6 md:mb-10 text-left font-medium opacity-80"><?= esc_html($pf_subtitle) ?></h3>

                <p class="p mb-8 md:mb-10 xl:mb-12 text-left opacity-60"><?= esc_html($pf_note) ?></p>

                <!-- Bullets -->
                <?php if ($pf_bullets) : ?>
                    <ul class="flex flex-wrap gap-x-6 gap-y-4 md:gap-x-10">
                        <?php foreach ($pf_bullets as $bullet_item) :
                            $text = is_array($bullet_item) ? ($bullet_item['text'] ?? '') : $bullet_item;
                            if (empty($text)) continue;
                        ?>
                            <li class="flex items-center gap-2">
                                <span class="w-2 h-2 bg-red shrink-0"></span>
                                <span class="text-sm md:text-base xl:text-lg font-medium text-black"><?= esc_html($text) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>

            <!-- Right Side: Form -->
            <div class="w-full lg:max-w-[600px] xl:max-w-[720px] shrink-0">
                <form action="#" class="w-full flex flex-col gap-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="name" placeholder="<?= esc_attr($pf_name_placeholder) ?>" class="w-full h-14 md:h-16 px-6 bg-white border-none outline-none focus:ring-1 focus:ring-red text-base">
                        <input type="tel" name="phone" placeholder="<?= esc_attr($pf_phone_placeholder) ?>" class="w-full h-14 md:h-16 px-6 bg-white border-none outline-none focus:ring-1 focus:ring-red text-base js-mask-phone">
                    </div>
  <input type="hidden" name="action" value="mail_to">

                    <div class="w-full">
                        <input type="text" name="message" placeholder="<?= esc_attr($pf_message_placeholder) ?>" class="w-full h-14 md:h-16 px-6 bg-white border-none outline-none focus:ring-1 focus:ring-red text-base">
                    </div>

                    <div class="flex flex-col gap-4 mt-2">
                        <label class="flex items-center gap-2 text-red cursor-pointer hover:opacity-80 transition-opacity">
                            <input type="file" class="hidden">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21.44 11.05L12.25 20.24C11.1242 21.3658 9.5972 21.9983 8.005 21.9983C6.41281 21.9983 4.88581 21.3658 3.76 20.24C2.63419 19.1142 2.00169 17.5872 2.00169 15.995C2.00169 14.4028 2.63419 12.8758 3.76 11.75L12.95 2.56001C13.7005 1.80948 14.7185 1.38785 15.78 1.38785C16.8415 1.38785 17.8594 1.80948 18.61 2.56001C19.3605 3.31053 19.7821 4.32847 19.7821 5.39001C19.7821 6.45155 19.3605 7.46948 18.61 8.22001L9.41 17.41C9.03473 17.7853 8.52576 17.9961 7.995 17.9961C7.46424 17.9961 6.95527 17.7853 6.58 17.41C6.20473 17.0347 5.9939 16.5258 5.9939 15.995C5.9939 15.4642 6.20473 14.9553 6.58 14.58L15.07 6.10001" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <span class="text-sm md:text-base xl:text-lg "><?= esc_html($pf_upload_text) ?></span>
                        </label>
                        <p class="text-sm text-[#8A8A8A] lg:text-[15px] text-center lg:text-left">
                            <?= esc_html($pf_upload_hint) ?>
                        </p>
                    </div>

                    <button type="submit" class="btn mt-6"><?= esc_html($pf_btn_text) ?></button>

                    <label class="flex items-start gap-3 mt-4 cursor-pointer group">
                        <input type="checkbox" required checked>
                        <span class="text-[12px] md:text-sm text-[#2C2C2C] leading-tight">
                            <?= esc_html($consent_text) ?> <a href="<?= esc_url($privacy_link_url) ?>" class="text-red underline hover:no-underline transition-all"><?= esc_html($privacy_link_text) ?></a>
                        </span>
                    </label>
                </form>
            </div>

        </div>
    </div>
</section>