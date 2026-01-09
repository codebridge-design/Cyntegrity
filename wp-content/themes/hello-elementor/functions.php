<?php
/**
 * Theme functions and definitions
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_ELEMENTOR_VERSION', '3.4.4' );
define( 'EHP_THEME_SLUG', 'hello-elementor' );

define( 'HELLO_THEME_PATH', get_template_directory() );
define( 'HELLO_THEME_URL', get_template_directory_uri() );
define( 'HELLO_THEME_ASSETS_PATH', HELLO_THEME_PATH . '/assets/' );
define( 'HELLO_THEME_ASSETS_URL', HELLO_THEME_URL . '/assets/' );
define( 'HELLO_THEME_SCRIPTS_PATH', HELLO_THEME_ASSETS_PATH . 'js/' );
define( 'HELLO_THEME_SCRIPTS_URL', HELLO_THEME_ASSETS_URL . 'js/' );
define( 'HELLO_THEME_STYLE_PATH', HELLO_THEME_ASSETS_PATH . 'css/' );
define( 'HELLO_THEME_STYLE_URL', HELLO_THEME_ASSETS_URL . 'css/' );
define( 'HELLO_THEME_IMAGES_PATH', HELLO_THEME_ASSETS_PATH . 'images/' );
define( 'HELLO_THEME_IMAGES_URL', HELLO_THEME_ASSETS_URL . 'images/' );

if ( ! isset( $content_width ) ) {
	$content_width = 800; // Pixels.
}

if ( ! function_exists( 'hello_elementor_setup' ) ) {
	/**
	 * Set up theme support.
	 *
	 * @return void
	 */
	function hello_elementor_setup() {
		if ( is_admin() ) {
			hello_maybe_update_theme_version_in_db();
		}

		if ( apply_filters( 'hello_elementor_register_menus', true ) ) {
			register_nav_menus( [ 'menu-1' => esc_html__( 'Header', 'hello-elementor' ) ] );
			register_nav_menus( [ 'menu-2' => esc_html__( 'Footer', 'hello-elementor' ) ] );
		}

		if ( apply_filters( 'hello_elementor_post_type_support', true ) ) {
			add_post_type_support( 'page', 'excerpt' );
		}

		if ( apply_filters( 'hello_elementor_add_theme_support', true ) ) {
			add_theme_support( 'post-thumbnails' );
			add_theme_support( 'automatic-feed-links' );
			add_theme_support( 'title-tag' );
			add_theme_support(
				'html5',
				[
					'search-form',
					'comment-form',
					'comment-list',
					'gallery',
					'caption',
					'script',
					'style',
					'navigation-widgets',
				]
			);
			add_theme_support(
				'custom-logo',
				[
					'height'      => 100,
					'width'       => 350,
					'flex-height' => true,
					'flex-width'  => true,
				]
			);
			add_theme_support( 'align-wide' );
			add_theme_support( 'responsive-embeds' );

			/*
			 * Editor Styles
			 */
			add_theme_support( 'editor-styles' );
			add_editor_style( 'editor-styles.css' );

			/*
			 * WooCommerce.
			 */
			if ( apply_filters( 'hello_elementor_add_woocommerce_support', true ) ) {
				// WooCommerce in general.
				add_theme_support( 'woocommerce' );
				// Enabling WooCommerce product gallery features (are off by default since WC 3.0.0).
				// zoom.
				add_theme_support( 'wc-product-gallery-zoom' );
				// lightbox.
				add_theme_support( 'wc-product-gallery-lightbox' );
				// swipe.
				add_theme_support( 'wc-product-gallery-slider' );
			}
		}
	}
}
add_action( 'after_setup_theme', 'hello_elementor_setup' );

function hello_maybe_update_theme_version_in_db() {
	$theme_version_option_name = 'hello_theme_version';
	// The theme version saved in the database.
	$hello_theme_db_version = get_option( $theme_version_option_name );

	// If the 'hello_theme_version' option does not exist in the DB, or the version needs to be updated, do the update.
	if ( ! $hello_theme_db_version || version_compare( $hello_theme_db_version, HELLO_ELEMENTOR_VERSION, '<' ) ) {
		update_option( $theme_version_option_name, HELLO_ELEMENTOR_VERSION );
	}
}

if ( ! function_exists( 'hello_elementor_display_header_footer' ) ) {
	/**
	 * Check whether to display header footer.
	 *
	 * @return bool
	 */
	function hello_elementor_display_header_footer() {
		$hello_elementor_header_footer = true;

		return apply_filters( 'hello_elementor_header_footer', $hello_elementor_header_footer );
	}
}

if ( ! function_exists( 'hello_elementor_scripts_styles' ) ) {
	/**
	 * Theme Scripts & Styles.
	 *
	 * @return void
	 */
	function hello_elementor_scripts_styles() {
		if ( apply_filters( 'hello_elementor_enqueue_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor',
				HELLO_THEME_STYLE_URL . 'reset.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( apply_filters( 'hello_elementor_enqueue_theme_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor-theme-style',
				HELLO_THEME_STYLE_URL . 'theme.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( hello_elementor_display_header_footer() ) {
			wp_enqueue_style(
				'hello-elementor-header-footer',
				HELLO_THEME_STYLE_URL . 'header-footer.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_scripts_styles' );

if ( ! function_exists( 'hello_elementor_register_elementor_locations' ) ) {
	/**
	 * Register Elementor Locations.
	 *
	 * @param ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager theme manager.
	 *
	 * @return void
	 */
	function hello_elementor_register_elementor_locations( $elementor_theme_manager ) {
		if ( apply_filters( 'hello_elementor_register_elementor_locations', true ) ) {
			$elementor_theme_manager->register_all_core_location();
		}
	}
}
add_action( 'elementor/theme/register_locations', 'hello_elementor_register_elementor_locations' );

if ( ! function_exists( 'hello_elementor_content_width' ) ) {
	/**
	 * Set default content width.
	 *
	 * @return void
	 */
	function hello_elementor_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'hello_elementor_content_width', 800 );
	}
}
add_action( 'after_setup_theme', 'hello_elementor_content_width', 0 );

if ( ! function_exists( 'hello_elementor_add_description_meta_tag' ) ) {
	/**
	 * Add description meta tag with excerpt text.
	 *
	 * @return void
	 */
	function hello_elementor_add_description_meta_tag() {
		if ( ! apply_filters( 'hello_elementor_description_meta_tag', true ) ) {
			return;
		}

		if ( ! is_singular() ) {
			return;
		}

		$post = get_queried_object();
		if ( empty( $post->post_excerpt ) ) {
			return;
		}

		echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $post->post_excerpt ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'hello_elementor_add_description_meta_tag' );

// Settings page
require get_template_directory() . '/includes/settings-functions.php';

// Header & footer styling option, inside Elementor
require get_template_directory() . '/includes/elementor-functions.php';

if ( ! function_exists( 'hello_elementor_customizer' ) ) {
	// Customizer controls
	function hello_elementor_customizer() {
		if ( ! is_customize_preview() ) {
			return;
		}

		if ( ! hello_elementor_display_header_footer() ) {
			return;
		}

		require get_template_directory() . '/includes/customizer-functions.php';
	}
}
add_action( 'init', 'hello_elementor_customizer' );

if ( ! function_exists( 'hello_elementor_check_hide_title' ) ) {
	/**
	 * Check whether to display the page title.
	 *
	 * @param bool $val default value.
	 *
	 * @return bool
	 */
	function hello_elementor_check_hide_title( $val ) {
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			$current_doc = Elementor\Plugin::instance()->documents->get( get_the_ID() );
			if ( $current_doc && 'yes' === $current_doc->get_settings( 'hide_title' ) ) {
				$val = false;
			}
		}
		return $val;
	}
}
add_filter( 'hello_elementor_page_title', 'hello_elementor_check_hide_title' );

/**
 * BC:
 * In v2.7.0 the theme removed the `hello_elementor_body_open()` from `header.php` replacing it with `wp_body_open()`.
 * The following code prevents fatal errors in child themes that still use this function.
 */
if ( ! function_exists( 'hello_elementor_body_open' ) ) {
	function hello_elementor_body_open() {
		wp_body_open();
	}
}

require HELLO_THEME_PATH . '/theme.php';

HelloTheme\Theme::instance();

// Add new roles
// 

add_action('init', function () {

    // --- Customer ---
    add_role(
        'customer',
        'Customer',
        [
            'read' => true,
        ]
    );

    // --- Shop Manager ---
    add_role(
        'shop_manager',
        'Shop manager',
        [
            'level_9' => true,
            'level_8' => true,
            'level_7' => true,
            'level_6' => true,
            'level_5' => true,
            'level_4' => true,
            'level_3' => true,
            'level_2' => true,
            'level_1' => true,
            'level_0' => true,
            'read' => true,
            'read_private_pages' => true,
            'read_private_posts' => true,
            'edit_posts' => true,
            'edit_pages' => true,
            'edit_published_posts' => true,
            'edit_published_pages' => true,
            'edit_private_pages' => true,
            'edit_private_posts' => true,
            'edit_others_posts' => true,
            'edit_others_pages' => true,
            'publish_posts' => true,
            'publish_pages' => true,
            'delete_posts' => true,
            'delete_pages' => true,
            'delete_private_pages' => true,
            'delete_private_posts' => true,
            'delete_published_pages' => true,
            'delete_published_posts' => true,
            'delete_others_posts' => true,
            'delete_others_pages' => true,
            'manage_categories' => true,
            'manage_links' => true,
            'moderate_comments' => true,
            'upload_files' => true,
            'export' => true,
            'import' => true,
            'list_users' => true,
            'manage_woocommerce' => true,
            'view_woocommerce_reports' => true,
            'edit_product' => true,
            'read_product' => true,
            'delete_product' => true,
            'edit_products' => true,
            'edit_others_products' => true,
            'publish_products' => true,
            'read_private_products' => true,
            'delete_products' => true,
            'delete_private_products' => true,
            'delete_published_products' => true,
            'delete_others_products' => true,
            'edit_private_products' => true,
            'edit_published_products' => true,
            'manage_product_terms' => true,
            'edit_product_terms' => true,
            'delete_product_terms' => true,
            'assign_product_terms' => true,
            'edit_shop_order' => true,
            'read_shop_order' => true,
            'delete_shop_order' => true,
            'edit_shop_orders' => true,
            'edit_others_shop_orders' => true,
            'publish_shop_orders' => true,
            'read_private_shop_orders' => true,
            'delete_shop_orders' => true,
            'delete_private_shop_orders' => true,
            'delete_published_shop_orders' => true,
            'delete_others_shop_orders' => true,
            'edit_private_shop_orders' => true,
            'edit_published_shop_orders' => true,
            'manage_shop_order_terms' => true,
            'edit_shop_order_terms' => true,
            'delete_shop_order_terms' => true,
            'assign_shop_order_terms' => true,
            'edit_shop_coupon' => true,
            'read_shop_coupon' => true,
            'delete_shop_coupon' => true,
            'edit_shop_coupons' => true,
            'edit_others_shop_coupons' => true,
            'publish_shop_coupons' => true,
            'read_private_shop_coupons' => true,
            'delete_shop_coupons' => true,
            'delete_private_shop_coupons' => true,
            'delete_published_shop_coupons' => true,
            'delete_others_shop_coupons' => true,
            'edit_private_shop_coupons' => true,
            'edit_published_shop_coupons' => true,
            'manage_shop_coupon_terms' => true,
            'edit_shop_coupon_terms' => true,
            'delete_shop_coupon_terms' => true,
            'assign_shop_coupon_terms' => true,
            'aioseo_page_analysis' => true,
            'aioseo_page_general_settings' => true,
            'aioseo_page_advanced_settings' => true,
            'aioseo_page_schema_settings' => true,
            'aioseo_page_social_settings' => true,
            'wf2fa_activate_2fa_self' => true,
            'create_customers' => true,
        ]
    );

    // --- Follow-Up Emails Manager ---
    add_role(
        'fue_manager',
        'Follow-Up Emails Manager',
        [
            'level_9' => true,
            'level_8' => true,
            'level_7' => true,
            'level_6' => true,
            'level_5' => true,
            'level_4' => true,
            'level_3' => true,
            'level_2' => true,
            'level_1' => true,
            'level_0' => true,
            'read' => true,
            'read_private_pages' => true,
            'read_private_posts' => true,
            'edit_users' => true,
            'edit_posts' => true,
            'edit_pages' => true,
            'edit_published_posts' => true,
            'edit_published_pages' => true,
            'edit_private_pages' => true,
            'edit_private_posts' => true,
            'edit_others_posts' => true,
            'edit_others_pages' => true,
            'publish_posts' => true,
            'publish_pages' => true,
            'delete_posts' => true,
            'delete_pages' => true,
            'delete_private_pages' => true,
            'delete_private_posts' => true,
            'delete_published_pages' => true,
            'delete_published_posts' => true,
            'delete_others_posts' => true,
            'delete_others_pages' => true,
            'manage_categories' => true,
            'manage_links' => true,
            'moderate_comments' => true,
            'unfiltered_html' => true,
            'upload_files' => true,
            'export' => true,
            'import' => true,
            'list_users' => true,
            'manage_follow_up_emails' => true,
            'edit_follow_up_email' => true,
            'read_follow_up_email' => true,
            'delete_follow_up_email' => true,
            'edit_follow_up_emails' => true,
            'edit_others_follow_up_emails' => true,
            'publish_follow_up_emails' => true,
            'read_private_follow_up_emails' => true,
            'delete_follow_up_emails' => true,
            'delete_private_follow_up_emails' => true,
            'delete_published_follow_up_emails' => true,
            'delete_others_follow_up_emails' => true,
            'edit_private_follow_up_emails' => true,
            'edit_published_follow_up_emails' => true,
            'manage_follow_up_email_terms' => true,
            'edit_follow_up_email_terms' => true,
            'delete_follow_up_email_terms' => true,
            'assign_follow_up_email_terms' => true,
            'aioseo_page_analysis' => true,
            'aioseo_page_general_settings' => true,
            'aioseo_page_advanced_settings' => true,
            'aioseo_page_schema_settings' => true,
            'aioseo_page_social_settings' => true,
        ]
    );

    // --- Affiliate ---
    add_role(
        'affiliate',
        'Affiliate',
        [
            'read' => true,
            'level_0' => true,
            'manage_bookings' => true,
            'upload_event_images' => true,
            'delete_events' => true,
            'edit_events' => true,
            'read_private_events' => true,
            'delete_recurring_events' => true,
            'edit_recurring_events' => true,
            'edit_locations' => true,
            'read_private_locations' => true,
            'read_others_locations' => true,
        ]
    );

});


function search_results_title_shortcode() {
    $query = get_search_query();
    if ( $query ) {
        return '<h4 class="elementor-heading-title elementor-size-default">Search Results for: “' . esc_html( $query ) . '”</h4>';
    }
    return '';
}
add_shortcode('search_results_title', 'search_results_title_shortcode');


//
//
add_action('wp_head', function() {
    if (!is_search()) return;

    // Получаем параметр
    $prop = isset($_GET['e_search_props']) ? sanitize_text_field($_GET['e_search_props']) : '';

    // Поиск по questions
    if ($prop === '4d8d3f5-4905') {
        echo '<style>
            .search-global { display: none !important; }
            .search-questions { display: block !important; }
        </style>';
    }

    // Поиск по всему сайту
    elseif ($prop === 'b9e8adc-2665') {
        echo '<style>
            .search-questions { display: none !important; }
            .search-global { display: block !important; }
        </style>';
    }
});

// Redirect from 404 to Main page
// 
add_action('template_redirect', function () {

    if (is_404()) {
        wp_redirect(home_url('/'), 301);
        exit;
    }

});

