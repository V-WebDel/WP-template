<?php
/**
 * Register Blocks
 */

function select_register_blocks() {
    if( ! function_exists('acf_register_block_type') )
        return;
    acf_register_block_type( array(
        'name'			    => 'Code',
        'title'			    => __( 'Код HTML', 'Произвольный код HTML, CSS and JS' ),
        'render_template'	=> 'blocks/code/code.php',
        'category'		    => 'formatting',
        'icon'			    => 'editor-code',
        'mode'			    => 'edit',
        'keywords'		    => array( 'Code', 'HTML', 'CSS', 'JS' ),
    ));
}

add_action('acf/init', 'select_register_blocks' );

