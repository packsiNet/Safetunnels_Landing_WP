<?php
/**
 * Template Name: SafeTunnels — Download
 *
 * @package SafeTunnels
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="content">
	<?php
	get_template_part(
		'template-parts/site/page-hero',
		null,
		array(
			'eyebrow'  => __( 'Download', 'safetunnels' ),
			'title'    => sprintf(
				/* translators: %s: app name. */
				__( 'Download %s for Android', 'safetunnels' ),
				safetunnels_opt( 'app_name' )
			),
			'subtitle' => __( 'Install SafeTunnels from Google Play. Free plan, unlimited bandwidth for supported apps, no account and no credit card.', 'safetunnels' ),
			'actions'  => array(
				array(
					'class'    => 'btn-main btn-play',
					'image'    => safetunnels_asset( 'img/google-play.svg' ),
					'label'    => __( 'Download from Google Play', 'safetunnels' ),
					'url'      => safetunnels_google_play_url(),
					'external' => true,
					'package'  => safetunnels_opt( 'apk_package' ),
				),
			),
		)
	);

	get_template_part( 'template-parts/tunnels/devices' );
	get_template_part( 'template-parts/tunnels/steps' );
	?>

	<section id="install-notes">
		<div class="inner">
			<?php
			safetunnels_section_head(
				__( 'Installing SafeTunnels', 'safetunnels' ),
				esc_html__( 'What Android will ask you', 'safetunnels' ),
				esc_html__( 'Install from Google Play and approve the VPN permission when you first connect.', 'safetunnels' )
			);
			?>

			<div class="why-grid">
				<div class="why-card">
					<div class="why-ico"><?php safetunnels_icon( 'ti-file-download' ); ?></div>
					<h3><?php esc_html_e( '1 · Install from Google Play', 'safetunnels' ); ?></h3>
					<p><?php esc_html_e( 'Open the SafeTunnels listing in Google Play and tap Install.', 'safetunnels' ); ?></p>
				</div>
				<div class="why-card">
					<div class="why-ico"><?php safetunnels_icon( 'ti-settings-check' ); ?></div>
					<h3><?php esc_html_e( '2 · Open SafeTunnels', 'safetunnels' ); ?></h3>
					<p><?php esc_html_e( 'Open the app and choose whether to create or restore an account.', 'safetunnels' ); ?></p>
				</div>
				<div class="why-card">
					<div class="why-ico"><?php safetunnels_icon( 'ti-shield-lock' ); ?></div>
					<h3><?php esc_html_e( '3 · Approve the VPN prompt', 'safetunnels' ); ?></h3>
					<p><?php esc_html_e( 'On first connect, Android asks to allow a VPN connection. This is the standard VpnService prompt every VPN app must request.', 'safetunnels' ); ?></p>
				</div>
			</div>
		</div>
	</section>

	<?php
	get_template_part( 'template-parts/tunnels/pricing' );
	get_template_part( 'template-parts/tunnels/cta' );
	?>
</main>

<?php
get_footer();
