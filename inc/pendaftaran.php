<?php
/**
 * Pendaftaran pelatihan: database table, form handler, and admin page.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_PENDAFTARAN_DB_VERSION', '1' );

/**
 * Create/update the pendaftaran database table.
 */
function fresh_consultant_pendaftaran_install() {
	global $wpdb;

	$table   = $wpdb->prefix . 'fc_pendaftaran';
	$charset = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE {$table} (
		id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
		nama VARCHAR(191) NOT NULL DEFAULT '',
		perusahaan VARCHAR(191) NOT NULL DEFAULT '',
		email VARCHAR(191) NOT NULL DEFAULT '',
		telepon VARCHAR(50) NOT NULL DEFAULT '',
		pelatihan VARCHAR(191) NOT NULL DEFAULT '',
		pesan TEXT NULL,
		status VARCHAR(20) NOT NULL DEFAULT 'baru',
		ip VARCHAR(45) NOT NULL DEFAULT '',
		created_at DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
		PRIMARY KEY  (id),
		KEY status (status),
		KEY created_at (created_at)
	) {$charset};";

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );

	update_option( 'fc_pendaftaran_db_version', FC_PENDAFTARAN_DB_VERSION );
}

/**
 * Ensure the table exists (runs once per DB version).
 */
function fresh_consultant_pendaftaran_maybe_install() {
	if ( get_option( 'fc_pendaftaran_db_version' ) !== FC_PENDAFTARAN_DB_VERSION ) {
		fresh_consultant_pendaftaran_install();
	}
}
add_action( 'init', 'fresh_consultant_pendaftaran_maybe_install' );
add_action( 'after_switch_theme', 'fresh_consultant_pendaftaran_install' );

/**
 * Handle the registration form submission.
 */
function fresh_consultant_handle_pendaftaran() {
	$redirect = isset( $_POST['fc_redirect'] )
		? wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['fc_redirect'] ) ), home_url( '/' ) )
		: home_url( '/' );

	if (
		! isset( $_POST['fc_daftar_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_daftar_nonce'] ) ), 'fc_daftar' )
	) {
		wp_safe_redirect( add_query_arg( 'daftar', 'invalid', $redirect ) );
		exit;
	}

	if ( ! empty( $_POST['fc_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'daftar', 'success', $redirect ) );
		exit;
	}

	$nama       = isset( $_POST['fc_nama'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_nama'] ) ) : '';
	$perusahaan = isset( $_POST['fc_perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_perusahaan'] ) ) : '';
	$email      = isset( $_POST['fc_email'] ) ? sanitize_email( wp_unslash( $_POST['fc_email'] ) ) : '';
	$telepon    = isset( $_POST['fc_telepon'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_telepon'] ) ) : '';
	$pelatihan  = isset( $_POST['fc_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_pelatihan'] ) ) : '';
	$pesan      = isset( $_POST['fc_pesan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['fc_pesan'] ) ) : '';
	$ip         = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

	if ( '' === $nama || '' === $telepon || '' === $pelatihan || ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'daftar', 'error', $redirect ) );
		exit;
	}

	global $wpdb;

	$wpdb->insert(
		$wpdb->prefix . 'fc_pendaftaran',
		array(
			'nama'       => $nama,
			'perusahaan' => $perusahaan,
			'email'      => $email,
			'telepon'    => $telepon,
			'pelatihan'  => $pelatihan,
			'pesan'      => $pesan,
			'status'     => 'baru',
			'ip'         => $ip,
			'created_at' => current_time( 'mysql' ),
		),
		array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s' )
	);

	wp_safe_redirect( add_query_arg( 'daftar', 'success', $redirect ) );
	exit;
}
add_action( 'admin_post_fc_daftar', 'fresh_consultant_handle_pendaftaran' );
add_action( 'admin_post_nopriv_fc_daftar', 'fresh_consultant_handle_pendaftaran' );

/**
 * Register the admin menu.
 */
function fresh_consultant_pendaftaran_menu() {
	add_menu_page(
		__( 'Pendaftaran Pelatihan', 'fresh-consultant' ),
		__( 'Pendaftaran', 'fresh-consultant' ),
		'manage_options',
		'fc-pendaftaran',
		'fresh_consultant_pendaftaran_page',
		'dashicons-clipboard',
		26
	);
}
add_action( 'admin_menu', 'fresh_consultant_pendaftaran_menu' );

/**
 * Render the admin list page.
 */
function fresh_consultant_pendaftaran_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	global $wpdb;

	$table    = $wpdb->prefix . 'fc_pendaftaran';
	$per_page = 20;
	$paged    = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
	$offset   = ( $paged - 1 ) * $per_page;

	$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table}" );
	$rows  = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT * FROM {$table} ORDER BY created_at DESC LIMIT %d OFFSET %d",
			$per_page,
			$offset
		)
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant' ); ?></h1>
		<p><?php echo esc_html( sprintf( __( 'Total pendaftar: %d', 'fresh-consultant' ), $total ) ); ?></p>

		<table class="wp-list-table widefat fixed striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Nama', 'fresh-consultant' ); ?></th>
					<th><?php esc_html_e( 'Perusahaan', 'fresh-consultant' ); ?></th>
					<th><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></th>
					<th><?php esc_html_e( 'No. HP', 'fresh-consultant' ); ?></th>
					<th><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?></th>
					<th><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?></th>
					<th><?php esc_html_e( 'Status', 'fresh-consultant' ); ?></th>
					<th><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $rows ) ) : ?>
					<tr><td colspan="8"><?php esc_html_e( 'Belum ada pendaftar.', 'fresh-consultant' ); ?></td></tr>
				<?php else : ?>
					<?php foreach ( $rows as $row ) : ?>
						<tr>
							<td><?php echo esc_html( $row->nama ); ?></td>
							<td><?php echo esc_html( $row->perusahaan ); ?></td>
							<td><a href="mailto:<?php echo esc_attr( $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a></td>
							<td><?php echo esc_html( $row->telepon ); ?></td>
							<td><?php echo esc_html( $row->pelatihan ); ?></td>
							<td><?php echo esc_html( $row->pesan ); ?></td>
							<td><?php echo esc_html( $row->status ); ?></td>
							<td><?php echo esc_html( mysql2date( 'd M Y H:i', $row->created_at ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>

		<?php
		$total_pages = (int) ceil( $total / $per_page );
		if ( $total_pages > 1 ) :
			?>
			<div class="tablenav"><div class="tablenav-pages">
				<?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
					<?php if ( $i === $paged ) : ?>
						<span class="current"><?php echo esc_html( $i ); ?></span>
					<?php else : ?>
						<a class="page-numbers" href="<?php echo esc_url( add_query_arg( array( 'page' => 'fc-pendaftaran', 'paged' => $i ), admin_url( 'admin.php' ) ) ); ?>"><?php echo esc_html( $i ); ?></a>
					<?php endif; ?>
				<?php endfor; ?>
			</div></div>
		<?php endif; ?>
	</div>
	<?php
}
