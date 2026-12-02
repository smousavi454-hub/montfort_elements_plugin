<?php
/**
 * Technology & innovation page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'فناوری — دوقلوی دیجیتال، شبیه‌سازی و نگهداری پیش‌بینانه',
	'دوقلوی دیجیتال، شبیه‌سازی CFD و FEA، نگهداری پیش‌بینانه، اینترنت اشیای صنعتی و پایش برای ماشین‌آلات دوار.',
	mt_img_url( 'data-center' )
);

$mt_tech = mt_config( 'technology', array() );

$mt_view = 'technology';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'فناوری و نوآوری',
			'title'   => 'ماشین و مدل آن، با هم تحویل می‌شوند.',
			'lead'    => 'شبیه‌سازی طراحی را تعیین می‌کند، پایش آن را در سرویس اثبات می‌کند و هر دو از یک مدل استفاده می‌کنند. اینگونه است که تجهیز پس از تحویل دیگر یک جعبه سیاه نیست.',
			'image'   => 'data-center',
			'crumb'   => 'فناوری',
			'meta'    => array(
				'تخصص'      => 'مهندسی دیجیتال',
				'تحویل'     => 'مدل و خط مبنا با هر واحد',
				'داده'      => 'روی زیرساخت مشتری',
			),
		),
	)
);
?>

<section class="mt-section" data-section="دوقلوی دیجیتال">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '01',
				'label' => 'فیزیکی / دیجیتال',
				'title' => 'اسلایدر را جابه‌جا کنید: همان ماشین، این بار با سنسور.',
				'lead'  => 'لایه رویی، نمای دوقلوی دیجیتال است — کانال‌های سنسور، نقشه حرارتی و سایش پیش‌بینی‌شده روی تجهیزی که می‌بینید.',
			)
		);
		?>

		<div class="mt-scrub" data-scrub>
			<div class="mt-scrub__stage">
				<?php echo mt_img( 'turbine-hall', 'توربین بخار نصب‌شده در سالن نیروگاه', array( 'sizes' => '(max-width: 900px) 100vw, 1200px' ) ); // phpcs:ignore ?>

				<div class="mt-scrub__overlay" data-scrub-overlay aria-hidden="true">
					<?php echo mt_img( 'turbine-hall', '', array( 'sizes' => '(max-width: 900px) 100vw, 1200px' ) ); // phpcs:ignore ?>
					<div class="mt-scrub__tint"></div>
					<div class="mt-scrub__mesh"></div>
					<span class="mt-scrub__dot" style="--x:26%;--y:38%"><i></i><b class="mt-mono">BRG-01 · 62 °C</b></span>
					<span class="mt-scrub__dot" style="--x:48%;--y:56%"><i></i><b class="mt-mono">VIB · 2.1 mm/s</b></span>
					<span class="mt-scrub__dot" style="--x:67%;--y:34%"><i></i><b class="mt-mono">ΔP · 0.4 bar</b></span>
					<span class="mt-scrub__dot" style="--x:80%;--y:64%"><i></i><b class="mt-mono">EFF · 88.4%</b></span>
				</div>
			</div>

			<div class="mt-scrub__control">
				<label class="mt-mono" for="mt-scrub-range">فیزیکی</label>
				<input id="mt-scrub-range" type="range" min="0" max="100" value="52" step="1" data-scrub-input aria-label="نمایش لایه دوقلوی دیجیتال">
				<span class="mt-mono">دوقلوی دیجیتال</span>
			</div>
		</div>
	</div>
</section>

<section class="mt-section mt-section--alt" data-section="توانمندی‌ها">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '02',
				'label' => 'شش توانمندی',
				'title' => 'لایه دیجیتال واقعاً چه کاری انجام می‌دهد.',
				'lead'  => 'هر توانمندی یک خروجی مشخص و یک نتیجه قابل اندازه‌گیری دارد — نه یک لایسنس پلتفرم.',
			)
		);
		?>
		<div class="mt-tech-grid">
			<?php foreach ( $mt_tech as $i => $item ) : ?>
				<article class="mt-tech-card reveal" id="<?php echo esc_attr( $item['key'] ); ?>">
					<div class="mt-tech-card__media">
						<?php echo mt_img( $item['image'], $item['title'], array( 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
					</div>
					<div class="mt-tech-card__body">
						<p class="mt-mono"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></p>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p><?php echo esc_html( $item['text'] ); ?></p>
						<ul class="mt-tech-card__metrics">
							<?php foreach ( $item['metrics'] as $metric ) : ?>
								<li class="mt-mono"><?php echo esc_html( $metric ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mt-section" data-section="تحقیق و توسعه">
	<div class="mt-shell mt-split">
		<div class="mt-split__text">
			<p class="mt-eyebrow">تحقیق و توسعه</p>
			<h2 class="mt-title">داده آزمون بر نظر شخصی پیروز می‌شود.</h2>
			<p class="mt-body">کار توسعه ما حول میز آزمون سازمان یافته است: پروفیل پره جدید، آرایش سیل یا راهبرد کنترل تنها پس از اندازه‌گیری پذیرفته می‌شود. برنامه‌های جاری، تراکم گاز غنی از هیدروژن، بازده توربین بخار در بار جزئی و پیش‌بینی سایش یاتاقان را پوشش می‌دهد.</p>
			<p class="mt-body">مشتریان به‌عنوان سایت پایلوت به این برنامه‌ها می‌پیوندند. تجهیزات به هزینه ما به سنسور مجهز می‌شوند و داده حاصل با تیم مهندسی کارخانه به اشتراک گذاشته می‌شود.</p>
			<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">گفتگو درباره یک پروژه پایلوت<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		</div>
		<figure class="mt-split__media">
			<?php echo mt_img( 'control-room', 'اتاق کنترل کارخانه با کنسول‌های پایش', array( 'sizes' => '(max-width: 900px) 100vw, 50vw' ) ); // phpcs:ignore ?>
			<figcaption class="mt-mono">اتاق کنترل · پایش ناوگان</figcaption>
		</figure>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'ناوگان خود را روی یک خط مبنای قابل اندازه‌گیری بگذارید.', 'text' => 'می‌توانیم یک ماشین موجود را به سنسور مجهز کنیم و نخستین مدل کالیبره‌شده آن را تحویل دهیم.', 'label' => 'گفتگو با تیم دیجیتال' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
