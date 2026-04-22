<?php
$counters_label = function_exists('get_field') ? get_field('counters_label') : 'преимущества';
$counters_heading = function_exists('get_field') ? get_field('counters_heading') : '1000+ сложных случаев решены без повторных ремонтов';
$counters_duration = function_exists('get_field') ? get_field('counters_duration') : 2;
$counters_list = function_exists('get_field') ? get_field('counters_list') : array();
if (! is_iterable($counters_list)) {
    $counters_list = [];
}
?>
<section id="counters" class="container pt-15 md:pt-20 lg:pt-[120px] mx-auto mb-5 px-4 overflow-hidden pb-6 md:pb-10 lg:pb-13 xl:pb-[70px]" data-duration="<?= esc_attr($counters_duration) ?>">
	<div class="grid grid-cols-1 lg:grid-cols-2 items-center justify-items-center lg:justify-items-start lg:items-start gap-5 md:gap-6 lg:gap-10 xl:gap-12 ">
		<p class="text-center text-[#0D2C41] opacity-50 xl:text-lg xl:pt-8">[ <?= esc_html($counters_label) ?> ]</p>
		<h2 class="mb-5 md:mb-8 lg:mb-0 md:max-w-[526px] lg:max-w-[720px] md:text-center lg:text-left"><?= esc_html($counters_heading) ?></h2>
	</div>
	<!-- Desktop (lg+) & Mobile (<md) Grid -->
	<div class="counters-grid grid md:hidden lg:grid grid-cols-1 lg:grid-cols-4 gap-7 md:gap-5 pt-10 lg:pt-12">
		<?php foreach ($counters_list as $item) : ?>
			<div class="card flex flex-col items-center gap-3 md:min-h-[200px] lg:min-h-[285px] xl:min-h-[400px] lg:justify-between">
				<div class="flex flex-col border-solid border-b border-[#D6D6D6] items-center md:items-start w-full grow-0 lg:min-h-[151px] xl:min-h-[169px] ">
					<span class="h2 text-red mb-2 js-counter-number md:text-left"
						data-start="<?= esc_attr($item['start_value'] ?? '0') ?>"
						data-end="<?= esc_attr($item['end_value'] ?? '0') ?>">
						<?= esc_html($item['start_value'] ?? '0') ?>
					</span>
					<p class="font-medium text-lg lg:text-[22px] text-center md:text-left mb-3"><?= esc_html($item['label'] ?? '') ?></p>
				</div>
				<p class="w-full opacity-60 text-sm text-center lg:text-left md:text-base xl:text-lg"><?= $item['description'] ?? '' ?></p>
			</div>
		<?php endforeach; ?>
	</div>

	<!-- Tablet (md to lg) Slider -->
	<div id="counters-splide" class="splide hidden md:block lg:hidden pt-10">
		<div class="splide__track">
			<ul class="splide__list">
				<?php foreach ($counters_list as $item) : ?>
					<li class="splide__slide h-auto">
						<div class="card flex flex-col items-center gap-3 md:min-h-[200px] lg:min-h-[285px] xl:min-h-[400px] lg:justify-between">
				<div class="flex flex-col border-solid border-b border-[#D6D6D6] items-center md:items-start w-full grow-0 lg:min-h-[151px] xl:min-h-[169px] ">
								<span class="h2 text-red mb-2 js-counter-number"
									data-start="<?= esc_attr($item['start_value'] ?? '0') ?>"
									data-end="<?= esc_attr($item['end_value'] ?? '0') ?>">
									<?= esc_html($item['start_value'] ?? '0') ?>
								</span>
								<p class="font-medium text-lg lg:text-[22px] text-center md:text-left"><?= esc_html($item['label'] ?? '') ?></p>
				</div>
				<p class="opacity-60 text-sm text-center lg:text-left md:text-base xl:text-lg w-full"><?= esc_html($item['description'] ?? '') ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>