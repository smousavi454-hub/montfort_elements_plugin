<?php
/**
 * About page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'About PIONER — engineering, manufacturing and service',
	'Company overview, mission, history, values and leadership of PIONER Industrial Engineering.',
	mt_img_url( 'refinery-night' )
);

$mt_caps     = mt_config( 'capabilities', array() );
$mt_values   = mt_config( 'values', array() );
$mt_history  = mt_config( 'history', array() );
$mt_leaders  = mt_config( 'leadership', array() );
$mt_standards = mt_config( 'standards', array() );

$mt_view = 'about';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'Company',
			'title'   => 'A single organisation for engineering, manufacturing and service.',
			'lead'    => 'Founded in 1997, PIONER builds and maintains the rotating equipment behind power generation, oil and gas, petrochemical and heavy industry.',
			'image'   => 'refinery-night',
			'crumb'   => 'About us',
			'meta'    => array(
				'Founded'  => mt_config( 'brand.founded', '1997' ),
				'Based in' => 'Yekaterinburg, Russia',
				'Team'     => '310+ specialists',
			),
		),
	)
);
?>

<section class="mt-section" data-section="Overview">
	<div class="mt-shell mt-split">
		<div class="mt-split__text reveal">
			<div class="mt-section-head__meta">
				<span class="mt-index">01</span>
				<span class="mt-eyebrow">Overview</span>
			</div>
			<h2 class="mt-title">We answer for the machine, not just the drawing.</h2>
			<p class="mt-body">
				PIONER began as a machine repair workshop and grew into an engineering and manufacturing company because customers kept asking the same question: who is responsible when the equipment does not perform? Our answer was to keep design, production and field service in one organisation.
			</p>
			<p class="mt-body">
				Today we supply gas and steam turbines, compressors, pumps, heat exchangers and power generation packages, and we maintain them through their service life. The production floor, the calculation office and the commissioning team share one document system, so a tolerance agreed at the design review is the tolerance measured on the floor.
			</p>
		</div>
		<figure class="mt-split__media reveal">
			<?php echo mt_img( 'turbine-hall', 'Turbine hall with installed generating units', array( 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
			<figcaption class="mt-mono">Turbine hall · 120 MW condensing unit</figcaption>
		</figure>
	</div>
</section>

<section class="mt-section mt-section--tight" data-section="Mission">
	<div class="mt-shell">
		<div class="mt-panels">
			<div class="mt-panel reveal">
				<p class="mt-eyebrow">Mission</p>
				<h3>Make industrial equipment behave predictably for its whole service life.</h3>
				<p>We design for the operating envelope, test against it, and then keep measuring it in service. Reliability is an engineering output, not a promise.</p>
			</div>
			<div class="mt-panel reveal">
				<p class="mt-eyebrow">Vision</p>
				<h3>A digital record for every machine in operation.</h3>
				<p>Each unit we deliver leaves with a calibrated model and a baseline. Over time that record becomes the most useful document the plant owns.</p>
			</div>
		</div>
	</div>
</section>

<section class="mt-section" data-section="History">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '02',
				'label' => 'History',
				'title' => 'From a repair workshop to a manufacturing company.',
			)
		);
		?>
		<ol class="mt-timeline">
			<?php foreach ( $mt_history as $item ) : ?>
				<li class="mt-timeline__item reveal">
					<span class="mt-timeline__year"><?php echo esc_html( $item[0] ); ?></span>
					<span class="mt-timeline__text"><?php echo esc_html( $item[1] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="mt-section mt-section--alt" data-section="Values">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '03',
				'label' => 'Core values',
				'title' => 'How the work is actually done.',
			)
		);
		?>
		<div class="mt-values">
			<?php foreach ( $mt_values as $i => $value ) : ?>
				<div class="mt-value reveal">
					<span class="mt-mono"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3><?php echo esc_html( $value[0] ); ?></h3>
					<p><?php echo esc_html( $value[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mt-section" data-section="Leadership">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '04',
				'label' => 'Leadership',
				'title' => 'Who is accountable for what.',
				'lead'  => 'Role mandates rather than photographs: the company adds names and biographies as it publishes them.',
			)
		);
		?>
		<div class="mt-leaders">
			<?php foreach ( $mt_leaders as $leader ) : ?>
				<div class="mt-leader reveal">
					<span class="mt-leader__mark" aria-hidden="true"></span>
					<h3><?php echo esc_html( $leader[0] ); ?></h3>
					<p><?php echo esc_html( $leader[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mt-section mt-section--alt" data-section="Capability">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '05',
				'label' => 'Engineering expertise',
				'title' => 'The disciplines behind every contract.',
			)
		);
		?>
		<div class="mt-caps mt-caps--compact">
			<?php foreach ( $mt_caps as $i => $cap ) : ?>
				<div class="mt-cap">
					<div class="mt-cap__top">
						<span class="mt-mono"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<?php echo mt_icon( $cap[2], 'mt-cap__icon' ); // phpcs:ignore ?>
					</div>
					<h3 class="mt-cap__title"><?php echo esc_html( $cap[0] ); ?></h3>
					<p class="mt-cap__text"><?php echo esc_html( $cap[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mt-section" id="quality" data-section="Quality">
	<div class="mt-shell mt-split">
		<div class="mt-split__text">
			<div class="mt-section-head__meta">
				<span class="mt-index">06</span>
				<span class="mt-eyebrow">Standards &amp; certification</span>
			</div>
			<h2 class="mt-title">Quality commitment.</h2>
			<p class="mt-body">
				Every order carries an inspection and test plan agreed with the customer before manufacturing starts. Material certificates, dimensional records and test results are compiled into the handover dossier.
			</p>
			<p class="mt-body">
				Our quality management system is certified to ISO 9001:2015. Design and fabrication practice follows the reference standards below, applied according to the equipment type and the customer specification.
			</p>
		</div>
		<ul class="mt-standards">
			<?php foreach ( $mt_standards as $standard ) : ?>
				<li>
					<span class="mt-standards__code"><?php echo esc_html( $standard[0] ); ?></span>
					<span class="mt-standards__desc"><?php echo esc_html( $standard[1] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'Talk to the team behind the equipment.', 'text' => 'Engineering, service and commercial contacts in one place.', 'label' => 'Contact us' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
