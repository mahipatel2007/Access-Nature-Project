<?php
    $bg_image       = !empty(get_field('background_image')) ? get_field('background_image') : '';
    $headline_text  = !empty(get_field('headline_text')) ? get_field('headline_text') : '';
    $info_msg       = !empty(get_field('info_msg')) ? get_field('info_msg') : '';
?>
<!-- HERO SECTION -->
<section class="hero-section" style="background: url('<?php echo esc_url($bg_image); ?>') no-repeat center center / cover;">
    <?php if (!empty($headline_text)) : ?>
        <div class="container">
            <h1><?php echo esc_html($headline_text); ?></h1>
        </div>
    <?php endif; ?>
    <?php if (!empty($info_msg)) : ?>
        <div class="info-msg-row">
            <div class="container">
                <div class="content collapse" id="heroImgCaption">
                    <p><?php echo esc_html($info_msg); ?></p>
                </div>
                <button type="button" class="info-msg-btn" data-bs-toggle="collapse"
                    data-bs-target="#heroImgCaption" aria-expanded="false" aria-controls="heroImgCaption" aria-label="<?php echo esc_html($info_msg); ?>" >
                    <i class="icon info-circle" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    <?php endif; ?>
</section>
<!-- /HERO SECTION -->