<?php
/**
 * Site footer.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mt_offices = mt_config( 'offices', array() );
$mt_contact = mt_config( 'contact', array() );
$mt_brand   = mt_config( 'brand.name', 'PIONER' );
$mt_sub     = isset( $_GET['sub'] ) ? sanitize_key( wp_unslash( $_GET['sub'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
?>
<footer class="mt-footer">
	<div class="mt-shell">
		<div class="mt-footer__hubs">
			<span class="mt-eyebrow">هاب‌های پروژه</span>
			<ul>
				<?php foreach ( $mt_offices as $office ) : ?>
					<li>
						<span class="mt-footer__hub-city"><?php echo esc_html( $office['city'] ); ?></span>
						<span class="mt-mono"><?php echo esc_html( $office['coords'] ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="mt-footer__main">
			<div class="mt-footer__brand">
				<a class="mt-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<svg class="mt-logo__mark" width="34" height="34" viewBox="0 0 40 40" fill="none" aria-hidden="true">
						<rect x="0.75" y="0.75" width="38.5" height="38.5" stroke="currentColor" stroke-width="1.5"/>
						<path d="M13 30V10h9.5a6 6 0 0 1 0 12H13" stroke="currentColor" stroke-width="2.6"/>
						<path d="M13 22h9.5" stroke="currentColor" stroke-width="2.6"/>
					</svg>
					<span class="mt-logo__word"><?php echo esc_html( $mt_brand ); ?></span>
				</a>
				<p class="mt-footer__desc">
					مهندسی و ساخت توربین‌های گازی و بخار، کمپرسورها، پمپ‌ها و تجهیزات تولید برق برای صنعت انرژی و صنایع سنگین.
				</p>

				<form class="mt-newsletter" id="newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="mt_subscribe">
					<?php wp_nonce_field( 'mt_subscribe', 'mt_nonce' ); ?>
					<label class="mt-eyebrow" for="mt-newsletter-email">خبرنامه مقالات</label>
					<div class="mt-newsletter__row">
						<input id="mt-newsletter-email" type="email" name="email" placeholder="ایمیل کاری شما" required>
						<button class="mt-btn mt-btn--sm" type="submit">عضویت<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></button>
					</div>
					<?php if ( 'ok' === $mt_sub ) : ?>
						<p class="mt-form-note is-ok">عضویت شما ثبت شد. یادداشت‌های مهندسی، حدوداً ماهی یک بار.</p>
					<?php elseif ( 'err' === $mt_sub ) : ?>
						<p class="mt-form-note is-error">لطفاً یک ایمیل معتبر وارد کنید.</p>
					<?php endif; ?>
				</form>
			</div>

			<nav class="mt-footer__col" aria-label="محصولات">
				<p class="mt-footer__title">محصولات</p>
				<ul>
					<li><a href="<?php echo esc_url( mt_link( 'products/?category=gas-steam-turbines' ) ); ?>">توربین‌های گازی و بخار</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'products/?category=industrial-compressors' ) ); ?>">کمپرسورهای صنعتی</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'products/?category=pumps-fluid-systems' ) ); ?>">پمپ‌ها و سیستم‌های سیال</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'products/?category=power-generation' ) ); ?>">تجهیزات تولید برق</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'products/?category=automation-digital' ) ); ?>">اتوماسیون و دیجیتال</a></li>
				</ul>
			</nav>

			<nav class="mt-footer__col" aria-label="خدمات">
				<p class="mt-footer__title">خدمات</p>
				<ul>
					<li><a href="<?php echo esc_url( mt_link( 'services/#engineering-design' ) ); ?>">مهندسی و طراحی</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'services/#manufacturing-fabrication' ) ); ?>">ساخت و تولید</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'services/#installation-commissioning' ) ); ?>">نصب و راه‌اندازی</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'services/#maintenance-service' ) ); ?>">نگهداری</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'services/#inspection-diagnostics' ) ); ?>">بازرسی</a></li>
				</ul>
			</nav>

			<nav class="mt-footer__col" aria-label="شرکت">
				<p class="mt-footer__title">شرکت</p>
				<ul>
					<li><a href="<?php echo esc_url( mt_page_url( 'about' ) ); ?>">درباره ما</a></li>
					<li><a href="<?php echo esc_url( mt_page_url( 'industries' ) ); ?>">صنایع</a></li>
					<li><a href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">پروژه‌ها</a></li>
					<li><a href="<?php echo esc_url( mt_page_url( 'technology' ) ); ?>">فناوری</a></li>
					<li><a href="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">اخبار و مقالات</a></li>
				</ul>
			</nav>

			<div class="mt-footer__col mt-footer__contact">
				<p class="mt-footer__title">تماس</p>
				<ul>
					<li><a href="tel:<?php echo esc_attr( $mt_contact['phone_href'] ); ?>"><?php echo esc_html( $mt_contact['phone'] ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( $mt_contact['email'] ); ?>"><?php echo esc_html( $mt_contact['email'] ); ?></a></li>
					<li><?php echo esc_html( $mt_contact['address'] ); ?></li>
					<li class="mt-mono"><?php echo esc_html( $mt_contact['hours'] ); ?></li>
				</ul>
				<div class="mt-social">
					<a href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>" aria-label="لینکدین"><?php echo mt_icon( 'linkedin' ); // phpcs:ignore ?></a>
					<a href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>" aria-label="تلگرام"><?php echo mt_icon( 'telegram' ); // phpcs:ignore ?></a>
					<a href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>" aria-label="یوتیوب"><?php echo mt_icon( 'youtube' ); // phpcs:ignore ?></a>
				</div>
			</div>
		</div>

		<div class="mt-footer__terminal">
			<p class="mt-mono">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( mt_config( 'brand.legal', 'PIONER' ) ); ?>. تمامی حقوق محفوظ است.</p>
			<p class="mt-mono">
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">حریم خصوصی</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">حقوقی و انطباق</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( home_url( '/wp-sitemap.xml' ) ); ?>">نقشه سایت</a>
			</p>
			<p class="mt-mono mt-footer__status"><span class="mt-dot"></span> سایت فعال است</p>
		</div>
	</div>
</footer>
