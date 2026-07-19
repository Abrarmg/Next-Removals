<?php
/**
 * Next Removals Theme Functions
 */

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
 * Enqueue scripts and styles
 */
function next_removals_scripts() {
    // Compiled Tailwind CSS Stylesheet
    wp_enqueue_style( 'next-removals-main-style', get_template_directory_uri() . '/assets/css/style.css', array(), filemtime( get_template_directory() . '/assets/css/style.css' ) );

    // Theme stylesheet (header info & sub-menu overrides) - loaded AFTER Tailwind, automatic cache-busting
    wp_enqueue_style( 'next-removals-theme-style', get_stylesheet_uri(), array( 'next-removals-main-style' ), filemtime( get_template_directory() . '/style.css' ) );

    // Enqueue Google Fonts (Montserrat, Poppins, JetBrains Mono)
    wp_enqueue_style( 'next-removals-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;700&display=swap', array(), null );

    // Lucide Icons CDN
    wp_enqueue_script( 'lucide-icons', 'https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js', array(), '0.469.0', true );

    // Main Vanilla JS
    wp_enqueue_script( 'next-removals-main-script', get_template_directory_uri() . '/assets/js/main.js', array( 'lucide-icons' ), filemtime( get_template_directory() . '/assets/js/main.js' ), true );

    // Pass site URL / API endpoint to JS if needed
    wp_localize_script( 'next-removals-main-script', 'nextRemovalsSettings', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'themeUrl' => get_template_directory_uri(),
        'siteUrl'  => site_url(),
    ) );
}
add_action( 'wp_enqueue_scripts', 'next_removals_scripts' );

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
 * AJAX quote lead submission handler
 */
function next_removals_submit_quote_handler() {
    // Basic verification and sanitization
    $name = sanitize_text_field( $_POST['name'] ?? '' );
    $phone = sanitize_text_field( $_POST['phone'] ?? '' );
    $email = sanitize_email( $_POST['email'] ?? '' );
    $from = sanitize_text_field( $_POST['fromPostcode'] ?? '' );
    $to = sanitize_text_field( $_POST['toPostcode'] ?? '' );
    $size = sanitize_text_field( $_POST['homeSize'] ?? '' );
    $date = sanitize_text_field( $_POST['moveDate'] ?? '' );
    $notes = sanitize_textarea_field( $_POST['notes'] ?? '' );

    if ( empty( $name ) || empty( $email ) ) {
        wp_send_json_error( array( 'message' => 'Required fields missing' ) );
    }

    // Destination email for client lead notification
    $client_lead_email = 'ibrarsargana7840@gmail.com';
    $subject = "New Quote Request from " . $name . " [" . $size . "]";
    $headers = array('Content-Type: text/html; charset=UTF-8');

    $message = "<h2>New Relocation Quote Lead Details</h2>";
    $message .= "<p><strong>Name:</strong> " . esc_html($name) . "</p>";
    $message .= "<p><strong>Phone:</strong> " . esc_html($phone) . "</p>";
    $message .= "<p><strong>Email:</strong> " . esc_html($email) . "</p>";
    $message .= "<p><strong>From Postcode:</strong> " . esc_html($from) . "</p>";
    $message .= "<p><strong>To Postcode:</strong> " . esc_html($to) . "</p>";
    $message .= "<p><strong>Property Size:</strong> " . esc_html($size) . "</p>";
    $message .= "<p><strong>Proposed Date:</strong> " . esc_html($date) . "</p>";
    if ( !empty($notes) ) {
        $message .= "<p><strong>Additional Notes:</strong> " . nl2br(esc_html($notes)) . "</p>";
    }

    $sent = wp_mail( $client_lead_email, $subject, $message, $headers );

    // Thank you email sent to the customer
    $customer_subject = "Thank you for your quote request - Next Removals";
    $customer_message = "<h2>Hi " . esc_html($name) . ",</h2>";
    $customer_message .= "<p>Thank you for requesting a removal quote with Next Removals.</p>";
    $customer_message .= "<p>We have received your request for a <strong>" . esc_html($size) . "</strong> move between <strong>" . esc_html($from) . "</strong> and <strong>" . esc_html($to) . "</strong>.</p>";
    $customer_message .= "<p>One of our Greater Manchester relocation specialists will review this and contact you shortly to provide a fixed quote.</p>";
    $customer_message .= "<br><p>Best regards,<br><strong>Next Removals Dispatch Team</strong><br>Website: <a href='https://nextremovals.com'>nextremovals.com</a></p>";

    wp_mail( $email, $customer_subject, $customer_message, $headers );

    wp_send_json_success( array( 
        'message' => 'Lead logged successfully',
        'sent' => $sent
    ) );
}
add_action( 'wp_ajax_next_removals_submit_quote', 'next_removals_submit_quote_handler' );
add_action( 'wp_ajax_nopriv_next_removals_submit_quote', 'next_removals_submit_quote_handler' );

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


