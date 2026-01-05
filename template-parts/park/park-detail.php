<?php 
$object_id = $args['park_id'] ?? '';
$park_data = get_park_data_from_arcgis($object_id); ?>

<link rel="stylesheet" type="text/css" href="<?php echo get_template_directory_uri() . '/assets/css/slick.css'; ?>">
<main id="primary">
    <?php get_template_part('template-parts/headers/header', 'v3'); ?>
    
    <!-- IMAGE SLIDER SECTION -->
    <section class="image-slider-sec">
        <div class="container">
            <!-- Main Image Slider -->
            <div class="thumb-main-slider"></div>
            <!-- Thumbnail Slider -->
            <div class="thumb-slider"></div>
        </div>
    </section>
    <!-- IMAGE SLIDER SECTION -->

    <!-- PARK DETAILS SECTION -->
    <section class="park-details-sec ">
        <div class="container">
            <h3><?php esc_html_e('Overview','access_nature'); ?></h3>
            <p id='park-discription'></p>
            <ul class="list-unstyled mb-0">
                <li id="website-area"></li>
                <li id='google-map-link'>
                    <a href="#" class="btn arrow-link">Google Maps Link</a>
                </li>
            </ul>
            <div class="park-category-block park-video">
                <h3><?php esc_html_e('Park Video','access_nature'); ?></h3>
                <div id='url_for_the_youtube_video'></div>
            </div>
            
            <!-- Trails Info -->
            <div class="park-category-block trail-section">
                <h3><?php esc_html_e('Trails Info', 'access_nature'); ?></h3>
                <div class="row">
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Does this facility have a trail?', 'access_nature'); ?></strong>
                            <p id="trail_facilty"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('What is the surface type?', 'access_nature'); ?></strong>
                            <p id="surface_type"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Condition of the trail', 'access_nature'); ?></strong>
                            <p id="trail_condition"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Length of the trail (miles):', 'access_nature'); ?></strong>
                            <p id="length_of_the_trail_in_miles"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Typical minimum width (in inches):', 'access_nature'); ?></strong>
                            <p id="typical_minimum_width_in_inches"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Are there information or interpretive signs along to trail?', 'access_nature'); ?></strong>
                            <p id="are_there_informationinterpreti"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Does the sign have information readable from a wheelchair?', 'access_nature'); ?></strong>
                            <p id="do_the_signs_have_information_r"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Do the signs have information in Braille? ', 'access_nature'); ?></strong>
                            <p id="do_the_signs_have_information_i"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Potential challenges or issues on the trail? ', 'access_nature'); ?></strong>
                            <p id="field_36"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Additional info about the trail:', 'access_nature'); ?></strong>
                            <p id="provide_additional_information"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scenic Spot/ Area -->
            <div class="park-category-block scenic-section">
                <h3><?php esc_html_e('Scenic Spot/ Area', 'access_nature'); ?></h3>
                <div class="row">
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Does this facility have a scenic spot/area?', 'access_nature'); ?></strong>
                            <p id="scenic_facility"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('How is the scenic stop/area accessible?', 'access_nature'); ?></strong>
                            <p id="scenic_accessibility"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('If on a road, what\'s the road like?', 'access_nature'); ?></strong>
                            <p id="scenic_road_condition"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('If off-road, how long is the path to the spot?', 'access_nature'); ?></strong>
                            <p id="if_off_roadon_a_trail_how_long"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Additional info to scenic spot/area:', 'access_nature'); ?></strong>
                            <p id="provide_additional_information_"></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Gazebo/ Picnic Area -->
            <div class="park-category-block gazebo-section">
                <h3><?php esc_html_e('Gazebo/ Picnic Area', 'access_nature'); ?></h3>
                <div class="row">
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Does this facility have a gazebo, picnic area, or similar?', 'access_nature'); ?></strong>
                            <p id="does_this_facility_have_a_gazeb"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Type of Facility?', 'access_nature'); ?></strong>
                            <p id="field_86"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Is the facility accessible?', 'access_nature'); ?></strong>
                            <p id="are_these_features_accessible_t"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Condition:', 'access_nature'); ?></strong>
                            <p id="are_these_features_accessible_t1"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Parking -->
            <div class="park-category-block parking-section">
                <h3><?php esc_html_e('Parking', 'access_nature'); ?></h3>
                <div class="row">
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Is there parking at this location?', 'access_nature'); ?></strong>
                            <p id="parking_available"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Is there a sign marking the parking area from the road?', 'access_nature'); ?></strong>
                            <p id="parking_signage"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Current condition', 'access_nature'); ?></strong>
                            <p id="parking_condition"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Distance from site (eg., trail head):', 'access_nature'); ?></strong>
                            <p id="distance_from_the_parking_space"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Getting to the parking site: ', 'access_nature'); ?></strong>
                            <p id="getting_from_the_parking_site_t"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Paved/unpaved:', 'access_nature'); ?></strong>
                            <p id="is_the_parking_lot_paved_or_unp"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Other Comments on Parking', 'access_nature'); ?></strong>
                            <p id="parking_other_info"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Restroom -->
            <div class="park-category-block restroom-section">
                <h3><?php esc_html_e('Restroom', 'access_nature'); ?></h3>
                <div class="row">
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Is there a restroom at this location?', 'access_nature'); ?></strong>
                            <p id="restroom_available"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Type', 'access_nature'); ?></strong>
                            <p id="restroom_type"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Condition', 'access_nature'); ?></strong>
                            <p id="restroom_condition"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Is this restroom accessible?', 'access_nature'); ?></strong>
                            <p id="is_this_restroom_accessible"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Opening Policy:', 'access_nature'); ?></strong>
                            <p id="opening_policy"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kiosk -->
            <div class="park-category-block kiosk-section">
                <h3><?php esc_html_e('Kiosk', 'access_nature'); ?></h3>
                <div class="row">
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Is there a kiosk with information at this location?', 'access_nature'); ?></strong>
                            <p id="kiosk_available"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Does the kiosk have information about the site?', 'access_nature'); ?></strong>
                            <p id="kiosk_info_available"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Can the information on the sign be read from a wheelchair?', 'access_nature'); ?></strong>
                            <p id="kiosk_wheelchair_accessible"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Do the signs have information in Braille?', 'access_nature'); ?></strong>
                            <p id="field_73"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other Facilities -->
            <div class="park-category-block other-facilities-section">
                <h3><?php esc_html_e('Other Facilities', 'access_nature'); ?></h3>
                <div class="row">
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Would you like to report any other type of facility at this location?', 'access_nature'); ?></strong>
                            <p id="other_facility_report"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Enter a description', 'access_nature'); ?></strong>
                            <p id="please_describe_any_additional"></p>
                        </div>
                    </div>
                    <!-- <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Enter a description', 'access_nature'); ?></strong>
                            <p id="other_facility_description"></p>
                        </div>
                    </div> -->
                </div>
            </div>

            <!-- Additional Barriers -->
            <div class="park-category-block barrier-section">
                <h3><?php esc_html_e('Additional Barriers', 'access_nature'); ?></h3>
                <div class="row">
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Any additional barriers at this location?', 'access_nature'); ?></strong>
                            <p id="additional_barriers_present"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('Description of the additional barriers', 'access_nature'); ?></strong>
                            <p id="additional_barriers_description"></p>
                        </div>
                    </div>
                    <div class="item_wrapper col-lg-4 col-sm-6">
                        <div class="item">
                            <strong><?php esc_html_e('How would the gate or barrier affect a wheelchair user?', 'access_nature'); ?></strong>
                            <p id="how_would_the_gate_or_barrier_a"></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- /PARK DETAILS SECTION -->

    <!-- MAP ADDRESS SECTION -->
    <section class="map-address-sec color-section">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-sm-7">
                    <div class="map-block">
                        <div id="viewDiv"></div>
                        <div id="customPopup"></div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-5">
                    <h3 id="park_address_title"></h3>
                    <address id="park_address"></address>
                </div>
            </div>
        </div>
    </section>
     <!-- /MAP ADDRESS SECTION -->

    <!-- LOCATION UPDATE SECTION -->
    <section class="location-upldate-sec">
        <div class="container">
            <h3><?php _e( 'Location Update', 'access_nature' ); ?></h3>
            <p>
                Did you visit this location and have updates about the park or facilities. Use the
                form below to submit comments or updates about this location and we will
                update this page as needed. Alternatively, you can send an email to
                <a href="mailto:accessNature@pinelandsalliance.org">AccessNature@pinelandsalliance.org</a>
            </p>
            <p class="large-text"><strong class="form_park_name">Park Name: </strong><span id="form_parkname"></span></p>
            <?php echo do_shortcode('[contact-form-7 id="24f209b" title="Location Update" html_class="location-update-frm"]'); ?>
        </div>
    </section>
    <!-- /UPDATE LOCATION SECTION -->

</main>
<script src="<?php echo get_template_directory_uri() . '/assets/js/slick.min.js'; ?>"></script>
<script> const objectId = "<?php echo $object_id; ?>"; </script>