<?php
/**
 * Project portfolio.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'پروژه‌ها — پرونده‌های فنی از صنعت انرژی و صنایع سنگین',
	'پروژه‌های منتخب: بازتوانی، نوسازی پالایشگاه، بازسازی نیروگاه آبی، ایستگاه‌های پمپاژ و زیرساخت برق.',
	mt_img_url( 'power-sunset' )
);

$mt_sector = isset( $_GET['sector'] ) ? sanitize_key( wp_unslash( $_GET['sector'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$mt_terms  = get_terms(
	array(
		'taxonomy'   => 'mt_sector',
		'hide_empty' => false,
	)
);

$mt_args = array();
if ( $mt_sector ) {
	$mt_args['tax_query'] = array(
		array(
			'taxonomy' => 'mt_sector',
			'field'    => 'slug',
			'terms'    => $mt_sector,
		),
	);
}

$mt_query = mt_posts( 'mt_project', -1, $mt_args );

$mt_view = 'projects';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'نمونه کارها',
			'title'   => 'پروژه‌هایی با نتیجه اندازه‌گیری‌شده.',
			'lead'    => 'هر پرونده، محدودیتی را که پروژه را شکل داد، دامنه تحویل‌شده و ارقام ثبت‌شده در تحویل را بیان می‌کند.',
			'image'   => 'power-sunset',
			'crumb'   => 'پروژه‌ها',
			'meta'    => array(
				'تحویل‌شده' => 'بیش از 400 پروژه',
				'بخش‌ها'    => '7',
				'قالب'      => 'یک پرونده برای هر پروژه',
			),
		),
	)
);
?>

<section class="mt-section mt-section--tight" data-section="نمونه کارها">
	<div class="mt-shell">
		<div class="mt-chips" role="group" aria-label="فیلتر پروژه‌ها بر اساس بخش">
			<a class="mt-chip<?php echo $mt_sector ? '' : ' is-active'; ?>" href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">همه بخش‌ها</a>
			<?php if ( ! is_wp_error( $mt_terms ) ) : ?>
				<?php foreach ( $mt_terms as $term ) : ?>
					<a class="mt-chip<?php echo $term->slug === $mt_sector ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'sector', $term->slug, mt_page_url( 'projects' ) ) ); ?>">
						<?php echo esc_html( $term->name ); ?>
					</a>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>

		<div class="mt-results-bar">
			<p class="mt-mono"><?php echo esc_html( (string) $mt_query->post_count ); ?> پروژه</p>
			<?php if ( $mt_sector ) : ?>
				<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">پاک کردن فیلتر<?php echo mt_icon( 'close' ); // phpcs:ignore ?></a>
			<?php endif; ?>
		</div>

		<?php if ( $mt_query->have_posts() ) : ?>
			<div class="mt-project-grid">
				<?php
				$mt_i = 0;
				while ( $mt_query->have_posts() ) :
					$mt_query->the_post();
					mt_partial( 'card-project', array( 'post' => get_post(), 'size' => 0 === $mt_i % 5 ? 'wide' : '' ) );
					$mt_i++;
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="mt-empty">
				<p class="mt-mono">بدون نتیجه</p>
				<h2>هنوز پروژه‌ای در این بخش ثبت نشده است.</h2>
				<p>فیلتر را پاک کنید تا تمام نمونه کارها را ببینید.</p>
				<a class="mt-btn" href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">نمایش همه پروژه‌ها</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'پروژه‌ای مشابه در پیش دارید؟', 'text' => 'محدودیت‌ها را بفرستید تا رویکرد فنی، برنامه زمانی و ریسک تحویل را ترسیم کنیم.', 'label' => 'شروع گفتگوی پروژه' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
