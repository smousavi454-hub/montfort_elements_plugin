<?php
/**
 * Industries page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'صنایع — نفت و گاز، برق، پتروشیمی، تجدیدپذیر و صنایع سنگین',
	'بخش‌هایی که تجهیزات و مهندسی PIONER به آن‌ها خدمت می‌کند: نفت و گاز، پتروشیمی، تولید برق، تجدیدپذیر، صنایع تولیدی، صنایع سنگین و آب.',
	mt_img_url( 'refinery-night' )
);

$mt_industries = mt_posts( 'mt_industry', -1 );

$mt_view = 'industries';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'بخش‌ها',
			'title'   => 'آنجا که تجهیزات باید در حال کار بمانند.',
			'lead'    => 'هفت بخش، هر یک با تعریف خودش از خرابی. دامنه مهندسی متناسب تغییر می‌کند — پاسخگویی نه.',
			'image'   => 'refinery-night',
			'crumb'   => 'صنایع',
			'meta'    => array(
				'بخش‌ها'   => '7',
				'کشورها'   => '42',
				'نوع کار'  => 'پیوسته / سیکلی',
			),
		),
	)
);
?>

<section class="mt-section mt-section--tight" data-section="بخش‌ها">
	<div class="mt-shell">
		<nav class="mt-chips" aria-label="پرش به بخش">
			<?php
			if ( $mt_industries->have_posts() ) :
				while ( $mt_industries->have_posts() ) :
					$mt_industries->the_post();
					$mt_ind = get_post();
					?>
					<a class="mt-chip" href="#<?php echo esc_attr( $mt_ind->post_name ); ?>"><?php echo esc_html( $mt_ind->post_title ); ?></a>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</nav>

		<div class="mt-industries">
			<?php
			$mt_i = 0;
			if ( $mt_industries->have_posts() ) :
				while ( $mt_industries->have_posts() ) :
					$mt_industries->the_post();
					$mt_i++;
					$mt_ind     = get_post();
					$mt_image   = get_post_meta( $mt_ind->ID, '_mt_image', true );
					$mt_bullets = get_post_meta( $mt_ind->ID, '_mt_bullets', true );
					?>
					<article class="mt-industry<?php echo 0 === $mt_i % 2 ? ' mt-industry--flip' : ''; ?>" id="<?php echo esc_attr( $mt_ind->post_name ); ?>">
						<figure class="mt-industry__media">
							<?php echo mt_img( $mt_image ? $mt_image : 'refinery-night', $mt_ind->post_title, array( 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
							<span class="mt-mono mt-industry__tag"><?php echo esc_html( str_pad( (string) $mt_i, 2, '0', STR_PAD_LEFT ) ); ?> / بخش</span>
						</figure>
						<div class="mt-industry__body">
							<h2 class="mt-title mt-title--sm"><?php echo esc_html( $mt_ind->post_title ); ?></h2>
							<p class="mt-lead"><?php echo esc_html( $mt_ind->post_excerpt ); ?></p>
							<p class="mt-body"><?php echo esc_html( $mt_ind->post_content ); ?></p>
							<?php if ( is_array( $mt_bullets ) && $mt_bullets ) : ?>
								<ul class="mt-checklist mt-checklist--tight">
									<?php foreach ( $mt_bullets as $bullet ) : ?>
										<li><?php echo mt_icon( 'check' ); // phpcs:ignore ?><span><?php echo esc_html( $bullet ); ?></span></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">تجهیزات این بخش<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'بگویید کارخانه واقعاً چه کاری باید انجام دهد.', 'text' => 'پروفیل کارکرد، محدودیت‌ها و شرایط سایت برای شروع یک گفتگوی فنی کافی است.', 'label' => 'گفتگو با یک مهندس' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
