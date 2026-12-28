<?php
/**
 * Sample Kiko のテーマ設定
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/breadcrumb.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	register_nav_menus( array( 'global' => 'グローバルメニュー' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'sample-kiko', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
} );

// 機器（一覧と詳細）と、機器の種類。
add_action( 'init', function () {
	register_post_type( 'machine', array(
		'label'       => '機器',
		'public'      => true,
		'has_archive' => 'machines',
		'rewrite'     => array( 'slug' => 'machines', 'with_front' => false ),
		'supports'    => array( 'title', 'editor', 'custom-fields' ),
	) );
	register_taxonomy( 'machine_type', 'machine', array(
		'label'        => '機器の種類',
		'public'       => true,
		'hierarchical' => true,
		'rewrite'      => array( 'slug' => 'machine-type', 'with_front' => false, 'hierarchical' => true ),
	) );
} );
