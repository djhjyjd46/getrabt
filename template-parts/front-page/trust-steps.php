<?php
$img_dir = get_template_directory_uri() . '/assets/img/';

$steps = function_exists('get_field') ? get_field('trust_steps', 'options') : [];
if (empty($steps)) {
    $steps = [
        ['title' => '1 день', 'desc' => 'средний срок типового ремонта'],
        ['title' => '2 уровня', 'desc' => 'проверки качества перед выдачей авто'],
        ['title' => '6 дней', 'desc' => 'в неделю'],
        ['title' => '12 мес.', 'desc' => 'гарантии на работы и запчасти'],
        ['title' => '17', 'desc' => 'механиков с опытом от 5+ до 25 лет'],
    ];
}

$trust_steps_title = function_exists('get_field') ? get_field('trust_steps_title', 'options') : '5000+ автовладельцев доверили нам свой ремонт и возвращаются снова';

$col_w = 300;
$gap = 20;
$diag_x = 92;
$diag_y = 63;
$total_w = count($steps) * ($col_w + $gap);

$wheel_path = "";
$current_x = 2; 
$current_y = 500; 
$wheel_path .= "M {$current_x} {$current_y} ";

foreach ($steps as $i => $step) {
    $current_x += $diag_x;
    $current_y -= $diag_y;
    $wheel_path .= "L {$current_x} {$current_y} ";

    $current_x += ($col_w - $diag_x - 2);
    $wheel_path .= "L {$current_x} {$current_y} ";

    if ($i < count($steps) - 1) {
        $current_x += $gap + 2;
        $wheel_path .= "L {$current_x} {$current_y} ";
    }
}
?>
<section class="trust-steps-section relative min-h-screen pt-20 pb-10 overflow-hidden flex flex-col justify-between">

    <div class="container mx-auto px-4 md:px-[80px] w-full mb-auto mt-0 relative z-10">
        <h2 class="text-2xl md:text-3xl lg:text-5xl xl:text-[54px] font-medium leading-[1.14] text-black max-w-[800px] mb-10 xl:mb-20 text-left">
            <?= $trust_steps_title ?: '5000+ автовладельцев доверили нам свой ремонт и возвращаются снова' ?>
        </h2>
    </div>

    <div class="horizontal-scroll-container w-full overflow-x-auto md:overflow-visible no-scrollbar pb-0">
        <div class="trust-track flex items-end gap-[20px] relative h-[600px] px-4 lg:px-[80px] w-full min-w-max md:min-w-0 pb-[20px]">

            <svg id="wheel-svg-track" class="absolute left-4 md:left-[80px] bottom-[20px] w-full h-[570px] pointer-events-none z-30" fill="none">
                <path id="wheelPath" d="<?= $wheel_path ?>" stroke="transparent" stroke-width="1" />
            </svg>

            <div class="trust-wheel-wrapper absolute z-40 w-12 h-12" style="left: 16px; bottom: 122px;">
                <img src="<?= esc_url($img_dir . 'decor/koleso.svg') ?>" class="trust-wheel w-full h-full relative -top-[14px] md:-top-[16px]" alt="Wheel">
            </div>

            <?php foreach ($steps as $i => $step) :
                $base_h = 150;
                $col_h = $base_h + ($i * $diag_y);
            ?>
                <div class="trust-step relative flex-shrink-0 w-[300px] md:w-auto md:flex-1" style="height: <?= $col_h ?>px;">

                    <div class="trust-col">
                        <span class="text-right block h2 mb-3 xl:text-[54px] whitespace-nowrap"><?= $step['title'] ?></span>
                        <span class="text-right block text-sm md:text-base xl:text-lg text-black"><?= $step['desc'] ?></span>
                    </div>

                    <div class="absolute top-0 left-0 w-full h-[71px] z-10 pointer-events-none">
                        <svg class="w-full h-full" fill="none">
                            <path class="trust-column-path" d="M4000 4H94.3136L2.25976 67" stroke="#CA003D" stroke-width="8" stroke-linecap="square" />
                        </svg>
                    </div>

                    <div class="absolute border-l-2 border-dashed border-[#b3b3b3] pointer-events-none" style="left: 94px; top: 8px; bottom: 0; transform: translateX(-50%); z-index: 10;"></div>

                    <div class="absolute w-[18px] h-[18px] bg-black" style="right: -9px; bottom: calc(100% + 150px); z-index: 5;"></div>

                    <div class="absolute border-r-2 border-dashed border-[#b3b3b3] pointer-events-none" style="right: -2px; bottom: 0; height: calc(100% + 150px); z-index: 10;"></div>

                    <div class="w-full h-full relative z-[2]"
                        style="background: linear-gradient(180deg, #D9D9D9 0%, #EDEDED 100%); clip-path: polygon(0 71px, 94px 8px, 100% 8px, 100% 100%, 0 100%);">
                    </div>

                    <img src="<?= esc_url($img_dir . 'decor/decor-horiz-red.svg') ?>" class="absolute z-20 pointer-events-none w-[38px] h-[10px]" style="right: 14px; bottom: 20px;" alt="Decor">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>