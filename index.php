<?php
/**
 * Main template.
 *
 * @package Fresh_Consultant
 */

get_header();

if ( is_front_page() ) {
	get_template_part( 'template-parts/hero' );
	get_template_part( 'template-parts/training-search' );
	get_template_part( 'template-parts/sertifikasi' );

	if ( '1' === (string) fresh_consultant_landing_get( 'enabled' ) ) {
		get_template_part(
			'template-parts/sertifikasi',
			null,
			array(
				'title'          => fresh_consultant_landing_get( 'title' ),
				'subtitle'       => fresh_consultant_landing_get( 'subtitle' ),
				'posts_per_page' => (int) fresh_consultant_landing_get( 'limit' ),
				'section_id'     => 'pelatihan-lainnya',
				'section_class'  => 'certifications certifications--secondary',
				'pagination'     => true,
				'page_param'     => 'pelatihan_page',
				'base'           => home_url( '/' ) . '%_%',
				'format'         => '?pelatihan_page=%#%',
			)
		);
	}
}
?>

<?php if ( ! is_front_page() || have_posts() ) : ?>
<main class="site-main">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'post' ); ?>>
					<h1 class="post__title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h1>
					<div class="post__content">
						<?php the_content(); ?>
					</div>
				</article>
				<?php
			endwhile;
			the_posts_pagination();
		else :
			?>
			<p class="no-results"><?php esc_html_e( 'No posts found.', 'fresh-consultant' ); ?></p>
			<?php
		endif;
		?>
	</div>
</main>
<?php endif; ?>

<?php
get_footer();
