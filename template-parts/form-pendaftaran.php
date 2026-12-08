<?php
/**
 * Registration form for training.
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

$notice = isset( $_GET['daftar'] ) ? sanitize_key( wp_unslash( $_GET['daftar'] ) ) : '';

$redirect_url = get_permalink();
if ( ! $redirect_url ) {
	$redirect_url = home_url( '/' );
}
?>

<div class="registration-form__wrapper" id="form-pendaftaran">
	<h2 class="registration-form__title"><?php esc_html_e( 'Form Pendaftaran', 'fresh-consultant' ); ?></h2>

	<?php if ( 'success' === $notice ) : ?>
		<div class="form-notice form-notice--success">
			<?php esc_html_e( 'Pendaftaran berhasil dikirim. Tim kami akan menghubungi Anda.', 'fresh-consultant' ); ?>
		</div>
	<?php elseif ( 'invalid' === $notice || 'error' === $notice ) : ?>
		<div class="form-notice form-notice--error">
			<?php esc_html_e( 'Mohon lengkapi data dengan benar, lalu kirim ulang.', 'fresh-consultant' ); ?>
		</div>
	<?php endif; ?>

	<form class="registration-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
		<input type="hidden" name="action" value="fc_daftar">
		<input type="hidden" name="fc_redirect" value="<?php echo esc_url( $redirect_url ); ?>">
		<?php wp_nonce_field( 'fc_daftar', 'fc_daftar_nonce' ); ?>

		<div class="registration-form__honeypot" aria-hidden="true">
			<label><?php esc_html_e( 'Website', 'fresh-consultant' ); ?><input type="text" name="fc_website" tabindex="-1" autocomplete="off"></label>
		</div>

		<p class="registration-form__field">
			<label for="fc_nama"><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="required">*</span></label>
			<input type="text" id="fc_nama" name="fc_nama" required>
		</p>

		<p class="registration-form__field">
			<label for="fc_perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?></label>
			<input type="text" id="fc_perusahaan" name="fc_perusahaan">
		</p>

		<p class="registration-form__field">
			<label for="fc_email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="required">*</span></label>
			<input type="email" id="fc_email" name="fc_email" required>
		</p>

		<p class="registration-form__field">
			<label for="fc_telepon"><?php esc_html_e( 'No. HP', 'fresh-consultant' ); ?> <span class="required">*</span></label>
			<input type="tel" id="fc_telepon" name="fc_telepon" required>
		</p>

		<p class="registration-form__field">
			<label for="fc_pelatihan"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?> <span class="required">*</span></label>
			<select id="fc_pelatihan" name="fc_pelatihan" required>
				<option value=""><?php esc_html_e( 'Pilih pelatihan', 'fresh-consultant' ); ?></option>
				<?php foreach ( $programs as $program ) : ?>
					<option value="<?php echo esc_attr( $program->post_title ); ?>"><?php echo esc_html( $program->post_title ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>

		<p class="registration-form__field">
			<label for="fc_pesan"><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?></label>
			<textarea id="fc_pesan" name="fc_pesan" rows="4"></textarea>
		</p>

		<button type="submit" class="btn-search registration-form__submit"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?></button>
	</form>
</div>
