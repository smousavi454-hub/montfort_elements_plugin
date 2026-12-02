<?php
/**
 * Product catalogue with category filtering and search.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'محصولات — توربین، کمپرسور، پمپ و سیستم‌های قدرت',
	'کاتالوگ محصولات: توربین‌های گازی و بخار، کمپرسورهای فرآیندی، پمپ‌ها، مبدل‌های حرارتی، ژنراتورها و پایش دیجیتال.',
	mt_img_url( 'turbine-rotor' )
);

$mt_cat  = isset( $_GET['category'] ) ? sanitize_key( wp_unslash( $_GET['category'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$mt_q    = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$mt_terms = get_terms(
	array(
		'taxonomy'   => 'mt_product_cat',
		'hide_empty' => false,
	)
);

$mt_args = array();
if ( $mt_cat ) {
	$mt_args['tax_query'] = array(
		array(
			'taxonomy' => 'mt_product_cat',
			'field'    => 'slug',
			'terms'    => $mt_cat,
		),
	);
}
if ( $mt_q ) {
	$mt_args['s'] = $mt_q;
}

$mt_query  = mt_posts( 'mt_product', -1, $mt_args );
$mt_active = '';
if ( $mt_cat && ! is_wp_error( $mt_terms ) ) {
	foreach ( $mt_terms as $term ) {
		if ( $term->slug === $mt_cat ) {
			$mt_active = $term->name;
		}
	}
}

$mt_view = 'products';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'کاتالوگ',
			'title'   => 'تجهیزاتی که برای کارکرد طراحی می‌شوند.',
			'lead'    => 'شش خط محصول، هر یک با محدوده مشخصات منتشرشده و برگه داده فنی واقعی. ارقام راهنما در مرحله پیشنهاد بر اساس شرایط کاری شما تأیید می‌شوند.',
			'image'   => 'turbine-rotor',
			'crumb'   => 'محصولات',
			'meta'    => array(
				'خطوط محصول' => '6',
				'محدوده توان' => '0.4 تا 250 مگاوات',
				'استانداردها' => 'IEC · API · ASME',
			),
		),
	)
);
?>

<section class="mt-section mt-section--tight" data-section="کاتالوگ">
	<div class="mt-shell">
		<div class="mt-toolbar">
			<div class="mt-chips" role="group" aria-label="فیلتر بر اساس دسته محصول">
				<a class="mt-chip<?php echo $mt_cat ? '' : ' is-active'; ?>" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">همه محصولات</a>
				<?php if ( ! is_wp_error( $mt_terms ) ) : ?>
					<?php foreach ( $mt_terms as $term ) : ?>
						<a class="mt-chip<?php echo $term->slug === $mt_cat ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'category', $term->slug, mt_page_url( 'products' ) ) ); ?>">
							<?php echo esc_html( $term->name ); ?>
						</a>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>

			<form class="mt-toolbar__search" method="get" action="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">
				<?php if ( $mt_cat ) : ?>
					<input type="hidden" name="category" value="<?php echo esc_attr( $mt_cat ); ?>">
				<?php endif; ?>
				<label class="mt-mono" for="mt-product-search">جستجو در کاتالوگ</label>
				<div class="mt-toolbar__field">
					<input id="mt-product-search" type="search" name="q" value="<?php echo esc_attr( $mt_q ); ?>" placeholder="توربین، پمپ، کمپرسور…">
					<button class="mt-icon-btn" type="submit" aria-label="جستجوی محصولات"><?php echo mt_icon( 'search' ); // phpcs:ignore ?></button>
				</div>
			</form>
		</div>

		<div class="mt-results-bar">
			<p class="mt-mono">
				<?php echo esc_html( $mt_active ? $mt_active : 'همه محصولات' ); ?> —
				<?php echo esc_html( (string) $mt_query->post_count ); ?> مورد
				<?php if ( $mt_q ) : ?>
					برای «<?php echo esc_html( $mt_q ); ?>»
				<?php endif; ?>
			</p>
			<?php if ( $mt_cat || $mt_q ) : ?>
				<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">پاک کردن فیلترها<?php echo mt_icon( 'close' ); // phpcs:ignore ?></a>
			<?php endif; ?>
		</div>

		<?php if ( $mt_query->have_posts() ) : ?>
			<div class="mt-product-grid">
				<?php
				while ( $mt_query->have_posts() ) :
					$mt_query->the_post();
					mt_partial( 'card-product', array( 'post' => get_post() ) );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="mt-empty">
				<p class="mt-mono">بدون نتیجه</p>
				<h2>هنوز چیزی با این فیلتر مطابقت ندارد.</h2>
				<p>دسته دیگری را امتحان کنید، یا کارکرد مورد نیاز را بگویید تا یک پیکربندی پیشنهاد کنیم.</p>
				<div class="mt-empty__actions">
					<a class="mt-btn" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">بازنشانی فیلترها</a>
					<a class="mt-btn mt-btn--ghost" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">درخواست پیشنهاد</a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="mt-section mt-section--alt" data-section="کمک به انتخاب">
	<div class="mt-shell mt-split">
		<div class="mt-split__text">
			<p class="mt-eyebrow">پشتیبانی انتخاب</p>
			<h2 class="mt-title">مطمئن نیستید کدام مدل مناسب کارکرد است؟</h2>
			<p class="mt-body">سیال، دبی، فشار و شرایط سایت را ارسال کنید. ما با یک منحنی عملکرد، بازه قیمت تقریبی و بازه تحویل پاسخ می‌دهیم.</p>
			<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">درخواست مطالعه انتخاب<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
		<div class="mt-split__aside">
			<dl class="mt-kv">
				<div><dt class="mt-mono">پاسخ</dt><dd>۱ روز کاری</dd></div>
				<div><dt class="mt-mono">مستندات</dt><dd>برگه داده، منحنی، نقشه کلی</dd></div>
				<div><dt class="mt-mono">تحویل</dt><dd>۶ تا ۱۴ ماه بر حسب مدل</dd></div>
			</dl>
		</div>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'ماشین را بر اساس کارکرد واقعی خود مشخص کنید.', 'text' => 'شرایط بهره‌برداری را بفرستید تا تجهیز را اندازه کنیم، نه بروشور را.', 'label' => 'درخواست پیش‌فاکتور' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
