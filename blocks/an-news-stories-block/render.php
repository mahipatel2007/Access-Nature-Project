<?php
$section_title = get_field('news_stories_title');
$button_link   = get_field('button_link');

$args = [
    'post_type'      => 'post', // change to your CPT slug if needed
    'posts_per_page' => 4,
    'post_status'    => 'publish'
];

$news_query = new WP_Query($args);
?>

<section class="news-and-stories bg-light-gray color-section">
    <div class="container">

        <?php if ($section_title): ?>
            <h2 class="mb-40 text-center"><?php echo esc_html($section_title); ?></h2>
        <?php endif; ?>

        <?php if ($news_query->have_posts()): ?>
            <div class="row">

                <?php while ($news_query->have_posts()): $news_query->the_post(); ?>
                    <?php
                    $index       = $news_query->current_post;
                    $title       = get_the_title();
                    $permalink   = get_permalink();
                    $excerpt     = get_the_excerpt();
                    $image_url   = get_the_post_thumbnail_url(get_the_ID(), 'full');
                    $image_alt   = get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true);
                    $tags = get_the_tags();
                    // Get Gutenberg video/embed block
                    $video_html = '';
                    $blocks = parse_blocks(get_the_content());

                    foreach ($blocks as $block) {
                        if (
                            $block['blockName'] === 'core/video' ||
                            $block['blockName'] === 'core/embed'
                        ) {
                            // IMPORTANT: render the block
                            $video_html = apply_filters('the_content', render_block($block));
                            break;
                        }
                    }

                    ob_start();
                    ?>
                    <?php if ($video_html) : ?>
                        <div class="wp-block-video">
                            <?php echo $video_html; ?>
                        </div>

                    <?php elseif ($image_url) : ?>
                        <div class="wp-block-image">
                            <img src="<?php echo esc_url($image_url); ?>"
                                alt="<?php echo esc_attr($image_alt ?: $title); ?>"
                                class="img-fluid">
                        </div>
                    <?php endif; ?>

                    <?php
                    $media_block = ob_get_clean();
                    ?>

                    <?php if ($index === 0): ?>
                        <div class="col-12">
                            <div class="news-card horizontal">
                                <?php echo $media_block; ?>
                                <div class="card-body">
                                    <?php if ($tags): ?>
                                        <div class="tag-text">
                                            <?php
                                            $tag_names = wp_list_pluck($tags, 'name');
                                            echo esc_html(implode(', ', $tag_names));
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                    <h3 class="mt-0">
                                        <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($title); ?></a>
                                    </h3>
                                    <p><?php echo esc_html($excerpt); ?></p>
                                </div>
                            </div>
                        </div>
            </div>
            <div class="row mt-40">

                    <?php else: ?>
                        <div class="col-lg-4 col-sm-6 col">
                            <a href="<?php echo esc_url($permalink); ?>" class="news-card">
                                <?php echo $media_block; ?>
                                <div class="card-body">
                                    <?php if ($tags): ?>
                                        <div class="tag-text">
                                            <?php
                                            $tag_names = wp_list_pluck($tags, 'name');
                                            echo esc_html(implode(', ', $tag_names));
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                    <h4><?php echo esc_html($title); ?></h4>
                                </div>
                            </a>
                        </div>
                    <?php endif; ?>

                <?php endwhile; ?>
            </div>
            <?php wp_reset_postdata(); ?>
        <?php endif; ?>

        <?php if ($button_link): ?>
            <div class="btn-row text-center mt-40">
                <a href="<?php echo esc_url($button_link['url']); ?>" class="btn btn-outline-dark">
                    <?php echo esc_html($button_link['title']); ?>
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>
