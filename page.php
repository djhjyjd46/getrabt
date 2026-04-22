<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 */

get_header();

$items = [];

// Home
$home_page_id = get_option('page_on_front');
$home_title = $home_page_id ? get_the_title($home_page_id) : esc_html__('Home', 'option');
if ( function_exists('pll_get_post') ) {
    $translated_home_id = pll_get_post($home_page_id, pll_current_language());
    if ( $translated_home_id ) {
        $home_title = get_the_title($translated_home_id);
    }
}
$items[] = [
    'title' => $home_title,
    'url'   => home_url('/')
];



// Current Page
$current_title = get_the_title();
?>
<style>
    .content {
        margin: 0 auto;
        li,p{
            margin-bottom: 1.5em;
        }
        h2,h3,h4{ 
            margin-bottom: 1em;
            line-height: 1.4;
        }   
        a{
            color: var(--red);
            text-decoration: underline;    
        }}
</style>
<main id="primary" class="site-main page-single-post">
    <div class="container px-4 md:px-0 pt-24 md:pt-115px xl:pt-128px">
        <nav
            class="breadcrumbs container flex items-center gap-4 text-xm md:text-base xl:text-lg tracking-wider mt-10 xl:mt-12 mb-8 lg:mb-15 ">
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
        <?php $blog_h1 =  get_the_title(); ?>
        <div class="flex justify-center mb-8 md:mb-10 xl:mb-13">
            <h1 class="hero-title text-center max-w-[1324px]">
                <?= esc_html($blog_h1) ?></h1>
        </div>
    </div>         

    <article <?php post_class('container py-8 md:py-10 lg:py-12 content px-4 md:px-5 lg:px-0'); ?>>
        <div>
            <?php
            while (have_posts()) :
                the_post();
                the_content();
            endwhile;
            ?>
        </div>
    </article>

    <?php
    // Single posts usually have their own CTA logic or fields
    get_template_part('template-parts/sections/cta-about');
    ?>
</main>

<?php
get_footer();