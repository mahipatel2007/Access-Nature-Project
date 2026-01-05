<?php
/***
 * This template part is use for subpages
 */
    $show_social = get_field('social_links');
    if ( is_home() && !is_front_page() ) {
        $posts_page_id = get_option( 'page_for_posts' );
        $page_title = get_the_title( $posts_page_id );
        $excerpt = has_excerpt( $posts_page_id ) ? get_the_excerpt( $posts_page_id ) : '';
    } 
    elseif (is_post_type_archive('resource-directory')) {
        $page_title = get_field( 'resource_page_title', 'option' ) ?: '';
        $excerpt    = get_field( 'resource_page_except', 'option' ) ?: '';
    } 
    elseif (is_category() || is_tax()) {
        $term       = get_queried_object();
        $page_title = $term->name;
        $excerpt    = term_description($term);
    } else {
        $page_title = get_the_title();
        $excerpt = has_excerpt() ? get_the_excerpt() : '';
    }
    
?>

<?php if (!is_front_page()) : ?>
    <!-- INNER HERO -->
    <section class="page-title-sec">
        <div class="container">
            <?php get_template_part('template-parts/headers/breadcrumb'); ?>

            <h1><?php echo esc_html($page_title); ?></h1>
            <?php if (!empty($excerpt)) : ?>
                <p><?php echo _e($excerpt); ?></p>
            <?php endif; 

            if($show_social == false) :  ?>            
                <div class="bottom">
                    <?php get_template_part('template-parts/headers/social-sharing'); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- /INNER HERO -->
<?php endif; ?>
