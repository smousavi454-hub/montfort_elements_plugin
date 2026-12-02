<?php
/**
 * Fixed status rail — industrial control-panel motif.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="mt-statusbar" aria-hidden="true">
	<span class="mt-statusbar__cell"><span class="mt-dot"></span> سیستم فعال</span>
	<span class="mt-statusbar__cell" data-status-section>بخش 01 — نمای کلی</span>
	<span class="mt-statusbar__cell mt-statusbar__right">
		<span data-status-scroll>000</span>% اسکرول
		<span class="mt-statusbar__sep"></span>
		<?php echo esc_html( mt_config( 'brand.name', 'PIONER' ) ); ?> / سیستم‌های صنعتی
	</span>
</div>
