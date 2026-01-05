<?php
$fap_title  = !empty(get_field('fap_title')) ? get_field('fap_title') : '';
$fap        = !empty(get_field('fap')) ? get_field('fap') : '';
?>


<!-- FEATURED PLACES SECTION -->
<?php if (have_rows('fap')) : ?>
<section class="featured-places color-section">
    <div class="container">
        <?php if (!empty($fap_title)) : ?>
            <h2 class="text-center mb-40"><?php echo esc_html($fap_title); ?></h2>
        <?php endif; ?>

        <?php $i = 0; while (have_rows('fap')) : the_row(); 
            $image = get_sub_field('image');
            $tag_title = get_sub_field('tag_title');
            $title = get_sub_field('title');
            $excerpt = get_sub_field('excerpt');
            $url = get_sub_field('url');
        ?>

            <?php if ($i === 0) : ?>
                <!-- First Post - Big Row -->
                <a href="<?php echo !empty($url) ? esc_url($url) : '#'; ?>" class="row big-row d-flex"
                    aria-label="Read more about <?php echo esc_attr($title); ?>">
                    <div class="col-xl-4 col-lg-5 Col">
                        <div class="feature-card text-white">
                            <div class="card-body">
                                <?php if ($tag_title): ?>
                                    <div class="tag-text"><?php echo esc_html($tag_title); ?></div>
                                <?php endif; ?>
                                <?php if ($title): ?>
                                    <h3><?php echo esc_html($title); ?></h3>
                                <?php endif; ?>
                                <?php if ($excerpt): ?>
                                    <?php echo ($excerpt); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-8 col-lg-7 Col">
                        <?php if ($image): ?>
                            <div class="wp-block-image">
                                <img src="<?php echo esc_url($image['url']); ?>" class="img-fluid" alt="<?php echo esc_attr($image['alt']); ?>">
                            </div>
                        <?php endif; ?>
                    </div>
                    
                </a>
                <div class="row mt-40">
                    <?php elseif ($i > 0 && $i <= 3) : ?>
                        <!-- Next 3 Posts -->
                        <div class="col-lg-4 col-sm-6 Col">
                            <a href="<?php echo !empty($url) ? esc_url($url) : '#'; ?>" class="feature-card text-white"
                                aria-label="Read more about <?php echo esc_attr($title); ?>">
                                <?php if ($image): ?>
                                    <div class="wp-block-image">
                                        <img src="<?php echo esc_url($image['url']); ?>" class="img-fluid" alt="<?php echo esc_attr($image['alt']); ?>">
                                    </div>
                                <?php endif; ?>
                                <div class="card-body">
                                    <?php if ($tag_title): ?>
                                        <div class="tag-text"><?php echo esc_html($tag_title); ?></div>
                                    <?php endif; ?>
                                    <?php if ($title): ?>
                                        <h4><?php echo esc_html($title); ?></h4>
                                    <?php endif; ?>
                                </div>
                            </a>
                        </div>
                    <?php endif; ?>

        <?php $i++; endwhile; ?>

            </div><!-- Close .row.mt-40 -->
    </div>
</section>
<?php endif; ?>
<!-- /FEATURED PLACES SECTION -->