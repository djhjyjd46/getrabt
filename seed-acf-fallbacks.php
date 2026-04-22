<?php
/**
 * seed-acf-fallbacks.php
 * Fill empty ACF fields with theme fallback values without overwriting existing values.
 * Run from WP root: php wp-content/themes/stashevsky/seed-acf-fallbacks.php
 */

require_once dirname(__DIR__, 3) . '/wp-load.php';

if ( ! function_exists( 'update_field' ) ) {
    exit( 'ACF is not active.' );
}

echo "<pre>";
echo "Starting ACF fallback seed...\n";

function stashevsky_acf_is_empty( $value ) {
    if ( is_string( $value ) ) {
        return trim( $value ) === '';
    }
    return $value === false || $value === null || $value === '' || ( is_array( $value ) && empty( $value ) );
}

function stashevsky_seed_acf_field( string $field_name, $value, $context ) {
    $current = get_field( $field_name, $context );
    if ( stashevsky_acf_is_empty( $current ) ) {
        update_field( $field_name, $value, $context );
        echo "  - Filled field: $field_name ($context)\n";
        return true;
    }
    return false;
}

function stashevsky_seed_acf_fields( array $fields, $context ) {
    foreach ( $fields as $field_name => $value ) {
        stashevsky_seed_acf_field( $field_name, $value, $context );
    }
}

function stashevsky_report_empty_fields( array $fields, $context, string $context_label ) {
    $empty_fields = array();
    foreach ( $fields as $field_name ) {
        $value = get_field( $field_name, $context );
        if ( stashevsky_acf_is_empty( $value ) ) {
            $empty_fields[] = $field_name;
        }
    }
    if ( empty( $empty_fields ) ) {
        echo "  - All {$context_label} fields are filled.\n";
        return;
    }
    echo "  - Empty {$context_label} fields: " . implode( ', ', $empty_fields ) . "\n";
}

function stashevsky_get_language_codes(): array {
    if ( function_exists( 'pll_languages_list' ) ) {
        $langs = pll_languages_list( array( 'fields' => 'slug', 'hide_empty' => false ) );
        if ( ! empty( $langs ) ) {
            return $langs;
        }
    }

    $languages = get_field( 'languages', 'option' );
    if ( is_array( $languages ) ) {
        $codes = array();
        foreach ( $languages as $lang ) {
            if ( ! empty( $lang['lang_code'] ) ) {
                $codes[] = $lang['lang_code'];
            }
        }
        if ( ! empty( $codes ) ) {
            return array_unique( $codes );
        }
    }

    return array( 'ru', 'pl', 'uk' );
}

function stashevsky_with_language( string $lang, callable $callback ) {
    $prev = null;
    if ( function_exists( 'pll_current_language' ) ) {
        $prev = pll_current_language();
    }
    if ( function_exists( 'pll_set_current_language' ) ) {
        pll_set_current_language( $lang );
    }

    try {
        return $callback();
    } finally {
        if ( function_exists( 'pll_set_current_language' ) && $prev ) {
            pll_set_current_language( $prev );
        }
    }
}

function stashevsky_get_translated_post( int $post_id, string $lang ): ?int {
    if ( ! function_exists( 'pll_get_post' ) ) {
        return $post_id;
    }
    $translated_id = pll_get_post( $post_id, $lang );
    return $translated_id ?: null;
}

function stashevsky_get_default_language(): ?string {
    if ( function_exists( 'pll_default_language' ) ) {
        return pll_default_language();
    }
    $langs = stashevsky_get_language_codes();
    return $langs[0] ?? null;
}

function stashevsky_get_option_field_in_default_language( string $field_name, string $context = 'option' ) {
    $default_lang = stashevsky_get_default_language();
    if ( ! $default_lang || ! function_exists( 'pll_set_current_language' ) ) {
        return get_field( $field_name, $context );
    }

    $current = function_exists( 'pll_current_language' ) ? pll_current_language() : null;
    pll_set_current_language( $default_lang );
    $value = get_field( $field_name, $context );
    if ( $current ) {
        pll_set_current_language( $current );
    }
    return $value;
}

function stashevsky_copy_empty_option_fields_from_default( array $fields ) {
    foreach ( array( 'option', 'options' ) as $context ) {
        foreach ( $fields as $field_name ) {
            $current_value = get_field( $field_name, $context );
            $default_value = stashevsky_get_option_field_in_default_language( $field_name, $context );
            if ( stashevsky_acf_is_empty( $default_value ) ) {
                continue;
            }
            if ( stashevsky_acf_is_empty( $current_value ) || $current_value == $default_value ) {
                update_field( $field_name, $default_value, $context );
                echo "  - Copied option field from default language: $field_name ($context)\n";
            }
        }
    }
}

function stashevsky_copy_empty_post_fields_from_default( int $post_id, string $lang, array $fields ) {
    if ( ! function_exists( 'pll_default_language' ) || ! function_exists( 'pll_set_current_language' ) ) {
        return;
    }
    $default_lang = pll_default_language();
    if ( $lang === $default_lang ) {
        return;
    }

    $default_post = stashevsky_get_translated_post( $post_id, $default_lang );
    if ( ! $default_post ) {
        return;
    }

    foreach ( $fields as $field_name ) {
        $current_value = get_field( $field_name, $post_id );
        $default_value = get_field( $field_name, $default_post );
        if ( stashevsky_acf_is_empty( $default_value ) ) {
            continue;
        }
        if ( stashevsky_acf_is_empty( $current_value ) || $current_value == $default_value ) {
            update_field( $field_name, $default_value, $post_id );
            echo "  - Copied post field from default lang: $field_name ($post_id)\n";
        }
    }
}

function stashevsky_get_page_ids_by_template( string $template ): array {
    $pages = get_pages( array(
        'meta_key'   => '_wp_page_template',
        'meta_value' => $template,
        'post_status'=> 'publish',
        'number'     => 0,
    ) );
    return wp_list_pluck( $pages, 'ID' );
}

function stashevsky_seed_page_template( string $template, array $defaults, array $repeaters = array() ) {
    $page_ids = stashevsky_get_page_ids_by_template( $template );
    if ( empty( $page_ids ) ) {
        return;
    }

    $default_lang = stashevsky_get_default_language();
    $seen = array();

    foreach ( $page_ids as $page_id ) {
        $source_id = $page_id;
        if ( $default_lang && function_exists( 'pll_get_post' ) ) {
            $source_id = stashevsky_get_translated_post( $page_id, $default_lang ) ?: $page_id;
        }
        if ( isset( $seen[ $source_id ] ) ) {
            continue;
        }
        $seen[ $source_id ] = true;

        foreach ( stashevsky_get_language_codes() as $lang ) {
            stashevsky_with_language( $lang, function() use ( $lang, $template, $source_id, $defaults, $repeaters, $default_lang ) {
                $translated_id = stashevsky_get_translated_post( $source_id, $lang );
                if ( ! $translated_id ) {
                    echo "  - No translation found for template {$template} in language {$lang}\n";
                    return;
                }

                echo "\n--- Template page ID: $translated_id ($lang) ---\n";
                stashevsky_seed_acf_fields( $defaults, $translated_id );
                foreach ( $repeaters as $field_name => $value ) {
                    if ( stashevsky_acf_is_empty( get_field( $field_name, $translated_id ) ) ) {
                        update_field( $field_name, $value, $translated_id );
                        echo "  - Filled repeater: $field_name ($translated_id)\n";
                    }
                }

                if ( $default_lang && $lang !== $default_lang ) {
                    stashevsky_copy_empty_post_fields_from_default( $translated_id, $lang, array_merge( array_keys( $defaults ), array_keys( $repeaters ) ) );
                }
            } );
        }
    }
}

function stashevsky_seed_service_posts( array $defaults, array $repeaters = array() ) {
    $service_posts = get_posts( array(
        'post_type'      => 'service',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
    ) );
    if ( empty( $service_posts ) ) {
        return;
    }

    $default_lang = stashevsky_get_default_language();
    $seen = array();

    foreach ( $service_posts as $post ) {
        $source_id = $post->ID;
        if ( $default_lang && function_exists( 'pll_get_post' ) ) {
            $source_id = stashevsky_get_translated_post( $post->ID, $default_lang ) ?: $post->ID;
        }
        if ( isset( $seen[ $source_id ] ) ) {
            continue;
        }
        $seen[ $source_id ] = true;

        foreach ( stashevsky_get_language_codes() as $lang ) {
            stashevsky_with_language( $lang, function() use ( $lang, $source_id, $defaults, $repeaters, $default_lang ) {
                $translated_id = stashevsky_get_translated_post( $source_id, $lang );
                if ( ! $translated_id ) {
                    return;
                }

                echo "\n--- Service post ID: $translated_id ($lang) ---\n";
                stashevsky_seed_acf_fields( $defaults, $translated_id );
                foreach ( $repeaters as $field_name => $value ) {
                    if ( stashevsky_acf_is_empty( get_field( $field_name, $translated_id ) ) ) {
                        update_field( $field_name, $value, $translated_id );
                        echo "  - Filled repeater: $field_name ($translated_id)\n";
                    }
                }

                if ( $default_lang && $lang !== $default_lang ) {
                    stashevsky_copy_empty_post_fields_from_default( $translated_id, $lang, array_merge( array_keys( $defaults ), array_keys( $repeaters ) ) );
                }
            } );
        }
    }
}

$image_dir = get_template_directory_uri() . '/assets/img/';
$front_page_id = (int) get_option( 'page_on_front' );
if ( $front_page_id <= 0 ) {
    echo "No static front page configured. Skipping front-page content.\n";
}

$languages = stashevsky_get_language_codes();
if ( empty( $languages ) ) {
    echo "No languages detected.\n";
    echo "</pre>";
    exit;
}

echo "Detected languages: " . implode( ', ', $languages ) . "\n";

$option_defaults = array(
    'logo'                      => get_template_directory_uri() . '/assets/img/white red logo 1.svg',
    'footer_copyright_text'    => 'Все права защищены.',
    'footer_privacy_link_text' => 'Политика конфиденциальности',
    'callback_modal_title'     => 'Оставить заявку',
    'callback_modal_subtitle'  => 'Мы свяжемся с вами в ближайшее время',
    'address'                  => 'Mokotów, Ojcowska 2',
    'email'                    => 'info@remzone.pl',
    'requisites'               => 'ИНН / Regon / KRS',
    'thank_you_title'          => 'Спасибо! Ваша заявка отправлена',
    'thank_you_subtitle'       => 'Мы свяжемся с вами в ближайшее время и ответим на все вопросы',
    'thank_you_button_text'    => 'Вернуться обратно',
    'thank_you_footer_text'    => 'Все права защищены',
);

$option_repeaters = array(
    'phones'       => array( array( 'phone_number' => '+48 500 123 456' ) ),
    'addresses'    => array( array( 'address_text' => 'Mokotów, Ojcowska 2' ) ),
    'social_links' => array( array( 'icon' => get_template_directory_uri() . '/assets/img/social/facebook.svg', 'url' => 'https://facebook.com' ) ),
);

$service_defaults = array(
    'reason_title'           => 'Почему диагностика сегодня, экономит деньги завтра',
    'counters_label'         => 'преимущества',
    'counters_heading'       => '1000+ сложных случаев решены без повторных ремонтов',
    'counters_duration'      => 2,
    'advantage_heading'      => 'От проблемы к результату — на реальных примерах',
    'advantage_image_desktop' => $image_dir . 'decor/diagnostic-monitor.jpg',
    'advantage_image_mobile'  => $image_dir . 'decor/diagnostic-monitor.jpg',
    'faq_title'              => 'Остались вопросы? Ответы здесь',
    'faq_download_text'      => 'Скачать прайс-лист',
    'faq_download_file'      => '#',
    'service_diag_title'     => 'Начни ремонт с точной диагностики',
    'service_diag_subtitle'  => 'Бесплатная диагностика автомобиля за 30 минут. Выявим проблемы и сэкономим вам тысячи на ремонте',
    'service_diag_btn_text'  => 'Записаться на диагностику',
    'service_diag_image_desktop' => $image_dir . 'front-page/diagnostic-main.jpg',
    'service_diag_image_tablet'  => $image_dir . 'front-page/diagnostic-main.jpg',
);

$service_repeater_defaults = array(
    'reason_slider' => array(
        array(
            'slide_number'       => '1',
            'slide_title'        => 'Быстрая диагностика',
            'slide_text'         => 'Проверим полную систему автомобиля и найдем скрытые проблемы до ремонта.',
        ),
        array(
            'slide_number'       => '2',
            'slide_title'        => 'Прозрачная стоимость',
            'slide_text'         => 'Открыто расскажем, за что вы платите, и предложим оптимальный вариант ремонта.',
        ),
        array(
            'slide_number'       => '3',
            'slide_title'        => 'Гарантия качества',
            'slide_text'         => 'Предоставляем гарантию на выполненные работы и используемые запчасти.',
        ),
    ),
    'counters_list' => array(
        array( 'number' => '1', 'text' => 'Работаем с автомобилями любых марок' ),
        array( 'number' => '2', 'text' => 'Даем гарантию на замененные детали' ),
        array( 'number' => '3', 'text' => 'Прозрачные сметы и согласование стоимости' ),
    ),
    'faq_list' => array(
        array( 'question' => 'Как записаться на диагностику?', 'answer' => 'Оставьте заявку на сайте, и мы свяжемся с вами в ближайшее время.' ),
        array( 'question' => 'Сколько длится диагностика?', 'answer' => 'Диагностика проводится за 30 минут и не оплачивается отдельно.' ),
        array( 'question' => 'Есть ли гарантия на ремонт?', 'answer' => 'Да, мы даём гарантию до 12 месяцев на работы и запчасти.' ),
    ),
    'cards' => array(
        array(
            'title' => 'Выявляем скрытые неисправности',
            'items' => array(
                array( 'text' => 'Один и тот же симптом может указывать на несколько разных причин' ),
                array( 'text' => 'Без проверки легко устранить не то, что действительно вызывает проблему' ),
            ),
        ),
        array(
            'title' => 'Сохраняем время и деньги',
            'items' => array(
                array( 'text' => 'Точно определяем причину, чтобы не менять лишние узлы' ),
                array( 'text' => 'Выбираем только необходимые и качественные запчасти' ),
            ),
        ),
        array(
            'title' => 'Поддерживаем доверие клиента',
            'items' => array(
                array( 'text' => 'Показываем фото-отчёт каждого этапа' ),
                array( 'text' => 'Согласуем работы и стоимость до начала ремонта' ),
            ),
        ),
    ),
);

$global_diagnostic_defaults = array(
    'diagnostic_cta_title'       => 'Есть вопрос по машине?',
    'diagnostic_cta_subtitle'    => 'Проведём бесплатную диагностику и подскажем оптимальный план ремонта авто',
    'diagnostic_cta_button_text' => 'Записаться на диагностику',
    'diagnostic_cta_image'       => $image_dir . 'front-page/diagnostic-main.jpg',
    'diagnostic_cta_tooltips'    => array(
        array( 'text' => 'Без обязательств', 'x' => '70%', 'y' => '20%' ),
        array( 'text' => 'Профессионально', 'x' => '40%', 'y' => '45%' ),
    ),
);

$about_cta_defaults = array(
    'cta_title'    => 'Начните ремонт с точной диагностики',
    'cta_subtitle' => 'Компьютерная диагностика автомобиля за 30 минут. Выявим проблемы и сэкономим вам тысячи на ремонте',
    'cta_btn_text' => 'Записаться на бесплатную диагностику',
    'cta_image'    => $image_dir . 'decor/diagnostic-monitor.jpg',
);

$trust_steps_defaults = array(
    'trust_steps_title' => '5000+ автовладельцев доверили нам свой ремонт и возвращаются снова',
    'trust_steps' => array(
        array( 'title' => '1 день', 'desc' => 'средний срок типового ремонта' ),
        array( 'title' => '2 уровня', 'desc' => 'проверки качества перед выдачей авто' ),
        array( 'title' => '6 дней', 'desc' => 'в неделю' ),
        array( 'title' => '12 мес.', 'desc' => 'гарантии на работы и запчасти' ),
        array( 'title' => '17', 'desc' => 'механиков с опытом от 5+ до 25 лет' ),
    ),
);

$contact_defaults = array(
    'contact_title'       => 'Где нас найти и как до нас добраться',
    'contact_subtitle'    => 'Выберите адрес, чтобы посмотреть на карте',
    'contact_cta_title'   => 'Оставьте заявку, и мы поможем подобрать удобное время',
    'contact_cta_subtitle'=> 'Мы свяжемся с вами в ближайшее время и ответим на все вопросы',
    'contact_cta_btn_text'=> 'Отправить заявку',
    'contact_map_url'     => 'https://www.google.com/maps',
);

$contact_repeater_defaults = array(
    'contact_offices' => array(
        array( 'office_address' => 'Mokotów, Ojcowska 2' ),
    ),
    'contact_phones' => array(
        array( 'phone_number' => '+48 500 123 456' ),
    ),
);

$services_page_defaults = array(
    'services_heading'    => 'Все услуги',
    'services_filter_all' => 'Все услуги',
    'services_row_link'   => 'Подробнее',
);

$blog_page_defaults = array(
    'blog_h1' => 'Блог',
);

$thank_you_defaults = array(
    'thank_you_title'       => 'Спасибо! Ваша заявка отправлена',
    'thank_you_subtitle'    => 'Мы свяжемся с вами в ближайшее время и ответим на все вопросы',
    'thank_you_button_text' => 'Вернуться обратно',
    'thank_you_footer_text' => 'Все права защищены',
);

$about_defaults = array(
    'hero_h1'               => 'Ремонтируем автомобили быстро, качественно и с максимальной прозрачностью',
    'hero_desc'             => 'Работаем с фотоотчетами, согласуем стоимость до начала, даем гарантию до 12 месяцев',
    'hero_description'      => 'Работаем с фотоотчетами, согласуем стоимость до начала, даем гарантию до 12 месяцев',
    'hero_btn_text'         => 'Записаться на диагностику',
    'hero_bg_desktop'       => $image_dir . 'hero-bg.jpg',
    'hero_bg_tablet'        => $image_dir . 'hero-bg.jpg',
    'hero_bg_mobile'        => $image_dir . 'hero-bg.jpg',
    'about_rating_value'    => '4,8',
    'about_rating_desc'     => 'рейтинг по отзывам клиентов',
    'about_rating_btn_text' => 'ОТЗЫВЫ',
    'about_rating_image'    => $image_dir . 'decor/diagnostic-monitor.jpg',
    'about_stats_heading'   => '20+ услуг, 1 автосервис, полная ответственность',
    'about_year_practic_heading' => 'Те, кто действительно разбираются в ремонте автомобилей',
);

$about_repeater_defaults = array(
    'about_stats' => array(
        array( 'stat_value' => '20', 'stat_description' => 'лет на рынке' ),
        array( 'stat_value' => '5000+', 'stat_description' => 'автомобилей обслужено' ),
        array( 'stat_value' => '1000+', 'stat_description' => 'сложных ремонтов сделано' ),
    ),
    'about_year_practic_cards' => array(
        array( 'photo' => $image_dir . 'decor/diagnostic-car.png', 'name' => 'Иван', 'job' => 'Механик', 'experience' => '10 лет опыта' ),
        array( 'photo' => $image_dir . 'decor/diagnostic-car.png', 'name' => 'Ольга', 'job' => 'Диагност', 'experience' => '8 лет опыта' ),
        array( 'photo' => $image_dir . 'decor/diagnostic-car.png', 'name' => 'Алексей', 'job' => 'Мастер', 'experience' => '12 лет опыта' ),
    ),
    'about_year_practic_gaps' => array(
        array( 'position' => 2, 'desktop' => 1, 'tablet' => 1, 'mobile' => 0 ),
        array( 'position' => 4, 'desktop' => 1, 'tablet' => 0, 'mobile' => 0 ),
    ),
);

$service_post_defaults = array(
    'price_list_title' => 'Стоимость диагностики',
);

$service_post_repeater_defaults = array(
    'price_list' => array(
        array( 'item_title' => 'Диагностика двигателя', 'item_price' => 'от 100 zł' ),
        array( 'item_title' => 'Диагностика электроники', 'item_price' => 'от 150 zł' ),
    ),
);

$front_defaults = array(
    'hero_heading'                 => '5000+ автомобилей обслужены там, где заботятся не только о машине, но и о клиенте',
    'hero_description'             => 'Фото каждого этапа, согласование работ до начала, цена не меняется без вашего подтверждения, гарантия до 12 месяцев',
    'hero_primary_label'           => 'Записаться на диагностику',
    'hero_primary_note'            => '(бесплатно)',
    'hero_secondary_label'         => 'Оставить заявку',
    'hero_about_label'             => 'о компании',
    'hero_partner_note'            => 'Полное сервисное сопровождение и поддержка на всём сроке ремонта',
    'partner_heading'              => 'официальный партнер',
    'year_practic_heading'         => '10+ лет практики в ремонте двигателей и сложных узлов',
    'year_practic_subtitle'        => 'Берёмся за то, чего другие боятся',
    'quiz_subtitle'                => 'получите бесплатную диагностику!',
    'quiz_title'                   => 'Разберём ситуацию с автомобилем за 2 минуты',
    'quiz_description'             => 'Ответьте на несколько вопросов, и мы подскажем, с чем может быть связана проблема и какие действия предпринять в вашем случае',
    'quiz_benefits_text'           => 'Получите бесплатную 30-минутную компьютерную диагностику вашего автомобиля в сервисе',
    'quiz_button_text'             => 'Ответить на вопросы',
    'final_title'                  => 'Мы уже можем предположить возможную причину и подходящий формат диагностики',
    'final_description'            => 'Чтобы точно определить проблему и предложить решение, специалисту нужно задать вам 2-3 уточняющих вопроса',
    'name_placeholder'             => 'Имя',
    'phone_placeholder'            => 'Телефон',
    'submit_btn_text'              => 'Получить консультацию',
    'consent_text'                 => 'Я соглашаюсь с',
    'privacy_link_text'            => 'Политикой конфиденциальности',
    'privacy_link_url'             => '#',
    'quiz_next_button_text'        => 'Продолжить',
    'quiz_prev_button_text'        => 'Назад',
    'final_note'                   => 'Диагностика бесплатна независимо от вашего решения о дальнейшем ремонте',
    'diagnostic_title'             => 'Разберёмся с проблемой по фото и бесплатно проверим авто',
    'diagnostic_subtitle'          => 'Вы можете отправить фото или видео неисправности',
    'diagnostic_description'       => 'Мы подскажем возможную причину, сориентируем по объёму работ и закрепим за вами бесплатную диагностику за 30 минут',
    'diagnostic_button_text'       => 'Получить оценку по фото',
    'diagnostic_upload_text'       => 'Загрузить фото или видео',
    'diagnostic_upload_hint'       => 'Если есть фото, видео или ошибка на приборной панели — приложите, это ускорит оценку',
    'problem_form_title'           => 'Есть ощущение, что с машиной что-то не так?',
    'problem_form_subtitle'        => 'Проверим автомобиль, объясним причину проблемы и подскажем оптимальный вариант решения',
    'problem_form_note'            => 'Диагностика бесплатная, даже если вы решите ничего не делать',
    'problem_form_button_text'     => 'Записаться, чтобы посмотреть',
    'problem_form_upload_text'     => 'Загрузить фото или видео',
    'problem_form_upload_hint'     => 'Если есть фото, видео или ошибка на приборной панели — приложите, это ускорит оценку',
    'reviews_title'                => '1300+ клиентов выбрали Remzone как свой постоянный автосервис',
    'faq_title'                    => 'Остались вопросы? Ответы здесь',
    'certificates_label'           => '[ сертификаты ]',
    'certificates_title'           => '90% повторных обращений — автосервис с репутацией, а не обещаниями',
    'advantage_heading'            => 'Сохранили деньги на авторемонте 5000+ автовладельцам',
);

$front_repeater_defaults = array(
    'hero_bg_desktop'     => get_template_directory_uri() . '/assets/img/hero-bg.jpg',
    'hero_bg_tablet'      => get_template_directory_uri() . '/assets/img/hero-bg.jpg',
    'hero_bg_laptop'      => get_template_directory_uri() . '/assets/img/hero-bg.jpg',
    'hero_bg_mobile'      => get_template_directory_uri() . '/assets/img/hero-bg.jpg',
    'advantage_image_desktop' => array( 'url' => get_template_directory_uri() . '/assets/img/decor/diagnostic-monitor.jpg', 'alt' => 'Advantage', 'id' => 0 ),
    'advantage_image_mobile'  => array( 'url' => get_template_directory_uri() . '/assets/img/decor/diagnostic-monitor.jpg', 'alt' => 'Advantage', 'id' => 0 ),
    'adv_cards'              => array(
        array(
            'title' => 'Ремонт с индивидуальным подходом',
            'image' => array( 'url' => get_template_directory_uri() . '/assets/img/decor/diagnostic-monitor.jpg', 'alt' => 'Подход', 'id' => 0 ),
            'items' => array(
                array( 'text' => 'Фото каждого этапа ремонта' ),
                array( 'text' => 'Согласование стоимости до начала работ' ),
            ),
        ),
        array(
            'title' => 'Прозрачная работа',
            'image' => array( 'url' => get_template_directory_uri() . '/assets/img/decor/diagnostic-monitor.jpg', 'alt' => 'Прозрачность', 'id' => 0 ),
            'items' => array(
                array( 'text' => 'Отчёт по технике и запчастям' ),
                array( 'text' => 'Гарантия на все работы' ),
            ),
        ),
    ),
    'quiz_background_image' => get_template_directory_uri() . '/assets/img/decor/quize-bg.svg',
    'diagnostic_image'      => get_template_directory_uri() . '/assets/img/decor/diagnostic-car.png',
    'diagnostic_tooltips'   => array(
        array( 'text' => 'Без обязательств', 'x' => '70%', 'y' => '20%' ),
        array( 'text' => 'Профессионально', 'x' => '40%', 'y' => '45%' ),
    ),
    'big_slider_slides'   => array(
        array(
            'slide_image'       => get_template_directory_uri() . '/assets/img/front-page/hero-bg.jpg',
            'slide_heading'     => 'Ремонтируем сложные случаи, от которых отказываются другие',
            'slide_description' => 'Кофе, прохладительные напитки, печенье, диваны, большой экран и PlayStation 5 — можно с удовольствием подождать окончания работ',
        ),
    ),
    'certificates_list'   => array(
        array( 'number' => '/ 01', 'type' => 'Сертификат', 'number_id' => '№24PS947578393', 'file_info' => '.PDF 2KB', 'logo' => get_template_directory_uri() . '/assets/img/decor/rz-logo-fake.svg', 'file' => '#' ),
        array( 'number' => '/ 02', 'type' => 'Награда', 'number_id' => '№24PS947578393', 'file_info' => '.PDF 2KB', 'logo' => get_template_directory_uri() . '/assets/img/decor/rz-logo-fake.svg', 'file' => '#' ),
        array( 'number' => '/ 03', 'type' => 'Сертификат', 'number_id' => '№24PS947578393', 'file_info' => '.PDF 2KB', 'logo' => get_template_directory_uri() . '/assets/img/decor/rz-logo-fake.svg', 'file' => '#' ),
        array( 'number' => '/ 04', 'type' => 'Награда', 'number_id' => '№24PS947578393', 'file_info' => '.PDF 2KB', 'logo' => get_template_directory_uri() . '/assets/img/decor/rz-logo-fake.svg', 'file' => '#' ),
    ),
    'cards'              => array(
        array(
            'title' => 'Выявляем скрытые неисправности',
            'items' => array(
                array( 'text' => 'Один и тот же симптом может указывать на несколько разных причин' ),
                array( 'text' => 'Без проверки легко устранить не то, что действительно вызывает проблему' ),
            ),
        ),
        array(
            'title' => 'Сохраняем время и деньги',
            'items' => array(
                array( 'text' => 'Точно определяем причину, чтобы не менять лишние узлы' ),
                array( 'text' => 'Выбираем только необходимые и качественные запчасти' ),
            ),
        ),
        array(
            'title' => 'Поддерживаем доверие клиента',
            'items' => array(
                array( 'text' => 'Показываем фото-отчёт каждого этапа' ),
                array( 'text' => 'Согласуем работы и стоимость до начала ремонта' ),
            ),
        ),
    ),
    'reviews_list'       => array(
        array( 'review_image' => get_template_directory_uri() . '/assets/img/decor/quize-bg.svg' ),
        array( 'review_image' => get_template_directory_uri() . '/assets/img/decor/quize-bg.svg' ),
        array( 'review_image' => get_template_directory_uri() . '/assets/img/decor/quize-bg.svg' ),
        array( 'review_image' => get_template_directory_uri() . '/assets/img/decor/quize-bg.svg' ),
    ),
    'faq_list'           => array(
        array( 'question' => 'Как записаться на диагностику?', 'answer' => 'Оставьте заявку на сайте, и мы свяжемся с вами в ближайшее время.' ),
        array( 'question' => 'Сколько длится диагностика?', 'answer' => 'Диагностика проводится за 30 минут и не оплачивается отдельно.' ),
        array( 'question' => 'Есть ли гарантия на ремонт?', 'answer' => 'Да, мы даём гарантию до 12 месяцев на работы и запчасти.' ),
    ),
    'problem_form_bullets' => array(
        array( 'text' => 'Без навязывания услуг' ),
        array( 'text' => 'Без обязательств' ),
        array( 'text' => 'Ответим быстро' ),
    ),
    'counters_list'     => array(
        array( 'number' => '1', 'text' => 'Работаем с автомобилями любых марок' ),
        array( 'number' => '2', 'text' => 'Даем гарантию на замененные детали' ),
        array( 'number' => '3', 'text' => 'Прозрачные сметы и согласование стоимости' ),
    ),
    'quiz_questions'    => array(
        array(
            'question_text' => 'Что вас больше всего беспокоит в автомобиле?',
            'selection_type' => 'radio',
            'options' => array(
                array( 'option_text' => 'Проблемы с двигателем', 'is_default' => 1 ),
                array( 'option_text' => 'Подвеска и тормоза', 'is_default' => 0 ),
                array( 'option_text' => 'Электрика и системы', 'is_default' => 0 ),
            ),
        ),
        array(
            'question_text' => 'У вас есть фото или видео неисправности?',
            'selection_type' => 'radio',
            'options' => array(
                array( 'option_text' => 'Да, есть фото', 'is_default' => 1 ),
                array( 'option_text' => 'Нет, опишу проблему', 'is_default' => 0 ),
            ),
        ),
    ),
    'final_bullets'     => array(
        array( 'bullet_text' => 'Диагностика проводится быстро и бесплатно' ),
        array( 'bullet_text' => 'Оценка ремонта до начала работ' ),
        array( 'bullet_text' => 'Консультация по стоимости и срокам' ),
    ),
    'year_practic_cards' => array(
        array( 'avatar' => '', 'title' => 'Опытные механики', 'text' => 'Команда из профессионалов с опытом до 25 лет' ),
        array( 'avatar' => '', 'title' => 'Сложные ремонты', 'text' => 'Выполняем ремонт двигателей и узлов любой сложности' ),
        array( 'avatar' => '', 'title' => 'Гарантия качества', 'text' => 'Проверка на каждом этапе и гарантия на работы' ),
        array( 'avatar' => '', 'title' => 'Современное оборудование', 'text' => 'Используем современные диагностические стенды и инструменты' ),
    ),
    'year_practic_gaps' => array(
        array( 'position' => 2, 'desktop' => 1, 'tablet' => 1, 'mobile' => 0 ),
        array( 'position' => 4, 'desktop' => 1, 'tablet' => 0, 'mobile' => 0 ),
    ),
);

foreach ( $languages as $lang ) {
    stashevsky_with_language( $lang, function() use ( $lang, $option_defaults, $option_repeaters, $service_defaults, $service_repeater_defaults, $global_diagnostic_defaults, $about_cta_defaults, $trust_steps_defaults, $front_defaults, $front_repeater_defaults, $front_page_id ) {
        echo "\n--- Language: $lang ---\n";

        stashevsky_seed_acf_fields( $option_defaults, 'option' );
        stashevsky_seed_acf_fields( $option_defaults, 'options' );
        foreach ( array( 'option', 'options' ) as $context ) {
            foreach ( $option_repeaters as $field_name => $value ) {
                if ( stashevsky_acf_is_empty( get_field( $field_name, $context ) ) ) {
                    update_field( $field_name, $value, $context );
                    echo "  - Filled repeater: $field_name ($context)\n";
                }
            }
        }

        foreach ( array( 'option', 'options' ) as $context ) {
            if ( stashevsky_acf_is_empty( get_field( 'footer_privacy_link_url', $context ) ) ) {
                update_field( 'footer_privacy_link_url', get_privacy_policy_url() ?: '#', $context );
                echo "  - Filled field: footer_privacy_link_url ($context)\n";
            }
        }

        stashevsky_seed_acf_fields( $service_defaults, 'option' );
        stashevsky_seed_acf_fields( $service_defaults, 'options' );
        foreach ( array( 'option', 'options' ) as $context ) {
            foreach ( $service_repeater_defaults as $field_name => $value ) {
                if ( stashevsky_acf_is_empty( get_field( $field_name, $context ) ) ) {
                    update_field( $field_name, $value, $context );
                    echo "  - Filled repeater: $field_name ($context)\n";
                }
            }
        }

        stashevsky_seed_acf_fields( $global_diagnostic_defaults, 'option' );
        stashevsky_seed_acf_fields( $global_diagnostic_defaults, 'options' );
        stashevsky_seed_acf_fields( $about_cta_defaults, 'option' );
        stashevsky_seed_acf_fields( $about_cta_defaults, 'options' );
        stashevsky_seed_acf_fields( $trust_steps_defaults, 'option' );
        stashevsky_seed_acf_fields( $trust_steps_defaults, 'options' );

        $copy_fields = array_merge(
            array_keys( $option_defaults ),
            array_keys( $option_repeaters ),
            array_keys( $service_defaults ),
            array_keys( $service_repeater_defaults ),
            array_keys( $global_diagnostic_defaults ),
            array_keys( $about_cta_defaults ),
            array_keys( $trust_steps_defaults )
        );
        stashevsky_copy_empty_option_fields_from_default( $copy_fields );
    } );
}

// Seed key page templates and service posts across languages.
stashevsky_seed_page_template( 'templates/template-contact.php', $contact_defaults, $contact_repeater_defaults );
stashevsky_seed_page_template( 'templates/template-services.php', $services_page_defaults );
stashevsky_seed_page_template( 'templates/template-about.php', $about_defaults, $about_repeater_defaults );
stashevsky_seed_page_template( 'templates/template-blog.php', $blog_page_defaults );
stashevsky_seed_page_template( 'templates/template-thank-you.php', $thank_you_defaults );
stashevsky_seed_service_posts( $service_post_defaults, $service_post_repeater_defaults );

if ( $front_page_id > 0 ) {
    foreach ( $languages as $lang ) {
        stashevsky_with_language( $lang, function() use ( $front_page_id, $front_defaults, $front_repeater_defaults, $lang ) {
            $translated_id = stashevsky_get_translated_post( $front_page_id, $lang );
            if ( ! $translated_id ) {
                echo "  - No front-page translation found for language $lang\n";
                return;
            }
            echo "\n--- Front page ID: $translated_id ($lang) ---\n";

            stashevsky_seed_acf_fields( $front_defaults, $translated_id );

            foreach ( $front_repeater_defaults as $field_name => $value ) {
                if ( stashevsky_acf_is_empty( get_field( $field_name, $translated_id ) ) ) {
                    update_field( $field_name, $value, $translated_id );
                    echo "  - Filled repeater: $field_name ($translated_id)\n";
                }
            }

            if ( stashevsky_acf_is_empty( get_field( 'reviews_title', $translated_id ) ) ) {
                update_field( 'reviews_title', $front_defaults['reviews_title'], $translated_id );
                echo "  - Filled field: reviews_title ($translated_id)\n";
            }

            $copy_fields = array_merge( array_keys( $front_defaults ), array_keys( $front_repeater_defaults ) );
            stashevsky_copy_empty_post_fields_from_default( $translated_id, $lang, $copy_fields );
        } );
    }
}

echo "\nSeed complete.\n";

echo "\n--- Empty field report ---\n";
$option_text_fields = array_merge( array_keys( $option_defaults ), array( 'footer_privacy_link_url' ) );
$option_repeater_fields = array_keys( $option_repeaters );
$diagnostic_fields = array_keys( $global_diagnostic_defaults );
$about_fields = array_keys( $about_cta_defaults );
$trust_fields = array_keys( $trust_steps_defaults );
$front_text_fields = array_keys( $front_defaults );
$front_repeater_fields = array_keys( $front_repeater_defaults );

stashevsky_report_empty_fields( $option_text_fields, 'option', 'option text' );
stashevsky_report_empty_fields( $option_repeater_fields, 'option', 'option repeater' );
stashevsky_report_empty_fields( $diagnostic_fields, 'option', 'diagnostic option' );
stashevsky_report_empty_fields( $about_fields, 'option', 'about CTA option' );
stashevsky_report_empty_fields( $trust_fields, 'option', 'trust steps option' );

foreach ( $languages as $lang ) {
    stashevsky_with_language( $lang, function() use ( $front_page_id, $front_text_fields, $front_repeater_fields, $lang ) {
        $translated_id = stashevsky_get_translated_post( $front_page_id, $lang );
        if ( ! $translated_id ) {
            echo "  - No front page translation for language $lang\n";
            return;
        }
        echo "\n  Front page $lang (ID: $translated_id):\n";
        stashevsky_report_empty_fields( $front_text_fields, $translated_id, 'front page text' );
        stashevsky_report_empty_fields( $front_repeater_fields, $translated_id, 'front page repeater' );
    } );
}

echo "</pre>";
