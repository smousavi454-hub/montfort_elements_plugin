<?php
/**
 * Article card.
 *
 * @var WP_Post $post Article.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$image = get_post_meta( $post->ID, '_mt_image', true );
$image = $image ? $image : 'data-center';
$terms = get_the_terms( $post->ID, 'mt_topic' );
$topic = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : 'Insight';
?>
<article class="mt-article-card">
	<a class="mt-article-card__media" href="<?php echo esc_url( get_permalink( $post ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo mt_img( $image, $post->post_title, array( 'sizes' => '(max-width: 900px) 100vw, 33vw' ) ); // phpcs:ignore ?>
		<span class="mt-scan" aria-hidden="true"></span>
	</a>
	<div class="mt-article-card__body">
		<p class="mt-mono mt-article-card__meta">
			<span><?php echo esc_html( mt_date( $post ) ); ?></span>
			<span aria-hidden="true">/</span>
			<span class="mt-article-card__topic"><?php echo esc_html( $topic ); ?></span>
		</p>
		<h3 class="mt-article-card__title">
			<a href="<?php echo esc_url( get_permalink( $post ) ); ?>"><?php echo esc_html( $post->post_title ); ?></a>
		</h3>
		<p class="mt-article-card__text"><?php echo esc_html( wp_trim_words( $post->post_excerpt, 22, '…' ) ); ?></p>
		<a class="mt-link" href="<?php echo esc_url( get_permalink( $post ) ); ?>">Read article<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
	</div>
</article>
