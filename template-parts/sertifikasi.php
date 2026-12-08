<?php
/**
 * Sertifikasi section.
 *
 * Data is pulled from the "sertifikasi" custom post type.
 * - Photo: Featured Image
 * - Category: "Kategori Sertifikasi" taxonomy
 * - Location / Date / Mode: post meta (see Detail Sertifikasi meta box)
 *
 * @package Fresh_Consultant
 */

$defaults = array(
	'title'          => __( 'Sertifikasi', 'fresh-consultant' ),
	'subtitle'       => __( 'Tingkatkan kredibilitas profesional Anda dengan sertifikasi resmi.', 'fresh-consultant' ),
	'posts_per_page' => 6,
	'pagination'     => true,
	'base'           => home_url( '/' ) . '%_%',
	'format'         => '?sertif_page=%#%',
	'page_param'     => 'sertif_page',
	'section_id'     => 'sertifikasi',
	'section_class'  => 'certifications',
);

$args = wp_parse_args( isset( $args ) && is_array( $args ) ? $args : array(), $defaults );

$paged      = 1;
$page_param = $args['page_param'];
if ( isset( $_GET[ $page_param ] ) && is_scalar( $_GET[ $page_param ] ) ) {
	$paged = max( 1, absint( wp_unslash( $_GET[ $page_param ] ) ) );
}

$sertifikasi_query = new WP_Query(
	array(
		'post_type'      => 'sertifikasi',
		'posts_per_page' => (int) $args['posts_per_page'],
		'paged'          => $paged,
		'post_status'    => 'publish',
	)
);

if ( ! $sertifikasi_query->have_posts() ) {
	wp_reset_postdata();
	return;
}

$placeholder = get_template_directory_uri() . '/assets/images/placeholder-sertifikasi.svg';
?>
<section class="<?php echo esc_attr( $args['section_class'] ); ?>" id="<?php echo esc_attr( $args['section_id'] ); ?>">
	<div class="container">
		<div class="section-head">
			<h2 class="section-title"><?php echo esc_html( $args['title'] ); ?></h2>
			<p class="section-subtitle"><?php echo esc_html( $args['subtitle'] ); ?></p>
		</div>

		<div class="cert-grid">
			<?php
			while ( $sertifikasi_query->have_posts() ) :
				$sertifikasi_query->the_post();

				$post_id  = get_the_ID();
				$location = get_post_meta( $post_id, '_fc_lokasi', true );
				$date     = fresh_consultant_format_date( get_post_meta( $post_id, '_fc_tanggal', true ) );
				$mode     = get_post_meta( $post_id, '_fc_mode', true );

				if ( ! $mode ) {
					$mode = 'online';
				}

				$terms    = get_the_terms( $post_id, 'kategori_sertifikasi' );
				$category = '';
				if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
					$first_term = reset( $terms );
					$category   = $first_term ? $first_term->name : '';
				}

				$image = get_the_post_thumbnail_url( $post_id, 'large' );
				if ( ! $image ) {
					$image = $placeholder;
				}
				?>
				<article class="cert-card">
					<div class="cert-card__media">
						<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" loading="lazy">
						<span class="cert-badge cert-badge--<?php echo esc_attr( $mode ); ?>">
							<?php echo esc_html( 'offline' === $mode ? __( 'Tes Offline', 'fresh-consultant' ) : __( 'Tes Online', 'fresh-consultant' ) ); ?>
						</span>
					</div>

					<div class="cert-card__body">
						<h3 class="cert-card__title"><?php echo esc_html( get_the_title() ); ?></h3>

						<?php if ( $category || $location ) : ?>
							<div class="cert-card__meta">
								<?php if ( $category ) : ?>
									<span class="cert-meta__item"><?php echo esc_html( $category ); ?></span>
								<?php endif; ?>

								<?php if ( $category && $location ) : ?>
									<span class="cert-meta__dot" aria-hidden="true"></span>
								<?php endif; ?>

								<?php if ( $location ) : ?>
									<span class="cert-meta__item">
										<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
											<path d="M21 10c0 7-9 12-9 12s-9-5-9-12a9 9 0 0 1 18 0z"></path>
											<circle cx="12" cy="10" r="3"></circle>
										</svg>
										<?php echo esc_html( $location ); ?>
									</span>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( $date ) : ?>
							<div class="cert-card__date">
								<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<rect x="3" y="4" width="18" height="18" rx="2"></rect>
									<line x1="16" y1="2" x2="16" y2="6"></line>
									<line x1="8" y1="2" x2="8" y2="6"></line>
									<line x1="3" y1="10" x2="21" y2="10"></line>
								</svg>
								<?php echo esc_html( $date ); ?>
							</div>
						<?php endif; ?>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php if ( $args['pagination'] && $sertifikasi_query->max_num_pages > 1 ) : ?>
			<nav class="cert-pagination" aria-label="<?php esc_attr_e( 'Navigasi halaman sertifikasi', 'fresh-consultant' ); ?>">
				<?php
				echo paginate_links(
					array(
						'base'      => $args['base'],
						'format'    => $args['format'],
						'total'     => $sertifikasi_query->max_num_pages,
						'current'   => $paged,
						'mid_size'  => 1,
						'end_size'  => 1,
						'type'      => 'list',
						'prev_text' => '&laquo;',
						'next_text' => '&raquo;',
					)
				);
				?>
			</nav>
		<?php endif; ?>
	</div>
</section>
<?php
wp_reset_postdata();
