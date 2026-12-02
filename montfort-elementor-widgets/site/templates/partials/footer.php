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
			<span class="mt-eyebrow">Project hubs</span>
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
					Engineering and manufacturing of gas and steam turbines, compressors, pumps and power generation equipment for energy and heavy industry.
				</p>

				<form class="mt-newsletter" id="newsletter" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="mt_subscribe">
					<?php wp_nonce_field( 'mt_subscribe', 'mt_nonce' ); ?>
					<label class="mt-eyebrow" for="mt-newsletter-email">Insights newsletter</label>
					<div class="mt-newsletter__row">
						<input id="mt-newsletter-email" type="email" name="email" placeholder="Your work email" required>
						<button class="mt-btn mt-btn--sm" type="submit">Subscribe<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></button>
					</div>
					<?php if ( 'ok' === $mt_sub ) : ?>
						<p class="mt-form-note is-ok">Subscribed. Engineering notes, roughly once a month.</p>
					<?php elseif ( 'err' === $mt_sub ) : ?>
						<p class="mt-form-note is-error">Please enter a valid email address.</p>
					<?php endif; ?>
				</form>
			</div>

			<nav class="mt-footer__col" aria-label="Products">
				<p class="mt-footer__title">Products</p>
				<ul>
					<li><a href="<?php echo esc_url( mt_link( 'products/?category=gas-steam-turbines' ) ); ?>">Gas &amp; steam turbines</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'products/?category=industrial-compressors' ) ); ?>">Industrial compressors</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'products/?category=pumps-fluid-systems' ) ); ?>">Pumps &amp; fluid systems</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'products/?category=power-generation' ) ); ?>">Power generation</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'products/?category=automation-digital' ) ); ?>">Automation &amp; digital</a></li>
				</ul>
			</nav>

			<nav class="mt-footer__col" aria-label="Services">
				<p class="mt-footer__title">Services</p>
				<ul>
					<li><a href="<?php echo esc_url( mt_link( 'services/#engineering-design' ) ); ?>">Engineering &amp; design</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'services/#manufacturing-fabrication' ) ); ?>">Manufacturing</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'services/#installation-commissioning' ) ); ?>">Installation</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'services/#maintenance-service' ) ); ?>">Maintenance</a></li>
					<li><a href="<?php echo esc_url( mt_link( 'services/#inspection-diagnostics' ) ); ?>">Inspection</a></li>
				</ul>
			</nav>

			<nav class="mt-footer__col" aria-label="Company">
				<p class="mt-footer__title">Company</p>
				<ul>
					<li><a href="<?php echo esc_url( mt_page_url( 'about' ) ); ?>">About us</a></li>
					<li><a href="<?php echo esc_url( mt_page_url( 'industries' ) ); ?>">Industries</a></li>
					<li><a href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">Projects</a></li>
					<li><a href="<?php echo esc_url( mt_page_url( 'technology' ) ); ?>">Technology</a></li>
					<li><a href="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">News &amp; insights</a></li>
				</ul>
			</nav>

			<div class="mt-footer__col mt-footer__contact">
				<p class="mt-footer__title">Contact</p>
				<ul>
					<li><a href="tel:<?php echo esc_attr( $mt_contact['phone_href'] ); ?>"><?php echo esc_html( $mt_contact['phone'] ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( $mt_contact['email'] ); ?>"><?php echo esc_html( $mt_contact['email'] ); ?></a></li>
					<li><?php echo esc_html( $mt_contact['address'] ); ?></li>
					<li class="mt-mono"><?php echo esc_html( $mt_contact['hours'] ); ?></li>
				</ul>
				<div class="mt-social">
					<a href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>" aria-label="LinkedIn"><?php echo mt_icon( 'linkedin' ); // phpcs:ignore ?></a>
					<a href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>" aria-label="Telegram"><?php echo mt_icon( 'telegram' ); // phpcs:ignore ?></a>
					<a href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>" aria-label="YouTube"><?php echo mt_icon( 'youtube' ); // phpcs:ignore ?></a>
				</div>
			</div>
		</div>

		<div class="mt-footer__terminal">
			<p class="mt-mono">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( mt_config( 'brand.legal', 'PIONER' ) ); ?>. All rights reserved.</p>
			<p class="mt-mono">
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">Legal &amp; compliance</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( home_url( '/wp-sitemap.xml' ) ); ?>">Sitemap</a>
			</p>
			<p class="mt-mono mt-footer__status"><span class="mt-dot"></span> Site operational</p>
		</div>
	</div>
</footer>
