<?php
/**
 * 404 page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta( 'Page not found', 'The requested page does not exist.' );

$mt_view = '404';

ob_start();
?>

<section class="mt-404" data-section="Not found">
	<div class="mt-shell">
		<p class="mt-mono mt-404__code">Error 404 · Route not found</p>
		<h1 class="mt-404__title">This line is not in service.</h1>
		<p class="mt-lead">The page you requested does not exist, or has been moved. These sections are running:</p>
		<div class="mt-404__links">
			<a class="mt-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Home<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
			<a class="mt-btn mt-btn--ghost" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">Products</a>
			<a class="mt-btn mt-btn--ghost" href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">Projects</a>
			<a class="mt-btn mt-btn--ghost" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">Contact</a>
		</div>
	</div>
</section>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
