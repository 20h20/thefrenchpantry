<?php

	/* ************************* */
	/* CPT FAQ
	/* ************************* */
	function cbo_register_faq() {
		register_post_type('faq', array(
			'labels' => array(
				'name'					=> 'FAQ',
				'singular_name'			=> 'Question',
				'menu_name'				=> 'FAQ',
				'all_items'				=> 'Toutes les questions',
				'add_new'				=> 'Ajouter',
				'add_new_item'			=> 'Ajouter une question',
				'edit_item'				=> 'Modifier la question',
				'new_item'				=> 'Nouvelle question',
				'search_items'			=> 'Rechercher une question',
				'not_found'				=> 'Aucune question trouvée',
				'not_found_in_trash'	=> 'Aucune question dans la corbeille',
			),
			'public'				=> false,
			'show_ui'				=> true,
			'show_in_menu'			=> true,
			'show_in_nav_menus'		=> false,
			'show_in_rest'			=> false,
			'exclude_from_search'	=> true,
			'publicly_queryable'	=> false,
			'has_archive'			=> false,
			'rewrite'				=> false,
			'menu_position'			=> 21,
			'menu_icon'				=> 'dashicons-editor-help',
			'supports'				=> array('title', 'editor'),
		));

		register_taxonomy('faq_category', 'faq', array(
			'labels' => array(
				'name'				=> 'Catégories',
				'singular_name'		=> 'Catégorie',
				'menu_name'			=> 'Catégories',
				'all_items'			=> 'Toutes les catégories',
				'edit_item'			=> 'Modifier la catégorie',
				'add_new_item'		=> 'Ajouter une catégorie',
				'new_item_name'		=> 'Nom de la catégorie',
				'search_items'		=> 'Rechercher une catégorie',
				'not_found'			=> 'Aucune catégorie trouvée',
			),
			'public'				=> false,
			'show_ui'				=> true,
			'show_in_rest'			=> false,
			'show_admin_column'		=> true,
			'hierarchical'			=> true,
			'rewrite'				=> false,
		));
	}
	add_action('init', 'cbo_register_faq');

	add_filter('enter_title_here', function($title, $post) {
		return ('faq' === $post->post_type) ? 'Question' : $title;
	}, 10, 2);

	add_action('restrict_manage_posts', function($post_type) {
		if ('faq' !== $post_type) {
			return;
		}
		wp_dropdown_categories(array(
			'taxonomy'			=> 'faq_category',
			'name'				=> 'faq_category',
			'value_field'		=> 'slug',
			'show_option_all'	=> 'Toutes les catégories',
			'selected'			=> isset($_GET['faq_category']) ? sanitize_text_field(wp_unslash($_GET['faq_category'])) : '',
			'hierarchical'		=> true,
			'hide_empty'		=> false,
		));
	});
