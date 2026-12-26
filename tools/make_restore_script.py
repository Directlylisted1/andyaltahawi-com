"""Generate restore-pages.php from altahawi-content-import.xml.

The PHP script is uploaded to public_html via File Manager and visited once:
it recreates any missing pages directly with wp_insert_post (no importer
plugin involved), sets the front page, then deletes itself.

Also writes a cleaned WXR (no leading comment block) as altahawi-pages-v2.xml.
"""
import re
import xml.etree.ElementTree as ET
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / "altahawi-content-import.xml"
DESK = Path(r"C:\Users\aadam\OneDrive\Desktop")

KEY = "altahawi-restore-2026-key-8391"

ns = {
    "content": "http://purl.org/rss/1.0/modules/content/",
    "wp": "http://wordpress.org/export/1.2/",
}

tree = ET.parse(SRC)
items = tree.getroot().find("channel").findall("item")

pages = []
by_id = {}
for it in items:
    pid = it.find("wp:post_id", ns).text
    page = {
        "id": pid,
        "title": it.find("title").text or "",
        "slug": it.find("wp:post_name", ns).text,
        "parent": it.find("wp:post_parent", ns).text,
        "order": it.find("wp:menu_order", ns).text,
        "content": (it.find("content:encoded", ns).text or "").strip(),
    }
    by_id[pid] = page
    pages.append(page)

php = ["""<?php
/**
 * One-time page restore for andyaltahawi.com.
 * Upload to public_html, visit:
 *   https://andyaltahawi.com/restore-pages.php?key=%s
 * Recreates any missing pages, sets the front page, then deletes itself.
 */
require_once __DIR__ . '/wp-load.php';

if ( ! isset( $_GET['key'] ) || $_GET['key'] !== '%s' ) {
    http_response_code( 403 );
    exit( 'Forbidden' );
}

header( 'Content-Type: text/plain; charset=UTF-8' );
$made = array();
$slug_to_id = array();
""" % (KEY, KEY)]

for p in pages:
    term = "ALTAHAWI_HTML_%s" % p["id"]
    # nowdoc terminator must not collide with content
    assert term not in p["content"]
    php.append(
        "\n$content_%s = <<<'%s'\n%s\n%s;\n" % (p["id"], term, p["content"], term)
    )
    php.append(
        """
$slug = '%(slug)s';
$parent_slug = '%(parent_slug)s';
$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
$existing = get_page_by_path( $slug, OBJECT, 'page' );
$args = array(
    'post_type'    => 'page',
    'post_status'  => 'publish',
    'post_title'   => '%(title)s',
    'post_name'    => $slug,
    'post_content' => $content_%(id)s,
    'post_parent'  => $parent_id,
    'menu_order'   => %(order)s,
);
if ( $existing ) {
    $args['ID'] = $existing->ID;
    $id = wp_update_post( $args );
    $slug_to_id[ $slug ] = $existing->ID;
    $made[] = is_wp_error( $id ) ? "FAILED  /$slug/: " . $id->get_error_message()
                                 : "updated /$slug/ (ID {$existing->ID})";
} else {
    $id = wp_insert_post( $args );
    $slug_to_id[ $slug ] = $id;
    $made[] = is_wp_error( $id ) ? "FAILED  /$slug/: " . $id->get_error_message()
                                 : "created /$slug/ (ID $id)";
}
"""
        % {
            "slug": p["slug"],
            "parent_slug": by_id[p["parent"]]["slug"] if p["parent"] in by_id else "",
            "title": p["title"].replace("\\", "\\\\").replace("'", "\\'"),
            "id": p["id"],
            "order": p["order"],
        }
    )

php.append("""
// Front page + permalinks
if ( isset( $slug_to_id['home'] ) && $slug_to_id['home'] ) {
    update_option( 'show_on_front', 'page' );
    update_option( 'page_on_front', $slug_to_id['home'] );
}
update_option( 'permalink_structure', '/%postname%/' );
flush_rewrite_rules( true );

echo "Page restore complete:\\n\\n" . implode( "\\n", $made ) . "\\n";

// Self-destruct so this cannot be run again.
if ( @unlink( __FILE__ ) ) {
    echo "\\nThis script has deleted itself.\\n";
} else {
    echo "\\nIMPORTANT: delete restore-pages.php from public_html now.\\n";
}
""")

out = ROOT / "restore-pages.php"
out.write_text("".join(php), encoding="utf-8")
print("wrote", out, out.stat().st_size, "bytes")

# Cleaned WXR without the leading comment block, fresh name
raw = SRC.read_text(encoding="utf-8")
cleaned = re.sub(r"<!--.*?-->\s*", "", raw, count=1, flags=re.S)
v2 = ROOT / "altahawi-pages-v2.xml"
v2.write_text(cleaned, encoding="utf-8")
print("wrote", v2, v2.stat().st_size, "bytes")

import shutil
shutil.copy2(out, DESK / "restore-pages.php")
shutil.copy2(v2, DESK / "altahawi-pages-v2.xml")
print("copied both to Desktop")
