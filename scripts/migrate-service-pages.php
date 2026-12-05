<?php
/**
 * Move the 6 service pages onto the "Service Page" template.
 *
 * For each page (found by its existing slug, which is NOT changed):
 *   - assigns templates/service-page.php and a menu order (header menu order)
 *   - fills the Service Page fields (_nr_service meta)
 *   - puts the longer copy into the page editor content (any existing content
 *     is saved first in the `_nr_previous_content` meta)
 *   - sets the hero (featured) image from scripts/import-images.php
 *   - renames the page title where given (Man and Van, Office Removals)
 *
 * Pages that already have service fields are skipped unless `force` is given.
 * Run AFTER scripts/import-images.php and scripts/migrate-area-pages.php
 * (featured areas link to the area pages).
 *
 * Usage (from the WordPress root):
 *   wp eval-file wp-content/themes/next-removals/scripts/migrate-service-pages.php
 *   wp eval-file wp-content/themes/next-removals/scripts/migrate-service-pages.php force
 */

// Only run under WP-CLI or from Appearance > Theme Setup (inc/setup.php).
if ( ! ( defined( 'WP_CLI' ) && WP_CLI ) && ! defined( 'NR_SETUP_RUNNING' ) ) {
    if ( ! headers_sent() ) {
        http_response_code( 404 );
    }
    exit;
}

$nr_force = ! empty( $args ) && in_array( 'force', $args, true );

/** Content taken from the former page-*-manchester.php templates. */
$nr_service_pages = array (
  'house-removals-manchester' => 
  array (
    'title' => NULL,
    'hero' => 'couple-unloading-van',
    'h1' => 'House Removals Manchester',
    'intro' => '<p><strong>Professional, Fully Insured Residential Moving Service</strong></p>
<h2>Professional, Fully Insured Moving Service</h2>
<p>Moving house is one of the most stressful things you\'ll ever do. We can\'t change that. But we can make the actual moving day a lot easier.</p>
<p>Next Removals is a local house removal company based in Manchester. We carry out house removals in Manchester every day — from one-bed city centre flats to large five-bedroom family homes. If you need assistance with packing your items securely, we also offer a <a href="/packing-services-manchester/">professional packing service Manchester</a> to protect your fragile belongings. Our team is fully insured, arrives on time, and treats your belongings with absolute care.</p>
<p>If you\'re looking for a reliable house removal company in Manchester, check out our full list of <a href="/service-areas/">removal areas across Greater Manchester</a>. Each move is customized based on your location and requirements. You can also view official <a href="https://www.manchester.gov.uk/info/500345/parking_restrictions/692/suspensions_and_dispensations">Manchester City Council guidance on parking bay suspensions</a> to prepare for the arrival of our removals vans.</p>',
    'whats_included' => 
    array (
      0 => 'A dedicated removal team (2 or 3 people depending on the size of your move)',
      1 => 'A fully equipped removal van, sized to your job',
      2 => 'Furniture blankets and protective wrapping for all large items',
      3 => 'Careful loading and unloading, with full attention to fragile items',
      4 => 'Goods in transit insurance on everything we carry',
      5 => 'A fixed price with no hidden extras on moving day',
    ),
    'price_rows' => 
    array (
      0 => 
      array (
        'size' => '1-bedroom flat',
        'from' => 250,
        'to' => 450,
      ),
      1 => 
      array (
        'size' => '2-bedroom house',
        'from' => 400,
        'to' => 700,
      ),
      2 => 
      array (
        'size' => '3-bedroom house',
        'from' => 700,
        'to' => 1200,
      ),
      3 => 
      array (
        'size' => '4-bedroom house',
        'from' => 1400,
        'to' => 2500,
      ),
    ),
    'how_it_works' => 
    array (
    ),
    'content' => '<p>Want us to pack everything for you? We also offer <a href="/packing-services-manchester/">packing as an add-on</a>. Our team packs properly — wrapped, padded, and labelled carefully.</p>

<h2>How Much Do House Removals Cost in Manchester?</h2>
<p>Your actual cost depends on the size of your property, your moving distance, and whether packing extras are applied.</p>
<p>These are approximate ranges. Your actual quote will depend on parking access, lift presence, distance, and item volume. A ground-floor terrace in Salford is a different job to a fourth-floor flat in Ancoats — and we price accordingly.</p>

<h2>Why Manchester Homeowners Choose Next Removals</h2>
<p>There are a lot of removal companies in Manchester. Here is why we deserve your trust.</p>
<h3>We\'re a local team</h3>
<p>Not a franchise. Not a booking platform that sends whoever\'s available. Our own crew, based in Manchester, who know Greater Manchester\'s roads and get to you on time.</p>
<h3>Fixed pricing, always</h3>
<p>The price we quote is the price you pay. We\'ve heard too many stories of removal companies adding charges on the day. We don\'t do that.</p>
<h3>No subcontractors</h3>
<p>The people you speak to are the people who turn up. Same team, same faces, same level of care.</p>
<h3>Fully insured on every job</h3>
<p>Goods in transit cover and public liability insurance on every single move, no exceptions.</p>
<h3>Same day available</h3>
<p>If your move is urgent, call us. We offer same day house removals across Manchester when we have availability.</p>
<h3>We respond fast</h3>
<p>Phone or WhatsApp, you\'ll get a reply quickly. On moving day, that responsiveness matters.</p>

<h2>Types of House Moves We Handle</h2>
<p>We carry out all kinds of residential moves across Greater Manchester on a daily basis:</p>
<h3>Studio &amp; 1-Bed Flat Moves</h3>
<p>Quick, efficient, often same day. Great for first-time movers or students relocating between terms.</p>
<h3>2 &amp; 3 Bedroom Family Homes</h3>
<p>Our most common job. We plan the load carefully and work through the home systematically so nothing gets missed.</p>
<h3>Large 4 &amp; 5-Bedroom Homes</h3>
<p>We\'ll arrange a larger team and the right size van. For big moves, we can do a pre-move survey so there are no surprises.</p>
<h3>Flat &amp; Apartment Moves</h3>
<p>We know the Manchester flat stock. Lifts, narrow corridors, restricted parking. We deal with all of it.</p>
<h3>Long-Distance Moves</h3>
<p>Moving out of Greater Manchester entirely? We cover the whole of the UK.</p>

<h2>Areas We Cover for House Removals</h2>
<p>We carry out house removals across all of Greater Manchester including Manchester City Centre, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, Stretford, Eccles, Sale, Didsbury, Chorlton, Fallowfield, Withington, Ancoats, and more.</p>
<p>We also cover Preston, Liverpool, and offer long-distance moves across the UK.</p>',
    'faqs' => 
    array (
      0 => 
      array (
        'q' => 'How far in advance should I book a house removal in Manchester?',
        'a' => 'For a planned move, 4 to 6 weeks ahead is ideal. June, July, and end-of-month Fridays fill up fast. If your date is tied to an exchange, contact us as soon as you have it and we\'ll hold the slot. For urgent or same day moves, call us directly and we\'ll do our best.',
      ),
      1 => 
      array (
        'q' => 'Do you dismantle and reassemble furniture?',
        'a' => 'Yes. We can dismantle beds, wardrobes, and flat-pack furniture as part of your removal, and reassemble them at the new property. Just let us know when you book and we\'ll factor it into your quote.',
      ),
      2 => 
      array (
        'q' => 'What if my move date changes?',
        'a' => 'It happens. As long as you give us reasonable notice, we\'ll rearrange at no extra charge. We know moving dates shift, especially when chains are involved.',
      ),
      3 => 
      array (
        'q' => 'Do I need to be present during the move?',
        'a' => 'Someone needs to be available at both ends to grant access and confirm where things go. It doesn\'t have to be the same person throughout, but we do need a point of contact.',
      ),
      4 => 
      array (
        'q' => 'Do you move pianos or specialist items?',
        'a' => 'Get in touch and tell us what you have. We handle most specialist items, but we\'ll want to know in advance so we can bring the right equipment.',
      ),
      5 => 
      array (
        'q' => 'Can you provide packing materials?',
        'a' => 'Yes. If you\'re packing yourself, we can supply boxes, tape, bubble wrap, and packing paper. Ask about this when you get your quote.',
      ),
    ),
    'related' => 
    array (
      0 => 'packing-services-manchester',
      1 => 'same-day-removals-manchester',
      2 => 'man-and-van-manchester',
    ),
    'areas' => 
    array (
      0 => 'house-removals-stockport',
      1 => 'house-removals-salford',
      2 => 'house-removals-bolton',
      3 => 'house-removals-altrincham',
      4 => 'house-removals-oldham',
    ),
  ),
  'man-and-van-manchester' => 
  array (
    'title' => 'Man and Van Manchester',
    'hero' => 'van-driver',
    'h1' => 'Man and Van Manchester',
    'intro' => '<p><strong>Fully Insured Coverage Manchester &amp; Surrounds</strong></p>
<h2>Affordable, Fully Insured Moving Service</h2>
<p>Not every move needs a massive team or multi-truck coordination. If you\'re relocating just a few rooms, clearing a flat, collecting a bulky Facebook Marketplace purchase, or moving student accommodation, a man and van is the smarter, simpler option compared to scheduling full-scale <a href="/house-removals-manchester/">house removals in Manchester</a>.</p>
<p>Next Removals provides a top-tier driver with a clean, secured transit vehicle across Greater Manchester. If you need help with short-notice situations, we can deploy immediate transport for <a href="/same-day-removals-manchester/">same day removals in Salford</a> and surrounding areas. To plan a move anywhere across the North West, consult our complete list of <a href="/service-areas/">man and van areas across Greater Manchester</a>. If you\'ve recently moved or are preparing for transit day, we also suggest reviewing the official <a href="https://www.gov.uk/change-address-driving-licence">GOV.UK guide to changing your driving licence address</a> online.</p>
<p><strong>Moving today?</strong> Emergency next-hour vehicles are stationed on stand-by across Manchester.</p>
<p>We never compromise on standard equipment just because the job size is smaller.</p>',
    'whats_included' => 
    array (
      0 => 'Vehicle & Driver Matching: A professional driver and van, sized specifically to your moving job so you don\'t overpay.',
      1 => 'Additional Muscle Included: A second experienced loader on most jobs for safe, stress-free double lifting.',
      2 => 'Transit Protection Pack: Heavy-duty furniture blankets and heavy-duty straps to lock down valuables in transit.',
      3 => 'Premium Security & Insurance: Full goods in transit and public liability insurance included on every job automatically.',
    ),
    'price_rows' => 
    array (
      0 => 
      array (
        'size' => '1 mover and van, per hour (2-hour minimum)',
        'from' => 50,
        'to' => '',
      ),
      1 => 
      array (
        'size' => '2-person team and van, per hour (2-hour minimum)',
        'from' => 75,
        'to' => '',
      ),
    ),
    'how_it_works' => 
    array (
      0 => 
      array (
        'title' => 'Outline Your Job',
        'text' => 'Call us or submit our short estimation webform. Tell us what items you\'re moving, from where, and on what date.',
      ),
      1 => 
      array (
        'title' => 'Confirm Booking',
        'text' => 'We\'ll recommend the ideal van frame and specify either an hourly rate or a fixed package. Same day slots are routinely available.',
      ),
      2 => 
      array (
        'title' => 'Punctual Arrival',
        'text' => 'We pull up right on schedule equipped with wrapping blankets, straps, loading barrows, and a clean, spacious van.',
      ),
      3 => 
      array (
        'title' => 'Safely Delivered',
        'text' => 'We load carefully, tie everything down properly, and drive straight to your destination, placing items exactly in whichever room you desire.',
      ),
    ),
    'content' => '<h2>What is a Man and Van Service?</h2>
<p>Unlike our comprehensive house removal fleet which coordinates large multi-worker vehicles, a man and van is a compact, highly tailored service designed for smaller loads.</p>
<p>You receive a professionally trained removals operator and an optimally sized utility transit van. He or she will assist in carefully carrying your goods, ensuring they are blanketed, strapped down, and transported safely. Think of it as a full-scale commercial removal, optimized purely for your specific needs, so you pay only for exactly what you use.</p>
<h3>IDEAL WHEN:</h3>
<ul><li>Moving a studio, single flat, or small 1-2 room apartment</li><li>Need single robust furniture items or white goods moved locally</li><li>Relocating student rooms between campuses and halls</li><li>You prefer a cost-effective, time-based option for local transit</li></ul>

<h2>Man and Van Pricing in Manchester</h2>
<p>Rates start from <strong>£50 per hour</strong> for 1 mover and van (two-hour minimum). A 2-person team option starts from <strong>£75 per hour</strong> (two-hour minimum).</p>
<p>For larger or multi-room moves, we recommend a fixed quote to provide certainty and peace of mind. No matter what, our quotes are guaranteed before we start loading—meaning you won\'t watch a ticking clock wondering about unexpected fees.</p>
<h3>WHAT AFFECTS THE FINAL PRICE:</h3>
<ul><li><strong>Van size:</strong> a Transit-sized van is cheaper; a Luton van with tail-lift costs slightly more.</li><li><strong>Mover count:</strong> one driver for solo lifting and assistance, or a two-person crew for heavy pieces.</li><li><strong>Saturdays vs Tuesdays:</strong> weekday bookings are always easier to book and much more cost-effective.</li><li><strong>Apartment access:</strong> ground floor or lift access is quicker than taking heavy sofas up four flights of stairs.</li></ul>

<h2>Man and Van vs Full Removal — Which Do You Need?</h2>
<p>We offer both, meaning we would rather match you to the right option than oversell you on a service you don\'t need.</p>
<h3>Choose Man and Van If:</h3>
<ul><li>Moving studio, flat, or rooms of belongings</li><li>Student relocating campus room</li><li>Need single item pickup / delivery</li><li>You\'re happy to support light loading to speed up transit</li></ul>
<h3>Choose Full Removal If:</h3>
<ul><li>Moving 2, 3, or 4+ bedroom houses with complete household items</li><li>Require complete packing service, boxes, and wrapped fragile goods</li><li>Have large volumes of heavy white goods &amp; custom wardrobes</li><li>Want a dedicated moving crew managing every detail from start to end</li></ul>

<h2>Who Uses Our Man and Van Service</h2>
<p>We serve a broad range of clients across the greater Manchester region.</p>
<h3>Students</h3>
<p>Relocation &amp; Term-ends</p>
<p>Manchester has over 100,000 students. We move quickly and know areas like Fallowfield, Withington, and Rusholme inside out without premium rates.</p>
<h3>Single Professionals</h3>
<p>Flat &amp; Studio Moves</p>
<p>Bread-and-butter city centre studio moves. Clean, swift, done in a few hours so you don\'t miss work.</p>
<h3>Marketplace Shoppers</h3>
<p>Facebook, gumtree, &amp; eBay collections</p>
<p>Bought a sofa or a dining set but have no way to bring it home? Give us the pickup address and we\'ll collect and set it up.</p>
<h3>Landlords &amp; Letting Agents</h3>
<p>Quick Tenancy Turnovers</p>
<p>Clearing properties between tenancies, delivering new appliances, or moving furnishings quickly between units.</p>
<h3>Downsizers</h3>
<p>Storage &amp; Charity runs</p>
<p>Shifting a collection of boxes, clothes, or small furniture to a self-storage unit, local charity shop, or relatives.</p>
<h3>Small Businesses</h3>
<p>Office removals &amp; Equipment delivery</p>
<p>Relocating specialized workstations, IT units, or small offices. More than a car trunk but smaller than a huge truck load.</p>

<h2>How to Get the Best Value from a Man and Van</h2>
<p>An efficient move is a cheaper move. Here are some quick, simple strategies you can use to minimize total loading and transit hours:</p>
<h3>Pack and seal ahead of booking</h3>
<p>Have all small items boxed, sealed, and neatly stacked near the ground entrance. Avoid sorting things out while the truck is sitting in your driveway.</p>
<h3>Choose the optimal van size</h3>
<p>Vans that are too small result in expensive return transit legs. Talk to us and describe your inventory correctly, we\'ll assign the perfect vehicle.</p>
<h3>Arrange parking authorization</h3>
<p>Ensure there are designated gaps or permits near both the collection and drop-off doors. Parking delays are the main reasons jobs stretch beyond estimates.</p>
<h3>Aim for Tuesday - Thursday slots</h3>
<p>Weekday bookings are always easier to book and much more cost-effective. Booking mid-week ensures better schedule flexibility and the cleanest price.</p>

<h2>Areas We Cover for Man and Van</h2>
<p>Our trucks are constantly in layout across Greater Manchester, providing rapid responses:</p>
<p>Manchester City Centre, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, Chorlton, Didsbury, Fallowfield, Withington, Rusholme, Ancoats, Sale, Stretford, Eccles, and all surrounding North-West territories.</p>
<p>We routinely support longer cross-country drops from Manchester down to London, Birmingham, Liverpool, Leeds, and beyond.</p>',
    'faqs' => 
    array (
      0 => 
      array (
        'q' => 'What\'s the difference between man and van and a removal company?',
        'a' => 'A man and van is a flexible, scaled-down version of a full removal service — ideal for smaller loads, single items, and short moves. A full removal company brings a larger crew, bigger vans, and is set up for full household moves. We offer both, so if you\'re not sure which is right, just ask.',
      ),
      1 => 
      array (
        'q' => 'Do I need to help with the loading?',
        'a' => 'No, but you\'re welcome to if you\'d like to speed things up. Our driver and helper handle all loading and unloading. You just need to be there to let us in and direct us at the other end.',
      ),
      2 => 
      array (
        'q' => 'How long does a man and van job take?',
        'a' => 'A studio flat move typically takes 2 to 3 hours. A 1-bedroom flat is usually 3 to 4 hours. For larger loads, we\'d recommend a fixed quote rather than hourly. We\'ll give you a realistic time estimate when you call.',
      ),
      3 => 
      array (
        'q' => 'Can I get a same day man and van in Manchester?',
        'a' => 'Yes, often. Same day availability depends on our schedule, but we take same day bookings regularly. Call us in the morning for the best chance of a same day slot.',
      ),
      4 => 
      array (
        'q' => 'What van sizes do you have?',
        'a' => 'We have Transit-sized vans for smaller loads and LWB (Long Wheelbase) / Luton vans for larger flat moves. We\'ll recommend the right size based on what you\'re moving when you get in touch.',
      ),
      5 => 
      array (
        'q' => 'Is my stuff insured in the van?',
        'a' => 'Yes. All goods are covered by our comprehensive Goods in Transit insurance from loading to delivery. That is standard on every single man and van booking with Next Removals.',
      ),
      6 => 
      array (
        'q' => 'Do you offer man and van for student moves in Manchester?',
        'a' => 'Yes, this is one of our most common jobs. We know the student areas well — Fallowfield, Withington, Rusholme, Hulme — and we offer straightforward pricing for student moves.',
      ),
    ),
    'related' => 
    array (
      0 => 'house-removals-manchester',
      1 => 'furniture-moving-manchester',
      2 => 'same-day-removals-manchester',
    ),
    'areas' => 
    array (
      0 => 'house-removals-stockport',
      1 => 'house-removals-salford',
      2 => 'house-removals-bolton',
      3 => 'house-removals-altrincham',
      4 => 'house-removals-oldham',
    ),
  ),
  'same-day-removals-manchester' => 
  array (
    'title' => NULL,
    'hero' => 'luton-van',
    'h1' => 'Same Day Removals Manchester',
    'intro' => '<p><strong>Fast, Reliable, Fully Insured Emergency Moving Support</strong></p>
<h2>Sometimes You Don\'t Have Two Weeks to Plan</h2>
<p>Sometimes you don\'t even have two days. A chain collapses and your completion date moves forward overnight. A landlord issues notice with less notice than they should. A relationship ends and you need to be out now. A removal company cancels on you the morning of the move.</p>
<p>These things happen in Manchester every day. When they happen to you, you need a removal team that answers the phone, moves quickly, and gets the job done properly — today. Whether you are dealing with an unexpected tenancy shift or rapid relocation, we are here to support you.</p>
<p>That\'s what Next Removals is here for. We offer same day removals as well as standard <a href="/house-removals-manchester/">house removals in Manchester</a>. If you have no time left to pack your own household items, you can combine this with our <a href="/packing-services-manchester/">professional packing service Manchester</a> to secure everything prior to loading. To check if our rapid response trucks are available near you today, view our <a href="/service-areas/">same day removal areas across Greater Manchester</a>. For legal advice or tenancy updates during stressful household departures, you can review <a href="https://www.citizensadvice.org.uk/housing/renting-a-home/tenancy-agreements/">Citizens Advice guidelines on tenancy agreements and emergency situations</a>.</p>
<p><strong>Need quick help?</strong> Emergency vehicles are stationed across Greater Manchester right now.</p>',
    'whats_included' => 
    array (
    ),
    'price_rows' => 
    array (
    ),
    'how_it_works' => 
    array (
    ),
    'content' => '<h2>When You Need Same Day Removals</h2>
<p>People book same day removals for all kinds of reasons. Here are the situations we deal with most across Greater Manchester:</p>
<h3>Removal company let you down</h3>
<p>You had it booked. They cancelled this morning. You still need to move today. We\'ll do our best to step in.</p>
<h3>Chain collapse or completion date change</h3>
<p>Property sales move unpredictably. When your solicitor calls with a new date, we respond fast.</p>
<h3>End of tenancy at short notice</h3>
<p>Landlord needs the property back urgently, or you\'ve found somewhere new and need to move immediately.</p>
<h3>Emergency housing situation</h3>
<p>Flooding, fire damage, heating failure, domestic circumstances. When a home becomes uninhabitable without warning, we help people move fast.</p>
<h3>Bought furniture you can\'t transport</h3>
<p>Sofa, wardrobe, or appliance collected today and needs delivering to your home.</p>
<h3>Student emergency move</h3>
<p>Eviction, flat issues, or a last-minute switch in student accommodation.</p>
<h3>Got the keys earlier than expected</h3>
<p>Great news, but now you need to move in sooner than planned.</p>
<p>! <strong>Whatever your situation, call us.</strong> We won\'t judge how it happened. We\'ll just focus on whether we can help you today.</p>

<h2>How Much Do Same Day Removals Cost in Manchester?</h2>
<p>Same day removals cost slightly more than planned bookings. That\'s honest and it\'s the reality across all removal companies — last-minute availability has a premium because it means reorganising schedules and prioritising your job above others.</p>
<p>Same day moves typically run <strong>25 to 40% more</strong> than the equivalent standard booking. The exact premium depends on timing, availability, and how much notice we have.</p>
<p>To support you fully in a stressful event, we arrange complete packaging and loading helpers, ensuring even the physical burden of putting fragile pieces inside boxes is fully handled.</p>
<p>What we always give you is a <strong>fixed price</strong> over the phone before we come out. You won\'t get to the end of the job and find a different number on the invoice.</p>

<h2>Same Day vs Standard Removals</h2>
<p>The service itself is identical. Same team, same van, same furniture blankets and protection, same fully insured job.</p>
<p>The difference is timing. A standard removal is planned days or weeks in advance, giving us time to arrange the optimal crew and vehicle for your specific move. A same day removal works with whoever is available today and whatever we can rearrange in our schedule.</p>
<p>If there\'s any chance you can give us even 24 to 48 hours\' notice, that improves everything — availability, price, and team size. But if today is what you need, call us and we\'ll see what we can do.</p>

<h2>Why Call Next Removals for Same Day?</h2>
<p>We stand apart during last-minute emergencies. Here is how we safeguard your move:</p>
<h3>We answer the phone</h3>
<p>When you\'re in a stressful situation and you need help today, the last thing you need is voicemail. Call or WhatsApp us and you\'ll get a real response, fast.</p>
<h3>We\'re honest about availability</h3>
<p>If we can\'t do it today, we\'ll tell you straight rather than stringing you along. We\'d rather help you find an alternative than waste your time.</p>
<h3>Fixed price, always</h3>
<p>Even for same day and emergency moves, we quote a fixed price before we come out. No hourly rate that runs away. No invoice surprises at the end.</p>
<h3>Fully insured on every job</h3>
<p>The urgency of a same day move doesn\'t change our insurance cover. Your belongings are protected the same as any standard removal.</p>
<h3>Local Manchester team</h3>
<p>We know the streets, the traffic patterns, and the access quirks of Greater Manchester. That matters when speed is everything.</p>
<h3>No judgment</h3>
<p>Whatever the circumstances that led to a same day move, we\'re here to help — not to ask questions.</p>

<h2>Areas We Cover for Same Day Removals</h2>
<p>We respond to same day removal requests across Manchester and Greater Manchester, including:</p>
<p>Manchester city centre, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, Chorlton, Didsbury, Fallowfield, Ancoats, Sale, Stretford, Eccles, Withington, and surrounding areas.</p>
<p>The closer you are to central Manchester, the faster we can reach you. If you\'re in outer Greater Manchester, call us — we\'ll give you an honest timeframe.</p>',
    'faqs' => 
    array (
    ),
    'related' => 
    array (
      0 => 'house-removals-manchester',
      1 => 'man-and-van-manchester',
      2 => 'packing-services-manchester',
    ),
    'areas' => 
    array (
      0 => 'house-removals-stockport',
      1 => 'house-removals-salford',
      2 => 'house-removals-bolton',
      3 => 'house-removals-altrincham',
      4 => 'house-removals-oldham',
    ),
  ),
  'packing-services-manchester' => 
  array (
    'title' => NULL,
    'hero' => 'couple-packing',
    'h1' => 'Packing Services Manchester',
    'intro' => '<p><strong>Professional, Fully Insured Residential Packing Specialists</strong></p>
<h2>Professional, Fully Insured House Packing</h2>
<p>Packing is the part most people dread. It takes far longer than you expect, one wrong box means broken plates, and it has to happen while you\'re still living in the house.</p>
<p>Our professional packing service takes all of that off your plate. Next Removals provides full and partial packing services across Manchester and Greater Manchester. We bring everything — the boxes, the bubble wrap, the tape, the paper — and we pack your home properly so nothing gets damaged when we execute your <a href="/house-removals-manchester/">house removals in Manchester</a>.</p>
<p>Add packing to your removal booking or book it as a standalone service. If you\'re currently preparing for a move, check out our full list of <a href="/service-areas/">packing service areas across Greater Manchester</a>. To keep your mail organized during the move, we also suggest setting up the <a href="https://www.royalmail.com/personal/receiving-mail/redirection">Royal Mail Change of Address redirection service</a> prior to your moving day.</p>',
    'whats_included' => 
    array (
    ),
    'how_it_works' => 
    array (
    ),
    'price_rows' => 
    array (
      0 => 
      array (
        'size' => 'Full packing service',
        'from' => 249,
        'to' => '',
      ),
      1 => 
      array (
        'size' => 'Part packing service',
        'from' => 149,
        'to' => '',
      ),
      2 => 
      array (
        'size' => 'Fragile-only packing',
        'from' => 99,
        'to' => '',
      ),
    ),
    'content' => '<h2>Our Packing Service Options</h2>
<p>We offer three levels of packing service depending on how much help you need, plus a standalone materials supply option.</p>
<h3>Full Packing Service</h3>
<p>Effortless, seamless moving day experience</p>
<p>From £249</p>
<p>We pack everything. Every room, every shelf, every drawer. You carry on with your day while our team works through your home methodically. We label every box clearly by room so unpacking at the other end is straightforward. This is the option if you want moving day to feel effortless.</p>
<h3>Part Packing Service</h3>
<p>A balanced blend of saving money &amp; structural safety</p>
<p>From £149</p>
<p>You handle the easy stuff — clothes, books, bedding — and we take care of the items that need proper attention. Kitchen contents, glassware, china, artwork, electronics. The things that are most likely to get damaged if they\'re not packed correctly. A popular choice that saves money while protecting what matters most.</p>
<h3>Fragile-Only Packing</h3>
<p>Dedicated security for your delicate valuables</p>
<p>From £99</p>
<p>Just the breakables. We come in and wrap and pack everything fragile — ornaments, wine glasses, mirrors, picture frames — and leave everything else for you. Ideal if you\'re mostly packed but worried about the delicate items.</p>
<h3>Packing Materials Supply</h3>
<p>Premium industry-grade moving supplies delivered hot</p>
<p>Ask for quote</p>
<p>Prefer to pack yourself? We supply professional-grade boxes, bubble wrap, packing paper, and tape — delivered directly to your door before your move.</p>

<h2>What We Pack and How We Do It</h2>
<p>Our team is trained in professional packing methods. That means more than putting things in boxes.</p>
<h3>Kitchen and Glassware</h3>
<p>Glasses and crockery get individually wrapped in packing paper and cushioned in double-walled boxes. Plates are packed vertically, not flat.</p>
<p>Vertically supported plates distributes impact better than flat-stacking. MODULE 02</p>
<h3>Fragile Ornaments and Artwork</h3>
<p>Wrapped in bubble wrap, boxed securely, clearly labelled FRAGILE. Nothing loose, nothing rattling.</p>
<p>We use thick-grade paper lining to fill empty spaces. MODULE 03</p>
<h3>Electronics</h3>
<p>Screens and devices wrapped in anti-static bubble wrap. Where original boxes are unavailable, we use purpose-sized cartons.</p>
<p>Static discharges can damage high-end components in transit. MODULE 04</p>
<h3>Clothing and Soft Furnishings</h3>
<p>Wardrobe boxes for hanging clothes so they travel wrinkle-free. Bedding in large, sealed bags.</p>
<p>We seal fabrics to block outer storage dust. MODULE 05</p>
<h3>Furniture Protection</h3>
<p>Wrapped in furniture blankets before it moves. Flat-pack items dismantled and re-wrapped for transit if needed.</p>
<p>Blanket wrapping prevents cosmetic frame chipping. MODULE 06</p>
<h3>Books and Heavy Items</h3>
<p>Small, sturdy boxes only. Properly filled and sealed to prevent collapse.</p>
<p>Never overfill large cartons with heavy paperbacks.</p>
<p>Every box we pack gets labelled with its contents and its destination room. That makes the unpack at your new home far faster and less chaotic.</p>

<h2>How Much Does a Packing Service Cost in Manchester?</h2>
<p>Packing is charged in addition to your removal. The cost depends on the size of your home and which level of packing you choose.</p>
<p><strong>All materials included:</strong> There are no separate charges for boxes, tape, or bubble wrap — it\'s all in your quote.</p>
<p><strong>Locked-in upfront rate:</strong> We give you a fixed price before we start, so you know exactly what you\'re paying.</p>

<h2>Why Professional Packing is Worth It</h2>
<p>Most people underestimate how long packing takes. A three-bedroom house can take 15 to 20 hours to pack properly if you\'re doing it yourself — spread across evenings and weekends while you\'re still living in it.</p>
<p>Our professional team can pack the same home in a fraction of the time. And because we do this every day, we pack more securely than most people would themselves.</p>
<p>There\'s also an insurance angle worth knowing: if items are professionally packed by the removal company, they\'re covered under our goods in transit insurance. If you pack your own items and something breaks, that coverage can be limited. Packing with us gives your belongings proper protection from start to finish.</p>
<h3>Risks of Self-Packing</h3>
<p>A few other things that are easy to get wrong when packing yourself, completely avoided by choosing our professional pack team:</p>
<ul><li>1 Boxes too heavy to lift safely</li><li>2 Fragile items packed flat or without enough cushioning</li><li>3 Unlabelled boxes that make unpacking a nightmare</li><li>4 Items that should be dismantled left assembled — and damaged in transit</li><li>5 Running out of materials on the night before the move</li></ul>

<h2>Areas We Cover for Professional Packing</h2>
<p>We provide packing services across Manchester and Greater Manchester, including:</p>
<p>Manchester, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, Chorlton, Didsbury, Fallowfield, Ancoats, Sale and Stretford. See <a href="/service-areas/">every Greater Manchester area we cover</a>.</p>',
    'faqs' => 
    array (
      0 => 
      array (
        'q' => 'How long does professional packing take?',
        'a' => 'It depends on the size of your home and what we\'re packing. A full pack of a 2-bedroom home takes approximately 4 hours with our team. A 3-bedroom takes around 6 to 7 hours. A 4-bedroom home typically requires a full day. We\'ll schedule packing the day before your move where possible so moving day itself runs smoothly.',
      ),
      1 => 
      array (
        'q' => 'Do I need to be home while you pack?',
        'a' => 'Someone needs to let us in and be available to answer any questions. You don\'t need to supervise the whole process — many customers carry on working or take the kids out while we pack. We\'ll check in if anything needs a decision.',
      ),
      2 => 
      array (
        'q' => 'What do I need to do before the packing team arrives?',
        'a' => 'Not much. We recommend going through your home beforehand and removing anything you don\'t want packed — items going to charity, things you\'re selling, anything you plan to take personally. Clear the decks and we\'ll handle the rest.',
      ),
      3 => 
      array (
        'q' => 'Will my items be covered by insurance if you pack them?',
        'a' => 'Yes. Items professionally packed by our team are covered under our goods in transit insurance. This is one of the key advantages of using a professional packing service over packing yourself.',
      ),
      4 => 
      array (
        'q' => 'Can you also unpack at the other end?',
        'a' => 'Yes. We offer an unpacking service where we empty boxes, arrange items on flat surfaces, and remove all packing materials. It means you walk into a home that\'s already taking shape rather than a sea of boxes. Ask about this when you request your quote.',
      ),
      5 => 
      array (
        'q' => 'Do you supply boxes if I want to pack myself?',
        'a' => 'Yes. We supply professional-grade moving boxes in various sizes, plus bubble wrap, packing paper, tape, and wardrobe boxes. Delivered to you before your move date.',
      ),
    ),
    'related' => 
    array (
      0 => 'house-removals-manchester',
      1 => 'same-day-removals-manchester',
      2 => 'man-and-van-manchester',
    ),
    'areas' => 
    array (
      0 => 'house-removals-stockport',
      1 => 'house-removals-salford',
      2 => 'house-removals-bolton',
      3 => 'house-removals-altrincham',
      4 => 'house-removals-oldham',
    ),
  ),
  'furniture-moving-manchester' => 
  array (
    'title' => NULL,
    'hero' => 'movers-wrapping-sofa',
    'h1' => 'Furniture Moving Manchester',
    'intro' => '<p><strong>Single Items to Full Rooms, Handled with Ultimate Care &amp; Security</strong></p>
<h2>Single Items to Full Rooms, Handled with Care</h2>
<p>Not every move is a full house. Sometimes you just need one thing moved — a sofa that won’t fit in a car, a wardrobe that needs two people to lift, or a heavy dining table picked up from a Facebook Marketplace seller across town.</p>
<p>Next Removals provides professional furniture moving services across Manchester and Greater Manchester. A trained two-man team, proper Transit van, protective furniture blankets, and full insurance coverage. Whether it’s a single antique piece or a full room shift, we look after it as if it were our own.</p>',
    'whats_included' => 
    array (
    ),
    'price_rows' => 
    array (
    ),
    'how_it_works' => 
    array (
    ),
    'content' => '<h2>What We Move</h2>
<p>We move all types of furniture across Manchester — from single star items to complete room sets.</p>
<h3>Sofas and armchairs</h3>
<p>Including three-seaters, corner sofas, sofa beds, and recliners. We dismantle where needed to get them through tight doorways.</p>
<h3>Beds and mattresses</h3>
<p>Single, double, king, and super king frames. Flat-pack and divan bases, headboards, and mattress-only moves.</p>
<h3>Wardrobes &amp; bedroom items</h3>
<p>Free-standing wardrobes, chest of drawers, bedside tables, dressing tables. Flat-pack wardrobes dismantled &amp; reassembled.</p>
<h3>Dining tables and chairs</h3>
<p>Extendable and fixed dining sets, kitchen tables, barstools, and benches.</p>
<h3>White goods &amp; appliances</h3>
<p>Washing machines, tumble dryers, fridges, freezers, and dishwashers moved safely with proper strapping and floor protection.</p>
<h3>Desks and office setup</h3>
<p>Work-from-home setups, bookcases, filing cabinets, and office chairs moved with absolute precision.</p>
<h3>Antiques &amp; specialist</h3>
<p>Fragile, valuable, or oversized items handled with extra care. We use specialist wrapping and premium blankets.</p>
<h3>Flatpack furniture</h3>
<p>Bought from IKEA or another retailer? We collect it, deliver it, and assemble it seamlessly.</p>
<h3>Garden &amp; outdoor items</h3>
<p>Rattan sets, garden benches, parasol bases, and outdoor storage systems safely secured.</p>
<p>If it’s furniture and it’s in Manchester, we can move it. If you’re not sure of layout/sizes, <strong>just ask for a free query response!</strong></p>

<h2>How Much Does Furniture Moving Cost in Manchester?</h2>
<p>The cost depends on what you need moved, how far it needs to travel, and whether there are any access challenges — such as flights of stairs, no lift, or restricted parking.</p>

<h2>Areas We Cover</h2>
<p>We move furniture and heavy items safely across Manchester and Greater Manchester, including:</p>
<p>Manchester city centre, Salford, Stockport, Trafford, Oldham, Bolton, Rochdale, Bury, Wigan, Tameside, Altrincham, Chorlton, Didsbury, Fallowfield, Ancoats, Sale, Stretford, Eccles and Withington.</p>
<p>We also collect and deliver furniture on longer distances across the wider North West — Preston, Liverpool, and beyond.</p>',
    'faqs' => 
    array (
      0 => 
      array (
        'q' => 'Can you move just one piece of furniture?',
        'a' => 'Yes. Single item furniture moves are one of our most common requests. Sofa, wardrobe, bed, fridge — whatever it is. No job is too small for us.',
      ),
      1 => 
      array (
        'q' => 'Do you collect furniture from shops or private sellers?',
        'a' => 'Yes. We collect from commercial retailers, self-storage units, private sellers, Facebook Marketplace, Gumtree, and anywhere else you\'ve purchased furniture in Greater Manchester. Just give us the pickup details and we handle the rest.',
      ),
      2 => 
      array (
        'q' => 'Can you move furniture on the same day?',
        'a' => 'Often, yes! We offer same day furniture moves across Manchester whenever we have vehicle and crew availability. Call us directly for rapid booking.',
      ),
      3 => 
      array (
        'q' => 'What if the furniture doesn\'t fit through the door?',
        'a' => 'We assess access dimensions beforehand. If disassembly is required, our crew can handle it immediately. If there\'s an alternative route — like through a ground floor window or back patio entrance — we will map and execute it safely.',
      ),
      4 => 
      array (
        'q' => 'Do you protect floors and walls during the move?',
        'a' => 'Absolutely. We lay down high-grade protective floor runners and use heavy padded furniture blankets on all items as standard. We safeguard your property just as much as your goods.',
      ),
      5 => 
      array (
        'q' => 'Is my furniture insured during the transit?',
        'a' => 'Yes, fully. Every item we lift is covered under our goods in transit insurance and public liability policies from the second we lift it until it is perfectly placed.',
      ),
      6 => 
      array (
        'q' => 'Can you assemble my flat-pack furniture once delivered?',
        'a' => 'Yes! Furniture assembly is available as a highly affordable add-on. Just let us know what you want assembled when you enquire, and we will build it on-site.',
      ),
    ),
    'related' => 
    array (
      0 => 'man-and-van-manchester',
      1 => 'house-removals-manchester',
      2 => 'same-day-removals-manchester',
    ),
    'areas' => 
    array (
      0 => 'house-removals-stockport',
      1 => 'house-removals-salford',
      2 => 'house-removals-bolton',
      3 => 'house-removals-altrincham',
      4 => 'house-removals-oldham',
    ),
  ),
  'commercial-moving-manchester' => 
  array (
    'title' => 'Office Removals Manchester',
    'hero' => 'office-move',
    'h1' => 'Office Removals Manchester',
    'intro' => '<h2>Office Removals with Minimal Downtime</h2>
<p>When your business moves, every hour of downtime costs money. That’s the part most removal companies don’t really understand — but it’s the first thing we think about.</p>
<p>Next Removals provides commercial moving and office relocation services across Manchester and Greater Manchester. We work around your business hours, move over weekends where needed, and get your office operational in its new space as quickly as possible. To make sure all your delicate equipment and archives are secure, you can combine this with our <a href="/packing-services-manchester/">professional packing service Manchester</a>. If you\'re relocating a corporate outpost across Greater Manchester boroughs, check the <a href="/service-areas/">office removal areas we cover across Greater Manchester</a>.</p>
<p>Whether you’re relocating a small team of 5 or a multi-floor office, we plan every stage around your schedule — not ours. We strictly adhere to corporate safety rules and encourage businesses to brief staff on the <a href="https://www.hse.gov.uk/pubns/indg143.pdf">HSE guidelines on safe manual handling at work</a> during moving preparations.</p>',
    'whats_included' => 
    array (
    ),
    'price_rows' => 
    array (
    ),
    'how_it_works' => 
    array (
    ),
    'content' => '<h2>What We Handle</h2>
<p>We carry out a full range of commercial and office removal services across the North West.</p>
<h3>Office Removals</h3>
<p>Full office relocations of any size. Desks, chairs, filing cabinets, IT equipment, server hardware, meeting room furniture — all moved carefully, labelled, and set up in your new space ready to go.</p>
<h3>Retail and Shop Moves</h3>
<p>Moving a retail unit, shop, or showroom across Manchester. We understand the urgency of getting you trading again and work to your timeline.</p>
<h3>Warehouse and Industrial Moves</h3>
<p>Racking, heavy equipment, workshop machinery, and stock. Larger commercial moves handled with the right vehicles and crew.</p>
<h3>IT and Equipment Relocation</h3>
<p>Computers, monitors, printers, and server equipment handled with care. We use anti-static wrapping and padded transport crates for sensitive hardware.</p>
<h3>Internal Office Moves</h3>
<p>Not moving premises — just reconfiguring? We can move furniture and equipment between floors or between rooms within your existing building.</p>
<h3>Out-of-Hours and Weekend Moves</h3>
<p>We carry out office moves overnight, at weekends, and on bank holidays so your team walks in Monday morning and gets straight to work.</p>

<h2>Why Businesses in Manchester Choose Next Removals</h2>
<p>We focus on structure, asset security, and timeline precision.</p>
<h3>We work around your hours</h3>
<p>Evening, overnight, weekend, and bank holiday moves are standard for us. Your staff shouldn\'t arrive Monday to a half-moved office.</p>
<h3>We understand IT moves</h3>
<p>Computers, monitors, and server hardware need more than bubble wrap. We use anti-static packaging and padded transport crates, and we coordinate with your IT team.</p>
<h3>Fixed, written quotes</h3>
<p>No hourly rates that inflate when the job takes longer than expected. You get a fixed price before the move, and that\'s what you pay.</p>
<h3>Fully insured on every job</h3>
<p>Goods in transit insurance and public liability cover on all commercial moves. Your equipment and your premises are protected.</p>
<h3>No subcontractors</h3>
<p>Our team, every time. Not agency staff brought in for the day. People who know how to handle an office move properly.</p>
<h3>Discreet and professional</h3>
<p>We understand that some business moves are commercially sensitive. Our team is briefed accordingly and conducts every move professionally.</p>

<h2>Areas We Cover for Commercial Moves</h2>
<p>We carry out office removals and commercial moves across Manchester and Greater Manchester, including:</p>
<p>Manchester City Centre, Salford Quays, MediaCityUK, Spinningfields, Deansgate, Ancoats, Piccadilly, Stockport, Trafford Park, Oldham, Bolton, Bury, Rochdale and Wigan.</p>
<p>We also handle commercial moves across the wider North West — Preston, Liverpool, Leeds, and beyond.</p>',
    'faqs' => 
    array (
      0 => 
      array (
        'q' => 'Can you move our office over a weekend so we don\'t lose working days?',
        'a' => 'Yes. Weekend and out-of-hours moves are one of our most common commercial requests. We carry out the full move on Saturday and Sunday so your team arrives Monday morning to a fully operational office.',
      ),
      1 => 
      array (
        'q' => 'How far in advance should we book an office move?',
        'a' => 'For most office moves, 4 to 6 weeks ahead gives us enough time to plan properly. For larger or more complex relocations — multiple floors, server rooms, large teams — 8 to 12 weeks is better. Contact us as soon as you have a confirmed move date.',
      ),
      2 => 
      array (
        'q' => 'Do you pack the office as well as move it?',
        'a' => 'Yes. We can handle the full pack, or supply labelled crates for your staff to pack their own desk contents. We take care of all furniture, IT equipment, and shared spaces ourselves.',
      ),
      3 => 
      array (
        'q' => 'Can you dismantle and reassemble office furniture?',
        'a' => 'Yes. Desks, workstations, shelving units, and modular furniture are all dismantled by our team before the move and reassembled in the new space.',
      ),
      4 => 
      array (
        'q' => 'Is our office equipment covered by insurance during the move?',
        'a' => 'Yes. All commercial moves are covered by our goods in transit insurance and public liability cover. We can provide details of cover when you request your quote.',
      ),
      5 => 
      array (
        'q' => 'We\'re moving sensitive documents and confidential files. How do you handle these?',
        'a' => 'Confidential documents are transported in sealed, labelled security boxes and handled only by our crew. We can also arrange shredding for any documents you want to dispose of before the move.',
      ),
      6 => 
      array (
        'q' => 'Can you move us if we only have a few days\' notice?',
        'a' => 'We\'ll do our best. Short-notice commercial moves are harder to plan well, but if we have availability we\'ll make it work. Call us directly so we can assess what\'s possible.',
      ),
    ),
    'related' => 
    array (
      0 => 'packing-services-manchester',
      1 => 'furniture-moving-manchester',
      2 => 'man-and-van-manchester',
    ),
    'areas' => 
    array (
      0 => 'house-removals-stockport',
      1 => 'house-removals-salford',
      2 => 'house-removals-bolton',
      3 => 'house-removals-altrincham',
      4 => 'house-removals-oldham',
    ),
  ),
);

$nr_order = array( 'house-removals-manchester', 'man-and-van-manchester', 'same-day-removals-manchester', 'packing-services-manchester', 'furniture-moving-manchester', 'commercial-moving-manchester' );

// Pass 1: assign the template and menu order first, so related-service links
// (which must point at Service Pages) validate in pass 2.
$nr_posts = array();
foreach ( $nr_order as $i => $slug ) {
    $post = get_page_by_path( $slug, OBJECT, 'page' );
    if ( ! $post ) {
        NR_Setup_Log::warning( "/$slug/ not found: skipped." );
        continue;
    }
    $nr_posts[ $slug ] = $post;
    update_post_meta( $post->ID, '_wp_page_template', NR_SERVICE_TEMPLATE );
    wp_update_post( array( 'ID' => $post->ID, 'menu_order' => $i + 1 ) );
}

$nr_ids = function ( $slugs ) {
    $ids = array();
    foreach ( $slugs as $slug ) {
        $p = get_page_by_path( $slug, OBJECT, 'page' );
        if ( $p ) {
            $ids[] = $p->ID;
        }
    }
    return $ids;
};

// Pass 2: fields, content, hero image, title.
$nr_done = 0;
foreach ( $nr_posts as $slug => $post ) {
    $page     = $nr_service_pages[ $slug ];
    $existing = get_post_meta( $post->ID, NR_SERVICE_META, true );
    if ( ! $nr_force && is_array( $existing ) && ! empty( $existing['h1'] ) ) {
        NR_Setup_Log::log( "/$slug/ (#{$post->ID}) already has service fields: skipped (add `force` to overwrite)." );
        continue;
    }

    $raw = array(
        'h1'               => $page['h1'],
        'intro'            => $page['intro'],
        'whats_included'   => array_map( function ( $i ) { return array( 'item' => $i ); }, $page['whats_included'] ),
        'price_rows'       => $page['price_rows'],
        'how_it_works'     => $page['how_it_works'],
        'faqs'             => $page['faqs'],
        'related_services' => $nr_ids( $page['related'] ),
        'featured_areas'   => $nr_ids( $page['areas'] ),
        'testimonials'     => array(),
    );
    $clean = nr_service_sanitize( wp_slash( $raw ) );
    update_post_meta( $post->ID, NR_SERVICE_META, wp_slash( $clean ) );

    // Longer copy -> page editor content (keep any previous content).
    $current = get_post_field( 'post_content', $post->ID );
    if ( '' !== trim( $current ) && $current !== $page['content'] ) {
        update_post_meta( $post->ID, '_nr_previous_content', wp_slash( $current ) );
    }
    $update = array( 'ID' => $post->ID, 'post_content' => wp_kses_post( $page['content'] ) );
    if ( ! empty( $page['title'] ) ) {
        $update['post_title'] = $page['title'];   // slug (post_name) is left unchanged
    }
    wp_update_post( wp_slash( $update ) );

    if ( function_exists( 'nr_image_id' ) && nr_image_id( $page['hero'] ) ) {
        set_post_thumbnail( $post->ID, nr_image_id( $page['hero'] ) );
    } else {
        NR_Setup_Log::warning( "/$slug/: hero image '{$page['hero']}' not imported yet (run scripts/import-images.php)." );
    }

    NR_Setup_Log::log( sprintf(
        '/%s/ (#%d) migrated: %d included, %d prices, %d steps, %d FAQs, %d related, %d areas, hero=%s.',
        $slug, $post->ID, count( $clean['whats_included'] ), count( $clean['price_rows'] ), count( $clean['how_it_works'] ),
        count( $clean['faqs'] ), count( $clean['related_services'] ), count( $clean['featured_areas'] ), $page['hero']
    ) );
    $nr_done++;
}
NR_Setup_Log::success( "$nr_done service page(s) migrated. Slugs unchanged." );
