<?php
/**
 * Quote form backend (partials/quote-form.php + assets/js/quote-form.js).
 *
 * GET  /wp-json/nr/v1/quote-nonce  fresh nonce (pages are cached, so the
 *                                  nonce is fetched when the visitor starts the form)
 * POST /wp-json/nr/v1/quote        validate, then send the lead as JSON to the
 *                                  GoHighLevel webhook (Settings > Business Settings).
 *                                  If the webhook is missing or fails, the lead is
 *                                  emailed to the business email so it is never lost.
 *
 * Spam protection: nonce, honeypot field, per-IP rate limit.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

const NR_QUOTE_NONCE_ACTION = 'nr_quote';
const NR_QUOTE_HONEYPOT     = 'company_website';   // hidden field; humans leave it empty
const NR_QUOTE_RATE_LIMIT   = 5;                   // submissions per IP...
const NR_QUOTE_RATE_WINDOW  = 10 * MINUTE_IN_SECONDS;

/** Form options, shared by the form markup and server validation. */
function nr_quote_property_sizes() {
    return array( 'Studio', '1-bed', '2-bed', '3-bed', '4-bed', '5-bed+', 'Office' );
}
function nr_quote_contact_methods() {
    return array( 'Call', 'WhatsApp', 'Email' );
}
/** Services = the Service Pages (menu order), plus "Not sure yet". */
function nr_quote_services() {
    $services = array();
    if ( function_exists( 'nr_pages_with_template' ) && defined( 'NR_SERVICE_TEMPLATE' ) ) {
        foreach ( nr_pages_with_template( NR_SERVICE_TEMPLATE ) as $page ) {
            $services[] = nr_service_name( $page->ID );
        }
    }
    if ( ! $services ) {
        $services = array( 'House Removals', 'Man and Van', 'Same Day Removals', 'Packing Services', 'Furniture Moving', 'Office Removals' );
    }
    $services[] = 'Not sure yet';
    return $services;
}

/** UK postcode (full or outward code only, e.g. "M1 1AD" or "SK4"). Returns normalised or ''. */
function nr_quote_clean_postcode( $value ) {
    $pc = strtoupper( preg_replace( '/\s+/', '', (string) $value ) );
    if ( preg_match( '/^([A-Z]{1,2}\d[A-Z\d]?)(\d[A-Z]{2})$/', $pc, $m ) ) {
        return $m[1] . ' ' . $m[2];
    }
    if ( preg_match( '/^[A-Z]{1,2}\d[A-Z\d]?$/', $pc ) ) {
        return $pc;
    }
    return '';
}

/** UK phone (mobile or landline) -> E.164 (+44...), or '' if invalid. */
function nr_quote_clean_phone( $value ) {
    $digits = preg_replace( '/[^\d+]/', '', (string) $value );
    if ( 0 === strpos( $digits, '+44' ) ) {
        $digits = '0' . substr( $digits, 3 );
    } elseif ( 0 === strpos( $digits, '0044' ) ) {
        $digits = '0' . substr( $digits, 4 );
    } elseif ( 0 === strpos( $digits, '44' ) && 12 === strlen( $digits ) ) {
        $digits = '0' . substr( $digits, 2 );
    }
    $digits = str_replace( '(0)', '', $digits );
    // 0 + 9 or 10 digits; first digit after 0 is 1, 2, 3, 7 or 8 (geographic, non-geographic, mobile).
    if ( ! preg_match( '/^0[12378]\d{8,9}$/', $digits ) ) {
        return '';
    }
    if ( 0 === strpos( $digits, '07' ) && 11 !== strlen( $digits ) ) {
        return '';   // UK mobiles are always 11 digits
    }
    return '+44' . substr( $digits, 1 );
}

/** Visitor IP for rate limiting (hashed, never stored raw). */
function nr_quote_ip_key() {
    $ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
    return 'nr_quote_rl_' . md5( $ip . wp_salt( 'nonce' ) );
}

/** Only keep a URL if it is on this site; otherwise ''. */
function nr_quote_same_site_url( $url ) {
    $url = esc_url_raw( (string) $url, array( 'http', 'https' ) );
    if ( '' === $url ) {
        return '';
    }
    $home = wp_parse_url( home_url() );
    $host = wp_parse_url( $url, PHP_URL_HOST );
    return ( $host && isset( $home['host'] ) && strtolower( $host ) === strtolower( $home['host'] ) ) ? $url : '';
}

function nr_quote_register_routes() {
    register_rest_route( 'nr/v1', '/quote-nonce', array(
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => function () {
            $response = rest_ensure_response( array( 'nonce' => wp_create_nonce( NR_QUOTE_NONCE_ACTION ) ) );
            $response->header( 'Cache-Control', 'no-store, max-age=0' );
            return $response;
        },
    ) );

    register_rest_route( 'nr/v1', '/quote', array(
        'methods'             => 'POST',
        'permission_callback' => '__return_true',   // public form; protected by nonce, honeypot and rate limit
        'callback'            => 'nr_quote_handle',
    ) );
}
add_action( 'rest_api_init', 'nr_quote_register_routes' );

/** Validate a submission. Returns array( clean data, field errors ). */
function nr_quote_validate( $p ) {
    $get    = function ( $key ) use ( $p ) {
        return isset( $p[ $key ] ) && is_scalar( $p[ $key ] ) ? trim( (string) $p[ $key ] ) : '';
    };
    $errors = array();
    $d      = array();

    // Step 1.
    $d['from_postcode'] = nr_quote_clean_postcode( $get( 'from_postcode' ) );
    if ( '' === $d['from_postcode'] ) {
        $errors['from_postcode'] = '' === $get( 'from_postcode' ) ? 'Enter the postcode you are moving from.' : 'Enter a valid UK postcode, e.g. M1 1AD.';
    }
    $d['to_postcode'] = nr_quote_clean_postcode( $get( 'to_postcode' ) );
    if ( '' === $d['to_postcode'] ) {
        $errors['to_postcode'] = '' === $get( 'to_postcode' ) ? 'Enter the postcode you are moving to.' : 'Enter a valid UK postcode, e.g. SK4 3AQ.';
    }

    $d['date_flexible'] = in_array( $get( 'date_flexible' ), array( '1', 'true', 'on' ), true );
    $d['move_date']     = '';
    if ( ! $d['date_flexible'] ) {
        $date = DateTime::createFromFormat( '!Y-m-d', $get( 'move_date' ), wp_timezone() );
        $today = new DateTime( 'today', wp_timezone() );
        if ( ! $date || $date->format( 'Y-m-d' ) !== $get( 'move_date' ) ) {
            $errors['move_date'] = 'Choose a move date, or tick "My date is flexible".';
        } elseif ( $date < $today ) {
            $errors['move_date'] = 'The move date can\'t be in the past.';
        } else {
            $d['move_date'] = $date->format( 'Y-m-d' );
        }
    }

    $d['property_size'] = $get( 'property_size' );
    if ( ! in_array( $d['property_size'], nr_quote_property_sizes(), true ) ) {
        $errors['property_size'] = 'Choose the property size.';
    }
    $d['service'] = $get( 'service' );
    if ( ! in_array( $d['service'], nr_quote_services(), true ) ) {
        $errors['service'] = 'Choose a service.';
    }

    // Step 2.
    $d['name'] = sanitize_text_field( $get( 'name' ) );
    if ( mb_strlen( $d['name'] ) < 2 || mb_strlen( $d['name'] ) > 80 ) {
        $errors['name'] = 'Enter your name.';
    }
    $d['phone'] = nr_quote_clean_phone( $get( 'phone' ) );
    if ( '' === $d['phone'] ) {
        $errors['phone'] = '' === $get( 'phone' ) ? 'Enter your phone number.' : 'Enter a valid UK phone number, e.g. 07700 900123.';
    }
    $d['email'] = sanitize_email( $get( 'email' ) );
    if ( ! is_email( $d['email'] ) ) {
        $errors['email'] = '' === $get( 'email' ) ? 'Enter your email address.' : 'Enter a valid email address.';
    }
    $d['preferred_contact'] = $get( 'preferred_contact' );
    if ( ! in_array( $d['preferred_contact'], nr_quote_contact_methods(), true ) ) {
        $errors['preferred_contact'] = 'Choose how you would like us to contact you.';
    }
    $d['notes'] = sanitize_textarea_field( $get( 'notes' ) );
    if ( mb_strlen( $d['notes'] ) > 2000 ) {
        $errors['notes'] = 'Please keep notes under 2,000 characters.';
    }

    // Attribution (first-touch landing URL params captured by quote-form.js).
    foreach ( array( 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid' ) as $key ) {
        $d[ $key ] = mb_substr( sanitize_text_field( $get( $key ) ), 0, 200 );
    }
    $d['page_url']    = nr_quote_same_site_url( $get( 'page_url' ) );
    $d['landing_url'] = nr_quote_same_site_url( $get( 'landing_url' ) );
    $d['referrer']    = esc_url_raw( mb_substr( $get( 'referrer' ), 0, 500 ) );

    return array( $d, $errors );
}

/** The JSON sent to GoHighLevel. */
function nr_quote_payload( $d ) {
    $parts = preg_split( '/\s+/', $d['name'], 2 );
    return array(
        'first_name'        => $parts[0],
        'last_name'         => isset( $parts[1] ) ? $parts[1] : '',
        'full_name'         => $d['name'],
        'phone'             => $d['phone'],
        'email'             => $d['email'],
        'preferred_contact' => $d['preferred_contact'],
        'from_postcode'     => $d['from_postcode'],
        'to_postcode'       => $d['to_postcode'],
        'move_date'         => $d['date_flexible'] ? 'flexible' : $d['move_date'],
        'date_flexible'     => $d['date_flexible'],
        'property_size'     => $d['property_size'],
        'service'           => $d['service'],
        'notes'             => $d['notes'],
        'page_url'          => $d['page_url'],
        'landing_url'       => $d['landing_url'],
        'referrer'          => $d['referrer'],
        'utm_source'        => $d['utm_source'],
        'utm_medium'        => $d['utm_medium'],
        'utm_campaign'      => $d['utm_campaign'],
        'utm_term'          => $d['utm_term'],
        'utm_content'       => $d['utm_content'],
        'gclid'             => $d['gclid'],
        'fbclid'            => $d['fbclid'],
        'source'            => 'Website quote form',
        'site'              => home_url( '/' ),
        'submitted_at'      => gmdate( 'c' ),
    );
}

/** Fallback: email the lead to the business email. Returns bool. */
function nr_quote_email_lead( $payload, $reason ) {
    $to = nr_setting( 'email' );
    if ( ! is_email( $to ) ) {
        return false;
    }
    $lines = array();
    foreach ( $payload as $key => $value ) {
        $lines[] = ucwords( str_replace( '_', ' ', $key ) ) . ': ' . ( is_bool( $value ) ? ( $value ? 'yes' : 'no' ) : $value );
    }
    $body = "New quote request from the website.\n(Sent by email because: $reason)\n\n" . implode( "\n", $lines );
    return wp_mail( $to, 'New quote request: ' . $payload['full_name'] . ' (' . $payload['property_size'] . ', ' . $payload['service'] . ')', $body );
}

function nr_quote_handle( WP_REST_Request $request ) {
    $p = $request->get_json_params();
    $p = is_array( $p ) ? $p : $request->get_body_params();

    // Nonce.
    if ( empty( $p['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( $p['nonce'] ), NR_QUOTE_NONCE_ACTION ) ) {
        return new WP_REST_Response( array( 'ok' => false, 'code' => 'bad_nonce', 'message' => 'Your session expired. Please press the button again.' ), 403 );
    }

    // Honeypot: pretend it worked so bots learn nothing, but send nothing.
    if ( ! empty( $p[ NR_QUOTE_HONEYPOT ] ) ) {
        return new WP_REST_Response( array( 'ok' => true, 'redirect' => home_url( '/thank-you/' ) ), 200 );
    }

    // Rate limit per IP.
    $rl_key = nr_quote_ip_key();
    $count  = (int) get_transient( $rl_key );
    if ( $count >= NR_QUOTE_RATE_LIMIT ) {
        return new WP_REST_Response( array( 'ok' => false, 'code' => 'rate_limited', 'message' => 'Too many requests. Please call us on ' . nr_setting( 'phone_display' ) . '.' ), 429 );
    }

    list( $d, $errors ) = nr_quote_validate( $p );
    if ( $errors ) {
        return new WP_REST_Response( array( 'ok' => false, 'code' => 'invalid', 'errors' => $errors ), 422 );
    }
    set_transient( $rl_key, $count + 1, NR_QUOTE_RATE_WINDOW );

    $payload   = nr_quote_payload( $d );
    $webhook   = nr_setting( 'ghl_webhook_url' );
    $delivered = false;
    $reason    = 'no GoHighLevel webhook URL set in Business Settings';

    if ( '' !== $webhook ) {
        $response = wp_remote_post( $webhook, array(
            'timeout' => 8,
            'headers' => array( 'Content-Type' => 'application/json' ),
            'body'    => wp_json_encode( $payload ),
        ) );
        $code = is_wp_error( $response ) ? 0 : (int) wp_remote_retrieve_response_code( $response );
        if ( $code >= 200 && $code < 300 ) {
            $delivered = true;
        } else {
            $reason = is_wp_error( $response ) ? 'webhook error: ' . $response->get_error_message() : 'webhook returned HTTP ' . $code;
            error_log( 'nr_quote: GoHighLevel delivery failed (' . $reason . ')' ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
        }
    }

    if ( ! $delivered ) {
        $delivered = nr_quote_email_lead( $payload, $reason );
    }

    if ( ! $delivered ) {
        return new WP_REST_Response( array(
            'ok'      => false,
            'code'    => 'not_delivered',
            'message' => 'Sorry, we could not send your request. Please call us on ' . nr_setting( 'phone_display' ) . '.',
        ), 502 );
    }

    return new WP_REST_Response( array( 'ok' => true, 'redirect' => home_url( '/thank-you/' ) ), 200 );
}

/* -------------------------------------------------------------------------
 * /thank-you/ page: never indexed (WordPress core robots and Rank Math).
 * ---------------------------------------------------------------------- */

function nr_is_thank_you_page() {
    return is_page() && 'templates/thank-you.php' === get_page_template_slug( get_queried_object_id() );
}

function nr_thank_you_noindex( $robots ) {
    if ( nr_is_thank_you_page() ) {
        $robots['noindex']  = true;
        $robots['nofollow'] = false;
        unset( $robots['index'], $robots['max-image-preview'] );
    }
    return $robots;
}
add_filter( 'wp_robots', 'nr_thank_you_noindex' );

/** Rank Math replaces core robots output; set noindex there too. */
add_filter( 'rank_math/frontend/robots', function ( $robots ) {
    if ( nr_is_thank_you_page() ) {
        $robots['index'] = 'noindex';
    }
    return $robots;
} );

/** Keep /thank-you/ out of sitemaps (Rank Math and WordPress core). */
add_filter( 'rank_math/sitemap/entry', function ( $url, $type, $object ) {
    if ( 'post' === $type && isset( $object->ID ) && 'templates/thank-you.php' === get_page_template_slug( $object->ID ) ) {
        return false;
    }
    return $url;
}, 10, 3 );
add_filter( 'wp_sitemaps_posts_query_args', function ( $args, $post_type ) {
    if ( 'page' === $post_type ) {
        $thank_you = get_page_by_path( 'thank-you' );
        if ( $thank_you ) {
            $args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), array( $thank_you->ID ) );
        }
    }
    return $args;
}, 10, 2 );
