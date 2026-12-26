<?php
/**
 * Altahawi International — theme functions.
 *
 * SEO metadata (titles, descriptions, keyword taxonomy, JSON-LD),
 * native contact form routed to info@directlylisted.com,
 * WhatsApp floating connect (+1 949-529-2500),
 * and one-time setup on theme activation.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once get_template_directory() . '/inc/seo-keywords.php';
require_once get_template_directory() . '/inc/page-content.php';

/* ------------------------------------------------------------
 * Content ships with the theme: on the first visit after this
 * theme version lands, create/update every site page (About,
 * Gallery, Sitemap, etc.), set the front page, flush permalinks.
 * No separate import or restore script needed.
 * ---------------------------------------------------------- */
define( 'ALTAHAWI_CONTENT_VER', '9.3' );
add_action( 'wp_loaded', function () {
	if ( get_option( 'altahawi_content_ver' ) !== ALTAHAWI_CONTENT_VER
		&& function_exists( 'altahawi_sync_pages' ) ) {
		update_option( 'altahawi_content_ver', ALTAHAWI_CONTENT_VER ); // guard against re-entry
		altahawi_sync_pages();
	}
}, 5 );

/* ------------------------------------------------------------
 * Constants
 * ---------------------------------------------------------- */
define( 'ALTAHAWI_CONTACT_EMAIL', 'info@directlylisted.com' );
define( 'ALTAHAWI_WHATSAPP_E164', '19495292500' );          // +1 949-529-2500
define( 'ALTAHAWI_WHATSAPP_DISPLAY', '+1 949-529-2500' );
define( 'ALTAHAWI_SITE_NAME', 'Andy Altahawi' );
define( 'ALTAHAWI_TAGLINE', 'International Advisory & Cross-Border Capital Markets Counsel' );

/* ------------------------------------------------------------
 * Google Search Console ownership verification.
 * Serves the verification response at /google22e8f855b2546f59.html
 * so the property stays verified even if the physical file is
 * ever removed from public_html.
 * ---------------------------------------------------------- */
add_action( 'init', function () {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? strtok( $_SERVER['REQUEST_URI'], '?' ) : '';
	$path = untrailingslashit( $path );

	if ( $path === '/google22e8f855b2546f59.html' ) {
		header( 'Content-Type: text/html; charset=UTF-8' );
		echo 'google-site-verification: google22e8f855b2546f59.html';
		exit;
	}

	// Friendly admin entrance: andyaltahawi.com/admin -> WordPress login.
	if ( $path === '/admin' ) {
		wp_safe_redirect( wp_login_url() );
		exit;
	}
} );

/* ------------------------------------------------------------
 * Theme setup
 * ---------------------------------------------------------- */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'altahawi-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600&display=swap',
		array(), null
	);
	wp_enqueue_style( 'altahawi-style', get_stylesheet_uri(), array( 'altahawi-fonts' ), '1.2.1' );
} );

/* ------------------------------------------------------------
 * SEO: per-page titles & descriptions
 * ---------------------------------------------------------- */
function altahawi_seo_map() {
	return array(
		'home' => array(
			'title' => 'Andy Altahawi — International Attorney & Capital Markets Consultant | NYSE & NASDAQ Direct Listings',
			'desc'  => 'Andy Altahawi combines 30+ years of senior U.S. investment banking with a four-decade international legal practice: NYSE and NASDAQ direct listings, Regulation A+, cross-border M&A, and international commercial arbitration.',
		),
		'about' => array(
			'title' => 'About Andy Altahawi — Veteran Investment Banker & International Attorney',
			'desc'  => 'From Senior Vice President at Prudential Securities to founder of Adamson Brothers (FINRA CRD #46684), Andy Altahawi has guided hundreds of companies to the public markets while maintaining an international legal practice since 1988.',
		),
		'international-advisory' => array(
			'title' => 'International Advisory & Cross-Border Law Practice | Andy Altahawi',
			'desc'  => 'Cross-border M&A, international commercial arbitration, investor-state disputes, public international law, and multijurisdictional litigation strategy — international legal counsel for issuers, boards, and sovereign-facing matters.',
		),
		'direct-nasdaq-listings' => array(
			'title' => 'Direct NASDAQ Listings — Go Public Without an IPO | Andy Altahawi',
			'desc'  => 'NASDAQ direct listing advisory: requirements, qualification, listing readiness, and execution. Avoid IPO underpricing and lock-ups; access the public markets on your own terms with a veteran NASDAQ listing advisor.',
		),
		'direct-nyse-listings' => array(
			'title' => 'Direct NYSE Listings — Requirements & Advisory | Andy Altahawi',
			'desc'  => 'NYSE direct listing advisory for U.S. and international issuers: market-value and shareholder requirements, exchange qualification, and cross-border structuring for a New York Stock Exchange direct listing.',
		),
		'equity-line-facility' => array(
			'title' => 'Equity Line Facility (ELOC) — Post-Listing Capital up to $750M | Andy Altahawi',
			'desc'  => 'Flexible post-listing equity financing: institutional equity line facilities of up to $750 million for newly listed and established public companies, structured and negotiated by a veteran capital markets consultant.',
		),
		'record' => array(
			'title' => 'Record and Regulatory History — Andy Altahawi',
			'desc'  => 'The complete, source-linked record of Andy Altahawi\'s four-decade career in international law and U.S. capital markets, including a full and direct account of the 2018–2019 Longfin matter and its resolution.',
		),
		'longfin-statement' => array(
			'title' => 'The Longfin Matter — Andy Altahawi\'s Statement',
			'desc'  => 'Andy Altahawi\'s direct statement on the 2018–2019 SEC Longfin matter: the facts, the precise scope of the 2019 resolution, why he settled, and his position following the SEC\'s 2026 rescission of the no-deny policy.',
		),
		'faq' => array(
			'title' => 'Frequently Asked Questions — Andy Altahawi',
			'desc'  => 'Direct answers to the questions asked most about Andy Altahawi: who he is, his education and credentials, the Prudential Securities and Adamson Brothers years, his regulatory history including the Longfin matter, and how to reach him.',
		),
		'contact' => array(
			'title' => 'Contact Andy Altahawi — International Advisory & Listings Consultation',
			'desc'  => 'Request a confidential consultation on NYSE/NASDAQ listings, cross-border transactions, or international arbitration. Reach Andy Altahawi by email or WhatsApp at +1 949-529-2500.',
		),
		'gallery' => array(
			'title' => 'Gallery — Andy Altahawi in Photographs',
			'desc'  => 'Photographs of Andy Altahawi at work across the world\'s financial capitals: the Nasdaq MarketSite, Wall Street and the New York Stock Exchange, boardrooms, and the Gulf.',
		),
		'sitemap' => array(
			'title' => 'Sitemap — andyaltahawi.com',
			'desc'  => 'Every page on andyaltahawi.com: international advisory, NYSE and NASDAQ direct listings, equity line facilities, the regulatory record, gallery, and contact.',
		),
	);
}

function altahawi_current_seo() {
	$map = altahawi_seo_map();
	if ( is_front_page() ) return $map['home'];
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( isset( $map[ $slug ] ) ) return $map[ $slug ];
	}
	return null;
}

add_filter( 'pre_get_document_title', function ( $title ) {
	$seo = altahawi_current_seo();
	return $seo ? $seo['title'] : $title;
} );

add_action( 'wp_head', function () {
	$seo  = altahawi_current_seo();
	$desc = $seo ? $seo['desc'] : get_bloginfo( 'description' );
	$kw   = implode( ', ', altahawi_seo_keywords() );
	$img  = get_template_directory_uri() . '/assets/img';

	// Site icon — the AA monogram, used by browser tabs and Google Search
	// results (Google requires a crawlable icon that is a multiple of 48px).
	echo '<link rel="icon" href="' . esc_url( $img . '/favicon.svg' ) . '" type="image/svg+xml">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $img . '/favicon-48.png' ) . '" sizes="48x48" type="image/png">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $img . '/favicon-96.png' ) . '" sizes="96x96" type="image/png">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $img . '/favicon-192.png' ) . '" sizes="192x192" type="image/png">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $img . '/favicon-180.png' ) . '">' . "\n";

	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta name="keywords" content="' . esc_attr( $kw ) . '">' . "\n";

	// Open Graph / Twitter
	$title = $seo ? $seo['title'] : wp_get_document_title();
	$url   = is_front_page() ? home_url( '/' ) : get_permalink();
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( ALTAHAWI_SITE_NAME ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( get_template_directory_uri() . '/assets/img/hero-finance.webp' ) . '">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";

	altahawi_json_ld();
}, 1 );

/* ------------------------------------------------------------
 * SEO: JSON-LD structured data (Person, LegalService, WebSite)
 * ---------------------------------------------------------- */
function altahawi_json_ld() {
	$home = home_url( '/' );
	$kw   = altahawi_seo_keywords();

	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'Person',
				'@id'         => $home . '#andy-altahawi',
				'name'        => 'Andy Altahawi',
				'jobTitle'    => 'International Attorney, Investment Banker & Capital Markets Consultant',
				'description' => 'International attorney (since 1988) and veteran U.S. investment banker advising on NYSE and NASDAQ listings, direct listings, Regulation A+, cross-border M&A, and international commercial arbitration.',
				'url'         => $home,
				'image'       => get_template_directory_uri() . '/assets/img/andy-altahawi.jpg',
				'worksFor'    => array( '@id' => $home . '#org' ),
				'alumniOf'    => array(
					array( '@type' => 'CollegeOrUniversity', 'name' => 'Cairo University Law School' ),
					array( '@type' => 'CollegeOrUniversity', 'name' => 'University of Szeged' ),
				),
				'knowsAbout'  => array(
					'NYSE direct listings', 'NASDAQ direct listings',
					'Regulation A+', 'Regulation D', 'Regulation S', 'SEC compliance',
					'Cross-border mergers and acquisitions', 'International commercial arbitration',
					'Investor-state disputes', 'Public international law',
					'Equity line facilities', 'Corporate governance',
				),
				'sameAs'      => array(
					'https://x.com/andyaltahawi',
				),
			),
			array(
				'@type'       => 'LegalService',
				'@id'         => $home . '#org',
				'name'        => 'Adamson Brothers Corp.',
				'address' => array( '@type' => 'PostalAddress', 'streetAddress' => '1621 Central Avenue', 'addressLocality' => 'Cheyenne', 'addressRegion' => 'WY', 'postalCode' => '82001', 'addressCountry' => 'US' ),
				'description' => 'Capital markets advisory and international legal practice: exchange listing readiness, direct listing advisory, Regulation A+ and registered offering preparation, and cross-border structuring for issuers entering U.S. markets.',
				'disambiguatingDescription' => 'Advisory and consulting services only. Not a registered broker-dealer, investment adviser, or funding portal; does not provide investment, legal (U.S.), or tax advice, and does not offer or sell securities. Guidance touching on U.S. legal matters is provided in coordination with affiliated U.S.-admitted securities attorneys.',
				'serviceType' => array(
					'NYSE and NASDAQ listing readiness and qualification advisory',
					'Direct listing advisory',
					'Regulation A+ and registered offering preparation',
					'Equity line facility introductions and negotiation support',
					'Cross-border corporate structuring',
					'International commercial arbitration counsel',
					'Corporate governance advisory',
				),
				'url'         => $home,
				'logo'        => array(
					'@type'  => 'ImageObject',
					'url'    => get_template_directory_uri() . '/assets/img/favicon-512.png',
					'width'  => 512,
					'height' => 512,
				),
				'image'       => get_template_directory_uri() . '/assets/img/favicon-512.png',
				'founder'     => array( '@id' => $home . '#andy-altahawi' ),
				'foundingDate' => '1998',
				'areaServed'  => 'Worldwide',
				'email'       => ALTAHAWI_CONTACT_EMAIL,
				'telephone'   => '+1-949-529-2500',
				'knowsLanguage' => array( 'en', 'ar' ),
			),
			array(
				'@type'       => 'WebSite',
				'@id'         => $home . '#website',
				'url'         => $home,
				'name'        => ALTAHAWI_SITE_NAME . ' — ' . ALTAHAWI_TAGLINE,
				'publisher'   => array( '@id' => $home . '#andy-altahawi' ),
				'keywords'    => implode( ', ', $kw ),
				'inLanguage'  => 'en-US',
			),
		),
	);

	// Per-service Service nodes on the practice pages — machine-readable
	// description of what the practice does (and does not do).
	$services = array(
		'international-advisory' => 'International advisory and cross-border legal practice: cross-border M&A, international commercial arbitration, investor-state disputes, public international law, and multijurisdictional litigation strategy.',
		'direct-nasdaq-listings' => 'Advisory services for NASDAQ direct listings: listing readiness, registration statement strategy, exchange qualification, and cross-border structuring for international issuers.',
		'direct-nyse-listings'   => 'Advisory services for NYSE direct listings: eligibility assessment, exchange application and qualification management, and preparation for the opening trade.',
		'equity-line-facility'   => 'Introductions to unaffiliated institutional equity line (ELOC) providers and advisory support on terms, registration coordination, and exchange compliance. Not an offer of financing or securities.',
	);
	if ( is_page( array_keys( $services ) ) ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$graph['@graph'][] = array(
			'@type'       => 'Service',
			'@id'         => get_permalink() . '#service',
			'name'        => get_the_title(),
			'description' => $services[ $slug ],
			'provider'    => array( '@id' => $home . '#org' ),
			'areaServed'  => 'Worldwide',
			'url'         => get_permalink(),
		);
	}

	// FAQPage markup on the FAQ page only (Google requires the marked-up
	// questions to be visible on the page — both come from altahawi_faq_items()).
	if ( is_page( 'faq' ) && function_exists( 'altahawi_faq_items' ) ) {
		$faq_entities = array();
		foreach ( altahawi_faq_items() as $faq_item ) {
			$faq_entities[] = array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $faq_item['q'] ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => trim( wp_strip_all_tags( $faq_item['a'] ) ),
				),
			);
		}
		$graph['@graph'][] = array(
			'@type'      => 'FAQPage',
			'@id'        => get_permalink() . '#faq',
			'url'        => get_permalink(),
			'name'       => get_the_title(),
			'about'      => array( '@id' => $home . '#andy-altahawi' ),
			'isPartOf'   => array( '@id' => $home . '#website' ),
			'mainEntity' => $faq_entities,
		);
	}

	// Page-level WebPage node with Person markup on the record pages.
	if ( is_page( array( 'record', 'longfin-statement' ) ) ) {
		$graph['@graph'][] = array(
			'@type'      => 'WebPage',
			'@id'        => get_permalink() . '#webpage',
			'url'        => get_permalink(),
			'name'       => get_the_title(),
			'about'      => array( '@id' => $home . '#andy-altahawi' ),
			'isPartOf'   => array( '@id' => $home . '#website' ),
			'datePublished' => get_the_date( 'c' ),
			'dateModified'  => get_the_modified_date( 'c' ),
		);
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}

/* ------------------------------------------------------------
 * Contact form — shortcode [altahawi_contact_form]
 * Sends to info@directlylisted.com via wp_mail.
 * ---------------------------------------------------------- */
add_shortcode( 'altahawi_contact_form', function () {
	$out = '';

	if ( isset( $_GET['sent'] ) && $_GET['sent'] === '1' ) {
		$out .= '<div class="af-success">Thank you — your message has been received. Mr. Altahawi\'s office will respond promptly. For urgent matters, use WhatsApp at ' . esc_html( ALTAHAWI_WHATSAPP_DISPLAY ) . '.</div>';
	} elseif ( isset( $_GET['sent'] ) && $_GET['sent'] === '0' ) {
		$out .= '<div class="af-error">Something went wrong sending your message. Please email ' . esc_html( ALTAHAWI_CONTACT_EMAIL ) . ' directly, or reach us on WhatsApp at ' . esc_html( ALTAHAWI_WHATSAPP_DISPLAY ) . '.</div>';
	}

	$out .= '<form class="af-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	$out .= wp_nonce_field( 'altahawi_contact', 'af_nonce', true, false );
	$out .= '<input type="hidden" name="action" value="altahawi_contact">';
	$out .= '<p class="af-hp"><label>Leave this field empty <input type="text" name="af_company_site" value="" tabindex="-1" autocomplete="off"></label></p>';
	$out .= '<label for="af_name">Full Name *</label><input type="text" id="af_name" name="af_name" required>';
	$out .= '<label for="af_email">Email Address *</label><input type="email" id="af_email" name="af_email" required>';
	$out .= '<label for="af_phone">Phone / WhatsApp</label><input type="tel" id="af_phone" name="af_phone">';
	$out .= '<label for="af_topic">Area of Inquiry</label><select id="af_topic" name="af_topic">'
		. '<option>NASDAQ / NYSE Direct Listing</option>'
		. '<option>Regulation A+ / Registered Offering</option>'
		. '<option>Equity Line Facility (ELOC)</option>'
		. '<option>Cross-Border M&amp;A / International Advisory</option>'
		. '<option>International Arbitration / Disputes</option>'
		. '<option>Media / Press</option>'
		. '<option>Other</option>'
		. '</select>';
	$out .= '<label for="af_message">Message *</label><textarea id="af_message" name="af_message" required></textarea>';
	$out .= '<button type="submit" class="btn btn-gold">Request a Confidential Consultation</button>';
	$out .= '</form>';

	return $out;
} );

function altahawi_handle_contact() {
	if ( ! isset( $_POST['af_nonce'] ) || ! wp_verify_nonce( $_POST['af_nonce'], 'altahawi_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'sent', '0', wp_get_referer() ?: home_url( '/contact/' ) ) );
		exit;
	}
	// Honeypot: silently accept bots.
	if ( ! empty( $_POST['af_company_site'] ) ) {
		wp_safe_redirect( add_query_arg( 'sent', '1', wp_get_referer() ?: home_url( '/contact/' ) ) );
		exit;
	}

	$name    = sanitize_text_field( $_POST['af_name'] ?? '' );
	$email   = sanitize_email( $_POST['af_email'] ?? '' );
	$phone   = sanitize_text_field( $_POST['af_phone'] ?? '' );
	$topic   = sanitize_text_field( $_POST['af_topic'] ?? '' );
	$message = sanitize_textarea_field( $_POST['af_message'] ?? '' );

	if ( ! $name || ! is_email( $email ) || ! $message ) {
		wp_safe_redirect( add_query_arg( 'sent', '0', wp_get_referer() ?: home_url( '/contact/' ) ) );
		exit;
	}

	$domain  = wp_parse_url( home_url(), PHP_URL_HOST );
	$subject = '[andyaltahawi.com] ' . $topic . ' — ' . $name;
	$body    = "New inquiry from andyaltahawi.com\n\n"
		. "Name:    $name\n"
		. "Email:   $email\n"
		. "Phone:   $phone\n"
		. "Topic:   $topic\n\n"
		. "Message:\n$message\n";
	$headers = array(
		'From: Andy Altahawi Website <noreply@' . $domain . '>',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$ok = wp_mail( ALTAHAWI_CONTACT_EMAIL, $subject, $body, $headers );

	wp_safe_redirect( add_query_arg( 'sent', $ok ? '1' : '0', wp_get_referer() ?: home_url( '/contact/' ) ) );
	exit;
}
add_action( 'admin_post_altahawi_contact', 'altahawi_handle_contact' );
add_action( 'admin_post_nopriv_altahawi_contact', 'altahawi_handle_contact' );

/* ------------------------------------------------------------
 * WhatsApp connect — floating button on every page
 * ---------------------------------------------------------- */
function altahawi_whatsapp_url( $context = '' ) {
	$msg = 'Hello Mr. Altahawi — I would like to discuss ' . ( $context ?: 'a listing / advisory matter' ) . '.';
	return 'https://wa.me/' . ALTAHAWI_WHATSAPP_E164 . '?text=' . rawurlencode( $msg );
}

add_action( 'wp_footer', function () {
	$wa_url = esc_url( altahawi_whatsapp_url() );
	?>
	<div class="wa-widget">
		<div class="wa-card" id="wa-card" hidden>
			<div class="wa-card-head">
				<span class="wa-avatar">AA</span>
				<div>
					<strong>Andy Altahawi</strong>
					<span>International Advisory &middot; Listings</span>
				</div>
				<button class="wa-close" aria-label="Close">&times;</button>
			</div>
			<div class="wa-card-body">
				<p class="wa-bubble">Welcome. How can we assist with your listing, cross-border transaction, or dispute? Chat directly with our office on WhatsApp.</p>
				<p class="wa-number"><?php echo esc_html( ALTAHAWI_WHATSAPP_DISPLAY ); ?></p>
				<a class="wa-start" href="<?php echo $wa_url; ?>" target="_blank" rel="noopener">
					<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M16.04 3C9.42 3 4.05 8.36 4.05 14.97c0 2.11.55 4.16 1.6 5.97L4 29l8.25-1.61a12 12 0 0 0 3.79.62h.01c6.61 0 11.98-5.36 11.98-11.97C28.03 8.36 22.65 3 16.04 3zm0 21.87h-.01a9.9 9.9 0 0 1-3.47-.64l-.25-.1-4.9.96.99-4.77-.16-.26a9.87 9.87 0 0 1-1.52-5.27c0-5.47 4.46-9.92 9.94-9.92a9.86 9.86 0 0 1 9.93 9.93c0 5.47-4.46 9.92-9.93 9.92zm5.45-7.43c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.89 1.22 3.09.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/></svg>
					Start Chat on WhatsApp
				</a>
			</div>
		</div>
		<a class="wa-float" id="wa-float" href="<?php echo $wa_url; ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp (<?php echo esc_attr( ALTAHAWI_WHATSAPP_DISPLAY ); ?>)" aria-expanded="false">
			<span class="wa-pulse" aria-hidden="true"></span>
			<span class="wa-tip">WhatsApp <?php echo esc_html( ALTAHAWI_WHATSAPP_DISPLAY ); ?></span>
			<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M16.04 3C9.42 3 4.05 8.36 4.05 14.97c0 2.11.55 4.16 1.6 5.97L4 29l8.25-1.61a12 12 0 0 0 3.79.62h.01c6.61 0 11.98-5.36 11.98-11.97C28.03 8.36 22.65 3 16.04 3zm0 21.87h-.01a9.9 9.9 0 0 1-3.47-.64l-.25-.1-4.9.96.99-4.77-.16-.26a9.87 9.87 0 0 1-1.52-5.27c0-5.47 4.46-9.92 9.94-9.92a9.86 9.86 0 0 1 9.93 9.93c0 5.47-4.46 9.92-9.93 9.92zm5.45-7.43c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.89 1.22 3.09.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.58-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/></svg>
		</a>
	</div>
	<script>
	document.addEventListener('DOMContentLoaded', function () {
		var t = document.querySelector('.nav-toggle'), n = document.querySelector('.main-nav');
		if (t && n) t.addEventListener('click', function () { n.classList.toggle('open'); });

		// WhatsApp widget: first click opens the chat card; the Start Chat
		// button (and the plain link, if JS is unavailable) opens WhatsApp.
		var f = document.getElementById('wa-float'), c = document.getElementById('wa-card');
		if (f && c) {
			f.addEventListener('click', function (e) {
				e.preventDefault();
				var open = !c.hidden;
				c.hidden = open;
				f.setAttribute('aria-expanded', String(!open));
			});
			var x = c.querySelector('.wa-close');
			if (x) x.addEventListener('click', function () { c.hidden = true; f.setAttribute('aria-expanded', 'false'); });
		}
	});
	</script>
	<?php
} );

/* ------------------------------------------------------------
 * One-time setup on theme activation:
 * pretty permalinks + assign front page once content is imported.
 * ---------------------------------------------------------- */
add_action( 'after_switch_theme', function () {
	if ( get_option( 'permalink_structure' ) !== '/%postname%/' ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
	altahawi_assign_front_page();
} );

// Also try after the WXR import runs (import may happen after activation).
add_action( 'import_end', 'altahawi_assign_front_page' );

// Self-heal permalinks: force the pretty structure AND a hard rewrite-rule
// flush (rewrites .htaccess) once per theme version, on ANY request —
// front-end or admin — so simply visiting the site heals broken rules.
add_action( 'wp_loaded', function () {
	$ver = '1.2.1';
	if ( get_option( 'altahawi_flushed_ver' ) !== $ver
		|| get_option( 'permalink_structure' ) !== '/%postname%/' ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules( true );
		update_option( 'altahawi_flushed_ver', $ver );
	}
} );

// Bulletproof pretty-URL resolver: if WordPress fails to map a path like
// /contact/ to anything (broken or plain rewrite rules, import slug
// suffixes), resolve it to the matching published page directly — no
// redirect, no loop. Makes every page URL work regardless of rewrite state.
add_filter( 'request', function ( $vars ) {
	// Leave requests WordPress already resolved (or admin/feeds) alone.
	foreach ( array( 'pagename', 'page_id', 'p', 'name', 'attachment', 'feed', 's' ) as $k ) {
		if ( ! empty( $vars[ $k ] ) ) return $vars;
	}
	$req = trim( (string) strtok( $_SERVER['REQUEST_URI'] ?? '', '?' ), '/' );
	if ( $req === '' || strpos( $req, '.' ) !== false || strpos( $req, 'wp-' ) === 0 ) {
		return $vars;
	}
	$slug = basename( $req );
	foreach ( array_unique( array( $req, $slug, $slug . '-2' ) ) as $try ) {
		$page = get_page_by_path( $try );
		if ( $page && 'publish' === $page->post_status ) {
			return array( 'page_id' => $page->ID );
		}
	}
	return $vars;
} );

function altahawi_assign_front_page() {
	$front = get_page_by_path( 'home' );
	if ( $front ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front->ID );
	}
	update_option( 'blogname', ALTAHAWI_SITE_NAME );
	update_option( 'blogdescription', ALTAHAWI_TAGLINE );

	// Route all WordPress admin/system notifications to the Directly Listed
	// inbox, alongside the contact form which already sends there.
	update_option( 'admin_email', ALTAHAWI_CONTACT_EMAIL );
	delete_option( 'adminhash' ); // clear any pending change-confirmation

	// Make sure pretty permalinks are active and flushed.
	if ( get_option( 'permalink_structure' ) !== '/%postname%/' ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
}

/* ------------------------------------------------------------
 * Helper used in templates
 * ---------------------------------------------------------- */
function altahawi_asset( $file ) {
	return esc_url( get_template_directory_uri() . '/assets/img/' . $file );
}

/* ------------------------------------------------------------
 * AI-crawler guide: serve /llms.txt from the theme folder.
 * ---------------------------------------------------------- */
function aa_serve_llms_txt() {
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return;
	}
	$aa_path = trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ), '/' );
	if ( 'llms.txt' !== $aa_path ) {
		return;
	}
	$aa_file = get_template_directory() . '/llms.txt';
	if ( ! is_readable( $aa_file ) ) {
		return;
	}
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	readfile( $aa_file ); // phpcs:ignore
	exit;
}
add_action( 'init', 'aa_serve_llms_txt', 1 );
