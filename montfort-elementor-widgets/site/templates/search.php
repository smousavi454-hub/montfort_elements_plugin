<?php
/**
 * Search results.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wp_query;

$mt_term = get_search_query();
$mt_total = (int) $wp_query->found_posts;

Montfort_Site::set_meta(
	'Search: ' . $mt_term,
	'Search results across products, projects and insights.',
	mt_img_url( 'control-room' )
);

$mt_view = 'search';

ob_start();
?>

<section class="mt-page-hero mt-page-hero--compact" data-section="Search">
	<div class="mt-shell mt-page-hero__inner">
		<nav class="mt-crumb" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
			<span aria-hidden="true">/</span>
			<span>Search</span>
		</nav>
		<p class="mt-eyebrow">Search</p>
		<h1 class="mt-page-hero__title">“<?php echo esc_html( $mt_term ); ?>”</h1>
		<p class="mt-page-hero__lead"><?php echo esc_html( (string) $mt_total ); ?> result<?php echo 1 === $mt_total ? '' : 's'; ?> across products, projects and insights.</p>

		<form class="mt-toolbar__search mt-toolbar__search--wide" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="mt-mono" for="mt-search-page">Refine search</label>
			<div class="mt-toolbar__field">
				<input id="mt-search-page" type="search" name="s" value="<?php echo esc_attr( $mt_term ); ?>">
				<button class="mt-icon-btn" type="submit" aria-label="Search"><?php echo mt_icon( 'search' ); // phpcs:ignore ?></button>
			</div>
		</form>
	</div>
</section>

<section class="mt-section mt-section--tight" data-section="Results">
	<div class="mt-shell">
		<?php if ( $wp_query->have_posts() ) : ?>
			<ul class="mt-results">
				<?php
				while ( $wp_query->have_posts() ) :
					$wp_query->the_post();
					$mt_type = get_post_type();
					$mt_label = 'Page';
					$mt_link  = get_permalink();
					if ( 'mt_product' === $mt_type ) {
						$mt_label = 'Product';
					} elseif ( 'mt_project' === $mt_type ) {
						$mt_label = 'Project';
					} elseif ( 'mt_article' === $mt_type ) {
						$mt_label = 'Insight';
					}
					?>
					<li class="mt-result">
						<a href="<?php echo esc_url( $mt_link ); ?>">
							<span class="mt-mono mt-result__type"><?php echo esc_html( $mt_label ); ?></span>
							<span class="mt-result__title"><?php echo esc_html( get_the_title() ); ?></span>
							<span class="mt-result__text"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 26, '…' ) ); ?></span>
							<span class="mt-result__arrow"><?php echo mt_icon( 'arrow-up-right' ); // phpcs:ignore ?></span>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>

			<?php
			$mt_prev = get_previous_posts_link( 'Newer results' );
			$mt_next = get_next_posts_link( 'Older results' );
			if ( $mt_prev || $mt_next ) :
				?>
				<div class="mt-pagination">
					<?php echo wp_kses_post( $mt_prev ); ?>
					<?php echo wp_kses_post( $mt_next ); ?>
				</div>
			<?php endif; ?>

		<?php else : ?>
			<div class="mt-empty">
				<p class="mt-mono">No results</p>
				<h2>Nothing found for “<?php echo esc_html( $mt_term ); ?>”.</h2>
				<p>Try a product family, a sector or a technology term — or ask us directly.</p>
				<div class="mt-empty__actions">
					<a class="mt-btn" href="<?php echo esc_url( mt_page_url( 'products' ) ); ?>">Browse products</a>
					<a class="mt-btn mt-btn--ghost" href="<?php echo esc_url( mt_page_url( 'contact' ) ); ?>">Ask an engineer</a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php mt_partial( 'cta' ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
