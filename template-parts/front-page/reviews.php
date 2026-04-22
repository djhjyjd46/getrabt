<?php
$img_dir = get_template_directory_uri() . '/assets/img/';
$front_page_id = get_option('page_on_front');

$reviews_title = get_field('reviews_title', $front_page_id) ?: '1300+ клиентов выбрали Remzone как свой постоянный автосервис';
$reviews_list = get_field('reviews_list', $front_page_id) ?: array();
?>

<section id="reviews" class="reviews bg-[#EDEDED] py-15 md:py-[80px] xl:py-[120px] overflow-hidden">
    <div class="container mx-auto px-4 md:px-0">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-8 mb-10 xl:mb-15">
            <h2 class="h2 max-w-[780px] text-center md:text-left"><?= esc_html($reviews_title) ?></h2>

            <div class="reviews-nav flex justify-center md:justify-end gap-3 md:gap-4">
                <button class="reviews-prev group flex items-center justify-center w-12 h-12 xl:w-15 xl:h-15 rounded-full bg-white transition-all duration-300 hover:bg-red">
                    <svg width="8" height="14" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg" class="rotate-180 text-red group-hover:text-white transition-colors">
                        <path d="M1 1L7 7L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
                <button class="reviews-next group flex items-center justify-center w-12 h-12 xl:w-15 xl:h-15 rounded-full bg-white transition-all duration-300 hover:bg-red">
                    <svg width="8" height="14" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-red group-hover:text-white transition-colors">
                        <path d="M1 1L7 7L1 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="reviews-splide" class="splide">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php if (!empty($reviews_list)) : ?>
                        <?php foreach ($reviews_list as $review) :
                            $image = $review['review_image'] ?? '';
                            $image_url = is_array($image) ? $image['url'] : $image;
                        ?>
                            <?php if ($image_url) : ?>
                                <li class="splide__slide">
                                    <div class="review-card cursor-pointer group overflow-hidden xl:max-h-[364px] max-h-[228px] md:max-h-[246px] lg:max-h-[280px]" data-full-image="<?= esc_url($image_url) ?>">
                                        <img src="<?= esc_url($image_url) ?>" alt="Review" class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
                                    </div>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <!-- Placeholder slides if no ACF data -->
                        <?php for ($i = 1; $i <= 6; $i++) : ?>
                            <li class="splide__slide">
                                <div class="review-card cursor-pointer group bg-white p-2 rounded-lg opacity-50">
                                    <div class="aspect-[4/5] bg-gray-200 rounded flex items-center justify-center text-gray-400">
                                        Review <?= $i ?>
                                    </div>
                                </div>
                            </li>
                        <?php endfor; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Review Lightbox Modal -->
<div id="review-modal" class="fixed inset-0 z-[999] bg-black/90 pointer-events-none opacity-0 transition-opacity duration-300 flex items-center justify-center p-4">
    <div class="absolute inset-0 js-close-review-modal"></div>
    <div class="relative max-w-full max-h-full flex items-center justify-center">
        <img id="review-modal-img" src="" alt="Full Review" class="max-w-full max-h-[90vh] object-contain shadow-2xl rounded-sm">
        <button class="absolute -top-10 right-0 md:-right-10 md:top-0 text-white hover:text-red transition-colors js-close-review-modal" aria-label="Close">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
    </div>
</div>