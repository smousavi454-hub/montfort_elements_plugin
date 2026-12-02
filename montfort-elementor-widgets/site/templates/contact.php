<?php
/**
 * Contact page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'Contact — engineering, service and sales',
	'Contact PIONER: request a quote, discuss a service agreement or reach a regional office.',
	mt_img_url( 'power-substation' )
);

$mt_offices = mt_config( 'offices', array() );
$mt_contact = mt_config( 'contact', array() );

$mt_view = 'contact';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'Contact',
			'title'   => 'Start with the duty, not the paperwork.',
			'lead'    => 'Send the operating case, the constraint or the problem. A response comes from an engineer, not a call centre.',
			'image'   => 'power-substation',
			'crumb'   => 'Contact',
			'meta'    => array(
				'Response' => '1 business day',
				'Hours'    => $mt_contact['hours'],
				'Service'  => '24 h emergency line',
			),
		),
	)
);
?>

<section class="mt-section" data-section="Contact form">
	<div class="mt-shell mt-form-layout">
		<div class="mt-form-layout__intro">
			<p class="mt-eyebrow">Send an inquiry</p>
			<h2 class="mt-title">Tell us what the equipment has to do.</h2>
			<p class="mt-body">Useful details: medium, flow, pressure, temperature, site conditions, required delivery and the standard the plant works to. If some are unknown, say so — we will help define them.</p>

			<dl class="mt-contact-list">
				<div>
					<dt class="mt-mono">Phone</dt>
					<dd><a href="tel:<?php echo esc_attr( $mt_contact['phone_href'] ); ?>"><?php echo esc_html( $mt_contact['phone'] ); ?></a></dd>
				</div>
				<div>
					<dt class="mt-mono">General</dt>
					<dd><a href="mailto:<?php echo esc_attr( $mt_contact['email'] ); ?>"><?php echo esc_html( $mt_contact['email'] ); ?></a></dd>
				</div>
				<div>
					<dt class="mt-mono">Sales</dt>
					<dd><a href="mailto:<?php echo esc_attr( $mt_contact['sales_email'] ); ?>"><?php echo esc_html( $mt_contact['sales_email'] ); ?></a></dd>
				</div>
				<div>
					<dt class="mt-mono">Head office</dt>
					<dd><?php echo esc_html( $mt_contact['address'] ); ?></dd>
				</div>
			</dl>
		</div>

		<div class="mt-form-layout__form">
			<?php
			$mt_service = isset( $_GET['service'] ) ? sanitize_text_field( wp_unslash( $_GET['service'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
			mt_partial(
				'contact-form',
				array(
					'args' => array(
						'subject' => $mt_service ? 'Service inquiry — ' . $mt_service : '',
						'type'    => $mt_service ? 'Service & maintenance' : 'General inquiry',
					),
				)
			);
			?>
		</div>
	</div>
</section>

<section class="mt-section mt-section--alt" data-section="Offices">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '02',
				'label' => 'Offices & representatives',
				'title' => 'Four hubs, one engineering standard.',
			)
		);
		?>
		<div class="mt-offices">
			<?php foreach ( $mt_offices as $office ) : ?>
				<div class="mt-office reveal">
					<p class="mt-mono mt-office__coords"><?php echo esc_html( $office['coords'] ); ?></p>
					<h3><?php echo esc_html( $office['city'] ); ?></h3>
					<p class="mt-office__role"><?php echo esc_html( $office['role'] ); ?></p>
					<address>
						<?php echo esc_html( $office['address'] ); ?><br>
						<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $office['phone'] ) ); ?>"><?php echo esc_html( $office['phone'] ); ?></a><br>
						<a href="mailto:<?php echo esc_attr( $office['email'] ); ?>"><?php echo esc_html( $office['email'] ); ?></a>
					</address>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mt-section" data-section="Location">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'label' => 'Head office',
				'title' => 'Yekaterinburg, Russia.',
			)
		);
		?>
		<div class="mt-map" role="img" aria-label="Schematic map showing head office and regional hubs">
			<div class="mt-map__grid" aria-hidden="true"></div>
			<?php
			$mt_nodes = array(
				array( 'Yekaterinburg', '56.8° N', '34%', '38%', true ),
				array( 'Moscow', '55.7° N', '22%', '46%', false ),
				array( 'Minsk', '53.9° N', '15%', '52%', false ),
				array( 'Almaty', '43.2° N', '58%', '62%', false ),
			);
			foreach ( $mt_nodes as $node ) :
				?>
				<span class="mt-map__node<?php echo $node[4] ? ' is-hq' : ''; ?>" style="--x:<?php echo esc_attr( $node[2] ); ?>;--y:<?php echo esc_attr( $node[3] ); ?>">
					<i aria-hidden="true"></i>
					<b><?php echo esc_html( $node[0] ); ?></b>
					<small class="mt-mono"><?php echo esc_html( $node[1] ); ?></small>
				</span>
			<?php endforeach; ?>
			<p class="mt-mono mt-map__note">Map placeholder — replace with an interactive map embed.</p>
		</div>
	</div>
</section>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
