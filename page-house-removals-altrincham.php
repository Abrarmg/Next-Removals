<?php
/**
 * Template Name: Removals Altrincham Page
 * The template for displaying the Altrincham removals area page.
 */

get_header(); ?>

<main class="flex-1 w-full">
    <?php
    get_template_part('template-parts/content', 'local-removals', array(
        'area_name' => 'Altrincham',
        'hero_subtitle' => 'Trusted Local Moving Company — Hale, Bowdon & Trafford Specialists',
        'intro_h2' => 'House Removals Altrincham — Trusted Local Moving Company',
        'intro_paragraph_1' => 'Altrincham is one of Greater Manchester\'s most sought-after places to live, and one of our busiest areas for premium house removals. The town has seen exceptionally strong property demand for years, featuring a rich mix of Victorian and Edwardian semis in Timperley and Sale, grand detached family homes in Bowdon and Hale, and modern high-specification apartments in the town centre. We carry out first-class house removals in Altrincham right across the borough every single week.',
        'intro_paragraph_2' => 'We carry out removals across all of Altrincham and the surrounding Trafford area every single week. Whether you\'re moving into a gorgeous period home in Bowdon or a new-build flat near the interchange Metrolink corridor, we plan and configure every job around the specific property access guidelines and local parking arrangements. If you need a fast emergency response today, we can arrange vehicles for same day removals in Altrincham. For smaller residential transfers or transport of single furniture units, we offer our specialized man and van in Altrincham service.',
        'intro_paragraph_3' => 'All of it gets planned and organized properly long before we arrive. Learn more about neighboring municipalities on our areas we cover list.',
        'permit_text' => 'Trafford Council manages dispensations and suspends parking bays in the Altrincham area. Ensure permit applications are requested at least 7 to 10 working days prior to loading day.',
        'permit_url' => 'https://www.trafford.gov.uk/residents/transport-and-streets/parking/dispensations-and-suspensions.aspx',
        'permit_anchor' => 'apply for a parking bay suspension in Altrincham',
        'section2_h2' => 'What Altrincham Moves Look Like',
        'section2_p1' => 'Altrincham spans a wide range of property types, and each brings its own special considerations. The classic residential streets in Timperley and Sale Moor have on-street parking and traditional semi-detached housing — manageable with our highly experienced teams.',
        'section2_p2' => 'Bowdon and Hale are a different scale of job entirely. Featuring larger detached properties, lengthy driveway approaches, high volumes of fine furniture, and premium artwork that requires bespoke packing crates. These are the moves where deep luxury experience and the correct crew sizes really set us apart from standard setups. Town centre and Metrolink apartments are growing fast as professionals find quiet retreats near the city. We coordinate these moves seamlessly, managing all lift reservations and concierge logistics.',
        'neighborhoods' => array(
            "Altrincham town centre", "Hale", "Hale Barns", "Bowdon", 
            "Timperley", "Sale", "Sale Moor", "Broadheath", 
            "Dunham Massey", "Ashley"
        ),
        'why_choose' => array(
            array(
                'title' => 'Fixed Pricing',
                'desc' => 'Clear written quote before we start. No unexpected hourly fees, layout surprises, or hidden extras on moving day.',
                'icon' => 'award'
            ),
            array(
                'title' => 'Fully Insured',
                'desc' => 'Goods in transit and public liability cover on every single Trafford borough and Altrincham relocations. Total peace of mind.',
                'icon' => 'shield-check'
            ),
            array(
                'title' => 'Same Day Available',
                'desc' => 'Relocating at short notice? Call us before midday and our responsive crews will check scheduling to accommodate your request.',
                'icon' => 'clock'
            ),
            array(
                'title' => 'Local Manchester Team',
                'desc' => 'Our own actual local crew, not a third-party broker or franchise network, with deep familiar knowledge of Trafford\'s layout guidelines.',
                'icon' => 'map-pin'
            )
        ),
        'faqs' => array(
            array(
                'q' => 'How much do house removals in Altrincham cost?',
                'a' => 'A one-bedroom flat typically starts from £200 to £380. A three-bedroom house move ranges from £550 to £950. Larger properties in premium areas like Bowdon and Hale are quoted individually based on room requirements. We always give you a completely fixed price upfront before the move.'
            ),
            array(
                'q' => 'Do you cover Hale, Bowdon, and Timperley?',
                'a' => 'Yes. We fully cover Altrincham and the entire surrounding Trafford area including Hale, Hale Barns, Bowdon, Timperley, Sale, Sale Moor, and Broadheath.'
            ),
            array(
                'q' => 'Can you do same day removals in Altrincham?',
                'a' => 'Often, yes. Call us first thing in the morning and we\'ll check layout schedules and truck availability in the Altrincham region. We regularly accommodate last-minute bookings.'
            )
        ),
        'closing_h3' => 'Moving Home in Altrincham?',
        'closing_p' => 'Whether you\'re moving from a town centre terrace or a grand Bowdon family home, we\'ll give you a clear fixed price and a dedicated local team ready to get it done.'
    ));
    ?>
</main>

<?php get_footer(); ?>
