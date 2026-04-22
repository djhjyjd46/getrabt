<?php

$img_dir = get_template_directory_uri() . '/assets/img/';

// Section Fields
$quiz_subtitle      = get_field('quiz_subtitle') ?: 'получите бесплатную диагностику!';
$quiz_title         = get_field('quiz_title') ?: 'Разберём ситуацию с автомобилем за 2 минуты';
$quiz_description   = get_field('quiz_description') ?: 'Ответьте на несколько вопросов, и мы подскажем, с чем может быть связана проблема и какие действия предпринять в вашем случае';
$quiz_benefits_text = get_field('quiz_benefits_text') ?: 'Получите бесплатную 30-минутную компьютерную диагностику вашего автомобиля в сервисе';
$quiz_button_text   = get_field('quiz_button_text') ?: 'Ответить на вопросы';
$quiz_background    = get_field('quiz_background_image');

// Questions
$quiz_questions = get_field('quiz_questions');
if (! is_iterable($quiz_questions)) {
    $quiz_questions = [];
}

// Final Step Fields
$final_title        = get_field('final_title') ?: 'Мы уже можем предположить возможную причину и подходящий формат диагностики';
$final_description  = get_field('final_description') ?: 'Чтобы точно определить проблему и предложить решение, специалисту нужно задать вам 2-3 уточняющих вопроса';
$final_bullets      = get_field('final_bullets') ?: [];
$final_note         = get_field('final_note') ?: 'Диагностика бесплатна независимо от вашего решения о дальнейшем ремонте';
$name_placeholder   = get_field('name_placeholder') ?: 'Имя';
$phone_placeholder  = get_field('phone_placeholder') ?: 'Телефон';
$submit_btn_text    = get_field('submit_btn_text') ?: 'Получить консультацию';
$consent_text       = get_field('consent_text','option') ?: 'Я соглашаюсь с';
$privacy_link_text  = get_field('privacy_link_text','option') ?: 'Политикой конфиденциальности';
$privacy_link_url   = get_field('privacy_link_url','option') ?: '#';
$quiz_next_label     = get_field('quiz_next_button_text') ?: 'Продолжить';
$quiz_prev_label     = get_field('quiz_prev_button_text') ?: 'Назад';

$total_steps = count($quiz_questions) + 1; // +1 for the final form
?>
<section class="quize flex flex-col overflow-hidden relative">
    <div class="text-center grid grid-cols-1 lg:grid-cols-2 lg:text-left py-15 px-4 md:px-5 lg:px-[60px] xl:px-[120px] xl:py-[120px] relative z-10">
        <div class="content flex flex-col items-center lg:items-start lg:order-2">
            <span class="block lg:hidden text-lg md:text-xl xl:text-2xl font-medium uppercase mb-7 md:mb-8 ">
                <?= esc_html($quiz_subtitle) ?>
            </span>
            <h2 class="mb-6 xl:mb-10 text-center lg:text-left"><?= esc_html($quiz_title) ?></h2>
            <p class="h4 mb-5 text-center lg:text-left xl:max-w-[589px]"><?= esc_html($quiz_description) ?></p>
            <p class="mb-8 md:mb-10 xl:mb-12 text-center lg:text-left xl:max-w-[589px]"><?= esc_html($quiz_benefits_text) ?></p>
            <button class="btn js-open-quiz md:w-[235px] xl:w-[279px]"><?= esc_html($quiz_button_text) ?></button>
        </div>
        <div class="anim lg:order-1 flex flex-col items-center lg:items-start">
            <span class="hidden lg:block text-lg md:text-xl xl:text-2xl font-medium uppercase mb-7 md:mb-8 ">
                <?= esc_html($quiz_subtitle) ?>
            </span>
            <div class="anim-items">
                <img src="<?= $img_dir ?>decor/quize.png" alt="колесо автомобиля" class="js-quiz-wheel">
                <img src="<?= $img_dir ?>decor/quize.png" alt="колесо автомобиля" class="js-quiz-wheel">
                <img src="<?= $img_dir ?>decor/quize.png" alt="колесо автомобиля" class="js-quiz-wheel">
            </div>
        </div>
    </div>
    <div class="img relative overflow-hidden">
        <img class="w-full aspect-video object-fill object-center xl:max-h-[950px] lg:max-h-[768px] md:max-h-[360px] max-h-[260px]" src="<?= esc_url($quiz_background ?: $img_dir . 'decor/quize-bg.svg') ?>" alt="фон">
        <div class="quiz-modal  absolute  inset-0 z-10 hidden" id="quiz-modal">
            <div class="quiz-overlay absolute inset-0 bg-transparent js-close-quiz"></div>
    
            <div class="quiz-container absolute top-0 left-1/2 z-10 transform -translate-x-1/2 bg-white w-full max-w-[90vw] md:max-w-[620px] p-6 md:p-10">
                <!-- Progress Bar Segments -->
                <div class="quiz-progress-segments flex gap-3 mb-8 h-[3px] w-full">
                    <?php for ($i = 1; $i <= $total_steps; $i++) : ?>
                        <div class="flex-1 bg-[#EDEDED] js-quiz-segment <?= $i === 1 ? 'active' : '' ?>"
                            data-step="<?= $i ?>"></div>
                    <?php endfor; ?>
                </div>
    
                <form id="quiz-form" action="" method="POST">
    
                    <?php foreach ($quiz_questions as $q_index => $question) :
                        $type = ! empty($question['selection_type']) ? $question['selection_type'] : 'radio';
                        $input_name = 'question_' . ($q_index + 1) . ($type === 'checkbox' ? '[]' : '');
                    ?>
                        <div class="quiz-step <?= $q_index === 0 ? 'active' : 'hidden' ?>"
                            data-step="<?= $q_index + 1 ?>">
                            <h3 class="h4 mb-5 text-center lg:text-left">
                                <?= esc_html($question['question_text']) ?>
                            </h3>
      <input type="hidden" name="action" value="mail_to">

                            <div class="flex flex-col gap-3">
                                <?php if (! empty($question['options'])) :
                                    foreach ($question['options'] as $o_index => $option) :
                                        $is_checked = ! empty($option['is_default']);
                                ?>
                                        <label class="quiz-option flex items-start gap-4 cursor-pointer group">
                                            <input type="<?= esc_attr($type) ?>" name="<?= esc_attr($input_name) ?>"
                                                value="<?= esc_attr($option['option_text']) ?>"
                                                <?= $is_checked ? 'checked' : '' ?>>
                                            <span class="p"><?= esc_html($option['option_text']) ?></span>
                                        </label>
                                <?php endforeach;
                                endif; ?>
                            </div>
    
                            <div class="mt-12 flex items-center gap-6">
                                <button type="button"
                                    class="text-red uppercase font-bold text-sm tracking-wider js-quiz-next">
                                    <?= esc_html($quiz_next_label) ?>
                                </button>
                                <?php if ($q_index > 0) : ?>
                                    <button type="button"
                                        class="text-[#8A8A8A] uppercase font-bold text-sm tracking-wider js-quiz-prev">
                                        <?= esc_html($quiz_prev_label) ?>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
    
                    <!-- Form Step -->
                    <div class="quiz-step hidden" data-step="<?= $total_steps ?>">
                        <h3 class="h4 mb-5 text-center lg:text-left"><?= esc_html($final_title) ?></h3>
                        <p class="p mb-5 text-center lg:text-left"><?= esc_html($final_description) ?></p>
    
                        <?php if (! empty($final_bullets)) : ?>
                            <ul class="flex flex-col gap-3 mb-10">
                                <?php foreach ($final_bullets as $bullet) : ?>
                                    <li class="flex items-start gap-3">
                                        <span class="text-red aspect-square w-2"></span>
                                        <span class="p"><?= esc_html($bullet['bullet_text']) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
    
                        <div class="flex flex-col gap-5">
                            <input type="text" name="name" placeholder="<?= esc_attr($name_placeholder) ?>" required
                                class="w-full h-14 md:h-16 px-6 bg-[#F7F7F7] border-none outline-none focus:ring-1 focus:ring-red text-base">
                            <input type="tel" name="phone" placeholder="<?= esc_attr($phone_placeholder) ?>" required
                                class="w-full h-14 md:h-16 px-6 bg-[#F7F7F7] border-none outline-none focus:ring-1 focus:ring-red text-base js-mask-phone">
                            <button type="submit"
                                class="btn btn-dark-red mt-2 py-4 h-auto md:h-20 text-lg"><?= esc_html($submit_btn_text) ?></button>
    
                            <label class="flex items-center gap-3 mt-4 cursor-pointer">
                                <input type="checkbox" required checked>
                                <span class="text-sm lg:text-base">
                                    <?= esc_html($consent_text) ?>
                                    <a href="<?= esc_url($privacy_link_url) ?>"
                                        class="text-red underline"><?= esc_html($privacy_link_text) ?></a>
                                </span>
                            </label>
    
                            <p class="text-sm text-[#8A8A8A] mt-4"><?= esc_html($final_note) ?></p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</section>