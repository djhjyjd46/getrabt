<?php

/**
 * Diagnostic CTA Section
 * 
 * A reusable section for services, posts and other pages.
 * Feature a form on the left and an image with interactive tooltips on the right.
 */

$img_dir = get_template_directory_uri() . '/assets/img/decor/';

// Context-aware fields
$diag_title = get_field('diagnostic_cta_title', 'option') ?: __('Есть вопрос по машине?', 'stashevsky');
$diag_subtitle = get_field('diagnostic_cta_subtitle', 'option') ?: __('Проведём бесплатную диагностику и подскажем оптимальный план ремонта авто', 'stashevsky');
$diag_btn_text = get_field('diagnostic_cta_button_text', 'option') ?: __('Записаться на диагностику', 'stashevsky');
$diag_image = get_field('diagnostic_cta_image', 'option');
$consent_text       = get_field('consent_text','option') ?: 'Я соглашаюсь с';
$privacy_link_text  = get_field('privacy_link_text','option') ?: 'Политикой конфиденциальности';
$pf_name_placeholder = get_field('form_name_placeholder', 'option') ?: 'Имя';
$pf_phone_placeholder = get_field('form_phone_placeholder', 'option') ?: 'Телефон';
$pf_comment_placeholder = get_field('form_comment_placeholder', 'option') ?: 'Комментарий (необязательно)';
$privacy_link_url   = get_field('privacy_link_url','option') ?: '#';
// Fallback image logic
if (!$diag_image) {
    if (is_singular('article')) {
        $diag_image = $img_dir . 'diagnostic-fallback-article.jpg';
    } elseif (is_singular('service')) {
        $diag_image = $img_dir . 'diagnostic-fallback-service.jpg';
    } else {
        $diag_image = $img_dir . 'front-page/diagnostic-main.jpg';
    }
}

// Tooltips
$diag_tooltips = get_field('diagnostic_cta_tooltips', 'option') ?: [
    ['text' => __('Без обязательств', 'stashevsky'), 'x' => '70%', 'y' => '20%'],
    ['text' => __('Профессионально', 'stashevsky'), 'x' => '40%', 'y' => '45%'],
];
?>

<section class="diagnostic-cta bg-white overflow-hidden relative">
    <div class="grid grid-cols-1 lg:grid-cols-2 items-stretch min-h-0 relative">
        <!-- Left Side: Content and Form -->
        <div class="diagnostic-cta__content relative flex flex-col justify-center py-12 px-4 md:px-10 lg:px-15 xl:px-20 xl:py-[120px] bg-[#FFFFFF] z-10">
            <!-- Road Pattern Background -->
            <div class="absolute inset-0 pointer-events-none z-0 overflow-hidden select-none">
                <img src="<?= esc_url($img_dir) ?>sevices.svg" alt="дорога" class="absolute inset-0 w-full h-full object-coverpointer-events-none">
            </div>

            <div class="relative z-10">
                <h2 class="h2 mb-6 md:mb-7 lg:mb-9 xl:mb-10"><?= esc_html($diag_title) ?></h2>
                <?php if ($diag_subtitle) : ?>
                    <p class="p mb-8 md:mb-10 xl:mb-13 text-center lg:text-left  max-w-[460px] mx-auto lg:ml-0">
                        <?= esc_html($diag_subtitle) ?>
                    </p>
                <?php endif; ?>

                <form action="#" class="diagnostic-cta__form w-full flex flex-col gap-4 md:gap-5 js-diagnostic-cta-form">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-5">
                        <input type="text" name="name" placeholder="<?= esc_attr($pf_name_placeholder) ?>" required class="w-full  px-6 bg-[#F7F7F7] border-none outline-none focus:placeholder-transparent text-black text-base">
                        <input type="tel" name="phone" placeholder="<?= esc_attr($pf_phone_placeholder) ?>" required class="w-full  px-6 bg-[#F7F7F7] border-none outline-none focus:placeholder-transparent text-black text-base js-mask-phone">
                    </div>

                    <textarea name="comment" placeholder="<?= esc_attr($pf_comment_placeholder) ?>" class="w-full h-32 md:h-40 p-6 bg-[#F7F7F7] border-none outline-none focus:placeholder-transparent text-black text-base resize-none"></textarea>
  <input type="hidden" name="action" value="mail_to">

                    <button type="submit" class="btn"><?= esc_html($diag_btn_text) ?></button>

                    <label class="flex items-start gap-3 mt-4 cursor-pointer group">
                        <input type="checkbox" required checked>
                        <span class="text-xs md:text-sm text-[#2C2C2C]/60 transition-colors group-hover:text-black">
                            <?= esc_html($consent_text) ?> <a href="<?= esc_url($privacy_link_url) ?>" class="text-red transition-all hover:underline"><?= esc_html($privacy_link_text) ?></a>
                        </span>
                    </label>
                </form>
            </div>
        </div>

        <!-- Right Side: Image with Interactive Tooltips -->
        <div class="diagnostic-cta__image relative min-h-[450px] md:min-h-[550px] lg:min-h-0 overflow-hidden bg-[#0D2C41]">
            <img src="<?= esc_url($diag_image) ?>" alt="<?= esc_attr__('Диагностика авто', 'stashevsky') ?>" class="absolute inset-0 w-full h-full object-cover">

            <!-- Tooltips -->
            <?php if ($diag_tooltips) : foreach ($diag_tooltips as $index => $tooltip) :
                    $x_val = floatval(str_replace('%', '', $tooltip['x']));
                    $side_class = ($x_val > 60) ? 'diagnostic-cta__tooltip--left' : '';
            ?>
                    <div class="diagnostic-cta__tooltip absolute z-20 group/tooltip <?= $side_class ?> cursor-pointer focus:outline-none"
                        x-data="{ expanded: false }"
                        @click="expanded = !expanded"
                        @click.outside="expanded = false"
                        :data-expanded="expanded"
                        style="left: <?= esc_attr($tooltip['x']) ?>; top: <?= esc_attr($tooltip['y']) ?>;">

                        <!-- Tooltip Toggle (Icon) -->
                        <div class="tooltip-icon flex items-center justify-center w-10 h-10 md:w-12 md:h-12 rounded-full glass-effect transition-all duration-400">
                            <!-- Plus Icon (Default) -->
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="text-white transition-all duration-400 tooltip-plus" :class="expanded ? 'rotate-180 opacity-0 scale-0' : ''">
                                <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <!-- Close Icon (Expanded) -->
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" class="text-white transition-all duration-400 absolute inset-0 m-auto tooltip-close" :class="expanded ? 'opacity-100 scale-100' : 'opacity-0 scale-0'">
                                <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>

                        <!-- Expanded Content (Liquid Glass Pill) -->
                        <div class="tooltip-expanded absolute top-1/2 flex items-center px-6 py-3 rounded-full glass-effect whitespace-nowrap"
                            :class="expanded ? 'opacity-100 pointer-events-auto scale-100' : ''">
                            <span class="text-sm md:text-base font-medium text-white"><?= esc_html($tooltip['text']) ?></span>
                        </div>
                    </div>
            <?php endforeach;
            endif; ?>
        </div>
    </div>
</section>