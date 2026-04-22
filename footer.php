<footer class="bg-darkblue text-white pt-15 md:pt-16 lg:pt-[100px] xl:pt-[120px] pb-5 mt-auto shrink-0 relative z-20 overflow-hidden xl:h-[768px] lg:h-[705px] md:h-[890px] h-[1072px]">
  <div class="container mx-auto px-4 h-full flex flex-col justify-between">
    <!-- Top part of the footer -->
    <?php
    $logo_url = get_field('logo', 'option');
    $phones = get_field('phones', 'option') ?: [];
    $addresses = get_field('addresses', 'option') ?: [];

    ob_start();
    $social_links = get_field('social_links', 'option');
    if ($social_links) : ?>
      <div class="grid grid-cols-5 md:grid-cols-2 lg:grid-cols-3 gap-3 w-max">
        <?php foreach ($social_links as $link) : ?>
          <a href="<?php echo stashevsky_esc_social_url($link['url']); ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 aspect-square">
            <img src="<?php echo esc_url($link['icon']); ?>" alt="" class="w-full h-full object-contain">
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif;
    $social_icons_html = ob_get_clean(); ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-y-8 md:gap-y-10 md:gap-x-8 lg:gap-x-0 lg:pb-16 border-b border-[#FFFFFF3D] pb-10 h-full">

      <!-- Left Column: Logo + Contacts (Mobile/Desktop main) -->
      <div class="flex flex-col justify-between md:col-span-2 lg:col-span-6 order-1">
        <!-- Logo -->
        <div class="">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block h-11 md:h-13 xl:h-17">
            <?php if ($logo_url): ?>
              <img src="<?php echo esc_url($logo_url); ?>" alt="Remzone Logo" class="h-full w-full">
            <?php else: ?>
              <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/white red logo 1.svg'); ?>" alt="REM ZONE" class="h-full w-auto">
            <?php endif; ?>
          </a>
        </div>

        <!-- Desktop Contacts -->
        <div class="hidden lg:flex flex-row gap-16 xl:gap-[120px]">
          <!-- Address block -->
          <div class="flex items-start gap-6 flex-col">
            <div class="w-11 h-11 bg-white/10 rounded-full flex items-center justify-center shrink-0">
              <svg width="14" height="16" viewBox="0 0 14 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 0C3.134 0 0 3.134 0 7C0 12.25 7 16 7 16C7 16 14 12.25 14 7C14 3.134 10.866 0 7 0ZM7 9.5C5.619 9.5 4.5 8.381 4.5 7C4.5 5.619 5.619 4.5 7 4.5C8.381 4.5 9.5 5.619 9.5 7C9.5 8.381 8.381 9.5 7 9.5Z" />
              </svg>
            </div>
            <div class="flex flex-col gap-3">
              <?php foreach ($addresses as $addr) : ?>
                <p class="h4"><?php echo esc_html($addr['address_text']); ?></p>
              <?php endforeach; ?>
            </div>
          </div>
          <!-- Phone block -->
          <div class="flex items-start gap-6 flex-col">
            <div class="w-11 h-11 bg-white/10 rounded-full flex items-center justify-center shrink-0">
              <svg width="14" height="14" viewBox="0 0 14 14" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path d="M13.71 10.23l-3.08-1.32a.7.7 0 0 0-.82.2l-1.34 1.64A10.38 10.38 0 0 1 3.25 5.53l1.64-1.34a.7.7 0 0 0 .2-.82L3.77.29a.69.69 0 0 0-.8-.4A3.59 3.59 0 0 0 0 3.32c0 5.76 4.92 10.68 10.68 10.68a3.59 3.59 0 0 0 3.43-2.97.69.69 0 0 0-.4-.8z" />
              </svg>
            </div>
            <div class="flex flex-col gap-3">
              <?php foreach ($phones as $phone) : 
                $phone_val = $phone['phone_number'];
                $phone_tel = preg_replace('/\D+/', '', $phone_val);
              ?>
                <a href="tel:+<?php echo esc_attr($phone_tel); ?>" class="h4 block hover:text-red transition-colors"><?php echo esc_html($phone_val); ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Mobile & Tablet Contacts Wrapper -->
      <!-- Tablet: Left Col (Address), Right Col (Phones + Socials) -->
      <!-- Mobile: Addr -> Phones -> Socials stacked -->
      <div class="flex flex-col gap-8 md:hidden order-2 mb-2">
        <!-- Mobile Only Address -->
        <div class="flex items-start gap-4 ">
          <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center shrink-0">
            <svg width="14" height="16" viewBox="0 0 14 16" fill="currentColor">
              <path d="M7 0C3.134 0 0 3.134 0 7C0 12.25 7 16 7 16C7 16 14 12.25 14 7C14 3.134 10.866 0 7 0ZM7 9.5C5.619 9.5 4.5 8.381 4.5 7C4.5 5.619 5.619 4.5 7 4.5C8.381 4.5 9.5 5.619 9.5 7C9.5 8.381 8.381 9.5 7 9.5Z" />
            </svg>
          </div>
          <div class="text-[15px] font-light leading-relaxed">
            <?php foreach ($addresses as $i => $addr) : ?>
              <p<?php echo $i > 0 ? ' class="mt-2"' : ''; ?>><?php echo esc_html($addr['address_text']); ?></p>
              <?php endforeach; ?>
          </div>
        </div>
        <!-- Mobile Only Phones -->
        <div class="flex items-start gap-4">
          <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center shrink-0">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="currentColor">
              <path d="M13.71 10.23l-3.08-1.32a.7.7 0 0 0-.82.2l-1.34 1.64A10.38 10.38 0 0 1 3.25 5.53l1.64-1.34a.7.7 0 0 0 .2-.82L3.77.29a.69.69 0 0 0-.8-.4A3.59 3.59 0 0 0 0 3.32c0 5.76 4.92 10.68 10.68 10.68a3.59 3.59 0 0 0 3.43-2.97.69.69 0 0 0-.4-.8z" />
            </svg>
          </div>
          <div class="text-[15px] font-light leading-relaxed font-heading tracking-wide flex flex-col gap-2">
            <?php foreach ($phones as $phone) : 
              $phone_val = $phone['phone_number'];
              $phone_tel = preg_replace('/\D+/', '', $phone_val);
            ?>
              <a href="tel:+<?php echo esc_attr($phone_tel); ?>" class="block hover:text-red transition-colors"><?php echo esc_html($phone_val); ?></a>
            <?php endforeach; ?>
          </div>
        </div>
        <!-- Mobile Only Socials -->
        <div class="mt-2">
          <?php echo $social_icons_html; ?>
        </div>
      </div>

      <!-- Tablet Tablet Only Address/Phones -->
      <!-- Placed in grid specifically for Tablet (md:flex, hidden on mobile/desktop) -->
      <!-- Tablet Col 1: Address -->
      <div class="hidden md:flex lg:hidden flex-col gap-6 order-2 md:col-span-1">
        <div class="flex items-start gap-4">
          <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center shrink-0">
            <svg width="14" height="16" viewBox="0 0 14 16" fill="currentColor">
              <path d="M7 0C3.134 0 0 3.134 0 7C0 12.25 7 16 7 16C7 16 14 12.25 14 7C14 3.134 10.866 0 7 0ZM7 9.5C5.619 9.5 4.5 8.381 4.5 7C4.5 5.619 5.619 4.5 7 4.5C8.381 4.5 9.5 5.619 9.5 7C9.5 8.381 8.381 9.5 7 9.5Z" />
            </svg>
          </div>
          <div class="text-[15px] font-light leading-relaxed">
            <?php foreach ($addresses as $i => $addr) : ?>
              <p<?php echo $i > 0 ? ' class="mt-2"' : ''; ?>><?php echo esc_html($addr['address_text']); ?></p>
              <?php endforeach; ?>
          </div>
        </div>
      </div>
      <!-- Tablet Col 2: Phones + Socials -->
      <div class="hidden md:flex lg:hidden flex-col gap-6 order-3 md:col-span-1">
        <div class="flex gap-8 xl:gap-10">
          <div class="flex items-start gap-4">
            <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center shrink-0">
              <svg width="14" height="14" viewBox="0 0 14 14" fill="currentColor">
                <path d="M13.71 10.23l-3.08-1.32a.7.7 0 0 0-.82.2l-1.34 1.64A10.38 10.38 0 0 1 3.25 5.53l1.64-1.34a.7.7 0 0 0 .2-.82L3.77.29a.69.69 0 0 0-.8-.4A3.59 3.59 0 0 0 0 3.32c0 5.76 4.92 10.68 10.68 10.68a3.59 3.59 0 0 0 3.43-2.97.69.69 0 0 0-.4-.8z" />
              </svg>
            </div>
            <div class="text-[15px] font-light leading-relaxed font-heading tracking-wide flex flex-col gap-2">
              <?php foreach ($phones as $phone) : 
                $phone_val = $phone['phone_number'];
                $phone_tel = preg_replace('/\D+/', '', $phone_val);
              ?>
                <a href="tel:+<?php echo esc_attr($phone_tel); ?>" class="block hover:text-red transition-colors"><?php echo esc_html($phone_val); ?></a>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="flex gap-2 flex-wrap items-start pt-1">
            <?php echo $social_icons_html; ?>
          </div>
        </div>
      </div>

      <!-- Columns: Services & Menu -->
      <!-- Services Column -->
      <div class="order-4 md:order-4 md:col-span-1 lg:col-span-3 flex flex-col gap-5 max-w-[281px]">
        <p class="opacity-40 uppercase"><?php echo esc_html(get_field('opt_services_title', 'option')); ?></p>
        <?php
        // Get services for current language only
        $current_lang = function_exists('pll_current_language') ? pll_current_language() : '';
        $services_query = new WP_Query(array(
          'post_type'      => 'service',
          'posts_per_page' => 8,
          'orderby'        => 'menu_order',
          'order'          => 'ASC',
          'post_status'    => 'publish',
          'lang'           => $current_lang, // Filter by current language
        ));
        if ($services_query->have_posts()) : ?>
          <ul class="flex flex-col gap-4 xl:text-lg">
            <?php while ($services_query->have_posts()) : $services_query->the_post(); ?>
              <li><a href="<?php the_permalink(); ?>" class="hover:text-red transition-colors"><?php the_title(); ?></a></li>
            <?php endwhile;
            wp_reset_postdata(); ?>
          </ul>
        <?php endif; ?>
<a class="uppercase text-red font-semibold text-lg" href="<?php echo esc_url(get_field('opt_all_services_link', 'option')); ?>"><?php echo esc_html(get_field('opt_all_services_text', 'option')); ?></a>        
      </div>

      <!-- Menu Column -->
      <div class="order-5 md:order-5 md:col-span-1 lg:col-span-3 flex flex-col justify-between h-full">
        <div class="flex flex-col gap-5">
          <p class="opacity-40 uppercase"><?php echo esc_html(get_field('opt_menu_title', 'option')); ?></p>
          <?php
          $primary_locations = get_nav_menu_locations();
          $primary_menu_id   = $primary_locations['primary'] ?? 0;
          $primary_items     = $primary_menu_id ? wp_get_nav_menu_items($primary_menu_id) : [];
          if ($primary_items) : ?>
            <ul class="flex flex-row flex-wrap md:flex-col gap-x-3 gap-y-2 xl:text-lg">
              <?php foreach ($primary_items as $item) : ?>
                <li><a href="<?php echo esc_url($item->url); ?>" class="hover:text-red transition-colors"><?php echo esc_html($item->title); ?></a></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>

        <!-- Desktop Only Social Icons at the bottom of Menu column -->
        <div class="hidden lg:block">
          <?php echo $social_icons_html; ?>
        </div>
      </div>

    </div>

    <?php
    $footer_copyright = get_field('footer_copyright_text', 'option') ?: 'Все права защищены.';
    $footer_privacy_text = get_field('footer_privacy_link_text', 'option') ?: 'Политика конфиденциальности';
    $footer_privacy_url = get_field('footer_privacy_link_url', 'option') ?: get_privacy_policy_url();
    ?>

    <!-- Footer Bottom -->
    <div class="pt-5 md:pt-8 flex flex-col md:grid md:grid-cols-3 md:items-center md:justify-between text-white/50 gap-3 md:gap-0">
      <div>
        © <?php echo date('Y'); ?> <?php echo esc_html($footer_copyright); ?>
      </div>
      <div class="md:text-center">
        <a href="<?= esc_url($footer_privacy_url) ?>" class="hover:text-white transition-colors"><?= esc_html($footer_privacy_text) ?></a>
      </div>
      <!-- <div class="md:text-right text-white/50">
        Разработка сайта — <a href="#" target="_blank" rel="noopener" class="text-red font-medium hover:opacity-80 transition-opacity">BDSM-digital</a>
      </div> -->
    </div>
  </div>
  
</footer>
<!-- Callback Modal -->
    <div id="callback-modal" class="fixed inset-0 z-[1000] flex items-center justify-center p-4 pointer-events-none opacity-0 transition-opacity duration-300" aria-hidden="true">
        <div class="js-close-callback-modal absolute inset-0 bg-black/70"></div>
        <div class="relative z-10 bg-white w-full max-w-[520px] p-8 md:p-12">
            <button class="js-close-callback-modal absolute top-4 right-4 w-10 h-10 flex items-center justify-center text-black hover:text-red transition-colors" aria-label="Закрыть">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                    <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <h3 class="h3 mb-2"><?= esc_html(get_field('callback_modal_title', 'option') ?: 'Оставить заявку') ?></h3>
            <p class="p mb-8 text-[#2C2C2C]/60"><?= esc_html(get_field('callback_modal_subtitle', 'option') ?: 'Мы свяжемся с вами в ближайшее время') ?></p>
            <form action="#" class="flex flex-col gap-4 js-callback-modal-form">
                <?php
                $cb_name_placeholder = get_field('callback_form_name_placeholder', 'option') ?: 'Имя';
                $cb_phone_placeholder = get_field('callback_form_phone_placeholder', 'option') ?: 'Телефон';
                $cb_submit_text = get_field('callback_form_submit_text', 'option') ?: 'Отправить заявку';
                $cb_consent_text = get_field('callback_form_consent_text', 'option') ?: 'Я соглашаюсь с';
                $cb_privacy_text = get_field('callback_form_privacy_text', 'option') ?: 'Политикой конфиденциальности';
                ?>
                  <input type="hidden" name="action" value="mail_to">
                <input type="text" name="name" placeholder="<?= esc_attr($cb_name_placeholder) ?>" required
                    class="w-full h-14 md:h-16 px-6 bg-[#F7F7F7] border-none outline-none focus:ring-1 focus:ring-red text-black text-base">
                <input type="tel" name="phone" placeholder="<?= esc_attr($cb_phone_placeholder) ?>" required
                    class="w-full h-14 md:h-16 px-6 bg-[#F7F7F7] border-none outline-none focus:ring-1 focus:ring-red text-black text-base js-mask-phone">
                <button type="submit" class="btn mt-2"><?= esc_html($cb_submit_text) ?></button>
                <label class="flex items-start gap-3 cursor-pointer group">
                    <input type="checkbox" required checked>
                    <span class="text-xs md:text-sm text-[#2C2C2C]/60 transition-colors group-hover:text-black">
                        <?= esc_html($cb_consent_text) ?> <a href="<?= esc_url(get_privacy_policy_url()) ?>" class="text-red transition-all hover:underline"><?= esc_html($cb_privacy_text) ?></a>
                    </span>
                </label>
            </form>
        </div>
    </div>
<?php wp_footer(); ?>
</body>

</html>