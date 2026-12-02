<?php
/**
 * Registers the site's content types and seeds the demo catalogue.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Montfort_Content {

	const VERSION = '1.1.0';

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function init() {
		add_action( 'init', array( $this, 'register_types' ), 5 );
		add_action( 'init', array( $this, 'maybe_seed' ), 20 );
		add_filter( 'manage_mt_inquiry_posts_columns', array( $this, 'inquiry_columns' ) );
		add_action( 'manage_mt_inquiry_posts_custom_column', array( $this, 'inquiry_column_data' ), 10, 2 );
	}

	/* ---------------------------------------------------------------------
	 * Registration
	 * ------------------------------------------------------------------- */

	public function register_types() {

		register_post_type(
			'mt_product',
			array(
				'labels'       => array(
					'name'          => 'محصولات',
					'singular_name' => 'محصول',
					'add_new_item'  => 'افزودن محصول',
					'edit_item'     => 'ویرایش محصول',
				),
				'public'       => true,
				'has_archive'  => false,
				'rewrite'      => array( 'slug' => 'product', 'with_front' => false ),
				'menu_icon'    => 'dashicons-screenoptions',
				'supports'     => array( 'title', 'editor', 'excerpt' ),
				'show_in_rest' => true,
			)
		);

		register_post_type(
			'mt_project',
			array(
				'labels'       => array(
					'name'          => 'پروژه‌ها',
					'singular_name' => 'پروژه',
					'add_new_item'  => 'افزودن پروژه',
				),
				'public'       => true,
				'has_archive'  => false,
				'menu_icon'    => 'dashicons-portfolio',
				'rewrite'      => array( 'slug' => 'project', 'with_front' => false ),
				'supports'     => array( 'title', 'editor', 'excerpt' ),
				'show_in_rest' => true,
			)
		);

		register_post_type(
			'mt_article',
			array(
				'labels'       => array(
					'name'          => 'مقالات',
					'singular_name' => 'مقاله',
					'add_new_item'  => 'افزودن مقاله',
				),
				'public'       => true,
				'has_archive'  => false,
				'menu_icon'    => 'dashicons-welcome-widgets-menus',
				'rewrite'      => array( 'slug' => 'article', 'with_front' => false ),
				'supports'     => array( 'title', 'editor', 'excerpt' ),
				'show_in_rest' => true,
			)
		);

		register_post_type(
			'mt_service',
			array(
				'labels'          => array(
					'name'          => 'خدمات',
					'singular_name' => 'خدمت',
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-admin-tools',
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'map_meta_cap'    => true,
			)
		);

		register_post_type(
			'mt_industry',
			array(
				'labels'          => array(
					'name'          => 'صنایع',
					'singular_name' => 'صنعت',
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-building',
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'map_meta_cap'    => true,
			)
		);

		register_post_type(
			'mt_inquiry',
			array(
				'labels'          => array(
					'name'          => 'درخواست‌ها',
					'singular_name' => 'درخواست',
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-email-alt',
				'supports'        => array( 'title', 'editor' ),
				'capability_type' => 'post',
				'map_meta_cap'    => true,
			)
		);

		register_post_type(
			'mt_subscriber',
			array(
				'labels'          => array(
					'name'          => 'مشترکان خبرنامه',
					'singular_name' => 'مشترک',
				),
				'public'          => false,
				'show_ui'         => true,
				'menu_icon'       => 'dashicons-megaphone',
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'map_meta_cap'    => true,
			)
		);

		register_taxonomy(
			'mt_product_cat',
			array( 'mt_product' ),
			array(
				'labels'       => array( 'name' => 'دسته‌بندی محصولات', 'singular_name' => 'دسته محصول' ),
				'public'       => true,
				'hierarchical' => true,
				'rewrite'      => array( 'slug' => 'product-category' ),
				'show_in_rest' => true,
			)
		);

		register_taxonomy(
			'mt_sector',
			array( 'mt_project' ),
			array(
				'labels'       => array( 'name' => 'بخش‌ها', 'singular_name' => 'بخش' ),
				'public'       => true,
				'hierarchical' => true,
				'rewrite'      => array( 'slug' => 'sector' ),
				'show_in_rest' => true,
			)
		);

		register_taxonomy(
			'mt_topic',
			array( 'mt_article' ),
			array(
				'labels'       => array( 'name' => 'موضوعات', 'singular_name' => 'موضوع' ),
				'public'       => true,
				'hierarchical' => true,
				'rewrite'      => array( 'slug' => 'topic' ),
				'show_in_rest' => true,
			)
		);
	}

	/* ---------------------------------------------------------------------
	 * Seeding
	 * ------------------------------------------------------------------- */

	/**
	 * Seeds content and permalinks once per content version.
	 */
	public function maybe_seed() {
		if ( self::VERSION === get_option( 'montfort_site_version' ) ) {
			return;
		}

		$this->set_permalinks();
		$this->seed_pages();
		$this->seed_catalogue();
		$this->register_types();
		flush_rewrite_rules( false );

		update_option( 'montfort_site_version', self::VERSION );
	}

	private function set_permalinks() {
		if ( '/%postname%/' !== get_option( 'permalink_structure' ) ) {
			global $wp_rewrite;
			$wp_rewrite->set_permalink_structure( '/%postname%/' );
			$wp_rewrite->flush_rules( false );
		}
	}

	/**
	 * Creates the site's WordPress pages; templates are attached by slug.
	 */
	private function seed_pages() {
		$pages = array(
			'about'      => array( 'درباره ما', 'معرفی شرکت، مأموریت، تاریخچه و رهبری.' ),
			'products'   => array( 'محصولات', 'ماشین‌آلات دوار، سیستم‌ها و محصولات دیجیتال.' ),
			'services'   => array( 'خدمات', 'مهندسی، ساخت، نصب و سرویس.' ),
			'industries' => array( 'صنایع', 'بخش‌هایی که تجهیزات و مهندسی ما به آن‌ها خدمت می‌کند.' ),
			'projects'   => array( 'پروژه‌ها', 'پروژه‌های منتخب و پرونده‌های فنی.' ),
			'technology' => array( 'فناوری', 'دوقلوی دیجیتال، شبیه‌سازی و پایش.' ),
			'news'       => array( 'اخبار و بینش‌ها', 'مقالات مهندسی، به‌روزرسانی پروژه‌ها و اخبار شرکت.' ),
			'contact'    => array( 'تماس', 'فرم تماس، دفاتر و نمایندگان منطقه‌ای.' ),
		);

		foreach ( $pages as $slug => $data ) {
			$existing = get_page_by_path( $slug );
			$args     = array(
				'post_title'   => $data[0],
				'post_name'    => $slug,
				'post_excerpt' => $data[1],
				'post_content' => '',
				'post_status'  => 'publish',
				'post_type'    => 'page',
			);
			if ( $existing ) {
				$args['ID'] = $existing->ID;
				$id         = wp_update_post( $args, true );
			} else {
				$id = wp_insert_post( $args, true );
			}
			if ( ! is_wp_error( $id ) ) {
				update_post_meta( $id, '_mt_template', $slug );
			}
		}
	}

	/**
	 * Seeds products, projects, articles, services and industries.
	 */
	private function seed_catalogue() {
		$data = mt_content_data();

		foreach ( $data['product_categories'] as $slug => $name ) {
			$this->sync_term( $name, 'mt_product_cat', $slug );
		}

		foreach ( $data['sectors'] as $slug => $name ) {
			$this->sync_term( $name, 'mt_sector', $slug );
		}

		foreach ( $data['topics'] as $slug => $name ) {
			$this->sync_term( $name, 'mt_topic', $slug );
		}

		foreach ( $data['products'] as $index => $item ) {
			$category = isset( $item['category'] ) ? $item['category'] : 'gas-steam-turbines';
			$id       = $this->upsert(
				'mt_product',
				$item['slug'],
				$item['title'],
				$item['body'],
				$item['summary'],
				array(
					'_mt_image'    => $item['image'],
					'_mt_specs'    => $item['specs'],
					'_mt_features' => $item['features'],
					'_mt_order'    => $index,
				)
			);
			if ( $id ) {
				wp_set_object_terms( $id, $category, 'mt_product_cat' );
			}
		}

		foreach ( $data['services'] as $index => $item ) {
			$this->upsert(
				'mt_service',
				$item['slug'],
				$item['title'],
				$item['text'],
				$item['summary'],
				array(
					'_mt_icon'    => $item['icon'],
					'_mt_image'   => $item['image'],
					'_mt_bullets' => $item['bullets'],
					'_mt_order'   => $index,
				)
			);
		}

		foreach ( $data['industries'] as $index => $item ) {
			$this->upsert(
				'mt_industry',
				$item['slug'],
				$item['title'],
				$item['text'],
				$item['summary'],
				array(
					'_mt_image'   => $item['image'],
					'_mt_bullets' => $item['bullets'],
					'_mt_order'   => $index,
				)
			);
		}

		foreach ( $data['projects'] as $index => $item ) {
			$id = $this->upsert(
				'mt_project',
				$item['slug'],
				$item['title'],
				$item['body'],
				$item['summary'],
				array(
					'_mt_image'    => $item['image'],
					'_mt_gallery'  => $item['gallery'],
					'_mt_scope'    => $item['scope'],
					'_mt_outcomes' => $item['outcomes'],
					'_mt_location' => $item['location'],
					'_mt_year'     => $item['year'],
					'_mt_capacity' => $item['capacity'],
					'_mt_duration' => $item['duration'],
					'_mt_order'    => $index,
				)
			);
			if ( $id ) {
				wp_set_object_terms( $id, $item['sector'], 'mt_sector' );
			}
		}

		foreach ( $data['articles'] as $index => $item ) {
			$existing = get_page_by_path( $item['slug'], OBJECT, 'mt_article' );
			$args     = array(
				'post_title'   => $item['title'],
				'post_name'    => $item['slug'],
				'post_content' => implode( "\n\n", $item['body'] ),
				'post_excerpt' => $item['excerpt'],
				'post_status'  => 'publish',
				'post_type'    => 'mt_article',
				'post_date'    => $item['date'] . ' 09:00:00',
			);
			if ( $existing ) {
				$args['ID'] = $existing->ID;
				$id         = wp_update_post( $args, true );
			} else {
				$id = wp_insert_post( $args, true );
			}
			if ( ! is_wp_error( $id ) ) {
				update_post_meta( $id, '_mt_image', $item['image'] );
				update_post_meta( $id, '_mt_order', $index );
				wp_set_object_terms( $id, $item['topic'], 'mt_topic' );
			}
		}
	}

	/**
	 * Creates a term, or renames the existing one with that slug, so a language
	 * change updates labels without orphaning the posts already assigned.
	 */
	private function sync_term( $name, $taxonomy, $slug ) {
		$term = get_term_by( 'slug', $slug, $taxonomy );
		if ( $term instanceof WP_Term ) {
			if ( $term->name !== $name ) {
				wp_update_term( $term->term_id, $taxonomy, array( 'name' => $name ) );
			}
			return;
		}
		wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
	}

	private function upsert( $type, $slug, $title, $body, $summary, $meta ) {
		$existing = get_page_by_path( $slug, OBJECT, $type );
		$args     = array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $body,
			'post_excerpt' => $summary,
			'post_status'  => 'publish',
			'post_type'    => $type,
		);
		if ( $existing ) {
			$args['ID'] = $existing->ID;
			$id         = wp_update_post( $args, true );
		} else {
			$id = wp_insert_post( $args, true );
		}
		if ( is_wp_error( $id ) ) {
			return 0;
		}
		foreach ( $meta as $key => $value ) {
			update_post_meta( $id, $key, $value );
		}
		return $id;
	}

	/* ---------------------------------------------------------------------
	 * Admin columns
	 * ------------------------------------------------------------------- */

	public function inquiry_columns( $columns ) {
		return array(
			'cb'         => isset( $columns['cb'] ) ? $columns['cb'] : '',
			'title'      => 'تماس',
			'mt_email'   => 'ایمیل',
			'mt_company' => 'شرکت',
			'mt_type'    => 'نوع درخواست',
			'date'       => 'دریافت',
		);
	}

	public function inquiry_column_data( $column, $post_id ) {
		$map = array(
			'mt_email'   => '_mt_email',
			'mt_company' => '_mt_company',
			'mt_type'    => '_mt_type',
		);
		if ( isset( $map[ $column ] ) ) {
			echo esc_html( (string) get_post_meta( $post_id, $map[ $column ], true ) );
		}
	}
}
