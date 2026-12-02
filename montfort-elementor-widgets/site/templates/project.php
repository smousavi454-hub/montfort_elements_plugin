<?php
/**
 * Project dossier.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mt_post = get_queried_object();

if ( ! $mt_post instanceof WP_Post ) {
	include MONTFORT_SITE_PATH . 'templates/404.php';
	return;
}

$mt_image    = get_post_meta( $mt_post->ID, '_mt_image', true );
$mt_image    = $mt_image ? $mt_image : 'refinery-night';
$mt_gallery  = get_post_meta( $mt_post->ID, '_mt_gallery', true );
$mt_scope    = get_post_meta( $mt_post->ID, '_mt_scope', true );
$mt_outcomes = get_post_meta( $mt_post->ID, '_mt_outcomes', true );
$mt_location = get_post_meta( $mt_post->ID, '_mt_location', true );
$mt_year     = get_post_meta( $mt_post->ID, '_mt_year', true );
$mt_capacity = get_post_meta( $mt_post->ID, '_mt_capacity', true );
$mt_duration = get_post_meta( $mt_post->ID, '_mt_duration', true );
$mt_terms    = get_the_terms( $mt_post->ID, 'mt_sector' );
$mt_sector   = ( $mt_terms && ! is_wp_error( $mt_terms ) ) ? $mt_terms[0]->name : 'Industrial';

Montfort_Site::set_meta(
	$mt_post->post_title . ' — project dossier',
	wp_trim_words( $mt_post->post_excerpt, 30, '' ),
	mt_img_url( $mt_image ),
	'article'
);

$mt_view = 'project';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'Project dossier · ' . $mt_sector,
			'title'   => $mt_post->post_title,
			'lead'    => $mt_post->post_excerpt,
			'image'   => $mt_image,
			'crumb'   => 'Projects',
			'meta'    => array_filter(
				array(
					'Sector'   => $mt_sector,
					'Location' => $mt_location,
					'Year'     => $mt_year,
					'Capacity' => $mt_capacity,
					'Duration' => $mt_duration,
				)
			),
		),
	)
);
?>

<section class="mt-section" data-section="Scope">
	<div class="mt-shell mt-dossier">
		<div class="mt-dossier__body">
			<p class="mt-eyebrow">The brief</p>
			<div class="mt-prose">
				<?php echo wp_kses_post( wpautop( $mt_post->post_content ) ); ?>
			</div>

			<?php if ( is_array( $mt_scope ) && $mt_scope ) : ?>
				<h2 class="mt-title mt-title--sm">Scope delivered</h2>
				<ul class="mt-checklist">
					<?php foreach ( $mt_scope as $item ) : ?>
						<li><?php echo mt_icon( 'check' ); // phpcs:ignore ?><span><?php echo esc_html( $item ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<aside class="mt-dossier__aside">
			<div class="mt-card">
				<p class="mt-eyebrow">Project record</p>
				<dl class="mt-specs">
					<div><dt>Sector</dt><dd><?php echo esc_html( $mt_sector ); ?></dd></div>
					<?php if ( $mt_location ) : ?><div><dt>Location</dt><dd><?php echo esc_html( $mt_location ); ?></dd></div><?php endif; ?>
					<?php if ( $mt_year ) : ?><div><dt>Completion</dt><dd><?php echo esc_html( $mt_year ); ?></dd></div><?php endif; ?>
					<?php if ( $mt_capacity ) : ?><div><dt>Capacity</dt><dd><?php echo esc_html( $mt_capacity ); ?></dd></div><?php endif; ?>
					<?php if ( $mt_duration ) : ?><div><dt>Duration</dt><dd><?php echo esc_html( $mt_duration ); ?></dd></div><?php endif; ?>
				</dl>
			</div>
			<a class="mt-btn mt-btn--block" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">Discuss a similar project<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</aside>
	</div>
</section>

<?php if ( is_array( $mt_outcomes ) && $mt_outcomes ) : ?>
	<section class="mt-outcomes" data-section="Outcomes">
		<div class="mt-shell">
			<p class="mt-eyebrow">Recorded at handover</p>
			<dl class="mt-outcomes__grid">
				<?php foreach ( $mt_outcomes as $outcome ) : ?>
					<div>
						<dd><?php echo esc_html( $outcome[0] ); ?></dd>
						<dt class="mt-mono"><?php echo esc_html( $outcome[1] ); ?></dt>
					</div>
				<?php endforeach; ?>
			</dl>
		</div>
	</section>
<?php endif; ?>

<?php if ( is_array( $mt_gallery ) && $mt_gallery ) : ?>
	<section class="mt-section mt-section--tight" data-section="Gallery">
		<div class="mt-shell">
			<div class="mt-gallery">
				<?php foreach ( $mt_gallery as $shot ) : ?>
					<figure class="mt-gallery__item">
						<?php echo mt_img( $shot, $mt_post->post_title . ' — site photograph', array( 'sizes' => '(max-width: 900px) 100vw, 33vw' ) ); // phpcs:ignore ?>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
$mt_related = mt_posts(
	'mt_project',
	3,
	array(
		'post__not_in' => array( $mt_post->ID ),
		'tax_query'    => $mt_terms && ! is_wp_error( $mt_terms ) ? array(
			array( 'taxonomy' => 'mt_sector', 'field' => 'slug', 'terms' => $mt_terms[0]->slug ),
		) : array(),
	)
);

if ( $mt_related->have_posts() ) :
	?>
	<section class="mt-section mt-section--alt" data-section="More projects">
		<div class="mt-shell">
			<?php
			mt_section_head(
				array(
					'label'      => 'More work',
					'title'      => 'Other projects in this sector.',
					'link'       => mt_page_url( 'projects' ),
					'link_label' => 'All projects',
				)
			);
			?>
			<div class="mt-project-grid">
				<?php
				while ( $mt_related->have_posts() ) :
					$mt_related->the_post();
					mt_partial( 'card-project', array( 'post' => get_post() ) );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php mt_partial( 'cta' ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
