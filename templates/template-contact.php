<?php
/*
Template Name: Contact
*/
// If it's a single service, add link to Services list
if (is_singular('service')) {
    // Attempt to find the page with template-services.php
    $services_pages = get_pages([
        'meta_key' => '_wp_page_template',
        'meta_value' => 'templates/template-services.php'
    ]);
    
    if ($services_pages) {
        $items[] = [
            'title' => get_the_title($services_pages[0]->ID),
            'url'   => get_permalink($services_pages[0]->ID)
        ];
    } else {
        $items[] = [
            'title' => __('Услуги', 'stashevsky'),
            'url'   => '#' // Fallback if page not found
        ];
    }
}

$contact_title    = get_field('contact_title') ?: 'Где нас найти и как до нас добраться';
$contact_subtitle = get_field('contact_subtitle') ?: 'Выберите адрес, чтобы посмотреть на карте';
$contact_offices  = get_field('contact_offices') ?: [];
$contact_phones   = get_field('contact_phones') ?: [];
$cta_title        = get_field('contact_cta_title') ?: '';
$cta_subtitle     = get_field('contact_cta_subtitle') ?: '';
$cta_btn_text     = get_field('contact_cta_btn_text') ?: __('Отправить заявку', 'stashevsky');
$map_url          = get_field('contact_map_url') ?: '';
$items = [];
$consent_text       = get_field('consent_text','option') ?: 'Я соглашаюсь с';
$privacy_link_text  = get_field('privacy_link_text','option') ?: 'Политикой конфиденциальности';
$privacy_link_url   = get_field('privacy_link_url','option') ?: '#';
$pf_name_placeholder = get_field('form_name_placeholder', 'option') ?: 'Имя';
$pf_phone_placeholder = get_field('form_phone_placeholder', 'option') ?: 'Телефон';
// Home
$title = get_field('breadcrumbs_title', 'option');
$items[] = [
    'title' => $title,
    'url'   => home_url('/')
];
// Current Page
$current_title = get_the_title();
get_header();
?>
<main id="primary" class="site-main page-contact bg-bg blog-hero pt-20 md:pt-25 lg:pt-[115px] relative isolate">
            <nav
            class="breadcrumbs container flex items-center gap-4 text-xm md:text-base xl:text-lg tracking-wider mb-8 lg:mb-15">
            <?php foreach ($items as $index => $item) : ?>
            <a href="<?= esc_url($item['url']) ?>" class="text-red transition-opacity duration-300">
                <?= esc_html($item['title']) ?>
            </a>
            <!-- Separator -->
            <span class="w-1.5 h-1.5 bg-red shrink-0"></span>
            <?php endforeach; ?>

            <!-- Current Page Title (Last item) -->
            <span class="text-gray line-clamp-1">
                <?= esc_html($current_title) ?>
            </span>
        </nav>
    <div class="container grid grid-cols-1 md:grid-cols-2 px-4 md:px-5 xl:mb-[90px]">
        <div class="hero mb-7">
            <h1 class="mb-6 text-left xl:max-w-[600px]"><?= esc_html($contact_title) ?></h1>
            <p><?= esc_html($contact_subtitle) ?></p>
        </div>
        <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-2 items-end">
            <div class="flex gap-4 md:flex-col md:gap-8">
                <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="50" height="50" fill="white" />
                    <path
                        d="M24.9993 25.6668C26.1039 25.6668 26.9993 24.7714 26.9993 23.6668C26.9993 22.5623 26.1039 21.6668 24.9993 21.6668C23.8948 21.6668 22.9993 22.5623 22.9993 23.6668C22.9993 24.7714 23.8948 25.6668 24.9993 25.6668Z"
                        stroke="#002137" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path
                        d="M24.9993 31.6668C27.666 29.0002 30.3327 26.6123 30.3327 23.6668C30.3327 20.7213 27.9449 18.3335 24.9993 18.3335C22.0538 18.3335 19.666 20.7213 19.666 23.6668C19.666 26.6123 22.3327 29.0002 24.9993 31.6668Z"
                        stroke="#002137" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <div class="flex flex-col first-n:text-red gap-2">
                    <?php foreach ($contact_offices as $office) : ?>
                        <p><?= nl2br(esc_html($office['office_address'])) ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="flex gap-4 md:flex-col md:gap-8">
                <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="50" height="50" fill="white" />
                    <g clip-path="url(#clip0_387_3343)">
                        <path
                            d="M26.3671 21.0002C27.0182 21.1272 27.6167 21.4457 28.0858 21.9148C28.5549 22.3839 28.8734 22.9823 29.0004 23.6335M26.3671 18.3335C27.7199 18.4838 28.9815 19.0896 29.9446 20.0515C30.9077 21.0134 31.5151 22.2742 31.6671 23.6268M23.8184 26.2422C23.0174 25.4412 22.3848 24.5354 21.9208 23.569C21.8809 23.4859 21.861 23.4443 21.8456 23.3917C21.7912 23.2048 21.8303 22.9753 21.9436 22.817C21.9755 22.7725 22.0136 22.7344 22.0898 22.6581C22.3229 22.4251 22.4394 22.3085 22.5156 22.1914C22.803 21.7494 22.803 21.1797 22.5156 20.7378C22.4394 20.6206 22.3229 20.5041 22.0898 20.271L21.9599 20.1411C21.6056 19.7868 21.4285 19.6096 21.2382 19.5134C20.8599 19.322 20.413 19.322 20.0346 19.5134C19.8444 19.6096 19.6672 19.7868 19.3129 20.1411L19.2078 20.2462C18.8548 20.5993 18.6782 20.7758 18.5434 21.0158C18.3938 21.2822 18.2862 21.6958 18.2871 22.0013C18.2879 22.2766 18.3413 22.4647 18.4481 22.841C19.0221 24.8633 20.1051 26.7715 21.6971 28.3635C23.2891 29.9555 25.1973 31.0385 27.2196 31.6125C27.5959 31.7193 27.784 31.7727 28.0593 31.7735C28.3648 31.7744 28.7785 31.6668 29.0448 31.5172C29.2848 31.3824 29.4614 31.2059 29.8145 30.8528L29.9195 30.7477C30.2738 30.3934 30.451 30.2162 30.5472 30.026C30.7386 29.6476 30.7386 29.2008 30.5472 28.8224C30.451 28.6321 30.2738 28.455 29.9195 28.1007L29.7896 27.9708C29.5566 27.7377 29.44 27.6212 29.3228 27.545C28.8809 27.2577 28.3112 27.2577 27.8693 27.545C27.7521 27.6212 27.6355 27.7377 27.4025 27.9708C27.3263 28.047 27.2882 28.0851 27.2436 28.117C27.0853 28.2303 26.8558 28.2695 26.6689 28.215C26.6163 28.1997 26.5748 28.1797 26.4916 28.1398C25.5252 27.6758 24.6195 27.0433 23.8184 26.2422Z"
                            stroke="#002137" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </g>
                    <defs>
                        <clipPath id="clip0_387_3343">
                            <rect width="16" height="16" fill="white" transform="translate(17 17)" />
                        </clipPath>
                    </defs>
                </svg>

                <div class="flex flex-col first-n:text-red gap-2">
                    <?php foreach ($contact_phones as $item) : ?>
                        <p><?= esc_html($item['phone_number']) ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2">
        <div class="map  h-[420px] lg:h-[668px] xl:h-[761px]">
            <?php if ($map_url) : ?>
                <iframe
                    src="<?= esc_url($map_url) ?>"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            <?php endif; ?>
        </div>
        <div
            class="about-cta__content flex flex-col justify-center order-1 lg:order-2 py-15 px-4 md:px-10 lg:px-15 xl:px-20 xl:py-[120px] bg-white h-[690px] lg:h-[668px] xl:h-[761px]">
            <div class="max-w-[560px] w-full mx-auto lg:ml-0">
                <h2 class="mb-6 md:mb-8 xl:mb-10">
                    <?= esc_html($cta_title) ?>
                </h2>

                <p class="h4 mb-8 md:mb-11">
                    <?= esc_html($cta_subtitle) ?>
                </p>

                <form action="#" class="about-cta__form w-full flex flex-col gap-4 md:gap-5 js-about-cta-form">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="name" placeholder="<?= esc_attr($pf_name_placeholder) ?>" required
                            class="w-full">
                        <input type="tel" name="phone" placeholder="<?= esc_attr($pf_phone_placeholder) ?>" required
                            class="w-full js-mask-phone">
                    </div>
                    <input type="hidden" name="action" value="mail_to">
                    <button type="submit" class="btn w-full">
                        <?= esc_html($cta_btn_text) ?>
                    </button>

                    <label class="flex items-start gap-3 mt-4 cursor-pointer group">
                        <input type="checkbox" required checked>
                        <span
                            class="text-[12px] md:text-sm text-[#2C2C2C]/60 leading-tight transition-colors group-hover:text-black">
                            <?= esc_html($consent_text) ?> <a href="<?= esc_url($privacy_link_url) ?>"
                                class="text-red transition-all hover:underline"><?= esc_html($privacy_link_text) ?></a>
                        </span>
                    </label>
                </form>
            </div>
        </div>
    </div>
</main>

<?php
get_footer();