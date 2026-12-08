<?php
/**
 * Overview page: sub navigation and collapsible content sections.
 *
 * Edit the sample data arrays below to change the section content.
 *
 * @package Fresh_Consultant
 */

$subnav = array(
	array( 'id' => 'tentang-pelatihan', 'label' => __( 'Overview', 'fresh-consultant' ) ),
	array( 'id' => 'modul', 'label' => __( 'Kurikulum', 'fresh-consultant' ) ),
	array( 'id' => 'persyaratan', 'label' => __( 'Persyaratan', 'fresh-consultant' ) ),
	array( 'id' => 'fasilitas', 'label' => __( 'Fasilitas', 'fresh-consultant' ) ),
	array( 'id' => 'training-method', 'label' => __( 'Training Method', 'fresh-consultant' ) ),
	array( 'id' => 'jadwal', 'label' => __( 'Jadwal', 'fresh-consultant' ) ),
);

$modul = array(
	__( 'Dasar-dasar Keselamatan dan Kesehatan Kerja (K3) Konstruksi', 'fresh-consultant' ),
	__( 'Pengenalan Perancah dan Struktur Bangunan Tinggi', 'fresh-consultant' ),
	__( 'Perencanaan dan Perakitan Perancah (Scaffolding)', 'fresh-consultant' ),
	__( 'Prosedur Bekerja di Ketinggian', 'fresh-consultant' ),
	__( 'Inspeksi, Perawatan, dan Pembongkaran Perancah', 'fresh-consultant' ),
	__( 'Praktik Lapangan dan Evaluasi Kompetensi', 'fresh-consultant' ),
);

$persyaratan = array(
	__( 'Usia minimal 18 tahun', 'fresh-consultant' ),
	__( 'Pendidikan minimal SMA/SMK sederajat', 'fresh-consultant' ),
	__( 'Sehat jasmani dan rohani (surat keterangan dokter)', 'fresh-consultant' ),
	__( 'Fotokopi KTP / identitas resmi', 'fresh-consultant' ),
	__( 'Pas foto terbaru ukuran 3x4', 'fresh-consultant' ),
	__( 'Mengisi formulir pendaftaran', 'fresh-consultant' ),
);

$fasilitas = array(
	__( 'Ruang kelas ber-AC dan nyaman', 'fresh-consultant' ),
	__( 'Modul serta materi pelatihan lengkap', 'fresh-consultant' ),
	__( 'Area praktik perancah sesuai standar', 'fresh-consultant' ),
	__( 'Alat Pelindung Diri (APD) selama pelatihan', 'fresh-consultant' ),
	__( 'Instruktur bersertifikat dan berpengalaman', 'fresh-consultant' ),
	__( 'Konsumsi dan sertifikat kompetensi', 'fresh-consultant' ),
);

$methods = array(
	__( 'Pre Test', 'fresh-consultant' ),
	__( 'Presentation', 'fresh-consultant' ),
	__( 'Discussion', 'fresh-consultant' ),
	__( 'Case Study', 'fresh-consultant' ),
	__( 'Post Test', 'fresh-consultant' ),
	__( 'Evaluation', 'fresh-consultant' ),
);

$jadwal = array(
	array( 'batch' => 'Batch 1', 'tanggal' => __( '12–16 Januari 2027', 'fresh-consultant' ), 'lokasi' => __( 'Jakarta', 'fresh-consultant' ), 'status' => 'available' ),
	array( 'batch' => 'Batch 2', 'tanggal' => __( '9–13 Februari 2027', 'fresh-consultant' ), 'lokasi' => __( 'Bandung', 'fresh-consultant' ), 'status' => 'available' ),
	array( 'batch' => 'Batch 3', 'tanggal' => __( '8–12 Maret 2027', 'fresh-consultant' ), 'lokasi' => __( 'Surabaya', 'fresh-consultant' ), 'status' => 'limited' ),
	array( 'batch' => 'Batch 4', 'tanggal' => __( '12–16 April 2027', 'fresh-consultant' ), 'lokasi' => __( 'Bali', 'fresh-consultant' ), 'status' => 'available' ),
);

$check_icon = '<svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="M8 12l2.5 2.5L16 9"></path></svg>';
?>
<nav class="overview-subnav" aria-label="<?php esc_attr_e( 'Sub navigasi pelatihan', 'fresh-consultant' ); ?>">
	<div class="container">
		<ul class="overview-subnav__list">
			<?php foreach ( $subnav as $index => $item ) : ?>
				<li>
					<a href="#<?php echo esc_attr( $item['id'] ); ?>"<?php echo 0 === $index ? ' class="is-active"' : ''; ?>>
						<?php echo esc_html( $item['label'] ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</nav>

<div class="overview-sections">
	<div class="container">
		<div class="overview-layout">
			<div class="overview-content">
		<section id="tentang-pelatihan" class="overview-section" data-section>
			<h2 class="overview-section__title">
				<button class="overview-section__toggle" type="button" aria-expanded="true" aria-controls="panel-tentang-pelatihan">
					<span><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></span>
					<span class="overview-section__chevron" aria-hidden="true"></span>
				</button>
			</h2>
			<div class="overview-section__panel is-open" id="panel-tentang-pelatihan">
				<p>
					<?php esc_html_e( 'Pelatihan Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 ini diselenggarakan untuk membekali peserta dengan kompetensi kerja di ketinggian sesuai standar KEMNAKER RI. Peserta akan mengikuti pembinaan, praktik, serta uji evaluasi hingga memperoleh sertifikat kompetensi.', 'fresh-consultant' ); ?>
				</p>
			</div>
		</section>

		<section id="modul" class="overview-section" data-section>
			<h2 class="overview-section__title">
				<button class="overview-section__toggle" type="button" aria-expanded="false" aria-controls="panel-modul">
					<span><?php esc_html_e( 'Modul yang Diperlajari', 'fresh-consultant' ); ?></span>
					<span class="overview-section__chevron" aria-hidden="true"></span>
				</button>
			</h2>
			<div class="overview-section__panel" id="panel-modul">
				<ul class="overview-list">
					<?php foreach ( $modul as $item ) : ?>
						<li><?php echo $check_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $item ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>

		<section id="persyaratan" class="overview-section" data-section>
			<h2 class="overview-section__title">
				<button class="overview-section__toggle" type="button" aria-expanded="false" aria-controls="panel-persyaratan">
					<span><?php esc_html_e( 'Persyaratan Peserta', 'fresh-consultant' ); ?></span>
					<span class="overview-section__chevron" aria-hidden="true"></span>
				</button>
			</h2>
			<div class="overview-section__panel" id="panel-persyaratan">
				<ul class="overview-list">
					<?php foreach ( $persyaratan as $item ) : ?>
						<li><?php echo $check_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $item ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>

		<section id="fasilitas" class="overview-section" data-section>
			<h2 class="overview-section__title">
				<button class="overview-section__toggle" type="button" aria-expanded="false" aria-controls="panel-fasilitas">
					<span><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></span>
					<span class="overview-section__chevron" aria-hidden="true"></span>
				</button>
			</h2>
			<div class="overview-section__panel" id="panel-fasilitas">
				<ul class="overview-list">
					<?php foreach ( $fasilitas as $item ) : ?>
						<li><?php echo $check_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $item ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>

		<section id="training-method" class="overview-section" data-section>
			<h2 class="overview-section__title">
				<button class="overview-section__toggle" type="button" aria-expanded="false" aria-controls="panel-training-method">
					<span><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></span>
					<span class="overview-section__chevron" aria-hidden="true"></span>
				</button>
			</h2>
			<div class="overview-section__panel" id="panel-training-method">
				<ul class="overview-list">
					<?php foreach ( $methods as $item ) : ?>
						<li><?php echo $check_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $item ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>

		<section id="jadwal" class="overview-section" data-section>
			<h2 class="overview-section__title">
				<button class="overview-section__toggle" type="button" aria-expanded="false" aria-controls="panel-jadwal">
					<span><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></span>
					<span class="overview-section__chevron" aria-hidden="true"></span>
				</button>
			</h2>
			<div class="overview-section__panel" id="panel-jadwal">
				<div class="jadwal-table-wrap">
					<table class="jadwal-table">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Batch', 'fresh-consultant' ); ?></th>
								<th><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
								<th><?php esc_html_e( 'Lokasi', 'fresh-consultant' ); ?></th>
								<th><?php esc_html_e( 'Status', 'fresh-consultant' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $jadwal as $row ) : ?>
								<tr>
									<td><?php echo esc_html( $row['batch'] ); ?></td>
									<td><?php echo esc_html( $row['tanggal'] ); ?></td>
									<td><?php echo esc_html( $row['lokasi'] ); ?></td>
									<td>
										<span class="jadwal-status jadwal-status--<?php echo esc_attr( $row['status'] ); ?>">
											<?php echo esc_html( 'limited' === $row['status'] ? __( 'Kuota Menipis', 'fresh-consultant' ) : __( 'Tersedia', 'fresh-consultant' ) ); ?>
										</span>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</section>
			</div><!-- .overview-content -->
			<aside class="overview-sidebar">
				<?php get_template_part( 'template-parts/form-pendaftaran' ); ?>
			</aside>
		</div><!-- .overview-layout -->
	</div>
</div>
