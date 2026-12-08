<?php
/**
 * Fresh Consultant theme setup.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/sertifikasi.php';
require get_template_directory() . '/inc/pendaftaran.php';
require get_template_directory() . '/inc/landing-settings.php';

if ( ! function_exists( 'fresh_consultant_setup' ) ) {
	/**
	 * Register theme features and menus.
	 */
	function fresh_consultant_setup() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo', array( 'height' => 40, 'width' => 200, 'flex-height' => true, 'flex-width' => true ) );
		add_theme_support(
			'html5',
			array( 'search-form', 'gallery', 'caption', 'style', 'script' )
		);

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'fresh-consultant' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'fresh_consultant_setup' );

/**
 * Fallback primary menu used when no menu is assigned to the theme location.
 */
function fresh_consultant_menu_fallback() {
	$items = array(
		array(
			'label' => __( 'Beranda', 'fresh-consultant' ),
			'url'   => home_url( '/' ),
		),
		array(
			'label' => __( 'Tentang Kami', 'fresh-consultant' ),
			'url'   => home_url( '/tentang-kami/' ),
		),
		array(
			'label'    => __( 'Pelatihan', 'fresh-consultant' ),
			'url'      => home_url( '/pelatihan/overview/' ),
			'children' => array(
				array( 'label' => __( 'Overview', 'fresh-consultant' ), 'url' => home_url( '/pelatihan/overview/' ) ),
				array( 'label' => __( 'Kurikulum', 'fresh-consultant' ), 'url' => home_url( '/pelatihan/kurikulum/' ) ),
				array( 'label' => __( 'Persyaratan', 'fresh-consultant' ), 'url' => home_url( '/pelatihan/persyaratan/' ) ),
				array( 'label' => __( 'Fasilitas', 'fresh-consultant' ), 'url' => home_url( '/pelatihan/fasilitas/' ) ),
				array( 'label' => __( 'Training Method', 'fresh-consultant' ), 'url' => home_url( '/pelatihan/training-method/' ) ),
				array( 'label' => __( 'Jadwal', 'fresh-consultant' ), 'url' => home_url( '/pelatihan/jadwal/' ) ),
			),
		),
		array(
			'label' => __( 'Artikel', 'fresh-consultant' ),
			'url'   => home_url( '/artikel/' ),
		),
		array(
			'label' => __( 'Aktivitas', 'fresh-consultant' ),
			'url'   => home_url( '/aktivitas/' ),
		),
		array(
			'label' => __( 'Kontak', 'fresh-consultant' ),
			'url'   => home_url( '/kontak/' ),
		),
	);

	echo '<ul class="navbar__menu">';

	foreach ( $items as $item ) {
		$has_children = ! empty( $item['children'] );

		echo '<li class="menu-item' . ( $has_children ? ' menu-item-has-children' : '' ) . '">';
		echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';

		if ( $has_children ) {
			echo '<button class="submenu-toggle" type="button" aria-expanded="false" aria-label="' . esc_attr__( 'Buka submenu', 'fresh-consultant' ) . '"><span></span></button>';
			echo '<ul class="sub-menu">';
			foreach ( $item['children'] as $child ) {
				echo '<li class="menu-item"><a href="' . esc_url( $child['url'] ) . '">' . esc_html( $child['label'] ) . '</a></li>';
			}
			echo '</ul>';
		}

		echo '</li>';
	}

	echo '</ul>';
}


/**
 * Enqueue styles and scripts.
 */
function fresh_consultant_assets() {
	wp_enqueue_style(
		'fresh-consultant-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_script(
		'fresh-consultant-nav',
		get_template_directory_uri() . '/assets/js/navbar.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'fresh-consultant-training-search',
		get_template_directory_uri() . '/assets/js/training-search.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'fresh-consultant-overview',
		get_template_directory_uri() . '/assets/js/overview.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);

	if ( is_page( 'kontak' ) ) {
		wp_enqueue_script(
			'fresh-consultant-pendaftaran-massal',
			get_template_directory_uri() . '/assets/js/pendaftaran-massal.js',
			array(),
			wp_get_theme()->get( 'Version' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'fresh_consultant_assets' );
