<?php
/**
 * Sertifikasi custom post type, taxonomy, and meta fields.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Sertifikasi post type and its taxonomy.
 */
function fresh_consultant_register_sertifikasi() {
	register_post_type(
		'sertifikasi',
		array(
			'labels'       => array(
				'name'               => __( 'Sertifikasi', 'fresh-consultant' ),
				'singular_name'      => __( 'Sertifikasi', 'fresh-consultant' ),
				'add_new'            => __( 'Tambah Sertifikasi', 'fresh-consultant' ),
				'add_new_item'       => __( 'Tambah Sertifikasi', 'fresh-consultant' ),
				'edit_item'          => __( 'Edit Sertifikasi', 'fresh-consultant' ),
				'new_item'           => __( 'Sertifikasi Baru', 'fresh-consultant' ),
				'view_item'          => __( 'Lihat Sertifikasi', 'fresh-consultant' ),
				'search_items'       => __( 'Cari Sertifikasi', 'fresh-consultant' ),
				'not_found'          => __( 'Belum ada sertifikasi', 'fresh-consultant' ),
				'not_found_in_trash' => __( 'Tidak ada sertifikasi di sampah', 'fresh-consultant' ),
				'all_items'          => __( 'Semua Sertifikasi', 'fresh-consultant' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-awards',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'sertifikasi' ),
		)
	);

	register_taxonomy(
		'kategori_sertifikasi',
		array( 'sertifikasi' ),
		array(
			'labels'       => array(
				'name'          => __( 'Kategori Sertifikasi', 'fresh-consultant' ),
				'singular_name' => __( 'Kategori', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Kategori', 'fresh-consultant' ),
				'all_items'     => __( 'Semua Kategori', 'fresh-consultant' ),
			),
			'hierarchical' => true,
			'public'       => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'kategori-sertifikasi' ),
		)
	);
}
add_action( 'init', 'fresh_consultant_register_sertifikasi' );

/**
 * Flush rewrite rules when the theme is activated.
 */
function fresh_consultant_flush_rewrite() {
	fresh_consultant_register_sertifikasi();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fresh_consultant_flush_rewrite' );

/**
 * Add the details meta box.
 */
function fresh_consultant_add_sertifikasi_meta_box() {
	add_meta_box(
		'fc_sertifikasi_details',
		__( 'Detail Sertifikasi', 'fresh-consultant' ),
		'fresh_consultant_sertifikasi_meta_box',
		'sertifikasi',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fresh_consultant_add_sertifikasi_meta_box' );

/**
 * Render the details meta box.
 *
 * @param WP_Post $post Current post.
 */
function fresh_consultant_sertifikasi_meta_box( $post ) {
	$location = get_post_meta( $post->ID, '_fc_lokasi', true );
	$date     = get_post_meta( $post->ID, '_fc_tanggal', true );
	$mode     = get_post_meta( $post->ID, '_fc_mode', true );

	if ( ! $mode ) {
		$mode = 'online';
	}

	wp_nonce_field( 'fc_sertifikasi_meta', 'fc_sertifikasi_nonce' );
	?>
	<p>
		<label for="fc_lokasi"><strong><?php esc_html_e( 'Lokasi Pelatihan', 'fresh-consultant' ); ?></strong></label><br>
		<input type="text" id="fc_lokasi" name="fc_lokasi" class="widefat" value="<?php echo esc_attr( $location ); ?>">
	</p>
	<p>
		<label for="fc_tanggal"><strong><?php esc_html_e( 'Tanggal Pelaksanaan', 'fresh-consultant' ); ?></strong></label><br>
		<input type="date" id="fc_tanggal" name="fc_tanggal" value="<?php echo esc_attr( $date ); ?>">
	</p>
	<p>
		<label for="fc_mode"><strong><?php esc_html_e( 'Mode Tes', 'fresh-consultant' ); ?></strong></label><br>
		<select id="fc_mode" name="fc_mode">
			<option value="online" <?php selected( $mode, 'online' ); ?>><?php esc_html_e( 'Online', 'fresh-consultant' ); ?></option>
			<option value="offline" <?php selected( $mode, 'offline' ); ?>><?php esc_html_e( 'Offline', 'fresh-consultant' ); ?></option>
		</select>
	</p>
	<p class="description">
		<?php esc_html_e( 'Foto pelatihan diambil dari Featured Image. Kategori diambil dari taxonomy Kategori Sertifikasi.', 'fresh-consultant' ); ?>
	</p>
	<?php
}

/**
 * Save the meta box values.
 *
 * @param int $post_id Post ID.
 */
function fresh_consultant_save_sertifikasi_meta( $post_id ) {
	if ( ! isset( $_POST['fc_sertifikasi_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_sertifikasi_nonce'] ) ), 'fc_sertifikasi_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['fc_lokasi'] ) ) {
		update_post_meta( $post_id, '_fc_lokasi', sanitize_text_field( wp_unslash( $_POST['fc_lokasi'] ) ) );
	}

	if ( isset( $_POST['fc_tanggal'] ) ) {
		update_post_meta( $post_id, '_fc_tanggal', sanitize_text_field( wp_unslash( $_POST['fc_tanggal'] ) ) );
	}

	if ( isset( $_POST['fc_mode'] ) ) {
		$mode = 'offline' === $_POST['fc_mode'] ? 'offline' : 'online';
		update_post_meta( $post_id, '_fc_mode', $mode );
	}
}
add_action( 'save_post_sertifikasi', 'fresh_consultant_save_sertifikasi_meta' );

/**
 * Helper: get a formatted Indonesian date from the stored value.
 *
 * @param string $date Stored date (Y-m-d).
 * @return string
 */
function fresh_consultant_format_date( $date ) {
	if ( ! $date ) {
		return '';
	}

	$timestamp = strtotime( $date );

	return $timestamp ? date_i18n( 'j F Y', $timestamp ) : '';
}
