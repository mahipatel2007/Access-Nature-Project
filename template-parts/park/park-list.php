<?php

$filter_county    = fetch_parks_data('county');
$counties = array_unique(array_map(function($item) {
    return $item['attributes']['county'] ?? null;
}, $filter_county));
$counties = array_filter($counties); 

$lbl_search      = get_field('search_label');
$lbl_description = get_field('search_section_description');
$grp_lables = !empty(get_field('filter_section_labels')) ? extract(get_field('filter_section_labels')) : '';
?>

<main id="primary">
    <!-- PAGE TITLE SECTION -->
    <?php get_template_part('template-parts/headers/header', 'v1');  ?>
    <section class="park-list-sec">
        <div class="container">
            <h5><?php echo esc_html($lbl_search); ?></h5>
            <p><?php echo esc_html($lbl_description); ?></p>
            <form action="#" class="park-src-frm">
                <div class="row">
                    <div class="col">
                        <label for="prkSearchInput"><?php esc_html_e($search_by_keyword_label); ?></label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="prkSearchInput" name="prkSearchInput"
                                placeholder="Search by Location Name">
                            <button class="btn" type="submit" aria-label="Search"><i class="icon search-icon"
                                    aria-hidden="true"></i></button>
                        </div>
                    </div>
                    <div class="col">
                        <label for="selectCounty"><?php esc_html_e($search_by_county_label); ?></label>
                        <select 
                            name="selectCounty" 
                            id="selectCounty" 
                            class="form-select" 
                            aria-label="<?php esc_attr_e('Search by County', 'access_nature'); ?>"
                            aria-describedby="countyHelpText">
                            <option value="" selected><?php _e( 'Search by County', 'access_nature' ); ?></option>
                            <?php if(!empty($counties)) : ?>
                                <?php foreach($counties as $key => $county): ?>
                                    <option value="<?php echo esc_attr($county); ?>">
                                        <?php echo esc_html($county); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <small id="countyHelpText" class="visually-hidden">
                            <?php _e('Use the arrow keys to navigate and press Enter to select a county.', 'access_nature'); ?>
                        </small>
                    </div>
                    <div class="col">
                        <label for="selectParkAmenities"><?php esc_html_e($search_by_aminities_label); ?></label>
                        <select name="selectParkAmenities" id="selectParkAmenities" class="form-select" multiple>
                            <option value="is_this_restroom_accessible">
                                <?php _e( 'Has Accessible Restrooms?', 'access_nature' ); ?></option>
                            <option value="are_there_any_areas_where_the_g">
                                <?php _e( 'Accessible Trails?', 'access_nature' ); ?></option>
                            <option value="how_many_ada_parking_spaces_are">
                                <?php _e( 'ADA Parking?', 'access_nature' ); ?></option>
                            <option value="does_this_facility_have_a_gazeb">
                                <?php _e( 'Picnic Area / Gazebo', 'access_nature' ); ?></option>
                            <option value="does_this_facility_have_a_sceni">
                                <?php _e( 'Scenic View Area?', 'access_nature' ); ?></option>
                        </select>
                    </div>
                    <div class="col-auto switch-col">
                        <div class="form-check form-switch mt-sm-5">
                            <input class="form-check-input" type="checkbox" role="switch" id="showMapSwitch">
                            <label class="form-check-label"
                                for="showMapSwitch"><?php esc_html_e($show_map_label); ?></label>
                        </div>
                    </div>
                </div>
            </form>
            <div class="row parks-wrapper">
                <div class="col">
                    <!-- here is the park list appending -->
                    <div id="parks-container" class="row park-list"></div>
                    <div class="row">
                        <div class="col-12">
                            <ul class="pagination"></ul>
                        </div>
                    </div>
                </div>
                <div class="col map-col">
                    <h6 class="large-text"><?php esc_html_e($map_search_label); ?></h6>
                    <p><?php esc_html_e($map_search_description); ?></p>
                    <div class="map-block">
                        <!-- place map here -->
                        <div id="viewDiv"></div>
                        <div id="customPopup"></div>
                    </div>
                    <p class="large-text">
                        <?php
                            $below_map_description = str_replace('<p>', '<p class="large-text">', $below_map_description);
                            echo $below_map_description;
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>