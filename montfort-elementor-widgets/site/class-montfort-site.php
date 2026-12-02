<?php
/**
 * Front-end routing, assets and SEO for the industrial website.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Montfort_Site {

	private static $instance = null;

	/** @var bool Whether the current request is rendered by this module. */
	private $active = false;

	/** @var array Per-request document metadata. */
	private static $meta = array(
		'title'       => '',
		'description' => '',
		'image'       => '',
		'type'        => 'website',
	);

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function init() {
		add_filter( 'template_include', array( $this, 'template_include' ), 99 );
		add_action( 'wp_enqueue_scripts', array( $this, 'assets' ), 100 );
		add_filter( 'document_title_parts', array( $this, 'title_parts' ) );
		add_filter( 'body_class', array( $this, 'body_class' ) );
		add_action( 'wp_head', array( $this, 'head_meta' ), 2 );
		add_action( 'wp_head', array( $this, 'json_ld' ), 20 );
		add_action( 'template_redirect', array( $this, 'maybe_datasheet' ), 5 );
		add_filter( 'redirect_canonical', array( $this, 'preview_canonical' ), 10, 2 );
	}

	/**
	 * The preview proxy forwards an internal host while WordPress is configured
	 * with the public origin, so core's canonical redirect sends some URLs
	 * (front page, sitemaps) back to themselves in a loop.
	 *
	 * Only in the sandbox (BASE44_PREVIEW_MODE=1) are canonical redirects
	 * suppressed; production behaviour, and any environment where the flag is
	 * unset, keeps core's canonical handling untouched.
	 *
	 * @param string|false $redirect_url  Canonical target.
	 * @param string       $requested_url Requested URL.
	 * @return string|false
	 */
	public function preview_canonical( $redirect_url, $requested_url ) {
		if ( '1' !== getenv( 'BASE44_PREVIEW_MODE' ) ) {
			return $redirect_url;
		}
		return false;
	}

	/**
	 * Document metadata for the template currently rendering.
	 */
	public static function set_meta( $title, $description = '', $image = '', $type = 'website' ) {
		self::$meta['title']       = $title;
		self::$meta['description'] = $description;
		self::$meta['image']       = $image;
		self::$meta['type']        = $type;
	}

	public static function meta( $key ) {
		return isset( self::$meta[ $key ] ) ? self::$meta[ $key ] : '';
	}

	/* ---------------------------------------------------------------------
	 * Routing
	 * ------------------------------------------------------------------- */

	public function template_include( $template ) {
		$view = $this->resolve_view();

		if ( ! $view ) {
			return $template;
		}

		$file = MONTFORT_SITE_PATH . 'templates/' . $view . '.php';
		if ( ! is_readable( $file ) ) {
			return $template;
		}

		$this->active = true;
		return $file;
	}

	private function resolve_view() {
		if ( is_404() ) {
			return '404';
		}
		if ( is_search() ) {
			return 'search';
		}
		if ( is_front_page() ) {
			return 'home';
		}
		if ( is_singular( 'mt_product' ) ) {
			return 'product';
		}
		if ( is_singular( 'mt_project' ) ) {
			return 'project';
		}
		if ( is_singular( 'mt_article' ) ) {
			return 'article';
		}
		if ( is_page() ) {
			$template = get_post_meta( get_queried_object_id(), '_mt_template', true );
			if ( $template && preg_match( '/^[a-z0-9-]+$/', $template ) ) {
				return $template;
			}
		}
		return null;
	}

	/* ---------------------------------------------------------------------
	 * Assets
	 * ------------------------------------------------------------------- */

	/**
	 * Drop theme/block styles so the site design is not altered by the theme.
	 */
	public function assets() {
		if ( ! $this->active ) {
			return;
		}

		$keep = array( 'mt-fonts', 'mt-site', 'mt-datasheet', 'admin-bar' );
		foreach ( (array) wp_styles()->queue as $handle ) {
			if ( ! in_array( $handle, $keep, true ) ) {
				wp_dequeue_style( $handle );
			}
		}

		// The site templates are self-contained; Elementor's front-end scripts
		// are not used here and would run without their config object.
		foreach ( (array) wp_scripts()->queue as $handle ) {
			if ( 0 === strpos( $handle, 'elementor' ) ) {
				wp_dequeue_script( $handle );
			}
		}

		wp_enqueue_style(
			'mt-fonts',
			'https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap',
			array(),
			null
		);

		$css = MONTFORT_SITE_PATH . 'assets/css/site.css';
		wp_enqueue_style( 'mt-site', MONTFORT_SITE_URL . 'assets/css/site.css', array( 'mt-fonts' ), is_readable( $css ) ? filemtime( $css ) : '1.0.0' );

		if ( is_singular( 'mt_product' ) && isset( $_GET['datasheet'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			$sheet = MONTFORT_SITE_PATH . 'assets/css/datasheet.css';
			wp_enqueue_style( 'mt-datasheet', MONTFORT_SITE_URL . 'assets/css/datasheet.css', array( 'mt-site' ), is_readable( $sheet ) ? filemtime( $sheet ) : '1.0.0' );
		}

		$js = MONTFORT_SITE_PATH . 'assets/js/site.js';
		wp_enqueue_script( 'mt-site', MONTFORT_SITE_URL . 'assets/js/site.js', array(), is_readable( $js ) ? filemtime( $js ) : '1.0.0', true );
	}

	/* ---------------------------------------------------------------------
	 * SEO
	 * ------------------------------------------------------------------- */

	public function title_parts( $parts ) {
		if ( ! $this->active || ! self::$meta['title'] ) {
			return $parts;
		}

		return array(
			'title' => self::$meta['title'],
			'site'  => mt_config( 'brand.name', 'PIONER' ),
		);
	}

	public function body_class( $classes ) {
		if ( $this->active ) {
			$classes[] = 'mt-site';
			$classes[] = 'mt-view-' . $this->resolve_view();
		}
		return $classes;
	}

	public function head_meta() {
		if ( ! $this->active ) {
			return;
		}

		$title = self::$meta['title'] ? self::$meta['title'] : wp_get_document_title();
		$desc  = self::$meta['description'];
		$image = self::$meta['image'] ? self::$meta['image'] : mt_img_url( 'hero-power-plant' );

		if ( $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		}

		printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( mt_config( 'brand.name', 'PIONER' ) ) );
		printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( self::$meta['type'] ) );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
		if ( $desc ) {
			printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( home_url( add_query_arg( array() ) ) ) );
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
		printf( '<meta name="theme-color" content="#080A0C">' . "\n" );
	}

	public function json_ld() {
		if ( ! $this->active || ! is_front_page() ) {
			return;
		}

		$data = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Organization',
			'name'     => mt_config( 'brand.legal' ),
			'url'      => home_url( '/' ),
			'email'    => mt_config( 'contact.email' ),
			'telephone'=> mt_config( 'contact.phone' ),
			'address'  => array(
				'@type'           => 'PostalAddress',
				'streetAddress'   => mt_config( 'contact.address' ),
				'addressCountry'  => mt_config( 'contact.country' ),
			),
			'description' => 'مهندسی و ساخت توربین‌های گازی و بخار، کمپرسورها، پمپ‌ها و تجهیزات تولید برق برای صنعت انرژی و صنایع سنگین.',
		);

		echo '<script type="application/ld+json">' . wp_json_encode( $data ) . '</script>' . "\n";
	}

	/* ---------------------------------------------------------------------
	 * Datasheet download
	 * ------------------------------------------------------------------- */

	/**
	 * `?datasheet=1` renders the product page as a print-ready datasheet: the
	 * browser print dialog opens once the page has loaded, so the visitor can
	 * save the sheet as a PDF with the Persian text intact.
	 */
	public function maybe_datasheet() {
		if ( ! is_singular( 'mt_product' ) || ! isset( $_GET['datasheet'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		add_filter( 'body_class', array( $this, 'datasheet_body_class' ) );
		add_action( 'wp_footer', array( $this, 'datasheet_print_script' ), 99 );
	}

	public function datasheet_body_class( $classes ) {
		$classes[] = 'mt-datasheet';
		return $classes;
	}

	public function datasheet_print_script() {
		echo '<script>window.addEventListener("load",function(){window.setTimeout(function(){window.print();},400);});</script>' . "\n";
	}
}
