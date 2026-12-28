"""改修の前後のHTMLを比べる。使い方: python3 check.py <前> <後>

1. 足した物（パンくずと構造化データ）を取り除くと、前のHTMLと1文字も違わない
2. 構造化データが読める形で、画面のパンくずと同じ内容になっている
3. パンくずのリンク先が全部開ける
"""
import html, json, re, sys, urllib.request
from pathlib import Path

before, after = Path(sys.argv[1]), Path(sys.argv[2])
NAV = re.compile(r'<nav class="breadcrumb".*?</nav>', re.S)
LD = re.compile(r'<script type="application/ld\+json">(.*?)</script>\n', re.S)
VER = re.compile(r'(themes/sample-kiko/style\.css\?ver=)[\d.]+')
NO_CRUMB = {"top", "not-found"}
errors, links = [], set()


def fail(page, message):
    errors.append(f"{page}: {message}")


if (before / "status.txt").read_text() != (after / "status.txt").read_text():
    fail("全体", "ページの状態（200や404）が前と違う")

pages = [line.split()[0] for line in (before / "status.txt").read_text().splitlines()]
for page in pages:
    old = (before / f"{page}.html").read_text()
    new = (after / f"{page}.html").read_text()
    stripped = LD.sub("", NAV.sub("", new))
    if VER.sub(r"\1X", stripped) != VER.sub(r"\1X", old):
        fail(page, "足した物のほかにも、HTMLが変わっている")
    for label, pattern in {
        "電話の計測": r'<a [^>]*href="tel:[^>]*>',
        "タグマネージャーの目印": r'<[^>]*(?:data-gtm=|id="gtm-)[^>]*>|dataLayer[^<]*',
    }.items():
        if re.findall(pattern, old) != re.findall(pattern, new):
            fail(page, f"{label}が前と違う")

    blocks = [json.loads(block) for block in LD.findall(new)]
    crumbs = [b for b in blocks if b.get("@type") == "BreadcrumbList"]
    nav = NAV.findall(new)
    if page in NO_CRUMB:
        if crumbs or nav:
            fail(page, "パンくずが要らないページに出ている")
    elif len(crumbs) != 1 or len(nav) != 1:
        fail(page, f"パンくずの数が違う（構造化データ{len(crumbs)}・画面{len(nav)}）")
    else:
        shown = [html.unescape(re.sub(r"<[^>]+>", "", li)) for li in re.findall(r"<li>(.*?)</li>", nav[0], re.S)]
        items = crumbs[0]["itemListElement"]
        if [i["name"] for i in items] != shown:
            fail(page, f"画面と構造化データの文字が違う {shown} / {[i['name'] for i in items]}")
        hrefs = [html.unescape(h) for h in re.findall(r'<a href="([^"]*)"', nav[0])]
        if hrefs != [i.get("item") for i in items[:-1]]:
            fail(page, "画面のリンク先と構造化データのリンク先が違う")
        if [i["position"] for i in items] != list(range(1, len(items) + 1)):
            fail(page, "順番の番号が続いていない")
        if any("item" not in i for i in items[:-1]):
            fail(page, "途中の段にリンク先が無い")
        links |= {i["item"] for i in items if "item" in i}
        print(f"{page}: {' > '.join(shown)}")
    if page == "top" and {b["@type"] for b in blocks} != {"Organization", "WebSite"}:
        fail(page, "会社とサイトの情報が無い")

for url in sorted(links):
    with urllib.request.urlopen(url) as response:
        if response.status != 200 or response.url != url:
            fail(url, "そのまま開けない（転送か、開けないページ）")

print(f"確認したページ {len(pages)}・リンク先 {len(links)}・問題 {len(errors)}")
print("\n".join(errors))
sys.exit(1 if errors else 0)
