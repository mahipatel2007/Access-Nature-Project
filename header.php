<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<header>
    <!-- Skip Link -->
    <a class="skip-link screen-reader-text" href="#primary">Skip to content</a>

    <div class="container d-flex">

        <!-- Logo -->
        <a href="<?php echo esc_url( home_url('/') ); ?>" class="navbar-brand">
            <?php the_custom_logo(); ?>
        </a>

        <!-- Offcanvas Menu -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasMenu">

            <!-- Mobile Header -->
            <div class="offcanvas-header d-lg-none">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="offcanvas-title">
                    <?php the_custom_logo(); ?>
                </a>

                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close menu"></button>
            </div>

            <div class="offcanvas-body">

                <!-- Top Menu -->
                <div class="top-bar">
                    <?php
                        wp_nav_menu([
                            'theme_location' => 'top-menu',
                            'container'      => false,
                            'menu_class'     => 'top-menu',
                            'fallback_cb'    => false
                        ]);
                    ?>

                    <ul class="social-media">
                        <li>
                            <a href="<?php echo esc_url('#'); ?>" aria-label="Facebook">
                                <i class="icon facebook-circle" aria-hidden="true"></i>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url('#'); ?>" aria-label="Instagram">
                                <i class="icon instagram" aria-hidden="true"></i>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url('#'); ?>" aria-label="YouTube">
                                <i class="icon youtube" aria-hidden="true"></i>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url('#'); ?>" aria-label="LinkedIn">
                                <i class="icon linkedin" aria-hidden="true"></i>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="main-menu-row">
                    <div class="mobile-show">
                        <form role="search" method="get" class="search-form" action="<?php echo home_url('/'); ?>">
                            <div class="search-group">
                                <input type="search" class="form-control" placeholder="Search" value="<?php echo get_search_query(); ?>" name="s" />
                                    <!-- <button class="btn" type="button" aria-label="Search">
                                        <i class="icon search" aria-hidden="true"></i>
                                    </button> -->
                            </div>
                        </form>
                    </div>
                    
                    <ul class="main-menu">
                        <?php
                            wp_nav_menu([
                                'theme_location' => 'primary-menu',
                                'container'      => false,
                                'menu_class'     => 'main-menu',
                            ]);
                        ?>
                    </ul>

                    <form role="search" method="get" class="search-form d-none d-lg-block" action="<?php echo home_url('/'); ?>">
                        <div class="search-group">
                            <input type="search" class="form-control" placeholder="Search" value="<?php echo get_search_query(); ?>" name="s">
                                <!-- <button class="btn" type="button" aria-label="Search">
                                    <i class="icon search" aria-hidden="true"></i>
                                </button> -->
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="m-action-col">
            <button class="btn menu-btn ms-2" type="button"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#offcanvasMenu"
                    aria-label="Open menu">
            </button>
        </div>
    </div>
</header>

<?php wp_footer(); ?>
</body>
</html>
