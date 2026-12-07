<?php
/**
 * Homepage hero: scroll-linked frame sequence of the Next Removals van.
 *
 * - The wrapper is ~2.5 screens tall; the stage inside is sticky (below the
 *   site header), and scroll progress picks the frame drawn on the canvas
 *   (assets/js/hero-sequence.js, styles in style.css "Hero sequence").
 * - The first frame is a real <img> (preloaded in nr_preload_assets), so the
 *   hero paints immediately and is the LCP element. The canvas takes over once
 *   frames have loaded.
 * - Frames: assets/sequence/van/lg (800px) and /sm (600px, phones). They load
 *   after the page has loaded, never on Save-Data or 2G connections.
 * - The wrapper is a <div>, not a <section>: main.js fades every <section> in
 *   on scroll, which would hide the hero on load.
 */

$nr_seq_uri   = get_template_directory_uri() . '/assets/sequence/van';
$nr_seq_count = 121;
$nr_tel       = nr_tel_url();
?>
<div class="nr-seq" id="home" role="region" aria-label="<?php echo esc_attr( 'Next Removals introduction' ); ?>"
     data-frames="<?php echo esc_attr( $nr_seq_count ); ?>"
     data-path-lg="<?php echo esc_url( $nr_seq_uri . '/lg/frame-NNN.webp' ); ?>"
     data-path-sm="<?php echo esc_url( $nr_seq_uri . '/sm/frame-NNN.webp' ); ?>"
     data-scroll-length="2.5">
    <div class="nr-seq__stage">
        <img class="nr-seq__poster"
             src="<?php echo esc_url( $nr_seq_uri . '/lg/frame-001.webp' ); ?>"
             srcset="<?php echo esc_attr( $nr_seq_uri . '/sm/frame-001.webp 600w, ' . $nr_seq_uri . '/lg/frame-001.webp 800w' ); ?>"
             sizes="100vw" width="800" height="450" fetchpriority="high" decoding="async"
             alt="<?php echo esc_attr( 'Next Removals Luton van parked on a wet Manchester terraced street' ); ?>">
        <canvas class="nr-seq__canvas" aria-hidden="true"></canvas>
        <div class="nr-seq__shade" aria-hidden="true"></div>

        <div class="nr-seq__copy">
            <div class="nr-seq__beat is-active" data-from="0" data-to="0.32">
                <p class="nr-seq__kicker"><?php echo esc_html( 'Fixed price · No booking deposit' ); ?></p>
                <h1 class="nr-seq__title"><?php echo esc_html( 'Removals Company Manchester' ); ?><span class="nr-seq__dot">.</span></h1>
                <p class="nr-seq__text"><?php echo esc_html( 'House removals, man and van and same day moves across Greater Manchester, with one fixed price before we arrive.' ); ?></p>
                <div class="nr-seq__actions">
                    <a href="#get-quote" class="nr-seq__btn nr-seq__btn--primary quote-trigger-btn"><?php echo esc_html( 'Get Free Quote' ); ?></a>
                    <a href="<?php echo esc_url( $nr_tel ); ?>" class="nr-seq__btn nr-seq__btn--ghost"><?php echo esc_html( 'Call Us' ); ?></a>
                </div>
            </div>
            <div class="nr-seq__beat" data-from="0.36" data-to="0.64">
                <p class="nr-seq__kicker"><?php echo esc_html( 'One written price' ); ?></p>
                <h2 class="nr-seq__title"><?php echo esc_html( 'No surprises on the day.' ); ?></h2>
                <p class="nr-seq__text"><?php echo esc_html( 'Crew, van, blankets and wrapping, loading and unloading: all in the quote.' ); ?></p>
            </div>
            <div class="nr-seq__beat" data-from="0.68" data-to="1.01">
                <p class="nr-seq__kicker"><?php echo esc_html( 'Across Greater Manchester' ); ?></p>
                <h2 class="nr-seq__title"><?php echo esc_html( 'Stockport to Salford, Bolton to Altrincham.' ); ?></h2>
                <div class="nr-seq__actions">
                    <a href="#get-quote" class="nr-seq__btn nr-seq__btn--primary quote-trigger-btn"><?php echo esc_html( 'Get My Fixed Price' ); ?></a>
                </div>
            </div>
        </div>

        <div class="nr-seq__progress" aria-hidden="true"><span></span></div>
        <div class="nr-seq__hint" aria-hidden="true"><?php echo esc_html( 'Scroll' ); ?></div>
    </div>
</div>
