<?php
$front_page_id = get_option('page_on_front');
$slides = get_field('big_slider_slides', $front_page_id);


if (!$slides || !is_array($slides)) {
    return; // Нет слайдов - не выводим секцию
}
?>
<section id="big-slider-section" class="h-[640px] md:h-[768px] lg:h-[768px] xl:h-[950px] w-full relative">
    <div id="big-slider-splide" class="slidslider splide w-full h-full">
        <div class="splide__track w-full h-full">
            <ul class="splide__list">
                <?php foreach ($slides as $i => $slide) :
                    $img_data = $slide['slide_image'] ?? '';
                    $img      = is_array($img_data) ? ($img_data['url'] ?? '') : esc_url($img_data);
                    $heading  = esc_html($slide['slide_heading'] ?? '');
                    $desc     = esc_html($slide['slide_description'] ?? '');
                ?>
                    <li class="slidslider__slide splide__slide relative w-full h-full">
                        <div class="absolute top-0 left-0 w-full h-full black-gradient">
                            <img class="w-full h-full object-cover object-center" src="<?= $img ?>" alt="<?= esc_attr($heading ?: 'Слайд ' . ($i + 1)) ?>" loading="<?= $i === 0 ? 'eager' : 'lazy' ?>">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 h-full w-full items-center relative z-10 px-4">
                            <span class="hidden md:block"></span>
                            <div class="content text-white relative z-10 flex flex-col md:max-w-[297px] lg:max-w-[400px] gap-6 items-center md:items-start text-center md:text-left">
                                <div class="paginate flex"></div>
                                <div class="flex flex-col gap-3 whitespace-pre-line">
                                    <p class="h4 text-white"><?= $heading ?></p>
                                    <p class="slide-des"><?= $desc ?></p>
                                </div>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>
