<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Custom Post Type: Service
 * Минималистичная регистрация для чистоты кода
 */
function stashevsky_register_service_cpt() {
	register_post_type( 'service', array(
		'label'               => 'Услуги',
		'labels'              => array(
			'name'          => 'Услуги',
			'singular_name' => 'Услуга',
			'menu_name'     => 'Услуги',
			'all_items'     => 'Все услуги',
			'add_new'       => 'Добавить новую',
			'add_new_item'  => 'Добавить новую услугу',
			'edit_item'     => 'Редактировать услугу',
			'new_item'      => 'Новая услуга',
			'view_item'     => 'Посмотреть услугу',
			'search_items'  => 'Искать услугу',
		),
		'public'              => true,
		'has_archive'         => false, // Отключаем архив - используем страницу services
		'show_in_rest'        => true, // Для Gutenberg и REST API
		'supports'            => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'menu_position'       => 5,
		'menu_icon'           => 'dashicons-hammer',
		'taxonomies'          => array( 'service_cat' ),
		'rewrite'             => array( 'slug' => 'services', 'with_front' => false ),
	) );
}
add_action( 'init', 'stashevsky_register_service_cpt' );

/**
 * Register Taxonomy: Service Category
 */
function stashevsky_register_service_tax() {
	register_taxonomy( 'service_cat', array( 'service' ), array(
		'hierarchical'      => true,
		'labels'            => array(
			'name'              => 'Категории услуг',
			'singular_name'     => 'Категория услуг',
			'search_items'      => 'Искать категории',
			'all_items'         => 'Все категории',
			'edit_item'         => 'Редактировать категорию',
			'update_item'       => 'Обновить категорию',
			'add_new_item'      => 'Добавить новую категорию',
			'new_item_name'     => 'Новое название категории',
			'menu_name'         => 'Категории',
		),
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'service-category' ),
	) );
}
add_action( 'init', 'stashevsky_register_service_tax' );
