<?php
/**
 * Page template.
 *
 * @package Fresh_Consultant
 */

get_header();

if ( is_page( 'overview' ) ) {
	get_template_part( 'template-parts/hero-overview' );
	get_template_part( 'template-parts/overview-sections' );
	get_template_part(
		'template-parts/sertifikasi',
		null,
		array(
			'subtitle'       => __( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ),
			'posts_per_page' => 3,
			'pagination'     => false,
			'section_id'     => 'sertifikasi-overview',
		)
	);
}
?>

<?php if ( ! is_page( 'overview' ) ) : ?>
	<main class="site-main">
		<div class="container">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<?php if ( is_page( 'kontak' ) ) : ?>
					<div class="kontak-layout">
						<div class="kontak-photo">
							<?php
							$kontak_image = get_the_post_thumbnail_url( get_the_ID(), 'large' );
							if ( ! $kontak_image ) {
								$kontak_image = get_template_directory_uri() . '/assets/images/pendaftaran.png';
							}
							?>
							<img src="<?php echo esc_url( $kontak_image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
						</div>
						<div class="kontak-form">
							<?php get_template_part( 'template-parts/form-pendaftaran-massal' ); ?>
						</div>
					</div>
				<?php else : ?>
					<article <?php post_class( 'page-content' ); ?>>
						<h1 class="post__title"><?php the_title(); ?></h1>
						<div class="post__content">
							<?php the_content(); ?>
						</div>
					</article>
				<?php endif; ?>
			<?php endwhile; ?>
		</div>
	</main>
<?php endif; ?>

<?php
get_footer();
