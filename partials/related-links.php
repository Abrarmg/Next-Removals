<?php
/**
 * Related internal links with descriptive anchors.
 *
 *   get_template_part( 'partials/related-links', null, array( 'type' => 'area' ) );     // on area pages
 *   get_template_part( 'partials/related-links', null, array( 'type' => 'service' ) );  // on service pages
 *
 * Area page    -> its 3 nearby area pages ("house removals in Salford") and the
 *                 3 main services other than house removals ("man and van in Stockport").
 * Service page -> its featured area pages, up to 6 ("packing services in Stockport").
 *
 * Never links a page to itself. Renders nothing if there are no links.
 */

$nr_type    = isset( $args['type'] ) ? $args['type'] : '';
$nr_current = get_queried_object_id();
$nr_groups  = array();   // heading => list of array( url, anchor )

/** Add a link unless it points at the current page or is already listed. */
$nr_push = function ( &$list, $page_id, $anchor ) use ( $nr_current ) {
    if ( ! $page_id || (int) $page_id === (int) $nr_current || 'publish' !== get_post_status( $page_id ) ) {
        return;
    }
    foreach ( $list as $item ) {
        if ( (int) $item[2] === (int) $page_id ) {
            return;
        }
    }
    $list[] = array( get_permalink( $page_id ), $anchor, $page_id );
};

if ( 'area' === $nr_type && function_exists( 'nr_is_area_page' ) && nr_is_area_page( $nr_current ) ) {
    $nr_area = nr_area( 'area_name', $nr_current );

    $nr_nearby = array();
    foreach ( array_slice( (array) nr_area( 'nearby_area_pages', $nr_current ), 0, 3 ) as $nr_pid ) {
        if ( nr_is_area_page( $nr_pid ) && '' !== nr_area( 'area_name', $nr_pid ) ) {
            $nr_push( $nr_nearby, $nr_pid, 'house removals in ' . nr_area( 'area_name', $nr_pid ) );
        }
    }
    if ( $nr_nearby ) {
        $nr_groups[ 'Nearby areas' ] = $nr_nearby;
    }

    // Main services: the first three Service Pages (menu order) other than house removals,
    // which is what this area page itself is about.
    $nr_services = array();
    foreach ( nr_pages_with_template( NR_SERVICE_TEMPLATE ) as $nr_page ) {
        $nr_svc = nr_service_name( $nr_page->ID );
        if ( 0 === strcasecmp( $nr_svc, 'House Removals' ) ) {
            continue;
        }
        $nr_push( $nr_services, $nr_page->ID, strtolower( $nr_svc ) . ' in ' . $nr_area );
        if ( 3 === count( $nr_services ) ) {
            break;
        }
    }
    if ( $nr_services ) {
        $nr_groups[ 'More services in ' . $nr_area ] = $nr_services;
    }
    $nr_heading = 'Moving near ' . $nr_area . '?';
} elseif ( 'service' === $nr_type && function_exists( 'nr_is_service_page' ) && nr_is_service_page( $nr_current ) ) {
    $nr_svc   = nr_service_name( $nr_current );
    $nr_areas = array();
    foreach ( array_slice( (array) nr_service( 'featured_areas', $nr_current ), 0, 6 ) as $nr_pid ) {
        $nr_an = function_exists( 'nr_area' ) ? nr_area( 'area_name', $nr_pid ) : '';
        if ( '' !== $nr_an ) {
            $nr_push( $nr_areas, $nr_pid, strtolower( $nr_svc ) . ' in ' . $nr_an );
        }
    }
    if ( $nr_areas ) {
        $nr_groups[''] = $nr_areas;
    }
    $nr_heading = $nr_svc . ' across Greater Manchester';
}

if ( ! $nr_groups ) {
    return;
}
?>
<section class="nr-related-links">
    <h2 class="text-display text-2xl sm:text-3xl font-black text-slate-950 uppercase tracking-tight m-0 mb-6"><?php echo esc_html( $nr_heading ); ?></h2>
    <div class="space-y-6">
        <?php foreach ( $nr_groups as $nr_group_heading => $nr_links ) : ?>
            <div>
                <?php if ( '' !== $nr_group_heading ) : ?>
                    <h3 class="font-sans text-xs font-black text-slate-500 uppercase tracking-widest m-0 mb-3"><?php echo esc_html( $nr_group_heading ); ?></h3>
                <?php endif; ?>
                <ul class="flex flex-wrap gap-3 nr-plain-list p-0 m-0">
                    <?php foreach ( $nr_links as $nr_link ) : ?>
                        <li>
                            <a href="<?php echo esc_url( $nr_link[0] ); ?>" class="inline-flex items-center gap-2 rounded-full border border-zinc-200 bg-white px-5 py-3 text-xs font-black text-slate-950 hover:border-[#E53935] hover:text-[#E53935] transition-colors">
                                <i data-lucide="map-pin" class="h-3.5 w-3.5 text-[#E53935]" aria-hidden="true"></i>
                                <?php echo esc_html( ucfirst( $nr_link[1] ) ); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</section>
