<?php

function theme_enqueue_styles() {
    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', [] );
}
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles', 20 );

function avada_lang_setup() {
	$lang = get_stylesheet_directory() . '/languages';
	load_child_theme_textdomain( 'Avada', $lang );
}
add_action( 'after_setup_theme', 'avada_lang_setup' );


function custom_rss_layout_callback( $layout ) {
    $layout = array(
        'thumbnail',
        'title',
        'content',
        'postdata',
    );
    return $layout;
}
add_filter( 'wp_rss_retriever_layout', 'custom_rss_layout_callback' );


add_filter('frm_setup_new_fields_vars', 'my_repeater_counter', 20, 3);
function my_repeater_counter($values, $field, $args ) {
	if ( $field->id == 517 ){
		$values['value'] = $args['key_pointer'] + 1;
	}

	return $values;
}