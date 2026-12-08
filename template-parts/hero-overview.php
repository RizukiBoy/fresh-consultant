<?php
/**
 * Overview page hero.
 *
 * Replace the image below: assets/images/overview-hero.svg
 * (change $hero_image to your own file, e.g. assets/images/overview-hero.jpg).
 *
 * @package Fresh_Consultant
 */

$hero_image = get_template_directory_uri() . '/assets/images/training.png';
?>
<section class="overview-hero">
	<div class="container overview-hero__inner">
		<div class="overview-hero__text">
			<h3 class="overview-hero__title">
				<?php esc_html_e( 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI', 'fresh-consultant' ); ?>
			</h3>

			<span class="overview-badge">
				<?php esc_html_e( 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)', 'fresh-consultant' ); ?>
			</span>

			<div class="overview-hero__actions">
				<a class="btn-hero" href="#form-pendaftaran">
					<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
				</a>
			</div>
		</div>

		<div class="overview-hero__media">
			<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php esc_attr_e( 'Pelatihan Tenaga Kerja Bangunan Tinggi', 'fresh-consultant' ); ?>">
		</div>
	</div>
</section>
