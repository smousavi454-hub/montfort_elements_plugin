<?php
/**
 * Article detail.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mt_post = get_queried_object();

if ( ! $mt_post instanceof WP_Post ) {
	include MONTFORT_SITE_PATH . 'templates/404.php';
	return;
}

$mt_image = get_post_meta( $mt_post->ID, '_mt_image', true );
$mt_image = $mt_image ? $mt_image : 'data-center';
$mt_terms = get_the_terms( $mt_post->ID, 'mt_topic' );
$mt_topic = ( $mt_terms && ! is_wp_error( $mt_terms ) ) ? $mt_terms[0] : null;

Montfort_Site::set_meta(
	$mt_post->post_title,
	wp_trim_words( $mt_post->post_excerpt, 30, '' ),
	mt_img_url( $mt_image ),
	'article'
);

$mt_view = 'article';

ob_start();
?>

<article class="mt-article" data-section="مقاله">
	<header class="mt-article__head">
		<div class="mt-shell mt-article__head-inner">
			<nav class="mt-crumb" aria-label="مسیر صفحه">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">مقالات</a>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html( $mt_topic ? $mt_topic->name : 'مقاله' ); ?></span>
			</nav>

			<p class="mt-mono mt-article__meta">
				<span><?php echo esc_html( mt_date( $mt_post ) ); ?></span>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html( $mt_topic ? $mt_topic->name : 'مقاله' ); ?></span>
				<span aria-hidden="true">/</span>
				<span>تیم مهندسی</span>
			</p>

			<h1 class="mt-article__title"><?php echo esc_html( $mt_post->post_title ); ?></h1>
			<p class="mt-article__lead"><?php echo esc_html( $mt_post->post_excerpt ); ?></p>
		</div>
	</header>

	<figure class="mt-article__media">
		<?php echo mt_img( $mt_image, $mt_post->post_title, array( 'eager' => true, 'sizes' => '100vw' ) ); // phpcs:ignore ?>
	</figure>

	<div class="mt-shell mt-article__body">
		<div class="mt-prose">
			<?php echo wp_kses_post( wpautop( $mt_post->post_content ) ); ?>
		</div>

		<aside class="mt-article__aside">
			<div class="mt-card">
				<p class="mt-eyebrow">درباره این یادداشت</p>
				<p class="mt-body">نوشته تیم مهندسی بر پایه سوابق پروژه و داده بهره‌برداری. ارقام به همان ماشین‌های توصیف‌شده اشاره دارد، نه به یک خانواده محصول.</p>
				<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">همه مقالات<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
			</div>
			<a class="mt-btn mt-btn--block" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">گفتگو درباره این موضوع<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</aside>
	</div>
</article>

<?php
$mt_related = mt_posts(
	'mt_article',
	3,
	array(
		'post__not_in' => array( $mt_post->ID ),
		'tax_query'    => $mt_topic ? array(
			array( 'taxonomy' => 'mt_topic', 'field' => 'slug', 'terms' => $mt_topic->slug ),
		) : array(),
	)
);

if ( $mt_related->have_posts() ) :
	?>
	<section class="mt-section mt-section--alt" data-section="مقالات بیشتر">
		<div class="mt-shell">
			<?php
			mt_section_head(
				array(
					'label'      => 'ادامه مطالعه',
					'title'      => 'یادداشت‌های مرتبط.',
					'link'       => mt_page_url( 'news' ),
					'link_label' => 'همه مقالات',
				)
			);
			?>
			<div class="mt-articles">
				<?php
				while ( $mt_related->have_posts() ) :
					$mt_related->the_post();
					mt_partial( 'card-article', array( 'post' => get_post() ) );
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
