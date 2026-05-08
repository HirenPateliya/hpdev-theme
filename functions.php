<?php
/**
 * Demo Theme functions and definitions
 */






if (!function_exists('demo_theme_setup')):
	function demo_theme_setup()
	{
		// Add default posts and comments RSS feed links to head.
		add_theme_support('automatic-feed-links');

		// Let WordPress manage the document title.
		add_theme_support('title-tag');

		// Enable support for Post Thumbnails on posts and pages.
		add_theme_support('post-thumbnails');

		// Register navigation menus.
		register_nav_menus(
			array(
				'primary' => esc_html__('Primary Menu', 'demo-theme'),
				'mobile' => esc_html__('Mobile Menu', 'demo-theme'),
				'footer' => esc_html__('Footer Menu', 'demo-theme'),
			)
		);

		// Switch default core markup for search form, comment form, and comments to output valid HTML5.
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Add theme support for selective refresh for widgets.
		add_theme_support('customize-selective-refresh-widgets');

		// Add support for core custom logo.
		add_theme_support(
			'custom-logo',
			array(
				'height' => 250,
				'width' => 250,
				'flex-width' => true,
				'flex-height' => true,
			)
		);
	}
endif;
add_action('after_setup_theme', 'demo_theme_setup');




add_action('wp_enqueue_scripts', 'theme_assets', 1);

function theme_assets()
{
	wp_enqueue_style('theme-style', get_stylesheet_uri());
	wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/css/main.css');
	wp_enqueue_style('bootstrap-style', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
}

function theme_scripts()
{

	wp_enqueue_script(
		'jquery',
		'https://code.jquery.com/jquery-3.6.0.min.js',
		array(),
		true,
		'1.0',
	);

	wp_enqueue_script(
		'bootstrap-script',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js',
		array('jquery'),
		true,
		'1.0',
	);

}
add_action('wp_enqueue_scripts', 'theme_scripts');

