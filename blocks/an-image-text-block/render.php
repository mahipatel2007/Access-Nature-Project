<?php
    $title              = !empty(get_field('title')) ? get_field('title') : '';
    $short_description  = !empty(get_field('short_description')) ? get_field('short_description') : '';
    $button_url         = !empty(get_field('button_url')) ? get_field('button_url') : '';
    $image              = !empty(get_field('image')) ? get_field('image') : '';
    $background_color   = !empty(get_field('background_color')) ? get_field('background_color') : '';
    $align_content      = get_field('align_content');
    $align_value       = get_field('align_value');

    // Order logic
    $content_order = 'order-lg-1';
    $image_order   = 'order-lg-2';

    if ($align_value === 'left') {
        $content_order = 'order-lg-2';
        $image_order   = 'order-lg-1';
    }?>
<!-- CONTENT BOX SECTIONS -->
<section class="content-box color-section <?php echo $align_value; echo ' bg-'.$background_color; ?>">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 Col">
                <?php if (!empty($title)) : ?>
                    <h2><?php echo esc_html($title); ?></h2>
                <?php endif; ?>
                <?php if (!empty($short_description)) : ?>
                    <?php echo $short_description; ?>
                <?php endif; ?>

                <?php
                if (!empty( $button_url['title'] )) :
                    $url    = $button_url['url'];
                    $title  = $button_url['title'];
                    $target = !empty($button_url['target']) ? $button_url['target'] : '_self';
                ?>
                    <a href="<?php echo esc_url($url); ?>" role="button" class="btn btn-outline-dark" target="<?php echo esc_attr($target); ?>">
                        <?php echo esc_html($title); ?>
                    </a>
                <?php endif; ?>
            </div>
            <div class="col-lg-6 Col">
                <?php if (!empty($image)) :
                    extract($image); ?>
                    <div class="wp-block-image">
                        <img src="<?php echo esc_url($url); ?>" class="img-fluid" alt="<?php echo esc_attr($alt); ?>">
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-lg-6 Col"></div>
        </div>
    </div>
</section>
<!-- CONTENT BOX SECTIONS -->