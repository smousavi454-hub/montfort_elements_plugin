<?php
/**
 * Site header: logo, mega navigation, search and quote action.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mt_nav     = mt_config( 'nav', array() );
$mt_contact = mt_config( 'contact', array() );
?>
<header class="mt-header" data-header>
	<div class="mt-header__inner">
		<a class="mt-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( mt_config( 'brand.legal' ) . ' — home' ); ?>">
			<svg class="mt-logo__mark" width="34" height="34" viewBox="0 0 40 40" fill="none" aria-hidden="true">
				<rect x="0.75" y="0.75" width="38.5" height="38.5" stroke="currentColor" stroke-width="1.5"/>
				<path d="M13 30V10h9.5a6 6 0 0 1 0 12H13" stroke="currentColor" stroke-width="2.6" stroke-linejoin="miter"/>
				<path d="M13 22h9.5" stroke="currentColor" stroke-width="2.6"/>
			</svg>
			<span class="mt-logo__word"><?php echo esc_html( mt_config( 'brand.name', 'PIONER' ) ); ?></span>
		</a>

		<nav class="mt-nav" aria-label="Primary">
			<ul class="mt-nav__list">
				<?php foreach ( $mt_nav as $item ) : ?>
					<?php
					$mega    = isset( $item['mega'] ) ? $item['mega'] : null;
					$url     = mt_page_url( $item['slug'] );
					$current = ( is_page( $item['slug'] ) || ( 'products' === $item['slug'] && is_singular( 'mt_product' ) ) || ( 'projects' === $item['slug'] && is_singular( 'mt_project' ) ) || ( 'news' === $item['slug'] && is_singular( 'mt_article' ) ) );
					?>
					<li class="mt-nav__item<?php echo $mega ? ' has-mega' : ''; ?>">
						<a class="mt-nav__link" href="<?php echo esc_url( $url ); ?>"<?php echo $current ? ' aria-current="page"' : ''; ?>>
							<?php echo esc_html( $item['label'] ); ?>
							<?php if ( $mega ) : ?>
								<?php echo mt_icon( 'chevron-down', 'mt-nav__caret' ); // phpcs:ignore ?>
							<?php endif; ?>
						</a>

						<?php if ( $mega ) : ?>
							<div class="mt-mega" role="group" aria-label="<?php echo esc_attr( $item['label'] ); ?> menu">
								<div class="mt-mega__inner">
									<p class="mt-eyebrow"><?php echo esc_html( $mega['eyebrow'] ); ?></p>
									<div class="mt-mega__grid">
										<?php foreach ( $mega['columns'] as $column ) : ?>
											<div class="mt-mega__col">
												<p class="mt-mega__title"><?php echo esc_html( $column['title'] ); ?></p>
												<ul>
													<?php foreach ( $column['items'] as $link ) : ?>
														<li>
															<a href="<?php echo esc_url( mt_link( $link[1] ) ); ?>">
																<?php echo esc_html( $link[0] ); ?>
																<?php echo mt_icon( 'arrow-up-right' ); // phpcs:ignore ?>
															</a>
														</li>
													<?php endforeach; ?>
												</ul>
											</div>
										<?php endforeach; ?>
									</div>

									<?php if ( ! empty( $mega['feature'] ) ) : ?>
										<?php $feature = $mega['feature']; ?>
										<a class="mt-mega__feature" href="<?php echo esc_url( mt_link( $feature['url'] ) ); ?>">
											<span class="mt-mega__feature-media">
												<?php echo mt_img( $feature['image'], $feature['title'], array( 'sizes' => '320px' ) ); // phpcs:ignore ?>
											</span>
											<span class="mt-mega__feature-body">
												<span class="mt-eyebrow"><?php echo esc_html( $feature['eyebrow'] ); ?></span>
												<strong><?php echo esc_html( $feature['title'] ); ?></strong>
												<span class="mt-mega__feature-text"><?php echo esc_html( $feature['text'] ); ?></span>
												<span class="mt-link">View product<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></span>
											</span>
										</a>
									<?php endif; ?>
								</div>
							</div>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>

		<div class="mt-header__actions">
			<button class="mt-icon-btn" type="button" data-search-open aria-label="Search the site" aria-haspopup="dialog">
				<?php echo mt_icon( 'search' ); // phpcs:ignore ?>
			</button>
			<a class="mt-header__phone" href="tel:<?php echo esc_attr( $mt_contact['phone_href'] ); ?>">
				<?php echo esc_html( $mt_contact['phone'] ); ?>
			</a>
			<a class="mt-btn mt-btn--sm mt-header__cta" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">
				Request a quote<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?>
			</a>
			<button class="mt-burger" type="button" data-menu-open aria-label="Open menu" aria-expanded="false" aria-controls="mt-drawer">
				<span></span><span></span>
			</button>
		</div>
	</div>
	<div class="mt-header__progress" data-progress aria-hidden="true"></div>
</header>

<div class="mt-drawer" id="mt-drawer" data-drawer hidden>
	<div class="mt-drawer__top">
		<span class="mt-eyebrow">Menu</span>
		<button class="mt-icon-btn" type="button" data-menu-close aria-label="Close menu">
			<?php echo mt_icon( 'close' ); // phpcs:ignore ?>
		</button>
	</div>
	<nav class="mt-drawer__nav" aria-label="Mobile">
		<?php foreach ( $mt_nav as $item ) : ?>
			<?php $mega = isset( $item['mega'] ) ? $item['mega'] : null; ?>
			<div class="mt-drawer__item">
				<?php if ( $mega ) : ?>
					<button class="mt-drawer__toggle" type="button" data-accordion aria-expanded="false">
						<?php echo esc_html( $item['label'] ); ?>
						<?php echo mt_icon( 'plus' ); // phpcs:ignore ?>
					</button>
					<div class="mt-drawer__panel" hidden>
						<?php foreach ( $mega['columns'] as $column ) : ?>
							<p class="mt-mega__title"><?php echo esc_html( $column['title'] ); ?></p>
							<ul>
								<?php foreach ( $column['items'] as $link ) : ?>
									<li><a href="<?php echo esc_url( mt_link( $link[1] ) ); ?>"><?php echo esc_html( $link[0] ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						<?php endforeach; ?>
						<a class="mt-link" href="<?php echo esc_url( mt_page_url( $item['slug'] ) ); ?>">All <?php echo esc_html( strtolower( $item['label'] ) ); ?><?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
					</div>
				<?php else : ?>
					<a class="mt-drawer__link" href="<?php echo esc_url( mt_page_url( $item['slug'] ) ); ?>">
						<?php echo esc_html( $item['label'] ); ?><?php echo mt_icon( 'arrow-up-right' ); // phpcs:ignore ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</nav>
	<div class="mt-drawer__foot">
		<a class="mt-btn mt-btn--block" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">Request a quote<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></a>
		<a class="mt-drawer__phone" href="tel:<?php echo esc_attr( $mt_contact['phone_href'] ); ?>"><?php echo esc_html( $mt_contact['phone'] ); ?></a>
		<p class="mt-mono"><?php echo esc_html( $mt_contact['email'] ); ?></p>
	</div>
</div>

<div class="mt-search" data-search hidden role="dialog" aria-modal="true" aria-label="Search">
	<div class="mt-search__inner">
		<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="mt-eyebrow" for="mt-search-input">Search products, projects and insights</label>
			<div class="mt-search__field">
				<input id="mt-search-input" type="search" name="s" placeholder="Gas turbine, compressor, digital twin…" value="<?php echo esc_attr( get_search_query() ); ?>" autocomplete="off">
				<button class="mt-btn" type="submit">Search<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></button>
			</div>
		</form>
		<div class="mt-search__links">
			<a href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">Products</a>
			<a href="<?php echo esc_url( mt_page_url( 'projects' ) ); ?>">Projects</a>
			<a href="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">Insights</a>
		</div>
		<button class="mt-icon-btn mt-search__close" type="button" data-search-close aria-label="Close search">
			<?php echo mt_icon( 'close' ); // phpcs:ignore ?>
		</button>
	</div>
</div>
