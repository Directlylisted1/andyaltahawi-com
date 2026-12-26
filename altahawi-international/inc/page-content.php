<?php
/**
 * Site page content — generated from altahawi-content-import.xml.
 * altahawi_sync_pages() creates or updates every page (idempotent upsert),
 * sets the front page, and refreshes permalinks. functions.php runs it
 * once per ALTAHAWI_CONTENT_VER.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * FAQ — single source of truth.
 * Drives both the /faq/ page content (built in altahawi_sync_pages(), so bump
 * ALTAHAWI_CONTENT_VER after editing) and the FAQPage JSON-LD emitted by
 * altahawi_json_ld() in functions.php, which reads this array live. Answers
 * open with a one-sentence direct answer, then add depth; every fact here is
 * drawn from the About and Record pages — keep them consistent.
 */
function altahawi_faq_items() {
	return array(
		array(
			'q' => 'Who is Andy Altahawi?',
			'a' => '<p>Andy Altahawi is an international attorney and veteran U.S. investment banker who has spent four decades at the intersection of law and the capital markets. He began his U.S. investment banking career as a Senior Vice President at Prudential Securities (1994&ndash;1998), founded the broker-dealer Adamson Brothers in 1998, and has practiced international law since 1988. Today he advises companies on NYSE and NASDAQ direct listings, issuer-driven Regulation A+ and registered offering preparation, equity line facilities, cross-border M&amp;A, and international commercial arbitration. His full career is set out on the <a href="/about/">About page</a>.</p>',
		),
		array(
			'q' => 'Is Andy Altahawi an investment banker?',
			'a' => '<p>He built his career as one, and today he works as a capital markets consultant and listing advisor rather than as a registered securities professional. Mr. Altahawi served as Senior Vice President in the Investment Banking division of Prudential Securities from 1994 to 1998, then founded Adamson Brothers, an SEC- and FINRA-registered broker-dealer (CRD #46684) that operated from 1998 to 2007. In 2007 the firm wound down its broker-dealer operations and continued as a specialized capital markets advisory firm, which he leads today alongside his international legal practice.</p>',
		),
		array(
			'q' => 'What is Andy Altahawi\'s education?',
			'a' => '<p>Mr. Altahawi holds a Bachelor of Civil Law from Cairo University Law School (1986) and a Doctor of Philosophy (Ph.D.) in Finance from the University of Szeged. He is admitted as a Supreme Court attorney &mdash; admitted to the Bar in 1988 &mdash; with reciprocal practice rights in additional jurisdictions, and works regularly as co-counsel alongside U.S.-admitted attorneys.</p>',
		),
		array(
			'q' => 'What did Andy Altahawi do at Prudential Securities?',
			'a' => '<p>From 1994 to 1998, Mr. Altahawi was a Senior Vice President in the Investment Banking division of Prudential Securities, then one of the country\'s leading full-service investment banks. He led and supported public offerings, private placements, mergers and acquisitions, road shows, and structured corporate finance assignments, working during the tenure of Hardwick “Wick” Simmons, then President and CEO of Prudential Securities and later Chairman and CEO of Nasdaq. His work placed him at the center of headline equity offerings of the 1990s, including the Cali Realty IPO and follow-on transactions, along with REIT, technology, and growth-company financings.</p>',
		),
		array(
			'q' => 'Is Andy Altahawi registered with FINRA or the SEC today?',
			'a' => '<p>No &mdash; his current work is advisory and consulting, which does not require registration. Mr. Altahawi held FINRA registrations from 1994, spanning the Series 3, 4, 6, 7, 24, 55, 63, 65, and 79 examinations, during his years at Prudential Securities and Adamson Brothers; the firm wound down its broker-dealer operations in 2007. Adamson Brothers today is an advisory firm &mdash; not a registered broker-dealer, investment adviser, or funding portal &mdash; and guidance touching on U.S. legal matters is provided in coordination with U.S.-admitted securities attorneys. The time-limited restrictions from the 2019 SEC resolution ended in June 2024, since when he has been fully eligible to reapply for association with regulated entities.</p>',
		),
		array(
			'q' => 'What is Andy Altahawi\'s regulatory history?',
			'a' => '<p>There is one regulatory matter in his four-decade career: the 2018&ndash;2019 SEC civil action concerning Longfin Corp., which he resolved by consent in June 2019 without admitting or denying the allegations. His registered career from 1994 was otherwise free of customer complaints, and Adamson Brothers, throughout its operation as a FINRA-registered broker-dealer, was never the subject of a customer complaint or a regulatory citation. The record, with primary sources, is published at <a href="/record/">Record &amp; Regulatory History</a>.</p>',
		),
		array(
			'q' => 'What was the Longfin matter and what was Andy Altahawi\'s role?',
			'a' => '<p>In 2017, Mr. Altahawi served as the outside listing advisor to Longfin Corp. in connection with its issuer-driven Regulation A+ offering and NASDAQ listing &mdash; an advisory role the SEC\'s own pleadings acknowledge. In 2018 the SEC filed a civil enforcement action naming the company, its CEO, and several individuals including Mr. Altahawi; he resolved it by consent in June 2019, without admitting or denying the allegations, agreeing to pay approximately $24 million and to two time-limited restrictions that both expired in June 2024. The action was civil; nothing about it was criminal. His direct statement is at <a href="/record/longfin-statement/">The Longfin Matter &mdash; Statement</a>.</p>',
		),
		array(
			'q' => 'Has Andy Altahawi ever had a customer complaint or FINRA citation?',
			'a' => '<p>No. Mr. Altahawi\'s registered career from 1994 was free of customer complaints, and Adamson Brothers, throughout its operation as a FINRA-registered broker-dealer, was never the subject of a customer complaint or a regulatory citation from FINRA or the NASD &mdash; a clean record across a decade of multi-office trading, market making, and corporate finance.</p>',
		),
		array(
			'q' => 'How can I run due diligence on Andy Altahawi?',
			'a' => '<p>Start with the primary sources, all of which are public. His career and regulatory record is published, with source links, at <a href="/record/">Record &amp; Regulatory History</a>. Adamson Brothers\' registration history is on FINRA BrokerCheck under CRD #46684. The Longfin court documents are available through the SEC\'s litigation releases at sec.gov and the court\'s PACER system, and the SEC\'s 2026 rescission of its no-deny settlement policy is at <a href="https://www.sec.gov/newsroom/press-releases/2026-45" target="_blank" rel="noopener">SEC Press Release 2026-45</a>. Nothing on this site has to be taken on anyone\'s word alone.</p>',
		),
		array(
			'q' => 'Where is Andy Altahawi based, and what regions does he cover?',
			'a' => '<p>The practice is U.S.-based &mdash; anchored in New York\'s capital markets, with an active Los Angeles practice &mdash; and its cross-border work spans the United States, the United Kingdom and Europe, the Middle East and North Africa including the Gulf, and Asia-Pacific. Engagements regularly involve international issuers entering the U.S. markets and disputes or transactions that cross several of these jurisdictions at once.</p>',
		),
		array(
			'q' => 'How do I contact Andy Altahawi?',
			'a' => '<p>Email <a href="mailto:info@directlylisted.com">info@directlylisted.com</a>, message the office on WhatsApp at +1 949-529-2500, or use the form on the <a href="/contact/">Contact page</a>. The first consultation is confidential and without obligation. The issuer-driven capital-raising and listing platform he leads is at <a href="https://www.directlylisted.com" target="_blank" rel="noopener">directlylisted.com</a>.</p>',
		),
	);
}

function altahawi_sync_pages() {
	$report = array();
	$slug_to_id = array();

	$content = <<<'ALTAHAWI_HTML_10'
<!-- This page is rendered by the theme's front-page.php template. -->
ALTAHAWI_HTML_10;
	$slug = 'home';
	$parent_slug = '';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Home',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 0,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	$content = <<<'ALTAHAWI_HTML_11'
<img class="headshot-inline" src="/wp-content/themes/altahawi-international/assets/img/andy-altahawi-about.jpg" alt="Andy Altahawi in his office overlooking the New York Stock Exchange">
<p class="lead">Andy Altahawi is a dual-discipline professional whose career uniquely combines more than three decades of senior-level U.S. investment banking with an equally long-standing international legal practice. Few advisors in the global capital markets bring both qualifications in equal measure — and fewer still can apply them, in tandem, to the structuring, listing, and post-listing oversight of cross-border issuers seeking access to the world's most demanding exchanges.</p>

<p>Mr. Altahawi has spent his career operating at the intersection of three disciplines: U.S. securities law and SEC compliance, exchange qualification on NYSE and NASDAQ, and international corporate structuring. He has been involved — directly and through advisory mandates — in hundreds of public offerings, billions of dollars of capital raised, and a series of landmark transactions that span multiple decades, market cycles, and regulatory regimes.</p>

<h2>Our Story</h2>
<p>Adamson Brothers operated from 1998 to 2007 as a full-service investment bank — a multi-office, SEC- and FINRA-registered broker-dealer (CRD #46684) engaged in equity and bond trading, options, mutual funds, market making, and a robust corporate finance practice spanning public offerings, follow-on offerings, private placements, reverse mergers, and structured financings across technology, life sciences, real estate, financial services, energy, and industrial sectors.</p>
<p>In 2007, ahead of the restructuring of the U.S. broker-dealer landscape that followed the global financial crisis, Adamson Brothers wound down its broker-dealer operations and continued as a specialized capital markets advisory firm. Years of advisory work revealed a fragmented market: listing readiness lived with one firm, registration with another, exchange applications with a third, the issuer-driven offering with a fourth — each with its own clock, its own invoice, and its own version of the truth. That experience shaped a simple conviction that guides the practice today: <strong>going public should be a disciplined, transparent, well-advised process — not a maze</strong> — grounded in decades of underwriting rigor and exchange qualification experience.</p>

<h2>Career Pillars</h2>

<h3>Prudential Securities — Senior Investment Banker (1994–1998)</h3>
<p>Mr. Altahawi began his U.S. investment banking career at Prudential Securities, one of the most prominent full-service investment banks of its era and a recognized force in U.S. equity and debt underwriting throughout the 1990s. As Senior Vice President in the Investment Banking division, he led and supported high-profile public offerings, private placements, mergers and acquisitions, road shows, and structured corporate finance assignments.</p>
<p>During that period, Prudential Securities was led by Hardwick “Wick” Simmons, its President and Chief Executive Officer, who later became Chairman and CEO of Nasdaq. Mr. Altahawi worked under Mr. Simmons' leadership during this transformative chapter in the firm's history, gaining direct exposure to the highest standards of capital markets execution. His work placed him at the center of a number of headline equity offerings of the 1990s, including the Cali Realty IPO and follow-on transactions, along with a wide range of REIT, technology, and growth-company financings.</p>

<h3>Adamson Brothers — Founder &amp; CEO (1998–Present)</h3>
<p>Through Adamson Brothers, Mr. Altahawi took hundreds of companies public on U.S. exchanges and the OTC markets, and the firm was credited with raising billions of dollars in public offering and follow-on financings on behalf of issuer clients.</p>
<div class="callout"><p>Throughout its operation as a FINRA-registered broker-dealer, Adamson Brothers was never the subject of a customer complaint or a regulatory citation from FINRA or the NASD — a clean record across a decade of multi-office trading, market making, and corporate finance. Mr. Altahawi's own registered career from 1994 was likewise free of customer complaints. His full regulatory history, including the 2018–2019 SEC Longfin matter resolved by consent without admitting or denying the allegations, is published in full at <a href="/record/">Record &amp; Regulatory History</a>.</p></div>
<p>In its advisory capacity since 2007, Adamson Brothers has continued to work with private and public issuers preparing for U.S. exchange listings, and has provided advisory input in connection with a number of widely-followed listings and direct listings on NYSE and NASDAQ.</p>

<h3>International Legal Practice (1988–Present)</h3>
<p>In parallel with his U.S. capital markets career, Mr. Altahawi has maintained an active international legal practice for four decades. He holds a Law degree from Cairo University Law School (1986) and a Doctor of Philosophy in Finance from the University of Szeged. He is admitted as a Supreme Court attorney, admitted to the Bar in 1988, with reciprocal practice rights in additional jurisdictions, including regular co-counsel work alongside U.S.-admitted partners.</p>
<p>His legal work focuses on cross-border corporate structuring, international commercial contracts, mergers and acquisitions, joint ventures, commercial arbitration (including Bermuda-form insurance and reinsurance disputes), and corporate governance counsel for boards of directors of publicly traded companies. He has served as General Counsel to large multinational enterprises and has negotiated and arbitrated dozens of international commercial disputes through to final award.</p>

<div class="callout"><p><strong>The dual qualification</strong> — as both a senior U.S. investment banker and an internationally-admitted attorney — allows Mr. Altahawi to advise issuers from a holistic standpoint very few advisors in the market can offer: the financial discipline of a Wall Street banker combined with the legal precision of an international corporate attorney, from a single source, without the friction of coordinating separate banking and legal teams.</p></div>

<h2>U.S. Securities Industry Credentials</h2>
<p>Mr. Altahawi has held an extensive set of FINRA registrations spanning supervisory, principal, and investment banking qualifications since 1994 — among the most comprehensive licensure profiles held by any independent capital markets consultant operating today. His full registration history is public.</p>
<ul>
	<li><strong>Series 3</strong> — National Commodity Futures Examination</li>
	<li><strong>Series 4</strong> — Registered Options Principal</li>
	<li><strong>Series 6</strong> — Investment Company and Variable Contracts Products Representative</li>
	<li><strong>Series 7</strong> — General Securities Representative</li>
	<li><strong>Series 24</strong> — General Securities Principal</li>
	<li><strong>Series 55</strong> — Equity Trader</li>
	<li><strong>Series 63</strong> — Uniform Securities Agent State Law</li>
	<li><strong>Series 65</strong> — Uniform Investment Adviser Law</li>
	<li><strong>Series 79</strong> — Investment Banking Representative</li>
</ul>

<h2>Education &amp; Bar Admissions</h2>
<ul>
	<li>Doctor of Philosophy (Ph.D.) in Finance — University of Szeged</li>
	<li>Bachelor of Civil Law — Cairo University Law School, 1986</li>
	<li>Supreme Court Attorney; admitted to the Bar in 1988, with reciprocal admissions in additional jurisdictions</li>
</ul>

<h2>Current Practice</h2>
<p>Through Adamson Brothers Corp., Mr. Altahawi consults with emerging companies, mid-cap issuers, and international corporate clients on the full spectrum of U.S. capital markets activity:</p>
<ul>
	<li>NYSE and NASDAQ listing readiness, qualification, and uplisting</li>
	<li>Preparation of SEC-style documentation for S-1, F-1, Reg A+, Reg D, and shelf registrations</li>
	<li>Capital formation strategy, investor-grade documentation, and road-show preparation</li>
	<li>Cross-border advisory for international issuers entering U.S. markets</li>
	<li>Corporate governance counsel — boards, bylaws, and reporting frameworks aligned with public market expectations</li>
</ul>
<p>His clients range from high-growth private companies preparing for their first public listing to established international corporations seeking access to U.S. capital markets through direct listings, issuer-driven Regulation A+ offerings, uplistings, or other alternative routes. His approach is methodical, investor-focused, and results-driven — designed to position each client not merely for a successful listing, but for sustainable long-term performance on the world's most competitive exchanges.</p>

<div class="notice"><p><strong>Transparency:</strong> Mr. Altahawi publishes his career and regulatory record, with primary sources, at <a href="/record/">Record &amp; Regulatory History</a>.</p></div>
ALTAHAWI_HTML_11;
	$slug = 'about';
	$parent_slug = '';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'About Andy Altahawi',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 1,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	$content = <<<'ALTAHAWI_HTML_12'
<p class="lead">Commerce no longer stops at borders — and neither do its disputes. Mr. Altahawi leads a multi-jurisdictional advisory practice trained in civil law, common law, and public international law, representing issuers, boards, investors, and sovereign-facing parties across languages, forums, and legal systems.</p>

<h2>Strategic Advisory Across Legal Systems</h2>
<p>Complex international matters rarely respect the boundaries of a single legal tradition. A joint venture may be negotiated under English law, financed through New York, performed in the Gulf, and disputed in Geneva. The practice is built for exactly this reality: coordinated strategy across parallel proceedings, harmonized documentation across jurisdictions, and counsel that understands how each forum's rules interact with the others.</p>

<h2>International Commercial Arbitration</h2>
<p>Arbitration remains the world's preferred forum for resolving cross-border commercial disputes — a neutral seat, flexible procedure, confidentiality, and awards enforceable in more than 170 states under the New York Convention. Mr. Altahawi has negotiated and arbitrated dozens of international commercial disputes through to final award, including:</p>
<ul>
	<li>International sale, distribution, manufacturing, and licensing disputes</li>
	<li>Bermuda-form insurance and reinsurance arbitration</li>
	<li>Shareholder, joint-venture, and post-M&amp;A disputes</li>
	<li>Construction and infrastructure claims</li>
	<li>Enforcement and challenge of arbitral awards</li>
</ul>

<h2>Investor-State Dispute Settlement</h2>
<p>Foreign investors hold substantive protections under bilateral and multilateral investment treaties — fair and equitable treatment, protection against expropriation without compensation, full protection and security, and free transfer of capital. The practice advises investors on structuring investments to secure treaty protection before disputes arise, and on asserting treaty rights before international tribunals when they do.</p>

<h2>Public International Law</h2>
<p>Advisory and advocacy coverage extends to questions of public international law that increasingly shape commercial outcomes:</p>
<ul>
	<li>Territorial sovereignty and boundary questions</li>
	<li>Natural resource rights and concession frameworks</li>
	<li>International environmental obligations</li>
	<li>Economic sanctions — compliance, exposure, and structuring</li>
	<li>State responsibility and international humanitarian law</li>
</ul>

<h2>Cross-Border M&amp;A and Corporate Structuring</h2>
<p>The transactional side of the practice covers the full arc of cross-border deal-making:</p>
<ul>
	<li>Cross-border mergers and acquisitions — asset purchases, stock purchases, mergers, and leveraged buyouts</li>
	<li>International joint ventures, partnerships, and strategic alliances</li>
	<li>Drafting and negotiation of complex commercial, distribution, manufacturing, and licensing agreements</li>
	<li>Structuring of foreign issuers for compliant entry into U.S. capital markets — including F-1 registration and foreign private issuer frameworks</li>
	<li>Corporate governance frameworks aligned with U.S. exchange and international standards</li>
</ul>

<h2>Multijurisdictional Litigation Strategy</h2>
<p>When disputes fragment across courts and tribunals in multiple countries, outcomes are decided as much by sequencing and forum strategy as by the merits. The practice coordinates parallel proceedings — aligning discovery, preserving privilege across borders, managing anti-suit considerations, and ensuring that a victory in one forum is not undone in another.</p>

<div class="callout"><p><strong>Where law meets the capital markets.</strong> What distinguishes this practice is its second discipline: three decades of Wall Street investment banking. Cross-border clients are advised not only on the law of the transaction, but on how it will be received by U.S. exchanges, regulators, and institutional investors — a perspective that pure law firms and pure banks each lack. Learn more about <a href="/direct-nasdaq-listings/">direct NASDAQ listings</a>, <a href="/direct-nyse-listings/">direct NYSE listings</a>, and <a href="/equity-line-facility/">post-listing equity line facilities</a>.</p></div>

<div class="notice"><p>Andy Altahawi is an international non-U.S. attorney and capital markets consultant. Neither he nor Adamson Brothers Corp. is a registered broker-dealer, investment adviser or funding portal. Matters requiring U.S. legal advice or legal opinions are handled by U.S.-admitted counsel.</p></div>
ALTAHAWI_HTML_12;
	$slug = 'international-advisory';
	$parent_slug = '';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'International Advisory & Cross-Border Law Practice',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 2,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	$content = <<<'ALTAHAWI_HTML_13'
<p class="lead">A direct listing lets a company go public without an IPO — no underwriting syndicate, no dilutive new-share issuance, no lock-up period. For founders and early investors, it is the most shareholder-aligned path to a NASDAQ listing, and it has been used by some of the most closely watched market debuts of the past decade.</p>

<h2>Why Companies Choose a Direct Listing</h2>
<p>Between 1980 and 2020, traditional IPOs experienced average first-day underpricing of approximately 20% — value transferred from existing shareholders to allocation recipients. In 2020, average underpricing reached roughly 48%. A direct listing eliminates that transfer by letting the opening price form through open market supply and demand.</p>
<ul>
	<li><strong>No lock-up period</strong> — existing shareholders may sell from day one, on their own timetable</li>
	<li><strong>Lower cost</strong> — no underwriter discount of 4–7% of proceeds</li>
	<li><strong>Greater control</strong> — the company sets the narrative, not an underwriting syndicate</li>
	<li><strong>Market-driven pricing</strong> — the opening auction reflects genuine demand</li>
	<li><strong>Access to a broad investor base</strong> — institutional and retail investors participate on equal footing</li>
</ul>

<h2>What NASDAQ Requires</h2>
<p>NASDAQ permits direct listings across its market tiers, each with quantitative and governance standards covering shareholders' equity, market value of publicly held shares, round-lot holders, and bid price, together with audited financial statements and an effective registration statement. Determining the correct tier — Global Select, Global Market, or Capital Market — and the correct path through the requirements is the core of listing readiness.</p>

<h2>The Advisory Mandate</h2>
<p>Mr. Altahawi's direct listing advisory covers the full arc of the transaction:</p>
<ul>
	<li>Listing readiness assessment and gap analysis against NASDAQ quantitative and governance standards</li>
	<li>Registration statement strategy and preparation support (Form S-1 or F-1 for foreign issuers)</li>
	<li>Exchange application, reservation of symbol, and qualification management through approval</li>
	<li>Coordination of auditors, U.S. securities counsel, transfer agent, and market maker relationships</li>
	<li>Corporate governance alignment — board composition, committees, and reporting frameworks</li>
	<li>Cross-border structuring for international issuers seeking a U.S. listing</li>
	<li>Post-listing support, including <a href="/equity-line-facility/">issuer-driven equity line facilities of up to $750 million</a></li>
</ul>

<div class="callout"><p><strong>International issuers are a specialty, not an exception.</strong> With four decades of cross-border legal practice alongside his Wall Street career, Mr. Altahawi structures foreign issuers for compliant entry into U.S. markets — entity selection, foreign private issuer status, F-1 registration, and governance harmonization — as part of a single, coordinated listing mandate.</p></div>

<h2>Alternative Paths</h2>
<p>Where a direct listing is not the right fit, the practice also advises on issuer-driven Regulation A+ offerings (Tier 1 and Tier 2), reverse mergers, and uplistings from the OTC markets to NASDAQ.</p>
ALTAHAWI_HTML_13;
	$slug = 'direct-nasdaq-listings';
	$parent_slug = '';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Direct NASDAQ Listings',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 3,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	$content = <<<'ALTAHAWI_HTML_14'
<p class="lead">The New York Stock Exchange remains the most recognized equity market in the world. A direct listing on the NYSE combines that brand, liquidity, and investor confidence with the cost and control advantages of going public without an IPO.</p>

<h2>Why the NYSE</h2>
<ul>
	<li><strong>Brand recognition</strong> — a listing on the Big Board is a global statement of scale and credibility</li>
	<li><strong>Capital access</strong> — the deepest pool of institutional capital in the world</li>
	<li><strong>Liquidity</strong> — designated market makers supporting orderly trading in your shares</li>
	<li><strong>Regulatory oversight</strong> — exchange standards that reassure investors and counterparties</li>
	<li><strong>Technology and visibility</strong> — from the opening auction to the closing bell, the world watches the NYSE</li>
</ul>

<h2>NYSE Direct Listing Requirements</h2>
<p>Key quantitative thresholds for a primary direct floor listing include:</p>
<ul>
	<li>Minimum aggregate market value of publicly held shares of <strong>$100 million</strong></li>
	<li>At least <strong>400 round-lot shareholders</strong></li>
	<li>Share price of at least <strong>$4.00</strong> sustained for the 30 trading days prior to listing</li>
	<li>At least <strong>1.1 million publicly held shares</strong></li>
	<li>Full compliance with NYSE corporate governance listing standards</li>
</ul>
<p>Meeting the letter of these requirements is necessary but not sufficient: the exchange's qualification review examines the company's financial condition, governance, shareholder base, and disclosure record as a whole. Preparing that whole picture is what the advisory mandate is for.</p>

<h2>The Advisory Mandate</h2>
<ul>
	<li>NYSE eligibility assessment and listing standard selection</li>
	<li>Registration statement strategy (S-1 / F-1) and Edgarization coordination</li>
	<li>Exchange application and qualification management through approval and first trade</li>
	<li>Shareholder-of-record analysis and round-lot holder qualification</li>
	<li>Designated market maker selection and opening-auction preparation</li>
	<li>Cross-border structuring for international issuers — foreign private issuer status, governance alignment, and home-country practice analysis</li>
</ul>

<div class="callout"><p><strong>From Cali Realty to the direct listing era.</strong> Mr. Altahawi's NYSE experience began at Prudential Securities in the 1990s with headline offerings such as the Cali Realty IPO, and continues today through advisory exposure to widely-followed NYSE and NASDAQ direct listings. That continuity — traditional underwriting discipline applied to the modern direct listing — is the practice's signature.</p></div>
ALTAHAWI_HTML_14;
	$slug = 'direct-nyse-listings';
	$parent_slug = '';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Direct NYSE Listings',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 4,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	$content = <<<'ALTAHAWI_HTML_15'
<p class="lead">A listing is the beginning of a public company's capital story, not the end of it. The practice structures issuer-driven equity line facilities (ELOC) of up to <strong>$750 million</strong> in post-listing financing and refers each facility to an unaffiliated institutional investor — flexible, cost-effective capital drawn on the issuer's timetable.</p>

<h2>How an Equity Line Works</h2>
<p>An equity line of credit is an issuer-driven committed facility under which an unaffiliated institutional investor agrees to purchase newly issued shares from the company, at market-based pricing, in amounts and at times the company chooses over a multi-year commitment period. Unlike a traditional issuer-driven follow-on offering, there is no fixed raise date, no roadshow, and no obligation to draw: the company controls if, when, and how much.</p>

<h2>Why Public Companies Use ELOCs</h2>
<ul>
	<li><strong>Control</strong> — draw capital when your share price and news flow favor it; stay out of the market when they don't</li>
	<li><strong>Speed</strong> — once the facility and resale registration are in place, draws settle in days, not months</li>
	<li><strong>Cost-efficiency</strong> — modest discounts to market compare favorably with underwritten follow-on economics</li>
	<li><strong>Scalability</strong> — facilities are sized to the issuer, from emerging-growth companies to large caps, up to $750 million</li>
	<li><strong>Signal management</strong> — incremental draws avoid the overhang of a large announced issuer-driven offering</li>
</ul>

<h2>The Advisory Mandate</h2>
<ul>
	<li>Structuring of the facility and referral of the deal to an unaffiliated institutional investor suited to the issuer's size and trading profile</li>
	<li>Term sheet negotiation — commitment size, pricing mechanics, draw limits, and conditions</li>
	<li>Coordination of the resale registration statement with U.S. securities counsel</li>
	<li>Exchange compliance review — shareholder approval rules, share issuance caps, and listing standards</li>
	<li>Draw strategy aligned with the company's disclosure calendar and trading liquidity</li>
</ul>

<div class="callout"><p><strong>Structured for newly listed companies.</strong> An ELOC pairs naturally with a <a href="/direct-nasdaq-listings/">direct listing</a>, which raises no primary capital at the opening trade. Together they replicate the issuer-driven capital-raising function of an IPO — on terms the company, not the syndicate, controls.</p></div>

<div class="notice"><p>Facilities are structured by the practice, referred to, and funded by unaffiliated institutional investors, and are subject to their diligence, documentation, and market conditions. Nothing on this page is an offer of financing or an offer to sell securities.</p></div>
ALTAHAWI_HTML_15;
	$slug = 'equity-line-facility';
	$parent_slug = '';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Equity Line Facility',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 5,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	$content = <<<'ALTAHAWI_HTML_16'
<p class="small">Published July 15, 2026 &middot; Updated November 23, 2026</p>

<h2>About this page</h2>
<p>This page sets out the professional record of Andy Altahawi and links to the primary-source documents behind it. It states documented facts. Mr. Altahawi&rsquo;s own account of the Longfin matter is published separately as <a href="/record/longfin-statement/">his statement</a>.</p>

<h2>Career record</h2>
<p>Mr. Altahawi began his U.S. investment banking career in 1994 as a Senior Vice President in the Investment Banking division of Prudential Securities, then one of the country's leading full-service investment banks, working on public offerings, private placements, and structured corporate finance during the tenure of Hardwick “Wick” Simmons, then President and CEO of Prudential Securities and later Chairman and CEO of Nasdaq.</p>
<p>In 1998 he founded Adamson Brothers, Inc., an SEC- and FINRA-registered broker-dealer (CRD #46684), which grew into a multi-office firm active in equity and bond trading, market making, and corporate finance, raising capital for issuer clients across technology, life sciences, real estate, and other sectors. Throughout its operation as a FINRA-registered broker-dealer, Adamson Brothers was never the subject of a customer complaint or a regulatory citation from FINRA or the NASD — a clean record across a decade of multi-office trading, market making, and corporate finance. In 2007, Adamson Brothers wound down its broker-dealer operations and transitioned into the capital markets advisory firm he leads today.</p>
<p>Over his registered career he held the Series 3, 4, 6, 7, 24, 55, 63, 65, and 79 examinations, and his own registered career from 1994 was likewise free of customer complaints. His full registration history is public.</p>
<p>In parallel, Mr. Altahawi earned his law degree from Cairo University Law School in 1986 and has maintained an international legal practice since his admission to the Bar in 1988, focused on cross-border corporate structuring, commercial arbitration, and governance counsel, with reciprocal admissions in several jurisdictions and regular co-counsel work alongside U.S.-admitted attorneys.</p>

<h2>Regulatory record</h2>
<table>
	<thead><tr><th>Date</th><th>Event</th><th>Primary source</th></tr></thead>
	<tbody>
	<tr><td>September 1999 to October 2007</td><td>Adamson Brothers Inc. registered as a broker-dealer; no disclosure events reported</td><td><a href="https://brokercheck.finra.org/firm/summary/46684" rel="noopener" target="_blank">FINRA BrokerCheck, CRD&nbsp;#46684</a></td></tr>
	<tr><td>June 10, 2019</td><td>SEC administrative order, File No. 3-19197, entered by consent without admitting or denying the findings</td><td><a href="https://www.sec.gov/files/litigation/admin/2019/34-86075.pdf" rel="noopener" target="_blank">SEC Order, Release No. 34-86075</a></td></tr>
	<tr><td>May 18, 2026</td><td>SEC rescinds its no-deny settlement policy</td><td><a href="https://www.sec.gov/newsroom/press-releases/2026-45" rel="noopener" target="_blank">SEC Press Release 2026-45</a></td></tr>
	</tbody>
</table>

<h2>Statement of Andy Altahawi</h2>
<p>The following represents Mr. Altahawi&rsquo;s account and views concerning the matter: <a href="/record/longfin-statement/">The Longfin Matter &mdash; Statement</a>.</p>

<h2>Primary sources and public records</h2>
<ul>
	<li><a href="https://brokercheck.finra.org/firm/summary/46684" rel="noopener" target="_blank">FINRA BrokerCheck &mdash; Adamson Brothers Inc., CRD&nbsp;#46684</a></li>
	<li><a href="https://www.sec.gov/files/litigation/admin/2019/34-86075.pdf" rel="noopener" target="_blank">SEC Order, Release No. 34-86075 (June 10, 2019)</a></li>
	<li><a href="https://www.sec.gov/newsroom/press-releases/2026-45" rel="noopener" target="_blank">SEC Press Release 2026-45 (May 18, 2026)</a></li>
	<li><a href="https://www.sec.gov/comments/S7-2026-20/s7202620-996359-3131006.pdf" rel="noopener" target="_blank">SEC comment letter, File No. S7-2026-20 &mdash; Regulation NMS</a></li>
	<li><a href="https://www.sec.gov/comments/S7-2026-25/s7202625-997759-3143107.pdf" rel="noopener" target="_blank">SEC comment letter, File No. S7-2026-25 &mdash; Electronic delivery</a></li>
	<li><a href="https://www.sec.gov/comments/4-913/4913-997699-3142926.pdf" rel="noopener" target="_blank">SEC comment letter, File No. 4-913 &mdash; 24-hour trading roundtable</a></li>
	<li><a href="https://www.sec.gov/comments/S7-2026-27/s7202627-1034939-3439347.pdf" rel="noopener" target="_blank">SEC comment letter, File No. S7-2026-27 &mdash; Regulation Crypto Assets</a></li>
</ul>

<h2 class="small">EDGAR filings naming Adamson Brothers or Andy Altahawi</h2>
<p class="small">Public filings on the SEC&rsquo;s EDGAR system in which Adamson Brothers or Andy Altahawi is named. Each link opens the issuer&rsquo;s EDGAR filing index. <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001204993" rel="noopener" target="_blank">Jovian Energy Inc</a> (2002–2003) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001277425" rel="noopener" target="_blank">China Hospitals Inc</a> (2005–2006) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001641765" rel="noopener" target="_blank">Metro Media Holding Corp</a> (2015–2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001677110" rel="noopener" target="_blank">Astics, Inc.</a> (2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001677092" rel="noopener" target="_blank">Alliance Freight Lines Inc</a> (2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001677159" rel="noopener" target="_blank">Bofat Investment Inc</a> (2016–2017) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001677331" rel="noopener" target="_blank">Viva Consulting Group Inc.</a> (2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001680862" rel="noopener" target="_blank">Eco Waste Power Inc</a> (2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001671395" rel="noopener" target="_blank">AAA Healthcare Holding Corp</a> (2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001687530" rel="noopener" target="_blank">Nitro Holdings Inc</a> (2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001686327" rel="noopener" target="_blank">TAHAWI aerospace Corp</a> (2016–2018) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001689536" rel="noopener" target="_blank">Nano Stone Inc</a> (2016–2017) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001681287" rel="noopener" target="_blank">Mobodexter Inc.</a> (2017–2019) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001697254" rel="noopener" target="_blank">Buy Smart Storage Solutions Corp</a> (2017) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001712534" rel="noopener" target="_blank">Business Lines Corp</a> (2017–2018) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001713621" rel="noopener" target="_blank">Lemon Tree Passage Inc.</a> (2017) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001716949" rel="noopener" target="_blank">MiTio Inc</a> (2017) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001717993" rel="noopener" target="_blank">RTO Finance Corp</a> (2017) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001724115" rel="noopener" target="_blank">Lykuid Inc</a> (2018) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001693801" rel="noopener" target="_blank">Global Bridge Capital, Inc.</a> (2018) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001761911" rel="noopener" target="_blank">Nowigence Inc.</a> (2019–2025) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001842341" rel="noopener" target="_blank">Melody Do Corp</a> (2021) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001925674" rel="noopener" target="_blank">Doc.com Inc.</a> (2023) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0002053365" rel="noopener" target="_blank">Biointra, Corp</a> (2026) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001347491" rel="noopener" target="_blank">Alexander Tech Corp</a> (2026).</p>

<p class="small">Questions about anything on this page: <a href="mailto:info@directlylisted.com">info@directlylisted.com</a></p>
ALTAHAWI_HTML_16;
	$slug = 'record';
	$parent_slug = '';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Record and Regulatory History',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 6,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	$content = <<<'ALTAHAWI_HTML_17'
<p class="doc-date">Statement of Andy Altahawi &middot; July 15, 2026</p>

<p class="lead">This page sets out, in Mr. Altahawi's own words, the facts of the 2018–2019 SEC Longfin matter and his position on it. The career record, with primary sources, is published at <a href="/record/">Record &amp; Regulatory History</a>.</p>

<h2>What happened</h2>
<p>In 2017, I served as the outside listing advisor to Longfin Corp. in connection with its issuer-driven Regulation A+ offering and NASDAQ listing — an advisory role the SEC's own pleadings acknowledge. In 2018, the SEC filed a civil enforcement action in the Southern District of New York naming the company, its CEO, and several individuals, including me, principally concerning sales of Longfin shares alleged to be unregistered. Amended charges followed in 2019 relating to the listing process. The action was civil; nothing about it was criminal.</p>
<p>In June 2019, I resolved the matter by consent, without admitting or denying the allegations. Under the final judgment and a related administrative order, I agreed to pay approximately $24 million and to surrender my Longfin shares, together with two time-limited restrictions: a five-year officer-and-director bar and an associational bar limited to specific categories of SEC-regulated entities, with the express right to reapply after five years. Both five-year periods ended in June 2024. Neither restriction ever prevented me from practicing law, from providing capital markets consulting outside registered entities, or from leading Adamson Brothers in its advisory capacity.</p>

<h2>Why I settled</h2>
<p>I did not settle because the allegations were correct. I settled because my bank and brokerage accounts had been frozen by the SEC pending the litigation, depriving me of the means to fund a multi-year defense against the federal government.</p>
<p>On the central allegation concerning my share sales, my position has never changed: I had held my shares for over thirteen months, as confirmed by the transfer agent's compliance department and by a Rule 144 legal opinion issued by U.S. securities counsel before any sale took place. I deny the SEC's allegations against me in full and maintain that they were baseless — and that a process in which a defendant's assets are frozen so that he cannot afford to contest the very allegations against him is a travesty of justice.</p>
<p>The record itself says what it says: the judgment I consented to states that I neither admitted nor denied the allegations.</p>

<h2>Why I can say this plainly today</h2>
<p>For decades, the SEC's "no-deny" policy (17 C.F.R. § 202.5(e)) — widely criticized as the "gag rule" — prohibited settling defendants from publicly denying the allegations against them. That policy is what prevented me from stating my position this directly for years.</p>
<p>On May 18, 2026, the Commission formally rescinded that policy and stated it will not enforce no-deny provisions in existing settlements (<a href="https://www.sec.gov/newsroom/press-releases/2026-45" target="_blank" rel="noopener">SEC Press Release 2026-45</a>). My settlement stands, every term of it honored. What has changed is that I — like every American who settled under the old policy — may now exercise my First Amendment right to say what I have always maintained: the allegations were untrue, and I settled because the asset freeze left me no realistic means to fight them.</p>

<h2>The record since</h2>
<p>In the seven years since the matter was resolved, my work has continued without interruption through Adamson Brothers — listing readiness, issuer-driven Regulation A+ and registered offering preparation, direct listing advisory, and cross-border structuring — alongside my international legal practice. There have been no regulatory matters of any kind since. A forty-year career should be judged in whole: the transactions completed, the clients served, and the standards kept before and since.</p>

<h2>A note on accuracy — and on defamation</h2>
<p>The 2019 matter was settled by consent, without any admission and without any trial or adjudicated findings. Reporting that accurately is fair comment. Publishing that I was "found" to have committed fraud, or was "convicted," or treating settled allegations as adjudicated fact, is false. A network of anonymous websites publishes fabricated claims of exactly that kind; sites of this kind are, from time to time, the subject of defamation litigation I file. I will not hesitate to pursue any publisher who defames me or misrepresents the record in that way.</p>

<hr>
<p class="small">Questions are welcome: <a href="mailto:info@directlylisted.com">info@directlylisted.com</a> &middot; WhatsApp +1 949-529-2500 &middot; Full record with primary sources: <a href="/record/">Record &amp; Regulatory History</a></p>
ALTAHAWI_HTML_17;
	$slug = 'longfin-statement';
	$parent_slug = 'record';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'The Longfin Matter — Statement',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 7,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	$content = <<<'ALTAHAWI_HTML_18'
<div class="contact-grid">
<div class="contact-info">
	<h2 class="mt-0">Begin the conversation</h2>
	<p>Whether your company is preparing for a NASDAQ or NYSE listing, structuring a cross-border transaction, or facing an international dispute, the first consultation is confidential and without obligation. Inquiries are answered promptly.</p>

	<h3>Direct channels</h3>
	<p class="item"><strong>Email</strong> <a href="mailto:info@directlylisted.com">info@directlylisted.com</a></p>
	<p class="item"><strong>WhatsApp</strong> <a href="https://wa.me/19495292500?text=Hello%20Mr.%20Altahawi%20%E2%80%94%20I%20would%20like%20to%20discuss%20a%20listing%20%2F%20advisory%20matter." target="_blank" rel="noopener">+1 949-529-2500</a></p>
	<p class="item"><strong>Platform</strong> <a href="https://www.directlylisted.com" target="_blank" rel="noopener">directlylisted.com</a></p>

	<p style="margin-top:28px;"><a class="whatsapp-inline" href="https://wa.me/19495292500?text=Hello%20Mr.%20Altahawi%20%E2%80%94%20I%20would%20like%20to%20discuss%20a%20listing%20%2F%20advisory%20matter." target="_blank" rel="noopener">&#128172;&nbsp;Chat on WhatsApp</a></p>

	<h3>What to include</h3>
	<ul>
		<li>Your company, jurisdiction of incorporation, and sector</li>
		<li>The objective — listing, issuer-driven offering, transaction, or dispute</li>
		<li>Your timetable and current advisors, if any</li>
	</ul>
</div>
<div>
	[altahawi_contact_form]
</div>
</div>
ALTAHAWI_HTML_18;
	$slug = 'contact';
	$parent_slug = '';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Contact',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 8,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	$content = <<<'ALTAHAWI_HTML_19'
<p class="lead">Andy Altahawi — international attorney, veteran investment banker, and capital markets consultant — at work across the world's financial capitals, from Wall Street and the Nasdaq MarketSite in New York to the Gulf.</p>

<div class="gallery-grid">
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/02-nyse-office.jpg" alt="Andy Altahawi in his New York office" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>In the New York office — a career built around the New York Stock Exchange.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/03-wall-street.jpg" alt="Andy Altahawi on Wall Street outside the New York Stock Exchange" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>On Wall Street, outside the New York Stock Exchange.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/04-nyse-nasdaq-wall.jpg" alt="Andy Altahawi presenting exchange listing options" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Advising issuers on the choice between NYSE and NASDAQ listings.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/05-nasdaq-times-square.jpg" alt="Andy Altahawi at the NASDAQ MarketSite in Times Square" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>At the NASDAQ MarketSite — where client listings come to life.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/06-nasdaq-boardroom.jpg" alt="Andy Altahawi in a Nasdaq conference room" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>In conference at Nasdaq, Midtown Manhattan.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/07-conference-room.jpg" alt="Andy Altahawi in the boardroom" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Boardroom counsel — listings, governance, and cross-border strategy.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/08-boardroom-presentation.jpg" alt="Andy Altahawi presenting a financial overview" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Walking a board through the numbers before a public-market debut.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/09-dubai-office.jpg" alt="Andy Altahawi in Dubai" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>In Dubai — the practice's cross-border work spans the Gulf.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/10-dubai-skyline.jpg" alt="Andy Altahawi in a Dubai office overlooking the skyline" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Overlooking the Dubai skyline — advising international issuers entering U.S. markets.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/11-central-park.jpg" alt="Andy Altahawi in Central Park, New York" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Central Park, New York — home ground for four decades.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/12-central-park-autumn.jpg" alt="Andy Altahawi walking in Central Park in autumn" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>An autumn walk in Central Park.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/13-nyc-cafe.jpg" alt="Andy Altahawi at a cafe near the NASDAQ MarketSite" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>A quiet moment near the NASDAQ MarketSite, Times Square.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/14-wall-street-sign.jpg" alt="Andy Altahawi at the Wall Street sign" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Wall Street — where the American capital markets story is written.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/15-library-office.jpg" alt="Andy Altahawi reviewing documents in his office" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Reviewing issuer-driven offering documents — law and finance in one practice.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/16-nyse-view-office.jpg" alt="Andy Altahawi in an office overlooking the New York Stock Exchange" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Overlooking the New York Stock Exchange from the office.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/17-new-york-city.jpg" alt="Andy Altahawi — Out and about in New York City" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Out and about in New York City.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/18-manhattan-portrait.jpg" alt="Andy Altahawi — A portrait in Manhattan" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>A portrait in Manhattan.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/19-city-street.webp" alt="Andy Altahawi — On the street, New York" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>On the street, New York.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/20-boardroom-session.jpg" alt="Andy Altahawi — In session — reviewing filings in the boardroom" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>In session — reviewing filings in the boardroom.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/21-dubai-business.jpg" alt="Andy Altahawi — Business in Dubai" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Business in Dubai.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/22-dubai-terrace.jpg" alt="Andy Altahawi — A working morning on a Dubai terrace" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>A working morning on a Dubai terrace.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/23-executive-portrait.jpg" alt="Andy Altahawi — Executive portrait, New York" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Executive portrait, New York.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/24-market-screens.jpg" alt="Andy Altahawi — Amid the market screens" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Amid the market screens.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/25-midtown-desk.jpg" alt="Andy Altahawi — At the desk, Midtown Manhattan" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>At the desk, Midtown Manhattan.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/26-career-recognitions.jpg" alt="Andy Altahawi — Among the recognitions of a forty-year career" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Among the recognitions of a forty-year career.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/27-taking-notes.jpg" alt="Andy Altahawi — Notes on the next transaction" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Notes on the next transaction.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/28-fifth-avenue.jpg" alt="Andy Altahawi — A walk down Fifth Avenue" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>A walk down Fifth Avenue.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/29-near-the-exchange.jpg" alt="Andy Altahawi — Near the Exchange" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Near the Exchange.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/30-manhattan-terrace.jpg" alt="Andy Altahawi — Above the city — a Manhattan terrace" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Above the city — a Manhattan terrace.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/31-glass-office.jpg" alt="Andy Altahawi — In the glass offices of a modern practice" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>In the glass offices of a modern practice.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/32-study-portrait.jpg" alt="Andy Altahawi — A relaxed moment in the study" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>A relaxed moment in the study.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/33-nasdaq-presentation.jpg" alt="Andy Altahawi — Presenting in a Nasdaq boardroom" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Presenting in a Nasdaq boardroom.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/34-nasdaq-portrait.jpg" alt="Andy Altahawi — Portrait at Nasdaq" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Portrait at Nasdaq.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/35-nyc-waterfront.jpg" alt="Andy Altahawi — On the New York waterfront" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>On the New York waterfront.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/36-at-the-nyse.webp" alt="Andy Altahawi — At the New York Stock Exchange" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>At the New York Stock Exchange.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/37-bell-ceremony.jpg" alt="Andy Altahawi — A bell-ceremony moment at the New York Stock Exchange" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>A bell-ceremony moment at the New York Stock Exchange.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/38-dubai-portrait.jpg" alt="Andy Altahawi — Portrait in Dubai" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Portrait in Dubai.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/39-morning-review.jpg" alt="Andy Altahawi — Morning review at the office" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Morning review at the office.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/40-smart-casual.jpg" alt="Andy Altahawi — Smart casual, downtown" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Smart casual, downtown.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/41-trading-floor.jpg" alt="Andy Altahawi — On the trading floor" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>On the trading floor.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/42-wall-street.jpg" alt="Andy Altahawi — Wall Street, New York" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Wall Street, New York.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/43-walking-wall-street.jpg" alt="Andy Altahawi — Walking Wall Street" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>Walking Wall Street.</span></figcaption></figure>
	<figure class="gphoto"><img src="/wp-content/themes/altahawi-international/assets/img/gallery/44-by-the-water.jpg" alt="Andy Altahawi — By the water" loading="lazy"><figcaption><strong>Andy Altahawi</strong><span>By the water.</span></figcaption></figure>
</div>

<div class="notice"><p>Press and publications: photographs on this page may be used with attribution to andyaltahawi.com. For high-resolution originals, contact <a href="mailto:info@directlylisted.com">info@directlylisted.com</a>.</p></div>
ALTAHAWI_HTML_19;
	$slug = 'gallery';
	$parent_slug = '';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Gallery',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 9,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	$content = <<<'ALTAHAWI_HTML_30'
<p class="small">Last verified November 23, 2026</p>

<h2>Identity</h2>
<p>Andy Altahawi. International non-U.S. attorney and capital markets consultant. Founder and Chief Executive Officer of Adamson Brothers Corp.</p>

<h2>Education and admission</h2>
<ul>
	<li>Law degree, Cairo University Law School, 1986</li>
	<li>Admitted to the Bar, 1988</li>
	<li>Ph.D. in Finance, University of Szeged, 1999</li>
</ul>

<h2>Investment banking</h2>
<ul>
	<li>Prudential Securities &mdash; Senior Vice President, Investment Banking, 1994&ndash;1998</li>
	<li>Adamson Brothers Inc. &mdash; organized December 1998; SEC- and FINRA-registered broker-dealer, September 1999 to October 2007 (CRD&nbsp;#46684). <a href="https://brokercheck.finra.org/firm/summary/46684" rel="noopener" target="_blank">FINRA BrokerCheck</a> reports no disclosure events for the firm.</li>
</ul>

<h2>Current activities</h2>
<ul>
	<li>Adamson Brothers Corp. &mdash; capital markets advisory firm, a Wyoming corporation, 1621 Central Avenue, Cheyenne, WY 82001, United States. Operates <a href="https://www.directlylisted.com/" rel="noopener">Directly Listed</a>.</li>
	<li>Advisory on NASDAQ and NYSE listings, issuer-driven Regulation A+ and Regulation D offerings, and SEC reporting for private and public companies, including cross-border issuers.</li>
</ul>

<h2>Professional status</h2>
<p>Andy Altahawi is an international non-U.S. attorney and capital markets consultant. Neither he nor Adamson Brothers Corp. is a registered broker-dealer, investment adviser or funding portal. Matters requiring U.S. legal advice or legal opinions are handled by U.S.-admitted counsel.</p>

<h2>Regulatory record</h2>
<p>The regulatory record, with primary-source documents, is published at <a href="/record/">Record &amp; Regulatory History</a>.</p>

<h2>Primary sources</h2>
<ul>
	<li><a href="https://brokercheck.finra.org/firm/summary/46684" rel="noopener" target="_blank">FINRA BrokerCheck &mdash; Adamson Brothers Inc., CRD&nbsp;#46684</a></li>
	<li><a href="https://www.sec.gov/comments/S7-2026-20/s7202620-996359-3131006.pdf" rel="noopener" target="_blank">SEC comment letter, File No. S7-2026-20</a></li>
	<li><a href="https://www.sec.gov/comments/S7-2026-25/s7202625-997759-3143107.pdf" rel="noopener" target="_blank">SEC comment letter, File No. S7-2026-25</a></li>
	<li><a href="https://www.sec.gov/comments/4-913/4913-997699-3142926.pdf" rel="noopener" target="_blank">SEC comment letter, File No. 4-913</a></li>
	<li><a href="https://www.sec.gov/comments/S7-2026-27/s7202627-1034939-3439347.pdf" rel="noopener" target="_blank">SEC comment letter, File No. S7-2026-27</a></li>
</ul>

<h2 class="small">EDGAR filings naming Adamson Brothers or Andy Altahawi</h2>
<p class="small">Public filings on the SEC&rsquo;s EDGAR system in which Adamson Brothers or Andy Altahawi is named. Each link opens the issuer&rsquo;s EDGAR filing index. <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001204993" rel="noopener" target="_blank">Jovian Energy Inc</a> (2002–2003) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001277425" rel="noopener" target="_blank">China Hospitals Inc</a> (2005–2006) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001641765" rel="noopener" target="_blank">Metro Media Holding Corp</a> (2015–2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001677110" rel="noopener" target="_blank">Astics, Inc.</a> (2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001677092" rel="noopener" target="_blank">Alliance Freight Lines Inc</a> (2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001677159" rel="noopener" target="_blank">Bofat Investment Inc</a> (2016–2017) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001677331" rel="noopener" target="_blank">Viva Consulting Group Inc.</a> (2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001680862" rel="noopener" target="_blank">Eco Waste Power Inc</a> (2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001671395" rel="noopener" target="_blank">AAA Healthcare Holding Corp</a> (2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001687530" rel="noopener" target="_blank">Nitro Holdings Inc</a> (2016) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001686327" rel="noopener" target="_blank">TAHAWI aerospace Corp</a> (2016–2018) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001689536" rel="noopener" target="_blank">Nano Stone Inc</a> (2016–2017) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001681287" rel="noopener" target="_blank">Mobodexter Inc.</a> (2017–2019) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001697254" rel="noopener" target="_blank">Buy Smart Storage Solutions Corp</a> (2017) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001712534" rel="noopener" target="_blank">Business Lines Corp</a> (2017–2018) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001713621" rel="noopener" target="_blank">Lemon Tree Passage Inc.</a> (2017) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001716949" rel="noopener" target="_blank">MiTio Inc</a> (2017) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001717993" rel="noopener" target="_blank">RTO Finance Corp</a> (2017) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001724115" rel="noopener" target="_blank">Lykuid Inc</a> (2018) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001693801" rel="noopener" target="_blank">Global Bridge Capital, Inc.</a> (2018) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001761911" rel="noopener" target="_blank">Nowigence Inc.</a> (2019–2025) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001842341" rel="noopener" target="_blank">Melody Do Corp</a> (2021) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001925674" rel="noopener" target="_blank">Doc.com Inc.</a> (2023) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0002053365" rel="noopener" target="_blank">Biointra, Corp</a> (2026) &middot; <a href="https://www.sec.gov/cgi-bin/browse-edgar?action=getcompany&amp;CIK=0001347491" rel="noopener" target="_blank">Alexander Tech Corp</a> (2026).</p>
ALTAHAWI_HTML_30;
	$slug = 'facts';
	$parent_slug = '';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Andy Altahawi: Facts and Sources',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 9,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	$content = <<<'ALTAHAWI_HTML_20'
<p class="lead">Every page on andyaltahawi.com, in one place.</p>

<h2>Main</h2>
<ul>
	<li><a href="/">Home</a> — international advisory &amp; cross-border capital markets counsel</li>
	<li><a href="/about/">About Andy Altahawi</a> — career, credentials, and current practice</li>
	<li><a href="/faq/">Frequently Asked Questions</a> — direct answers about the career, the record, and the practice</li>
	<li><a href="/gallery/">Gallery</a> — photographs of Mr. Altahawi at work</li>
	<li><a href="/contact/">Contact</a> — email, WhatsApp, and consultation requests</li>
</ul>

<h2>Practice</h2>
<ul>
	<li><a href="/international-advisory/">International Advisory &amp; Cross-Border Law Practice</a> — arbitration, investor-state disputes, cross-border M&amp;A</li>
	<li><a href="/direct-nasdaq-listings/">Direct NASDAQ Listings</a> — going public without an IPO</li>
	<li><a href="/direct-nyse-listings/">Direct NYSE Listings</a> — requirements and advisory</li>
	<li><a href="/equity-line-facility/">Equity Line Facility</a> — post-listing capital of up to $750 million</li>
</ul>

<h2>Regulatory</h2>
<ul>
	<li><a href="/facts/">Facts and Sources</a> — verified facts with primary-source links</li>
	<li><a href="/record/">Record &amp; Regulatory History</a> — the career record, with primary sources</li>
	<li><a href="/record/longfin-statement/">The Longfin Matter — Statement</a> — Mr. Altahawi's direct account</li>
</ul>

<div class="notice"><p>For search engines: the machine-readable XML sitemap is at <a href="/wp-sitemap.xml">wp-sitemap.xml</a>.</p></div>
ALTAHAWI_HTML_20;
	$slug = 'sitemap';
	$parent_slug = '';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Sitemap',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 10,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	// FAQ — built from altahawi_faq_items() so the visible page and the
	// FAQPage JSON-LD (functions.php) can never disagree.
	$content = '<p class="lead">Direct answers to the questions asked most often about Andy Altahawi &mdash; his career, credentials, regulatory record, and how to reach him. Every answer is drawn from the primary record published on this site.</p>' . "\n\n";
	foreach ( altahawi_faq_items() as $faq_item ) {
		$content .= '<h2>' . $faq_item['q'] . '</h2>' . "\n" . $faq_item['a'] . "\n\n";
	}
	$content .= '<div class="notice"><p><strong>A question this page does not answer?</strong> Ask directly: <a href="mailto:info@directlylisted.com">info@directlylisted.com</a> &middot; WhatsApp +1 949-529-2500 &middot; The record, with primary sources, is at <a href="/record/">Record &amp; Regulatory History</a>.</p></div>';
	$slug = 'faq';
	$parent_slug = '';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'Frequently Asked Questions',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => 11,
	);
	if ( $existing ) {
		$args['ID'] = $existing->ID;
		$id = wp_update_post( $args );
		$slug_to_id[ $slug ] = $existing->ID;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'updated';
	} else {
		$id = wp_insert_post( $args );
		$slug_to_id[ $slug ] = is_wp_error( $id ) ? 0 : $id;
		$report[ $slug ] = is_wp_error( $id ) ? 'failed' : 'created';
	}

	if ( ! empty( $slug_to_id['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $slug_to_id['home'] );
	}
	update_option( 'permalink_structure', '/%postname%/' );
	flush_rewrite_rules( true );
	update_option( 'altahawi_pages_report', $report );

	return $report;
}
