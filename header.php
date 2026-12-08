<?php
/**
 * Site header.
 *
 * @package Fresh_Consultant
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="container">
		<div class="navbar">
			<?php if ( has_custom_logo() ) : ?>
				<div class="navbar__logo">
					<?php the_custom_logo(); ?>
				</div>
			<?php else : ?>
				<a class="navbar__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php bloginfo( 'name' ); ?>
				</a>
			<?php endif; ?>

			<button class="menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Toggle menu', 'fresh-consultant' ); ?>" aria-expanded="false" data-menu-toggle>
				<span></span>
			</button>

			<nav class="navbar__nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'fresh-consultant' ); ?>" data-nav>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'navbar__menu',
						'fallback_cb'    => 'fresh_consultant_menu_fallback',
						'depth'          => 2,
					)
				);
				?>
				<a class="btn-contact btn-contact--mobile" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">
					<?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?>
				</a>
			</nav>

			<div class="navbar__actions">
				<button class="search-toggle" type="button" aria-label="<?php esc_attr_e( 'Search', 'fresh-consultant' ); ?>" aria-expanded="false" data-search-toggle>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<circle cx="11" cy="11" r="7"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
					</svg>
				</button>
				<a class="btn-contact btn-contact--desktop" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">
					<?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?>
				</a>
			</div>
		</div>
	</div>

	<div class="search-panel" data-search-panel>
		<div class="container">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>
