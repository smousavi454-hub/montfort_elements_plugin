<?php
/**
 * 404 page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta( 'صفحه یافت نشد', 'صفحه درخواستی وجود ندارد.' );

$mt_view = '404';

ob_start();
?>

<section class="mt-404" data-section="یافت نشد">
	<div class="mt-shell">
		<p class="mt-mono mt-404__code">خطای 404 · مسیر یافت نشد</p>
		<h1 class="mt-404__title">این خط در سرویس نیست.</h1>
		<p class="mt-lead">صفحه‌ای که درخواست کردید وجود ندارد یا جابه‌جا شده است. این بخش‌ها در حال کار هستند:</p>
		<div class="mt-404__links">
			<a class="mt-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
			<a class="mt-btn mt-btn--ghost" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">محصولات</a>
			<a class="mt-btn mt-btn--ghost" href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">پروژه‌ها</a>
			<a class="mt-btn mt-btn--ghost" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">تماس</a>
		</div>
	</div>
</section>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
