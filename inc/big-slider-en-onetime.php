<?php
/**
 * ONE-TIME: Добавить Big Slider слайды на английскую версию
 * 
 * Запустить ОДИН раз через URL: site.com/?run_big_slider_en=1
 * После запуска удалить этот файл или закомментировать подключение
 */

// Защита от случайного запуска
if (! isset($_GET['run_big_slider_en']) || $_GET['run_big_slider_en'] !== '1') {
    return;
}

add_action('init', function() {
    // Находим английскую главную страницу
    $ru_homepage_id = get_option('page_on_front');
    $en_homepage_id = pll_get_post($ru_homepage_id, 'en');
    
    if (!$en_homepage_id) {
        wp_die('English homepage not found. Check Polylang translations.');
    }
    
    echo '<pre>';
    echo 'RU homepage ID: ' . $ru_homepage_id . "\n";
    echo 'EN homepage ID: ' . $en_homepage_id . "\n\n";
    
    // Массив URL изображений
    $image_urls = array(
        'https://rem.fastup.by/wp-content/uploads/2026/03/Rectangle-24.png',
        'https://rem.fastup.by/wp-content/uploads/2026/03/Rectangle-24-1.png',
        'https://rem.fastup.by/wp-content/uploads/2026/03/Rectangle-24-2.png',
        'https://rem.fastup.by/wp-content/uploads/2026/03/Rectangle-24-3.png',
    );
    
    // Получаем attachment IDs
    $image_ids = array();
    
    foreach ($image_urls as $i => $url) {
        $filename = basename(parse_url($url, PHP_URL_PATH));
        echo 'Image ' . ($i + 1) . ': ' . $filename . "\n";
        
        // Ищем существующее вложение
        $attachment_id = attachment_url_to_postid($url);
        
        if ($attachment_id) {
            echo '  -> Found: ID ' . $attachment_id . "\n";
            $image_ids[] = $attachment_id;
        } else {
            // Скачиваем
            echo '  -> Downloading... ';
            $response = wp_remote_get($url);
            if (is_wp_error($response)) {
                echo "ERROR: " . $response->get_error_message() . "\n";
                continue;
            }
            
            $body = wp_remote_retrieve_body($response);
            $filetype = wp_check_filetype($filename);
            
            $upload = wp_upload_bits($filename, null, $body);
            if ($upload['error']) {
                echo "ERROR: " . $upload['error'] . "\n";
                continue;
            }
            
            // Создаём вложение
            $attachment = array(
                'post_title'     => $filename,
                'post_content'   => '',
                'post_status'    => 'inherit',
                'post_mime_type' => $filetype['type'],
            );
            
            $attachment_id = wp_insert_attachment($attachment, $upload['file']);
            
            if (! is_wp_error($attachment_id)) {
                wp_generate_attachment_metadata($attachment_id, $upload['file']);
                echo 'Created: ID ' . $attachment_id . "\n";
                $image_ids[] = $attachment_id;
            } else {
                echo "ERROR: " . $attachment_id->get_error_message() . "\n";
            }
        }
    }
    
    echo "\n";
    
    if (count($image_ids) < 4) {
        echo 'ERROR: Only ' . count($image_ids) . ' images available. Need 4.' . "\n";
        exit;
    }
    
    // Очищаем существующие слайды
    delete_post_meta($en_homepage_id, 'big_slider_slides');
    delete_post_meta($en_homepage_id, '_big_slider_slides');
    echo "Cleared existing slides\n\n";
    
    // Добавляем 4 слайда
    $slides_data = array(
        array(
            'slide_image'       => $image_ids[0],
            'slide_heading'     => 'Comfortable Waiting Area',
            'slide_description' => 'Coffee, refreshments, cookies, sofas, a large screen, and PlayStation 5 — you can happily wait for the work to finish',
        ),
        array(
            'slide_image'       => $image_ids[1],
            'slide_heading'     => 'Vehicle Diagnostics Are Always Free',
            'slide_description' => 'Even if you decide not to continue with repairs',
        ),
        array(
            'slide_image'       => $image_ids[2],
            'slide_heading'     => 'We Photograph All Work Performed',
            'slide_description' => 'You can see exactly what was done and why',
        ),
        array(
            'slide_image'       => $image_ids[3],
            'slide_heading'     => 'We Speak PL / RU / UA / EN',
            'slide_description' => 'You can explain the problem however is most comfortable for you. English-speaking managers are available',
        ),
    );
    
    foreach ($slides_data as $i => $slide) {
        add_row('big_slider_slides', $slide, $en_homepage_id);
        echo 'Added slide ' . ($i + 1) . ': ' . $slide['slide_heading'] . "\n";
    }
    
    // Проверяем
    $verify = get_field('big_slider_slides', $en_homepage_id);
    $count = is_array($verify) ? count($verify) : 0;
    
    echo "\nTotal slides: " . $count . "\n";
    
    if ($count === 4) {
        echo "\nSUCCESS! NOW DELETE THIS FILE!\n";
    } else {
        echo "\nWARNING: Expected 4 slides, got " . $count . "\n";
    }
    
    echo '</pre>';
    exit;
});
