<?php
/**
 * Services page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'Services — engineering, manufacturing, installation and service',
	'Full lifecycle services for rotating equipment: design, manufacturing, installation, maintenance, inspection, consulting and automation.',
	mt_img_url( 'turbine-hall' )
);

$mt_services = mt_posts( 'mt_service', -1 );

$mt_view = 'services';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'Lifecycle services',
			'title'   => 'From the heat balance to the last spare part.',
			'lead'    => 'Seven services that cover the whole life of a machine. They can be bought as one contract or as a single intervention.',
			'image'   => 'turbine-hall',
			'crumb'   => 'Services',
			'meta'    => array(
				'Scope'        => 'Design → service',
				'Field service' => '24 h mobilisation',
				'Agreements'   => '1 – 10 years',
			),
		),
	)
);
?>

<section class="mt-section" data-section="Services">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '01',
				'label' => 'What we do',
				'title' => 'One organisation, seven connected services.',
				'lead'  => 'Each service is staffed by engineers who also work on the other six, so a service intervention can feed straight back into design.',
			)
		);
		?>
		<div class="mt-services">
			<?php
			$mt_i = 0;
			if ( $mt_services->have_posts() ) :
				while ( $mt_services->have_posts() ) :
					$mt_services->the_post();
					$mt_i++;
					$mt_service = get_post();
					$mt_icon    = get_post_meta( $mt_service->ID, '_mt_icon', true );
					$mt_image   = get_post_meta( $mt_service->ID, '_mt_image', true );
					$mt_bullets = get_post_meta( $mt_service->ID, '_mt_bullets', true );
					?>
					<article class="mt-service reveal" id="<?php echo esc_attr( $mt_service->post_name ); ?>">
						<div class="mt-service__head">
							<span class="mt-mono"><?php echo esc_html( str_pad( (string) $mt_i, 2, '0', STR_PAD_LEFT ) ); ?></span>
							<?php echo mt_icon( $mt_icon ? $mt_icon : 'gauge', 'mt-service__icon' ); // phpcs:ignore ?>
						</div>
						<div class="mt-service__body">
							<h2 class="mt-service__title"><?php echo esc_html( $mt_service->post_title ); ?></h2>
							<p class="mt-service__summary"><?php echo esc_html( $mt_service->post_excerpt ); ?></p>
							<p class="mt-body"><?php echo esc_html( $mt_service->post_content ); ?></p>
							<?php if ( is_array( $mt_bullets ) && $mt_bullets ) : ?>
								<ul class="mt-checklist mt-checklist--tight">
									<?php foreach ( $mt_bullets as $bullet ) : ?>
										<li><?php echo mt_icon( 'check' ); // phpcs:ignore ?><span><?php echo esc_html( $bullet ); ?></span></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>?service=<?php echo esc_attr( $mt_service->post_name ); ?>">Discuss this service<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
						</div>
						<figure class="mt-service__media">
							<?php echo mt_img( $mt_image ? $mt_image : 'turbine-hall', $mt_service->post_title, array( 'sizes' => '(max-width: 900px) 100vw, 40vw' ) ); // phpcs:ignore ?>
						</figure>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<section class="mt-section mt-section--alt" data-section="Service agreements">
	<div class="mt-shell mt-split">
		<div class="mt-split__text">
			<p class="mt-eyebrow">Long-term agreements</p>
			<h2 class="mt-title">Planned maintenance is cheaper than unplanned stops.</h2>
			<p class="mt-body">A service agreement fixes the response time, the spare parts reserve and the inspection interval before anything fails. Outages are planned around your production calendar, not ours.</p>
			<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">Discuss an agreement<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
		<div class="mt-split__aside">
			<dl class="mt-kv">
				<div><dt class="mt-mono">Response</dt><dd>24 h emergency mobilisation</dd></div>
				<div><dt class="mt-mono">Spares</dt><dd>Reserved stock per machine</dd></div>
				<div><dt class="mt-mono">Monitoring</dt><dd>Included from year one</dd></div>
				<div><dt class="mt-mono">Reporting</dt><dd>Quarterly engineering review</dd></div>
			</dl>
		</div>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'Scope a service package for your fleet.', 'text' => 'Send the machine list and duty profile; we will return an inspection plan and a service schedule.', 'label' => 'Contact service team' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
