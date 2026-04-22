<?php
$img_dir = get_template_directory_uri() . '/assets/img/';
$heading = function_exists('get_field') ? get_field('process_heading') : '';
$steps   = function_exists('get_field') ? get_field('process_steps') : [];
if (! is_iterable($steps)) {
    $steps = [];
}
if (empty($heading)) {
    $heading = '5 шагов с прозрачным процессом и гарантией на результат';
}
if (empty($steps)) {
    $steps = [
        [
            'step_icon'  => '',
            'step_title' => 'Вы оставляете заявку — мы отвечаем за 30 секунд',
            'step_text'  => 'Сразу выходим на связь, уточняем ситуацию и, при необходимости, просим фото или видео, чтобы понять проблему ещё до визита',
        ],
    ];
}
?>
<section class="process text-white bg-darkblue overflow-hidden">
    <div class=" container mx-auto px-4 py-15 md:py-20 lg:py-25 xl:py-[120px] relative ">
        <img class="absolute top-0 bottom-0 right-0 max-lg:left-0 lg:right-10 z-0 pointer-events-none" src="<?= $img_dir ?>decor/doroga-lite.svg" alt="doroga">

        <h2 class="max-w-[537px] lg:max-w-[898px]"><?= esc_html($heading) ?></h2>

        <div id="process-splide" class="splide pt-8 md:pt-10 lg:pt-12">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php foreach ($steps as $i => $step) :
                        $title = esc_html($step['step_title'] ?? '');
                        $text  = esc_html($step['step_text'] ?? '');
                    ?>
                        <li class="splide__slide">
                            <div class="slide p-4 md:p-5 md:pt-6 flex flex-col justify-between min-h-[337px] md:min-h-[386px] lg:min-h-[335px] xl:min-h-[380px] bg-blue">
                                <div class="flex flex-col gap-6 w-full items-start">
                                    <img class="h-20 w-auto" src="<?= $img_dir ?>decor/loader.svg" alt="loader <?= $i + 1 ?>">
                                    <?php if ($title) : ?>
                                        <p class="h4"><?= $title ?></p>
                                    <?php endif; ?>
                                </div>
                                <?php if ($text) : ?>
                                    <p class="slide-des opacity-60"><?= $text ?></p>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>