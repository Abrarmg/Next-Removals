<?php
/**
 * Template Name: Removals Stockport Page
 * The template for displaying the Stockport removals area page.
 */

get_header(); ?>

<main class="flex-1 w-full">
    <?php
    get_template_part('template-parts/content', 'local-removals', array(
        'area_name' => 'Stockport',
        'hero_subtitle' => 'Professional Local Moving Company — Bramhall, Marple, Cheadle Specialist',
        'intro_h2' => 'House Removals Stockport — Professional Local Moving Company',
        'intro_paragraph_1' => 'Stockport sits at the southern edge of Greater Manchester with one of the most varied property mixes in the region. From terraced streets around the town centre and the Heatons to larger family homes in Bramhall, Marple, and Cheadle Hulme — every part of the borough comes with its own access guidelines and logistics. We provide outstanding house removals in Stockport right across the borough every single week.',
        'intro_paragraph_2' => 'We carry out house removals across Stockport regularly. We know where the narrow roads are, which streets need early parking suspensions, and how to handle high-value removals in Marple and Bramhall where extra care matters most. If your move is urgent, we can deploy vehicles for same day removals in Stockport. For quick household transfers or single large items, consider booking our reliable man and van in Stockport.',
        'intro_paragraph_3' => 'All of it gets planned and organized properly long before we arrive. Learn more about neighboring municipalities on our areas we cover list.',
        'permit_text' => 'Stockport Council parking suspensions or permits require early processing. We guide you through the local rules and timelines when setting up your booking.',
        'permit_url' => 'https://www.stockport.gov.uk/parking-restrictions/parking-restrictions-and-exemptions',
        'permit_anchor' => 'apply for a parking bay suspension in Stockport',
        'section2_h2' => 'Stockport\'s Property Mix — Why Local Knowledge Matters',
        'section2_p1' => 'Stockport isn\'t one type of move. The traditional terraced housing around Edgeley, Heaton Norris, and the town centre involves tight suburban roads and complex on-street parking that needs smart pre-planning. Cheadle and Cheadle Hulme have a strong mix of semi-detached and detached homes where access is usually straightforward.',
        'section2_p2' => 'Bramhall and Marple sit closer on the picturesque Peak District fringe — highlighting larger, often higher-value properties where bespoke furniture protection and careful handling of premium fittings are especially critical. We plan every single job around the specific property and street layout details before we arrive. No surprise delays, no working things out on the spot.',
        'neighborhoods' => array(
            "Stockport town centre", "Edgeley", "Heaton Norris", "Heaton Moor", 
            "Cheadle", "Cheadle Hulme", "Bramhall", "Hazel Grove", 
            "Marple", "Marple Bridge", "Woodsmoor", "Davenport", 
            "Romiley", "Bredbury"
        ),
        'why_choose' => array(
            array(
                'title' => 'Fixed Pricing',
                'desc' => 'Clear written quote before we start. What we quote is what you pay, no unexpected hourly runaways or hidden fees on moving day.',
                'icon' => 'award'
            ),
            array(
                'title' => 'Fully Insured',
                'desc' => 'Goods in transit and public liability cover on every single Stockport move. Your belongings are completely protected.',
                'icon' => 'shield-check'
            ),
            array(
                'title' => 'Same Day Available',
                'desc' => 'Need to relocate at short notice? Call our team in the morning and we\'ll check layout schedules to secure you a prompt slot.',
                'icon' => 'clock'
            ),
            array(
                'title' => 'Local Manchester Team',
                'desc' => 'Our own experienced crew, not a national broker or subcontractor network, with deep familiar knowledge of Stockport\'s roads.',
                'icon' => 'map-pin'
            )
        ),
        'faqs' => array(
            array(
                'q' => 'How much do house removals in Stockport cost?',
                'a' => 'A one-bedroom flat typically starts from £200 to £380. A three-bedroom house move ranges from £550 to £950. Prices vary depending on distance, floor access, and whether packing is included. We always provide you with a fixed, comprehensive quote upfront before the move.'
            ),
            array(
                'q' => 'Do you cover Bramhall, Marple, and Cheadle?',
                'a' => 'Yes. We cover all of Stockport\'s residential areas including Bramhall, Marple, Cheadle, Cheadle Hulme, Hazel Grove, Edgeley, and everywhere in between.'
            ),
            array(
                'q' => 'Can you do same day removals in Stockport?',
                'a' => 'Often, yes. Call us in the morning and we\'ll check our availability. Same day slots are subject to schedule but we take short-notice bookings regularly across Stockport.'
            )
        ),
        'closing_h3' => 'Moving Home in Stockport?',
        'closing_p' => 'Whether you\'re moving from a traditional town centre terrace or a Marple family home, we\'ll give you a clear fixed price and a helpful team ready to get it done efficiently.'
    ));
    ?>
</main>

<?php get_footer(); ?>
