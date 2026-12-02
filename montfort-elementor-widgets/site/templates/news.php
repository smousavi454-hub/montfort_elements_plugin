<?php
/**
 * News & insights listing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

Montfort_Site::set_meta(
	'News & insights — engineering notes from the field',
	'Articles on equipment behaviour, project delivery, quality and the data behind industrial engineering.',
	mt_img_url( 'data-center' )
);

$mt_topic = isset( $_GET['topic'] ) ? sanitize_key( wp_unslash( $_GET['topic'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$mt_q     = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$mt_terms = get_terms(
	array(
		'taxonomy'   => 'mt_topic',
		'hide_empty' => false,
	)
);

$mt_args = array();
if ( $mt_topic ) {
	$mt_args['tax_query'] = array(
		array( 'taxonomy' => 'mt_topic', 'field' => 'slug', 'terms' => $mt_topic ),
	);
}
if ( $mt_q ) {
	$mt_args['s'] = $mt_q;
}

$mt_query   = mt_posts( 'mt_article', -1, $mt_args );
$mt_feature = null;

if ( ! $mt_topic && ! $mt_q && $mt_query->have_posts() ) {
	$mt_posts_all = $mt_query->posts;
	$mt_feature   = array_shift( $mt_posts_all );
}

$mt_view = 'news';

ob_start();

mt_partial(
	'page-hero',
	array(
		'args' => array(
			'eyebrow' => 'News & insights',
			'title'   => 'What the equipment taught us.',
			'lead'    => 'Engineering notes, project updates and the occasional correction of a comfortable assumption.',
			'image'   => 'data-center',
			'crumb'   => 'News & insights',
			'meta'    => array(
				'Cadence' => 'Monthly',
				'Topics'  => '6',
				'Author'  => 'Engineering team',
			),
		),
	)
);
?>

<?php if ( $mt_feature ) : ?>
	<section class="mt-section mt-section--tight" data-section="Featured">
		<div class="mt-shell">
			<?php
			$mt_f_image = get_post_meta( $mt_feature->ID, '_mt_image', true );
			$mt_f_terms = get_the_terms( $mt_feature->ID, 'mt_topic' );
			$mt_f_topic = ( $mt_f_terms && ! is_wp_error( $mt_f_terms ) ) ? $mt_f_terms[0]->name : 'Insight';
			?>
			<a class="mt-feature" href="<?php echo esc_url( get_permalink( $mt_feature ) ); ?>">
				<span class="mt-feature__media">
					<?php echo mt_img( $mt_f_image ? $mt_f_image : 'data-center', $mt_feature->post_title, array( 'sizes' => '(max-width: 900px) 100vw, 60vw' ) ); // phpcs:ignore ?>
				</span>
				<span class="mt-feature__body">
					<span class="mt-mono"><?php echo esc_html( mt_date( $mt_feature ) ); ?> · <?php echo esc_html( $mt_f_topic ); ?></span>
					<span class="mt-feature__title"><?php echo esc_html( $mt_feature->post_title ); ?></span>
					<span class="mt-feature__text"><?php echo esc_html( wp_trim_words( $mt_feature->post_excerpt, 34, '…' ) ); ?></span>
					<span class="mt-link">Read article<?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?></span>
				</span>
			</a>
		</div>
	</section>
<?php endif; ?>

<section class="mt-section" data-section="All insights">
	<div class="mt-shell">
		<div class="mt-toolbar">
			<div class="mt-chips" role="group" aria-label="Filter by topic">
				<a class="mt-chip<?php echo $mt_topic ? '' : ' is-active'; ?>" href="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">All topics</a>
				<?php if ( ! is_wp_error( $mt_terms ) ) : ?>
					<?php foreach ( $mt_terms as $term ) : ?>
						<a class="mt-chip<?php echo $term->slug === $mt_topic ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'topic', $term->slug, mt_page_url( 'news' ) ) ); ?>">
							<?php echo esc_html( $term->name ); ?>
						</a>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>

			<form class="mt-toolbar__search" method="get" action="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">
				<?php if ( $mt_topic ) : ?>
					<input type="hidden" name="topic" value="<?php echo esc_attr( $mt_topic ); ?>">
				<?php endif; ?>
				<label class="mt-mono" for="mt-news-search">Search insights</label>
				<div class="mt-toolbar__field">
					<input id="mt-news-search" type="search" name="q" value="<?php echo esc_attr( $mt_q ); ?>" placeholder="Digital twin, outage, quality…">
					<button class="mt-icon-btn" type="submit" aria-label="Search insights"><?php echo mt_icon( 'search' ); // phpcs:ignore ?></button>
				</div>
			</form>
		</div>

		<div class="mt-results-bar">
			<p class="mt-mono">
				<?php echo esc_html( (string) $mt_query->found_posts ); ?> article<?php echo 1 === $mt_query->found_posts ? '' : 's'; ?>
				<?php if ( $mt_q ) : ?>for “<?php echo esc_html( $mt_q ); ?>”<?php endif; ?>
			</p>
			<?php if ( $mt_topic || $mt_q ) : ?>
				<a class="mt-link" href="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">Clear filters<?php echo mt_icon( 'close' ); // phpcs:ignore ?></a>
			<?php endif; ?>
		</div>

		<?php if ( $mt_query->have_posts() ) : ?>
			<div class="mt-articles">
				<?php
				$mt_skip = $mt_feature ? $mt_feature->ID : 0;
				while ( $mt_query->have_posts() ) :
					$mt_query->the_post();
					if ( get_the_ID() === $mt_skip ) {
						continue;
					}
					mt_partial( 'card-article', array( 'post' => get_post() ) );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<div class="mt-empty">
				<p class="mt-mono">No results</p>
				<h2>Nothing published under this filter yet.</h2>
				<p>Try another topic, or browse all articles.</p>
				<a class="mt-btn" href="<?php echo esc_url( mt_page_url( 'news' ) ); ?>">Show all insights</a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php mt_partial( 'cta', array( 'args' => array( 'title' => 'Get these notes by email.', 'text' => 'Roughly once a month, written by the engineers doing the work.', 'label' => 'Subscribe in the footer', 'url' => '#newsletter' ) ) ); ?>

<?php
$mt_body = ob_get_clean();
include MONTFORT_SITE_PATH . 'templates/layout.php';
