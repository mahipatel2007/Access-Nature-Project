<?php
/*
Template Name: Page: Find A Park
*/
get_header(); 

    $park_id = get_query_var('park_id');

    if (!$park_id) :
        get_template_part('template-parts/park/park-list');
    else:
        get_template_part('template-parts/park/park-detail', null, array(
            'park_id' => $park_id
        ));
    endif;
    
get_footer();
?>