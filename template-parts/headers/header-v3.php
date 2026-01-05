<?php
/***
 * This header is use for park detai pages
 */
   $page_title = $args['title'] ?? '';
   $excerpt = $args['subtitle'] ?? '';
   $county = $args['county'] ?? '';
?>
<?php if (!is_front_page()) : ?>
    <!-- INNER HERO -->
    <section class="page-title-sec">
        <div class="container">
            <?php get_template_part('template-parts/headers/breadcrumb'); ?>

            <strong id="county"></strong>
            <h1 id='title'></h1>
            <div class="bottom">
                <p>
                    <a href="<?php echo esc_url(home_url('/find-a-park/')); ?>" class="back-link"><?php esc_html_e('Back to Search & Map','access_nature'); ?></a>
                </p>
                <?php get_template_part('template-parts/headers/social-sharing'); ?>
            </div>
        </div>
    </section>
    <!-- /INNER HERO -->
<?php endif; ?>
