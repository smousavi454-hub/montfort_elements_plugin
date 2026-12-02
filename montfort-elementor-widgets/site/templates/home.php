<?php
/**
 * Homepage.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'Powering industry. Engineering the future.',
	'PIONER engineers and manufactures gas and steam turbines, compressors, pumps and power generation equipment for energy and heavy industry.',
	mt_img_url( 'hero-power-plant' )
);

$mt_stats     = mt_config( 'stats', array() );
$mt_caps      = mt_config( 'capabilities', array() );
$mt_tech      = mt_config( 'technology', array() );
$mt_quality   = mt_config( 'quality', array() );
$mt_products  = mt_posts( 'mt_product', 6 );
$mt_projects  = mt_posts( 'mt_project', 3 );
$mt_articles  = mt_posts( 'mt_article', 3 );
$mt_areas     = mt_config( 'nav.0.mega' );

$mt_view = 'home';

ob_start();
?>

<!-- 01 · Hero -->
<section class="mt-hero" data-hero data-section="Overview">
	<div class="mt-hero__media" aria-hidden="true">
		<?php echo mt_img( 'hero-power-plant', '', array( 'eager' => true, 'sizes' => '100vw', 'class' => 'mt-hero__img' ) ); // phpcs:ignore ?>
	</div>
	<div class="mt-hero__grade" aria-hidden="true"></div>
	<div class="mt-hero__grid" aria-hidden="true"></div>

	<div class="mt-shell mt-hero__inner">
		<div class="mt-hero__top">
			<p class="mt-mono">Est. <?php echo esc_html( mt_config( 'brand.founded', '1997' ) ); ?> — 42 countries</p>
			<p class="mt-mono mt-hero__top-right">ISO 9001 · IEC · API</p>
		</div>

		<div class="mt-hero__body">
			<h1 class="mt-hero__title">
				<span class="mt-hero__line">Powering industry.</span>
				<span class="mt-hero__line mt-hero__line--accent">Engineering the future.</span>
			</h1>

			<div class="mt-hero__foot">
				<p class="mt-hero__lead">
					Advanced engineering, energy technology and high-performance industrial systems — designed, manufactured and serviced by one team.
				</p>
				<div class="mt-hero__actions">
					<a class="mt-btn mt-btn--lg" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">
						Explore our solutions<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?>
					</a>
					<a class="mt-btn mt-btn--ghost mt-btn--lg" href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">
						Discover our projects
					</a>
				</div>
			</div>
		</div>
	</div>

	<div class="mt-hero__scroll" aria-hidden="true">
		<span class="mt-mono">Scroll to initialize</span>
		<span class="mt-hero__scroll-line"></span>
	</div>

	<div class="mt-shell">
		<dl class="mt-hero__stats">
			<?php foreach ( array_slice( $mt_stats, 0, 4 ) as $stat ) : ?>
				<div class="mt-hero__stat">
					<dt class="mt-mono"><?php echo esc_html( $stat['label'] ); ?></dt>
					<dd><span class="mt-count" data-count="<?php echo esc_attr( $stat['value'] ); ?>"><?php echo esc_html( $stat['value'] ); ?></span><span class="mt-hero__stat-suffix"><?php echo esc_html( $stat['suffix'] ); ?></span></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<!-- 02 · Company introduction -->
<section class="mt-section" data-section="Who we are">
	<div class="mt-shell mt-intro">
		<div class="mt-intro__text reveal">
			<div class="mt-section-head__meta">
				<span class="mt-index">01</span>
				<span class="mt-eyebrow">Who we are</span>
			</div>
			<h2 class="mt-title">Engineering excellence.<br>Industrial innovation.</h2>
			<p class="mt-lead">
				PIONER designs, manufactures and services the rotating equipment that energy and heavy industry depend on — gas and steam turbines, compressors, pumps and complete power generation packages.
			</p>
			<p class="mt-body">
				Engineering, manufacturing and service sit in the same company, which means one team answers for the thermal design, the machining tolerance and the machine's behaviour ten years after handover. We work from the duty, not from a catalogue: every project starts with a heat and mass balance and ends with a performance test.
			</p>
			<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'about' ) ); ?>">More about the company<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>

		<figure class="mt-intro__media reveal">
			<?php echo mt_img( 'turbine-rotor', 'Axial compressor rotor during assembly', array( 'sizes' => '(max-width: 900px) 100vw, 45vw' ) ); // phpcs:ignore ?>
			<figcaption class="mt-mono">
				<span>Rotor assembly</span>
				<span>Production facility, Yekaterinburg</span>
			</figcaption>
		</figure>
	</div>
</section>

<!-- 03 · Business areas -->
<section class="mt-section mt-section--tight" data-section="Business areas">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index'      => '02',
				'label'      => 'Core business',
				'title'      => 'Equipment for the industries that cannot stop.',
				'lead'       => 'Six product lines, one engineering organisation. Each line is delivered with its own control system, documentation and service plan.',
				'link'       => mt_page_url( 'products' ),
				'link_label' => 'All products',
			)
		);
		?>

		<div class="mt-areas">
			<?php
			$mt_area_images = array( 'turbine-rotor', 'compressor', 'pumps', 'turbine-hall', 'plant-pipes', 'data-center' );
			$mt_area_links  = array(
				'products/?category=gas-steam-turbines',
				'products/?category=industrial-compressors',
				'products/?category=pumps-fluid-systems',
				'products/?category=power-generation',
				'products/?category=industrial-engineering',
				'products/?category=automation-digital',
			);
			$mt_i = 0;
			foreach ( $mt_areas['columns'] as $column ) :
				foreach ( $column['items'] as $item ) :
					$mt_img_key = $mt_area_images[ $mt_i % 6 ];
					$mt_url     = $mt_area_links[ $mt_i % 6 ];
					$mt_i++;
					?>
					<a class="mt-area reveal" href="<?php echo esc_url( mt_link( $mt_url ) ); ?>">
						<span class="mt-area__media">
							<?php echo mt_img( $mt_img_key, $item[0], array( 'sizes' => '(max-width: 900px) 100vw, 33vw' ) ); // phpcs:ignore ?>
							<span class="mt-scan" aria-hidden="true"></span>
						</span>
						<span class="mt-area__body">
							<span class="mt-mono mt-area__index"><?php echo esc_html( str_pad( (string) $mt_i, 2, '0', STR_PAD_LEFT ) ); ?></span>
							<span class="mt-area__title"><?php echo esc_html( $item[0] ); ?></span>
							<span class="mt-area__link">Explore<?php echo mt_icon( 'arrow-up-right' ); // phpcs:ignore ?></span>
						</span>
					</a>
					<?php
				endforeach;
			endforeach;
			?>
		</div>
	</div>
</section>

<!-- 04 · Featured products -->
<section class="mt-section mt-section--flush" data-section="Products">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index'      => '03',
				'label'      => 'Specification matrix',
				'title'      => 'Featured equipment.',
				'lead'       => 'Indicative figures, confirmed against the project duty at proposal stage. Every unit ships with its own datasheet.',
				'link'       => mt_page_url( 'products' ),
				'link_label' => 'Product catalogue',
			)
		);
		?>
	</div>

	<div class="mt-rail-wrap">
		<div class="mt-rail" data-rail>
			<?php
			if ( $mt_products->have_posts() ) :
				while ( $mt_products->have_posts() ) :
					$mt_products->the_post();
					mt_partial( 'card-product', array( 'post' => get_post(), 'variant' => 'strip' ) );
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
		<div class="mt-shell mt-rail__controls">
			<div class="mt-rail__buttons">
				<button class="mt-icon-btn mt-icon-btn--bordered" type="button" data-rail-prev aria-label="Previous products">
					<?php echo mt_icon( 'arrow-left' ); // phpcs:ignore ?>
				</button>
				<button class="mt-icon-btn mt-icon-btn--bordered" type="button" data-rail-next aria-label="Next products">
					<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?>
				</button>
			</div>
			<p class="mt-mono mt-rail__hint">Drag or use arrow keys to browse the catalogue</p>
		</div>
	</div>
</section>

<!-- 05 · Capabilities -->
<section class="mt-section" data-section="Capabilities">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index'      => '04',
				'label'      => 'Engineering capability',
				'title'      => 'Eight disciplines, one accountable team.',
				'lead'       => 'Design, manufacturing and field service are not subcontracted into separate silos. The engineer who signs the calculation also signs the test report.',
			)
		);
		?>
		<div class="mt-caps">
			<?php foreach ( $mt_caps as $i => $cap ) : ?>
				<div class="mt-cap reveal">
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

<!-- 06 · Featured projects -->
<section class="mt-section mt-section--alt" data-section="Projects">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index'      => '05',
				'label'      => 'Selected work',
				'title'      => 'Projects measured in megawatts and uptime.',
				'lead'       => 'A dossier for every project: scope, constraints, what was actually delivered and how it was measured.',
				'link'       => mt_page_url( 'projects' ),
				'link_label' => 'All projects',
			)
		);
		?>
		<div class="mt-projects">
			<?php
			$mt_p_index = 0;
			if ( $mt_projects->have_posts() ) :
				while ( $mt_projects->have_posts() ) :
					$mt_projects->the_post();
					mt_partial( 'card-project', array( 'post' => get_post(), 'size' => 0 === $mt_p_index ? 'wide' : 'stack' ) );
					$mt_p_index++;
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<!-- 07 · Technology -->
<section class="mt-section" data-section="Technology">
	<div class="mt-shell mt-tech">
		<div class="mt-tech__text reveal">
			<div class="mt-section-head__meta">
				<span class="mt-index">06</span>
				<span class="mt-eyebrow">Technology &amp; innovation</span>
			</div>
			<h2 class="mt-title">A digital twin for every machine we ship.</h2>
			<p class="mt-lead">
				Simulation decides the design; monitoring proves it in service. The same model follows the machine from the drawing board to the plant floor.
			</p>
			<ul class="mt-tech__list">
				<?php foreach ( array_slice( $mt_tech, 0, 3 ) as $item ) : ?>
					<li>
						<span class="mt-mono"><?php echo esc_html( strtoupper( substr( $item['key'], 0, 3 ) ) ); ?></span>
						<span>
							<strong><?php echo esc_html( $item['title'] ); ?></strong>
							<?php echo esc_html( $item['text'] ); ?>
						</span>
					</li>
				<?php endforeach; ?>
			</ul>
			<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'technology' ) ); ?>">Technology overview<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>

		<div class="mt-tech__media reveal">
			<?php echo mt_img( 'data-center', 'Monitoring platform infrastructure', array( 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
			<div class="mt-tech__panel">
				<p class="mt-mono">Digital twin / live</p>
				<dl>
					<div><dt>Model fidelity</dt><dd>±2.5%</dd></div>
					<div><dt>Sensor channels</dt><dd>480</dd></div>
					<div><dt>Prediction lead</dt><dd>21 d</dd></div>
				</dl>
				<p class="mt-mono mt-tech__panel-note">Turbine GT-250 · Unit 04 · Surgut</p>
			</div>
		</div>
	</div>
</section>

<!-- 08 · Statistics -->
<section class="mt-stats" data-section="By the numbers">
	<div class="mt-shell">
		<div class="mt-stats__head">
			<p class="mt-eyebrow">By the numbers</p>
			<p class="mt-mono">Figures shown are editable placeholders</p>
		</div>
		<dl class="mt-stats__grid">
			<?php foreach ( $mt_stats as $stat ) : ?>
				<div class="mt-stats__item">
					<dd>
						<span class="mt-count" data-count="<?php echo esc_attr( $stat['value'] ); ?>"><?php echo esc_html( $stat['value'] ); ?></span><span class="mt-stats__suffix"><?php echo esc_html( $stat['suffix'] ); ?></span>
					</dd>
					<dt class="mt-mono"><?php echo esc_html( $stat['label'] ); ?></dt>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<!-- 09 · Quality & sustainability -->
<section class="mt-section" data-section="Quality">
	<div class="mt-shell mt-quality">
		<div class="mt-quality__intro reveal">
			<div class="mt-section-head__meta">
				<span class="mt-index">07</span>
				<span class="mt-eyebrow">Quality &amp; sustainability</span>
			</div>
			<h2 class="mt-title">Built to be inspected.</h2>
			<p class="mt-lead">
				Quality is a documented sequence, not a final check. Each machine carries an inspection and test plan that the customer can audit at any stage.
			</p>
			<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'about' ) ); ?>#quality">Standards &amp; certifications<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
		<div class="mt-quality__grid">
			<?php foreach ( $mt_quality as $item ) : ?>
				<div class="mt-quality__item reveal">
					<?php echo mt_icon( $item[2], 'mt-quality__icon' ); // phpcs:ignore ?>
					<h3><?php echo esc_html( $item[0] ); ?></h3>
					<p><?php echo esc_html( $item[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 10 · News -->
<section class="mt-section mt-section--alt" data-section="Insights">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index'      => '08',
				'label'      => 'News &amp; insights',
				'title'      => 'Engineering notes from the field.',
				'lead'       => 'Articles on equipment behaviour, project delivery and the data behind both.',
				'link'       => mt_page_url( 'news' ),
				'link_label' => 'All insights',
			)
		);
		?>
		<div class="mt-articles">
			<?php
			if ( $mt_articles->have_posts() ) :
				while ( $mt_articles->have_posts() ) :
					$mt_articles->the_post();
					mt_partial( 'card-article', array( 'post' => get_post() ) );
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<?php mt_partial( 'cta' ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
