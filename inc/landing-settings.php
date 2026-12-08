<?php
/**
 * Landing page section settings.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for the landing section.
 *
 * @return array
 */
function fresh_consultant_landing_defaults() {
	return array(
		'enabled'  => '1',
		'title'    => __( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ),
		'subtitle' => __( 'Pilih pelatihan yang sesuai dengan kebutuhan Anda.', 'fresh-consultant' ),
		'limit'    => 3,
	);
}

/**
 * Get a landing section setting.
 *
 * @param string $key Setting key.
 * @return mixed
 */
function fresh_consultant_landing_get( $key ) {
	$defaults = fresh_consultant_landing_defaults();

	return get_option( 'fc_landing_' . $key, $defaults[ $key ] );
}

/**
 * Sanitize the enabled checkbox.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function fresh_consultant_landing_sanitize_enabled( $value ) {
	return '1' === (string) $value ? '1' : '0';
}

/**
 * Sanitize the item limit.
 *
 * @param mixed $value Raw value.
 * @return int
 */
function fresh_consultant_landing_sanitize_limit( $value ) {
	return min( 12, max( 1, absint( $value ) ) );
}

/**
 * Register settings.
 */
function fresh_consultant_landing_register_settings() {
	register_setting(
		'fc_landing',
		'fc_landing_enabled',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'fresh_consultant_landing_sanitize_enabled',
		)
	);

	register_setting(
		'fc_landing',
		'fc_landing_title',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	register_setting(
		'fc_landing',
		'fc_landing_subtitle',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);

	register_setting(
		'fc_landing',
		'fc_landing_limit',
		array(
			'type'              => 'integer',
			'sanitize_callback' => 'fresh_consultant_landing_sanitize_limit',
		)
	);

	add_settings_section(
		'fc_landing_main',
		__( 'Section Tambahan Landing Page', 'fresh-consultant' ),
		'fresh_consultant_landing_section_intro',
		'fc-landing'
	);

	add_settings_field( 'fc_landing_enabled', __( 'Tampilkan section', 'fresh-consultant' ), 'fresh_consultant_landing_field_enabled', 'fc-landing', 'fc_landing_main' );
	add_settings_field( 'fc_landing_title', __( 'Judul', 'fresh-consultant' ), 'fresh_consultant_landing_field_title', 'fc-landing', 'fc_landing_main' );
	add_settings_field( 'fc_landing_subtitle', __( 'Subtitle', 'fresh-consultant' ), 'fresh_consultant_landing_field_subtitle', 'fc-landing', 'fc_landing_main' );
	add_settings_field( 'fc_landing_limit', __( 'Jumlah item per halaman', 'fresh-consultant' ), 'fresh_consultant_landing_field_limit', 'fc-landing', 'fc_landing_main' );
}
add_action( 'admin_init', 'fresh_consultant_landing_register_settings' );

/**
 * Section intro text.
 */
function fresh_consultant_landing_section_intro() {
	echo '<p>' . esc_html__( 'Pengaturan section tambahan di landing page. Untuk sementara section ini menampilkan data sertifikasi yang sama; sumber data dapat diubah nanti.', 'fresh-consultant' ) . '</p>';
}

/**
 * Enabled field.
 */
function fresh_consultant_landing_field_enabled() {
	$value = (string) fresh_consultant_landing_get( 'enabled' );
	?>
	<input type="hidden" name="fc_landing_enabled" value="0">
	<label>
		<input type="checkbox" name="fc_landing_enabled" value="1" <?php checked( '1', $value ); ?>>
		<?php esc_html_e( 'Tampilkan section ini di landing page', 'fresh-consultant' ); ?>
	</label>
	<?php
}

/**
 * Title field.
 */
function fresh_consultant_landing_field_title() {
	?>
	<input type="text" class="regular-text" name="fc_landing_title" value="<?php echo esc_attr( fresh_consultant_landing_get( 'title' ) ); ?>">
	<?php
}

/**
 * Subtitle field.
 */
function fresh_consultant_landing_field_subtitle() {
	?>
	<input type="text" class="regular-text" name="fc_landing_subtitle" value="<?php echo esc_attr( fresh_consultant_landing_get( 'subtitle' ) ); ?>">
	<?php
}

/**
 * Limit field.
 */
function fresh_consultant_landing_field_limit() {
	?>
	<input type="number" min="1" max="12" name="fc_landing_limit" value="<?php echo esc_attr( fresh_consultant_landing_get( 'limit' ) ); ?>">
	<p class="description"><?php esc_html_e( 'Jumlah kartu yang tampil per halaman (1-12).', 'fresh-consultant' ); ?></p>
	<?php
}

/**
 * Add the settings page.
 */
function fresh_consultant_landing_menu() {
	add_options_page(
		__( 'Landing Page', 'fresh-consultant' ),
		__( 'Landing Page', 'fresh-consultant' ),
		'manage_options',
		'fc-landing',
		'fresh_consultant_landing_page'
	);
}
add_action( 'admin_menu', 'fresh_consultant_landing_menu' );

/**
 * Render the settings page.
 */
function fresh_consultant_landing_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Landing Page', 'fresh-consultant' ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'fc_landing' );
			do_settings_sections( 'fc-landing' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}
