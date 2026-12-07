<?php
/**
 * "Areas we cover": links to every published area page, found automatically,
 * so a new area page is linked sitewide as soon as it is published.
 *
 * An area page is any page using the Area Page template, or any child page
 * of /service-areas/. The link text is the page's area name (Area Page
 * Content box) or its title.
 *
 *   get_template_part( 'partials/areas-we-cover', null, array( 'variant' => 'pills' ) );   // homepage
 *   get_template_part( 'partials/areas-we-cover', null, array( 'variant' => 'footer' ) );  // footer column
 */

$nr_variant = isset( $args['variant'] ) ? $args['variant'] : 'pills';

$nr_area_pages = function_exists( 'nr_pages_with_template' ) ? nr_pages_with_template( NR_AREA_TEMPLATE ) : array();
$nr_parent     = get_page_by_path( 'service-areas' );
if ( $nr_parent ) {
    $nr_area_pages = array_merge( $nr_area_pages, get_pages( array(
        'parent'      => $nr_parent->ID,
        'post_status' => 'publish',
        'sort_column' => 'menu_order,post_title',
    ) ) );
}

$nr_links = array();   // page ID => label
foreach ( $nr_area_pages as $nr_page ) {
    if ( isset( $nr_links[ $nr_page->ID ] ) ) {
        continue;
    }
    $nr_name = function_exists( 'nr_area' ) ? nr_area( 'area_name', $nr_page->ID ) : '';
    $nr_links[ $nr_page->ID ] = '' !== $nr_name ? $nr_name : get_the_title( $nr_page );
}
if ( ! $nr_links ) {
    return;
}
asort( $nr_links, SORT_NATURAL | SORT_FLAG_CASE );

if ( 'footer' === $nr_variant ) :
    foreach ( $nr_links as $nr_id => $nr_label ) :
        ?>
        <a href="<?php echo esc_url( get_permalink( $nr_id ) ); ?>" class="text-slate-500 hover:text-[#E53935] transition-colors w-fit"><?php echo esc_html( $nr_label . ' Removals' ); ?></a>
        <?php
    endforeach;
    return;
endif;
?>
<ul class="flex flex-wrap justify-center gap-2.5 max-w-3xl mx-auto nr-plain-list p-0 m-0">
    <?php foreach ( $nr_links as $nr_id => $nr_label ) : ?>
        <li>
            <a href="<?php echo esc_url( get_permalink( $nr_id ) ); ?>" class="inline-flex items-center gap-1.5 rounded-full bg-zinc-50 px-4 py-2.5 text-xs font-bold text-slate-700 border border-zinc-200 hover:border-[#E53935] hover:text-white hover:bg-[#E53935] transition-all">
                <i data-lucide="map-pin" class="h-3 w-3 text-[#E53935] shrink-0" aria-hidden="true"></i>
                <span><?php echo esc_html( 'House removals ' . $nr_label ); ?></span>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
