<?php
/**
 * Project card.
 *
 * @var WP_Post $post Project.
 * @var string  $size Optional: "wide" | "tall".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$image    = get_post_meta( $post->ID, '_mt_image', true );
$image    = $image ? $image : 'refinery-night';
$location = get_post_meta( $post->ID, '_mt_location', true );
$year     = get_post_meta( $post->ID, '_mt_year', true );
$capacity = get_post_meta( $post->ID, '_mt_capacity', true );
$size     = isset( $size ) ? $size : '';
?>
<article class="mt-project-card<?php echo $size ? ' mt-project-card--' . esc_attr( $size ) : ''; ?>">
	<a class="mt-project-card__media" href="<?php echo esc_url( get_permalink( $post ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo mt_img( $image, $post->post_title, array( 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
		<span class="mt-scan" aria-hidden="true"></span>
	</a>
	<div class="mt-project-card__body">
		<p class="mt-mono mt-project-card__meta">
			<span><?php echo esc_html( $year ); ?></span>
			<span aria-hidden="true">/</span>
			<span><?php echo esc_html( $location ); ?></span>
			<?php if ( $capacity ) : ?>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html( $capacity ); ?></span>
			<?php endif; ?>
		</p>
		<h3 class="mt-project-card__title">
			<a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( $post->post_title ); ?></a>
		</h3>
		<p class="mt-project-card__text"><?php echo esc_html( wp_trim_words( $post->post_excerpt, 18, '…' ) ); ?></p>
	</div>
</article>
