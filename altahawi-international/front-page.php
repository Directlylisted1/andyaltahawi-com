<?php
/**
 * Front page — Andy Altahawi, international advisory & cross-border counsel.
 */
get_header();
?>

<section class="hero">
	<div class="hero-bg" style="background-image:url('<?php echo altahawi_asset( 'stock-market.jpg' ); ?>');"></div>
	<div class="hero-grad"></div>
	<div class="hero-inner">
		<span class="eyebrow">International Attorney &middot; Veteran Investment Banker &middot; Capital Markets Consultant</span>
		<h1>Global counsel for companies crossing borders — <em>and entering Wall Street</em>.</h1>
		<p class="lead">Andy Altahawi combines more than three decades of senior U.S. investment banking with a four-decade international legal practice. From cross-border structuring and international arbitration to NYSE and NASDAQ direct listings, clients receive banking discipline and legal precision from a single source.</p>
		<div class="hero-ctas">
			<a class="btn btn-gold" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Request a Consultation</a>
			<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/international-advisory/' ) ); ?>">International Advisory</a>
		</div>
		<p class="hero-note">Capital Markets &amp; Exchange Listing Experts &middot; Since 1994</p>
	</div>
</section>

<?php $ticker_terms = array( 'NYSE Direct Listing', 'NASDAQ Direct Listing', 'Regulation A+', 'Form S-1', 'Form F-1', 'Foreign Private Issuer', 'Equity Line Facility', 'Cross-Border M&amp;A', 'International Arbitration', 'Rule 144', 'JOBS Act', 'Investor-State Disputes', 'SEC Compliance', 'Uplisting', 'Reg D 506(c)', 'Regulation S' );
$ticker_html = '';
foreach ( $ticker_terms as $t ) { $ticker_html .= '<span>' . $t . '</span>'; } ?>
<div class="ticker" aria-hidden="true">
	<div class="ticker-track"><?php echo $ticker_html . $ticker_html; ?></div>
</div>

<section class="stats-band">
	<div class="stats-inner">
		<div class="stat"><div class="num">40</div><div class="lbl">Years in International Law</div></div>
		<div class="stat"><div class="num">30+</div><div class="lbl">Years on Wall Street</div></div>
		<div class="stat"><div class="num">100s</div><div class="lbl">Companies Taken Public</div></div>
		<div class="stat"><div class="num">$B+</div><div class="lbl">Raised for Issuer Clients</div></div>
	</div>
</section>

<section class="section">
	<div class="wrap grid-2">
		<figure class="headshot-wrap">
			<img class="headshot" src="<?php echo altahawi_asset( 'andy-altahawi.jpg' ); ?>" alt="Andy Altahawi — international attorney and capital markets consultant">
			<figcaption>Andy Altahawi<span class="sub">Founder &amp; CEO, Adamson Brothers Corp.</span></figcaption>
		</figure>
		<div>
			<span class="eyebrow">A Dual-Discipline Career</span>
			<h2>Few advisors bring both qualifications. Fewer apply them in tandem.</h2>
			<p>Mr. Altahawi has spent his career operating at the intersection of three disciplines: U.S. securities law and SEC compliance, exchange qualification on NYSE and NASDAQ, and international corporate structuring. He has been involved — directly and through advisory mandates — in hundreds of public offerings and billions of dollars of capital raised across market cycles and regulatory regimes.</p>
			<ul class="flist">
				<li>Senior Vice President, Investment Banking — Prudential Securities (1994–1998), under Hardwick “Wick” Simmons, then President and CEO of Prudential Securities and later Chairman and CEO of Nasdaq</li>
				<li>Founder &amp; CEO, Adamson Brothers — FINRA-registered broker-dealer 1998–2007 (CRD #46684), now a capital markets advisory firm</li>
				<li>International legal practice since 1988 — law degree, Cairo University Law School, 1986; admitted to the Bar in 1988; Ph.D. in Finance, University of Szeged</li>
				<li>FINRA Series 3, 4, 6, 7, 24, 55, 63, 65 and 79 examinations held</li>
			</ul>
			<p style="margin-top:26px;"><a class="btn btn-navy" href="<?php echo esc_url( home_url( '/about/' ) ); ?>">Read the Full Profile</a></p>
		</div>
	</div>
</section>

<section class="section section-dark">
	<div class="wrap">
		<div class="section-head center">
			<span class="eyebrow">International Advisory</span>
			<h2>Cross-border law practice for a borderless economy</h2>
			<p class="lead">A multi-jurisdictional practice trained in civil law, common law, and public international law — advising issuers, boards, investors, and sovereign-facing parties across languages and legal systems.</p>
		</div>
		<div class="grid-3">
			<div class="card">
				<img class="icon" src="<?php echo altahawi_asset( 'icon-tribunal.png' ); ?>" alt="">
				<h3>International Commercial Arbitration</h3>
				<p>Neutral forums, flexible procedure, and confidential resolution of complex commercial disputes — including Bermuda-form insurance and reinsurance arbitration, negotiated through to final award.</p>
				<a class="more" href="<?php echo esc_url( home_url( '/international-advisory/' ) ); ?>">Learn more →</a>
			</div>
			<div class="card">
				<img class="icon" src="<?php echo altahawi_asset( 'icon-justice-scale.png' ); ?>" alt="">
				<h3>Investor-State &amp; Public International Law</h3>
				<p>Enforcement of bilateral and multilateral investment treaty rights, territorial and resource matters, sanctions, and questions of state responsibility before international tribunals.</p>
				<a class="more" href="<?php echo esc_url( home_url( '/international-advisory/' ) ); ?>">Learn more →</a>
			</div>
			<div class="card">
				<img class="icon" src="<?php echo altahawi_asset( 'icon-contract.png' ); ?>" alt="">
				<h3>Cross-Border M&amp;A &amp; Structuring</h3>
				<p>Asset and stock purchases, mergers, joint ventures, and strategic alliances across jurisdictions — and the structuring of foreign issuers for compliant entry into U.S. capital markets.</p>
				<a class="more" href="<?php echo esc_url( home_url( '/international-advisory/' ) ); ?>">Learn more →</a>
			</div>
		</div>
	</div>
</section>

<section class="section section-paper">
	<div class="wrap">
		<div class="section-head center">
			<span class="eyebrow">Two Worlds, One Practice</span>
			<h2>The law &amp; the Street</h2>
			<p class="lead">Most advisors know one of these worlds. Mr. Altahawi has spent decades in both — and clients feel the difference at every stage of a transaction.</p>
		</div>
		<div class="duo">
			<div class="duo-panel">
				<img class="photo" src="<?php echo altahawi_asset( 'advisory-1.jpg' ); ?>" alt="Contract execution — international legal practice">
				<div class="body">
					<span class="kicker">The Law</span>
					<h3>Counsel Without Borders</h3>
					<p>Cross-border structuring, international commercial contracts, arbitration through to final award, and governance counsel for public-company boards — practiced since 1988 across civil law, common law, and public international law systems.</p>
					<a class="more" href="<?php echo esc_url( home_url( '/international-advisory/' ) ); ?>">International Advisory →</a>
				</div>
			</div>
			<div class="duo-panel">
				<img class="photo" src="<?php echo altahawi_asset( 'nyse-floor.jpg' ); ?>" alt="New York Stock Exchange trading floor">
				<div class="body">
					<span class="kicker">The Street</span>
					<h3>Wall Street Discipline</h3>
					<p>Underwriting rigor learned inside Prudential Securities in the 1990s, sharpened over hundreds of public offerings through Adamson Brothers — now applied to direct listings, Regulation A+, and exchange qualification on NYSE and NASDAQ.</p>
					<a class="more" href="<?php echo esc_url( home_url( '/direct-nyse-listings/' ) ); ?>">Capital Markets →</a>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap">
		<div class="section-head">
			<span class="eyebrow">U.S. Capital Markets</span>
			<h2>The public markets, without the maze</h2>
			<p class="lead">Going public should be a disciplined, transparent, well-advised process. Every engagement is grounded in decades of underwriting rigor and exchange qualification experience.</p>
		</div>
		<div class="grid-3">
			<div class="card">
				<h3>Direct NASDAQ Listings</h3>
				<p>Go public without an IPO: no underwriter discount, no lock-up period, greater control, and access to a broad investor base. End-to-end NASDAQ qualification and listing readiness.</p>
				<a class="more" href="<?php echo esc_url( home_url( '/direct-nasdaq-listings/' ) ); ?>">Explore NASDAQ →</a>
			</div>
			<div class="card">
				<h3>Direct NYSE Listings</h3>
				<p>The prestige, liquidity, and investor confidence of the New York Stock Exchange — with clear guidance through the market value, shareholder, and price requirements of a direct listing.</p>
				<a class="more" href="<?php echo esc_url( home_url( '/direct-nyse-listings/' ) ); ?>">Explore NYSE →</a>
			</div>
			<div class="card">
				<h3>Equity Line Facility</h3>
				<p>Institutional post-listing financing of up to $750 million. Flexible, cost-effective access to growth capital once your company is public — drawn on your timetable, not the market's.</p>
				<a class="more" href="<?php echo esc_url( home_url( '/equity-line-facility/' ) ); ?>">Explore ELOC →</a>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap grid-2">
		<div>
			<span class="eyebrow">Career Highlights</span>
			<h2>Four decades. Two demanding professions.</h2>
			<ul class="timeline">
				<li>
					<span class="when">1988 — Present</span>
					<h3>International Legal Practice</h3>
					<p>Law degree, Cairo University Law School. Supreme Court attorney with reciprocal admissions in several jurisdictions; cross-border structuring, arbitration, and governance counsel alongside U.S.-admitted co-counsel.</p>
				</li>
				<li>
					<span class="when">1994 — 1998</span>
					<h3>Prudential Securities — SVP, Investment Banking</h3>
					<p>Public offerings, private placements, and structured corporate finance at one of the leading U.S. investment banks of the era, during the tenure of Hardwick “Wick” Simmons, then President and CEO of Prudential Securities and later Chairman and CEO of Nasdaq.</p>
				</li>
				<li>
					<span class="when">1998 — 2007</span>
					<h3>Adamson Brothers — Investment Bank</h3>
					<p>A multi-office SEC- and FINRA-registered broker-dealer (CRD #46684) active in trading, market making, and corporate finance — never the subject of a customer complaint or a regulatory citation from FINRA or the NASD.</p>
				</li>
				<li>
					<span class="when">2007 — Present</span>
					<h3>Adamson Brothers — Capital Markets Advisory</h3>
					<p>Listing readiness, Regulation A+ and registered offerings, direct listing advisory, and cross-border structuring for issuers entering the U.S. markets — with advisory exposure to widely-followed NYSE and NASDAQ direct listings.</p>
				</li>
			</ul>
		</div>
		<div class="img-frame">
			<img src="<?php echo altahawi_asset( 'central-park-skyline.jpg' ); ?>" alt="Midtown Manhattan skyline over Central Park, New York City">
		</div>
	</div>
</section>

<section class="section section-dark">
	<div class="wrap grid-2">
		<div class="img-frame">
			<img src="<?php echo altahawi_asset( 'advisory-2.jpg' ); ?>" alt="Gavel resting on law books">
		</div>
		<div>
			<span class="eyebrow">Transparency</span>
			<h2>A record, from the primary sources</h2>
			<p>Anyone evaluating an advisor should be able to see the record in one place. Mr. Altahawi publishes his full career and regulatory history — including a direct, source-linked account of the one regulatory matter in his forty-year career — so that nothing has to be taken on anyone's word alone.</p>
			<div class="hero-ctas">
				<a class="btn btn-gold" href="<?php echo esc_url( home_url( '/record/' ) ); ?>">Record &amp; Regulatory History</a>
				<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/record/longfin-statement/' ) ); ?>">The Longfin Statement</a>
			</div>
		</div>
	</div>
</section>

<div class="cta-band">
	<h2>Begin the conversation</h2>
	<p>Whether your company is preparing for a NASDAQ or NYSE listing, structuring a cross-border transaction, or facing an international dispute — the first consultation is confidential and without obligation.</p>
	<a class="btn btn-gold" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Mr. Altahawi</a>
	&nbsp;&nbsp;
	<a class="whatsapp-inline" href="<?php echo esc_url( altahawi_whatsapp_url() ); ?>" target="_blank" rel="noopener">WhatsApp <?php echo esc_html( ALTAHAWI_WHATSAPP_DISPLAY ); ?></a>
</div>

<?php get_footer(); ?>
