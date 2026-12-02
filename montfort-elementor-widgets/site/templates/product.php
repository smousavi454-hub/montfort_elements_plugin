<?php
/**
 * Product detail.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mt_post = get_queried_object();

if ( ! $mt_post instanceof WP_Post ) {
	include MONTFORT_SITE_PATH . 'templates/404.php';
	return;
}

$mt_specs    = get_post_meta( $mt_post->ID, '_mt_specs', true );
$mt_features = get_post_meta( $mt_post->ID, '_mt_features', true );
$mt_image    = get_post_meta( $mt_post->ID, '_mt_image', true );
$mt_image    = $mt_image ? $mt_image : 'turbine-rotor';
$mt_terms    = get_the_terms( $mt_post->ID, 'mt_product_cat' );
$mt_cat      = ( $mt_terms && ! is_wp_error( $mt_terms ) ) ? $mt_terms[0] : null;
$mt_datasheet = add_query_arg( 'datasheet', '1', get_permalink( $mt_post ) );

Montfort_Site::set_meta(
	$mt_post->post_title,
	wp_trim_words( $mt_post->post_excerpt, 30, '' ),
	mt_img_url( $mt_image ),
	'article'
);

$mt_view = 'product';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => $mt_cat ? $mt_cat->name : 'محصول',
			'title'   => $mt_post->post_title,
			'lead'    => $mt_post->post_excerpt,
			'image'   => $mt_image,
			'crumb'   => $mt_cat ? $mt_cat->name : 'محصولات',
			'meta'    => array(
				'دسته'      => $mt_cat ? $mt_cat->name : 'تجهیزات',
				'برگه داده' => 'PDF، تولیدشده از همین صفحه',
				'استاندارد' => 'بر اساس پروژه',
			),
		),
	)
);
?>

<section class="mt-section" data-section="نمای کلی">
	<div class="mt-shell mt-product">
		<div class="mt-product__main">
			<div class="mt-prose">
				<?php echo wp_kses_post( wpautop( $mt_post->post_content ) ); ?>
			</div>

			<?php if ( is_array( $mt_features ) && $mt_features ) : ?>
				<div class="mt-product__features">
					<h2 class="mt-title mt-title--sm">دامنه تحویل شامل</h2>
					<ul class="mt-checklist">
						<?php foreach ( $mt_features as $feature ) : ?>
							<li><?php echo mt_icon( 'check' ); // phpcs:ignore ?><span><?php echo esc_html( $feature ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>

		<aside class="mt-product__aside">
			<?php if ( is_array( $mt_specs ) && $mt_specs ) : ?>
				<div class="mt-card">
					<p class="mt-eyebrow">مشخصات فنی</p>
					<dl class="mt-specs">
						<?php foreach ( $mt_specs as $label => $value ) : ?>
							<div>
								<dt><?php echo esc_html( $label ); ?></dt>
								<dd><?php echo esc_html( $value ); ?></dd>
							</div>
						<?php endforeach; ?>
					</dl>
					<p class="mt-mono mt-card__note">محدوده راهنما — مقادیر نهایی در مرحله پیشنهاد تأیید می‌شوند.</p>
				</div>
			<?php endif; ?>

			<div class="mt-card mt-card--accent">
				<p class="mt-eyebrow">مستندات</p>
				<a class="mt-download" href="<?php echo esc_url( $mt_datasheet ); ?>" target="_blank" rel="noopener">
					<?php echo mt_icon( 'download' ); // phpcs:ignore ?>
					<span>
						<strong>برگه داده فنی</strong>
						<span class="mt-mono">PDF · <?php echo esc_html( $mt_post->post_title ); ?></span>
					</span>
				</a>
				<a class="mt-btn mt-btn--block" href="#contact-form">درخواست پیش‌فاکتور<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
			</div>
		</aside>
	</div>
</section>

<section class="mt-section mt-section--alt" id="quote" data-section="درخواست پیش‌فاکتور">
	<div class="mt-shell mt-form-layout">
		<div class="mt-form-layout__intro">
			<p class="mt-eyebrow">استعلام قیمت</p>
			<h2 class="mt-title">درخواست پیش‌فاکتور برای <?php echo esc_html( $mt_post->post_title ); ?>.</h2>
			<p class="mt-body">کارکرد، سیال، شرایط سایت و زمان تحویل مورد نیاز را بگویید. با یک پیکربندی، منحنی عملکرد و بازه قیمت تقریبی پاسخ می‌دهیم.</p>
			<dl class="mt-kv">
				<div><dt class="mt-mono">پاسخ</dt><dd>۱ روز کاری</dd></div>
				<div><dt class="mt-mono">اعتبار پیش‌فاکتور</dt><dd>۶۰ روز</dd></div>
				<div><dt class="mt-mono">تماس</dt><dd><?php echo esc_html( mt_config( 'contact.sales_email' ) ); ?></dd></div>
			</dl>
		</div>
		<div class="mt-form-layout__form">
			<?php
			mt_partial(
				'contact-form',
				array(
					'args' => array(
						'subject' => 'استعلام قیمت — ' . $mt_post->post_title,
						'type'    => 'پیش‌فاکتور محصول',
						'product' => $mt_post->post_title,
						'compact' => true,
					),
				)
			);
			?>
		</div>
	</div>
</section>

<?php
$mt_related_args = array( 'post__not_in' => array( $mt_post->ID ), 'posts_per_page' => 3 );
if ( $mt_cat ) {
	$mt_related_args['tax_query'] = array(
		array( 'taxonomy' => 'mt_product_cat', 'field' => 'slug', 'terms' => $mt_cat->slug ),
	);
}
$mt_related = mt_posts( 'mt_product', 3, $mt_related_args );

if ( $mt_related->have_posts() ) :
	?>
	<section class="mt-section" data-section="تجهیزات مرتبط">
		<div class="mt-shell">
			<?php
			mt_section_head(
				array(
					'label'      => 'تجهیزات مرتبط',
					'title'      => 'سایر تجهیزات این خط.',
					'link'       => mt_page_url( 'products' ),
					'link_label' => 'همه محصولات',
				)
			);
			?>
			<div class="mt-product-grid">
				<?php
				while ( $mt_related->have_posts() ) :
					$mt_related->the_post();
					mt_partial( 'card-product', array( 'post' => get_post() ) );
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
