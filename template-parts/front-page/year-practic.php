<?php
$img_dir = get_template_directory_uri() . '/assets/img/';

$cards_data = get_field('year_practic_cards');
if (! is_array($cards_data)) {
    $cards_data = [];
}
$gaps_data = get_field('year_practic_gaps');
if (! is_array($gaps_data)) {
    $gaps_data = [];
}
$front_page_id = get_option('page_on_front');
$year_practic_heading = get_field('year_practic_heading') ?: get_field('year_practic_heading', $front_page_id) ?: '10+ лет практики в ремонте двигателей и сложных узлов';
$year_practic_subtitle = get_field('year_practic_subtitle') ?: get_field('year_practic_subtitle', $front_page_id) ?: 'Берёмся за то, чего другие боятся';

$grid_items = [];
if ($cards_data) {
    foreach ($cards_data as $card) {
        $grid_items[] = array_merge($card, ['type' => 'card']);
    }
}

if ($gaps_data) {
    // Sort gaps by position ascending to correctly place them by index shifted by previous gaps
    usort($gaps_data, function($a, $b) {
        return (int)$a['position'] - (int)$b['position'];
    });

    foreach ($gaps_data as $gap) {
        $pos = (int)$gap['position'] - 1; // 1-indexed to 0-indexed
        // Cap index at array length
        if ($pos < 0) $pos = 0;
        if ($pos > count($grid_items)) $pos = count($grid_items);
        
        array_splice($grid_items, $pos, 0, [array_merge($gap, ['type' => 'gap'])]);
    }
}
?>
<section id="year-practic" class="container px-4 overflow-hidden pt-15 md:pt-20 lg:pt-25 xl:pt-[120px] mx-auto">
    <h2 class="mb-6 max-w-[620px]"><?= esc_html($year_practic_heading) ?></h2>
    <p class="text-center text-lg md:text-left md:text-xl lg:text-[22px] xl:text-2xl"><?= esc_html($year_practic_subtitle) ?></p>
    <div class="relative cards grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5 mt-8 md:mt-10 lg:mt-11 xl:mt-13 year-practic-grid">
        <img class="max-md:hidden absolute top-0 bottom-0 left-0 w-full h-full object-cover z-0 pointer-events-none" src="<?= esc_url($img_dir . 'decor/doroga-big.svg') ?>" alt="декор">
        
        <?php foreach ($grid_items as $item): ?>
            <?php if ($item['type'] === 'card'): 
                $avatar = $item['avatar'];
                $title = $item['title'];
                $text = $item['text'];
            ?>
                <div class="card relative z-10 flex flex-col gap-4 md:gap-5 p-4 md:p-5 min-h-[266px] md:min-h-[304px] lg:min-h-[377px] xl:min-h-[380px] bg-white will-change-transform">
                    <div class="flex flex-col w-full">
                        <div class="flex">
                            <?php if ($avatar): ?>
                                <img class="mb-5 object-cover aspect-square rounded-full w-14 xl:w-16 border-2 border-white relative z-0" src="<?= esc_url($avatar['url']) ?>" alt="<?= esc_attr($avatar['alt'] ?: 'аватарка') ?>">
                            <?php endif; ?>
                            <img class="mb-5 object-contain aspect-square rounded-full w-14 xl:w-16 <?= $avatar ? '-translate-x-4 relative z-10' : '' ?>" src="<?= esc_url($img_dir . 'decor/mess.svg') ?>" alt="иконка">
                        </div>
                        <?php if ($title): ?>
                            <h3 class="text-left text-lg font-medium mb-3"><?= esc_html($title) ?></h3>
                        <?php endif; ?>
                    </div>
                    <?php if ($text): ?>
                        <p class="text-left xl:text-lg text-sm md:text-base w-full"><?= esc_html($text) ?></p>
                    <?php endif; ?>
                </div>

            <?php else: // Type Gap 
                $show_desktop = $item['desktop']; // 1366px+
                $show_tablet = $item['tablet']; // 768px-1366px
                $show_mobile = $item['mobile']; // 0-768px
                
                $vis_class = 'is-empty ';
                if (!$show_desktop) $vis_class .= ' lg:hidden';
                if (!$show_tablet) $vis_class .= ' md:max-lg:hidden';
                if (!$show_mobile) $vis_class .= ' max-md:hidden';
            ?>
                <div class="card relative z-10 <?= esc_attr($vis_class) ?> pointer-events-none p-0 min-h-0 md:min-h-[304px] lg:min-h-[377px] xl:min-h-[380px]"></div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>