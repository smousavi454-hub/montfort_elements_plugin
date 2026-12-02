<?php
/**
 * News & insights listing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'اخبار و مقالات — یادداشت‌های مهندسی از میدان عمل',
	'مقالاتی درباره رفتار تجهیزات، اجرای پروژه، کیفیت و داده‌ای که پشت مهندسی صنعتی قرار دارد.',
	mt_img_url( 'data-center' )
);

$mt_topic = isset( $_GET['topic'] ) ? sanitize_key( wp_unslash( $_GET['topic'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$mt_q     = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$mt_terms = get_terms(
	array(
		'taxonomy'   => 'mt_topic',
		'hide_empty' => false,
	)
);

$mt_args = array();
if ( $mt_topic ) {
	$mt_args['tax_query'] = array(
		array( 'taxonomy' => 'mt_topic', 'field' => 'slug', 'terms' => $mt_topic ),
	);
}
if ( $mt_q ) {
	$mt_args['s'] = $mt_q;
}

$mt_query   = mt_posts( 'mt_article', -1, $mt_args );
$mt_feature = null;

if ( ! $mt_topic && ! $mt_q && $mt_query->have_posts() ) {
	$mt_posts_all = $mt_query->posts;
	$mt_feature   = array_shift( $mt_posts_all );
}

$mt_view = 'news';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'اخبار و مقالات',
			'title'   => 'آنچه تجهیزات به ما آموختند.',
			'lead'    => 'یادداشت‌های مهندسی، به‌روزرسانی پروژه‌ها و گاهی اصلاح یک فرض راحت.',
			'image'   => 'data-center',
			'crumb'   => 'اخبار و مقالات',
			'meta'    => array(
				'تناوب'    => 'ماهانه',
				'موضوعات'  => '6',
				'نویسنده'  => 'تیم مهندسی',
			),
		),
	)
);
?>

<?php if ( $mt_feature ) : ?>
	<section class="mt-section mt-section--tight" data-section="مقاله شاخص">
		<div class="mt-shell">
			<?php
			$mt_f_image = get_post_meta( $mt_feature->ID, '_mt_image', true );
			$mt_f_terms = get_the_terms( $mt_feature->ID, 'mt_topic' );
			$mt_f_topic = ( $mt_f_terms && ! is_wp_error( $mt_f_terms ) ) ? $mt_f_terms[0]->name : 'مقاله';
			?>
			<a class="mt-feature" href="<?php echo esc_url( get_permalink( $mt_feature ) ); ?>">
				<span class="mt-feature__media">
					<?php echo mt_img( $mt_f_image ? $mt_f_image : 'data-center', $mt_feature->post_title, array( 'sizes' => '(max-width: 900px) 100vw, 60vw' ) ); // phpcs:ignore ?>
				</span>
				<span class="mt-feature__body">
					<span class="mt-mono"><?php echo esc_html( mt_date( $mt_feature ) ); ?> · <?php echo esc_html( $mt_f_topic ); ?></span>
					<span class="mt-feature__title"><?php echo esc_html( $mt_feature->post_title ); ?></span>
					<span class="mt-feature__text"><?php echo esc_html( wp_trim_words( $mt_feature->post_excerpt, 34, '…' ) ); ?></span>
					<span class="mt-link">ادامه مطلب<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></span>
				</span>
			</a>
		</div>
	</section>
<?php endif; ?>

<section class="mt-section" data-section="همه مقالات">
	<div class="mt-shell">
		<div class="mt-toolbar">
			<div class="mt-chips" role="group" aria-label="فیلتر بر اساس موضوع">
				<a class="mt-chip<?php echo $mt_topic ? '' : ' is-active'; ?>" href="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">همه موضوعات</a>
				<?php if ( ! is_wp_error( $mt_terms ) ) : ?>
					<?php foreach ( $mt_terms as $term ) : ?>
						<a class="mt-chip<?php echo $term->slug === $mt_topic ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'topic', $term->slug, mt_page_url( 'news' ) ) ); ?>">
							<?php echo esc_html( $term->name ); ?>
						</a>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>

			<form class="mt-toolbar__search" method="get" action="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">
				<?php if ( $mt_topic ) : ?>
					<input type="hidden" name="topic" value="<?php echo esc_attr( $mt_topic ); ?>">
				<?php endif; ?>
				<label class="mt-mono" for="mt-news-search">جستجو در مقالات</label>
				<div class="mt-toolbar__field">
					<input id="mt-news-search" type="search" name="q" value="<?php echo esc_attr( $mt_q ); ?>" placeholder="دوقلوی دیجیتال، توقف، کیفیت…">
					<button class="mt-icon-btn" type="submit" aria-label="جستجوی مقالات"><?php echo mt_icon( 'search' ); // phpcs:ignore ?></button>
				</div>
			</form>
		</div>

		<div class="mt-results-bar">
			<p class="mt-mono">
				<?php echo esc_html( (string) $mt_query->post_count ); ?> مقاله
				<?php if ( $mt_q ) : ?>برای «<?php echo esc_html( $mt_q ); ?>»<?php endif; ?>
			</p>
			<?php if ( $mt_topic || $mt_q ) : ?>
				<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">پاک کردن فیلترها<?php echo mt_icon( 'close' ); // phpcs:ignore ?></a>
			<?php endif; ?>
		</div>

		<?php if ( $mt_query->have_posts() ) : ?>
			<div class="mt-articles">
				<?php
				$mt_skip = $mt_feature ? $mt_feature->ID : 0;
				while ( $mt_query->have_posts() ) :
					$mt_query->the_post();
					if ( get_the_ID() === $mt_skip ) {
						continue;
					}
					mt_partial( 'card-article', array( 'post' => get_post() ) );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="mt-empty">
				<p class="mt-mono">بدون نتیجه</p>
				<h2>هنوز چیزی با این فیلتر منتشر نشده است.</h2>
				<p>موضوع دیگری را امتحان کنید، یا همه مقالات را ببینید.</p>
				<a class="mt-btn" href="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">نمایش همه مقالات</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'این یادداشت‌ها را با ایمیل دریافت کنید.', 'text' => 'تقریباً ماهی یک بار، نوشته مهندسانی که کار را انجام می‌دهند.', 'label' => 'عضویت از فوتر', 'url' => '#newsletter' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
