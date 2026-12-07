<?php
/**
 * Next Removals Theme Functions
 */

// Settings > Business Settings, and the nr_setting() helper.
require_once get_template_directory() . '/inc/business-settings.php';

// JSON-LD structured data (MovingCompany, Service, FAQPage, BreadcrumbList).
require_once get_template_directory() . '/inc/schema.php';

// Media Library images by key (see scripts/import-images.php).
require_once get_template_directory() . '/inc/images.php';

// Area Page template fields (meta box) for /house-removals-{town}/ pages.
require_once get_template_directory() . '/inc/area-pages.php';

// Service Page template fields (meta box) for the 6 service pages.
require_once get_template_directory() . '/inc/service-pages.php';

// Quote form backend: REST route /wp-json/nr/v1/quote -> GoHighLevel webhook.
require_once get_template_directory() . '/inc/quote.php';

// GA4 (only when a GA4 ID is set in Business Settings).
require_once get_template_directory() . '/inc/analytics.php';

// Sticky Call / WhatsApp / Get Quote bar on phones.
require_once get_template_directory() . '/inc/mobile-bar.php';

// Appearance > Theme Setup: runs scripts/ (image import, page migrations, menu) from WP admin.
require_once get_template_directory() . '/inc/setup.php';

if ( ! function_exists( 'next_removals_setup' ) ) {
    function next_removals_setup() {
        // Dynamic title tag support
        add_theme_support( 'title-tag' );

        // Post thumbnail (Featured Image) support
        add_theme_support( 'post-thumbnails' );

        // Custom logo support
        add_theme_support( 'custom-logo', array(
            'height'      => 60,
            'width'       => 200,
            'flex-height' => true,
            'flex-width'  => true,
            'header-text' => array( 'site-title', 'site-description' ),
        ) );

        // Register navigation menus
        register_nav_menus( array(
            'primary' => __( 'Primary Menu', 'next-removals' ),
            'footer'  => __( 'Footer Menu', 'next-removals' ),
        ) );

        // HTML5 support
        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ) );
    }
}
add_action( 'after_setup_theme', 'next_removals_setup' );

/**
 * SEO tags (<title>, meta description, canonical, Open Graph, Twitter, sitemap)
 * are managed by Rank Math. The theme must not print its own; it only declares
 * title-tag support above and calls wp_head() once in header.php.
 *
 * Remove the WordPress core users sitemap (wp-sitemap-users-1.xml) so author
 * archives are not advertised to search engines.
 */
function nr_disable_users_sitemap( $provider, $name ) {
    return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'nr_disable_users_sitemap', 10, 2 );

/**
 * Enqueue scripts and styles.
 *
 * CSS: one stylesheet, assets/css/style.css, built by `npm run build` from
 * assets/css/src (purged Tailwind, self-hosted @font-face rules) plus the
 * theme's style.css. style.css is no longer enqueued on its own (it keeps the
 * theme header WordPress reads); after editing it, run `npm run build:css`.
 *
 * JS: every script is deferred. Sitewide: icons.js (Lucide subset), main.js
 * (menu, quote buttons, header, scroll reveals), tracking.js (attribution,
 * phone/WhatsApp click events, mobile bar). Per page: gallery.js (homepage),
 * filters.js (Service Areas and FAQ pages), quote-form.js (enqueued by
 * partials/quote-form.php only where the form is shown).
 */
function nr_asset_version( $path ) {
    $file = get_template_directory() . '/' . $path;
    return file_exists( $file ) ? (string) filemtime( $file ) : null;
}

function next_removals_scripts() {
    $uri   = get_template_directory_uri();
    $defer = array( 'strategy' => 'defer', 'in_footer' => false );

    wp_enqueue_style( 'next-removals-main-style', $uri . '/assets/css/style.css', array(), nr_asset_version( 'assets/css/style.css' ) );

    wp_enqueue_script( 'nr-icons', $uri . '/assets/js/icons.js', array(), nr_asset_version( 'assets/js/icons.js' ), $defer );
    wp_enqueue_script( 'next-removals-main-script', $uri . '/assets/js/main.js', array( 'nr-icons' ), nr_asset_version( 'assets/js/main.js' ), $defer );
    wp_enqueue_script( 'nr-tracking', $uri . '/assets/js/tracking.js', array(), nr_asset_version( 'assets/js/tracking.js' ), $defer );

    // Registered here, enqueued by partials/quote-form.php when the form renders
    // (by then the <head> is printed, so it goes in the footer).
    wp_register_script( 'nr-quote-form', $uri . '/assets/js/quote-form.js', array( 'nr-tracking' ), nr_asset_version( 'assets/js/quote-form.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );

    if ( is_front_page() ) {
        wp_enqueue_script( 'nr-gallery', $uri . '/assets/js/gallery.js', array( 'next-removals-main-script' ), nr_asset_version( 'assets/js/gallery.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );        // Hero scroll sequence (partials/hero-sequence.php). In the head so it starts early;
        // it only loads frames after the page has loaded.
        wp_enqueue_script( 'nr-hero-sequence', $uri . '/assets/js/hero-sequence.js', array(), nr_asset_version( 'assets/js/hero-sequence.js' ), $defer );
    }
    if ( is_page( array( 'service-areas', 'faq' ) ) ) {
        wp_enqueue_script( 'nr-filters', $uri . '/assets/js/filters.js', array(), nr_asset_version( 'assets/js/filters.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
    }

    wp_localize_script( 'next-removals-main-script', 'nextRemovalsSettings', array(
        'themeUrl' => $uri,
        'siteUrl'  => site_url(),
        // Business details from Settings > Business Settings.
        'businessName' => nr_business_name(),
        'telUrl'       => esc_url_raw( nr_tel_url(), array( 'tel' ) ),
        'whatsappUrl'  => esc_url_raw( nr_whatsapp_url() ),
        // Where quote buttons go on pages that have no quote form (e.g. blog posts).
        'quoteUrl'     => home_url( '/contact/#get-quote' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'next_removals_scripts' );

/**
 * Preloads, printed right after <meta charset> (wp_head priority 1):
 * - the main font file: Poppins 600 (font-semibold), the weight with the most
 *   above-the-fold text on mobile on the homepage and area pages;
 * - the page's hero image (homepage: first frame of the scroll sequence;
 *   service pages: featured image), with
 *   the same srcset/sizes as the <img> so the browser fetches one file.
 */
function nr_preload_assets() {
    printf(
        '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
        esc_url( get_template_directory_uri() . '/assets/fonts/poppins-600.woff2' )
    );

    $id = 0;
    if ( is_front_page() ) {
        // First frame of the hero sequence (the <img> in partials/hero-sequence.php).
        $seq = get_template_directory_uri() . '/assets/sequence/van';
        printf(
            '<link rel="preload" as="image" href="%s" imagesrcset="%s" imagesizes="100vw" fetchpriority="high">' . "\n",
            esc_url( $seq . '/lg/frame-001.webp' ),
            esc_attr( $seq . '/sm/frame-001.webp 600w, ' . $seq . '/lg/frame-001.webp 800w' )
        );
        return;
    } elseif ( is_page() && defined( 'NR_SERVICE_TEMPLATE' ) && is_page_template( NR_SERVICE_TEMPLATE ) && has_post_thumbnail() ) {
        $id = get_post_thumbnail_id();
        $sizes = nr_image_sizes( 'half' );   // same as templates/service-page.php
    }
    if ( ! $id ) {
        return;
    }
    $src    = wp_get_attachment_image_url( $id, 'full' );
    $srcset = wp_get_attachment_image_srcset( $id, 'full' );
    if ( ! $src ) {
        return;
    }
    printf(
        '<link rel="preload" as="image" href="%s"%s%s fetchpriority="high">' . "\n",
        esc_url( $src ),
        $srcset ? ' imagesrcset="' . esc_attr( $srcset ) . '"' : '',
        $srcset ? ' imagesizes="' . esc_attr( $sizes ) . '"' : ''
    );
}
add_action( 'wp_head', 'nr_preload_assets', 1 );

/** WordPress emoji script and styles: not used by the theme. */
function nr_disable_emoji() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
    add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'nr_disable_emoji' );

/**
 * Custom walker or helper for wp_nav_menu to match Tailwind classes
 */
class Next_Removals_Header_Menu_Walker extends Walker_Nav_Menu {
    function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
        $indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';
        
        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        
        $class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args ) );
        $class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';
        
        $output .= $indent . '<li' . $class_names .'>';
        
        // Link attributes
        $atts = array();
        $atts['title']  = ! empty( $item->attr_title ) ? $item->attr_title : '';
        $atts['target'] = ! empty( $item->target )     ? $item->target     : '';
        $atts['rel']    = ! empty( $item->xfn )        ? $item->xfn        : '';
        $atts['href']   = ! empty( $item->url )        ? $item->url        : '';
        
        // Apply default classes for nav links
        $link_classes = 'text-xs font-black uppercase tracking-wider text-slate-800 hover:text-[#E53935] transition-colors';
        if ( in_array( 'current-menu-item', $classes ) || in_array( 'current-menu-ancestor', $classes ) ) {
            $link_classes .= ' text-[#E53935]';
        }
        $atts['class'] = $link_classes;

        $atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args );
        
        $attributes = '';
        foreach ( $atts as $attr => $value ) {
            if ( ! empty( $value ) ) {
                $value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }
        
        $item_output = $args->before;
        $item_output .= '<a'. $attributes .'>';
        $item_output .= $args->link_before . apply_filters( 'the_title', $item->title, $item->ID ) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;
        
        $output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
    }
}


/**
 * 301 Redirects for legacy and short-form URLs to canonical URLs
 */
function next_removals_custom_redirects() {
    $request_uri = $_SERVER['REQUEST_URI'];
    $path = parse_url($request_uri, PHP_URL_PATH);
    if (!$path) return;
    
    // Normalize path with leading and trailing slashes
    $path = '/' . trim($path, '/') . '/';
    if ($path === '//') {
        $path = '/';
    }

    $redirects = array(
        '/removals-stockport/'  => '/house-removals-stockport/',
        '/removals-salford/'    => '/house-removals-salford/',
        '/removals-bolton/'     => '/house-removals-bolton/',
        '/removals-oldham/'     => '/house-removals-oldham/',
        '/removals-altrincham/'  => '/house-removals-altrincham/',
        '/about/'               => '/about-us/',
        '/areas-covered/'       => '/service-areas/',
        '/areas-we-cover/'      => '/service-areas/',
        '/house-removals/'      => '/house-removals-manchester/',
        '/packing-services/'    => '/packing-services-manchester/',
        '/commercial-moving/'   => '/commercial-moving-manchester/',
        '/furniture-moving/'    => '/furniture-moving-manchester/',
        '/same-day-removals/'   => '/same-day-removals-manchester/',
        '/man-and-van/'         => '/man-and-van-manchester/',
    );

    if (isset($redirects[$path])) {
        wp_redirect(home_url($redirects[$path]), 301);
        exit;
    }
}
add_action('template_redirect', 'next_removals_custom_redirects');


