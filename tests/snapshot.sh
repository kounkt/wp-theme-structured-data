#!/usr/bin/env bash
# 使い方: snapshot.sh <テーマのフォルダ> <保存先>　テーマを入れ替えて、全種類のページのHTMLを保存する
set -euo pipefail
rm -rf /tmp/wp/wp-content/themes/sample-kiko; mkdir -p /tmp/wp/wp-content/themes/sample-kiko "$2"
cp -R "$1/." /tmp/wp/wp-content/themes/sample-kiko/
while read -r name path; do
  code=$(curl -s -o "$2/$name.html" -w '%{http_code}' "http://localhost:8080$path")
  echo "$name $code $path"
done > "$2/status.txt" < "$(dirname "$0")/pages.txt"
cat "$2/status.txt"
