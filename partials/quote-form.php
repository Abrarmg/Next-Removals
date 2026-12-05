<?php
/**
 * The site's single quote form (2 steps). Include it ONCE per page:
 *
 *   get_template_part( 'partials/quote-form', null, array(
 *       'heading_level' => 'h2',          // h2 (default) or h3
 *       'heading'       => 'Get Free Quote',
 *       'intro'         => '...',
 *       'service'       => 'Man and Van',  // preselected service (default: from the page)
 *       'wrap'          => 'section',      // 'section' = full-width band; 'none' = card only
 *   ) );
 *
 * Step 1: move details. Step 2: contact details. Submitted by
 * assets/js/quote-form.js to POST /wp-json/nr/v1/quote (inc/quote.php).
 * A second include on the same page renders nothing.
 */

if ( ! empty( $GLOBALS['nr_quote_form_rendered'] ) ) {
    return;
}
$GLOBALS['nr_quote_form_rendered'] = true;

// The form script loads only on pages that show the form (registered in functions.php).
wp_enqueue_script( 'nr-quote-form' );

// Default service: the service page's own service; area pages default to House Removals.
$nr_default_service = '';
if ( function_exists( 'nr_is_service_page' ) && nr_is_service_page() ) {
    $nr_default_service = nr_service_name( get_queried_object_id() );
} elseif ( function_exists( 'nr_is_area_page' ) && nr_is_area_page() ) {
    $nr_default_service = 'House Removals';
}

$nr_args = wp_parse_args(
    isset( $args ) && is_array( $args ) ? $args : array(),
    array(
        'heading_level' => 'h2',
        'heading'       => 'Get Free Quote',
        'intro'         => 'Two quick steps and we will call you back with a fixed price.',
        'service'       => $nr_default_service,
        'wrap'          => 'section',
    )
);
$nr_h = in_array( $nr_args['heading_level'], array( 'h2', 'h3' ), true ) ? $nr_args['heading_level'] : 'h2';

$nr_label   = 'block text-[10px] font-black text-slate-300 tracking-wider uppercase mb-1';
$nr_control = 'nr-qf-control w-full rounded-xl border border-slate-800 bg-slate-950/40 px-4 py-2.5 text-xs sm:text-sm text-white placeholder-slate-500 focus:outline-none';
$nr_error   = 'nr-qf-error hidden mt-1 text-[11px] font-bold';
$nr_btn     = 'w-full rounded-full bg-[#E53935] hover:bg-[#c62828] transition-all duration-200 py-3.5 text-center text-xs sm:text-sm font-black uppercase tracking-widest text-white shadow-md flex items-center justify-center gap-2 cursor-pointer';

/** One labelled field wrapper with its inline error slot. $control_html is built by the helpers below (escaped). */
$nr_field = function ( $id, $label, $control_html ) use ( $nr_label, $nr_error ) {
    ?>
    <div class="nr-qf-field" data-field="<?php echo esc_attr( $id ); ?>">
        <label for="nr-qf-<?php echo esc_attr( $id ); ?>" class="<?php echo esc_attr( $nr_label ); ?>"><?php echo esc_html( $label ); ?></label>
        <?php echo $control_html; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in $nr_input / $nr_select ?>
        <p id="nr-qf-<?php echo esc_attr( $id ); ?>-error" class="<?php echo esc_attr( $nr_error ); ?>" role="alert"></p>
    </div>
    <?php
};
/** <input>. $attrs is a fixed string from this file, never user input. */
$nr_input = function ( $id, $type, $attrs = '' ) use ( $nr_control ) {
    return sprintf(
        '<input id="nr-qf-%1$s" name="%1$s" type="%2$s" class="%3$s" aria-describedby="nr-qf-%1$s-error" %4$s>',
        esc_attr( $id ), esc_attr( $type ), esc_attr( $nr_control ), $attrs
    );
};
$nr_select = function ( $id, $options, $selected, $placeholder ) use ( $nr_control ) {
    $html = sprintf( '<select id="nr-qf-%1$s" name="%1$s" class="%2$s" aria-describedby="nr-qf-%1$s-error" required>', esc_attr( $id ), esc_attr( $nr_control ) );
    $html .= '<option value="">' . esc_html( $placeholder ) . '</option>';
    foreach ( $options as $option ) {
        $html .= sprintf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $option ), selected( $option, $selected, false ), esc_html( $option ) );
    }
    return $html . '</select>';
};

if ( 'section' === $nr_args['wrap'] ) : ?>
<section class="py-16 bg-zinc-50 border-t border-zinc-200" aria-label="<?php echo esc_attr( 'Quote request' ); ?>">
    <div class="mx-auto max-w-xl px-4 sm:px-6">
<?php endif; ?>

<div id="get-quote" class="relative rounded-2xl border border-slate-800 bg-slate-950 p-8 md:p-10 shadow-2xl overflow-hidden scroll-mt-32">
    <div class="space-y-1 mb-4">
        <<?php echo esc_html( $nr_h ); ?> class="font-sans text-xl font-black text-white uppercase tracking-tight flex items-center gap-2 m-0">
            <i data-lucide="truck" class="h-5 w-5 text-[#E53935] shrink-0" aria-hidden="true"></i>
            <?php echo esc_html( $nr_args['heading'] ); ?>
        </<?php echo esc_html( $nr_h ); ?>>
        <p class="text-[11px] text-slate-400 font-bold leading-relaxed"><?php echo esc_html( $nr_args['intro'] ); ?></p>
    </div>

    <!-- Progress -->
    <div class="flex items-center gap-3 my-5" aria-hidden="true">
        <span class="nr-qf-dot nr-qf-dot-1 h-2 flex-1 rounded-full bg-[#E53935]"></span>
        <span class="nr-qf-dot nr-qf-dot-2 h-2 flex-1 rounded-full bg-slate-800"></span>
    </div>

    <form id="quote-form" class="nr-quote-form" novalidate
          data-endpoint="<?php echo esc_url( rest_url( 'nr/v1/quote' ) ); ?>"
          data-nonce-endpoint="<?php echo esc_url( rest_url( 'nr/v1/quote-nonce' ) ); ?>"
          data-thank-you="<?php echo esc_url( home_url( '/thank-you/' ) ); ?>"
          data-phone="<?php echo esc_attr( nr_setting( 'phone_display' ) ); ?>">

        <!-- Honeypot: hidden from people, filled in by bots -->
        <div class="nr-qf-hp" aria-hidden="true">
            <label for="nr-qf-hp">Company website</label>
            <input id="nr-qf-hp" type="text" name="<?php echo esc_attr( NR_QUOTE_HONEYPOT ); ?>" tabindex="-1" autocomplete="off">
        </div>

        <!-- Step 1: the move -->
        <fieldset class="nr-qf-step space-y-4 m-0 p-0" data-step="1">
            <legend class="text-[10px] font-black text-[#E53935] uppercase tracking-widest mb-3">Step 1 of 2 · Your move</legend>
            <div class="grid grid-cols-2 gap-4">
                <?php
                $nr_field( 'from_postcode', 'Moving from (postcode)', $nr_input( 'from_postcode', 'text', 'autocomplete="postal-code" placeholder="M1 1AD" required' ) );
                $nr_field( 'to_postcode', 'Moving to (postcode)', $nr_input( 'to_postcode', 'text', 'placeholder="SK4 3AQ" required' ) );
                ?>
            </div>
            <div class="nr-qf-field" data-field="move_date">
                <label for="nr-qf-move_date" class="<?php echo esc_attr( $nr_label ); ?>">Move date</label>
                <?php echo $nr_input( 'move_date', 'date', 'min="' . esc_attr( wp_date( 'Y-m-d' ) ) . '"' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in $nr_input ?>
                <label class="mt-2 inline-flex items-center gap-2 text-[11px] font-bold text-slate-300 cursor-pointer">
                    <input id="nr-qf-date_flexible" type="checkbox" name="date_flexible" value="1">
                    My date is flexible
                </label>
                <p id="nr-qf-move_date-error" class="<?php echo esc_attr( $nr_error ); ?>" role="alert"></p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <?php
                $nr_field( 'property_size', 'Property size', $nr_select( 'property_size', nr_quote_property_sizes(), '', 'Choose…' ) );
                $nr_field( 'service', 'Service', $nr_select( 'service', nr_quote_services(), $nr_args['service'], 'Choose…' ) );
                ?>
            </div>
            <button type="button" class="nr-qf-next <?php echo esc_attr( $nr_btn ); ?> mt-6">
                Next: your details <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
            </button>
        </fieldset>

        <!-- Step 2: contact details -->
        <fieldset class="nr-qf-step space-y-4 m-0 p-0 hidden" data-step="2">
            <legend class="text-[10px] font-black text-[#E53935] uppercase tracking-widest mb-3">Step 2 of 2 · Your details</legend>
            <?php
            $nr_field( 'name', 'Your name', $nr_input( 'name', 'text', 'autocomplete="name" placeholder="e.g. Sarah Taylor" required' ) );
            $nr_field( 'phone', 'Phone (UK)', $nr_input( 'phone', 'tel', 'autocomplete="tel" inputmode="tel" placeholder="07700 900123" required' ) );
            $nr_field( 'email', 'Email', $nr_input( 'email', 'email', 'autocomplete="email" placeholder="you@example.co.uk" required' ) );
            ?>
            <div class="nr-qf-field" data-field="preferred_contact">
                <p class="<?php echo esc_attr( $nr_label ); ?>" id="nr-qf-preferred_contact-label">Preferred contact</p>
                <div class="grid grid-cols-3 gap-2" role="radiogroup" aria-labelledby="nr-qf-preferred_contact-label" aria-describedby="nr-qf-preferred_contact-error">
                    <?php foreach ( nr_quote_contact_methods() as $nr_i => $nr_method ) : ?>
                        <label class="nr-qf-choice flex items-center justify-center gap-2 rounded-xl border border-slate-800 px-3 py-2.5 text-xs font-black text-slate-200 cursor-pointer">
                            <input type="radio" name="preferred_contact" value="<?php echo esc_attr( $nr_method ); ?>" <?php checked( 0, $nr_i ); ?>>
                            <?php echo esc_html( $nr_method ); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <p id="nr-qf-preferred_contact-error" class="<?php echo esc_attr( $nr_error ); ?>" role="alert"></p>
            </div>
            <div class="nr-qf-field" data-field="notes">
                <label for="nr-qf-notes" class="<?php echo esc_attr( $nr_label ); ?>">Anything we should know? <span class="text-slate-500">(optional)</span></label>
                <textarea id="nr-qf-notes" name="notes" rows="3" maxlength="2000" class="<?php echo esc_attr( $nr_control ); ?>" placeholder="<?php echo esc_attr( 'Stairs, parking, large or fragile items…' ); ?>" aria-describedby="nr-qf-notes-error"></textarea>
                <p id="nr-qf-notes-error" class="<?php echo esc_attr( $nr_error ); ?>" role="alert"></p>
            </div>

            <p class="nr-qf-form-error hidden rounded-xl px-4 py-3 text-xs font-bold text-white" role="alert"></p>

            <div class="flex gap-3 mt-6">
                <button type="button" class="nr-qf-back rounded-full border border-slate-700 px-5 py-3.5 text-xs font-black uppercase tracking-widest text-slate-300 hover:text-white cursor-pointer">Back</button>
                <button type="submit" class="nr-qf-submit flex-1 <?php echo esc_attr( $nr_btn ); ?>">
                    <span class="nr-qf-label">Get My Fixed Price</span>
                </button>
            </div>
        </fieldset>
    </form>

    <p class="mt-4 text-center text-[10px] text-slate-400 font-bold tracking-tight">
        🔒 We only use your details to quote for your move. No spam.
    </p>
</div>

<?php if ( 'section' === $nr_args['wrap'] ) : ?>
    </div>
</section>
<?php endif; ?>
