<?php
/**
 * Large-scale training registration wizard (contact page).
 *
 * UI only for now. Steps 2-3 and the database submit will be configured next.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$programs = get_posts(
	array(
		'post_type'      => 'sertifikasi',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => 'title',
		'order'          => 'ASC',
	)
);

$steps = array(
	1 => __( 'Informasi Pelatihan', 'fresh-consultant' ),
	2 => __( 'Data Peserta', 'fresh-consultant' ),
	3 => __( 'Konfirmasi', 'fresh-consultant' ),
);
?>
<section class="massal-wizard" id="pendaftaran-massal">
	<div class="massal-wizard__head">
		<h2><?php esc_html_e( 'Daftarkan Kebutuhan Pelatihan Anda', 'fresh-consultant' ); ?></h2>
		<p><?php esc_html_e( 'Daftarkan tim atau perusahaan Anda melalui 3 langkah berikut.', 'fresh-consultant' ); ?></p>
	</div>

	<ol class="wizard-steps" aria-label="<?php esc_attr_e( 'Tahap pendaftaran', 'fresh-consultant' ); ?>">
		<?php foreach ( $steps as $number => $label ) : ?>
			<li class="wizard-step<?php echo 1 === $number ? ' is-active' : ''; ?>" data-step-indicator="<?php echo esc_attr( $number ); ?>">
				<span class="wizard-step__label"><?php echo esc_html( $label ); ?></span>
			</li>
		<?php endforeach; ?>
	</ol>

	<form class="massal-form registration-form" id="massal-form" method="post" action="">
		<div class="wizard-panel is-active" data-panel="1">
			<h3 class="wizard-panel__title"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></h3>

			<div class="massal-form__grid">
				<p class="registration-form__field massal-form__field--full">
					<label for="massal_pelatihan"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?> <span class="required">*</span></label>
					<?php if ( $programs ) : ?>
						<select id="massal_pelatihan" name="massal_pelatihan" required>
							<option value=""><?php esc_html_e( 'Pilih pelatihan', 'fresh-consultant' ); ?></option>
							<?php foreach ( $programs as $program ) : ?>
								<option value="<?php echo esc_attr( $program->post_title ); ?>"><?php echo esc_html( $program->post_title ); ?></option>
							<?php endforeach; ?>
							<option value="__other__"><?php esc_html_e( 'Lainnya', 'fresh-consultant' ); ?></option>
						</select>
						<input type="text" id="massal_pelatihan_lain" name="massal_pelatihan_lain" class="massal-form__other" placeholder="<?php esc_attr_e( 'Tulis judul pelatihan', 'fresh-consultant' ); ?>" hidden disabled>
					<?php else : ?>
						<input type="text" id="massal_pelatihan" name="massal_pelatihan" required>
					<?php endif; ?>
				</p>

				<p class="registration-form__field">
					<label for="massal_perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="required">*</span></label>
					<input type="text" id="massal_perusahaan" name="massal_perusahaan" required>
				</p>

				<p class="registration-form__field">
					<label for="massal_jumlah"><?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?> <span class="required">*</span></label>
					<input type="number" id="massal_jumlah" name="massal_jumlah" min="1" step="1" placeholder="<?php esc_attr_e( 'Contoh: 25', 'fresh-consultant' ); ?>" required>
				</p>
			</div>

			<div class="wizard-actions">
				<button type="button" class="btn-search" data-next="2">
					<?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?>
					<svg class="btn-icon-arrow" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
				</button>
			</div>
		</div>

		<div class="wizard-panel" data-panel="2">
			<h3 class="wizard-panel__title"><?php esc_html_e( 'Data Peserta', 'fresh-consultant' ); ?></h3>
			<p class="wizard-placeholder"><?php esc_html_e( 'Form langkah 2 akan ditambahkan berikutnya.', 'fresh-consultant' ); ?></p>

			<div class="wizard-actions">
				<button type="button" class="btn-outline" data-prev="1"><?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></button>
				<button type="button" class="btn-search" data-next="3">
					<?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?>
					<svg class="btn-icon-arrow" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
				</button>
			</div>
		</div>

		<div class="wizard-panel" data-panel="3">
			<h3 class="wizard-panel__title"><?php esc_html_e( 'Konfirmasi', 'fresh-consultant' ); ?></h3>
			<p class="wizard-placeholder"><?php esc_html_e( 'Ringkasan data dan pengiriman akan dikonfigurasi setelah langkah 1-3 selesai.', 'fresh-consultant' ); ?></p>

			<div class="wizard-actions">
				<button type="button" class="btn-outline" data-prev="2"><?php esc_html_e( 'Kembali', 'fresh-consultant' ); ?></button>
				<button type="submit" class="btn-search" disabled><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?></button>
			</div>
		</div>
	</form>
</section>
