<?php
/**
 * Project portfolio.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'Projects — technical dossiers from energy and heavy industry',
	'Selected projects: repowering, refinery modernization, hydro overhaul, pumping stations and electrical infrastructure.',
	mt_img_url( 'power-sunset' )
);

$mt_sector = isset( $_GET['sector'] ) ? sanitize_key( wp_unslash( $_GET['sector'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$mt_terms  = get_terms(
	array(
		'taxonomy'   => 'mt_sector',
		'hide_empty' => false,
	)
);

$mt_args = array();
if ( $mt_sector ) {
	$mt_args['tax_query'] = array(
		array(
			'taxonomy' => 'mt_sector',
			'field'    => 'slug',
			'terms'    => $mt_sector,
		),
	);
}

$mt_query = mt_posts( 'mt_project', -1, $mt_args );

$mt_view = 'projects';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'Portfolio',
			'title'   => 'Projects with a measured outcome.',
			'lead'    => 'Each dossier states the constraint that shaped the project, the scope delivered and the figures recorded at handover.',
			'image'   => 'power-sunset',
			'crumb'   => 'Projects',
			'meta'    => array(
				'Delivered' => '400+ projects',
				'Sectors'   => '7',
				'Format'    => 'Dossier per project',
			),
		),
	)
);
?>

<section class="mt-section mt-section--tight" data-section="Portfolio">
	<div class="mt-shell">
		<div class="mt-chips" role="group" aria-label="Filter projects by sector">
			<a class="mt-chip<?php echo $mt_sector ? '' : ' is-active'; ?>" href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">All sectors</a>
			<?php if ( ! is_wp_error( $mt_terms ) ) : ?>
				<?php foreach ( $mt_terms as $term ) : ?>
					<a class="mt-chip<?php echo $term->slug === $mt_sector ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'sector', $term->slug, mt_page_url( 'projects' ) ) ); ?>">
						<?php echo esc_html( $term->name ); ?>
					</a>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>

		<div class="mt-results-bar">
			<p class="mt-mono"><?php echo esc_html( (string) $mt_query->found_posts ); ?> project<?php echo 1 === $mt_query->found_posts ? '' : 's'; ?></p>
			<?php if ( $mt_sector ) : ?>
				<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">Clear filter<?php echo mt_icon( 'close' ); // phpcs:ignore ?></a>
			<?php endif; ?>
		</div>

		<?php if ( $mt_query->have_posts() ) : ?>
			<div class="mt-project-grid">
				<?php
				$mt_i = 0;
				while ( $mt_query->have_posts() ) :
					$mt_query->the_post();
					mt_partial( 'card-project', array( 'post' => get_post(), 'size' => 0 === $mt_i % 5 ? 'wide' : '' ) );
					$mt_i++;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="mt-empty">
				<p class="mt-mono">No results</p>
				<h2>No projects in this sector yet.</h2>
				<p>Clear the filter to see the full portfolio.</p>
				<a class="mt-btn" href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">Show all projects</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'Have a comparable project?', 'text' => 'Send the constraints and we will outline the technical approach, schedule and delivery risk.', 'label' => 'Start a project conversation' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
