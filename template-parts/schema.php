<?php
/**
 * 構造化データ(JSON-LD)の出力テンプレートです。
 * AIO(生成AI検索最適化)対策として、Organization / WebSite / BreadcrumbList /
 * CreativeWork / Article 等の構造化データをページ種別ごとに出力します。
 *
 * header.php から get_template_part('template-parts/schema') で読み込まれ、
 * 各単一ページ(single-works.php 等)・一覧ページ(archive-works.php 等)から
 * ここで定義した designd_print_schema() / designd_print_breadcrumb_schema() /
 * designd_schema_organization_ref() を呼び出して使用します。
 *
 * @package DESIGN:D ver2
 */

if ( ! function_exists( 'designd_schema_organization_ref' ) ) {
	/**
	 * Article / CreativeWork の author・publisher・creator 等で使い回す、
	 * 簡易版の会社情報(Organization)を返します。
	 *
	 * @return array
	 */
	function designd_schema_organization_ref() {
		return array(
			'@type' => 'Organization',
			'name'  => 'デザインで株式会社',
			'url'   => home_url( '/' ),
			'logo'  => array(
				'@type' => 'ImageObject',
				'url'   => get_template_directory_uri() . '/assets/img/ogp/ogp2.jpg',
			),
		);
	}
}

if ( ! function_exists( 'designd_print_schema' ) ) {
	/**
	 * 連想配列をJSON-LDの<script>タグとして出力します。
	 *
	 * @param array $data schema.org に準拠した連想配列。
	 */
	function designd_print_schema( $data ) {
		if ( empty( $data ) ) {
			return;
		}
		$json = wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
		/* 本文中に偶然 "</script>" という文字列が含まれていた場合でも
		   HTMLが壊れないようにエスケープしておく(JSON_UNESCAPED_SLASHES指定のため念のため)。 */
		$json = str_replace( '</script>', '<\/script>', $json );
		echo "\n<script type=\"application/ld+json\">\n";
		echo $json; // phpcs:ignore -- 直前で wp_json_encode 済みのため無害。
		echo "\n</script>\n";
	}
}

if ( ! function_exists( 'designd_print_breadcrumb_schema' ) ) {
	/**
	 * パンくずリストのJSON-LD(BreadcrumbList)を出力します。
	 *
	 * @param array $items array( array('name' => '...', 'url' => '...(任意)'), ... )
	 *                      最後の要素(現在のページ)は url を省略可。
	 */
	function designd_print_breadcrumb_schema( $items ) {
		if ( empty( $items ) ) {
			return;
		}

		$list_items = array();
		foreach ( $items as $i => $item ) {
			if ( empty( $item['name'] ) ) {
				continue;
			}
			$entry = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $item['name'],
			);
			if ( ! empty( $item['url'] ) ) {
				$entry['item'] = $item['url'];
			}
			$list_items[] = $entry;
		}

		if ( empty( $list_items ) ) {
			return;
		}

		designd_print_schema(
			array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $list_items,
			)
		);
	}
}

/* ============================================================
 * トップページ専用: Organization + WebSite
 * サイト全体でこの1回のみ出力します(他ページでは重複させず、
 * Article/CreativeWork側の publisher/creator/author から
 * designd_schema_organization_ref() の簡易版を参照させる方式)。
 * ============================================================ */
if ( is_front_page() || is_home() ) {
	designd_print_schema(
		array(
			'@context'      => 'https://schema.org',
			'@type'         => 'Organization',
			'name'          => 'デザインで株式会社',
			'alternateName' => 'DESIGND',
			'url'           => home_url( '/' ),
			'logo'          => get_template_directory_uri() . '/assets/img/ogp/ogp2.jpg',
			'description'   => '企業やサービスの課題解決を軸に、ディレクション・制作を行うデザインエージェンシー。伴走型のブランディングプロジェクトでブランディングや経営課題など上流の課題に対しても広義のデザインで向き合います。',
			'address'       => array(
				'@type'           => 'PostalAddress',
				'postalCode'      => '150-0001',
				'addressRegion'   => '東京都',
				'addressLocality' => '渋谷区',
				'streetAddress'   => '神宮前5-13-10 グランドメゾン神宮前401',
				'addressCountry'  => 'JP',
			),
			'sameAs'        => array(
				'https://note.com/designd_saito',
				'https://www.facebook.com/DESIGNDINC',
				'https://www.instagram.com/designd__official/',
			),
		)
	);

	designd_print_schema(
		array(
			'@context' => 'https://schema.org',
			'@type'    => 'WebSite',
			'name'     => 'デザインで株式会社',
			'url'      => home_url( '/' ),
		)
	);
}
