<?php
/**
 * Template Name: Removals Bolton Page
 * The template for displaying the Bolton removals area page.
 */

get_header(); ?>

<main class="flex-1 w-full">
    <?php
    get_template_part('template-parts/content', 'local-removals', array(
        'area_name' => 'Bolton',
        'hero_subtitle' => 'Professional Local Moving Company — Horwich, Westhoughton & Lostock Specialists',
        'intro_h2' => 'House Removals Bolton — Professional Local Moving Company',
        'intro_paragraph_1' => 'Bolton is one of Greater Manchester\'s largest towns and one of our regular areas for professional house removals. The borough covers a wide variety of property types — from the traditional terraced housing around the town centre and Farnworth to the spacious, high-value family homes in Horwich, Lostock, and Heaton. We carry out dependable house removals in Bolton right across the borough every single week.',
        'intro_paragraph_2' => 'We carry out removals across all of Bolton and its surrounding areas every single week. We plan and execute every job around the specific property layout, street access guidelines, and your exact timeline — so that your moving day runs as smoothly and stress-free as possible. If you need a rapid booking today, our dispatch teams handle emergency same day removals in Bolton. For small flat transitions or quick room transfers, check out our dedicated man and van in Bolton.',
        'intro_paragraph_3' => 'All of it gets planned and organized properly long before we arrive. Learn more about neighboring municipalities on our areas we cover list.',
        'permit_text' => 'Bolton Council permits dispensations and suspensions on selective residential roads. Check local parking controls before your moving date.',
        'permit_url' => 'https://www.bolton.gov.uk/parking/parking-dispensation',
        'permit_anchor' => 'apply for a parking bay suspension in Bolton',
        'section2_h2' => 'Bolton\'s Property Mix — What to Expect',
        'section2_p1' => 'Bolton has a broad range of housing stock and each residential area presents its own distinct character. The town centre and inner districts like Farnworth, Kearsley, and Halliwell are predominantly traditional terraced housing configurations with tight suburban roads and on-street parking layouts. Accurate access planning matters extensively here — positioning our transit vans optimally saves massive carrying time on a narrow street.',
        'section2_p2' => 'At the other end of the spectrum, Horwich, Lostock, and Heaton sit as Bolton\'s highly desirable suburban hubs. These locations highlight magnificent detached and semi-detached homes that often encompass massive quantities of furniture, delicate outdoor setups, and premium decorative items requiring cautious loading. Over in Westhoughton and Atherton, we handle a gorgeous balance of modern family semi-detached estates designed with clear access ways and generous turning circles.',
        'neighborhoods' => array(
            "Bolton town centre", "Horwich", "Farnworth", "Westhoughton", 
            "Heaton", "Lostock", "Kearsley", "Little Lever", 
            "Atherton", "Leigh", "Halliwell", "Sharples", 
            "Breightmet", "Harwood"
        ),
        'why_choose' => array(
            array(
                'title' => 'Fixed Pricing',
                'desc' => 'Written quote before we start. No hidden extras or surprise surcharges added on your moving day.',
                'icon' => 'award'
            ),
            array(
                'title' => 'Fully Insured',
                'desc' => 'Goods in transit and public liability cover on every single Bolton removal. Your belongings are completely protected.',
                'icon' => 'shield-check'
            ),
            array(
                'title' => 'Same Day Available',
                'desc' => 'Need to relocate at short notice? Call us before midday and we\'ll check layout schedules to secure a prompt slot.',
                'icon' => 'clock'
            ),
            array(
                'title' => 'Local Manchester Team',
                'desc' => 'Our own experienced crew, not a national broker or subcontractor network, with real knowledge of Bolton\'s roads and access points.',
                'icon' => 'map-pin'
            )
        ),
        'faqs' => array(
            array(
                'q' => 'How much do house removals in Bolton cost?',
                'a' => 'A one-bedroom flat typically starts from £200 to £350. A three-bedroom house move ranges from £500 to £900. Larger homes in Horwich or Heaton are quoted individually. We always provide you with a fixed, comprehensive quote upfront before the move.'
            ),
            array(
                'q' => 'Do you cover Horwich, Farnworth, and Westhoughton?',
                'a' => 'Yes. We cover all of the Bolton borough including Horwich, Farnworth, Westhoughton, Heaton, Lostock, Kearsley, Atherton, and everywhere in between.'
            ),
            array(
                'q' => 'Can you do same day removals in Bolton?',
                'a' => 'Often, yes. Call us in the morning and we\'ll check availability. Same day slots are subject to schedule but we take short-notice bookings regularly across Bolton and Greater Manchester.'
            )
        ),
        'closing_h3' => 'Moving Home in Bolton?',
        'closing_p' => 'Whether you\'re moving from a compact town centre terrace or a premium Horwich family residency, get a clear fixed price quote from a local team that knows Bolton inside out.'
    ));
    ?>
</main>

<?php get_footer(); ?>
