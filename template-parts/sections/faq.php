<?php

/**
 * FAQ Section Template Part
 * 
 * Includes FAQ structured data (Schema.org)
 */

$front_page_id = get_option('page_on_front');
$faq_title = get_field('faq_title', $front_page_id) ?: 'Остались вопросы? Ответы здесь';
$faq_list = get_field('faq_list', $front_page_id);
if (! is_iterable($faq_list)) {
    $faq_list = [];
}

// Filter FAQ items by current page language
// Get current language from multiple sources for reliability
$current_lang = '';
if (function_exists('pll_current_language')) {
    $current_lang = pll_current_language();
} elseif (function_exists('get_bloginfo')) {
    $locale = get_bloginfo('language');
    $lang_map = [
        'pl-PL' => 'pl',
        'pl' => 'pl',
        'ru-RU' => 'ru',
        'ru' => 'ru',
        'uk' => 'uk',
        'uk-UA' => 'uk',
        'en-US' => 'en',
        'en-GB' => 'en',
        'en' => 'en',
    ];
    $current_lang = $lang_map[$locale] ?? '';
}

if ($current_lang && !empty($faq_list)) {
    $filtered_list = [];
    
    foreach ($faq_list as $item) {
        $question = $item['question'] ?? '';
        if (empty($question)) continue;
        
        // Detect question language by character analysis
        $has_cyrillic = preg_match('/[а-яА-ЯёЁ]/u', $question);
        $has_latin = preg_match('/[a-zA-Z]/u', $question);
        $has_ukrainian_specific = preg_match('/[їєіґЇЄІҐ]/u', $question);
        $has_polish_specific = preg_match('/[ąćęłńóśźżĄĆĘŁŃÓŚŹŻ]/u', $question);
        
        $question_lang = '';
        
        // Determine question language
        if ($has_ukrainian_specific) {
            $question_lang = 'uk';
        } elseif ($has_polish_specific) {
            $question_lang = 'pl';
        } elseif ($has_cyrillic) {
            // Could be ru or uk - check for Ukrainian chars more carefully
            $question_lang = 'uk'; // Ukrainian uses more Cyrillic chars
        } elseif ($has_latin) {
            $question_lang = 'pl'; // Polish/Latin
        }
        
        // Include question if it matches current page language
        $include = false;
        switch ($current_lang) {
            case 'pl':
                $include = ($question_lang === 'pl' || $has_latin);
                break;
            case 'uk':
            case 'ua':
                $include = ($question_lang === 'uk' || $has_cyrillic);
                break;
            case 'ru':
                $include = ($has_cyrillic && !$has_ukrainian_specific);
                break;
            case 'en':
                $include = ($has_latin && !$has_polish_specific && !$has_cyrillic);
                break;
            default:
                $include = true;
        }
        
        if ($include) {
            $filtered_list[] = $item;
        }
    }
    
    $faq_list = $filtered_list;
}
$img_dir = get_template_directory_uri() . '/assets/img/png/finished.png';
if (!$faq_list) return;

// Prepare Schema.org data
$schema_items = [];
foreach ($faq_list as $item) {
    if (!empty($item['question']) && !empty($item['answer'])) {
        $schema_items[] = [
            "@type" => "Question",
            "name" => esc_html($item['question']),
            "acceptedAnswer" => [
                "@type" => "Answer",
                "text" => wp_kses_post($item['answer'])
            ]
        ];
    }
}
?>

<section id="faq" class="faq bg-darkblue py-15 md:py-20 xl:py-[120px] relative overflow-hidden">
    <!-- Optional Decor could be added here later as mentioned by user -->
    <div class="container mx-auto px-4 md:px-0 relative z-10">
        <h2 class="h2 text-white mb-10 md:mb-15 md:mx-0 xl:whitespace-pre-line">
            <!-- <?= esc_html($faq_title) ?> -->
        </h2>

        <div class="faq-accordion flex flex-col gap-4 md:gap-5 f-full">
            <?php foreach ($faq_list as $index => $item) :
                $question = $item['question'];
                $answer = $item['answer'];
                if (!$question || !$answer) continue;
            ?>
                <div class="faq-item group bg-blue mb-0.5 last:mb-0 transition-colors duration-300" data-aos="fade-up" data-aos-delay="<?= $index * 50 ?>">
                    <button class="faq-trigger w-full flex items-center justify-between py-5 px-6 md:py-8 md:px-10 text-left cursor-pointer" aria-expanded="false">
                        <span class="faq-question h4 text-white pr-8">
                            <?= esc_html($question) ?>
                        </span>
                        <div class="faq-icon-wrapper flex-shrink-0 relative w-6 h-6 md:w-8 md:h-8 flex items-center justify-center">
                            <span class="faq-plus-h absolute w-full h-0.5 bg-red transition-transform duration-300"></span>
                            <span class="faq-plus-v absolute h-full w-0.5 bg-red transition-transform duration-300"></span>
                        </div>
                    </button>

                    <div class="faq-content overflow-hidden max-h-0 transition-all duration-500 ease-in-out">
                        <div class="faq-answer-inner px-6 pb-6 md:px-10 md:pb-10 text-white/80 text-sm md:text-base xl:text-lg leading-relaxed">
                            <?= wp_kses_post($answer) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <img src="<?= esc_url($img_dir) ?>" alt="Finished" class="absolute bottom-0 right-1/2 w-auto translate-x-1/2 pointer-events-none">
</section>