<?php
/**
 * FAQ list: each question/answer pair as <details><summary><h3>Q</h3></summary>A</details>.
 *
 * Usage:
 *   get_template_part( 'partials/faq', null, array(
 *       'items' => array(
 *           array( 'q' => 'Question?', 'a' => 'Answer.' ),
 *           // Optional per item: 'attrs' => array( 'data-cat' => 'packing' ), 'class' => 'extra-class'
 *       ),
 *   ) );
 *
 * Questions are plain text. Answers may contain simple HTML (links, <p>, <strong>),
 * filtered with wp_kses_post().
 * Styling: .nr-faq rules in style.css. Uses native <details>, so no JS is needed.
 */

$nr_faq_items = ( isset( $args['items'] ) && is_array( $args['items'] ) ) ? $args['items'] : array();
if ( empty( $nr_faq_items ) ) {
    return;
}
// Same items feed the FAQPage JSON-LD (inc/schema.php).
if ( function_exists( 'nr_schema_add_faq' ) ) {
    nr_schema_add_faq( $nr_faq_items );
}
?>
<div class="nr-faq space-y-4 text-left">
    <?php foreach ( $nr_faq_items as $nr_faq ) : ?>
        <?php
        if ( empty( $nr_faq['q'] ) || ! isset( $nr_faq['a'] ) ) {
            continue;
        }
        $nr_faq_attrs = '';
        if ( ! empty( $nr_faq['attrs'] ) && is_array( $nr_faq['attrs'] ) ) {
            foreach ( $nr_faq['attrs'] as $nr_attr_name => $nr_attr_value ) {
                $nr_faq_attrs .= sprintf( ' %s="%s"', esc_attr( sanitize_key( $nr_attr_name ) ), esc_attr( $nr_attr_value ) );
            }
        }
        $nr_faq_class = 'nr-faq-item rounded-2xl border border-zinc-200 bg-white overflow-hidden';
        if ( ! empty( $nr_faq['class'] ) ) {
            $nr_faq_class .= ' ' . $nr_faq['class'];
        }
        $nr_answer = wpautop( $nr_faq['a'] );
        ?>
        <details class="<?php echo esc_attr( $nr_faq_class ); ?>"<?php echo $nr_faq_attrs; // Escaped above. ?>>
            <summary class="nr-faq-summary flex items-center justify-between gap-4 p-6 cursor-pointer">
                <h3 class="font-sans text-xs sm:text-sm font-black text-slate-950 uppercase tracking-wide m-0"><?php echo esc_html( $nr_faq['q'] ); ?></h3>
                <i data-lucide="chevron-down" class="nr-faq-chevron h-4 w-4 text-slate-500 shrink-0" aria-hidden="true"></i>
            </summary>
            <div class="nr-faq-answer px-6 pb-6 pt-4 text-xs sm:text-sm text-slate-600 font-semibold leading-relaxed border-t border-zinc-200 bg-slate-50/60 space-y-3">
                <?php echo wp_kses_post( $nr_answer ); ?>
            </div>
        </details>
    <?php endforeach; ?>
</div>
