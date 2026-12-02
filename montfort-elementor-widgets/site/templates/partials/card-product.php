<?php
/**
 * Product card.
 *
 * @var WP_Post $post Product.
 * @var string  $variant Optional: "strip" for the homepage rail.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$image   = get_post_meta( $post->ID, '_mt_image', true );
$image   = $image ? $image : 'turbine-rotor';
$terms   = get_the_terms( $post->ID, 'mt_product_cat' );
$cat     = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Equipment';
$specs   = get_post_meta( $post->ID, '_mt_specs', true );
$variant = isset( $variant ) ? $variant : '';
$key_spec = is_array( $specs ) ? reset( $specs ) : '';
$key_label = is_array( $specs ) ? key( $specs ) : '';
?>
<article class="mt-product-card<?php echo $variant ? ' mt-product-card--' . esc_attr( $variant ) : ''; ?>">
	<a class="mt-product-card__media" href="<?php echo esc_url( get_permalink( $post ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo mt_img( $image, $post->post_title, array( 'sizes' => '(max-width: 900px) 100vw, 33vw' ) ); // phpcs:ignore ?>
		<span class="mt-scan" aria-hidden="true"></span>
	</a>
	<div class="mt-product-card__body">
		<p class="mt-mono mt-product-card__cat"><?php echo esc_html( $cat ); ?></p>
		<h3 class="mt-product-card__title">
			<a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( $post->post_title ); ?></a>
		</h3>
		<p class="mt-product-card__text"><?php echo esc_html( wp_trim_words( $post->post_excerpt, 22, '…' ) ); ?></p>
		<?php if ( $key_spec ) : ?>
			<p class="mt-mono mt-product-card__spec"><?php echo esc_html( $key_label ); ?>: <?php echo esc_html( $key_spec ); ?></p>
		<?php endif; ?>
		<a class="mt-link mt-product-card__link" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
			View details<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?>
		</a>
	</div>
</article>
