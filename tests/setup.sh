#!/usr/bin/env bash
# 確認用のWordPressを作り、架空のデータを入れる（GitHub Actions の中で使う）
set -euo pipefail
WP=/tmp/wp
mkdir -p "$WP"; cd "$WP"
wp core download --locale=ja --quiet
wp config create --dbname=wp --dbuser=root --dbpass=root --dbhost=127.0.0.1 --quiet
wp db create --quiet
wp core install --url=http://localhost:8080 --title='サンプル機工' --admin_user=admin --admin_password="$(openssl rand -hex 12)" --admin_email=admin@example.com --skip-email --quiet
mkdir -p wp-content/themes/sample-kiko
cp -R "$GITHUB_WORKSPACE/base/theme/." wp-content/themes/sample-kiko/
wp theme activate sample-kiko --quiet
wp option update posts_per_page 3 --quiet
wp rewrite structure '/%postname%/' --quiet
page() { wp post create --post_type=page --post_status=publish --post_name="$1" --post_title="$2" --post_content="$3" --post_parent="${4:-0}" --porcelain; }
service=$(page service '販売・買取・レンタル' '<p>機器の販売、買取、レンタルをしています。</p>')
page rental 'レンタルの流れ' '<p>お問い合わせから納品までの流れです。</p>' "$service" >/dev/null
page contact 'お問い合わせ' '<p>電話かフォームでご連絡ください。</p>' >/dev/null
gen=$(wp term create machine_type '発電機' --slug=generator --porcelain)
wp term create machine_type 'ディーゼル発電機' --slug=diesel --parent="$gen" --porcelain >/dev/null
wp term create machine_type '高所作業車' --slug=lift --porcelain >/dev/null
machine() { id=$(wp post create --post_type=machine --post_status=publish --post_name="$1" --post_title="$2" --post_date="$5" --post_content='<p>見本用の説明文です。</p>' --porcelain); [ -n "$3" ] && wp post term set "$id" machine_type $3 --by=slug --quiet; wp post meta set "$id" maker '架空メーカー' --quiet; wp post meta set "$id" model "$4" --quiet; }
machine dg-25   'ディーゼル発電機 25kVA "静音型" & 防音' 'generator diesel' 'DG-25'  '2026-01-05 09:00:00'
machine dg-45   'ディーゼル発電機 45kVA'                    'diesel'           'DG-45'  '2026-01-04 09:00:00'
machine lift-10 '高所作業車 10m'                            'lift'             'L-10'   '2026-01-03 09:00:00'
machine lift-12 '高所作業車 12m'                            'lift'             'L-12'   '2026-01-02 09:00:00'
machine plain   '種類を付けていない機器'                    ''                 'P-1'    '2026-01-01 09:00:00'
wp rewrite flush --quiet
