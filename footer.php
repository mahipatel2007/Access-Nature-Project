<footer id="colophon" class="site-footer">
    <div class="wp-block-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/footer-top-img.webp" class="img-fluid" width="1200"
            height="633" alt="" />
    </div>
    <div class="footer-main">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 Col">
                    <a href="index.html" class="f-logo">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-footer.svg" class="img-fluid" width="217" height="80"
                        alt="Nature Accessible of All" />
                    </a>
                    <address class="address">
                        <p>
                            <?php echo esc_html( '17 Pemberton Road' ); ?><br>
                            <?php echo esc_html( 'Southampton, NJ 08088' ); ?><br>
                            <a href="tel:<?php echo esc_attr( '6098598860' ); ?>">
                                <?php echo esc_html( '609.859.8860' ); ?>
                            </a>
                        </p>
                    </address>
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
                    </ul>
                </div>

                <div class="col-lg-3 Col">
                    <h6 class="body-text-bold text-uppercase">Quick Links</h6>
                    <ul class="footer-menu">
                        <?php
                            wp_nav_menu([
                                'theme_location' => 'footer-menu',
                                'container'      => false,
                                'menu_class'     => 'main-menu',
                            ]);
                        ?>
                    </ul>
                </div>
                <div class="col-lg-6 Col form-col">
                    <h2 class="body-text-bold">Sign up for up for AccessNatureNJ e-news
                        updates.</h2>
                    <form action="#" class="form form-light">
                        <div class="row">
                            <div class="form-group col-sm-6">
                                <label for="firstname">First Name*</label>
                                <input type="text" class="form-control" id="firstname" name="firstname"
                                    placeholder="First Name" />
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="lastname">Last Name*</label>
                                <input type="text" class="form-control" id="lastname" name="lastname"
                                    placeholder="Last Name" />
                            </div>
                            <div class="form-group col-md-12">
                                <label for="emailaddress">Email Address*</label>
                                <input type="email" class="form-control" id="emailaddress" name="emailaddress"
                                    placeholder="Email Address" />
                            </div>
                            <div class="col-12 btns">
                                <button type="submit" class="btn btn-outline-light">Submit Your Info</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p><img src="<?php echo get_template_directory_uri(); ?>/assets/images/copyright.svg" width="20" height="20"/> 2025 - Nature: Accessible for All
                    <span>
                        <?php
							printf(
								esc_html__('Website Development by %s', 'access_nature'),
								'<a href="' . esc_url('https://www.sparkman.media/') . '" target="_blank" rel="noopener noreferrer">Sparkman Media</a>'
							);
						?>
                    </span>
                </p>
                <p class="conditions">
                    <a href="<?php echo esc_url('#'); ?>">Disclosure and Privacy Policy</a>
                    <a href="<?php echo esc_url('#'); ?>">Accessibility Statement</a>
                </p>
            </div>
        </div>
    </div>
</footer>
