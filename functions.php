<?php
/**
 * Almaé: carga la hoja de estilos del tema hijo.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'almae-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
} );

add_action( 'init', function () {
	register_block_pattern_category( 'almae', array( 'label' => 'Almaé' ) );
} );
