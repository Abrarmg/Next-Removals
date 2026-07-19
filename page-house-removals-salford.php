<?php
/**
 * Template Name: Removals Salford Page
 * The template for displaying the Salford removals area page.
 */

get_header(); ?>

<main class="flex-1 w-full">
    <?php
    get_template_part('template-parts/content', 'local-removals', array(
        'area_name' => 'Salford',
        'hero_subtitle' => 'Trusted Local Moving Company — Premium Salford Quays & Home Removals',
        'intro_h2' => 'House Removals Salford — Trusted Local Moving Company',
        'intro_paragraph_1' => 'Salford is one of our busiest areas. From the premium apartment towers at Salford Quays and MediaCityUK to the gorgeous family homes of Worsley and the terraced streets of Eccles and Swinton, we carry out outstanding house removals in Salford right across the borough every single week.',
        'intro_paragraph_2' => 'We know Salford intimately. The strict loading bay regulations at the Quays. The specific parking permit rules under Salford City Council guidelines. The tight, historic streets in Pendleton and the access challenges in older residential domains. If you are experiencing a last minute booking change, our crew also facilitates emergency same day removals in Salford. For small items or quick loads, you can book our reliable man and van in Salford.',
        'intro_paragraph_3' => 'All of it gets planned and organized properly long before we arrive. To check rules in other boroughs, feel free to explore our list of areas we cover.',
        'permit_text' => 'Salford City Council parking bay suspensions often take slightly longer to process than Manchester\'s. We strongly guide booking your moving date and applying for permits early. We\'ll tell you exactly what you need when you get in touch.',
        'permit_url' => 'https://www.salford.gov.uk/parking-roads-and-travel/parking/apply-for-a-parking-dispensation-or-suspension/',
        'permit_anchor' => 'apply for a parking bay suspension in Salford',
        'section2_h2' => 'Salford Quays and MediaCityUK Specialists',
        'section2_p1' => 'Moving from a Salford Quays apartment is not the same as a standard family house move. Buildings like X1 Media City, Leftbank, and Erie Basin have highly strict loading bay booking requirements, timed lift access windows, and many require certified proof of insurance before confirming your moving slot.',
        'section2_p2' => 'We handle all of that for you. Lift bookings, loading bay reservations, comprehensive insurance documentation — completely sorted before moving day so absolutely nothing causes an unexpected delay on the day.',
        'neighborhoods' => array(
            "Salford Quays", "MediaCityUK", "Eccles", "Worsley", 
            "Boothstown", "Swinton", "Pendlebury", "Irlam", 
            "Cadishead", "Broughton", "Pendleton", "Ordsall", 
            "Walkden", "Little Hulton", "Weaste", "Winton"
        ),
        'why_choose' => array(
            array(
                'title' => 'Fully Insured',
                'desc' => 'Goods in transit and public liability cover on every single job. Complete insurance documents available instantly for high-rises that require them.',
                'icon' => 'shield-check'
            ),
            array(
                'title' => 'Fixed Pricing',
                'desc' => 'Clear written quote before we start. No hidden expenses, hourly rate runaways, or surprise surcharges on the day.',
                'icon' => 'award'
            ),
            array(
                'title' => 'Same Day Available',
                'desc' => 'Emergency slots available across Salford. Call us before midday and our local fleet is highly likely to secure your slot today.',
                'icon' => 'clock'
            ),
            array(
                'title' => 'Local Salford Crew',
                'desc' => 'Not a national platform or subcontractor network. Our actual local teams know Salford\'s direct routes, high-rise lift layouts, and loading restrictions.',
                'icon' => 'map-pin'
            )
        ),
        'faqs' => array(
            array(
                'q' => 'Do you specialise in Salford Quays apartment moves?',
                'a' => 'Yes. Loading bay bookings, lift access restrictions, concierge guidelines, and insurance documentation — we handle all of it as part of your booking.'
            ),
            array(
                'q' => 'How much do removals in Salford cost?',
                'a' => 'A one-bedroom flat typically starts from £200 to £350. A three-bedroom house move ranges from £500 to £900. We always provide you with a fixed, comprehensive quote upfront.'
            ),
            array(
                'q' => 'Do you offer same day removals in Salford?',
                'a' => 'Yes, frequently. Call us in the morning and we\'ll check layout schedules and truck availability across Salford to fit you in.'
            )
        ),
        'closing_h3' => 'Moving Home in Salford?',
        'closing_p' => 'Whether you\'re in a modern Quays apartment or a Worsley family home, get a clear fixed price from a local expert team that knows exactly what your Salford move involves.'
    ));
    ?>
</main>

<?php get_footer(); ?>
