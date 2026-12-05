<?php
/**
 * Move the 5 existing area pages onto the "Area Page" template.
 *
 * For each page (found by its existing slug, which is NOT changed):
 *   - copies its current content into the Area Page fields (_nr_area meta)
 *   - assigns templates/area-page.php
 *   - sets the featured image (intro photo) if the page has none
 *
 * Pages whose fields are already filled are skipped, so edits made in WP admin
 * are never overwritten. Add the argument `force` to overwrite anyway.
 *
 * Usage (from the WordPress root, after deploying the theme and running
 * scripts/import-images.php):
 *   wp eval-file wp-content/themes/next-removals/scripts/migrate-area-pages.php
 *   wp eval-file wp-content/themes/next-removals/scripts/migrate-area-pages.php force
 */

// Lives inside the web-accessible theme: only run under WP-CLI or from
// Appearance > Theme Setup (inc/setup.php), never by visiting the file.
if ( ! ( defined( 'WP_CLI' ) && WP_CLI ) && ! defined( 'NR_SETUP_RUNNING' ) ) {
    if ( ! headers_sent() ) {
        http_response_code( 404 );
    }
    exit;
}

// WP-CLI reserves --flags for itself, so this is a plain positional argument.
$nr_force = ! empty( $args ) && in_array( 'force', $args, true );

/** Content taken from the former page-house-removals-{town}.php files. */
$nr_area_pages = array (
  'house-removals-stockport' => 
  array (
    'fields' => 
    array (
      'area_name' => 'Stockport',
      'h1' => 'House Removals Stockport',
      'intro' => '<p><strong>Professional Local Moving Company — Bramhall, Marple, Cheadle Specialist</strong></p>
<h2>Professional Local Moving Company in Stockport</h2>
<p>Stockport sits at the southern edge of Greater Manchester with one of the most varied property mixes in the region. From terraced streets around the town centre and the Heatons to larger family homes in Bramhall, Marple, and Cheadle Hulme — every part of the borough comes with its own access guidelines and logistics. We provide outstanding house removals in Stockport right across the borough every single week.</p>
<p>We carry out house removals across Stockport regularly. We know where the narrow roads are, which streets need early parking suspensions, and how to handle high-value removals in Marple and Bramhall where extra care matters most. If your move is urgent, we can deploy vehicles for <a href="/same-day-removals-manchester/">same day removals in Stockport</a>. For quick household transfers or single large items, consider booking our reliable <a href="/man-and-van-manchester/">man and van in Stockport</a>.</p>
<p>All of it gets planned and organized properly long before we arrive. See all the <a href="/service-areas/">removal areas we cover across Greater Manchester</a>.</p>
<p>Whether you\'re moving from a traditional town centre terrace or a Marple family home, we\'ll give you a clear fixed price and a helpful team ready to get it done efficiently.</p>',
      'neighbourhoods' => 
      array (
        0 => 
        array (
          'name' => 'Stockport town centre',
          'postcode' => '',
        ),
        1 => 
        array (
          'name' => 'Edgeley',
          'postcode' => '',
        ),
        2 => 
        array (
          'name' => 'Heaton Norris',
          'postcode' => '',
        ),
        3 => 
        array (
          'name' => 'Heaton Moor',
          'postcode' => '',
        ),
        4 => 
        array (
          'name' => 'Cheadle',
          'postcode' => '',
        ),
        5 => 
        array (
          'name' => 'Cheadle Hulme',
          'postcode' => '',
        ),
        6 => 
        array (
          'name' => 'Bramhall',
          'postcode' => '',
        ),
        7 => 
        array (
          'name' => 'Hazel Grove',
          'postcode' => '',
        ),
        8 => 
        array (
          'name' => 'Marple',
          'postcode' => '',
        ),
        9 => 
        array (
          'name' => 'Marple Bridge',
          'postcode' => '',
        ),
        10 => 
        array (
          'name' => 'Woodsmoor',
          'postcode' => '',
        ),
        11 => 
        array (
          'name' => 'Davenport',
          'postcode' => '',
        ),
        12 => 
        array (
          'name' => 'Romiley',
          'postcode' => '',
        ),
        13 => 
        array (
          'name' => 'Bredbury',
          'postcode' => '',
        ),
      ),
      'housing_notes' => 'Stockport isn\'t one type of move. The traditional terraced housing around Edgeley, Heaton Norris, and the town centre involves tight suburban roads and complex on-street parking that needs smart pre-planning. Cheadle and Cheadle Hulme have a strong mix of semi-detached and detached homes where access is usually straightforward.

Bramhall and Marple sit closer on the picturesque Peak District fringe — highlighting larger, often higher-value properties where bespoke furniture protection and careful handling of premium fittings are especially critical. We plan every single job around the specific property and street layout details before we arrive. No surprise delays, no working things out on the spot.',
      'parking_info' => 'Stockport Council parking suspensions or permits require early processing. We guide you through the local rules and timelines when setting up your booking.',
      'council_url' => 'https://www.stockport.gov.uk/parking-restrictions/parking-restrictions-and-exemptions',
      'price_rows' => 
      array (
        0 => 
        array (
          'size' => '1-bedroom flat',
          'from' => 200,
          'to' => 380,
        ),
        1 => 
        array (
          'size' => '3-bedroom house',
          'from' => 550,
          'to' => 950,
        ),
      ),
      'case_study' => 
      array (
        'title' => '',
        'text' => '',
        'image_ids' => '',
      ),
      'area_reviews' => 
      array (
      ),
      'faqs' => 
      array (
        0 => 
        array (
          'q' => 'How much do house removals in Stockport cost?',
          'a' => 'A one-bedroom flat typically starts from £200 to £380. A three-bedroom house move ranges from £550 to £950. Prices vary depending on distance, floor access, and whether packing is included. We always provide you with a fixed, comprehensive quote upfront before the move.',
        ),
        1 => 
        array (
          'q' => 'Do you cover Bramhall, Marple, and Cheadle?',
          'a' => 'Yes. We cover all of Stockport\'s residential areas including Bramhall, Marple, Cheadle, Cheadle Hulme, Hazel Grove, Edgeley, and everywhere in between.',
        ),
        2 => 
        array (
          'q' => 'Can you do same day removals in Stockport?',
          'a' => 'Often, yes. Call us in the morning and we\'ll check our availability. Same day slots are subject to schedule but we take short-notice bookings regularly across Stockport.',
        ),
      ),
      'map_embed' => '',
    ),
    'nearby_slugs' => array ( 'house-removals-altrincham', 'house-removals-oldham', 'house-removals-salford' ),
  ),
  'house-removals-salford' => 
  array (
    'fields' => 
    array (
      'area_name' => 'Salford',
      'h1' => 'House Removals Salford',
      'intro' => '<p><strong>Trusted Local Moving Company — Premium Salford Quays &amp; Home Removals</strong></p>
<h2>Trusted Local Moving Company in Salford</h2>
<p>Salford is one of our busiest areas. From the premium apartment towers at Salford Quays and MediaCityUK to the gorgeous family homes of Worsley and the terraced streets of Eccles and Swinton, we carry out outstanding house removals in Salford right across the borough every single week.</p>
<p>We know Salford intimately. The strict loading bay regulations at the Quays. The specific parking permit rules under Salford City Council guidelines. The tight, historic streets in Pendleton and the access challenges in older residential domains. If you are experiencing a last minute booking change, our crew also facilitates emergency <a href="/same-day-removals-manchester/">same day removals in Salford</a>. For small items or quick loads, you can book our reliable <a href="/man-and-van-manchester/">man and van in Salford</a>.</p>
<p>All of it gets planned and organized properly long before we arrive. To check rules in other boroughs, see all the <a href="/service-areas/">removal areas we cover across Greater Manchester</a>.</p>
<p>Whether you\'re in a modern Quays apartment or a Worsley family home, get a clear fixed price from a local expert team that knows exactly what your Salford move involves.</p>',
      'neighbourhoods' => 
      array (
        0 => 
        array (
          'name' => 'Salford Quays',
          'postcode' => '',
        ),
        1 => 
        array (
          'name' => 'MediaCityUK',
          'postcode' => '',
        ),
        2 => 
        array (
          'name' => 'Eccles',
          'postcode' => '',
        ),
        3 => 
        array (
          'name' => 'Worsley',
          'postcode' => '',
        ),
        4 => 
        array (
          'name' => 'Boothstown',
          'postcode' => '',
        ),
        5 => 
        array (
          'name' => 'Swinton',
          'postcode' => '',
        ),
        6 => 
        array (
          'name' => 'Pendlebury',
          'postcode' => '',
        ),
        7 => 
        array (
          'name' => 'Irlam',
          'postcode' => '',
        ),
        8 => 
        array (
          'name' => 'Cadishead',
          'postcode' => '',
        ),
        9 => 
        array (
          'name' => 'Broughton',
          'postcode' => '',
        ),
        10 => 
        array (
          'name' => 'Pendleton',
          'postcode' => '',
        ),
        11 => 
        array (
          'name' => 'Ordsall',
          'postcode' => '',
        ),
        12 => 
        array (
          'name' => 'Walkden',
          'postcode' => '',
        ),
        13 => 
        array (
          'name' => 'Little Hulton',
          'postcode' => '',
        ),
        14 => 
        array (
          'name' => 'Weaste',
          'postcode' => '',
        ),
        15 => 
        array (
          'name' => 'Winton',
          'postcode' => '',
        ),
      ),
      'housing_notes' => 'Moving from a Salford Quays apartment is not the same as a standard family house move. Buildings like X1 Media City, Leftbank, and Erie Basin have highly strict loading bay booking requirements, timed lift access windows, and many require certified proof of insurance before confirming your moving slot.

We handle all of that for you. Lift bookings, loading bay reservations, comprehensive insurance documentation — completely sorted before moving day so absolutely nothing causes an unexpected delay on the day.',
      'parking_info' => 'Salford City Council parking bay suspensions often take slightly longer to process than Manchester\'s. We strongly guide booking your moving date and applying for permits early. We\'ll tell you exactly what you need when you get in touch.',
      'council_url' => 'https://www.salford.gov.uk/parking-roads-and-travel/parking/apply-for-a-parking-dispensation-or-suspension/',
      'price_rows' => 
      array (
        0 => 
        array (
          'size' => '1-bedroom flat',
          'from' => 200,
          'to' => 350,
        ),
        1 => 
        array (
          'size' => '3-bedroom house',
          'from' => 500,
          'to' => 900,
        ),
      ),
      'case_study' => 
      array (
        'title' => '',
        'text' => '',
        'image_ids' => '',
      ),
      'area_reviews' => 
      array (
      ),
      'faqs' => 
      array (
        0 => 
        array (
          'q' => 'Do you specialise in Salford Quays apartment moves?',
          'a' => 'Yes. Loading bay bookings, lift access restrictions, concierge guidelines, and insurance documentation — we handle all of it as part of your booking.',
        ),
        1 => 
        array (
          'q' => 'How much do removals in Salford cost?',
          'a' => 'A one-bedroom flat typically starts from £200 to £350. A three-bedroom house move ranges from £500 to £900. We always provide you with a fixed, comprehensive quote upfront.',
        ),
        2 => 
        array (
          'q' => 'Do you offer same day removals in Salford?',
          'a' => 'Yes, frequently. Call us in the morning and we\'ll check layout schedules and truck availability across Salford to fit you in.',
        ),
      ),
      'map_embed' => '',
    ),
    'nearby_slugs' => array ( 'house-removals-bolton', 'house-removals-altrincham', 'house-removals-stockport' ),
  ),
  'house-removals-bolton' => 
  array (
    'fields' => 
    array (
      'area_name' => 'Bolton',
      'h1' => 'House Removals Bolton',
      'intro' => '<p><strong>Professional Local Moving Company — Horwich, Westhoughton &amp; Lostock Specialists</strong></p>
<h2>Professional Local Moving Company in Bolton</h2>
<p>Bolton is one of Greater Manchester\'s largest towns and one of our regular areas for professional house removals. The borough covers a wide variety of property types — from the traditional terraced housing around the town centre and Farnworth to the spacious, high-value family homes in Horwich, Lostock, and Heaton. We carry out dependable house removals in Bolton right across the borough every single week.</p>
<p>We carry out removals across all of Bolton and its surrounding areas every single week. We plan and execute every job around the specific property layout, street access guidelines, and your exact timeline — so that your moving day runs as smoothly and stress-free as possible. If you need a rapid booking today, our dispatch teams handle emergency <a href="/same-day-removals-manchester/">same day removals in Bolton</a>. For small flat transitions or quick room transfers, check out our dedicated <a href="/man-and-van-manchester/">man and van in Bolton</a>.</p>
<p>All of it gets planned and organized properly long before we arrive. See all the <a href="/service-areas/">removal areas we cover across Greater Manchester</a>.</p>
<p>Whether you\'re moving from a compact town centre terrace or a premium Horwich family residency, get a clear fixed price quote from a local team that knows Bolton inside out.</p>',
      'neighbourhoods' => 
      array (
        0 => 
        array (
          'name' => 'Bolton town centre',
          'postcode' => '',
        ),
        1 => 
        array (
          'name' => 'Horwich',
          'postcode' => '',
        ),
        2 => 
        array (
          'name' => 'Farnworth',
          'postcode' => '',
        ),
        3 => 
        array (
          'name' => 'Westhoughton',
          'postcode' => '',
        ),
        4 => 
        array (
          'name' => 'Heaton',
          'postcode' => '',
        ),
        5 => 
        array (
          'name' => 'Lostock',
          'postcode' => '',
        ),
        6 => 
        array (
          'name' => 'Kearsley',
          'postcode' => '',
        ),
        7 => 
        array (
          'name' => 'Little Lever',
          'postcode' => '',
        ),
        8 => 
        array (
          'name' => 'Atherton',
          'postcode' => '',
        ),
        9 => 
        array (
          'name' => 'Leigh',
          'postcode' => '',
        ),
        10 => 
        array (
          'name' => 'Halliwell',
          'postcode' => '',
        ),
        11 => 
        array (
          'name' => 'Sharples',
          'postcode' => '',
        ),
        12 => 
        array (
          'name' => 'Breightmet',
          'postcode' => '',
        ),
        13 => 
        array (
          'name' => 'Harwood',
          'postcode' => '',
        ),
      ),
      'housing_notes' => 'Bolton has a broad range of housing stock and each residential area presents its own distinct character. The town centre and inner districts like Farnworth, Kearsley, and Halliwell are predominantly traditional terraced housing configurations with tight suburban roads and on-street parking layouts. Accurate access planning matters extensively here — positioning our transit vans optimally saves massive carrying time on a narrow street.

At the other end of the spectrum, Horwich, Lostock, and Heaton sit as Bolton\'s highly desirable suburban hubs. These locations highlight magnificent detached and semi-detached homes that often encompass massive quantities of furniture, delicate outdoor setups, and premium decorative items requiring cautious loading. Over in Westhoughton and Atherton, we handle a gorgeous balance of modern family semi-detached estates designed with clear access ways and generous turning circles.',
      'parking_info' => 'Bolton Council permits dispensations and suspensions on selective residential roads. Check local parking controls before your moving date.',
      'council_url' => 'https://www.bolton.gov.uk/parking/parking-dispensation',
      'price_rows' => 
      array (
        0 => 
        array (
          'size' => '1-bedroom flat',
          'from' => 200,
          'to' => 350,
        ),
        1 => 
        array (
          'size' => '3-bedroom house',
          'from' => 500,
          'to' => 900,
        ),
      ),
      'case_study' => 
      array (
        'title' => '',
        'text' => '',
        'image_ids' => '',
      ),
      'area_reviews' => 
      array (
      ),
      'faqs' => 
      array (
        0 => 
        array (
          'q' => 'How much do house removals in Bolton cost?',
          'a' => 'A one-bedroom flat typically starts from £200 to £350. A three-bedroom house move ranges from £500 to £900. Larger homes in Horwich or Heaton are quoted individually. We always provide you with a fixed, comprehensive quote upfront before the move.',
        ),
        1 => 
        array (
          'q' => 'Do you cover Horwich, Farnworth, and Westhoughton?',
          'a' => 'Yes. We cover all of the Bolton borough including Horwich, Farnworth, Westhoughton, Heaton, Lostock, Kearsley, Atherton, and everywhere in between.',
        ),
        2 => 
        array (
          'q' => 'Can you do same day removals in Bolton?',
          'a' => 'Often, yes. Call us in the morning and we\'ll check availability. Same day slots are subject to schedule but we take short-notice bookings regularly across Bolton and Greater Manchester.',
        ),
      ),
      'map_embed' => '',
    ),
    'nearby_slugs' => array ( 'house-removals-salford', 'house-removals-oldham', 'house-removals-altrincham' ),
  ),
  'house-removals-altrincham' => 
  array (
    'fields' => 
    array (
      'area_name' => 'Altrincham',
      'h1' => 'House Removals Altrincham',
      'intro' => '<p><strong>Trusted Local Moving Company — Hale, Bowdon &amp; Trafford Specialists</strong></p>
<h2>Trusted Local Moving Company in Altrincham</h2>
<p>Altrincham is one of Greater Manchester\'s most sought-after places to live, and one of our busiest areas for premium house removals. The town has seen exceptionally strong property demand for years, featuring a rich mix of Victorian and Edwardian semis in Timperley and Sale, grand detached family homes in Bowdon and Hale, and modern high-specification apartments in the town centre. We carry out first-class house removals in Altrincham right across the borough every single week.</p>
<p>We carry out removals across all of Altrincham and the surrounding Trafford area every single week. Whether you\'re moving into a gorgeous period home in Bowdon or a new-build flat near the interchange Metrolink corridor, we plan and configure every job around the specific property access guidelines and local parking arrangements. If you need a fast emergency response today, we can arrange vehicles for <a href="/same-day-removals-manchester/">same day removals in Altrincham</a>. For smaller residential transfers or transport of single furniture units, we offer our specialized <a href="/man-and-van-manchester/">man and van in Altrincham</a> service.</p>
<p>All of it gets planned and organized properly long before we arrive. See all the <a href="/service-areas/">removal areas we cover across Greater Manchester</a>.</p>
<p>Whether you\'re moving from a town centre terrace or a grand Bowdon family home, we\'ll give you a clear fixed price and a dedicated local team ready to get it done.</p>',
      'neighbourhoods' => 
      array (
        0 => 
        array (
          'name' => 'Altrincham town centre',
          'postcode' => '',
        ),
        1 => 
        array (
          'name' => 'Hale',
          'postcode' => '',
        ),
        2 => 
        array (
          'name' => 'Hale Barns',
          'postcode' => '',
        ),
        3 => 
        array (
          'name' => 'Bowdon',
          'postcode' => '',
        ),
        4 => 
        array (
          'name' => 'Timperley',
          'postcode' => '',
        ),
        5 => 
        array (
          'name' => 'Sale',
          'postcode' => '',
        ),
        6 => 
        array (
          'name' => 'Sale Moor',
          'postcode' => '',
        ),
        7 => 
        array (
          'name' => 'Broadheath',
          'postcode' => '',
        ),
        8 => 
        array (
          'name' => 'Dunham Massey',
          'postcode' => '',
        ),
        9 => 
        array (
          'name' => 'Ashley',
          'postcode' => '',
        ),
      ),
      'housing_notes' => 'Altrincham spans a wide range of property types, and each brings its own special considerations. The classic residential streets in Timperley and Sale Moor have on-street parking and traditional semi-detached housing — manageable with our highly experienced teams.

Bowdon and Hale are a different scale of job entirely. Featuring larger detached properties, lengthy driveway approaches, high volumes of fine furniture, and premium artwork that requires bespoke packing crates. These are the moves where deep luxury experience and the correct crew sizes really set us apart from standard setups. Town centre and Metrolink apartments are growing fast as professionals find quiet retreats near the city. We coordinate these moves seamlessly, managing all lift reservations and concierge logistics.',
      'parking_info' => 'Trafford Council manages dispensations and suspends parking bays in the Altrincham area. Ensure permit applications are requested at least 7 to 10 working days prior to loading day.',
      'council_url' => 'https://www.trafford.gov.uk/residents/transport-and-streets/parking/dispensations-and-suspensions.aspx',
      'price_rows' => 
      array (
        0 => 
        array (
          'size' => '1-bedroom flat',
          'from' => 200,
          'to' => 380,
        ),
        1 => 
        array (
          'size' => '3-bedroom house',
          'from' => 550,
          'to' => 950,
        ),
      ),
      'case_study' => 
      array (
        'title' => '',
        'text' => '',
        'image_ids' => '',
      ),
      'area_reviews' => 
      array (
      ),
      'faqs' => 
      array (
        0 => 
        array (
          'q' => 'How much do house removals in Altrincham cost?',
          'a' => 'A one-bedroom flat typically starts from £200 to £380. A three-bedroom house move ranges from £550 to £950. Larger properties in premium areas like Bowdon and Hale are quoted individually based on room requirements. We always give you a completely fixed price upfront before the move.',
        ),
        1 => 
        array (
          'q' => 'Do you cover Hale, Bowdon, and Timperley?',
          'a' => 'Yes. We fully cover Altrincham and the entire surrounding Trafford area including Hale, Hale Barns, Bowdon, Timperley, Sale, Sale Moor, and Broadheath.',
        ),
        2 => 
        array (
          'q' => 'Can you do same day removals in Altrincham?',
          'a' => 'Often, yes. Call us first thing in the morning and we\'ll check layout schedules and truck availability in the Altrincham region. We regularly accommodate last-minute bookings.',
        ),
      ),
      'map_embed' => '',
    ),
    'nearby_slugs' => array ( 'house-removals-stockport', 'house-removals-salford', 'house-removals-bolton' ),
  ),
  'house-removals-oldham' => 
  array (
    'fields' => 
    array (
      'area_name' => 'Oldham',
      'h1' => 'House Removals Oldham',
      'intro' => '<p><strong>Professional Local Moving Company — Chadderton, Royton &amp; Saddleworth Specialist</strong></p>
<h2>Professional Local Moving Company in Oldham</h2>
<p>Oldham sits on the eastern edge of Greater Manchester, close to the beautiful Pennine fringe, and it\'s one of our regular areas for professional house removals. The borough boasts a wide mix of property types — from urban terraced housing in the town centre and Royton to modern suburban semis in Chadderton and Shaw, and the distinctive stone cottages and village properties out towards Saddleworth. We carry out dependable house removals in Oldham right across the borough every single week.</p>
<p>We carry out removals right across Oldham and its surrounding areas every single week. Every job is planned carefully around the specific property layout and street access requirements before we arrive — so absolutely nothing gets left to work out on the day. If you need short notice dispatch, call us to secure <a href="/same-day-removals-manchester/">same day removals in Oldham</a>. For small flats or quick single item deliveries, consider using our reliable <a href="/man-and-van-manchester/">man and van in Oldham</a>.</p>
<p>All of it gets planned and organized properly long before we arrive. See all the <a href="/service-areas/">removal areas we cover across Greater Manchester</a>.</p>
<p>Town centre terrace or Saddleworth village cottage — get a clear fixed price quote from a friendly, local team that knows exactly what your Oldham move involves.</p>',
      'neighbourhoods' => 
      array (
        0 => 
        array (
          'name' => 'Oldham town centre',
          'postcode' => '',
        ),
        1 => 
        array (
          'name' => 'Chadderton',
          'postcode' => '',
        ),
        2 => 
        array (
          'name' => 'Royton',
          'postcode' => '',
        ),
        3 => 
        array (
          'name' => 'Shaw',
          'postcode' => '',
        ),
        4 => 
        array (
          'name' => 'Lees',
          'postcode' => '',
        ),
        5 => 
        array (
          'name' => 'Failsworth',
          'postcode' => '',
        ),
        6 => 
        array (
          'name' => 'Hollinwood',
          'postcode' => '',
        ),
        7 => 
        array (
          'name' => 'Saddleworth',
          'postcode' => '',
        ),
        8 => 
        array (
          'name' => 'Uppermill',
          'postcode' => '',
        ),
        9 => 
        array (
          'name' => 'Delph',
          'postcode' => '',
        ),
        10 => 
        array (
          'name' => 'Greenfield',
          'postcode' => '',
        ),
        11 => 
        array (
          'name' => 'Springhead',
          'postcode' => '',
        ),
        12 => 
        array (
          'name' => 'Grotton',
          'postcode' => '',
        ),
      ),
      'housing_notes' => 'Oldham has one of the highest proportions of terraced housing in Greater Manchester — around 38% of the borough\'s homes are terraces, with semi-detached making up another 36%. That means tight suburban streets, on-street parking, and access layouts that need proper, experienced planning on most jobs.

Chadderton represents a massive suburban footprint with a wide range of property layouts, from pre-war semi-detached houses to newer residential estates. Shaw and Royton to the north have predominantly semi-detached and traditional terraced housing with good road accessibility guidelines. Failsworth and Hollinwood sit directly on the Oldham-Manchester border—vibrant commuter lanes that see constant moving traffic on both sides. The Saddleworth villages — Uppermill, Delph, Dobcross, Diggle, and Greenfield — are a distinct kind of relocation task altogether. While the area is incredibly scenic, the narrow lanes, steep hills, and awkward stone cottage driveway access require precision, the absolute right size vehicle, and a team that knows these routes intimately. We cover the entire Saddleworth district regularly with outstanding results.',
      'parking_info' => 'Oldham Council coordinates parking suspensions for removals vehicles. Applying at least 5 working days in advance is highly recommended.',
      'council_url' => 'https://www.oldham.gov.uk/info/200350/parking/2280/dispensations_suspensions_and_exemptions',
      'price_rows' => 
      array (
        0 => 
        array (
          'size' => '1-bedroom flat',
          'from' => 200,
          'to' => 350,
        ),
        1 => 
        array (
          'size' => '3-bedroom house',
          'from' => 500,
          'to' => 900,
        ),
      ),
      'case_study' => 
      array (
        'title' => '',
        'text' => '',
        'image_ids' => '',
      ),
      'area_reviews' => 
      array (
      ),
      'faqs' => 
      array (
        0 => 
        array (
          'q' => 'How much do house removals in Oldham cost?',
          'a' => 'A one-bedroom flat typically starts from £200 to £350. A three-bedroom house move ranges from £500 to £900. Prices vary depending on access, distance, and whether packing services are included. We always provide you with a fixed, comprehensive quote upfront before the move.',
        ),
        1 => 
        array (
          'q' => 'Do you cover Chadderton, Shaw, and Saddleworth?',
          'a' => 'Yes. We cover all of the Oldham borough including Chadderton, Royton, Shaw, Lees, Failsworth, Hollinwood, and the spectacular Saddleworth villages.',
        ),
        2 => 
        array (
          'q' => 'Can you do same day removals in Oldham?',
          'a' => 'Often, yes. Call us in the morning and we\'ll check our availability. We take short-notice bookings regularly across Oldham and Greater Manchester.',
        ),
      ),
      'map_embed' => '',
    ),
    'nearby_slugs' => array ( 'house-removals-stockport', 'house-removals-bolton', 'house-removals-salford' ),
  ),
);

$nr_done = 0;
foreach ( $nr_area_pages as $slug => $page ) {
    $post = get_page_by_path( $slug, OBJECT, 'page' );
    if ( ! $post ) {
        NR_Setup_Log::warning( "/$slug/ not found: skipped." );
        continue;
    }
    $existing = get_post_meta( $post->ID, NR_AREA_META, true );
    if ( ! $nr_force && is_array( $existing ) && ! empty( $existing['area_name'] ) ) {
        NR_Setup_Log::log( "/$slug/ (#{$post->ID}) already has area fields: skipped (add `force` to overwrite)." );
        update_post_meta( $post->ID, '_wp_page_template', NR_AREA_TEMPLATE );
        continue;
    }

    // Nearby pages by slug -> IDs (only pages that exist on this site).
    $fields                      = $page['fields'];
    $fields['nearby_area_pages'] = array();
    foreach ( $page['nearby_slugs'] as $near ) {
        $near_post = get_page_by_path( $near, OBJECT, 'page' );
        if ( $near_post ) {
            $fields['nearby_area_pages'][] = $near_post->ID;
        }
    }

    // Same sanitising as the meta box; values here are unslashed.
    $clean = nr_area_sanitize( wp_slash( $fields ) );
    update_post_meta( $post->ID, NR_AREA_META, wp_slash( $clean ) );
    update_post_meta( $post->ID, '_wp_page_template', NR_AREA_TEMPLATE );

    if ( ! has_post_thumbnail( $post->ID ) && function_exists( 'nr_image_id' ) && nr_image_id( 'van-loaded-boxes' ) ) {
        set_post_thumbnail( $post->ID, nr_image_id( 'van-loaded-boxes' ) );
    }

    NR_Setup_Log::log( sprintf(
        '/%s/ (#%d) migrated: %d neighbourhoods, %d price rows, %d FAQs, %d nearby links.',
        $slug, $post->ID, count( $clean['neighbourhoods'] ), count( $clean['price_rows'] ), count( $clean['faqs'] ), count( $clean['nearby_area_pages'] )
    ) );
    $nr_done++;
}
NR_Setup_Log::success( "$nr_done area page(s) migrated. Slugs unchanged." );
