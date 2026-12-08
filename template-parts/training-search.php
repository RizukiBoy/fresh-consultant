<?php
/**
 * Training search / filter component.
 *
 * @package Fresh_Consultant
 */

$filters = array(
	'kategori'    => array(
		'label' => __( 'Kategori', 'fresh-consultant' ),
		'items' => array(
			__( 'Manajemen & Kepemimpinan', 'fresh-consultant' ),
			__( 'Keuangan & Akuntansi', 'fresh-consultant' ),
			__( 'Teknologi Informasi', 'fresh-consultant' ),
			__( 'Sumber Daya Manusia', 'fresh-consultant' ),
			__( 'K3 & Lingkungan', 'fresh-consultant' ),
		),
	),
	'metode'      => array(
		'label' => __( 'Metode', 'fresh-consultant' ),
		'items' => array(
			__( 'Tatap Muka', 'fresh-consultant' ),
			__( 'Online', 'fresh-consultant' ),
			__( 'Hybrid', 'fresh-consultant' ),
			__( 'In-house Training', 'fresh-consultant' ),
		),
	),
	'sertifikasi' => array(
		'label' => __( 'Sertifikasi', 'fresh-consultant' ),
		'items' => array(
			__( 'Bersertifikat', 'fresh-consultant' ),
			__( 'Sertifikasi BNSP', 'fresh-consultant' ),
			__( 'Sertifikasi Internasional', 'fresh-consultant' ),
			__( 'Tanpa Sertifikat', 'fresh-consultant' ),
		),
	),
	'lokasi'      => array(
		'label' => __( 'Lokasi', 'fresh-consultant' ),
		'items' => array(
			__( 'Jakarta', 'fresh-consultant' ),
			__( 'Bandung', 'fresh-consultant' ),
			__( 'Surabaya', 'fresh-consultant' ),
			__( 'Yogyakarta', 'fresh-consultant' ),
			__( 'Bali', 'fresh-consultant' ),
			__( 'Online', 'fresh-consultant' ),
		),
	),
	'urutkan'     => array(
		'label' => __( 'Urutkan', 'fresh-consultant' ),
		'items' => array(
			__( 'Terbaru', 'fresh-consultant' ),
			__( 'Harga Terendah', 'fresh-consultant' ),
			__( 'Harga Tertinggi', 'fresh-consultant' ),
			__( 'Terpopuler', 'fresh-consultant' ),
		),
	),
);
?>
<section class="training-search">
	<div class="container">
		<form class="training-search__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<div class="training-search__box">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<circle cx="11" cy="11" r="7"></circle>
					<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
				</svg>
				<input type="search" name="s" placeholder="<?php esc_attr_e( 'Cari pelatihan...', 'fresh-consultant' ); ?>" aria-label="<?php esc_attr_e( 'Cari pelatihan', 'fresh-consultant' ); ?>">
				<button type="submit" class="btn-search"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
			</div>
		</form>

		<div class="training-filters">
			<?php foreach ( $filters as $key => $filter ) : ?>
				<div class="filter" data-filter>
					<button class="filter__toggle" type="button" aria-expanded="false">
						<span class="filter__label"><?php echo esc_html( $filter['label'] ); ?></span>
						<span class="filter__caret"></span>
					</button>
					<ul class="filter__menu">
						<?php foreach ( $filter['items'] as $item ) : ?>
							<li>
								<button type="button" data-value="<?php echo esc_attr( sanitize_title( $item ) ); ?>"><?php echo esc_html( $item ); ?></button>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
