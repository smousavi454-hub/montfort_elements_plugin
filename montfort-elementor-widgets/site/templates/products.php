<?php
/**
 * Product catalogue with category filtering and search.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'Products — turbines, compressors, pumps and power systems',
	'Product catalogue: gas and steam turbines, process compressors, pumps, heat exchangers, generators and digital monitoring.',
	mt_img_url( 'turbine-rotor' )
);

$mt_cat  = isset( $_GET['category'] ) ? sanitize_key( wp_unslash( $_GET['category'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$mt_q    = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$mt_terms = get_terms(
	array(
		'taxonomy'   => 'mt_product_cat',
		'hide_empty' => false,
	)
);

$mt_args = array();
if ( $mt_cat ) {
	$mt_args['tax_query'] = array(
		array(
			'taxonomy' => 'mt_product_cat',
			'field'    => 'slug',
			'terms'    => $mt_cat,
		),
	);
}
if ( $mt_q ) {
	$mt_args['s'] = $mt_q;
}

$mt_query  = mt_posts( 'mt_product', -1, $mt_args );
$mt_active = '';
if ( $mt_cat && ! is_wp_error( $mt_terms ) ) {
	foreach ( $mt_terms as $term ) {
		if ( $term->slug === $mt_cat ) {
			$mt_active = $term->name;
		}
	}
}

$mt_view = 'products';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'Catalogue',
			'title'   => 'Equipment engineered to the duty.',
			'lead'    => 'Six product lines, each with a published specification range and a real datasheet. Indicative figures are confirmed against your operating case at proposal stage.',
			'image'   => 'turbine-rotor',
			'crumb'   => 'Products',
			'meta'    => array(
				'Product lines' => '6',
				'Range'         => '0.4 – 250 MW',
				'Standards'     => 'IEC · API · ASME',
			),
		),
	)
);
?>

<section class="mt-section mt-section--tight" data-section="Catalogue">
	<div class="mt-shell">
		<div class="mt-toolbar">
			<div class="mt-chips" role="group" aria-label="Filter by product category">
				<a class="mt-chip<?php echo $mt_cat ? '' : ' is-active'; ?>" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">All products</a>
				<?php if ( ! is_wp_error( $mt_terms ) ) : ?>
					<?php foreach ( $mt_terms as $term ) : ?>
						<a class="mt-chip<?php echo $term->slug === $mt_cat ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'category', $term->slug, mt_page_url( 'products' ) ) ); ?>">
							<?php echo esc_html( $term->name ); ?>
						</a>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>

			<form class="mt-toolbar__search" method="get" action="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">
				<?php if ( $mt_cat ) : ?>
					<input type="hidden" name="category" value="<?php echo esc_attr( $mt_cat ); ?>">
				<?php endif; ?>
				<label class="mt-mono" for="mt-product-search">Search catalogue</label>
				<div class="mt-toolbar__field">
					<input id="mt-product-search" type="search" name="q" value="<?php echo esc_attr( $mt_q ); ?>" placeholder="Turbine, pump, compressor…">
					<button class="mt-icon-btn" type="submit" aria-label="Search products"><?php echo mt_icon( 'search' ); // phpcs:ignore ?></button>
				</div>
			</form>
		</div>

		<div class="mt-results-bar">
			<p class="mt-mono">
				<?php echo esc_html( $mt_active ? $mt_active : 'All products' ); ?> —
				<?php echo esc_html( (string) $mt_query->found_posts ); ?> item<?php echo 1 === $mt_query->found_posts ? '' : 's'; ?>
				<?php if ( $mt_q ) : ?>
					for “<?php echo esc_html( $mt_q ); ?>”
				<?php endif; ?>
			</p>
			<?php if ( $mt_cat || $mt_q ) : ?>
				<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">Clear filters<?php echo mt_icon( 'close' ); // phpcs:ignore ?></a>
			<?php endif; ?>
		</div>

		<?php if ( $mt_query->have_posts() ) : ?>
			<div class="mt-product-grid">
				<?php
				while ( $mt_query->have_posts() ) :
					$mt_query->the_post();
					mt_partial( 'card-product', array( 'post' => get_post() ) );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="mt-empty">
				<p class="mt-mono">No results</p>
				<h2>Nothing matches this filter yet.</h2>
				<p>Try another category, or tell us the duty and we will propose a configuration.</p>
				<div class="mt-empty__actions">
					<a class="mt-btn" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">Reset filters</a>
					<a class="mt-btn mt-btn--ghost" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">Request a proposal</a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="mt-section mt-section--alt" data-section="Specification help">
	<div class="mt-shell mt-split">
		<div class="mt-split__text">
			<p class="mt-eyebrow">Selection support</p>
			<h2 class="mt-title">Not sure which frame fits the duty?</h2>
			<p class="mt-body">Send the medium, flow, pressure and site conditions. We will return a configuration with a performance curve, an indicative price band and a delivery window.</p>
			<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">Request a selection study<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
		<div class="mt-split__aside">
			<dl class="mt-kv">
				<div><dt class="mt-mono">Response</dt><dd>1 business day</dd></div>
				<div><dt class="mt-mono">Documents</dt><dd>Datasheet, curve, outline drawing</dd></div>
				<div><dt class="mt-mono">Delivery</dt><dd>6 – 14 months by frame</dd></div>
			</dl>
		</div>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'Specify the machine against your real duty.', 'text' => 'Share the operating case and we will size the equipment, not the brochure.', 'label' => 'Request a quote' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
