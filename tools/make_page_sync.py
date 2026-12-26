"""Generate inc/page-content.php from altahawi-content-import.xml.

The generated file gives the theme an altahawi_sync_pages() function that
creates or updates every site page directly (same upsert behavior as
restore-pages.php, but built into the theme). functions.php calls it once
per content version, so deploying the theme deploys the content.
"""
import xml.etree.ElementTree as ET
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / "altahawi-content-import.xml"
OUT = ROOT / "altahawi-international" / "inc" / "page-content.php"

ns = {
    "content": "http://purl.org/rss/1.0/modules/content/",
    "wp": "http://wordpress.org/export/1.2/",
}

tree = ET.parse(SRC)
items = tree.getroot().find("channel").findall("item")
by_id = {}
pages = []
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
 * Site page content — generated from altahawi-content-import.xml.
 * altahawi_sync_pages() creates or updates every page (idempotent upsert),
 * sets the front page, and refreshes permalinks. functions.php runs it
 * once per ALTAHAWI_CONTENT_VER.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function altahawi_sync_pages() {
	$report = array();
	$slug_to_id = array();
"""]

for p in pages:
    term = "ALTAHAWI_HTML_%s" % p["id"]
    assert term not in p["content"]
    title = p["title"].replace("\\", "\\\\").replace("'", "\\'")
    parent_slug = by_id[p["parent"]]["slug"] if p["parent"] in by_id else ""
    php.append("\n\t$content = <<<'%s'\n%s\n%s;\n" % (term, p["content"], term))
    php.append("""\t$slug = '%(slug)s';
	$parent_slug = '%(parent_slug)s';
	$parent_id = $parent_slug && isset( $slug_to_id[ $parent_slug ] ) ? $slug_to_id[ $parent_slug ] : 0;
	$existing = get_page_by_path( $slug, OBJECT, 'page' );
	$args = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => '%(title)s',
		'post_name'    => $slug,
		'post_content' => $content,
		'post_parent'  => $parent_id,
		'menu_order'   => %(order)s,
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
""" % {"slug": p["slug"], "parent_slug": parent_slug, "title": title, "order": p["order"]})

php.append("""
	if ( ! empty( $slug_to_id['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $slug_to_id['home'] );
	}
	update_option( 'permalink_structure', '/%postname%/' );
	flush_rewrite_rules( true );
	update_option( 'altahawi_pages_report', $report );

	return $report;
}
""")

OUT.write_text("".join(php), encoding="utf-8")
print("wrote", OUT, OUT.stat().st_size, "bytes,", len(pages), "pages")
