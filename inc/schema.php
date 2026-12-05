<?php
/**
 * Structured data (JSON-LD). The theme's only schema output.
 *
 * wp_head:   one @graph with
 *              - MovingCompany (every page), from Settings > Business Settings
 *              - Service (service pages and area pages)
 *              - BlogPosting (single blog posts)
 *              - BreadcrumbList (every page except the homepage)
 * wp_footer: FAQPage, built from the exact items partials/faq.php rendered on
 *            the page. The FAQ arrays only exist once the template runs, which
 *            is after wp_head; Google reads JSON-LD anywhere in the page.
 *
 * Rank Math's own Local SEO / Organization schema should be switched off so
 * the business is not described twice.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Stable @id for the business node, so other nodes can reference it. */
function nr_schema_company_id() {
    return home_url( '/#movingcompany' );
}

/** The ten Greater Manchester boroughs. */
function nr_schema_boroughs() {
    return array( 'Bolton', 'Bury', 'Manchester', 'Oldham', 'Rochdale', 'Salford', 'Stockport', 'Tameside', 'Trafford', 'Wigan' );
}

/** Logo: the Customizer logo if set, otherwise the imported logo (scripts/import-images.php). */
function nr_logo_url() {
    $logo_id = get_theme_mod( 'custom_logo' );
    if ( $logo_id ) {
        $logo = wp_get_attachment_image_src( $logo_id, 'full' );
        if ( $logo ) {
            return $logo[0];
        }
    }
    return nr_image_url( 'logo' );
}

/**
 * Service pages keyed by page slug (URLs are unchanged); they serve all of
 * Greater Manchester. Area pages are detected by their template instead
 * (see nr_schema_area_page()).
 */
function nr_schema_service_pages() {
    $pages = array(
        'house-removals-manchester'    => array( 'name' => 'House Removals', 'type' => 'House removals' ),
        'packing-services-manchester'  => array( 'name' => 'Packing Services', 'type' => 'Packing service' ),
        'commercial-moving-manchester' => array( 'name' => 'Office Removals', 'type' => 'Office and commercial removals' ),
        'furniture-moving-manchester'  => array( 'name' => 'Furniture Moving', 'type' => 'Furniture removals' ),
        'same-day-removals-manchester' => array( 'name' => 'Same Day Removals', 'type' => 'Same day removals' ),
        'man-and-van-manchester'       => array( 'name' => 'Man and Van', 'type' => 'Man and van service' ),
    );
    return $pages;
}

/** Service entry for an Area Page (templates/area-page.php), or null. */
function nr_schema_area_page( $post_id = null ) {
    if ( ! function_exists( 'nr_is_area_page' ) || ! nr_is_area_page( $post_id ) ) {
        return null;
    }
    $area = nr_area( 'area_name', $post_id );
    if ( '' === $area ) {
        return null;
    }
    $h1 = nr_area( 'h1', $post_id );
    return array( 'name' => 'House Removals', 'type' => 'House removals', 'area' => $area, 'label' => '' !== $h1 ? $h1 : 'House Removals ' . $area );
}

/** Slug of the current page, or '' when not a page. */
function nr_schema_page_slug() {
    if ( ! is_page() ) {
        return '';
    }
    $post = get_queried_object();
    return ( $post instanceof WP_Post ) ? $post->post_name : '';
}

/** Postal address node, skipping empty parts. */
function nr_schema_address() {
    $address = array( '@type' => 'PostalAddress' );
    $street  = trim( preg_replace( '/\s*[\r\n]+\s*/', ', ', (string) nr_setting( 'street_address' ) ) );
    if ( '' !== $street ) {
        $address['streetAddress'] = $street;
    }
    $address['addressLocality'] = nr_setting( 'locality' );
    $address['addressRegion']   = 'Greater Manchester';
    if ( '' !== nr_setting( 'postcode' ) ) {
        $address['postalCode'] = nr_setting( 'postcode' );
    }
    $address['addressCountry'] = 'GB';
    return $address;
}

/** The MovingCompany node. */
function nr_schema_company() {
    $logo    = nr_logo_url();
    $company = array(
        '@type'     => 'MovingCompany',
        '@id'       => nr_schema_company_id(),
        'name'      => nr_business_name(),
        'url'       => home_url( '/' ),
        'logo'      => $logo,
        'image'     => $logo,
        'telephone' => nr_setting( 'phone_e164' ),
        'email'     => nr_setting( 'email' ),
        'address'   => nr_schema_address(),
    );

    $lat = nr_setting( 'latitude' );
    $lng = nr_setting( 'longitude' );
    if ( '' !== $lat && '' !== $lng ) {
        $company['geo'] = array(
            '@type'     => 'GeoCoordinates',
            'latitude'  => (float) $lat,
            'longitude' => (float) $lng,
        );
    }

    $hours = nr_opening_hours_schema();
    if ( $hours ) {
        $company['openingHours'] = $hours;
    }

    $company['areaServed'] = array();
    foreach ( nr_schema_boroughs() as $borough ) {
        $company['areaServed'][] = array( '@type' => 'AdministrativeArea', 'name' => $borough );
    }

    $same_as = array_values( array_filter( array(
        nr_setting( 'facebook_url' ),
        nr_setting( 'instagram_url' ),
        nr_setting( 'google_profile_url' ),
    ) ) );
    if ( $same_as ) {
        $company['sameAs'] = $same_as;
    }

    // Only when both values are filled in under Business Settings.
    $rating = nr_setting( 'google_rating' );
    $count  = nr_setting( 'google_review_count' );
    if ( '' !== $rating && '' !== $count && (int) $count > 0 ) {
        $company['aggregateRating'] = array(
            '@type'       => 'AggregateRating',
            'ratingValue' => (float) $rating,
            'reviewCount' => (int) $count,
            'bestRating'  => 5,
            'worstRating' => 1,
        );
    }

    $company['priceRange'] = '££';
    return $company;
}

/** Service node for service and area pages, or null. */
function nr_schema_service() {
    $pages = nr_schema_service_pages();
    $slug  = nr_schema_page_slug();
    $page  = is_page() ? nr_schema_area_page( get_queried_object_id() ) : null;
    if ( ! $page ) {
        if ( ! isset( $pages[ $slug ] ) ) {
            return null;
        }
        $page = $pages[ $slug ];
    }

    if ( isset( $page['area'] ) ) {
        $area_served = array(
            '@type'            => 'City',
            'name'             => $page['area'],
            'containedInPlace' => array( '@type' => 'AdministrativeArea', 'name' => 'Greater Manchester' ),
        );
        $name = $page['name'] . ' ' . $page['area'];
    } else {
        $area_served = array();
        foreach ( nr_schema_boroughs() as $borough ) {
            $area_served[] = array( '@type' => 'AdministrativeArea', 'name' => $borough );
        }
        $name = $page['name'] . ' Manchester';
    }

    return array(
        '@type'       => 'Service',
        '@id'         => get_permalink() . '#service',
        'name'        => $name,
        'serviceType' => $page['type'],
        'url'         => get_permalink(),
        'provider'    => array( '@id' => nr_schema_company_id() ),
        'areaServed'  => $area_served,
    );
}

/** Readable label for a page slug in breadcrumbs (falls back to the page title). */
function nr_schema_page_label( $post ) {
    $labels = array(
        'about-us'      => 'About Us',
        'services'      => 'Services',
        'service-areas' => 'Service Areas',
        'contact'       => 'Contact',
        'faq'           => 'FAQs',
        'blog'          => 'Blog',
    );
    $pages = nr_schema_service_pages();
    $slug  = $post->post_name;
    $area  = nr_schema_area_page( $post->ID );
    if ( $area ) {
        return $area['label'];
    }
    if ( function_exists( 'nr_is_service_page' ) && nr_is_service_page( $post->ID ) && '' !== nr_service( 'h1', $post->ID ) ) {
        return nr_service( 'h1', $post->ID );
    }
    if ( isset( $labels[ $slug ] ) ) {
        return $labels[ $slug ];
    }
    if ( isset( $pages[ $slug ] ) ) {
        return $pages[ $slug ]['name'] . ' ' . ( isset( $pages[ $slug ]['area'] ) ? $pages[ $slug ]['area'] : 'Manchester' );
    }
    return wp_strip_all_tags( get_the_title( $post ) );
}

/** BreadcrumbList for inner pages, or null on the homepage / 404 / search. */
function nr_schema_breadcrumbs() {
    if ( is_front_page() || is_404() || is_search() ) {
        return null;
    }

    $trail = array( array( 'Home', home_url( '/' ) ) );
    $pages = nr_schema_service_pages();

    if ( is_page() ) {
        $post = get_queried_object();
        $slug = $post->post_name;
        if ( nr_schema_area_page( $post->ID ) ) {
            $trail[] = array( 'Service Areas', home_url( '/service-areas/' ) );   // area pages
        } elseif ( isset( $pages[ $slug ] ) ) {
            $trail[] = array( 'Services', home_url( '/services/' ) );             // service pages
        }
        $trail[] = array( nr_schema_page_label( $post ), get_permalink( $post ) );
    } elseif ( is_home() ) {
        $trail[] = array( 'Blog', home_url( '/blog/' ) );
    } elseif ( is_singular( 'post' ) ) {
        $trail[] = array( 'Blog', home_url( '/blog/' ) );
        $trail[] = array( wp_strip_all_tags( get_the_title() ), get_permalink() );
    } elseif ( is_category() || is_tag() || is_tax() ) {
        $term    = get_queried_object();
        $trail[] = array( 'Blog', home_url( '/blog/' ) );
        $trail[] = array( $term->name, get_term_link( $term ) );
    } else {
        return null;
    }

    $items = array();
    foreach ( $trail as $i => $crumb ) {
        $items[] = array(
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'name'     => $crumb[0],
            'item'     => $crumb[1],
        );
    }
    return array(
        '@type'           => 'BreadcrumbList',
        '@id'             => end( $trail )[1] . '#breadcrumb',
        'itemListElement' => $items,
    );
}

/** Print one JSON-LD script tag. JSON_HEX_TAG keeps "</script>" from breaking out. */
function nr_schema_print( $data ) {
    echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}

/** wp_head: company + service + breadcrumbs. */
/**
 * BlogPosting for single blog posts (Rank Math's schema module is off, so the
 * theme describes posts itself). Publisher is the business node.
 */
function nr_schema_blogposting() {
    if ( ! is_singular( 'post' ) ) {
        return null;
    }
    $post = get_queried_object();
    $url  = get_permalink( $post );
    $data = array(
        '@type'            => 'BlogPosting',
        '@id'              => $url . '#article',
        'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
        'description'      => wp_strip_all_tags( get_the_excerpt( $post ) ),
        'mainEntityOfPage' => $url,
        'url'              => $url,
        'datePublished'    => get_the_date( 'c', $post ),
        'dateModified'     => get_the_modified_date( 'c', $post ),
        'inLanguage'       => 'en-GB',
        'author'           => array(
            '@type' => 'Organization',
            'name'  => nr_business_name(),
            'url'   => home_url( '/' ),
        ),
        'publisher'        => array( '@id' => nr_schema_company_id() ),
    );
    $image = get_the_post_thumbnail_url( $post, 'full' );
    if ( $image ) {
        $data['image'] = $image;
    }
    return $data;
}

function nr_schema_head() {
    if ( is_admin() || is_feed() ) {
        return;
    }
    $graph = array_values( array_filter( array(
        nr_schema_company(),
        nr_schema_service(),
        nr_schema_blogposting(),
        nr_schema_breadcrumbs(),
    ) ) );
    nr_schema_print( array( '@context' => 'https://schema.org', '@graph' => $graph ) );
}
add_action( 'wp_head', 'nr_schema_head', 20 );

/* -------------------------------------------------------------------------
 * FAQPage: partials/faq.php registers what it renders, printed in wp_footer.
 * ---------------------------------------------------------------------- */

/** Called by partials/faq.php with the same items it displays. */
function nr_schema_add_faq( $items ) {
    if ( ! isset( $GLOBALS['nr_schema_faq_items'] ) ) {
        $GLOBALS['nr_schema_faq_items'] = array();
    }
    foreach ( (array) $items as $item ) {
        if ( empty( $item['q'] ) || ! isset( $item['a'] ) ) {
            continue;
        }
        $GLOBALS['nr_schema_faq_items'][] = array(
            'q' => wp_strip_all_tags( $item['q'] ),
            'a' => trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $item['a'] ) ) ),
        );
    }
}

function nr_schema_footer_faq() {
    if ( empty( $GLOBALS['nr_schema_faq_items'] ) ) {
        return;
    }
    $questions = array();
    $seen      = array();
    foreach ( $GLOBALS['nr_schema_faq_items'] as $item ) {
        $key = strtolower( $item['q'] );
        if ( isset( $seen[ $key ] ) ) {
            continue; // Google rejects duplicate questions on one page.
        }
        $seen[ $key ] = true;
        $questions[]  = array(
            '@type'          => 'Question',
            'name'           => $item['q'],
            'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $item['a'] ),
        );
    }
    $url = is_singular() ? get_permalink() : home_url( '/' );
    nr_schema_print( array(
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        '@id'        => $url . '#faq',
        'mainEntity' => $questions,
    ) );
}
add_action( 'wp_footer', 'nr_schema_footer_faq', 20 );
