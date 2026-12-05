<?php
/**
 * Business Settings admin page (Settings > Business Settings).
 *
 * Stores every value in one option, `nr_business_settings`, using the
 * WordPress Settings API. Read values in templates with nr_setting( $key ).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

const NR_SETTINGS_OPTION = 'nr_business_settings';
const NR_SETTINGS_PAGE   = 'nr-business-settings';

/**
 * Field definitions: key => [ label, type, section, description ].
 *
 * Types and how they are sanitised:
 *   text      sanitize_text_field
 *   textarea  sanitize_textarea_field (keeps line breaks)
 *   postcode  sanitize_text_field, uppercased
 *   e164      "+" followed by 8-15 digits, e.g. +447345889207
 *   digits    digits only, e.g. 447345889207 (WhatsApp wa.me format)
 *   email     sanitize_email, must be a valid address
 *   url       esc_url_raw, http/https only
 *   int       non-negative whole number
 *   rating    number between 0 and 5, one decimal place
 *   checkbox  '1' or '0'
 *   ga4       GA4 measurement ID, e.g. G-ABC123XYZ
 *   code      embed code / shortcode; raw only if the saving user has unfiltered_html
 *   lat/lng   decimal degrees, -90..90 / -180..180, up to 7 decimal places
 */
function nr_settings_fields() {
    return array(
        // Business details (NAP).
        'business_name'        => array( 'Business name', 'text', 'nap', 'Exactly as on the Google Business Profile.' ),
        'street_address'       => array( 'Street address', 'textarea', 'nap', 'Building and street. One line per address line.' ),
        'locality'             => array( 'Town / city', 'text', 'nap', 'e.g. Manchester' ),
        'postcode'             => array( 'Postcode', 'postcode', 'nap', 'e.g. M1 1AD' ),
        'phone_display'        => array( 'Phone (display)', 'text', 'nap', 'How the number is shown to visitors, e.g. 07345 889207' ),
        'phone_e164'           => array( 'Phone (E.164)', 'e164', 'nap', 'For tel: links and schema, e.g. +447345889207' ),
        'whatsapp_number'      => array( 'WhatsApp number', 'digits', 'nap', 'Digits only with country code, no + or spaces, e.g. 447345889207' ),
        'email'                => array( 'Email', 'email', 'nap', '' ),
        'opening_hours'        => array( 'Opening hours', 'textarea', 'nap', 'One line per rule, e.g. Mo-Su 07:00-21:00' ),
        'companies_house_no'   => array( 'Companies House number', 'text', 'nap', 'Leave blank if not a limited company.' ),
        'latitude'             => array( 'Latitude', 'lat', 'nap', 'For the map pin in schema, e.g. 53.4808. Copy it from your Google Business Profile location.' ),
        'longitude'            => array( 'Longitude', 'lng', 'nap', 'e.g. -2.2426' ),

        // Trust signals.
        'insurance_git_amount' => array( 'Goods in transit cover', 'text', 'trust', 'e.g. £50,000' ),
        'insurance_pl_amount'  => array( 'Public liability cover', 'text', 'trust', 'e.g. £5,000,000' ),
        'google_rating'        => array( 'Google rating', 'rating', 'trust', '0 to 5, e.g. 4.9' ),
        'google_review_count'  => array( 'Google review count', 'int', 'trust', '' ),
        'google_review_url'    => array( 'Google reviews URL', 'url', 'trust', 'Link to the Google reviews page.' ),
        'moves_completed'      => array( 'Moves completed', 'int', 'trust', 'Whole number, e.g. 2400' ),
        'years_trading'        => array( 'Years trading', 'int', 'trust', '' ),
        'bar_member'           => array( 'BAR member', 'checkbox', 'trust', 'Member of the British Association of Removers.' ),
        'reviews_widget'       => array( 'Reviews widget', 'code', 'trust', 'Paste your review widget embed code or plugin shortcode (e.g. [trustindex no-registration=google]). Shown in the reviews section instead of typed testimonials.' ),

        // Prices (homepage price strip). Whole pounds; leave blank to hide an item.
        'price_1bed_from'      => array( '1-bed flat from (£)', 'int', 'prices', 'e.g. 250' ),
        'price_3bed_from'      => array( '3-bed house from (£)', 'int', 'prices', 'e.g. 700' ),
        'price_mv_hour_from'   => array( 'Man and van from (£ per hour)', 'int', 'prices', 'e.g. 50' ),
        'fixed_price_note'     => array( 'What "fixed price" includes', 'textarea', 'prices', 'One line shown under the prices. Leave blank to use the default.' ),

        // Online profiles (schema sameAs).
        'facebook_url'         => array( 'Facebook page URL', 'url', 'profiles', '' ),
        'instagram_url'        => array( 'Instagram profile URL', 'url', 'profiles', '' ),
        'google_profile_url'   => array( 'Google Business Profile URL', 'url', 'profiles', 'The Maps link to your business (Share > Copy link on Google Maps).' ),

        // Integrations.
        'ghl_webhook_url'      => array( 'GoHighLevel webhook URL', 'url', 'integrations', 'Quote form leads are posted here.' ),
        'ga4_id'               => array( 'GA4 measurement ID', 'ga4', 'integrations', 'e.g. G-ABC123XYZ' ),
    );
}

function nr_settings_sections() {
    return array(
        'nap'          => 'Business details',
        'trust'        => 'Trust signals',
        'profiles'     => 'Online profiles',
        'prices'       => 'Prices',
        'integrations' => 'Integrations',
    );
}

/**
 * Sanitise one value for a field type. Returns '' for invalid input.
 */
function nr_sanitize_setting_value( $value, $type ) {
    if ( is_array( $value ) ) {
        return '';
    }
    $value = trim( (string) $value );

    switch ( $type ) {
        case 'textarea':
            return sanitize_textarea_field( $value );

        case 'postcode':
            return strtoupper( sanitize_text_field( $value ) );

        case 'e164':
            $digits = preg_replace( '/\D/', '', $value );
            // Accept UK numbers typed as 07... and convert to +44.
            if ( 0 === strpos( $value, '0' ) && 0 !== strpos( $value, '00' ) ) {
                $digits = '44' . substr( $digits, 1 );
            } elseif ( 0 === strpos( $value, '00' ) ) {
                $digits = substr( $digits, 2 );
            }
            return preg_match( '/^[1-9]\d{7,14}$/', $digits ) ? '+' . $digits : '';

        case 'digits':
            $digits = preg_replace( '/\D/', '', $value );
            return preg_match( '/^[1-9]\d{7,14}$/', $digits ) ? $digits : '';

        case 'email':
            $email = sanitize_email( $value );
            return is_email( $email ) ? $email : '';

        case 'url':
            if ( ! preg_match( '#^https?://#i', $value ) ) {
                return '';
            }
            $url = esc_url_raw( $value, array( 'http', 'https' ) );
            return false !== filter_var( $url, FILTER_VALIDATE_URL ) ? $url : '';

        case 'int':
            $clean = preg_replace( '/[^\d]/', '', $value );
            return '' === $clean ? '' : (string) absint( $clean );

        case 'rating':
            if ( '' === $value || ! is_numeric( $value ) ) {
                return '';
            }
            return (string) round( min( 5, max( 0, (float) $value ) ), 1 );

        case 'code':
            // Embed code is checked once, when saved (see nr_sanitize_business_settings()).
            return trim( $value );

        case 'checkbox':
            return '1' === $value ? '1' : '0';

        case 'lat':
        case 'lng':
            $limit = 'lat' === $type ? 90 : 180;
            if ( ! preg_match( '/^-?\d{1,3}(\.\d+)?$/', $value ) || abs( (float) $value ) > $limit ) {
                return '';
            }
            return (string) round( (float) $value, 7 );

        case 'ga4':
            $id = strtoupper( sanitize_text_field( $value ) );
            return preg_match( '/^G-[A-Z0-9]{4,16}$/', $id ) ? $id : '';

        case 'text':
        default:
            return sanitize_text_field( $value );
    }
}

/**
 * Settings API sanitize callback for the whole option array.
 */
function nr_sanitize_business_settings( $input ) {
    $input    = is_array( $input ) ? $input : array();
    $previous = get_option( NR_SETTINGS_OPTION, array() );
    $previous = is_array( $previous ) ? $previous : array();
    $output   = array();

    foreach ( nr_settings_fields() as $key => $field ) {
        $type  = $field[1];
        $raw   = isset( $input[ $key ] ) ? $input[ $key ] : '';
        $clean = nr_sanitize_setting_value( $raw, $type );
        if ( 'code' === $type ) {
            // Raw embed code (scripts) only from users allowed to post unfiltered HTML (admins).
            // options.php has already unslashed $raw.
            $clean = current_user_can( 'unfiltered_html' ) ? trim( (string) $raw ) : wp_kses_post( (string) $raw );
        }

        // A non-empty value that fails validation: keep the old value and warn.
        if ( ! is_array( $raw ) && '' !== trim( (string) $raw ) && '' === $clean && 'checkbox' !== $type ) {
            $clean = isset( $previous[ $key ] ) ? (string) $previous[ $key ] : '';
            add_settings_error(
                NR_SETTINGS_OPTION,
                'nr_invalid_' . $key,
                sprintf( '%s: "%s" is not valid, so the previous value was kept.', $field[0], sanitize_text_field( (string) $raw ) )
            );
        }
        $output[ $key ] = $clean;
    }

    return $output;
}

/**
 * Fallbacks used when a setting has not been filled in yet, so the site never
 * shows a blank phone number or a broken tel: link. These are the values the
 * theme used before Business Settings existed. Change the real values in
 * Settings > Business Settings, not here.
 */
function nr_settings_fallbacks() {
    return array(
        'business_name'   => 'Next Removals',
        'locality'        => 'Manchester',
        'phone_display'   => '07345 889207',
        'phone_e164'      => '+447345889207',
        'whatsapp_number' => '447345889207',
        'email'           => 'info@nextremovals.com',
        'opening_hours'   => 'Mo-Su 07:00-21:00',
        // The profile links the footer already used.
        'facebook_url'    => 'https://www.facebook.com/people/Next-Removals/61590075394842/',
        'instagram_url'   => 'https://www.instagram.com/nextremovals/',
    );
}

/**
 * Get a business setting, already sanitised for its type.
 *
 * If the setting is empty, returns $default when one is given, otherwise the
 * theme fallback from nr_settings_fallbacks(), otherwise ''. Checkboxes
 * return true or false. Values are raw text: escape them at output
 * (esc_html, esc_attr, esc_url).
 *
 * @param string $key     Field key, e.g. 'phone_e164'.
 * @param mixed  $default Fallback value.
 * @return mixed
 */
function nr_setting( $key, $default = '' ) {
    $fields = nr_settings_fields();
    if ( ! isset( $fields[ $key ] ) ) {
        return $default;
    }

    $options = get_option( NR_SETTINGS_OPTION, array() );
    $raw     = ( is_array( $options ) && isset( $options[ $key ] ) ) ? $options[ $key ] : '';
    $value   = nr_sanitize_setting_value( $raw, $fields[ $key ][1] );

    if ( 'checkbox' === $fields[ $key ][1] ) {
        return '1' === $value;
    }

    if ( '' !== $value ) {
        return $value;
    }
    if ( '' !== $default ) {
        return $default;
    }
    $fallbacks = nr_settings_fallbacks();
    return isset( $fallbacks[ $key ] ) ? $fallbacks[ $key ] : '';
}

/* -------------------------------------------------------------------------
 * Output helpers. All return raw values: escape at output.
 * ---------------------------------------------------------------------- */

/** Trading name, e.g. "Next Removals". */
function nr_business_name() {
    return nr_setting( 'business_name' );
}

/** tel: URL built from phone_e164. Use with esc_url(). */
function nr_tel_url() {
    return 'tel:' . nr_setting( 'phone_e164' );
}

/** wa.me URL built from whatsapp_number, with optional prefilled message. Use with esc_url(). */
function nr_whatsapp_url( $message = '' ) {
    $url = 'https://wa.me/' . nr_setting( 'whatsapp_number' );
    return '' === $message ? $url : $url . '?text=' . rawurlencode( $message );
}

/** mailto: URL for the business email. Use with esc_url(). */
function nr_mailto_url() {
    return 'mailto:' . nr_setting( 'email' );
}

/**
 * Opening hours as schema.org strings, one per line of the setting,
 * e.g. array( 'Mo-Su 07:00-21:00' ).
 */
function nr_opening_hours_schema() {
    $lines = preg_split( '/\r\n|\r|\n/', (string) nr_setting( 'opening_hours' ) );
    return array_values( array_filter( array_map( 'trim', $lines ) ) );
}

/**
 * Opening hours for visitors, one string per line of the setting.
 * "Mo-Su 07:00-21:00" becomes "Monday to Sunday: 7am – 9pm". Lines that are
 * not in schema format are shown as typed.
 */
function nr_opening_hours_display() {
    $days = array(
        'Mo' => 'Monday', 'Tu' => 'Tuesday', 'We' => 'Wednesday', 'Th' => 'Thursday',
        'Fr' => 'Friday', 'Sa' => 'Saturday', 'Su' => 'Sunday',
    );
    $time = function ( $hhmm ) {
        $ts = strtotime( '2000-01-01 ' . $hhmm );
        return false === $ts ? $hhmm : ( '00' === gmdate( 'i', $ts ) ? gmdate( 'ga', $ts ) : gmdate( 'g:ia', $ts ) );
    };

    $out = array();
    foreach ( nr_opening_hours_schema() as $line ) {
        if ( preg_match( '/^(Mo|Tu|We|Th|Fr|Sa|Su)(?:-(Mo|Tu|We|Th|Fr|Sa|Su))?\s+(\d{2}:\d{2})-(\d{2}:\d{2})$/', $line, $m ) ) {
            $range = $days[ $m[1] ] . ( ! empty( $m[2] ) ? ' to ' . $days[ $m[2] ] : '' );
            $out[] = $range . ': ' . $time( $m[3] ) . ' – ' . $time( $m[4] );
        } else {
            $out[] = $line;
        }
    }
    return $out;
}

/**
 * Postal address as lines: street lines, then locality, then postcode.
 * Empty parts are skipped.
 */
function nr_address_lines() {
    $lines = preg_split( '/\r\n|\r|\n/', (string) nr_setting( 'street_address' ) );
    $lines = array_filter( array_map( 'trim', $lines ) );
    foreach ( array( 'locality', 'postcode' ) as $key ) {
        $part = trim( (string) nr_setting( $key ) );
        if ( '' !== $part ) {
            $lines[] = $part;
        }
    }
    return array_values( $lines );
}

/**
 * Register the option, sections and fields.
 */
function nr_register_business_settings() {
    register_setting(
        NR_SETTINGS_PAGE,
        NR_SETTINGS_OPTION,
        array(
            'type'              => 'array',
            'sanitize_callback' => 'nr_sanitize_business_settings',
            'default'           => array(),
            'show_in_rest'      => false,
        )
    );

    foreach ( nr_settings_sections() as $section_id => $title ) {
        add_settings_section( 'nr_section_' . $section_id, $title, '__return_false', NR_SETTINGS_PAGE );
    }

    foreach ( nr_settings_fields() as $key => $field ) {
        add_settings_field(
            'nr_field_' . $key,
            $field[0],
            'nr_render_settings_field',
            NR_SETTINGS_PAGE,
            'nr_section_' . $field[2],
            array(
                'key'       => $key,
                'type'      => $field[1],
                'desc'      => $field[3],
                'label_for' => 'nr_' . $key,
            )
        );
    }
}
add_action( 'admin_init', 'nr_register_business_settings' );

/**
 * Render one field input.
 */
function nr_render_settings_field( $args ) {
    $options = get_option( NR_SETTINGS_OPTION, array() );
    $key     = $args['key'];
    $type    = $args['type'];
    $value   = ( is_array( $options ) && isset( $options[ $key ] ) ) ? (string) $options[ $key ] : '';
    $id      = 'nr_' . $key;
    $name    = NR_SETTINGS_OPTION . '[' . $key . ']';

    if ( 'checkbox' === $type ) {
        printf(
            '<input type="hidden" name="%1$s" value="0"><label><input type="checkbox" id="%2$s" name="%1$s" value="1" %3$s> %4$s</label>',
            esc_attr( $name ),
            esc_attr( $id ),
            checked( $value, '1', false ),
            esc_html( $args['desc'] )
        );
        return;
    }

    if ( 'textarea' === $type || 'code' === $type ) {
        printf(
            '<textarea id="%1$s" name="%2$s" rows="' . ( 'code' === $type ? 5 : 3 ) . '" class="large-text' . ( 'code' === $type ? ' code' : '' ) . '">%3$s</textarea>',
            esc_attr( $id ),
            esc_attr( $name ),
            esc_textarea( $value )
        );
    } else {
        $input_types = array(
            'email'  => 'email',
            'url'    => 'url',
            'int'    => 'number',
            'rating' => 'number',
            'e164'   => 'tel',
            'digits' => 'tel',
        );
        $input_type = isset( $input_types[ $type ] ) ? $input_types[ $type ] : 'text';
        $extra      = '';
        if ( 'int' === $type ) {
            $extra = ' min="0" step="1"';
        } elseif ( 'rating' === $type ) {
            $extra = ' min="0" max="5" step="0.1"';
        }

        printf(
            '<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="regular-text"%5$s>',
            esc_attr( $input_type ),
            esc_attr( $id ),
            esc_attr( $name ),
            esc_attr( $value ),
            $extra // Fixed strings above, no user input.
        );
    }

    if ( '' !== $args['desc'] ) {
        printf( '<p class="description">%s</p>', esc_html( $args['desc'] ) );
    }
}

/**
 * Add Settings > Business Settings.
 */
function nr_add_business_settings_page() {
    add_options_page(
        'Business Settings',
        'Business Settings',
        'manage_options',
        NR_SETTINGS_PAGE,
        'nr_render_business_settings_page'
    );
}
add_action( 'admin_menu', 'nr_add_business_settings_page' );

function nr_render_business_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
        <p><?php echo esc_html( 'These details are used across the site. Keep them identical to the Google Business Profile.' ); ?></p>
        <form action="<?php echo esc_url( admin_url( 'options.php' ) ); ?>" method="post">
            <?php
            settings_fields( NR_SETTINGS_PAGE );
            do_settings_sections( NR_SETTINGS_PAGE );
            submit_button( 'Save settings' );
            ?>
        </form>
    </div>
    <?php
}
