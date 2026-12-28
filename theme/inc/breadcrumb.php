<?php
/**
 * パンくずリストと構造化データ
 *
 * 画面のパンくずと構造化データは、同じ配列から作る（片方だけ古くなるのを防ぐ）。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** 記事名などを、記号の変換が無い素の文字に戻す。 */
function sample_kiko_plain_text( string $text ): string {
	return trim( html_entity_decode( wp_strip_all_tags( $text ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
}

/** 機器の種類を、上の階層から順に並べる。 */
function sample_kiko_term_trail( WP_Term $term ): array {
	$trail = array();
	$ids   = array_reverse( get_ancestors( $term->term_id, $term->taxonomy, 'taxonomy' ) );
	foreach ( array_merge( $ids, array( $term->term_id ) ) as $id ) {
		$item = get_term( $id, $term->taxonomy );
		$link = get_term_link( $id, $term->taxonomy );
		if ( $item instanceof WP_Term && ! is_wp_error( $link ) ) {
			$trail[] = array( 'name' => sample_kiko_plain_text( $item->name ), 'url' => $link );
		}
	}
	return $trail;
}

/** 今のページのパンくず。要らないページでは空の配列を返す。 */
function sample_kiko_breadcrumb_items(): array {
	if ( is_front_page() || ! ( is_page() || is_singular( 'machine' ) || is_post_type_archive( 'machine' ) || is_tax( 'machine_type' ) ) ) {
		return array();
	}

	$items = array( array( 'name' => 'ホーム', 'url' => home_url( '/' ) ) );

	if ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_queried_object_id() ) ) as $id ) {
			if ( 'publish' !== get_post_status( $id ) ) {
				continue; // 公開していない親は、開けないリンクになるので出さない。
			}
			$items[] = array( 'name' => sample_kiko_plain_text( get_the_title( $id ) ), 'url' => get_permalink( $id ) );
		}
	} else {
		$items[] = array( 'name' => '機器一覧', 'url' => get_post_type_archive_link( 'machine' ) );
	}

	if ( is_tax( 'machine_type' ) ) {
		$items = array_merge( $items, sample_kiko_term_trail( get_queried_object() ) );
	}

	if ( is_paged() ) {
		$page    = (int) get_query_var( 'paged' );
		$items[] = array( 'name' => $page . 'ページ目', 'url' => get_pagenum_link( $page, false ) );
	}

	if ( is_singular( 'machine' ) ) {
		// 種類が複数ある時は、いちばん細かい種類を使う。
		$terms = get_the_terms( get_queried_object_id(), 'machine_type' );
		$trail = array();
		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			$candidate = sample_kiko_term_trail( $term );
			if ( count( $candidate ) > count( $trail ) ) {
				$trail = $candidate;
			}
		}
		$items = array_merge( $items, $trail );
	}

	if ( is_singular() ) {
		$id      = get_queried_object_id();
		$items[] = array( 'name' => sample_kiko_plain_text( get_the_title( $id ) ), 'url' => get_permalink( $id ) );
	}

	return $items;
}

/** 画面のパンくずを出す。 */
function sample_kiko_breadcrumb(): void {
	$items = sample_kiko_breadcrumb_items();
	if ( ! $items ) {
		return;
	}
	$last = count( $items ) - 1;
	echo '<nav class="breadcrumb" aria-label="現在の位置"><ol>';
	foreach ( $items as $i => $item ) {
		if ( $i === $last ) {
			printf( '<li><span aria-current="page">%s</span></li>', esc_html( $item['name'] ) );
		} else {
			printf( '<li><a href="%s">%s</a></li>', esc_url( $item['url'] ), esc_html( $item['name'] ) );
		}
	}
	echo '</ol></nav>';
}

/** 構造化データを head に出す。 */
add_action( 'wp_head', function () {
	$data = array();

	if ( is_front_page() ) {
		$home   = home_url( '/' );
		$name   = sample_kiko_plain_text( get_bloginfo( 'name' ) );
		$data[] = array( '@context' => 'https://schema.org', '@type' => 'Organization', '@id' => $home . '#organization', 'name' => $name, 'url' => $home );
		$data[] = array( '@context' => 'https://schema.org', '@type' => 'WebSite', '@id' => $home . '#website', 'name' => $name, 'url' => $home, 'publisher' => array( '@id' => $home . '#organization' ) );
	}

	$items = sample_kiko_breadcrumb_items();
	if ( $items ) {
		$list = array();
		foreach ( $items as $i => $item ) {
			$list[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $item['name'], 'item' => $item['url'] );
		}
		$data[] = array( '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list );
	}

	foreach ( $data as $block ) {
		// JSON_HEX_TAG：記事名に </script> が入っていても、ここで途切れない。
		echo '<script type="application/ld+json">' . wp_json_encode( $block, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . "</script>\n";
	}
}, 20 );
