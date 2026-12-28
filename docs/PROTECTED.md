# 許可なく変えない物

| 物 | 場所 | 目印 |
|---|---|---|
| 電話番号の計測 | `header.php`・`footer.php` | `js-tel-track`・`data-tel-place`・`tel:` のリンク |
| Googleタグマネージャーで使う部分 | `header.php`・`front-page.php`・`single-machine.php` | `dataLayer`・`id="gtm-…"`・`data-gtm` |
| URL | `functions.php` | 機器 `/machines/…`・種類 `/machine-type/…`・固定ページ |

`tests/check.py` が、改修の前後でこの3つが同じかを確かめます。
