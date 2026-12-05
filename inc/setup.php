<?php
/**
 * One-time setup after deploying the theme: Appearance > Theme Setup.
 *
 * Runs the scripts in scripts/ (image import, area/service page migration,
 * thank-you page, menu rebuild) from WP admin, for hosts without WP-CLI.
 * The same scripts still work with `wp eval-file`.
 *
 * - Administrators only (manage_options), nonce-checked POST.
 * - Every script is safe to re-run: it skips work already done (the page
 *   migrations only overwrite when "force" is ticked).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** Raised by NR_Setup_Log::error() outside WP-CLI to stop a step. */
class NR_Setup_Error extends Exception {}

/**
 * Logger used by scripts/*.php. Under WP-CLI it forwards to WP_CLI; in the
 * admin runner it collects the lines for display.
 */
class NR_Setup_Log {
    /** @var array<int, array{0:string,1:string}> [type, message] */
    public static $lines = array();

    private static function cli() {
        return defined( 'WP_CLI' ) && WP_CLI && class_exists( 'WP_CLI' );
    }

    public static function log( $msg ) {
        if ( self::cli() ) {
            WP_CLI::log( $msg );
            return;
        }
        self::$lines[] = array( 'log', (string) $msg );
    }

    public static function warning( $msg ) {
        if ( self::cli() ) {
            WP_CLI::warning( $msg );
            return;
        }
        self::$lines[] = array( 'warning', (string) $msg );
    }

    public static function success( $msg ) {
        if ( self::cli() ) {
            WP_CLI::success( $msg );
            return;
        }
        self::$lines[] = array( 'success', (string) $msg );
    }

    public static function error( $msg, $exit = true ) {
        if ( self::cli() ) {
            WP_CLI::error( $msg, $exit );
            return;
        }
        self::$lines[] = array( 'error', (string) $msg );
        if ( $exit ) {
            throw new NR_Setup_Error( (string) $msg );
        }
    }
}

/** Steps in the order they must run. */
function nr_setup_steps() {
    return array(
        'images'   => array( 'Import images into the Media Library (WebP, alt text, Custom Logo)', 'import-images.php' ),
        'areas'    => array( 'Move the area pages onto the Area Page template', 'migrate-area-pages.php' ),
        'services' => array( 'Move the service pages onto the Service Page template', 'migrate-service-pages.php' ),
        'thankyou' => array( 'Create the /thank-you/ page (noindex)', 'create-thank-you-page.php' ),
        'menu'     => array( 'Rebuild the main menu (Services, Areas, FAQ)', 'rebuild-main-menu.php' ),
    );
}

/** A one-line "done / not done" status for each step. */
function nr_setup_status( $key ) {
    switch ( $key ) {
        case 'images':
            $ids = get_option( 'nr_image_ids' );
            return is_array( $ids ) && $ids ? sprintf( '%d images imported', count( $ids ) ) : '';
        case 'areas':
        case 'services':
            $template = 'areas' === $key ? 'templates/area-page.php' : 'templates/service-page.php';
            $pages    = get_pages( array( 'meta_key' => '_wp_page_template', 'meta_value' => $template, 'post_status' => 'publish,draft,private' ) );
            return $pages ? sprintf( '%d page(s) on this template', count( $pages ) ) : '';
        case 'thankyou':
            $page = get_page_by_path( 'thank-you' );
            return $page ? sprintf( 'exists (#%d)', $page->ID ) : '';
        case 'menu':
            $locations = get_nav_menu_locations();
            $menu      = ! empty( $locations['primary'] ) ? wp_get_nav_menu_object( $locations['primary'] ) : null;
            return $menu ? sprintf( 'Primary Menu: "%s"', $menu->name ) : '';
    }
    return '';
}

/**
 * Run one step. Returns the collected log lines.
 *
 * @param string $key   Step key from nr_setup_steps().
 * @param bool   $force Pass `force` to the page migrations.
 */
function nr_setup_run_step( $key, $force = false ) {
    $steps = nr_setup_steps();
    if ( ! isset( $steps[ $key ] ) ) {
        return array( array( 'error', 'Unknown step.' ) );
    }
    if ( ! defined( 'NR_SETUP_RUNNING' ) ) {
        define( 'NR_SETUP_RUNNING', true );
    }
    if ( function_exists( 'set_time_limit' ) ) {
        @set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- some hosts disable it
    }
    NR_Setup_Log::$lines = array();

    $args = $force ? array( 'force' ) : array(); // read by the scripts, as under `wp eval-file`
    try {
        include get_template_directory() . '/scripts/' . $steps[ $key ][1];
    } catch ( NR_Setup_Error $e ) {
        // Already logged.
    } catch ( Throwable $e ) {
        NR_Setup_Log::$lines[] = array( 'error', $e->getMessage() );
    }
    return NR_Setup_Log::$lines;
}

add_action( 'admin_menu', function () {
    add_theme_page( 'Theme Setup', 'Theme Setup', 'manage_options', 'nr-theme-setup', 'nr_setup_page' );
} );

function nr_setup_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $steps   = nr_setup_steps();
    $results = array();

    if ( isset( $_POST['nr_setup_step'] ) ) {
        check_admin_referer( 'nr_theme_setup' );
        $step  = sanitize_key( wp_unslash( $_POST['nr_setup_step'] ) );
        $force = ! empty( $_POST['nr_setup_force'] );
        $keys  = 'all' === $step ? array_keys( $steps ) : array( $step );
        foreach ( $keys as $key ) {
            if ( isset( $steps[ $key ] ) ) {
                $results[ $key ] = nr_setup_run_step( $key, $force );
            }
        }
    }
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( 'Theme Setup' ); ?></h1>
        <p><?php echo esc_html( 'Run once after deploying the theme, in this order. Each step is safe to run again: work already done is skipped.' ); ?></p>

        <?php foreach ( $results as $key => $lines ) : ?>
            <div class="notice notice-<?php echo esc_attr( in_array( 'error', wp_list_pluck( $lines, 0 ), true ) ? 'error' : 'success' ); ?>">
                <p><strong><?php echo esc_html( $steps[ $key ][0] ); ?></strong></p>
                <pre style="white-space:pre-wrap;margin:0 0 10px;"><?php
                foreach ( $lines as $line ) {
                    echo esc_html( ( 'log' === $line[0] ? '' : strtoupper( $line[0] ) . ': ' ) . $line[1] ) . "\n";
                }
                ?></pre>
            </div>
        <?php endforeach; ?>

        <form method="post">
            <?php wp_nonce_field( 'nr_theme_setup' ); ?>
            <table class="widefat striped" style="max-width:900px">
                <thead><tr><th><?php echo esc_html( 'Step' ); ?></th><th><?php echo esc_html( 'Status' ); ?></th><th></th></tr></thead>
                <tbody>
                <?php $n = 0; foreach ( $steps as $key => $step ) : $n++; ?>
                    <tr>
                        <td><?php echo esc_html( $n . '. ' . $step[0] ); ?></td>
                        <td><?php $s = nr_setup_status( $key ); echo esc_html( '' !== $s ? $s : 'not done' ); ?></td>
                        <td><button type="submit" name="nr_setup_step" value="<?php echo esc_attr( $key ); ?>" class="button"><?php echo esc_html( 'Run' ); ?></button></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <p>
                <label><input type="checkbox" name="nr_setup_force" value="1"> <?php echo esc_html( 'Force: overwrite area/service page fields that were already filled (loses edits made in WP admin)' ); ?></label>
            </p>
            <p><button type="submit" name="nr_setup_step" value="all" class="button button-primary"><?php echo esc_html( 'Run all steps in order' ); ?></button></p>
        </form>
    </div>
    <?php
}
