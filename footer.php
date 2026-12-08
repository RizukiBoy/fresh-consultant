<?php
/**
 * Site footer.
 *
 * @package Fresh_Consultant
 */

$footer_links = array(
	array( 'label' => __( 'Beranda', 'fresh-consultant' ), 'url' => home_url( '/' ) ),
	array( 'label' => __( 'Tentang Kami', 'fresh-consultant' ), 'url' => home_url( '/tentang-kami/' ) ),
	array( 'label' => __( 'Pelatihan', 'fresh-consultant' ), 'url' => home_url( '/pelatihan/' ) ),
	array( 'label' => __( 'Artikel', 'fresh-consultant' ), 'url' => home_url( '/artikel/' ) ),
	array( 'label' => __( 'Aktivitas', 'fresh-consultant' ), 'url' => home_url( '/aktivitas/' ) ),
	array( 'label' => __( 'Kontak', 'fresh-consultant' ), 'url' => home_url( '/kontak/' ) ),
);

$phone = '(0274) 422-1986';
$email = 'fresh_consultant@yahoo.com';
?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-col footer-col--brand">
				<div class="footer-logo">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<span class="footer-logo__text"><?php bloginfo( 'name' ); ?></span>
					<?php endif; ?>
				</div>

				<p class="footer-company"><?php esc_html_e( 'PT FRESH GALANG MANDIRI', 'fresh-consultant' ); ?></p>
				<p class="footer-address">
					<?php esc_html_e( 'No.41/B1, Perum Nitikan Jaya Residance Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Yogyakarta', 'fresh-consultant' ); ?><br>
					<?php esc_html_e( 'Daerah Istimewa Yogyakarta, Jawa Tengah, Indonesia', 'fresh-consultant' ); ?>
				</p>

				<div class="footer-badges">
					<span class="footer-badge">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M12 2l8 4v6c0 5-3.5 8.5-8 10-4.5-1.5-8-5-8-10V6z"></path>
							<path d="M9 12l2 2 4-4"></path>
						</svg>
						<?php esc_html_e( 'Terdaftar pada ALPK3 Indonesia', 'fresh-consultant' ); ?>
					</span>
					<span class="footer-badge">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="12" cy="8" r="6"></circle>
							<path d="M8.2 13.7L7 22l5-3 5 3-1.2-8.3"></path>
							<path d="M9.5 8l1.7 1.7L14.5 6.5"></path>
						</svg>
						<?php esc_html_e( 'Tersertifikasi ISO', 'fresh-consultant' ); ?>
					</span>
										<span class="footer-badge">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="12" cy="8" r="6"></circle>
							<path d="M8.2 13.7L7 22l5-3 5 3-1.2-8.3"></path>
							<path d="M9.5 8l1.7 1.7L14.5 6.5"></path>
						</svg>
						<?php esc_html_e( 'Tersertifikasi ISO', 'fresh-consultant' ); ?>
					</span>
				</div>
			</div>

			<div class="footer-col">
				<h4 class="footer-title"><?php esc_html_e( 'Navigasi Halaman', 'fresh-consultant' ); ?></h4>
				<ul class="footer-links">
					<?php foreach ( $footer_links as $link ) : ?>
						<li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="footer-col">
				<h4 class="footer-title"><?php esc_html_e( 'Butuh Bantuan', 'fresh-consultant' ); ?></h4>
				<p class="footer-help"><?php esc_html_e( 'Tim kami siap membantu kebutuhan pelatihan dan sertifikasi Anda.', 'fresh-consultant' ); ?></p>
				<ul class="footer-contact">
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L8 9.6a16 16 0 0 0 6 6l1.2-1.2a2 2 0 0 1 2.1-.5c.8.3 1.7.5 2.6.6a2 2 0 0 1 1.7 2z"></path>
						</svg>
						<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
					</li>
					<li>
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<rect x="2" y="4" width="20" height="16" rx="2"></rect>
							<path d="M22 6l-10 7L2 6"></path>
						</svg>
						<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
					</li>
				</ul>
			</div>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="container">
			<p class="footer-copy">
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'PT Fresh Galang Mandiri. All rights reserved.', 'fresh-consultant' ); ?>
			</p>

			<div class="footer-social">
				<a href="#" aria-label="LinkedIn" target="_blank" rel="noopener">
					<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
						<path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3zM9 9h3.8v1.7h.05c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.78 2.65 4.78 6.1V21h-4v-5.5c0-1.31-.02-3-1.83-3-1.83 0-2.11 1.43-2.11 2.9V21H9z"></path>
					</svg>
				</a>
				<a href="#" aria-label="Instagram" target="_blank" rel="noopener">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<rect x="2" y="2" width="20" height="20" rx="5"></rect>
						<circle cx="12" cy="12" r="4"></circle>
						<circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"></circle>
					</svg>
				</a>
				<a href="#" aria-label="Facebook" target="_blank" rel="noopener">
					<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
						<path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12z"></path>
					</svg>
				</a>
				<a href="#" aria-label="YouTube" target="_blank" rel="noopener">
					<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
						<path d="M23 12s0-3.2-.4-4.7a2.5 2.5 0 0 0-1.7-1.7C19.4 5.2 12 5.2 12 5.2s-7.4 0-8.9.4A2.5 2.5 0 0 0 1.4 7.3C1 8.8 1 12 1 12s0 3.2.4 4.7a2.5 2.5 0 0 0 1.7 1.7c1.5.4 8.9.4 8.9.4s7.4 0 8.9-.4a2.5 2.5 0 0 0 1.7-1.7C23 15.2 23 12 23 12zM9.75 15.02V8.98L15 12l-5.25 3.02z"></path>
					</svg>
				</a>
				<a href="#" aria-label="TikTok" target="_blank" rel="noopener">
					<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
						<path d="M16.6 5.82A5.6 5.6 0 0 0 15.6 3h-3.1v12.1a2.6 2.6 0 1 1-2.2-2.57V9.4a5.7 5.7 0 1 0 5.3 5.69V8.9a8.7 8.7 0 0 0 4.3 1.15V6.9a5.6 5.6 0 0 1-3.3-1.08z"></path>
					</svg>
				</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
