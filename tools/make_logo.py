"""Generate the AA monogram logo: one geometry -> favicon.svg + PNGs (48/96/180/192/512).

Design: rounded indigo-gradient tile (Stripe-inspired palette), white "AA" drawn
as one continuous zigzag stroke with a shared crossbar, so the mark also reads
as a rising chart line. Output goes to tools/site-assets/brand/ and is copied
over the theme favicons by build_site.py.
"""
from pathlib import Path
from PIL import Image, ImageDraw

OUT = Path(__file__).resolve().parent / "site-assets" / "brand"
OUT.mkdir(parents=True, exist_ok=True)

S = 512                      # design space
R = 112                      # tile corner radius
C0, C1 = (0x66, 0x5E, 0xFD), (0x2E, 0x2B, 0x8C)   # indigo-soft -> indigo-press
W = 38                       # stroke width
ZIG = [(118, 372), (196, 142), (274, 372), (352, 142), (430, 372)]
BAR = [(160, 292), (388, 292)]

# ---- SVG ----
pts = " ".join(f"{x},{y}" for x, y in ZIG)
svg = f"""<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {S} {S}">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#665efd"/>
      <stop offset="1" stop-color="#2e2b8c"/>
    </linearGradient>
  </defs>
  <rect width="{S}" height="{S}" rx="{R}" fill="url(#g)"/>
  <polyline points="{pts}" fill="none" stroke="#fff" stroke-width="{W}" stroke-linecap="round" stroke-linejoin="round"/>
  <line x1="{BAR[0][0]}" y1="{BAR[0][1]}" x2="{BAR[1][0]}" y2="{BAR[1][1]}" stroke="#fff" stroke-width="{W}" stroke-linecap="round"/>
</svg>
"""
(OUT / "favicon.svg").write_text(svg, encoding="utf-8")

# ---- PNG (draw at 4x, downsample) ----
K = 4
N = S * K
grad = Image.new("RGB", (N, N))
px = grad.load()
for y in range(N):
    for x in range(N):
        t = (x + y) / (2 * (N - 1))
        px[x, y] = tuple(int(C0[i] + (C1[i] - C0[i]) * t) for i in range(3))
mask = Image.new("L", (N, N), 0)
ImageDraw.Draw(mask).rounded_rectangle([0, 0, N - 1, N - 1], radius=R * K, fill=255)
tile = Image.new("RGBA", (N, N), (0, 0, 0, 0))
tile.paste(grad, (0, 0), mask)

d = ImageDraw.Draw(tile)
w = W * K
scaled = [(x * K, y * K) for x, y in ZIG]
d.line(scaled, fill="white", width=w, joint="curve")
for x, y in scaled:                       # round caps/joins
    d.ellipse([x - w / 2, y - w / 2, x + w / 2, y + w / 2], fill="white")
bar = [(x * K, y * K) for x, y in BAR]
d.line(bar, fill="white", width=w)
for x, y in bar:
    d.ellipse([x - w / 2, y - w / 2, x + w / 2, y + w / 2], fill="white")

for size in (512, 192, 180, 96, 48):
    tile.resize((size, size), Image.LANCZOS).save(OUT / f"favicon-{size}.png", optimize=True)

assert (OUT / "favicon-48.png").stat().st_size > 500
print("logo written to", OUT, "->", sorted(p.name for p in OUT.iterdir()))
