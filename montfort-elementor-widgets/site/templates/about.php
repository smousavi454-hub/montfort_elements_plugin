<?php
/**
 * About page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'درباره PIONER — مهندسی، ساخت و خدمات',
	'معرفی شرکت، مأموریت، تاریخچه، ارزش‌ها و رهبری پایونیر مهندسی صنعتی.',
	mt_img_url( 'refinery-night' )
);

$mt_caps     = mt_config( 'capabilities', array() );
$mt_values   = mt_config( 'values', array() );
$mt_history  = mt_config( 'history', array() );
$mt_leaders  = mt_config( 'leadership', array() );
$mt_standards = mt_config( 'standards', array() );

$mt_view = 'about';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'شرکت',
			'title'   => 'یک سازمان واحد برای مهندسی، ساخت و خدمات.',
			'lead'    => 'PIONER که در سال 1997 تأسیس شد، ماشین‌آلات دوار پشت تولید برق، نفت و گاز، پتروشیمی و صنایع سنگین را می‌سازد و نگهداری می‌کند.',
			'image'   => 'refinery-night',
			'crumb'   => 'درباره ما',
			'meta'    => array(
				'تأسیس'   => mt_config( 'brand.founded', '1997' ),
				'مقر'     => 'یکاترینبورگ، روسیه',
				'تیم'     => 'بیش از 310 متخصص',
			),
		),
	)
);
?>

<section class="mt-section" data-section="نمای کلی">
	<div class="mt-shell mt-split">
		<div class="mt-split__text reveal">
			<div class="mt-section-head__meta">
				<span class="mt-index">01</span>
				<span class="mt-eyebrow">نمای کلی</span>
			</div>
			<h2 class="mt-title">ما پاسخگوی ماشین هستیم، نه فقط نقشه.</h2>
			<p class="mt-body">
				PIONER کار خود را به‌عنوان کارگاه تعمیر ماشین‌آلات آغاز کرد و به یک شرکت مهندسی و تولیدی تبدیل شد، چون مشتریان همان پرسش را تکرار می‌کردند: وقتی تجهیز کار نکند، چه کسی مسئول است؟ پاسخ ما این بود که طراحی، تولید و خدمات میدانی را در یک سازمان نگه داریم.
			</p>
			<p class="mt-body">
				امروز توربین‌های گازی و بخار، کمپرسورها، پمپ‌ها، مبدل‌های حرارتی و پکیج‌های تولید برق تأمین می‌کنیم و آن‌ها را در طول عمر خدمت نگهداری می‌کنیم. سالن تولید، دفتر محاسبات و تیم راه‌اندازی از یک سیستم اسناد مشترک استفاده می‌کنند؛ بنابراین تلرانسی که در بازبینی طراحی توافق می‌شود، همان تلرانسی است که روی سالن اندازه‌گیری می‌گردد.
			</p>
		</div>
		<figure class="mt-split__media reveal">
			<?php echo mt_img( 'turbine-hall', 'سالن توربین با واحدهای تولید برق نصب‌شده', array( 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
			<figcaption class="mt-mono">سالن توربین · واحد تقطیری 120 مگاواتی</figcaption>
		</figure>
	</div>
</section>

<section class="mt-section mt-section--tight" data-section="مأموریت">
	<div class="mt-shell">
		<div class="mt-panels">
			<div class="mt-panel reveal">
				<p class="mt-eyebrow">مأموریت</p>
				<h3>تجهیزات صنعتی را در تمام عمر خدمت، قابل پیش‌بینی کنیم.</h3>
				<p>برای محدوده بهره‌برداری طراحی می‌کنیم، در برابر آن آزمون می‌گیریم و سپس در سرویس به اندازه‌گیری ادامه می‌دهیم. قابلیت اطمینان یک خروجی مهندسی است، نه یک وعده.</p>
			</div>
			<div class="mt-panel reveal">
				<p class="mt-eyebrow">چشم‌انداز</p>
				<h3>یک سابقه دیجیتال برای هر ماشین در حال کار.</h3>
				<p>هر واحدی که تحویل می‌دهیم با یک مدل کالیبره‌شده و یک خط مبنا خارج می‌شود. با گذشت زمان، این سابقه به سودمندترین سند کارخانه تبدیل می‌شود.</p>
			</div>
		</div>
	</div>
</section>

<section class="mt-section" data-section="تاریخچه">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '02',
				'label' => 'تاریخچه',
				'title' => 'از کارگاه تعمیر تا شرکت تولیدی.',
			)
		);
		?>
		<ol class="mt-timeline">
			<?php foreach ( $mt_history as $item ) : ?>
				<li class="mt-timeline__item reveal">
					<span class="mt-timeline__year"><?php echo esc_html( $item[0] ); ?></span>
					<span class="mt-timeline__text"><?php echo esc_html( $item[1] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="mt-section mt-section--alt" data-section="ارزش‌ها">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '03',
				'label' => 'ارزش‌های بنیادین',
				'title' => 'کار در عمل چگونه انجام می‌شود.',
			)
		);
		?>
		<div class="mt-values">
			<?php foreach ( $mt_values as $i => $value ) : ?>
				<div class="mt-value reveal">
					<span class="mt-mono"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<h3><?php echo esc_html( $value[0] ); ?></h3>
					<p><?php echo esc_html( $value[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mt-section" data-section="رهبری">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '04',
				'label' => 'رهبری',
				'title' => 'چه کسی پاسخگوی چه چیزی است.',
				'lead'  => 'شرح نقش‌ها به‌جای عکس: شرکت نام‌ها و سوابق را هر زمان که منتشر شد اضافه می‌کند.',
			)
		);
		?>
		<div class="mt-leaders">
			<?php foreach ( $mt_leaders as $leader ) : ?>
				<div class="mt-leader reveal">
					<span class="mt-leader__mark" aria-hidden="true"></span>
					<h3><?php echo esc_html( $leader[0] ); ?></h3>
					<p><?php echo esc_html( $leader[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mt-section mt-section--alt" data-section="توانمندی">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '05',
				'label' => 'تخصص مهندسی',
				'title' => 'تخصص‌هایی که پشت هر قرارداد قرار دارند.',
			)
		);
		?>
		<div class="mt-caps mt-caps--compact">
			<?php foreach ( $mt_caps as $i => $cap ) : ?>
				<div class="mt-cap">
					<div class="mt-cap__top">
						<span class="mt-mono"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<?php echo mt_icon( $cap[2], 'mt-cap__icon' ); // phpcs:ignore ?>
					</div>
					<h3 class="mt-cap__title"><?php echo esc_html( $cap[0] ); ?></h3>
					<p class="mt-cap__text"><?php echo esc_html( $cap[1] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mt-section" id="quality" data-section="کیفیت">
	<div class="mt-shell mt-split">
		<div class="mt-split__text">
			<div class="mt-section-head__meta">
				<span class="mt-index">06</span>
				<span class="mt-eyebrow">استانداردها و گواهی‌ها</span>
			</div>
			<h2 class="mt-title">تعهد به کیفیت.</h2>
			<p class="mt-body">
				هر سفارش پیش از آغاز ساخت، برنامه بازرسی و آزمونی دارد که با مشتری توافق شده است. گواهی مواد، سوابق ابعادی و نتایج آزمون در پرونده تحویل گردآوری می‌شوند.
			</p>
			<p class="mt-body">
				سیستم مدیریت کیفیت ما بر اساس ISO 9001:2015 گواهی شده است. رویه طراحی و ساخت از استانداردهای مرجع زیر پیروی می‌کند و بر حسب نوع تجهیز و مشخصات مشتری اعمال می‌شود.
			</p>
		</div>
		<ul class="mt-standards">
			<?php foreach ( $mt_standards as $standard ) : ?>
				<li>
					<span class="mt-standards__code"><?php echo esc_html( $standard[0] ); ?></span>
					<span class="mt-standards__desc"><?php echo esc_html( $standard[1] ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'با تیم پشت تجهیزات گفتگو کنید.', 'text' => 'تماس‌های مهندسی، خدمات و بازرگانی در یک جا.', 'label' => 'تماس با ما' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
