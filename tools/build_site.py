"""Build andyaltahawi.com as a static site (Stripe-inspired design) into site/.

Content sources:
  - altahawi-content-import.xml        (v12: 12 pages incl. sec-comments)
  - altahawi-international/inc/page-content.php  (9.3 fork: FAQ items + facts page)
  - altahawi-international/inc/seo-keywords.php  (keyword taxonomy)
  - altahawi-international/assets      (all images)
Output: site/ ready for Render static hosting. Run: python tools/build_site.py
"""
import html
import json
import re
import shutil
import xml.etree.ElementTree as ET
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
THEME = ROOT / "altahawi-international"
WP_THEME = Path("C:/andyaltahawi-wp/altahawi-international")
OUT = ROOT / "site"

BASE_URL = "https://andyaltahawi.com"
EMAIL = "info@directlylisted.com"
WA_DISPLAY = "+1 949-529-2500"
WA_URL = ("https://wa.me/19495292500?text=Hello%20Mr.%20Altahawi%20%E2%80%94%20I%20would"
          "%20like%20to%20discuss%20a%20listing%20%2F%20advisory%20matter.")

WA_SVG = ('<svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" width="22" height="22" fill="currentColor">'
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
    "home": ("Andy Altahawi — International Attorney & Capital Markets Consultant | NYSE & NASDAQ Direct Listings",
             "Andy Altahawi combines 30+ years of senior U.S. investment banking with a four-decade international legal practice: NYSE and NASDAQ direct listings, Regulation A+, cross-border M&A, and international commercial arbitration."),
    "about": ("About Andy Altahawi — Veteran Investment Banker & International Attorney",
              "From Senior Vice President at Prudential Securities to founder of Adamson Brothers (FINRA CRD #46684), Andy Altahawi has guided hundreds of companies to the public markets while maintaining an international legal practice since 1988."),
    "international-advisory": ("International Advisory & Cross-Border Law Practice | Andy Altahawi",
                               "Cross-border M&A, international commercial arbitration, investor-state disputes, public international law, and multijurisdictional litigation strategy — international legal counsel for issuers, boards, and sovereign-facing matters."),
    "direct-nasdaq-listings": ("Direct NASDAQ Listings — Go Public Without an IPO | Andy Altahawi",
                               "NASDAQ direct listing advisory: requirements, qualification, listing readiness, and execution. Avoid IPO underpricing and lock-ups; access the public markets on your own terms with a veteran NASDAQ listing advisor."),
    "direct-nyse-listings": ("Direct NYSE Listings — Requirements & Advisory | Andy Altahawi",
                             "NYSE direct listing advisory for U.S. and international issuers: market-value and shareholder requirements, exchange qualification, and cross-border structuring for a New York Stock Exchange direct listing."),
    "equity-line-facility": ("Equity Line Facility (ELOC) — Post-Listing Capital up to $750M | Andy Altahawi",
                             "Issuer-driven post-listing equity financing: equity line facilities of up to $750 million, structured by the practice and referred to unaffiliated institutional investors, for newly listed and established public companies."),
    "record": ("Record and Regulatory History — Andy Altahawi",
               "The complete, source-linked record of Andy Altahawi's four-decade career in international law and U.S. capital markets, including a full and direct account of the 2018–2019 Longfin matter and its resolution."),
    "longfin-statement": ("The Longfin Matter — Andy Altahawi's Statement",
                          "Andy Altahawi's direct statement on the 2018–2019 SEC Longfin matter: the facts, the precise scope of the 2019 resolution, why he settled, and his position following the SEC's 2026 rescission of the no-deny policy."),
    "contact": ("Contact Andy Altahawi — International Advisory & Listings Consultation",
                "Request a confidential consultation on NYSE/NASDAQ listings, cross-border transactions, or international arbitration. Reach Andy Altahawi by email or WhatsApp at +1 949-529-2500."),
    "gallery": ("Gallery — Andy Altahawi in Photographs",
                "Photographs of Andy Altahawi at work across the world's financial capitals: the Nasdaq MarketSite, Wall Street and the New York Stock Exchange, boardrooms, and the Gulf."),
    "sitemap": ("Sitemap — andyaltahawi.com",
                "Every page on andyaltahawi.com: international advisory, NYSE and NASDAQ direct listings, equity line facilities, the regulatory record, gallery, and contact."),
    "sec-comments": ("Andy Altahawi Public SEC Comments on Certain Regulations in the Public Discourse",
                     "Andy Altahawi's public comment letters to the U.S. Securities and Exchange Commission — Regulation NMS trade-through and locked/crossed markets, 24-hour trading, electronic delivery, and Regulation Crypto Assets — each linked as a full PDF on sec.gov."),
    "faq": ("Frequently Asked Questions — Andy Altahawi",
            "Direct answers to the questions asked most about Andy Altahawi: who he is, his education and credentials, the Prudential Securities and Adamson Brothers years, his regulatory history including the Longfin matter, and how to reach him."),
    "facts": ("Andy Altahawi: Facts and Sources",
              "Verified facts about Andy Altahawi with primary sources: identity, education, bar admission, Prudential Securities, Adamson Brothers (CRD #46684), current advisory practice, and regulatory history."),
}

# slug -> (url path, page title shown in H1 overrides handled by XML titles)
PAGE_PATHS = {
    "longfin-statement": "record/longfin-statement",
}

NAV = """
<header class="site-header" id="siteHeader">
  <div class="header-inner">
    <a class="brand" href="/">
      <img class="brand-mark" src="/assets/img/favicon.svg" alt="Andy Altahawi AA monogram" width="40" height="40">
      <span class="brand-name"><span class="name">Andy Altahawi</span><span class="tagline">International Advisory &amp; Cross-Border Counsel</span></span>
    </a>
    <nav class="main-nav" id="mainNav" aria-label="Main">
      <a href="/about/">About</a>
      <a href="/international-advisory/">International Advisory</a>
      <div class="nav-drop">
        <button type="button" aria-expanded="false">Capital Markets <svg width="10" height="6" viewBox="0 0 10 6" fill="none"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button>
        <div class="drop-menu">
          <a href="/direct-nasdaq-listings/">Direct NASDAQ Listings</a>
          <a href="/direct-nyse-listings/">Direct NYSE Listings</a>
          <a href="/equity-line-facility/">Equity Line Facility</a>
        </div>
      </div>
      <div class="nav-drop">
        <button type="button" aria-expanded="false">Regulatory <svg width="10" height="6" viewBox="0 0 10 6" fill="none"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button>
        <div class="drop-menu">
          <a href="/record/">Record &amp; Regulatory History</a>
          <a href="/record/longfin-statement/">The Longfin Matter — Statement</a>
          <a href="/sec-comments/">Public SEC Comments</a>
          <a href="/facts/">Facts and Sources</a>
        </div>
      </div>
      <a href="/faq/">FAQ</a>
      <a class="btn btn-gold nav-cta" href="/contact/">Connect</a>
    </nav>
    <button class="nav-toggle" id="navToggle" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
  </div>
</header>
"""

FOOTER = """
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="f-col f-brand">
      <a class="brand" href="/"><img class="brand-mark" src="/assets/img/favicon.svg" alt="Andy Altahawi AA monogram" width="40" height="40"><span class="brand-name"><span class="name">Andy Altahawi</span></span></a>
      <p>International attorney and capital markets consultant. Founder &amp; CEO, Adamson Brothers Corp.</p>
    </div>
    <div class="f-col">
      <h4>Firm</h4>
      <a href="/about/">About</a>
      <a href="/gallery/">Gallery</a>
      <a href="/faq/">FAQ</a>
      <a href="/facts/">Facts and Sources</a>
      <a href="/contact/">Contact</a>
    </div>
    <div class="f-col">
      <h4>Capital Markets</h4>
      <a href="/direct-nasdaq-listings/">Direct NASDAQ Listings</a>
      <a href="/direct-nyse-listings/">Direct NYSE Listings</a>
      <a href="/equity-line-facility/">Equity Line Facility</a>
      <a href="/international-advisory/">International Advisory</a>
    </div>
    <div class="f-col">
      <h4>Regulatory</h4>
      <a href="/record/">Record &amp; Regulatory History</a>
      <a href="/record/longfin-statement/">The Longfin Statement</a>
      <a href="/sec-comments/">Public SEC Comments</a>
    </div>
    <div class="f-col">
      <h4>Connect</h4>
      <a href="mailto:__EMAIL__">__EMAIL__</a>
      <a href="__WA_URL__" target="_blank" rel="noopener">WhatsApp __WA_DISPLAY__</a>
    </div>
  </div>
  <div class="wrap footer-disclaimer">
    <strong>Important message:</strong> Andy Altahawi is an international non-U.S. attorney and capital markets consultant. Neither he nor Adamson Brothers Corp. is a registered broker-dealer, investment adviser or funding portal. Matters requiring U.S. legal advice or legal opinions are handled by U.S.-admitted counsel. Nothing on this website constitutes legal, investment, or tax advice, an offer to sell securities, or a solicitation of an offer to buy securities. Visitors should consult their own qualified advisors before acting on any information presented here.
  </div>
  <div class="wrap footer-legal">
    &copy; 2026 Andy Altahawi &middot; Adamson Brothers Corp. &middot; All rights reserved. &middot;
    <a href="/record/">Regulatory History</a> &middot; <a href="/gallery/">Gallery</a> &middot; <a href="/sitemap/">Sitemap</a>
  </div>
</footer>
<a class="wa-float" id="waFloat" href="#" role="button" aria-label="Chat on WhatsApp">__WA_SVG__</a>
<div class="wa-card" id="waCard" hidden>
  <div class="wa-head">__WA_SVG__<div><strong>Andy Altahawi</strong><span>Typically replies within a day</span></div><button class="wa-close" id="waClose" aria-label="Close">&times;</button></div>
  <p>Discuss a listing, cross-border transaction, or advisory matter — confidentially.</p>
  <a class="btn btn-wa" href="__WA_URL__" target="_blank" rel="noopener">Open WhatsApp &middot; __WA_DISPLAY__</a>
  <a class="wa-mail" href="mailto:__EMAIL__">or email __EMAIL__</a>
</div>
<script src="/site.js" defer></script>
</body>
</html>
"""

HEAD = """<!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>__TITLE__</title>
<meta name="description" content="__DESC__">
<meta name="keywords" content="__KEYWORDS__">
<link rel="canonical" href="__CANON__">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Andy Altahawi">
<meta property="og:title" content="__TITLE__">
<meta property="og:description" content="__DESC__">
<meta property="og:url" content="__CANON__">
<meta property="og:image" content="__BASE__/assets/img/andy-altahawi.jpg">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="icon" href="/assets/img/favicon-48.png" sizes="48x48" type="image/png">
<link rel="icon" href="/assets/img/favicon-96.png" sizes="96x96" type="image/png">
<link rel="icon" href="/assets/img/favicon-192.png" sizes="192x192" type="image/png">
<link rel="apple-touch-icon" href="/assets/img/favicon-180.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap">
<link rel="stylesheet" href="/style.css?v=1">
<script type="application/ld+json">__JSONLD__</script>
</head>
<body>
"""

CONTACT_CARD = """
<div class="contact-actions">
  <a class="contact-action" href="mailto:__EMAIL__">
    <span class="ca-icon">&#9993;</span>
    <span class="ca-body"><strong>Email</strong><span>__EMAIL__</span></span>
    <span class="ca-go">&rarr;</span>
  </a>
  <a class="contact-action" href="__WA_URL__" target="_blank" rel="noopener">
    <span class="ca-icon ca-wa">__WA_SVG__</span>
    <span class="ca-body"><strong>WhatsApp</strong><span>__WA_DISPLAY__ &middot; message any time</span></span>
    <span class="ca-go">&rarr;</span>
  </a>
</div>
<p class="small">Every message is read personally. Consultations are confidential and without obligation.</p>
"""


def tokens(s: str) -> str:
    return (s.replace("__EMAIL__", EMAIL).replace("__WA_URL__", WA_URL)
             .replace("__WA_DISPLAY__", WA_DISPLAY).replace("__WA_SVG__", WA_SVG)
             .replace("__BASE__", BASE_URL))


SERVICE_DESC = {
    "international-advisory": "International advisory and cross-border legal practice: cross-border M&A, international commercial arbitration, investor-state disputes, public international law, and multijurisdictional litigation strategy.",
    "direct-nasdaq-listings": "Advisory services for NASDAQ direct listings: listing readiness, registration statement strategy, exchange qualification, and cross-border structuring for international issuers.",
    "direct-nyse-listings": "Advisory services for NYSE direct listings: eligibility assessment, exchange application and qualification management, and preparation for the opening trade.",
    "equity-line-facility": "Structuring of issuer-driven equity line (ELOC) facilities and referral to unaffiliated institutional investors, with advisory support on terms, registration coordination, and exchange compliance. Not an offer of financing or securities.",
}


def jsonld(slug: str, title: str, desc: str, url: str, keywords: str, faq_items=None) -> str:
    """Same graph the WordPress theme emitted (Person, LegalService, WebSite,
    per-page Service / FAQPage / WebPage) so nothing is lost in the move."""
    home = BASE_URL + "/"
    img = BASE_URL + "/assets/img/"
    person = {
        "@type": "Person", "@id": home + "#andy-altahawi",
        "name": "Andy Altahawi",
        "jobTitle": "International Attorney, Investment Banker & Capital Markets Consultant",
        "description": ("International attorney (since 1988) and veteran U.S. investment banker advising on "
                        "NYSE and NASDAQ listings, direct listings, Regulation A+, cross-border M&A, and "
                        "international commercial arbitration."),
        "url": home,
        "image": img + "andy-altahawi.jpg",
        "worksFor": {"@id": home + "#org"},
        "alumniOf": [
            {"@type": "CollegeOrUniversity", "name": "Cairo University Law School"},
            {"@type": "CollegeOrUniversity", "name": "University of Szeged"},
        ],
        "knowsAbout": ["NYSE direct listings", "NASDAQ direct listings", "Regulation A+", "Regulation D",
                       "Regulation S", "SEC compliance", "Cross-border mergers and acquisitions",
                       "International commercial arbitration", "Investor-state disputes",
                       "Public international law", "Equity line facilities", "Corporate governance"],
        "sameAs": ["https://x.com/andyaltahawi"],
    }
    org = {
        "@type": "LegalService", "@id": home + "#org",
        "name": "Adamson Brothers Corp.",
        "address": {"@type": "PostalAddress", "streetAddress": "1621 Central Avenue",
                    "addressLocality": "Cheyenne", "addressRegion": "WY", "postalCode": "82001",
                    "addressCountry": "US"},
        "description": ("Capital markets advisory and international legal practice: exchange listing readiness, "
                        "direct listing advisory, issuer-driven Regulation A+ and registered offering preparation, and "
                        "cross-border structuring for issuers entering U.S. markets."),
        "disambiguatingDescription": ("Advisory and consulting services only. Not a registered broker-dealer, "
                                      "investment adviser, or funding portal; does not provide investment, legal "
                                      "(U.S.), or tax advice, and does not offer or sell securities. Guidance "
                                      "touching on U.S. legal matters is provided in coordination with affiliated "
                                      "U.S.-admitted securities attorneys."),
        "serviceType": ["NYSE and NASDAQ listing readiness and qualification advisory",
                        "Direct listing advisory", "issuer-driven Regulation A+ and registered offering preparation",
                        "Equity line facility structuring and referral to unaffiliated institutional investors",
                        "Cross-border corporate structuring", "International commercial arbitration counsel",
                        "Corporate governance advisory"],
        "url": home,
        "logo": {"@type": "ImageObject", "url": img + "favicon-512.png", "width": 512, "height": 512},
        "image": img + "favicon-512.png",
        "founder": {"@id": home + "#andy-altahawi"},
        "foundingDate": "1998",
        "areaServed": "Worldwide",
        "email": EMAIL,
        "telephone": "+1-949-529-2500",
        "knowsLanguage": ["en", "ar"],
    }
    website = {
        "@type": "WebSite", "@id": home + "#website", "url": home,
        "name": "Andy Altahawi — International Advisory & Cross-Border Counsel",
        "publisher": {"@id": home + "#andy-altahawi"},
        "keywords": keywords, "inLanguage": "en-US",
    }
    graph = [person, org, website,
             {"@type": "WebPage", "@id": url + "#webpage", "url": url, "name": title, "description": desc,
              "isPartOf": {"@id": home + "#website"}, "about": {"@id": home + "#andy-altahawi"},
              "inLanguage": "en-US"}]
    if slug in SERVICE_DESC:
        graph.append({"@type": "Service", "@id": url + "#service", "name": title.split(" — ")[0].split(" | ")[0],
                      "description": SERVICE_DESC[slug], "provider": {"@id": home + "#org"},
                      "areaServed": "Worldwide", "url": url})
    if faq_items:
        graph.append({
            "@type": "FAQPage", "@id": url + "#faq", "url": url, "name": title,
            "about": {"@id": home + "#andy-altahawi"}, "isPartOf": {"@id": home + "#website"},
            "mainEntity": [{"@type": "Question", "name": q,
                            "acceptedAnswer": {"@type": "Answer", "text": re.sub(r"<[^>]+>", " ", a).strip()}}
                           for q, a in faq_items],
        })
    return json.dumps({"@context": "https://schema.org", "@graph": graph}, ensure_ascii=False)


def base_page(slug: str, body: str, keywords: str, faq_items=None) -> str:
    title, desc = SEO[slug]
    path = "" if slug == "home" else PAGE_PATHS.get(slug, slug) + "/"
    url = f"{BASE_URL}/{path}"
    esc = lambda v: html.escape(v, quote=True)
    head = (HEAD.replace("__TITLE__", esc(title)).replace("__DESC__", esc(desc))
                .replace("__CANON__", url).replace("__KEYWORDS__", esc(keywords))
                .replace("__JSONLD__", jsonld(slug, title, desc, url, keywords, faq_items)))
    return tokens(head + NAV + body + FOOTER)


MESH = """<div class="mesh" aria-hidden="true"><div class="mesh-skew"><span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span><span class="blob b4"></span><span class="blob b5"></span></div></div>"""

TICKER_TERMS = ["NYSE Direct Listing", "NASDAQ Direct Listing", "Regulation A+", "Form S-1",
                "Form F-1", "Foreign Private Issuer", "Equity Line Facility", "Cross-Border M&amp;A",
                "International Arbitration", "Rule 144", "JOBS Act", "Investor-State Disputes",
                "SEC Compliance", "Uplisting", "Reg D 506(c)", "Regulation S"]


def home_body() -> str:
    t = "".join(f"<span>{x}</span>" for x in TICKER_TERMS)
    return f"""
<section class="hero">
  {MESH}
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <span class="tag-pill reveal">International Attorney &middot; Veteran Investment Banker &middot; Capital Markets Consultant</span>
      <h1 class="reveal d1">Global counsel for companies crossing borders — <em>and entering Wall&nbsp;Street.</em></h1>
      <p class="lead reveal d2">Andy Altahawi combines more than three decades of senior U.S. investment banking with a four-decade international legal practice. From cross-border structuring and international arbitration to NYSE and NASDAQ direct listings, clients receive banking discipline and legal precision from a single source.</p>
      <div class="hero-ctas reveal d3">
        <a class="btn btn-gold" href="/contact/">Request a Consultation</a>
        <a class="btn btn-outline" href="/international-advisory/">International Advisory</a>
      </div>
      <p class="hero-note reveal d4">Capital Markets &amp; Exchange Listing Experts &middot; Since 1994</p>
    </div>
    <div class="hero-visual reveal d2">
      <figure class="portrait-card">
        <img src="/assets/img/andy-altahawi.jpg" alt="Andy Altahawi — international attorney and capital markets consultant" width="500" height="750">
      </figure>
      <div class="chip chip-1"><span class="dot"></span>NYSE &middot; NASDAQ Direct Listings</div>
      <div class="chip chip-2"><strong class="tnum">1994</strong> On Wall Street since</div>
      <div class="chip chip-3"><strong class="tnum">$750M</strong> ELOC capacity</div>
    </div>
  </div>
</section>

<div class="ticker" aria-hidden="true"><div class="ticker-track">{t}{t}</div></div>

<section class="stats-band">
  <div class="wrap stats-inner">
    <div class="stat reveal"><div class="num tnum" data-count>40</div><div class="lbl">Years in International Law</div></div>
    <div class="stat reveal d1"><div class="num tnum" data-count>30+</div><div class="lbl">Years on Wall Street</div></div>
    <div class="stat reveal d2"><div class="num tnum" data-count>100s</div><div class="lbl">Companies Taken Public</div></div>
    <div class="stat reveal d3"><div class="num tnum">$B+</div><div class="lbl">Raised for Issuer Clients</div></div>
  </div>
</section>

<section class="section">
  <div class="wrap grid-2">
    <figure class="headshot-wrap reveal">
      <img class="headshot" src="/assets/img/andy-altahawi-about.jpg" alt="Andy Altahawi at his New York office overlooking the NYSE" loading="lazy">
      <figcaption>Andy Altahawi<span class="sub">Founder &amp; CEO, Adamson Brothers Corp.</span></figcaption>
    </figure>
    <div class="reveal d1">
      <span class="eyebrow">A Dual-Discipline Career</span>
      <h2>Few advisors bring both qualifications. Fewer apply them in tandem.</h2>
      <p>Mr. Altahawi has spent his career operating at the intersection of three disciplines: U.S. securities law and SEC compliance, exchange qualification on NYSE and NASDAQ, and international corporate structuring. He has been involved — directly and through advisory mandates — in hundreds of public offerings and billions of dollars of capital raised across market cycles and regulatory regimes.</p>
      <ul class="flist">
        <li>Senior Vice President, Investment Banking — Prudential Securities (1994 to 1998), under Hardwick &ldquo;Wick&rdquo; Simmons, then President and CEO of Prudential Securities and later Chairman and CEO of Nasdaq</li>
        <li>Founder &amp; CEO, Adamson Brothers — FINRA-registered broker-dealer 1998 to 2007 (CRD #46684), now a capital markets advisory firm</li>
        <li>International legal practice since 1988 — law degree, Cairo University Law School, 1986; admitted to the Bar in 1988; Ph.D. in Finance, University of Szeged</li>
        <li>FINRA Series 3, 4, 6, 7, 24, 55, 63, 65 and 79 examinations held</li>
      </ul>
      <p class="mt"><a class="btn btn-navy" href="/about/">Read the Full Profile</a></p>
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="wrap">
    <div class="section-head center reveal">
      <span class="eyebrow">International Advisory</span>
      <h2>Cross-border law practice for a borderless economy</h2>
      <p class="lead">A multi-jurisdictional practice trained in civil law, common law, and public international law — advising issuers, boards, investors, and sovereign-facing parties across languages and legal systems.</p>
    </div>
    <div class="grid-3">
      <div class="card reveal"><img class="icon" src="/assets/img/icon-tribunal.png" alt="" loading="lazy"><h3>International Commercial Arbitration</h3><p>Neutral forums, flexible procedure, and confidential resolution of complex commercial disputes — including Bermuda-form insurance and reinsurance arbitration, negotiated through to final award.</p><a class="more" href="/international-advisory/">Learn more &rarr;</a></div>
      <div class="card reveal d1"><img class="icon" src="/assets/img/icon-justice-scale.png" alt="" loading="lazy"><h3>Investor-State &amp; Public International Law</h3><p>Enforcement of bilateral and multilateral investment treaty rights, territorial and resource matters, sanctions, and questions of state responsibility before international tribunals.</p><a class="more" href="/international-advisory/">Learn more &rarr;</a></div>
      <div class="card reveal d2"><img class="icon" src="/assets/img/icon-contract.png" alt="" loading="lazy"><h3>Cross-Border M&amp;A &amp; Structuring</h3><p>Asset and stock purchases, mergers, joint ventures, and strategic alliances across jurisdictions — and the structuring of foreign issuers for compliant entry into U.S. capital markets.</p><a class="more" href="/international-advisory/">Learn more &rarr;</a></div>
    </div>
  </div>
</section>

<section class="section section-cream">
  <div class="wrap">
    <div class="section-head center reveal">
      <span class="eyebrow">Two Worlds, One Practice</span>
      <h2>The law &amp; the Street</h2>
      <p class="lead">Most advisors know one of these worlds. Mr. Altahawi has spent decades in both — and clients feel the difference at every stage of a transaction.</p>
    </div>
    <div class="duo">
      <div class="duo-panel reveal"><img class="photo" src="/assets/img/advisory-1.jpg" alt="Contract execution — international legal practice" loading="lazy"><div class="body"><span class="kicker">The Law</span><h3>Counsel Without Borders</h3><p>Cross-border structuring, international commercial contracts, arbitration through to final award, and governance counsel for public-company boards — practiced since 1988 across civil law, common law, and public international law systems.</p><a class="more" href="/international-advisory/">International Advisory &rarr;</a></div></div>
      <div class="duo-panel reveal d1"><img class="photo" src="/assets/img/nyse-floor.jpg" alt="New York Stock Exchange trading floor" loading="lazy"><div class="body"><span class="kicker">The Street</span><h3>Wall Street Discipline</h3><p>Underwriting rigor learned inside Prudential Securities in the 1990s, sharpened over hundreds of public offerings through Adamson Brothers — now applied to direct listings, Regulation A+, and exchange qualification on NYSE and NASDAQ.</p><a class="more" href="/direct-nyse-listings/">Capital Markets &rarr;</a></div></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head reveal">
      <span class="eyebrow">U.S. Capital Markets</span>
      <h2>The public markets, without the maze</h2>
      <p class="lead">Going public should be a disciplined, transparent, well-advised process. Every engagement is grounded in decades of underwriting rigor and exchange qualification experience.</p>
    </div>
    <div class="grid-3">
      <div class="card reveal"><h3>Direct NASDAQ Listings</h3><p>Go public without an IPO: no underwriter discount, no lock-up period, greater control, and access to a broad investor base. End-to-end NASDAQ qualification and listing readiness.</p><a class="more" href="/direct-nasdaq-listings/">Explore NASDAQ &rarr;</a></div>
      <div class="card reveal d1"><h3>Direct NYSE Listings</h3><p>The prestige, liquidity, and investor confidence of the New York Stock Exchange — with clear guidance through the market value, shareholder, and price requirements of a direct listing.</p><a class="more" href="/direct-nyse-listings/">Explore NYSE &rarr;</a></div>
      <div class="card reveal d2"><h3>Equity Line Facility</h3><p>Issuer-driven post-listing financing of up to $750 million, structured by the practice and referred to an unaffiliated institutional investor — drawn on your timetable, not the market's.</p><a class="more" href="/equity-line-facility/">Explore ELOC &rarr;</a></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap grid-2">
    <div class="reveal">
      <span class="eyebrow">Career Highlights</span>
      <h2>Four decades. Two demanding professions.</h2>
      <ul class="timeline">
        <li><span class="when tnum">1988 — Present</span><h3>International Legal Practice</h3><p>Law degree, Cairo University Law School. Supreme Court attorney with reciprocal admissions in several jurisdictions; cross-border structuring, arbitration, and governance counsel alongside U.S.-admitted co-counsel.</p></li>
        <li><span class="when tnum">1994 — 1998</span><h3>Prudential Securities — SVP, Investment Banking</h3><p>Public offerings, private placements, and structured corporate finance at one of the leading U.S. investment banks of the era, during the tenure of Hardwick &ldquo;Wick&rdquo; Simmons, then President and CEO of Prudential Securities and later Chairman and CEO of Nasdaq.</p></li>
        <li><span class="when tnum">1998 — 2007</span><h3>Adamson Brothers — Investment Bank</h3><p>A multi-office SEC- and FINRA-registered broker-dealer (CRD #46684) active in trading, market making, and corporate finance — never the subject of a customer complaint or a regulatory citation from FINRA or the NASD.</p></li>
        <li><span class="when tnum">2007 — Present</span><h3>Adamson Brothers — Capital Markets Advisory</h3><p>Listing readiness, issuer-driven Regulation A+ and registered offerings, direct listing advisory, and cross-border structuring for issuers entering the U.S. markets — with advisory exposure to widely-followed NYSE and NASDAQ direct listings.</p></li>
      </ul>
    </div>
    <div class="img-frame tall reveal d1"><img src="/assets/img/central-park-skyline.jpg" alt="Midtown Manhattan skyline over Central Park, New York City" loading="lazy"></div>
  </div>
</section>

<section class="section section-navy">
  <div class="wrap grid-2">
    <div class="img-frame reveal"><img src="/assets/img/advisory-2.jpg" alt="Gavel resting on law books" loading="lazy"></div>
    <div class="reveal d1">
      <span class="eyebrow">Transparency</span>
      <h2>A record, from the primary sources</h2>
      <p>Anyone evaluating an advisor should be able to see the record in one place. Mr. Altahawi publishes his full career and regulatory history — including a direct, source-linked account of the one regulatory matter in his forty-year career — so that nothing has to be taken on anyone's word alone.</p>
      <div class="hero-ctas">
        <a class="btn btn-gold" href="/record/">Record &amp; Regulatory History</a>
        <a class="btn btn-ghost" href="/record/longfin-statement/">The Longfin Statement</a>
      </div>
    </div>
  </div>
</section>

<section class="cta-band">
  {MESH}
  <div class="wrap center">
    <h2 class="reveal">Begin the conversation</h2>
    <p class="lead reveal d1">Whether your company is preparing for a NASDAQ or NYSE listing, structuring a cross-border transaction, or facing an international dispute — the first consultation is confidential and without obligation.</p>
    <div class="hero-ctas center reveal d2">
      <a class="btn btn-gold" href="/contact/">Contact Mr. Altahawi</a>
      <a class="btn btn-outline" href="__WA_URL__" target="_blank" rel="noopener">WhatsApp __WA_DISPLAY__</a>
    </div>
  </div>
</section>
"""


def page_body(title: str, content: str, slug: str, crumbs_parent=None) -> str:
    desc = SEO[slug][1]
    crumb = '<a href="/">Home</a>'
    if crumbs_parent:
        crumb += f' <span>/</span> <a href="/{crumbs_parent[1]}/">{crumbs_parent[0]}</a>'
    crumb += f" <span>/</span> {title}"
    return f"""
<section class="page-hero">
  {MESH}
  <div class="wrap">
    <nav class="crumbs reveal" aria-label="Breadcrumb">{crumb}</nav>
    <h1 class="reveal d1">{title}</h1>
    <p class="page-desc reveal d2">{desc}</p>
  </div>
</section>
<section class="section">
  <div class="wrap entry">
{content}
  </div>
</section>
"""


def extract_faq_items() -> list:
    php = (THEME / "inc" / "page-content.php").read_text(encoding="utf-8")
    body = php.split("function altahawi_faq_items()")[1].split("\n}")[0]
    items = re.findall(r"'q'\s*=>\s*'(.*?)',\s*'a'\s*=>\s*'(.*?)',\s*\)", body, re.S)
    assert len(items) >= 8, f"expected >=8 FAQ items, got {len(items)}"
    return [(q.replace("\\'", "'"), a.replace("\\'", "'")) for q, a in items]


def extract_facts() -> str:
    php = (THEME / "inc" / "page-content.php").read_text(encoding="utf-8")
    m = re.search(r"<<<'ALTAHAWI_HTML_30'\n(.*?)\nALTAHAWI_HTML_30;", php, re.S)
    assert m, "facts page nowdoc not found"
    return m.group(1)


def extract_keywords() -> str:
    php = (THEME / "inc" / "seo-keywords.php").read_text(encoding="utf-8")
    body = php.split("return array(")[1].rsplit(");", 1)[0]
    kws = re.findall(r'"((?:[^"\\]|\\.)+)"', body)
    kws = [k.replace("\\\"", "\"") for k in kws]
    assert len(kws) > 100, f"keyword extraction looks wrong: {len(kws)}"
    return ", ".join(dict.fromkeys(kws))


def load_xml_pages() -> dict:
    ns = {"content": "http://purl.org/rss/1.0/modules/content/",
          "wp": "http://wordpress.org/export/1.2/"}
    tree = ET.parse(ROOT / "altahawi-content-import.xml")
    items = tree.getroot().find("channel").findall("item")
    by_id = {it.find("wp:post_id", ns).text: it for it in items}
    pages = {}
    for it in items:
        slug = it.find("wp:post_name", ns).text
        title = it.find("title").text
        content = it.find("content:encoded", ns).text or ""
        content = content.replace("/wp-content/themes/altahawi-international/assets/img/", "/assets/img/")
        parent_id = it.find("wp:post_parent", ns).text
        parent = None
        if parent_id != "0" and parent_id in by_id:
            p = by_id[parent_id]
            parent = (p.find("title").text, p.find("wp:post_name", ns).text)
        pages[slug] = {"title": title, "content": content, "parent": parent}
    return pages


def write_page(slug: str, html: str):
    path = OUT if slug == "home" else OUT / PAGE_PATHS.get(slug, slug)
    path.mkdir(parents=True, exist_ok=True)
    (path / "index.html").write_text(html, encoding="utf-8")
    print(f"built /{'' if slug == 'home' else PAGE_PATHS.get(slug, slug) + '/'}")


def main():
    if OUT.exists():
        shutil.rmtree(OUT)
    OUT.mkdir(parents=True)

    # assets: prefer the v12 theme's asset tree (has all 43 gallery photos)
    src_assets = WP_THEME / "assets" if (WP_THEME / "assets").exists() else THEME / "assets"
    shutil.copytree(src_assets, OUT / "assets")

    tpl_dir = Path(__file__).resolve().parent / "site-assets"
    # new monogram (tools/make_logo.py) replaces the WordPress-era favicons
    for f in (tpl_dir / "brand").glob("favicon*"):
        shutil.copy2(f, OUT / "assets" / "img" / f.name)
    shutil.copy2(tpl_dir / "style.css", OUT / "style.css")
    shutil.copy2(tpl_dir / "site.js", OUT / "site.js")
    if (ROOT / "google22e8f855b2546f59.html").exists():
        shutil.copy2(ROOT / "google22e8f855b2546f59.html", OUT / "google22e8f855b2546f59.html")

    keywords = extract_keywords()
    pages = load_xml_pages()
    faq_items = extract_faq_items()
    facts_html = extract_facts()

    # referenced hero/content images must exist
    for img in ["andy-altahawi.jpg", "andy-altahawi-about.jpg", "nyse-floor.jpg",
                "central-park-skyline.jpg", "advisory-1.jpg", "advisory-2.jpg",
                "icon-tribunal.png", "icon-justice-scale.png", "icon-contract.png"]:
        assert (OUT / "assets" / "img" / img).exists(), f"missing asset {img}"

    # home
    write_page("home", base_page("home", tokens(home_body()), keywords))

    # XML pages
    for slug, pg in pages.items():
        if slug == "home":
            continue
        content = pg["content"]
        if slug == "contact":
            content = content.replace("[altahawi_contact_form]", CONTACT_CARD)
        if slug == "sitemap":
            content = content.replace(
                '<li><a href="/contact/">Contact</a>',
                '<li><a href="/faq/">Frequently Asked Questions</a> — direct answers about the career, the record, and the practice</li>\n\t'
                '<li><a href="/facts/">Facts and Sources</a> — verified facts with primary sources</li>\n\t'
                '<li><a href="/contact/">Contact</a>')
            content = content.replace("/wp-sitemap.xml", "/sitemap.xml").replace("wp-sitemap.xml", "sitemap.xml")
        content = tokens(content)
        write_page(slug, base_page(slug, page_body(pg["title"], content, slug, pg["parent"]), keywords))

    # FAQ (from 9.3 fork)
    faq_content = ('<p class="lead">Direct answers to the questions asked most often about Andy Altahawi &mdash; '
                   'his career, credentials, regulatory record, and how to reach him. Every answer is drawn from '
                   'the primary record published on this site.</p>\n')
    for q, a in faq_items:
        faq_content += f'<details class="faq-item"><summary>{q}</summary><div class="faq-a">{a}</div></details>\n'
    faq_content += ('<div class="notice"><p><strong>A question this page does not answer?</strong> Ask directly: '
                    f'<a href="mailto:{EMAIL}">{EMAIL}</a> &middot; WhatsApp {WA_DISPLAY} &middot; '
                    'The record, with primary sources, is at <a href="/record/">Record &amp; Regulatory History</a>.</p></div>')
    write_page("faq", base_page("faq", page_body("Frequently Asked Questions", faq_content, "faq"),
                                keywords, faq_items=faq_items))

    # Facts (from 9.3 fork)
    write_page("facts", base_page("facts", page_body("Andy Altahawi: Facts and Sources", facts_html, "facts"), keywords))

    # sitemap.xml / robots / llms / 404
    slugs = ["home"] + [s for s in pages if s != "home"] + ["faq", "facts"]
    urls = "".join(
        f"<url><loc>{BASE_URL}/{'' if s == 'home' else PAGE_PATHS.get(s, s) + '/'}</loc></url>"
        for s in slugs)
    (OUT / "sitemap.xml").write_text(
        '<?xml version="1.0" encoding="UTF-8"?>\n'
        f'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">{urls}</urlset>\n', encoding="utf-8")
    (OUT / "robots.txt").write_text(f"User-agent: *\nAllow: /\nSitemap: {BASE_URL}/sitemap.xml\n", encoding="utf-8")

    llms = (ROOT / "llms.txt").read_text(encoding="utf-8") if (ROOT / "llms.txt").exists() else ""
    if llms and "/sec-comments/" not in llms:
        llms = llms.replace("- [Contact](", "- [Public SEC Comments](https://andyaltahawi.com/sec-comments/)\n"
                            "- [Frequently Asked Questions](https://andyaltahawi.com/faq/)\n- [Contact](")
    (OUT / "llms.txt").write_text(llms or f"# Andy Altahawi\n\n{BASE_URL}/\n", encoding="utf-8")

    (OUT / "404.html").write_text(base_page("home", tokens(f"""<section class="page-hero">{MESH}<div class="wrap">
<nav class="crumbs">404</nav><h1>Page not found</h1>
<p class="page-desc">The page you were looking for does not exist or has moved. <a href="/">Return to the homepage</a>.</p>
</div></section>"""), keywords), encoding="utf-8")

    n_pages = len(list(OUT.rglob("index.html"))) + 1
    gallery = len(list((OUT / "assets" / "img" / "gallery").glob("*")))
    print(f"\nSite built: {n_pages} html files, {gallery} gallery photos, sitemap.xml + robots.txt + llms.txt")
    assert gallery == 43, f"gallery count {gallery} != 43"
    assert (OUT / "sec-comments" / "index.html").exists()
    assert (OUT / "record" / "longfin-statement" / "index.html").exists()


if __name__ == "__main__":
    main()
