<?php require_once __DIR__ . '/includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sundarban Tour Packages from Kolkata | Tiger Safari &amp; Village Stay</title>
  <meta name="description"
    content="Book Sundarban tour packages from Kolkata from ₹2,499. Royal Bengal tiger safaris, river cruises, village homestays and luxury houseboats. Guide, meals & permits included." />
  <meta name="robots" content="index, follow, max-image-preview:large" />
  <meta name="author" content="Sundarban Explorer" />
  <meta name="theme-color" content="#0e2a20" />
  <link rel="canonical" href="https://sundarbanriverview.com/" />
  <link rel="icon" type="image/png" href="images/tiger-cursor.png" />
  <link rel="apple-touch-icon" href="images/tiger-cursor.png" />
  <link rel="manifest" href="site.webmanifest" />

  <!-- Location -->
  <meta name="geo.region" content="IN-WB" />
  <meta name="geo.placename" content="Sundarbans, West Bengal" />
  <meta name="geo.position" content="22.1167;88.7667" />
  <meta name="ICBM" content="22.1167, 88.7667" />

  <!-- Social previews (WhatsApp, Facebook, LinkedIn) -->
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="Sundarban Explorer" />
  <meta property="og:locale" content="en_IN" />
  <meta property="og:url" content="https://sundarbanriverview.com/" />
  <meta property="og:title" content="Sundarban Tour Packages | Tiger Safari, River Cruise &amp; Village Stay" />
  <meta property="og:description" content="Track the Royal Bengal tiger, cruise the world's largest mangrove forest and live a day in a Sundarban village. Packages from ₹2,499." />
  <meta property="og:image" content="https://sundarbanriverview.com/images/hero-tiger.jpg" />
  <meta property="og:image:width" content="1920" />
  <meta property="og:image:height" content="1088" />
  <meta property="og:image:alt" content="Royal Bengal tiger in the Sundarban mangrove forest" />
  <!-- Twitter / X -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Sundarban Tour Packages | Tiger Safari &amp; Village Stay" />
  <meta name="twitter:description" content="Tiger safaris, river cruises and village homestays in the Sundarbans. Packages from ₹2,499." />
  <meta name="twitter:image" content="https://sundarbanriverview.com/images/hero-tiger.jpg" />

  <!-- Faster loading -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="preload" as="image" href="images/hero-tiger.jpg" fetchpriority="high" />

  <!-- Structured data for Google rich results -->
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TravelAgency",
  "@id": "https://sundarbanriverview.com/#agency",
  "name": "Sundarban Explorer",
  "url": "https://sundarbanriverview.com/",
  "logo": "https://sundarbanriverview.com/images/tiger-cursor.png",
  "image": "https://sundarbanriverview.com/images/hero-tiger.jpg",
  "description": "Sundarban tour packages from Kolkata: Royal Bengal tiger safaris, river cruises, village homestays and luxury houseboat stays in the Sundarbans, West Bengal.",
  "telephone": "<?= e(PHONE_TEL) ?>",
  "email": "<?= e(CONTACT_EMAIL) ?>",
  "priceRange": "₹2,499 - ₹19,999",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Godkhali Jetty Road",
    "addressLocality": "Godkhali",
    "addressRegion": "West Bengal",
    "postalCode": "743370",
    "addressCountry": "IN"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 22.1167,
    "longitude": 88.7667
  },
  "areaServed": [
    "Sundarbans",
    "Kolkata",
    "West Bengal"
  ],
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "4.9",
    "reviewCount": "3"
  },
  "review": [
    {
      "@type": "Review",
      "author": {
        "@type": "Person",
        "name": "Priya S."
      },
      "reviewRating": {
        "@type": "Rating",
        "ratingValue": "5",
        "bestRating": "5"
      },
      "reviewBody": "A tiger swam across the river right in front of our boat. I still get goosebumps!"
    },
    {
      "@type": "Review",
      "author": {
        "@type": "Person",
        "name": "James & Emma"
      },
      "reviewRating": {
        "@type": "Rating",
        "ratingValue": "5",
        "bestRating": "5"
      },
      "reviewBody": "The village homestay was the soul of our India trip. We cried when we left."
    },
    {
      "@type": "Review",
      "author": {
        "@type": "Person",
        "name": "Rahul M."
      },
      "reviewRating": {
        "@type": "Rating",
        "ratingValue": "5",
        "bestRating": "5"
      },
      "reviewBody": "Professional, safe and pure magic. The sunset with the fishermen was unreal."
    }
  ]
}
  </script>
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "@id": "https://sundarbanriverview.com/#website",
  "url": "https://sundarbanriverview.com/",
  "name": "Sundarban Explorer",
  "inLanguage": "en-IN",
  "publisher": {
    "@id": "https://sundarbanriverview.com/#agency"
  }
}
  </script>
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TouristDestination",
  "name": "Sundarbans",
  "description": "The world's largest mangrove forest and a UNESCO World Heritage Site in West Bengal, India, home to the Royal Bengal tiger.",
  "url": "https://sundarbanriverview.com/",
  "image": "https://sundarbanriverview.com/images/forest-aerial.jpg",
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 21.9497,
    "longitude": 88.8964
  },
  "touristType": [
    "Wildlife lovers",
    "Nature photographers",
    "Families",
    "Cultural travellers"
  ]
}
  </script>
  <script type="application/ld+json"><?php
  $items = [];
  foreach (all_packages(true) as $i => $p) {
      $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'item' => [
          '@type' => 'TouristTrip', 'name' => "{$p['name']} ({$p['nights']})", 'description' => $p['short'],
          'image' => SITE_URL . '/images/' . $p['image'], 'url' => package_url($p, true),
          'provider' => ['@id' => SITE_URL . '/#agency'], 'touristType' => 'Sundarban tour',
          'offers' => ['@type' => 'Offer', 'price' => (string) $p['price'], 'priceCurrency' => 'INR', 'availability' => 'https://schema.org/InStock', 'url' => SITE_URL . booking_url($p)],
      ]];
  }
  echo json_encode(['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Sundarban Tour Packages', 'itemListElement' => $items], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
?></script>
  <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    {
      "@type": "Question",
      "name": "What is the best time to visit the Sundarbans?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "September to March is the best season. The weather is cool and dry, boat safaris run every day and wildlife sightings are most frequent. April to June is hot, and July to August brings heavy monsoon rain."
      }
    },
    {
      "@type": "Question",
      "name": "How do I reach the Sundarbans from Kolkata?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Most trips start from Kolkata. You drive about 3 hours to Godkhali or Sonakhali jetty, then take a boat to your resort. We offer Kolkata pickup and drop on request with every package."
      }
    },
    {
      "@type": "Question",
      "name": "How much does a Sundarban tour package cost?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Our affordable packages start at ₹2,499 per person for 1 night and 2 days. Popular 2 night, 3 day trips cost ₹3,999 to ₹7,999, and luxury houseboat and pool villa stays range from ₹14,999 to ₹19,999 per person."
      }
    },
    {
      "@type": "Question",
      "name": "Will I see a Royal Bengal tiger?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Tigers live wild in about 10,000 sq km of mangroves, so sightings are never guaranteed. Our routes cover the best watchtowers and creeks, and you will almost always see crocodiles, spotted deer, monitor lizards, dolphins and many birds."
      }
    },
    {
      "@type": "Question",
      "name": "What is included in the packages?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Every package includes your stay, boat safaris, meals, a local guide and forest permits. Kolkata transfers can be added on request."
      }
    },
    {
      "@type": "Question",
      "name": "Is the Sundarbans safe for families and children?",
      "acceptedAnswer": {
        "@type": "Answer",
        "text": "Yes. All safaris are by boat with trained crew and life jackets, and visitors are not allowed to walk inside the core forest. Our Family Wild Weekend package is designed for children."
      }
    }
  ]
}
  </script>
  <link
    href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Inter:wght@300;400;500;600&display=swap"
    rel="stylesheet" />
  <!-- <link rel="stylesheet" href="styles.css" /> -->
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div id="progress"></div>
  <div id="loader">
    <div class="ring"></div>
    <p>SUNDARBAN EXPLORER</p>
  </div>

  <a href="#main" class="skip-link">Skip to content</a>
  <header id="navbar">
    <a href="#home" class="logo" aria-label="Sundarban Explorer home">Sundarban<span>.</span></a>
    <nav id="navLinks" aria-label="Main menu">
      <!-- <a href="#tiger">The Tiger</a> -->
      <a href="#wildlife">Wildlife</a>
      <a href="#packages">Packages</a>
      <a href="#village">Village Life</a>
      <a href="#journey">Journey</a>
      <a href="#faq">FAQ</a>
      <a href="booking.php" class="btn-nav">Plan My Trip</a>
    </nav>
    <div id="menuBtn" role="button" tabindex="0" aria-label="Open menu" aria-controls="navLinks"><span></span><span></span><span></span></div>
  </header>

  <main id="main">
  <!-- HERO -->
  <section id="home" class="hero" aria-label="Sundarban tiger safari">
    <div class="hero-roar-wrap">
      <div class="hero-bg"></div>
      <video aria-label="Royal Bengal tiger roaring in the Sundarbans" class="hero-video" id="heroVideo" autoplay muted loop playsinline webkit-playsinline disablepictureinpicture disableremoteplayback x-webkit-airplay="deny" preload="auto" poster="images/hero-tiger.jpg">
        <source src="videos/hero-tiger-roar.mp4" type="video/mp4" />
      </video>
    </div>
    <canvas id="fireflies" aria-hidden="true"></canvas>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <p class="eyebrow">Sundarban Tours · UNESCO World Heritage · West Bengal</p>
      <h1>Sundarban, Realm of the<br /><em>Royal Bengal Tiger</em></h1>
      <p class="sub" id="typing"></p>
      <div class="hero-btns">
        <a href="#packages" class="btn">Explore Journeys</a>
        <a href="#village" class="btn btn-ghost">▶ Village Stories</a>
      </div>
    </div>
    <div class="hero-card">
      <p>Next departure</p>
      <h4 id="nextDate"></h4><span>Only 6 seats left</span>
    </div>
    <button class="roar-btn waiting" id="roarBtn" type="button" data-cursor="Roar" aria-label="Play the tiger roar">
      <span class="rb-ic">🐅</span><span class="rb-txt">TAP TO HEAR THE ROAR</span>
      <span class="rb-bars"><i></i><i></i><i></i><i></i><i></i></span>
    </button>
    <a href="#tiger" class="scroll-down"><span></span></a>
  </section>

  <!-- MARQUEE -->
  <div class="marquee">
    <div class="track">
      <span>🐅 Tiger Safaris</span><span>🛶 River Cruises</span><span>🏡 Village Homestays</span><span>🍯 Honey
        Collectors</span><span>🌅 Golden Sunsets</span><span>🦜 260+ Bird Species</span>
      <span>🐅 Tiger Safaris</span><span>🛶 River Cruises</span><span>🏡 Village Homestays</span><span>🍯 Honey
        Collectors</span><span>🌅 Golden Sunsets</span><span>🦜 260+ Bird Species</span>
    </div>
  </div>

  <!-- STATS -->
  <section class="stats">
    <div class="stat reveal">
      <p class="count" data-target="10000">0</p>
      <p>sq km of mangroves</p>
    </div>
    <div class="stat reveal">
      <p class="count" data-target="100">0</p>
      <p>wild tigers</p>
    </div>
    <div class="stat reveal">
      <p class="count" data-target="260">0</p>
      <p>bird species</p>
    </div>
    <div class="stat reveal">
      <p class="count" data-target="5000">0</p>
      <p>happy explorers</p>
    </div>
  </section>

  <!-- TIGER SPOTLIGHT -->
  <!-- <section id="tiger" class="tiger">
    <div class="tiger-img reveal-left">
      <img width="1200" height="1504" decoding="async" loading="lazy" src="images/tiger-swimming.jpg" alt="Royal Bengal tiger swimming in the Sundarbans" />
      <div class="float-badge">The only tigers<br />that swim the tides</div>
    </div>
    <div class="tiger-text reveal-right">
      <p class="eyebrow dark">The Legend</p>
      <h2>King of the<br /><em>Mangroves</em></h2>
      <p>The Sundarbans tiger is unlike any other on Earth. It swims across wide tidal rivers, hunts in salty forests
        and moves through the mangroves like a ghost. Seeing one is rare, and that makes every moment unforgettable.</p>
      <div class="facts">
        <div>
          <h3>8 km</h3>
          <p>Can swim in one go</p>
        </div>
        <div>
          <h3>4</h3>
          <p>Watchtowers we visit</p>
        </div>
        <div>
          <h3>95%</h3>
          <p>Guests spot pugmarks</p>
        </div>
      </div>
      <a href="#packages" class="btn">Join a Tiger Trail</a>
    </div>
  </section> -->

  <!-- WILDLIFE -->
  <section id="wildlife" class="section wildlife">
    <p class="eyebrow center">Meet the Residents</p>
    <h2 class="title light">The <em>Wild Ones</em> of Sundarban</h2>
    <p class="lead">Beyond the tiger, the mangroves are alive with rare and remarkable creatures. Hover over each one to
      learn its story.</p>
    <div class="filters">
      <button class="on" data-f="all">All</button>
      <button data-f="land">Land</button>
      <button data-f="water">Water</button>
      <button data-f="tree">Trees</button>
    </div>
    <div class="animals">
      <article class="animal reveal" data-type="land">
        <img width="1008" height="1264" decoding="async" loading="lazy" src="images/animal-deer.jpg" alt="Spotted deer in Sundarbans" />
        <span class="status ok">Common</span>
        <div class="a-info"><small>চিত্রা হরিণ · Chital</small>
          <h3>Spotted Deer</h3>
          <p>The tiger's favourite prey. Herds gather near watchtower ponds at dawn.</p>
        </div>
      </article>
      <article class="animal reveal" data-type="water">
        <img width="1008" height="1264" decoding="async" loading="lazy" src="images/animal-crocodile.jpg" alt="Saltwater crocodile" />
        <span class="status vu">Protected</span>
        <div class="a-info"><small>নোনা জলের কুমির</small>
          <h3>Saltwater Crocodile</h3>
          <p>The world's largest reptile, up to 6 m long, basking on muddy banks.</p>
        </div>
      </article>
      <article class="animal reveal" data-type="water">
        <img width="1008" height="1264" decoding="async" loading="lazy" src="images/animal-dolphin.jpg" alt="Irrawaddy dolphin" />
        <span class="status en">Endangered</span>
        <div class="a-info"><small>ইরাবতী ডলফিন</small>
          <h3>Irrawaddy Dolphin</h3>
          <p>A shy, round-headed dolphin that surfaces quietly in the wide rivers.</p>
        </div>
      </article>
      <article class="animal reveal" data-type="tree">
        <img width="1008" height="1264" decoding="async" loading="lazy" src="images/animal-monkey.jpg" alt="Rhesus macaque" />
        <span class="status ok">Common</span>
        <div class="a-info"><small>বানর · Rhesus Macaque</small>
          <h3>Rhesus Macaque</h3>
          <p>Clever troops that drop leaves for deer below, a true forest partnership.</p>
        </div>
      </article>
      <article class="animal reveal" data-type="land">
        <img width="1008" height="1264" decoding="async" loading="lazy" src="images/animal-fishingcat.jpg" alt="Fishing cat" />
        <span class="status vu">Vulnerable</span>
        <div class="a-info"><small>মেছো বিড়াল · West Bengal's State Animal</small>
          <h3>Fishing Cat</h3>
          <p>A wild cat that loves water and scoops fish out with its paws.</p>
        </div>
      </article>
      <article class="animal reveal" data-type="land">
        <img width="1008" height="1264" decoding="async" loading="lazy" src="images/animal-monitor.jpg" alt="Water monitor lizard" />
        <span class="status ok">Protected</span>
        <div class="a-info"><small>গোসাপ · Water Monitor</small>
          <h3>Water Monitor</h3>
          <p>A prehistoric-looking lizard that swims, climbs and patrols the mud.</p>
        </div>
      </article>
    </div>
  </section>

   <!-- FOREST WONDERS -->
  <section id="forest" class="forest">
    <div class="forest-head">
      <div>
        <p class="eyebrow">Landscapes</p>
        <h2 class="title left">Forest <em>Wonders</em></h2>
      </div>
    </div>
    <div class="f-track" id="fTrack">
      <figure class="f-card active"><img width="1600" height="1008" decoding="async" loading="lazy" src="images/forest-misty-creek.jpg" alt="Misty creek" />
        <figcaption><span>01 / 15</span>
          <h3>Misty Creeks</h3>
          <p>Silent dawn channels wrapped in fog and golden light.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1920" height="1088" decoding="async" loading="lazy" src="images/forest-river-sunrise.jpg" alt="Sunrise over a Sundarban river" />
        <figcaption><span>02 / 15</span>
          <h3>Golden River Dawn</h3>
          <p>A lone country boat drifts out as the sun rises over the mangroves.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1600" height="1008" decoding="async" src="images/forest-aerial.jpg" alt="Aerial view" loading="lazy" />
        <figcaption><span>03 / 15</span>
          <h3>Rivers from Above</h3>
          <p>Hundreds of rivers weaving through emerald islands.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1920" height="1088" decoding="async" src="images/forest-green-tunnel.jpg" alt="Green mangrove creek tunnel" loading="lazy" />
        <figcaption><span>04 / 15</span>
          <h3>Emerald Tunnels</h3>
          <p>Sun rays slip through sundari trees onto mirror-still creeks.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1600" height="1008" decoding="async" src="images/forest-roots.jpg" alt="Mangrove roots" loading="lazy" />
        <figcaption><span>05 / 15</span>
          <h3>Breathing Roots</h3>
          <p>Roots that rise from the mud to breathe, home to red crabs.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1920" height="1088" decoding="async" src="images/forest-red-crabs.jpg" alt="Red crabs on mudflats" loading="lazy" />
        <figcaption><span>06 / 15</span>
          <h3>Red Crab Carpets</h3>
          <p>At low tide the mudflats turn scarlet with thousands of crabs.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1920" height="1088" decoding="async" src="images/forest-kingfisher.jpg" alt="Stork-billed kingfisher" loading="lazy" />
        <figcaption><span>07 / 15</span>
          <h3>Jewels of the Delta</h3>
          <p>Kingfishers flash blue over the creeks; over 250 bird species live here.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1920" height="1088" decoding="async" src="images/forest-egrets.jpg" alt="Egrets flying over the river" loading="lazy" />
        <figcaption><span>08 / 15</span>
          <h3>Wings over Water</h3>
          <p>Flocks of egrets skim the rivers between mangrove islands.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1600" height="1008" decoding="async" src="images/forest-watchtower.jpg" alt="Watchtower" loading="lazy" />
        <figcaption><span>09 / 15</span>
          <h3>Watchtowers</h3>
          <p>Climb above the canopy and wait for the tiger.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1920" height="1088" decoding="async" src="images/forest-honey.jpg" alt="Sundarban honey collector" loading="lazy" />
        <figcaption><span>10 / 15</span>
          <h3>Wild Honey Hunters</h3>
          <p>Brave mouli collectors bring home the forest's famous golden honey.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1920" height="1088" decoding="async" src="images/forest-bonbibi-shrine.jpg" alt="Bonbibi forest shrine" loading="lazy" />
        <figcaption><span>11 / 15</span>
          <h3>Bonbibi's Blessing</h3>
          <p>Every journey begins at the shrine of Bonbibi, guardian of the forest.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1920" height="1088" decoding="async" src="images/forest-sunset-river.jpg" alt="Fishing boat at sunset" loading="lazy" />
        <figcaption><span>12 / 15</span>
          <h3>Fire on the Water</h3>
          <p>Fishermen cast their nets as the sky burns over the delta.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1920" height="1088" decoding="async" src="images/forest-sea-mouth.jpg" alt="Mangrove island meeting the sea" loading="lazy" />
        <figcaption><span>13 / 15</span>
          <h3>Where Forest Meets Sea</h3>
          <p>The mangroves end where the Bay of Bengal begins.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1600" height="1008" decoding="async" src="images/forest-monsoon.jpg" alt="Monsoon storm" loading="lazy" />
        <figcaption><span>14 / 15</span>
          <h3>Monsoon Magic</h3>
          <p>Thunder, light and rain over the endless delta.</p>
        </figcaption>
      </figure>
      <figure class="f-card"><img width="1920" height="1088" decoding="async" src="images/forest-fireflies-night.jpg" alt="Fireflies under the Milky Way" loading="lazy" />
        <figcaption><span>15 / 15</span>
          <h3>Firefly Nights</h3>
          <p>Under the Milky Way, the mangroves glitter with fireflies.</p>
        </figcaption>
      </figure>
    </div>
    <div class="arrows"><button type="button" id="prevF" aria-label="Previous photo">←</button><button id="nextF" aria-label="Next photo">→</button></div>
    <div class="f-dots" id="fDots"></div>
    <div class="f-bar"><span id="fBar"></span></div>
  </section>

   <!-- PACKAGES -->
  <section id="packages" class="section rooms">
    <p class="eyebrow center">Stay · Explore · Experience</p>
    <h2 class="title light">Tour <em>Packages</em></h2>
    <p class="lead">Every package includes your resort, your room, boat safaris, meals, guide and forest permits. Pick your
      adventure, we handle the rest.</p>
    <div class="filters room-filters">
      <button class="on" data-r="all">All Packages</button>
      <button data-r="luxury">✦ Luxury</button>
      <button data-r="budget">♥ Affordable</button>
      <button data-r="village">🏡 Village</button>
    </div>
    <div class="room-grid pk-grid">
      <?php foreach (all_packages(true) as $p) echo package_card($p); ?>
    </div>
    <p class="pk-note">Prices per person on twin sharing · Kolkata pickup available on request · <a href="/packages/" class="room-btn">Compare all packages →</a></p>
  </section>
  <div id="lightbox"><span id="closeLb" role="button" aria-label="Close photo">✕</span><img id="lbImg" alt="" /></div>

   <!-- VILLAGE LIFE -->
  <section id="village" class="village">
    <div class="village-hero reveal">
      <img width="1600" height="1008" decoding="async" loading="lazy" src="images/village-life.jpg" alt="Village life in the Sundarbans" />
      <div class="village-caption">
        <p class="eyebrow">Beyond the Forest</p>
        <h2>Live the <em>Village Life</em></h2>
        <p>Mud houses, palm trees, fresh fish drying in the sun and children laughing by the pond. Step into the warm
          heart of the Sundarbans.</p>
      </div>
    </div>
    <div class="village-grid">
      <div class="v-item reveal"><span>01</span>
        <h3>Homestays</h3>
        <p>Sleep in a traditional mud house with a local family.</p>
      </div>
      <div class="v-item reveal"><span>02</span>
        <h3>Cook & Eat</h3>
        <p>Learn to make fish curry, shukto and pitha on a clay oven.</p>
      </div>
      <div class="v-item reveal"><span>03</span>
        <h3>Honey Hunters</h3>
        <p>Hear the brave stories of the mouals who collect wild honey.</p>
      </div>
      <div class="v-item reveal"><span>04</span>
        <h3>Fishing Trips</h3>
        <p>Sail with fishermen at sunset in a wooden country boat.</p>
      </div>
    </div>
    <div class="village-wide reveal">
      <img width="1600" height="1008" decoding="async" loading="lazy" src="images/village-boat-sunset.jpg" alt="Fishermen boat at sunset" />
      <blockquote>"In the Sundarbans, the river is our road, the forest is our mother."<cite>— Local saying</cite>
      </blockquote>
    </div>
  </section>

    <!-- AERIAL BANNER -->
  <section class="aerial">
    <div class="aerial-text reveal">
      <p class="eyebrow">10,000 sq km · 102 islands · 1 forest</p>
      <h2>A Forest That <em>Breathes</em><br />With the Tides</h2>
    </div>
  </section>



  <!-- EXPERIENCES -->
  <section class="section soft">
    <p class="eyebrow center dark">Curated Experiences</p>
    <h2 class="title">Moments Made for <em>You</em></h2>
    <div class="cards">
      <div class="card tilt reveal">
        <div class="icon">🚤</div>
        <h3>River Safari</h3>
        <p>Glide through silent creeks as the forest wakes around you.</p>
      </div>
      <div class="card tilt reveal">
        <div class="icon">🐅</div>
        <h3>Tiger Watchtowers</h3>
        <p>Sajnekhali, Sudhanyakhali, Dobanki and Netidhopani.</p>
      </div>
      <div class="card tilt reveal">
        <div class="icon">🦜</div>
        <h3>Bird Watching</h3>
        <p>Kingfishers, sea eagles and herons with an expert naturalist.</p>
      </div>
      <div class="card tilt reveal">
        <div class="icon">🎶</div>
        <h3>Folk Nights</h3>
        <p>Bonbibi pala gaan and Jhumur dance under the stars.</p>
      </div>
    </div>
  </section>


  <!-- JOURNEY TIMELINE -->
  <section id="journey" class="section">
    <p class="eyebrow center dark">Sample Itinerary</p>
    <h2 class="title">Your <em>3-Day</em> Journey</h2>
    <div class="timeline">
      <div class="t-item reveal">
        <div class="t-dot"></div>
        <h4>Day 1 · Into the Wild</h4>
        <p>Pickup from Kolkata, drive to Godkhali, boat to your eco resort. Evening village walk and folk music.</p>
      </div>
      <div class="t-item reveal">
        <div class="t-dot"></div>
        <h4>Day 2 · Tiger Country</h4>
        <p>Full day cruise through core forest, Sajnekhali and Dobanki watchtowers, canopy walk, sunset on deck.</p>
      </div>
      <div class="t-item reveal">
        <div class="t-dot"></div>
        <h4>Day 3 · Village & Farewell</h4>
        <p>Sunrise birding, honey collector stories, cooking session with a local family, return to Kolkata.</p>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS -->
  <section class="section">
    <p class="eyebrow center dark">Traveller Stories</p>
    <h2 class="title">Loved by <em>Explorers</em></h2>
    <div class="slider">
      <div class="slide active">
        <div class="stars">★★★★★</div>
        <p>"A tiger swam across the river right in front of our boat. I still get goosebumps!"</p>
        <h4>Priya S. · Kolkata</h4>
      </div>
      <div class="slide">
        <div class="stars">★★★★★</div>
        <p>"The village homestay was the soul of our India trip. We cried when we left."</p>
        <h4>James & Emma · London</h4>
      </div>
      <div class="slide">
        <div class="stars">★★★★★</div>
        <p>"Professional, safe and pure magic. The sunset with the fishermen was unreal."</p>
        <h4>Rahul M. · Bengaluru</h4>
      </div>
    </div>
    <div class="dots"></div>
  </section>

  <!-- FAQ -->
  <section id="faq" class="section soft faq">
    <p class="eyebrow center dark">Good to Know</p>
    <h2 class="title">Sundarban Trip <em>FAQs</em></h2>
    <div class="faq-list">
      <details class="reveal" open>
        <summary><h3>What is the best time to visit the Sundarbans?</h3></summary>
        <p>September to March is the best season. The weather is cool and dry, boat safaris run every day and wildlife sightings are most frequent. April to June is hot, and July to August brings heavy monsoon rain.</p>
      </details>
      <details class="reveal">
        <summary><h3>How do I reach the Sundarbans from Kolkata?</h3></summary>
        <p>Most trips start from Kolkata. You drive about 3 hours to Godkhali or Sonakhali jetty, then take a boat to your resort. We offer Kolkata pickup and drop on request with every package.</p>
      </details>
      <details class="reveal">
        <summary><h3>How much does a Sundarban tour package cost?</h3></summary>
        <p>Our affordable packages start at ₹2,499 per person for 1 night and 2 days. Popular 2 night, 3 day trips cost ₹3,999 to ₹7,999, and luxury houseboat and pool villa stays range from ₹14,999 to ₹19,999 per person.</p>
      </details>
      <details class="reveal">
        <summary><h3>Will I see a Royal Bengal tiger?</h3></summary>
        <p>Tigers live wild in about 10,000 sq km of mangroves, so sightings are never guaranteed. Our routes cover the best watchtowers and creeks, and you will almost always see crocodiles, spotted deer, monitor lizards, dolphins and many birds.</p>
      </details>
      <details class="reveal">
        <summary><h3>What is included in the packages?</h3></summary>
        <p>Every package includes your stay, boat safaris, meals, a local guide and forest permits. Kolkata transfers can be added on request.</p>
      </details>
      <details class="reveal">
        <summary><h3>Is the Sundarbans safe for families and children?</h3></summary>
        <p>Yes. All safaris are by boat with trained crew and life jackets, and visitors are not allowed to walk inside the core forest. Our Family Wild Weekend package is designed for children.</p>
      </details>
    </div>
  </section>


  </main>

  <footer>
    <div class="f-grid">
      <div><a href="#home" class="logo">Sundarban<span>.</span></a>
        <p>Authentic, responsible journeys into the world's largest mangrove forest.</p>
      </div>
      <div>
        <h4>Explore</h4><a href="booking.html">Book a Trip</a><a href="/packages/">All Packages</a><a href="#tiger">The Tiger</a><a href="#village">Village Life</a><a
          href="#packages">Packages</a><a href="#wildlife">Wildlife</a><a href="#faq">FAQ</a>
      </div>
      <div>
        <h4>Contact</h4>
        <address>
          <p>📍 <?= e(ADDRESS_TEXT) ?></p>
          <p>📞 <a href="tel:<?= e(PHONE_TEL) ?>"><?= e(PHONE_DISPLAY) ?></a></p>
          <p>✉️ <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></p>
        </address>
      </div>
    </div>
    <p class="copy">© <?= date('Y') ?> <?= e(SITE_NAME) ?> · Travel responsibly, protect the tiger 🌿</p>
  </footer>

  <a href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>" class="whatsapp" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">💬</a>
  <button id="toTop" aria-label="Back to top">↑</button>
  <script src="script.js" defer></script>
</body>

</html>