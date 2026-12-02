<?php
/**
 * Inner page hero.
 *
 * @var array $args eyebrow, title, lead, image, meta (label/value pairs), crumb.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'eyebrow' => '',
		'title'   => '',
		'lead'    => '',
		'image'   => '',
		'meta'    => array(),
		'crumb'   => '',
	)
);
?>
<section class="mt-page-hero<?php echo $args['image'] ? ' mt-page-hero--media' : ''; ?>">
	<?php if ( $args['image'] ) : ?>
		<div class="mt-page-hero__media" aria-hidden="true">
			<?php echo mt_img( $args['image'], '', array( 'eager' => true, 'sizes' => '100vw' ) ); // phpcs:ignore ?>
		</div>
	<?php endif; ?>

	<div class="mt-shell mt-page-hero__inner">
		<nav class="mt-crumb" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<span aria-hidden="true">/</span>
			<span><?php echo esc_html( $args['crumb'] ? $args['crumb'] : $args['title'] ); ?></span>
		</nav>

		<?php if ( $args['eyebrow'] ) : ?>
			<p class="mt-eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
		<?php endif; ?>

		<h1 class="mt-page-hero__title"><?php echo wp_kses_post( $args['title'] ); ?></h1>

		<?php if ( $args['lead'] ) : ?>
			<p class="mt-page-hero__lead"><?php echo wp_kses_post( $args['lead'] ); ?></p>
		<?php endif; ?>

		<?php if ( $args['meta'] ) : ?>
			<dl class="mt-page-hero__meta">
				<?php foreach ( $args['meta'] as $label => $value ) : ?>
					<div>
						<dt class="mt-mono"><?php echo esc_html( $label ); ?></dt>
						<dd><?php echo esc_html( $value ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>
	</div>
</section>
