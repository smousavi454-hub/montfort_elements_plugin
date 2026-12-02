<?php
/**
 * Template helpers used by every site template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a value from the site configuration (dot notation supported).
 *
 * @param string $key     e.g. "brand.name" or "contact.phone".
 * @param mixed  $default Fallback.
 * @return mixed
 */
function mt_config( $key = null, $default = null ) {
	static $config = null;
	if ( null === $config ) {
		$config = require MONTFORT_SITE_PATH . 'config.php';
	}
	if ( null === $key ) {
		return $config;
	}
	$value = $config;
	foreach ( explode( '.', $key ) as $segment ) {
		if ( ! is_array( $value ) || ! array_key_exists( $segment, $value ) ) {
			return $default;
		}
		$value = $value[ $segment ];
	}
	return $value;
}

/**
 * Demo content (products, projects, articles, services, industries).
 */
function mt_content_data( $key = null ) {
	static $data = null;
	if ( null === $data ) {
		$data = require MONTFORT_SITE_PATH . 'content.php';
	}
	if ( null === $key ) {
		return $data;
	}
	return isset( $data[ $key ] ) ? $data[ $key ] : array();
}

/**
 * Public URL of a site page by slug.
 */
function mt_page_url( $slug = '' ) {
	$slug = trim( (string) $slug, '/' );
	return $slug ? home_url( '/' . $slug . '/' ) : home_url( '/' );
}

/**
 * Build a relative link used in configuration (resolved against home_url()).
 */
function mt_link( $path = '' ) {
	$path = ltrim( (string) $path, '/' );
	return home_url( '/' . $path );
}

/**
 * Image URL from the site asset directory.
 */
function mt_img_url( $name ) {
	return MONTFORT_SITE_URL . 'assets/img/' . rawurlencode( $name ) . '.jpg';
}

/**
 * Render an <img> with intrinsic dimensions, alt text and lazy loading.
 *
 * @param string $name  Image key without extension.
 * @param string $alt   Alternative text.
 * @param array  $args  class, eager, sizes, width, height.
 */
function mt_img( $name, $alt = '', $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'  => '',
			'eager'  => false,
			'sizes'  => '(max-width: 900px) 100vw, 50vw',
			'width'  => 0,
			'height' => 0,
		)
	);

	$file = MONTFORT_SITE_PATH . 'assets/img/' . $name . '.jpg';
	if ( ! $args['width'] || ! $args['height'] ) {
		$size = is_readable( $file ) ? @getimagesize( $file ) : false; // phpcs:ignore
		if ( $size ) {
			$args['width']  = $size[0];
			$args['height'] = $size[1];
		} else {
			$args['width']  = 1600;
			$args['height'] = 1000;
		}
	}

	return sprintf(
		'<img src="%1$s" alt="%2$s" width="%3$d" height="%4$d" class="%5$s" loading="%6$s" decoding="%7$s" sizes="%8$s"%9$s>',
		esc_url( mt_img_url( $name ) ),
		esc_attr( $alt ),
		(int) $args['width'],
		(int) $args['height'],
		esc_attr( $args['class'] ),
		$args['eager'] ? 'eager' : 'lazy',
		$args['eager'] ? 'sync' : 'async',
		esc_attr( $args['sizes'] ),
		$args['eager'] ? ' fetchpriority="high"' : ''
	);
}

/**
 * Include a template file from site/templates/.
 *
 * @param string $template Relative template name, without .php.
 * @param array  $vars     Variables extracted into the template.
 */
function mt_template_part( $template, $vars = array() ) {
	$file = MONTFORT_SITE_PATH . 'templates/' . $template . '.php';
	if ( ! file_exists( $file ) ) {
		return;
	}
	// phpcs:ignore WordPress.PHP.DontExtract.extract_extract
	extract( $vars, EXTR_SKIP );
	include $file;
}

/**
 * Inline icon (24px stroke set).
 */
function mt_icon( $name, $class = '' ) {
	$icons = array(
		'arrow-right'   => '<path d="M4 12h15M13 6l6 6-6 6"/>',
		'arrow-up-right'=> '<path d="M7 17 17 7M8 7h9v9"/>',
		'arrow-left'    => '<path d="M20 12H5M11 18l-6-6 6-6"/>',
		'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
		'search'        => '<circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4.5 4.5"/>',
		'close'         => '<path d="M6 6l12 12M18 6 6 18"/>',
		'menu'          => '<path d="M3 7h18M3 12h18M3 17h18"/>',
		'check'         => '<path d="m4 12 5 5L20 6"/>',
		'plus'          => '<path d="M12 5v14M5 12h14"/>',
		'minus'         => '<path d="M5 12h14"/>',
		'download'      => '<path d="M12 3v12M7 11l5 5 5-5M4 21h16"/>',
		'mail'          => '<rect x="3" y="5" width="18" height="14" rx="1"/><path d="m3 7 9 6 9-6"/>',
		'phone'         => '<path d="M6 3h3l2 5-2.5 1.5a12 12 0 0 0 6 6L16 13l5 2v3a2 2 0 0 1-2.2 2A17 17 0 0 1 4 5.2A2 2 0 0 1 6 3Z"/>',
		'pin'           => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.6"/>',
		'turbine'       => '<circle cx="12" cy="12" r="2.4"/><path d="M12 9.6c0-3 .8-5.6 2.6-6.2 1.8-.6 2.6 2.4 1.2 5.2M14.1 13.2c2.6 1.5 4.3 3.7 3.4 5.4-.9 1.7-3.4.4-5.1-2M9.9 13.2c-2.6 1.5-4.3 3.7-3.4 5.4.9 1.7 3.4.4 5.1-2"/>',
		'gauge'         => '<path d="M4 18a8 8 0 1 1 16 0"/><path d="M12 18 16 9"/><circle cx="12" cy="18" r="1.4"/>',
		'factory'       => '<path d="M3 21V10l5 3V10l5 3V7l8 4v10Z"/><path d="M7 21v-4M12 21v-4M17 21v-4"/>',
		'wrench'        => '<path d="M15.5 3a5 5 0 0 0-4.4 7.4L3 18.5 5.5 21l8.1-8.1A5 5 0 1 0 15.5 3Z"/>',
		'flow'          => '<path d="M3 8h9a4 4 0 0 1 0 8H8"/><path d="m6 13-3 3 3 3"/><path d="M17 5v14"/>',
		'shield'        => '<path d="M12 3 5 6v6c0 4.4 3 7.6 7 9 4-1.4 7-4.6 7-9V6Z"/><path d="m9 12 2 2 4-4"/>',
		'chip'          => '<rect x="7" y="7" width="10" height="10" rx="1"/><path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/>',
		'leaf'          => '<path d="M4 20c0-9 6-15 16-15 0 10-6 15-16 15Z"/><path d="M9 15c2-4 5-6 9-7"/>',
		'globe'         => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 3 2.6 15 0 18M12 3c-2.6 3-2.6 15 0 18"/>',
		'bolt'          => '<path d="M13 2 4 14h6l-1 8 9-12h-6Z"/>',
		'doc'           => '<path d="M6 3h8l4 4v14H6Z"/><path d="M14 3v4h4M9 12h6M9 16h6"/>',
		'clock'         => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'linkedin'      => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7.5 10v7M7.5 7.2v.1M11.5 17v-4a2.5 2.5 0 0 1 5 0v4"/>',
		'telegram'      => '<path d="M21 4 3 11l5 2 2 6 3-4 5 3Z"/><path d="m8 13 9-6"/>',
		'youtube'       => '<rect x="3" y="6" width="18" height="12" rx="3"/><path d="m11 10 4 2-4 2Z"/>',
	);

	$icons = array(
		'arrow-right'    => '<path d="M4 12h15M13 6l6 6-6 6"/>',
		'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
		'arrow-left'     => '<path d="M20 12H5M11 18l-6-6 6-6"/>',
		'chevron-down'   => '<path d="m6 9 6 6 6-6"/>',
		'search'         => '<circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4.5 4.5"/>',
		'close'          => '<path d="M6 6l12 12M18 6 6 18"/>',
		'menu'           => '<path d="M3 7h18M3 12h18M3 17h18"/>',
		'check'          => '<path d="m4 12 5 5L20 6"/>',
		'plus'           => '<path d="M12 5v14M5 12h14"/>',
		'minus'          => '<path d="M5 12h14"/>',
		'download'       => '<path d="M12 3v12M7 11l5 5 5-5M4 21h16"/>',
		'mail'           => '<rect x="3" y="5" width="18" height="14" rx="1"/><path d="m3 7 9 6 9-6"/>',
		'phone'          => '<path d="M6 3h3l2 5-2.5 1.5a12 12 0 0 0 6 6L16 13l5 2v3a2 2 0 0 1-2.2 2A17 17 0 0 1 4 5.2A2 2 0 0 1 6 3Z"/>',
		'pin'            => '<path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.6"/>',
		'turbine'        => '<circle cx="12" cy="12" r="2.4"/><path d="M12 9.6c0-3 .8-5.6 2.6-6.2 1.8-.6 2.6 2.4 1.2 5.2M14.1 13.2c2.6 1.5 4.3 3.7 3.4 5.4-.9 1.7-3.4.4-5.1-2M9.9 13.2c-2.6 1.5-4.3 3.7-3.4 5.4.9 1.7 3.4.4 5.1-2"/>',
		'gauge'          => '<path d="M4 18a8 8 0 1 1 16 0"/><path d="M12 18 16 9"/><circle cx="12" cy="18" r="1.4"/>',
		'factory'        => '<path d="M3 21V10l5 3V10l5 3V7l8 4v10Z"/><path d="M7 21v-4M12 21v-4M17 21v-4"/>',
		'wrench'         => '<path d="M15.5 3a5 5 0 0 0-4.4 7.4L3 18.5 5.5 21l8.1-8.1A5 5 0 1 0 15.5 3Z"/>',
		'flow'           => '<path d="M3 8h9a4 4 0 0 1 0 8H8"/><path d="m3 12 3 3-3 3"/><path d="M17 5v14"/>',
		'shield'         => '<path d="M12 3 5 6v6c0 4.4 3 7.6 7 9 4-1.4 7-4.6 7-9V6Z"/><path d="m9 12 2 2 4-4"/>',
		'chip'           => '<rect x="7" y="7" width="10" height="10" rx="1"/><path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/>',
		'leaf'           => '<path d="M4 20c0-9 6-15 16-15 0 10-6 15-16 15Z"/><path d="M9 15c2-4 5-6 9-7"/>',
		'globe'          => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 3 2.6 15 0 18M12 3c-2.6 3-2.6 15 0 18"/>',
		'bolt'           => '<path d="M13 2 4 14h6l-1 8 9-12h-6Z"/>',
		'doc'            => '<path d="M6 3h8l4 4v14H6Z"/><path d="M14 3v4h4M9 12h6M9 16h6"/>',
		'clock'          => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'linkedin'       => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7.5 10v7M7.5 7.2v.1M11.5 17v-4a2.5 2.5 0 0 1 5 0v4"/>',
		'telegram'       => '<path d="M21 4 3 11l5 2 2 6 3-4 5 3Z"/><path d="m8 13 9-6"/>',
		'youtube'        => '<rect x="3" y="6" width="18" height="12" rx="3"/><path d="m11 10 4 2-4 2Z"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return '<svg class="mt-icon mt-icon--' . esc_attr( $name ) . ( $class ? ' ' . esc_attr( $class ) : '' ) . '" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}

/**
 * Render a partial from templates/partials.
 */
function mt_partial( $name, $vars = array() ) {
	$file = MONTFORT_SITE_PATH . 'templates/partials/' . $name . '.php';
	if ( ! is_readable( $file ) ) {
		return;
	}
	// phpcs:ignore WordPress.PHP.DontExtract.extract_extract
	extract( $vars, EXTR_SKIP );
	include $file;
}

/**
 * Section heading block: index, label, title, lead and optional link.
 */
function mt_section_head( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'index' => '',
			'label' => '',
			'title' => '',
			'lead'  => '',
			'link'  => '',
			'link_label' => '',
			'tag'   => 'h2',
			'id'    => '',
		)
	);
	$tag = in_array( $args['tag'], array( 'h1', 'h2', 'h3' ), true ) ? $args['tag'] : 'h2';
	?>
	<header class="mt-section-head">
		<div class="mt-section-head__meta">
			<?php if ( $args['index'] ) : ?>
				<span class="mt-index"><?php echo esc_html( $args['index'] ); ?></span>
			<?php endif; ?>
			<?php if ( $args['label'] ) : ?>
				<span class="mt-eyebrow"><?php echo esc_html( $args['label'] ); ?></span>
			<?php endif; ?>
		</div>
		<div class="mt-section-head__body">
			<?php if ( $args['title'] ) : ?>
				<<?php echo esc_attr( $tag ); ?> class="mt-title"<?php echo $args['id'] ? ' id="' . esc_attr( $args['id'] ) . '"' : ''; ?>><?php echo wp_kses_post( $args['title'] ); ?></<?php echo esc_attr( $tag ); ?>>
			<?php endif; ?>
			<?php if ( $args['lead'] ) : ?>
				<p class="mt-lead"><?php echo wp_kses_post( $args['lead'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $args['link'] && $args['link_label'] ) : ?>
			<a class="mt-link mt-section-head__link" href="<?php echo esc_url( $args['link'] ); ?>">
				<?php echo esc_html( $args['link_label'] ); ?><?php echo mt_icon( 'arrow-right' ); // phpcs:ignore ?>
			</a>
		<?php endif; ?>
	</header>
	<?php
}

/**
 * Query seeded content in its authored order.
 *
 * @param string $type  Post type.
 * @param int    $limit Number of posts (-1 for all).
 * @param array  $args  Extra WP_Query arguments.
 * @return WP_Query
 */
function mt_posts( $type, $limit = -1, $args = array() ) {
	return new WP_Query(
		wp_parse_args(
			$args,
			array(
				'post_type'           => $type,
				'posts_per_page'      => $limit,
				'post_status'         => 'publish',
				'meta_key'            => '_mt_order',
				'orderby'             => 'meta_value_num',
				'order'               => 'ASC',
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		)
	);
}

/**
 * Gregorian to Jalali conversion, used for Persian dates.
 *
 * @param int $gy Year.
 * @param int $gm Month.
 * @param int $gd Day.
 * @return array [year, month, day]
 */
function mt_jalali_parts( $gy, $gm, $gd ) {
	$g_d_m = array( 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 );
	$gy2   = $gm > 2 ? $gy + 1 : $gy;
	$days  = 355666 + ( 365 * $gy ) + intdiv( $gy2 + 3, 4 ) - intdiv( $gy2 + 99, 100 ) + intdiv( $gy2 + 399, 400 ) + $gd + $g_d_m[ $gm - 1 ];
	$jy    = -1595 + ( 33 * intdiv( $days, 12053 ) );
	$days %= 12053;
	$jy   += 4 * intdiv( $days, 1461 );
	$days %= 1461;
	if ( $days > 365 ) {
		$jy  += intdiv( $days - 1, 365 );
		$days = ( $days - 1 ) % 365;
	}
	if ( $days < 186 ) {
		$jm = 1 + intdiv( $days, 31 );
		$jd = 1 + ( $days % 31 );
	} else {
		$jm = 7 + intdiv( $days - 186, 30 );
		$jd = 1 + ( ( $days - 186 ) % 30 );
	}
	return array( $jy, $jm, $jd );
}

/**
 * Format a date as a Persian editorial mono label.
 */
function mt_date( $post ) {
	$time   = strtotime( $post->post_date );
	$months = array( 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند' );
	list( $jy, $jm, $jd ) = mt_jalali_parts( (int) date( 'Y', $time ), (int) date( 'n', $time ), (int) date( 'j', $time ) );
	return $jd . ' ' . $months[ $jm - 1 ] . ' ' . $jy;
}

/**
 * First paragraph / trimmed text.
 */
function mt_trim( $text, $words = 24 ) {
	return wp_trim_words( wp_strip_all_tags( $text ), $words, '…' );
}
