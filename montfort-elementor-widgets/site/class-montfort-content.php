<?php
/**
 * Registers the site's content types and seeds the demo catalogue.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Montfort_Content {

	const VERSION = '1.0.0';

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
					'name'          => 'Products',
					'singular_name' => 'Product',
					'add_new_item'  => 'Add product',
					'edit_item'     => 'Edit product',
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
					'name'          => 'Projects',
					'singular_name' => 'Project',
					'add_new_item'  => 'Add project',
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
					'name'          => 'Insights',
					'singular_name' => 'Article',
					'add_new_item'  => 'Add article',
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
					'name'          => 'Services',
					'singular_name' => 'Service',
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
					'name'          => 'Industries',
					'singular_name' => 'Industry',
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
					'name'          => 'Inquiries',
					'singular_name' => 'Inquiry',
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
					'name'          => 'Subscribers',
					'singular_name' => 'Subscriber',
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
				'labels'       => array( 'name' => 'Product categories', 'singular_name' => 'Product category' ),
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
				'labels'       => array( 'name' => 'Sectors', 'singular_name' => 'Sector' ),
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
				'labels'       => array( 'name' => 'Topics', 'singular_name' => 'Topic' ),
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
			'about'      => array( 'About us', 'Company overview, mission, history and leadership.' ),
			'products'   => array( 'Products', 'Rotating equipment, systems and digital products.' ),
			'services'   => array( 'Services', 'Engineering, manufacturing, installation and service.' ),
			'industries' => array( 'Industries', 'Sectors served by our equipment and engineering.' ),
			'projects'   => array( 'Projects', 'Selected projects and technical dossiers.' ),
			'technology' => array( 'Technology', 'Digital twin, simulation and monitoring.' ),
			'news'       => array( 'News & insights', 'Engineering articles, project updates and company news.' ),
			'contact'    => array( 'Contact', 'Contact form, offices and regional representatives.' ),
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
			if ( ! term_exists( $slug, 'mt_product_cat' ) ) {
				wp_insert_term( $name, 'mt_product_cat', array( 'slug' => $slug ) );
			}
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
			'title'      => 'Contact',
			'mt_email'   => 'Email',
			'mt_company' => 'Company',
			'mt_type'    => 'Inquiry type',
			'date'       => 'Received',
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
