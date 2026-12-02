<?php
/**
 * Contact page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'تماس — مهندسی، خدمات و فروش',
	'تماس با PIONER: درخواست پیش‌فاکتور، گفتگو درباره قرارداد خدمات یا ارتباط با دفتر منطقه‌ای.',
	mt_img_url( 'power-substation' )
);

$mt_offices = mt_config( 'offices', array() );
$mt_contact = mt_config( 'contact', array() );

$mt_view = 'contact';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'تماس',
			'title'   => 'با کارکرد شروع کنید، نه با کاغذبازی.',
			'lead'    => 'شرایط بهره‌برداری، محدودیت یا مسئله را بفرستید. پاسخ از سوی یک مهندس می‌آید، نه یک مرکز تماس.',
			'image'   => 'power-substation',
			'crumb'   => 'تماس',
			'meta'    => array(
				'پاسخ'   => '۱ روز کاری',
				'ساعات'  => $mt_contact['hours'],
				'سرویس'  => 'خط اضطراری ۲۴ ساعته',
			),
		),
	)
);
?>

<section class="mt-section" data-section="فرم تماس">
	<div class="mt-shell mt-form-layout">
		<div class="mt-form-layout__intro">
			<p class="mt-eyebrow">ارسال درخواست</p>
			<h2 class="mt-title">بگویید تجهیز باید چه کاری انجام دهد.</h2>
			<p class="mt-body">جزئیات مفید: سیال، دبی، فشار، دما، شرایط سایت، زمان تحویل مورد نیاز و استانداردی که کارخانه بر پایه آن کار می‌کند. اگر برخی را نمی‌دانید، بگویید — در تعیین آن‌ها کمک می‌کنیم.</p>

			<dl class="mt-contact-list">
				<div>
					<dt class="mt-mono">تلفن</dt>
					<dd><a href="tel:<?php echo esc_attr( $mt_contact['phone_href'] ); ?>"><?php echo esc_html( $mt_contact['phone'] ); ?></a></dd>
				</div>
				<div>
					<dt class="mt-mono">عمومی</dt>
					<dd><a href="mailto:<?php echo esc_attr( $mt_contact['email'] ); ?>"><?php echo esc_html( $mt_contact['email'] ); ?></a></dd>
				</div>
				<div>
					<dt class="mt-mono">فروش</dt>
					<dd><a href="mailto:<?php echo esc_attr( $mt_contact['sales_email'] ); ?>"><?php echo esc_html( $mt_contact['sales_email'] ); ?></a></dd>
				</div>
				<div>
					<dt class="mt-mono">دفتر مرکزی</dt>
					<dd><?php echo esc_html( $mt_contact['address'] ); ?></dd>
				</div>
			</dl>
		</div>

		<div class="mt-form-layout__form">
			<?php
			$mt_service = isset( $_GET['service'] ) ? sanitize_text_field( wp_unslash( $_GET['service'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
			mt_partial(
				'contact-form',
				array(
					'args' => array(
						'subject' => $mt_service ? 'درخواست خدمات — ' . $mt_service : '',
						'type'    => $mt_service ? 'خدمات و نگهداری' : 'استعلام عمومی',
					),
				)
			);
			?>
		</div>
	</div>
</section>

<section class="mt-section mt-section--alt" data-section="دفاتر">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'index' => '02',
				'label' => 'دفاتر و نمایندگان',
				'title' => 'چهار هاب، یک استاندارد مهندسی.',
			)
		);
		?>
		<div class="mt-offices">
			<?php foreach ( $mt_offices as $office ) : ?>
				<div class="mt-office reveal">
					<p class="mt-mono mt-office__coords"><?php echo esc_html( $office['coords'] ); ?></p>
					<h3><?php echo esc_html( $office['city'] ); ?></h3>
					<p class="mt-office__role"><?php echo esc_html( $office['role'] ); ?></p>
					<address>
						<?php echo esc_html( $office['address'] ); ?><br>
						<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $office['phone'] ) ); ?>"><?php echo esc_html( $office['phone'] ); ?></a><br>
						<a href="mailto:<?php echo esc_attr( $office['email'] ); ?>"><?php echo esc_html( $office['email'] ); ?></a>
					</address>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="mt-section" data-section="موقعیت">
	<div class="mt-shell">
		<?php
		mt_section_head(
			array(
				'label' => 'دفتر مرکزی',
				'title' => 'یکاترینبورگ، روسیه.',
			)
		);
		?>
		<div class="mt-map" role="img" aria-label="نقشه شماتیک دفتر مرکزی و هاب‌های منطقه‌ای">
			<div class="mt-map__grid" aria-hidden="true"></div>
			<?php
			$mt_nodes = array(
				array( 'یکاترینبورگ', '56.8° N', '34%', '38%', true ),
				array( 'مسکو', '55.7° N', '22%', '46%', false ),
				array( 'مینسک', '53.9° N', '15%', '52%', false ),
				array( 'آلماتی', '43.2° N', '58%', '62%', false ),
			);
			foreach ( $mt_nodes as $node ) :
				?>
				<span class="mt-map__node<?php echo $node[4] ? ' is-hq' : ''; ?>" style="--x:<?php echo esc_attr( $node[2] ); ?>;--y:<?php echo esc_attr( $node[3] ); ?>">
					<i aria-hidden="true"></i>
					<b><?php echo esc_html( $node[0] ); ?></b>
					<small class="mt-mono"><?php echo esc_html( $node[1] ); ?></small>
				</span>
			<?php endforeach; ?>
			<p class="mt-mono mt-map__note">نقشه جای‌نگهدار — با نقشه تعاملی جایگزین شود.</p>
		</div>
	</div>
</section>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
