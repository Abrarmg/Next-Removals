<?php
/**
 * Template Name: Removals Oldham Page
 * The template for displaying the Oldham removals area page.
 */

get_header(); ?>

<main class="flex-1 w-full">
    <?php
    get_template_part('template-parts/content', 'local-removals', array(
        'area_name' => 'Oldham',
        'hero_subtitle' => 'Professional Local Moving Company — Chadderton, Royton & Saddleworth Specialist',
        'intro_h2' => 'House Removals Oldham — Professional Local Moving Company',
        'intro_paragraph_1' => 'Oldham sits on the eastern edge of Greater Manchester, close to the beautiful Pennine fringe, and it\'s one of our regular areas for professional house removals. The borough boasts a wide mix of property types — from urban terraced housing in the town centre and Royton to modern suburban semis in Chadderton and Shaw, and the distinctive stone cottages and village properties out towards Saddleworth. We carry out dependable house removals in Oldham right across the borough every single week.',
        'intro_paragraph_2' => 'We carry out removals right across Oldham and its surrounding areas every single week. Every job is planned carefully around the specific property layout and street access requirements before we arrive — so absolutely nothing gets left to work out on the day. If you need short notice dispatch, call us to secure same day removals in Oldham. For small flats or quick single item deliveries, consider using our reliable man and van in Oldham.',
        'intro_paragraph_3' => 'All of it gets planned and organized properly long before we arrive. Learn more about neighboring municipalities on our areas we cover list.',
        'permit_text' => 'Oldham Council coordinates parking suspensions for removals vehicles. Applying at least 5 working days in advance is highly recommended.',
        'permit_url' => 'https://www.oldham.gov.uk/info/200350/parking/2280/dispensations_suspensions_and_exemptions',
        'permit_anchor' => 'apply for a parking bay suspension in Oldham',
        'section2_h2' => 'Oldham\'s Property Mix — Why It Matters',
        'section2_p1' => 'Oldham has one of the highest proportions of terraced housing in Greater Manchester — around 38% of the borough\'s homes are terraces, with semi-detached making up another 36%. That means tight suburban streets, on-street parking, and access layouts that need proper, experienced planning on most jobs.',
        'section2_p2' => 'Chadderton represents a massive suburban footprint with a wide range of property layouts, from pre-war semi-detached houses to newer residential estates. Shaw and Royton to the north have predominantly semi-detached and traditional terraced housing with good road accessibility guidelines. Failsworth and Hollinwood sit directly on the Oldham-Manchester border—vibrant commuter lanes that see constant moving traffic on both sides. The Saddleworth villages — Uppermill, Delph, Dobcross, Diggle, and Greenfield — are a distinct kind of relocation task altogether. While the area is incredibly scenic, the narrow lanes, steep hills, and awkward stone cottage driveway access require precision, the absolute right size vehicle, and a team that knows these routes intimately. We cover the entire Saddleworth district regularly with outstanding results.',
        'neighborhoods' => array(
            "Oldham town centre", "Chadderton", "Royton", "Shaw", 
            "Lees", "Failsworth", "Hollinwood", "Saddleworth", 
            "Uppermill", "Delph", "Greenfield", "Springhead", 
            "Grotton"
        ),
        'why_choose' => array(
            array(
                'title' => 'Fixed Pricing',
                'desc' => 'Clear written quote before we start. What we quote is what you pay, no surprises or extra fees on your moving day.',
                'icon' => 'award'
            ),
            array(
                'title' => 'Fully Insured',
                'desc' => 'Goods in transit and public liability cover on every Oldham removal. Rest assured your belongings are fully secure.',
                'icon' => 'shield-check'
            ),
            array(
                'title' => 'Same Day Available',
                'desc' => 'Need to move at short notice? Call us before midday and our local team will check immediate availability.',
                'icon' => 'clock'
            ),
            array(
                'title' => 'Local Manchester Team',
                'desc' => 'Our own dedicated crew with real, expert knowledge of Oldham\'s streets, roads, and key route configurations.',
                'icon' => 'map-pin'
            )
        ),
        'faqs' => array(
            array(
                'q' => 'How much do house removals in Oldham cost?',
                'a' => 'A one-bedroom flat typically starts from £200 to £350. A three-bedroom house move ranges from £500 to £900. Prices vary depending on access, distance, and whether packing services are included. We always provide you with a fixed, comprehensive quote upfront before the move.'
            ),
            array(
                'q' => 'Do you cover Chadderton, Shaw, and Saddleworth?',
                'a' => 'Yes. We cover all of the Oldham borough including Chadderton, Royton, Shaw, Lees, Failsworth, Hollinwood, and the spectacular Saddleworth villages.'
            ),
            array(
                'q' => 'Can you do same day removals in Oldham?',
                'a' => 'Often, yes. Call us in the morning and we\'ll check our availability. We take short-notice bookings regularly across Oldham and Greater Manchester.'
            )
        ),
        'closing_h3' => 'Moving Home in Oldham?',
        'closing_p' => 'Town centre terrace or Saddleworth village cottage — get a clear fixed price quote from a friendly, local team that knows exactly what your Oldham move involves.'
    ));
    ?>
</main>

<?php get_footer(); ?>
