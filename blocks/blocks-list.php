<?php
/**
 * Defines all theme blocks.
 *
 * @package access_nature
 */



if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action('acf/init', 'register_custom_acf_blocks');
function register_custom_acf_blocks() {

    $blocks_dir = get_template_directory() . '/blocks';

    // Get block folders
    $folders = glob($blocks_dir . '/*', GLOB_ONLYDIR);

    foreach ($folders as $folder) {
        $json_file = $folder . '/block.json';

        // Only register if block.json exists
        if (file_exists($json_file)) {

            $block_config = json_decode(file_get_contents($json_file), true);

            register_block_type($folder);
        }
    }
}