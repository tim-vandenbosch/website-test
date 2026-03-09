<?php
/**
 * My Business Theme — Functions
 *
 * @package MyBusinessTheme
 */

defined( 'ABSPATH' ) || exit;

// Include helper files.
require_once get_template_directory() . '/inc/fallback-nav.php';

/* ======================================================
   Theme Setup
   ====================================================== */
add_action( 'after_setup_theme', 'mbt_setup' );
function mbt_setup() {
    load_theme_textdomain( 'my-business-theme', get_template_directory() . '/languages' );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' ] );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'responsive-embeds' );

    // Navigation menus.
    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'my-business-theme' ),
        'footer'  => __( 'Footer Navigation', 'my-business-theme' ),
    ] );

    // Custom logo.
    add_theme_support( 'custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
}

/* ======================================================
   Enqueue assets
   ====================================================== */
add_action( 'wp_enqueue_scripts', 'mbt_enqueue_assets' );
function mbt_enqueue_assets() {
    wp_enqueue_style(
        'mbt-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get( 'Version' )
    );

    wp_enqueue_script(
        'mbt-navigation',
        get_template_directory_uri() . '/assets/js/navigation.js',
        [],
        wp_get_theme()->get( 'Version' ),
        true
    );
}

/* ======================================================
   Widgets
   ====================================================== */
add_action( 'widgets_init', 'mbt_widgets_init' );
function mbt_widgets_init() {
    register_sidebar( [
        'name'          => __( 'Sidebar', 'my-business-theme' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Add widgets here.', 'my-business-theme' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ] );
}

/* ======================================================
   Services definition
   ======================================================
   To add more services, use the 'mbt_services' filter:

   add_filter( 'mbt_services', function( $services ) {
       $services[] = [
           'title'       => __( 'Cloud Solutions', 'my-business-theme' ),
           'slug'        => 'cloud-solutions',
           'icon'        => '☁️',
           'description' => __( 'Scalable cloud infrastructure for your business.', 'my-business-theme' ),
       ];
       return $services;
   } );
   ====================================================== */

/**
 * Returns the list of services.
 * Developers may add more services via the 'mbt_services' filter.
 *
 * @return array[]
 */
function mbt_get_services() {
    $services = [
        [
            'title'       => __( 'Hosting', 'my-business-theme' ),
            'slug'        => 'hosting',
            'icon'        => '🖥️',
            'description' => __( 'Reliable and fast web hosting solutions tailored to your business needs.', 'my-business-theme' ),
        ],
        [
            'title'       => __( 'Website Building', 'my-business-theme' ),
            'slug'        => 'website-building',
            'icon'        => '🌐',
            'description' => __( 'Professional website design and development to help your business shine online.', 'my-business-theme' ),
        ],
        [
            'title'       => __( 'Intranets', 'my-business-theme' ),
            'slug'        => 'intranets',
            'icon'        => '🔒',
            'description' => __( 'Secure and user-friendly intranet platforms to connect your team.', 'my-business-theme' ),
        ],
    ];

    /**
     * Filter the list of services.
     *
     * @param array[] $services Array of service definitions.
     */
    return apply_filters( 'mbt_services', $services );
}

/* ======================================================
   Page creation on theme activation
   ====================================================== */
add_action( 'after_switch_theme', 'mbt_create_pages' );

/**
 * Creates all required pages when the theme is activated.
 * Existing pages (matched by slug) are not duplicated.
 */
function mbt_create_pages() {
    // 1. Home page.
    $home_id = mbt_maybe_create_page(
        __( 'Home', 'my-business-theme' ),
        'home',
        '',
        0,
        'page'
    );

    // 2. Services parent page.
    $services_id = mbt_maybe_create_page(
        __( 'Services', 'my-business-theme' ),
        'services',
        __( 'Explore our range of professional services.', 'my-business-theme' ),
        0,
        'page'
    );

    // 3. Individual service sub-pages.
    foreach ( mbt_get_services() as $service ) {
        mbt_maybe_create_page(
            $service['title'],
            $service['slug'],
            $service['description'],
            $services_id,
            'template-service.php'
        );
    }

    // 4. About page.
    mbt_maybe_create_page(
        __( 'About', 'my-business-theme' ),
        'about',
        __( 'Learn more about who we are and what drives us.', 'my-business-theme' ),
        0,
        'page'
    );

    // 5. Configure WordPress reading settings so Home is the static front page.
    $home_page = get_page_by_path( 'home' );
    if ( $home_page ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $home_page->ID );
    }

    // 6. Build primary menu if none exists yet.
    mbt_maybe_create_menu();
}

/**
 * Creates a page if one with the given slug doesn't already exist.
 *
 * @param string $title         Page title.
 * @param string $slug          Page slug.
 * @param string $content       Page content (excerpt used as content placeholder).
 * @param int    $parent_id     Parent page ID (0 = top level).
 * @param string $page_template Optional page template filename.
 *
 * @return int  The page ID (newly created or existing).
 */
function mbt_maybe_create_page( $title, $slug, $content = '', $parent_id = 0, $page_template = '' ) {
    // Check if a page with this slug already exists.
    $existing = get_page_by_path( $slug );
    if ( $existing ) {
        return $existing->ID;
    }

    $page_data = [
        'post_title'   => $title,
        'post_name'    => $slug,
        'post_content' => $content,
        'post_status'  => 'publish',
        'post_type'    => 'page',
        'post_parent'  => $parent_id,
    ];

    $page_id = wp_insert_post( $page_data );

    if ( ! is_wp_error( $page_id ) && $page_template && 'page' !== $page_template ) {
        update_post_meta( $page_id, '_wp_page_template', $page_template );
    }

    return (int) $page_id;
}

/**
 * Creates and populates the primary navigation menu if it does not exist yet.
 */
function mbt_maybe_create_menu() {
    $menu_name = __( 'Primary Menu', 'my-business-theme' );

    // Check if menu already exists.
    if ( wp_get_nav_menu_object( $menu_name ) ) {
        return;
    }

    $menu_id = wp_create_nav_menu( $menu_name );
    if ( is_wp_error( $menu_id ) ) {
        return;
    }

    // Top-level pages.
    $top_level_slugs = [ 'home', 'services', 'about' ];
    foreach ( $top_level_slugs as $slug ) {
        $page = get_page_by_path( $slug );
        if ( $page ) {
            wp_update_nav_menu_item( $menu_id, 0, [
                'menu-item-title'     => $page->post_title,
                'menu-item-object'    => 'page',
                'menu-item-object-id' => $page->ID,
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            ] );
        }
    }

    // Assign the menu to the primary location.
    $locations = get_theme_mod( 'nav_menu_locations', [] );
    $locations['primary'] = $menu_id;
    set_theme_mod( 'nav_menu_locations', $locations );
}

/* ======================================================
   Helper: get a service by slug
   ====================================================== */

/**
 * Returns the service definition array for a given slug, or null.
 *
 * @param string $slug Service slug.
 * @return array|null
 */
function mbt_get_service_by_slug( $slug ) {
    foreach ( mbt_get_services() as $service ) {
        if ( $service['slug'] === $slug ) {
            return $service;
        }
    }
    return null;
}

/* ======================================================
   Helper: document title separator
   ====================================================== */
add_filter( 'document_title_separator', function() { return '|'; } );
