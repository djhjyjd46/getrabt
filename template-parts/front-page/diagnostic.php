<?php
$img_dir = get_template_directory_uri() . '/assets/img/';

// Section Fields (using defaults if ACF not yet configured for this specific section)
$diag_title = get_field('diagnostic_title') ?: 'Разберёмся с проблемой по фото и бесплатно проверим авто';
$diag_subtitle = get_field('diagnostic_subtitle') ?: 'Вы можете отправить фото или видео неисправности';
$diag_description = get_field('diagnostic_description') ?: 'Мы подскажем возможную причину, сориентируем по объёму работ и закрепим за вами бесплатную диагностику за 30 минут';
$diag_btn_text = get_field('diagnostic_button_text') ?: 'Получить оценку по фото';
$diag_upload_text = get_field('diagnostic_upload_text') ?: 'Загрузить фото или видео';
$diag_upload_hint = get_field('diagnostic_upload_hint') ?: 'Если есть фото, видео или ошибка на приборной панели — приложите, это ускорит оценку';
$diag_name_placeholder = get_field('form_name_placeholder', 'option') ?: 'Имя';
$diag_phone_placeholder = get_field('form_phone_placeholder', 'option') ?: 'Телефон';
$diag_image = get_field('diagnostic_image') ?: $img_dir . 'decor/diagnostic-car.png';
$consent_text       = get_field('consent_text','option') ?: 'Я соглашаюсь с';
$privacy_link_text  = get_field('privacy_link_text','option') ?: 'Политикой конфиденциальности';
$privacy_link_url   = get_field('privacy_link_url','option') ?: '#';
// Tooltips for the image
$diag_tooltips = get_field('diagnostic_tooltips');
if (! is_iterable($diag_tooltips)) {
    $diag_tooltips = [
        ['text' => 'Ответим быстро', 'x' => '40%', 'y' => '25%'],
        ['text' => 'Без обязательств', 'x' => '70%', 'y' => '60%'],
        ['text' => 'Без навязывания услуг', 'x' => '30%', 'y' => '85%'],
    ];
}
?>

<section id="section-diagnostic" class="diagnostic bg-white overflow-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-2 items-stretch min-h-0">

        <!-- Left Side: Image with Tooltips (Order 2 on mobile, 1 on desktop) -->
        <div class="diagnostic__image relative order-2 lg:order-1 min-h-[400px] md:min-h-[500px] lg:min-h-0 overflow-hidden">
            <img src="<?= esc_url($diag_image) ?>" alt="Диагностика авто" class="absolute inset-0 w-full h-full object-cover">

            <!-- Tooltips -->
            <?php if ($diag_tooltips) : foreach ($diag_tooltips as $index => $tooltip) :
                    $x_val = floatval(str_replace('%', '', $tooltip['x']));
                    $side_class = ($x_val > 60) ? 'diagnostic__tooltip--left' : '';
            ?>
                    <div class="diagnostic__tooltip absolute z-20 group/tooltip <?= $side_class ?>"
                        style="left: <?= esc_attr($tooltip['x']) ?>; top: <?= esc_attr($tooltip['y']) ?>;"
                        data-expanded="false">

                        <!-- Tooltip Icon (Circle) -->
                        <div class="tooltip-icon flex items-center justify-center w-10 h-10 md:w-12 md:h-12 rounded-full cursor-pointer glass-effect transition-all duration-300">
                            <!-- Plus Icon (Default) -->
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-white transition-all duration-300 tooltip-plus">
                                <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <!-- Close Icon (Expanded) -->
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-white transition-all duration-300 absolute inset-0 m-auto tooltip-close">
                                <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <!-- Expanded Content (Pill) -->
                        <div class="tooltip-expanded absolute top-1/2 flex items-center px-6 py-3 rounded-full glass-effect whitespace-nowrap">
                            <span class="text-sm md:text-base font-medium text-white"><?= esc_html($tooltip['text']) ?></span>
                        </div>
                    </div>
            <?php endforeach;
            endif; ?>
        </div>

        <!-- Right Side: Content and Form (Order 1 on mobile, 2 on desktop) -->
        <div class="diagnostic__content flex flex-col justify-center order-1 lg:order-2 py-15 px-4 md:px-5 lg:px-[60px] xl:px-[120px] xl:py-[120px]">
            <div class="max-w-[700px] w-full mx-auto lg:ml-0">
                <h2 class="h2 mb-6 xl:mb-10 text-center lg:text-left"><?= esc_html($diag_title) ?></h2>
                <h4 class="h4 mb-5 text-center lg:text-left font-medium"><?= esc_html($diag_subtitle) ?></h4>
                <p class="p mb-8 md:mb-10 xl:mb-12 text-center lg:text-left text-[#2C2C2C]/80"><?= esc_html($diag_description) ?></p>

                <form action="#" class="diagnostic__form w-full flex flex-col gap-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="name" placeholder="<?= esc_attr($diag_name_placeholder) ?>" class="w-full h-14 md:h-16 px-6 bg-[#F7F7F7] border-none outline-none focus:ring-1 focus:ring-red text-base">
                        <input type="tel" name="phone" placeholder="<?= esc_attr($diag_phone_placeholder) ?>" class="w-full h-14 md:h-16 px-6 bg-[#F7F7F7] border-none outline-none focus:ring-1 focus:ring-red text-base js-mask-phone">
                    </div>
  <input type="hidden" name="action" value="mail_to">

                    <div class="diagnostic__upload flex flex-col items-center lg:items-start gap-4 mt-4">
                        <label class="flex items-center gap-2 text-red cursor-pointer hover:opacity-80 transition-opacity">
                            <input type="file" class="hidden">
                            <svg width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M18.9779 9.44975L9.96231 18.4654C7.91206 20.5156 4.58794 20.5156 2.53769 18.4654C0.487437 16.4151 0.487437 13.091 2.53769 11.0407L11.5533 2.02513C12.9201 0.658291 15.1362 0.658291 16.503 2.02513C17.8699 3.39196 17.8699 5.60804 16.503 6.97487L7.84099 15.6369C7.15757 16.3203 6.04953 16.3203 5.36612 15.6369C4.6827 14.9535 4.6827 13.8455 5.36612 13.1621L12.9675 5.56066" stroke="#CA003D" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                            <span class="text-sm md:text-base xl:text-lg "><?= esc_html($diag_upload_text) ?></span>
                        </label>
                        <p class="text-sm text-[#8A8A8A] lg:text-[15px] text-center lg:text-left max-w-[340px]">
                            <?= esc_html($diag_upload_hint) ?>
                        </p>
                    </div>

                    <button type="submit" class="btn mt-6 lg:mt-8"><?= esc_html($diag_btn_text) ?></button>

                    <label class="flex items-start gap-3 mt-6 cursor-pointer group">
                        <input type="checkbox" required checked>
                        <span class="text-sm text-[#2C2C2C]">
                            <?= esc_html($consent_text) ?> <a href="<?= esc_url($privacy_link_url) ?>" class="text-red underline hover:no-underline transition-all"><?= esc_html($privacy_link_text) ?></a>
                        </span>
                    </label>
                </form>
            </div>
        </div>
    </div>
</section>