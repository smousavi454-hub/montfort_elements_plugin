<?php
/**
 * Full-width call to action.
 *
 * @var array $args eyebrow, title, text, label, url, image.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'eyebrow' => 'گام بعدی',
		'title'   => 'آینده صنعت را با هم می‌سازیم.',
		'text'    => 'با تیم مهندسی ما در تماس باشید تا راهکار مناسب پروژه صنعتی بعدی شما را بررسی کنیم.',
		'label'   => 'گفتگو با متخصصان ما',
		'url'     => mt_page_url( 'contact' ),
		'image'   => 'power-sunset',
	)
);
?>
<section class="mt-cta" data-section="تماس">
	<div class="mt-cta__media" aria-hidden="true">
		<?php echo mt_img( $args['image'], '', array( 'sizes' => '100vw' ) ); // phpcs:ignore ?>
	</div>
	<div class="mt-shell mt-cta__inner">
		<p class="mt-eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
		<h2 class="mt-cta__title"><?php echo wp_kses_post( $args['title'] ); ?></h2>
		<p class="mt-cta__text"><?php echo wp_kses_post( $args['text'] ); ?></p>
		<a class="mt-btn mt-btn--lg" href="<?php echo esc_url( $args['url'] ); ?>">
			<?php echo esc_html( $args['label'] ); ?><?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?>
		</a>
	</div>
</section>
