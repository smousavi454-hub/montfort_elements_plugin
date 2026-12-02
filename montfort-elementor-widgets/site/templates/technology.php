<?php
/**
 * Technology & innovation page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'Technology — digital twin, simulation and predictive maintenance',
	'Digital twin, CFD and FEA simulation, predictive maintenance, industrial IoT and monitoring for rotating equipment.',
	mt_img_url( 'data-center' )
);

$mt_tech = mt_config( 'technology', array() );

$mt_view = 'technology';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'Technology & innovation',
			'title'   => 'The machine and its model, delivered together.',
			'lead'    => 'Simulation decides the design, monitoring proves it in service, and both use the same model. This is how equipment stops being a black box after handover.',
			'image'   => 'data-center',
			'crumb'   => 'Technology',
			'meta'    => array(
				'Discipline' => 'Digital engineering',
				'Delivered'  => 'Model + baseline with every unit',
				'Data'       => 'On customer infrastructure',
			),
		),
	)
);
?>

<section class="mt-section" data-section="Digital twin">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '01',
				'label' => 'Physical / digital',
				'title' => 'Move the slider: the same machine, instrumented.',
				'lead'  => 'The overlay is the digital twin view — sensor channels, thermal map and predicted wear on the equipment you can see.',
			)
		);
		?>

		<div class="mt-scrub" data-scrub>
			<div class="mt-scrub__stage">
				<?php echo mt_img( 'turbine-hall', 'Installed steam turbine in a plant hall', array( 'sizes' => '(max-width: 900px) 100vw, 1200px' ) ); // phpcs:ignore ?>

				<div class="mt-scrub__overlay" data-scrub-overlay aria-hidden="true">
					<?php echo mt_img( 'turbine-hall', '', array( 'sizes' => '(max-width: 900px) 100vw, 1200px' ) ); // phpcs:ignore ?>
					<div class="mt-scrub__tint"></div>
					<div class="mt-scrub__mesh"></div>
					<span class="mt-scrub__dot" style="--x:26%;--y:38%"><i></i><b class="mt-mono">BRG-01 · 62 °C</b></span>
					<span class="mt-scrub__dot" style="--x:48%;--y:56%"><i></i><b class="mt-mono">VIB · 2.1 mm/s</b></span>
					<span class="mt-scrub__dot" style="--x:67%;--y:34%"><i></i><b class="mt-mono">ΔP · 0.4 bar</b></span>
					<span class="mt-scrub__dot" style="--x:80%;--y:64%"><i></i><b class="mt-mono">EFF · 88.4%</b></span>
				</div>
			</div>

			<div class="mt-scrub__control">
				<label class="mt-mono" for="mt-scrub-range">Physical</label>
				<input id="mt-scrub-range" type="range" min="0" max="100" value="52" step="1" data-scrub-input aria-label="Reveal digital twin overlay">
				<span class="mt-mono">Digital twin</span>
			</div>
		</div>
	</div>
</section>

<section class="mt-section mt-section--alt" data-section="Capabilities">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '02',
				'label' => 'Six capabilities',
				'title' => 'What the digital layer actually does.',
				'lead'  => 'Each capability has a defined deliverable and a measurable output — not a platform licence.',
			)
		);
		?>
		<div class="mt-tech-grid">
			<?php foreach ( $mt_tech as $i => $item ) : ?>
				<article class="mt-tech-card reveal" id="<?php echo esc_attr( $item['key'] ); ?>">
					<div class="mt-tech-card__media">
						<?php echo mt_img( $item['image'], $item['title'], array( 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
					</div>
					<div class="mt-tech-card__body">
						<p class="mt-mono"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></p>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p><?php echo esc_html( $item['text'] ); ?></p>
						<ul class="mt-tech-card__metrics">
							<?php foreach ( $item['metrics'] as $metric ) : ?>
								<li class="mt-mono"><?php echo esc_html( $metric ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mt-section" data-section="R&amp;D">
	<div class="mt-shell mt-split">
		<div class="mt-split__text">
			<p class="mt-eyebrow">Research &amp; development</p>
			<h2 class="mt-title">Test data beats opinion.</h2>
			<p class="mt-body">Our development work is organised around the test bench: a new blade profile, seal arrangement or control strategy is only adopted after it has been measured. Current programmes cover hydrogen-rich gas compression, part-load steam turbine efficiency and bearing wear prediction.</p>
			<p class="mt-body">Customers join these programmes as pilot sites. The equipment is instrumented at our cost, and the resulting data is shared with the plant engineering team.</p>
			<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">Discuss a pilot project<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
		<figure class="mt-split__media">
			<?php echo mt_img( 'control-room', 'Plant control room with monitoring consoles', array( 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
			<figcaption class="mt-mono">Control room · fleet monitoring</figcaption>
		</figure>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'Put your fleet on a measurable baseline.', 'text' => 'We can instrument an existing machine and deliver its first calibrated model.', 'label' => 'Talk to the digital team' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
