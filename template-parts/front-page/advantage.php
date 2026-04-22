<?php
$cards         = get_field('cards');
if (! is_iterable($cards)) {
    $cards = [];
}
$heading       = get_field('advantage_heading') ?: 'Сохранили деньги на авторемонте 5000+ автовладельцам';
$img_dir       = get_template_directory_uri() . '/assets/img/';
$global_image_desktop = get_field('advantage_image_desktop');
?>
<section id="advantage" class="grid grid-cols-1 lg:grid-cols-2 bg-blue text-white lg:min-h-[950px]">
    <div
        class="content relative px-4 md:px-5 lg:px-[60px] xl:px-[120px] py-15 md:py-20 lg:pt-[100px] lg:pb-[120px] min-h-[452px] md:min-h-[490px] flex flex-col w-full bg-blue">
        <picture>
            <img class="absolute inset-0 w-full h-full z-0 pointer-events-none object-cover object-center"
                src="<?= $img_dir ?>decor/decor-doroga-mob.svg" alt="декор">
        </picture>
        <div class="flex flex-col justify-between h-full w-full relative z-10">
            <h2 class="max-w-[568px]"><?= esc_html( $heading ) ?></h2>
            <div class="flex flex-col">
                <div
                    class="w-full pt-6 md:pt-11 xl:pt-13 flex flex-col md:flex-row md:justify-between md:items-end gap-6 border-solid border-t-2 border-[#FFFFFF29]">
                    <div class="advantage-text-slider splide min-w-0 flex-1">
                        <div class="splide__track overflow-hidden">
                            <ul class="splide__list">
                                <?php if ( $cards ) : foreach ( $cards as $card ) : ?>
                                <li class="splide__slide">
                                    <h3 class="mb-5 text-left "><?= esc_html( $card['title'] ?? '' ) ?></h3>
                                    <?php if ( isset( $card['items'] ) && is_array( $card['items'] ) ) : ?>
                                    <ul class="flex flex-col gap-4 mb-7">
                                        <?php foreach ( $card['items'] as $item ) : ?>
                                        <li class="flex gap-2 items-start max-w-[450px] xl:text-lg">
                                            <span class="w-2 aspect-square bg-white mt-2 shrink-0"></span>
                                            <?= esc_html( $item['text'] ?? '' ) ?>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php endif; ?>
                                </li>
                                <?php endforeach; endif; ?>
                            </ul>
                        </div>
                    </div>
                    <div
                        class="flex justify-between items-center md:flex-col-reverse xl:flex-col md:items-start md:gap-6 shrink-0 md:h-full">
                        <div class="advantage-nav flex gap-5 items-center xl:hidden">
                            <button class="advantage-prev hover:opacity-50 transition size-11 md:size-13 lg:size-16"
                                aria-label="Назад">
                                <img src="<?= $img_dir ?>decor/arrow-left.svg" alt="круглая стрелка">
                            </button>
                            <button class="advantage-next hover:opacity-50 transition size-11 md:size-13 lg:size-16"
                                aria-label="Вперед">
                                <img class="rotate-180" src="<?= $img_dir ?>decor/arrow-left.svg" alt="круглая стрелка">
                            </button>
                        </div>
                        <div class="flex gap-3 items-center">
                            <span class="advantage-counter text-[14px] text-[#B1B1B1]">001</span>
                            <div class="advantage-dots flex"></div>
                        </div>
                    </div>
                </div>
                <div class="advantage-nav hidden xl:flex gap-5 items-center mt-13">
                    <button class="advantage-prev hover:opacity-50 transition size-11 md:size-13 lg:size-16"
                        aria-label="Назад">
                        <img src="<?= $img_dir ?>decor/arrow-left.svg" alt="круглая стрелка">
                    </button>
                    <button class="advantage-next hover:opacity-50 transition size-11 md:size-13 lg:size-16"
                        aria-label="Вперед">
                        <img class="rotate-180" src="<?= $img_dir ?>decor/arrow-left.svg" alt="круглая стрелка">
                    </button>
                </div>
            </div>
        </div>

    </div>

    <div class="advantage-image-slider splide w-full h-full min-h-[400px]">
        <div class="splide__track h-full">
            <ul class="splide__list h-full">
                <?php if ( $cards ) : foreach ( $cards as $card ) : 
                    $image = $card['image'] ?? $global_image_desktop;
                ?>
                <li class="splide__slide h-full">
                    <?php if ( $image ) : ?>
                    <picture class="block h-full">
                        <source media="(min-width: 1366px)"
                            srcset="<?= esc_url( $image['sizes']['large'] ?? $image['url'] ) ?>">
                        <img class="w-full h-full object-cover object-center"
                            src="<?= esc_url( $image['sizes']['large'] ?? $image['url'] ) ?>"
                            alt="<?= esc_attr( $card['title'] ?? '' ) ?>" loading="lazy">
                    </picture>
                    <?php endif; ?>
                </li>
                <?php endforeach; endif; ?>
            </ul>
        </div>
    </div>
</section>