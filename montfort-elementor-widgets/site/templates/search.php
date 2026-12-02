<?php
/**
 * Search results.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;

$mt_term = get_search_query();
$mt_total = (int) $wp_query->found_posts;

Montfort_Site::set_meta(
	'جستجو: ' . $mt_term,
	'نتایج جستجو در محصولات، پروژه‌ها و مقالات.',
	mt_img_url( 'control-room' )
);

$mt_view = 'search';

ob_start();
?>

<section class="mt-page-hero mt-page-hero--compact" data-section="جستجو">
	<div class="mt-shell mt-page-hero__inner">
		<nav class="mt-crumb" aria-label="مسیر صفحه">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a>
			<span aria-hidden="true">/</span>
			<span>جستجو</span>
		</nav>
		<p class="mt-eyebrow">جستجو</p>
		<h1 class="mt-page-hero__title">«<?php echo esc_html( $mt_term ); ?>»</h1>
		<p class="mt-page-hero__lead"><?php echo esc_html( (string) $mt_total ); ?> نتیجه در محصولات، پروژه‌ها و مقالات.</p>

		<form class="mt-toolbar__search mt-toolbar__search--wide" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="mt-mono" for="mt-search-page">اصلاح جستجو</label>
			<div class="mt-toolbar__field">
				<input id="mt-search-page" type="search" name="s" value="<?php echo esc_attr( $mt_term ); ?>">
				<button class="mt-icon-btn" type="submit" aria-label="جستجو"><?php echo mt_icon( 'search' ); // phpcs:ignore ?></button>
			</div>
		</form>
	</div>
</section>

<section class="mt-section mt-section--tight" data-section="نتایج">
	<div class="mt-shell">
		<?php if ( $wp_query->have_posts() ) : ?>
			<ul class="mt-results">
				<?php
				while ( $wp_query->have_posts() ) :
					$wp_query->the_post();
					$mt_type = get_post_type();
					$mt_label = 'صفحه';
					$mt_link  = get_permalink();
					if ( 'mt_product' === $mt_type ) {
						$mt_label = 'محصول';
					} elseif ( 'mt_project' === $mt_type ) {
						$mt_label = 'پروژه';
					} elseif ( 'mt_article' === $mt_type ) {
						$mt_label = 'مقاله';
					}
					?>
					<li class="mt-result">
						<a href="<?php echo esc_url( $mt_link ); ?>">
							<span class="mt-mono mt-result__type"><?php echo esc_html( $mt_label ); ?></span>
							<span class="mt-result__title"><?php echo esc_html( get_the_title() ); ?></span>
							<span class="mt-result__text"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 26, '…' ) ); ?></span>
							<span class="mt-result__arrow"><?php echo mt_icon( 'arrow-up-right' ); // phpcs:ignore ?></span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>

			<?php
			$mt_prev = get_previous_posts_link( 'نتایج جدیدتر' );
			$mt_next = get_next_posts_link( 'نتایج قدیمی‌تر' );
			if ( $mt_prev || $mt_next ) :
				?>
				<div class="mt-pagination">
					<?php echo wp_kses_post( $mt_prev ); ?>
					<?php echo wp_kses_post( $mt_next ); ?>
				</div>
			<?php endif; ?>

		<?php else : ?>
			<div class="mt-empty">
				<p class="mt-mono">بدون نتیجه</p>
				<h2>چیزی برای «<?php echo esc_html( $mt_term ); ?>» یافت نشد.</h2>
				<p>یک خانواده محصول، یک بخش صنعتی یا یک اصطلاح فناوری را امتحان کنید — یا مستقیم از ما بپرسید.</p>
				<div class="mt-empty__actions">
					<a class="mt-btn" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">مرور محصولات</a>
					<a class="mt-btn mt-btn--ghost" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">پرسش از مهندس</a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php mt_partial( 'cta' ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
