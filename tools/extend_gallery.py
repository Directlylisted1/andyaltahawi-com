"""Add the remaining named photos from 'Andy AI photos' to the gallery.

Copies each unused file into assets/img/gallery/ with a numbered slug,
prints the <figure> HTML block to append to the Gallery page.
Skips: files already in the gallery, unnamed/numeric files, and exact
byte-size duplicates.
"""
import shutil
from pathlib import Path

SRC = Path(r"C:\Users\aadam\OneDrive\Pictures\Andy AI photos")
DST = Path(r"C:\andyaltahawi-wp\altahawi-international\assets\img\gallery")

# source filename -> (slug, caption)
NEW = [
    ("Andy NYC.jpg",                        ("17-new-york-city", "Out and about in New York City.")),
    ("Andy standing.jpg",                   ("18-manhattan-portrait", "A portrait in Manhattan.")),
    ("Andy Steet.webp",                     ("19-city-street", "On the street, New York.")),
    ("boardroom_executive_portrait.jpg",    ("20-boardroom-session", "In session — reviewing filings in the boardroom.")),
    ("dubai_business_portrait.jpg",         ("21-dubai-business", "Business in Dubai.")),
    ("dubai_cafe_portrait.jpg",             ("22-dubai-terrace", "A working morning on a Dubai terrace.")),
    ("executive_ceo_portrait.jpg",          ("23-executive-portrait", "Executive portrait, New York.")),
    ("executive_nasdaq_office_portrait.jpg",("24-market-screens", "Amid the market screens.")),
    ("executive_office_portrait_6.jpg",     ("25-midtown-desk", "At the desk, Midtown Manhattan.")),
    ("executive_office_portrait_7.jpg",     ("26-career-recognitions", "Among the recognitions of a forty-year career.")),
    ("executive_writing_notebook.jpg",      ("27-taking-notes", "Notes on the next transaction.")),
    ("fifth_avenue_profile_walk.jpg",       ("28-fifth-avenue", "A walk down Fifth Avenue.")),
    ("luxury_restaurant_nyse.jpg",          ("29-near-the-exchange", "Near the Exchange.")),
    ("man_nyc_terrace.jpg",                 ("30-manhattan-terrace", "Above the city — a Manhattan terrace.")),
    ("modern_office_portrait_1.jpg",        ("31-glass-office", "In the glass offices of a modern practice.")),
    ("modern_office_portrait_2.jpg",        ("32-study-portrait", "A relaxed moment in the study.")),
    ("nasdaq_boardroom_presentation.jpg",   ("33-nasdaq-presentation", "Presenting in a Nasdaq boardroom.")),
    ("nasdaq_ceo_portrait.jpg",             ("34-nasdaq-portrait", "Portrait at Nasdaq.")),
    ("nyc_waterfront_portrait.jpg",         ("35-nyc-waterfront", "On the New York waterfront.")),
    ("NYSE Andy.webp",                      ("36-at-the-nyse", "At the New York Stock Exchange.")),
    ("nyse_bell_celebration.jpg",           ("37-bell-ceremony", "A bell-ceremony moment at the New York Stock Exchange.")),
    ("professional_dubai_portrait.jpg",     ("38-dubai-portrait", "Portrait in Dubai.")),
    ("professional_office_portrait_1.jpg",  ("39-morning-review", "Morning review at the office.")),
    ("smart_casual_portrait.jpg",           ("40-smart-casual", "Smart casual, downtown.")),
    ("trading_floor_portrait.jpg",          ("41-trading-floor", "On the trading floor.")),
    ("wall_street_portrait_1.jpg",          ("42-wall-street", "Wall Street, New York.")),
    ("wall_street_walking_executive.jpg",   ("43-walking-wall-street", "Walking Wall Street.")),
    ("waterfront_portrait.jpg",             ("44-by-the-water", "By the water.")),
]

BASE = "/wp-content/themes/altahawi-international/assets/img/gallery/"

figures = []
seen_sizes = {p.stat().st_size for p in DST.glob("*.*")}
for fname, (slug, caption) in NEW:
    src = SRC / fname
    if not src.exists():
        print(f"SKIP (missing): {fname}")
        continue
    size = src.stat().st_size
    if size in seen_sizes:
        print(f"SKIP (duplicate content): {fname}")
        continue
    seen_sizes.add(size)
    ext = src.suffix.lower().lstrip(".")
    if ext == "jpeg":
        ext = "jpg"
    dst_name = f"{slug}.{ext}"
    shutil.copy2(src, DST / dst_name)
    figures.append(
        f'\t<figure class="gphoto"><img src="{BASE}{dst_name}" '
        f'alt="Andy Altahawi — {caption.rstrip(".")}" loading="lazy">'
        f"<figcaption><strong>Andy Altahawi</strong><span>{caption}</span></figcaption></figure>"
    )

print(f"copied {len(figures)} new gallery photos")
out = Path(__file__).with_name("new_figures.html")
out.write_text("\n".join(figures), encoding="utf-8")
print("figure HTML written to", out)
