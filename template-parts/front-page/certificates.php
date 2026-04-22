<?php

/**
 * Certificates/Rewards Section Component
 * 
 * Shows a slider of certificates/rewards.
 * Desktop: 4 items in a row.
 * Tablet: 2.5 items (slider).
 * Mobile: Slider.
 */

$img_dir = get_template_directory_uri() . '/assets/img/';

// Section Fields
$label = get_field('certificates_label') ?: '[ сертификаты ]';
$title = get_field('certificates_title') ?: '90% повторных обращений — автосервис с репутацией, а не обещаниями';
$certs = get_field('certificates_list');
if (! is_iterable($certs)) {
    $certs = [];
}

// Fallback data if empty for layout testing
if (empty($certs)) {
    $certs = [
        ['number' => '/ 01', 'type' => 'Сертификат', 'number_id' => '№24PS947578393', 'file_info' => '.PDF 2KB', 'logo' => $img_dir . 'decor/rz-logo-fake.svg'],
        ['number' => '/ 02', 'type' => 'Награда', 'number_id' => '№24PS947578393', 'file_info' => '.PDF 2KB', 'logo' => $img_dir . 'decor/rz-logo-fake.svg'],
        ['number' => '/ 03', 'type' => 'Сертификат', 'number_id' => '№24PS947578393', 'file_info' => '.PDF 2KB', 'logo' => $img_dir . 'decor/rz-logo-fake.svg'],
        ['number' => '/ 04', 'type' => 'Награда', 'number_id' => '№24PS947578393', 'file_info' => '.PDF 2KB', 'logo' => $img_dir . 'decor/rz-logo-fake.svg'],
    ];
}
?>

<section class="certificates-section bg-[#F7F7F7] py-15 md:py-20 xl:py-[120px] overflow-hidden px-4 md:px-5 lg:px-0">
    <div class="container">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-6 mb-10 md:mb-15">
            <div class="certificates-label text-[14px] md:text-[16px] xl:text-[18px] text-[#A1A1A1] font-medium text-center md:text-left pt-2 whitespace-nowrap">
                <?= esc_html($label) ?>
            </div>
            <h2 class="h2 max-w-[860px] text-center md:text-left">
                <?= esc_html($title) ?>
            </h2>
        </div>

        <!-- Grid Container -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-5">
            <?php foreach ($certs as $cert) : ?>
                <?php
                $file = $cert['file'] ?? null;
                $file_url = '';

                if (is_array($file)) {
                    $file_url = $file['url'] ?? '';
                } elseif (is_string($file)) {
                    $file_url = $file;
                }

                $has_file = ! empty($file_url);
                ?>
                <div class="bg-white p-6 md:p-8 flex flex-col justify-between h-[300px] md:h-[340px] xl:h-[386px] border border-[#F2F2F2]">

                    <!-- Card Header -->
                    <div class="flex justify-between items-start">
                        <span class="text-lg md:text-xl font-medium text-black"><?= esc_html($cert['number'] ?? '') ?></span>
                        <?php if ($has_file) : ?>
                            <a href="<?= esc_url($file_url) ?>" class="text-red hover:opacity-70 transition-opacity" download>
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M12 3V17M12 17L7 12M12 17L17 12M5 21H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        <?php else : ?>
                            <span class="text-[#D0D0D0] cursor-not-allowed select-none opacity-50" aria-disabled="true">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M12 3V17M12 17L7 12M12 17L17 12M5 21H19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Logo -->
                    <div class="flex justify-center items-center py-4">
                        <img src="<?= esc_url($img_dir . 'decor/cert.svg') ?>" alt="Сертификат" class="max-h-[80px] w-auto opacity-10">
                    </div>

                    <!-- Card Footer -->
                    <div class="flex flex-col gap-1">
                        <p class="text-red font-medium text-base xl:text-lg"><?= esc_html($cert['type'] ?? '') ?></p>
                        <p class="text-red font-medium text-base xl:text-lg"><?= esc_html($cert['number_id'] ?? '') ?></p>
                        <p class="text-[#B1B1B1] text-[12px] md:text-sm mt-3 uppercase"><?= esc_html($cert['file_info'] ?? '') ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>