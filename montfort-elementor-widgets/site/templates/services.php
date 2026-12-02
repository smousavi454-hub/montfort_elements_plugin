<?php
/**
 * Services page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'خدمات — مهندسی، ساخت، نصب و سرویس',
	'خدمات چرخه کامل برای ماشین‌آلات دوار: طراحی، ساخت، نصب، نگهداری، بازرسی، مشاوره و اتوماسیون.',
	mt_img_url( 'turbine-hall' )
);

$mt_services = mt_posts( 'mt_service', -1 );

$mt_view = 'services';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'خدمات چرخه عمر',
			'title'   => 'از موازنه حرارتی تا آخرین قطعه یدکی.',
			'lead'    => 'هفت خدمت که تمام عمر یک ماشین را پوشش می‌دهد. می‌توان آن‌ها را به‌صورت یک قرارداد یا یک مداخله واحد خرید.',
			'image'   => 'turbine-hall',
			'crumb'   => 'خدمات',
			'meta'    => array(
				'دامنه'        => 'طراحی تا سرویس',
				'خدمات میدانی' => 'اعزام در ۲۴ ساعت',
				'قراردادها'    => '۱ تا ۱۰ سال',
			),
		),
	)
);
?>

<section class="mt-section" data-section="خدمات">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '01',
				'label' => 'آنچه انجام می‌دهیم',
				'title' => 'یک سازمان، هفت خدمت به‌هم‌پیوسته.',
				'lead'  => 'هر خدمت را مهندسانی ارائه می‌دهند که روی شش خدمت دیگر هم کار می‌کنند؛ بنابراین یک مداخله سرویس می‌تواند مستقیماً به طراحی بازخورد بدهد.',
			)
		);
		?>
		<div class="mt-services">
			<?php
			$mt_i = 0;
			if ( $mt_services->have_posts() ) :
				while ( $mt_services->have_posts() ) :
					$mt_services->the_post();
					$mt_i++;
					$mt_service = get_post();
					$mt_icon    = get_post_meta( $mt_service->ID, '_mt_icon', true );
					$mt_image   = get_post_meta( $mt_service->ID, '_mt_image', true );
					$mt_bullets = get_post_meta( $mt_service->ID, '_mt_bullets', true );
					?>
					<article class="mt-service reveal" id="<?php echo esc_attr( $mt_service->post_name ); ?>">
						<div class="mt-service__head">
							<span class="mt-mono"><?php echo esc_html( str_pad( (string) $mt_i, 2, '0', STR_PAD_LEFT ) ); ?></span>
							<?php echo mt_icon( $mt_icon ? $mt_icon : 'gauge', 'mt-service__icon' ); // phpcs:ignore ?>
						</div>
						<div class="mt-service__body">
							<h2 class="mt-service__title"><?php echo esc_html( $mt_service->post_title ); ?></h2>
							<p class="mt-service__summary"><?php echo esc_html( $mt_service->post_excerpt ); ?></p>
							<p class="mt-body"><?php echo esc_html( $mt_service->post_content ); ?></p>
							<?php if ( is_array( $mt_bullets ) && $mt_bullets ) : ?>
								<ul class="mt-checklist mt-checklist--tight">
									<?php foreach ( $mt_bullets as $bullet ) : ?>
										<li><?php echo mt_icon( 'check' ); // phpcs:ignore ?><span><?php echo esc_html( $bullet ); ?></span></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>?service=<?php echo esc_attr( $mt_service->post_name ); ?>">گفتگو درباره این خدمت<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
						</div>
						<figure class="mt-service__media">
							<?php echo mt_img( $mt_image ? $mt_image : 'turbine-hall', $mt_service->post_title, array( 'sizes' => '(max-width: 900px) 100vw, 40vw' ) ); // phpcs:ignore ?>
						</figure>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>
		</div>
	</div>
</section>

<section class="mt-section mt-section--alt" data-section="قراردادهای خدمات">
	<div class="mt-shell mt-split">
		<div class="mt-split__text">
			<p class="mt-eyebrow">قراردادهای بلندمدت</p>
			<h2 class="mt-title">نگهداری برنامه‌ریزی‌شده ارزان‌تر از توقف برنامه‌ریزی‌نشده است.</h2>
			<p class="mt-body">قرارداد خدمات، زمان پاسخ، ذخیره قطعات یدکی و بازه بازرسی را پیش از هر خرابی تثبیت می‌کند. توقف‌ها حول تقویم تولید شما برنامه‌ریزی می‌شوند، نه تقویم ما.</p>
			<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">گفتگو درباره قرارداد<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
		<div class="mt-split__aside">
			<dl class="mt-kv">
				<div><dt class="mt-mono">پاسخ</dt><dd>اعزام اضطراری در ۲۴ ساعت</dd></div>
				<div><dt class="mt-mono">قطعات یدکی</dt><dd>موجودی رزرو برای هر ماشین</dd></div>
				<div><dt class="mt-mono">پایش</dt><dd>از سال اول در دامنه خدمات</dd></div>
				<div><dt class="mt-mono">گزارش‌دهی</dt><dd>بازبینی مهندسی فصلی</dd></div>
			</dl>
		</div>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'بسته خدمات ناوگان خود را تعریف کنید.', 'text' => 'فهرست ماشین‌ها و پروفیل کارکرد را بفرستید تا برنامه بازرسی و جدول سرویس ارائه کنیم.', 'label' => 'تماس با تیم خدمات' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
