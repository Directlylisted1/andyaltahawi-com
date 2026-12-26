"""Build a static HTML preview of the Altahawi International WordPress theme.

Renders the same markup the PHP templates produce, using the page content
from altahawi-content-import.xml, into preview/ for a local static server.
"""
import shutil
import xml.etree.ElementTree as ET
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
THEME = ROOT / "altahawi-international"
OUT = ROOT / "preview"

WA_URL = ("https://wa.me/19495292500?text=Hello%20Mr.%20Altahawi%20%E2%80%94%20I%20would"
          "%20like%20to%20discuss%20a%20listing%20%2F%20advisory%20matter.")
WA_DISPLAY = "+1 949-529-2500"
EMAIL = "info@directlylisted.com"

WA_SVG = ('<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
          '<path d="M16.04 3C9.42 3 4.05 8.36 4.05 14.97c0 2.11.55 4.16 1.6 5.97L4 29l8.25-1.61'
          'a12 12 0 0 0 3.79.62h.01c6.61 0 11.98-5.36 11.98-11.97C28.03 8.36 22.65 3 16.04 3z'
          'm0 21.87h-.01a9.9 9.9 0 0 1-3.47-.64l-.25-.1-4.9.96.99-4.77-.16-.26a9.87 9.87 0 0 1'
          '-1.52-5.27c0-5.47 4.46-9.92 9.94-9.92a9.86 9.86 0 0 1 9.93 9.93c0 5.47-4.46 9.92-9.93'
          ' 9.92zm5.45-7.43c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17'
          '-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02'
          '-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67'
          '-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04'
          ' 2.5 0 1.47 1.07 2.89 1.22 3.09.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23'
          ' 1.37.2 1.88.12.58-.09 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57'
          '-.35z"/></svg>')

SEO = {
    "home": "Andy Altahawi — International Attorney & Capital Markets Consultant | NYSE & NASDAQ Direct Listings",
    "about": "About Andy Altahawi — Veteran Investment Banker & International Attorney",
    "international-advisory": "International Advisory & Cross-Border Law Practice | Andy Altahawi",
    "direct-nasdaq-listings": "Direct NASDAQ Listings — Go Public Without an IPO | Andy Altahawi",
    "direct-nyse-listings": "Direct NYSE Listings — Requirements & Advisory | Andy Altahawi",
    "equity-line-facility": "Equity Line Facility (ELOC) — Post-Listing Capital up to $750M | Andy Altahawi",
    "record": "Record and Regulatory History — Andy Altahawi",
    "longfin-statement": "The Longfin Matter — Andy Altahawi's Statement",
    "contact": "Contact Andy Altahawi — International Advisory & Listings Consultation",
    "gallery": "Gallery — Andy Altahawi in Photographs",
    "sitemap": "Sitemap — andyaltahawi.com",
}

HERO_MAP = {
    "about": "central-park-skyline.jpg",
    "international-advisory": "advisory-1.jpg",
    "direct-nasdaq-listings": "stock-market.jpg",
    "direct-nyse-listings": "nyse-floor.jpg",
    "equity-line-facility": "nyse-floor.jpg",
    "record": "advisory-2.jpg",
    "longfin-statement": "advisory-2.jpg",
    "contact": "central-park-skyline.jpg",
    "gallery": "stock-market.jpg",
    "sitemap": "central-park-skyline.jpg",
}

HEADER = """<!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{title}</title>
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="icon" href="/assets/img/favicon-48.png" sizes="48x48" type="image/png">
<link rel="apple-touch-icon" href="/assets/img/favicon-180.png">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600&display=swap">
<link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="site-header">
	<div class="header-inner">
		<a class="brand" href="/">
			<span class="brand-mark">AA</span>
			<span class="brand-name">
				<span class="name">Andy Altahawi</span>
				<span class="tag">International Advisory &amp; Cross-Border Counsel</span>
			</span>
		</a>
		<button class="nav-toggle" aria-label="Toggle navigation">&#9776;</button>
		<nav class="main-nav" aria-label="Primary">
			<ul>
				<li><a href="/about/">About</a></li>
				<li><a href="/international-advisory/">International Advisory</a></li>
				<li class="has-sub">
					<a href="/direct-nasdaq-listings/">Capital Markets</a>
					<div class="sub">
						<a href="/direct-nasdaq-listings/">Direct NASDAQ Listings</a>
						<a href="/direct-nyse-listings/">Direct NYSE Listings</a>
						<a href="/equity-line-facility/">Equity Line Facility</a>
					</div>
				</li>
				<li class="has-sub">
					<a href="/record/">Regulatory</a>
					<div class="sub">
						<a href="/record/">Record &amp; Regulatory History</a>
						<a href="/record/longfin-statement/">The Longfin Matter — Statement</a>
					</div>
				</li>
				<li class="nav-cta"><a href="/contact/">Contact</a></li>
			</ul>
		</nav>
	</div>
</header>
"""

FOOTER = f"""<footer class="site-footer">
	<div class="footer-top">
		<div class="footer-brand">
			<span class="name">Andy Altahawi</span>
			<p>International attorney, veteran investment banker, and capital markets consultant. Four decades at the intersection of U.S. securities practice, exchange qualification on NYSE and NASDAQ, and cross-border corporate law.</p>
		</div>
		<div>
			<h4>Practice</h4>
			<ul>
				<li><a href="/international-advisory/">International Advisory</a></li>
				<li><a href="/direct-nasdaq-listings/">Direct NASDAQ Listings</a></li>
				<li><a href="/direct-nyse-listings/">Direct NYSE Listings</a></li>
				<li><a href="/equity-line-facility/">Equity Line Facility</a></li>
			</ul>
		</div>
		<div>
			<h4>Firm</h4>
			<ul>
				<li><a href="/about/">About</a></li>
				<li><a href="/gallery/">Gallery</a></li>
				<li><a href="/record/">Record &amp; Regulatory History</a></li>
				<li><a href="/record/longfin-statement/">The Longfin Matter</a></li>
				<li><a href="/contact/">Contact</a></li>
			</ul>
		</div>
		<div>
			<h4>Contact</h4>
			<ul>
				<li><a href="mailto:{EMAIL}">{EMAIL}</a></li>
				<li><a href="{WA_URL}" target="_blank" rel="noopener">WhatsApp {WA_DISPLAY}</a></li>
				<li><a href="https://www.directlylisted.com" target="_blank" rel="noopener">directlylisted.com</a></li>
			</ul>
		</div>
	</div>
	<div class="footer-disclaimer">
		<strong>Important message:</strong> Andy Altahawi is an international non-US attorney. He is neither a registered broker-dealer, investment advisor, nor funding portal. Guidance touching on U.S. legal matters is provided in coordination with affiliated U.S.-admitted securities attorneys. Nothing on this website constitutes legal, investment, or tax advice, an offer to sell securities, or a solicitation of an offer to buy securities. Visitors should consult their own qualified advisors before acting on any information presented here.
	</div>
	<div class="footer-legal">
		&copy; 2026 Andy Altahawi &middot; Adamson Brothers Corp. &middot; All rights reserved. &middot;
		<a href="/record/">Regulatory History</a> &middot;
		<a href="/gallery/">Gallery</a> &middot;
		<a href="/sitemap/">Sitemap</a>
	</div>
</footer>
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
			<p class="wa-number">{WA_DISPLAY}</p>
			<a class="wa-start" href="{WA_URL}" target="_blank" rel="noopener">{WA_SVG} Start Chat on WhatsApp</a>
		</div>
	</div>
	<a class="wa-float" id="wa-float" href="{WA_URL}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp ({WA_DISPLAY})" aria-expanded="false">
		<span class="wa-pulse" aria-hidden="true"></span>
		<span class="wa-tip">WhatsApp {WA_DISPLAY}</span>
		{WA_SVG}
	</a>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {{
	var t = document.querySelector('.nav-toggle'), n = document.querySelector('.main-nav');
	if (t && n) t.addEventListener('click', function () {{ n.classList.toggle('open'); }});
	var f = document.getElementById('wa-float'), c = document.getElementById('wa-card');
	if (f && c) {{
		f.addEventListener('click', function (e) {{
			e.preventDefault();
			var open = !c.hidden;
			c.hidden = open;
			f.setAttribute('aria-expanded', String(!open));
		}});
		var x = c.querySelector('.wa-close');
		if (x) x.addEventListener('click', function () {{ c.hidden = true; f.setAttribute('aria-expanded', 'false'); }});
	}}
}});
</script>
</body>
</html>
"""

CONTACT_FORM = """<form class="af-form" method="post" action="#" onsubmit="alert('Preview only — the live form emails info@directlylisted.com'); return false;">
<label for="af_name">Full Name *</label><input type="text" id="af_name" name="af_name" required>
<label for="af_email">Email Address *</label><input type="email" id="af_email" name="af_email" required>
<label for="af_phone">Phone / WhatsApp</label><input type="tel" id="af_phone" name="af_phone">
<label for="af_topic">Area of Inquiry</label><select id="af_topic" name="af_topic"><option>NASDAQ / NYSE Direct Listing</option><option>Regulation A+ / Registered Offering</option><option>Equity Line Facility (ELOC)</option><option>Cross-Border M&amp;A / International Advisory</option><option>International Arbitration / Disputes</option><option>Media / Press</option><option>Other</option></select>
<label for="af_message">Message *</label><textarea id="af_message" name="af_message" required></textarea>
<button type="submit" class="btn btn-gold">Request a Confidential Consultation</button>
</form>"""

TICKER_TERMS = ["NYSE Direct Listing", "NASDAQ Direct Listing", "Regulation A+", "Form S-1",
                "Form F-1", "Foreign Private Issuer", "Equity Line Facility", "Cross-Border M&amp;A",
                "International Arbitration", "Rule 144", "JOBS Act", "Investor-State Disputes",
                "SEC Compliance", "Uplisting", "Reg D 506(c)", "Regulation S"]
_ticker = "".join(f"<span>{t}</span>" for t in TICKER_TERMS)
TICKER = f'<div class="ticker" aria-hidden="true"><div class="ticker-track">{_ticker}{_ticker}</div></div>'

FRONT_TOP = """<section class="hero">
	<div class="hero-bg" style="background-image:url('/assets/img/stock-market.jpg');"></div>
	<div class="hero-grad"></div>
	<div class="hero-inner">
		<span class="eyebrow">International Attorney &middot; Veteran Investment Banker &middot; Capital Markets Consultant</span>
		<h1>Global counsel for companies crossing borders — <em>and entering Wall Street</em>.</h1>
		<p class="lead">Andy Altahawi combines more than three decades of senior U.S. investment banking with a four-decade international legal practice. From cross-border structuring and international arbitration to NYSE and NASDAQ direct listings, clients receive banking discipline and legal precision from a single source.</p>
		<div class="hero-ctas">
			<a class="btn btn-gold" href="/contact/">Request a Consultation</a>
			<a class="btn btn-outline" href="/international-advisory/">International Advisory</a>
		</div>
		<p class="hero-note">Capital Markets &amp; Exchange Listing Experts &middot; Since 1994</p>
	</div>
</section>
"""

FRONT_BODY = """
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
			<img class="headshot" src="/assets/img/andy-altahawi.jpg" alt="Andy Altahawi — international attorney and capital markets consultant">
			<figcaption>Andy Altahawi<span class="sub">Founder &amp; CEO, Adamson Brothers Corp.</span></figcaption>
		</figure>
		<div>
			<span class="eyebrow">A Dual-Discipline Career</span>
			<h2>Few advisors bring both qualifications. Fewer apply them in tandem.</h2>
			<p>Mr. Altahawi has spent his career operating at the intersection of three disciplines: U.S. securities law and SEC compliance, exchange qualification on NYSE and NASDAQ, and international corporate structuring. He has been involved — directly and through advisory mandates — in hundreds of public offerings and billions of dollars of capital raised across market cycles and regulatory regimes.</p>
			<ul class="flist">
				<li>Senior Vice President, Investment Banking — Prudential Securities (1994–1998), under former NASDAQ Chairman Wick Simons</li>
				<li>Founder &amp; CEO, Adamson Brothers — FINRA-registered broker-dealer 1998–2007 (CRD #46684), now a capital markets advisory firm</li>
				<li>International legal practice since 1986 — Cairo University Law School; admitted to the Bar in 1988; Ph.D. in Finance, University of Szeged</li>
				<li>FINRA Series 3, 4, 6, 7, 24, 55, 63, 65 and 79 examinations held</li>
			</ul>
			<p style="margin-top:26px;"><a class="btn btn-navy" href="/about/">Read the Full Profile</a></p>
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
				<img class="icon" src="/assets/img/icon-tribunal.png" alt="">
				<h3>International Commercial Arbitration</h3>
				<p>Neutral forums, flexible procedure, and confidential resolution of complex commercial disputes — including Bermuda-form insurance and reinsurance arbitration, negotiated through to final award.</p>
				<a class="more" href="/international-advisory/">Learn more →</a>
			</div>
			<div class="card">
				<img class="icon" src="/assets/img/icon-justice-scale.png" alt="">
				<h3>Investor-State &amp; Public International Law</h3>
				<p>Enforcement of bilateral and multilateral investment treaty rights, territorial and resource matters, sanctions, and questions of state responsibility before international tribunals.</p>
				<a class="more" href="/international-advisory/">Learn more →</a>
			</div>
			<div class="card">
				<img class="icon" src="/assets/img/icon-contract.png" alt="">
				<h3>Cross-Border M&amp;A &amp; Structuring</h3>
				<p>Asset and stock purchases, mergers, joint ventures, and strategic alliances across jurisdictions — and the structuring of foreign issuers for compliant entry into U.S. capital markets.</p>
				<a class="more" href="/international-advisory/">Learn more →</a>
			</div>
		</div>
	</div>
</section>

<section class="section section-paper">
	<div class="wrap">
		<div class="section-head center">
			<span class="eyebrow">Two Worlds, One Practice</span>
			<h2>The law &amp; the Street</h2>
			<p class="lead">Most advisors know one of these worlds. Mr. Altahawi has spent forty years in both — and clients feel the difference at every stage of a transaction.</p>
		</div>
		<div class="duo">
			<div class="duo-panel">
				<img class="photo" src="/assets/img/advisory-1.jpg" alt="Contract execution — international legal practice">
				<div class="body">
					<span class="kicker">The Law</span>
					<h3>Counsel Without Borders</h3>
					<p>Cross-border structuring, international commercial contracts, arbitration through to final award, and governance counsel for public-company boards — practiced since 1986 across civil law, common law, and public international law systems.</p>
					<a class="more" href="/international-advisory/">International Advisory →</a>
				</div>
			</div>
			<div class="duo-panel">
				<img class="photo" src="/assets/img/nyse-floor.jpg" alt="New York Stock Exchange trading floor">
				<div class="body">
					<span class="kicker">The Street</span>
					<h3>Wall Street Discipline</h3>
					<p>Underwriting rigor learned inside Prudential Securities in the 1990s, sharpened over hundreds of public offerings through Adamson Brothers — now applied to direct listings, Regulation A+, and exchange qualification on NYSE and NASDAQ.</p>
					<a class="more" href="/direct-nyse-listings/">Capital Markets →</a>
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
				<a class="more" href="/direct-nasdaq-listings/">Explore NASDAQ →</a>
			</div>
			<div class="card">
				<h3>Direct NYSE Listings</h3>
				<p>The prestige, liquidity, and investor confidence of the New York Stock Exchange — with clear guidance through the market value, shareholder, and price requirements of a direct listing.</p>
				<a class="more" href="/direct-nyse-listings/">Explore NYSE →</a>
			</div>
			<div class="card">
				<h3>Equity Line Facility</h3>
				<p>Institutional post-listing financing of up to $750 million. Flexible, cost-effective access to growth capital once your company is public — drawn on your timetable, not the market's.</p>
				<a class="more" href="/equity-line-facility/">Explore ELOC →</a>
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
					<span class="when">1986 — Present</span>
					<h3>International Legal Practice</h3>
					<p>Law degree, Cairo University Law School. Supreme Court attorney with reciprocal admissions in several jurisdictions; cross-border structuring, arbitration, and governance counsel alongside U.S.-admitted co-counsel.</p>
				</li>
				<li>
					<span class="when">1994 — 1998</span>
					<h3>Prudential Securities — SVP, Investment Banking</h3>
					<p>Public offerings, private placements, and structured corporate finance at one of the leading U.S. investment banks of the era, during the tenure of Chairman &amp; CEO Wick Simons, former Chairman of NASDAQ.</p>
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
			<img src="/assets/img/central-park-skyline.jpg" alt="Midtown Manhattan skyline over Central Park, New York City">
		</div>
	</div>
</section>

<section class="section section-dark">
	<div class="wrap grid-2">
		<div class="img-frame">
			<img src="/assets/img/advisory-2.jpg" alt="Gavel resting on law books">
		</div>
		<div>
			<span class="eyebrow">Transparency</span>
			<h2>A complete record, from the primary sources</h2>
			<p>Anyone evaluating an advisor should be able to see the complete record in one place. Mr. Altahawi publishes his full career and regulatory history — including a direct, source-linked account of the one regulatory matter in his forty-year career — so that nothing has to be taken on anyone's word alone.</p>
			<div class="hero-ctas">
				<a class="btn btn-gold" href="/record/">Record &amp; Regulatory History</a>
				<a class="btn btn-outline" href="/record/longfin-statement/">The Longfin Statement</a>
			</div>
		</div>
	</div>
</section>
""" + f"""
<div class="cta-band">
	<h2>Begin the conversation</h2>
	<p>Whether your company is preparing for a NASDAQ or NYSE listing, structuring a cross-border transaction, or facing an international dispute — the first consultation is confidential and without obligation.</p>
	<a class="btn btn-gold" href="/contact/">Contact Mr. Altahawi</a>
	&nbsp;&nbsp;
	<a class="whatsapp-inline" href="{WA_URL}" target="_blank" rel="noopener">WhatsApp {WA_DISPLAY}</a>
</div>
"""

FRONT = HEADER.format(title=SEO["home"]) + FRONT_TOP + TICKER + FRONT_BODY + FOOTER

CTA_BAND = f"""<div class="cta-band">
	<h2>Discuss your matter in confidence</h2>
	<p>Consultations on exchange listings, cross-border transactions, and international disputes are confidential and without obligation.</p>
	<a class="btn btn-gold" href="/contact/">Request a Consultation</a>
	&nbsp;&nbsp;
	<a class="whatsapp-inline" href="{WA_URL}" target="_blank" rel="noopener">WhatsApp {WA_DISPLAY}</a>
</div>
"""


def page_html(title, content, crumbs_parent=None, slug=""):
    crumb = '<a href="/">Home</a>'
    if crumbs_parent:
        crumb += f' &nbsp;/&nbsp; <a href="/{crumbs_parent[1]}/">{crumbs_parent[0]}</a>'
    crumb += f" &nbsp;/&nbsp; {title}"
    wide = " entry-wide" if slug == "contact" else ""
    cta = "" if slug == "contact" else CTA_BAND
    hero_img = HERO_MAP.get(slug, "central-park-skyline.jpg")
    return (
        HEADER.format(title=SEO.get(slug, title))
        + f"""<section class="page-hero">
	<div class="hero-bg" style="background-image:url('/assets/img/{hero_img}');"></div>
	<div class="hero-grad"></div>
	<div class="hero-inner">
		<p class="crumbs">{crumb}</p>
		<h1>{title}</h1>
	</div>
</section>
<article class="entry{wide}">
{content}
</article>
{cta}"""
        + FOOTER
    )


def main():
    if OUT.exists():
        shutil.rmtree(OUT)
    OUT.mkdir(parents=True)

    shutil.copytree(THEME / "assets", OUT / "assets")
    shutil.copy2(THEME / "style.css", OUT / "style.css")

    (OUT / "index.html").write_text(FRONT, encoding="utf-8")

    ns = {
        "content": "http://purl.org/rss/1.0/modules/content/",
        "wp": "http://wordpress.org/export/1.2/",
    }
    tree = ET.parse(ROOT / "altahawi-content-import.xml")
    items = tree.getroot().find("channel").findall("item")
    by_id = {it.find("wp:post_id", ns).text: it for it in items}

    for it in items:
        slug = it.find("wp:post_name", ns).text
        if slug == "home":
            continue
        title = it.find("title").text
        content = it.find("content:encoded", ns).text or ""
        content = content.replace("[altahawi_contact_form]", CONTACT_FORM)
        content = content.replace(
            "/wp-content/themes/altahawi-international/assets/img/", "/assets/img/"
        )
        parent_id = it.find("wp:post_parent", ns).text
        parent = None
        path = OUT / slug
        if parent_id != "0" and parent_id in by_id:
            p = by_id[parent_id]
            parent = (p.find("title").text, p.find("wp:post_name", ns).text)
            path = OUT / parent[1] / slug
        path.mkdir(parents=True, exist_ok=True)
        (path / "index.html").write_text(
            page_html(title, content, parent, slug), encoding="utf-8"
        )
        print(f"built /{path.relative_to(OUT).as_posix()}/")

    print("Preview built at", OUT)


if __name__ == "__main__":
    main()
