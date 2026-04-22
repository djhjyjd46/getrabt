<?php

/**
 * The template for displaying all single posts
 */

get_header();
?>
<style>
    .content {
        max-width: 830px;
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
        <?php get_template_part('template-parts/components/breadcrumbs'); ?>
        <?php $blog_h1 =  get_the_title(); ?>
        <div class="flex justify-center mb-8 md:mb-10 xl:mb-13">
            <h1 class="hero-title text-center max-w-[1324px]">
                <?= esc_html($blog_h1) ?></h1>
        </div>
    </div>
            <?php if (has_post_thumbnail()) : ?>
    <div class="img w-full">
        <?php the_post_thumbnail('full', ['class' => 'w-full h-full object-cover']); ?>
    </div>
    <?php endif; ?>

    <article <?php post_class('container py-8 md:py-10 lg:py-12 content px-4 md:px-5 lg:px-0'); ?>>
        <div            >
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