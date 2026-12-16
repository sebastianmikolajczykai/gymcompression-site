<?php
/**
 * Dane sklepu i menu. Linki do kategorii liczone z WooCommerce po slugu kategorii,
 * więc adresy zostają takie jak w obecnym sklepie. Kategoria, której nie ma, po prostu znika z menu.
 */
defined( 'ABSPATH' ) || exit;

/** Dane firmy z obecnej stopki gymcompression.pl. */
function gc_company() {
	return array(
		'name'   => 'Gym Compression',
		'street' => 'ul. Karola Szajnochy 3a',
		'postal' => '38-200',
		'city'   => 'Jasło',
		'phone'  => '+48 888 269 999',
		'email'  => 'gymcompression@gmail.com',
	);
}
function gc_tel() {
	return preg_replace( '/[^\d+]/', '', gc_company()['phone'] );
}

/** Adres kategorii produktów po slugu; pusty, jeśli kategorii nie ma. */
function gc_cat_url( $slug ) {
	$t = get_term_by( 'slug', $slug, 'product_cat' );
	if ( ! $t ) {
		return '';
	}
	$u = get_term_link( $t );
	return is_wp_error( $u ) ? '' : $u;
}
function gc_cat_name( $slug, $fallback = '' ) {
	$t = get_term_by( 'slug', $slug, 'product_cat' );
	return $t ? $t->name : $fallback;
}
function gc_page_url( $slug ) {
	$p = get_page_by_path( $slug );
	return $p ? get_permalink( $p ) : '';
}
function gc_shop_url() {
	return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
}
function gc_search_url( $q ) {
	return add_query_arg( array( 's' => $q, 'post_type' => 'product' ), home_url( '/' ) );
}

/** Kategoria dziecięca: pierwsza istniejąca z listy (w obecnym sklepie jej jeszcze nie ma, produkty dziecięce są na Allegro). */
function gc_kids_url() {
	foreach ( array( 'odziez-dziecieca', 'odziez-kompresyjna-dziecieca', 'dzieci', 'dzieciece' ) as $s ) {
		$u = gc_cat_url( $s );
		if ( $u ) {
			return $u;
		}
	}
	return '';
}

/** Menu główne wzorem prototypu (Nowości, Męskie, Damskie, Dziecięce, Zestawy). */
function gc_nav() {
	$sets = array();
	foreach ( array( '2w1', '3w1', '4w1', '5w1', '7w1' ) as $n ) {
		$sets[] = array( 'label' => 'Zestawy ' . $n, 'url' => gc_cat_url( 'zestawy-kompresyjne-meskie-' . $n ) );
	}
	$sets[] = array( 'label' => 'Gym Compression', 'url' => gc_search_url( 'Gym Compression' ) );
	$sets[] = array( 'label' => 'Edycja Spartan', 'url' => gc_search_url( 'Spartan' ) );

	$items = array(
		array( 'label' => 'Nowości', 'url' => gc_search_url( 'Spartan' ) ), // jak „Zobacz wszystko” w sekcji Nowości; bez ?orderby=date (16.12.2026)
		array(
			'label' => 'Męskie',
			'url'   => gc_cat_url( 'odziez-meska' ),
			'all'   => 'Cała odzież męska',
			'cols'  => array(
				array( 'title' => 'Zestawy', 'links' => array_merge( array( array( 'label' => 'Wszystkie zestawy', 'url' => gc_cat_url( 'zestawy-kompresyjne-meskie' ) ) ), $sets ) ),
				array( 'title' => 'Odzież', 'links' => array(
					array( 'label' => 'Rashguardy z krótkim rękawem', 'url' => gc_cat_url( 'rashguardy-krotki-rekaw' ) ),
					array( 'label' => 'Rashguardy z długim rękawem', 'url' => gc_cat_url( 'rashguardy-dlugi-rekaw' ) ),
					array( 'label' => 'Legginsy kompresyjne', 'url' => gc_cat_url( 'legginsy' ) ),
					array( 'label' => 'Spodenki kompresyjne', 'url' => gc_cat_url( 'spodenki' ) ),
					array( 'label' => 'Bluzy kompresyjne', 'url' => gc_cat_url( 'bluzy' ) ),
				) ),
			),
		),
		array(
			'label' => 'Damskie',
			'url'   => gc_cat_url( 'odziez-damska' ),
			'all'   => 'Cała odzież damska',
			'cols'  => array(
				array( 'title' => 'Odzież', 'links' => array(
					array( 'label' => 'Zestawy damskie', 'url' => gc_cat_url( 'zestawy-kompresyjne-damskie' ) ),
				) ),
			),
		),
		array( 'label' => 'Dziecięce', 'url' => gc_kids_url() ),
		array(
			'label' => 'Zestawy',
			'url'   => gc_cat_url( 'zestawy-kompresyjne-meskie' ),
			'all'   => 'Wszystkie zestawy',
			'hot'   => true,
			'cols'  => array( array( 'title' => 'Zestawy', 'links' => $sets ) ),
		),
	);
	// Usuń pozycje i linki bez adresu (np. kategoria, której nie ma w sklepie).
	$out = array();
	foreach ( $items as $it ) {
		if ( empty( $it['url'] ) ) {
			continue;
		}
		if ( ! empty( $it['cols'] ) ) {
			foreach ( $it['cols'] as $k => $col ) {
				$it['cols'][ $k ]['links'] = array_values( array_filter( $col['links'], fn( $l ) => ! empty( $l['url'] ) ) );
			}
			$it['cols'] = array_values( array_filter( $it['cols'], fn( $c ) => ! empty( $c['links'] ) ) );
		}
		$out[] = $it;
	}
	return $out;
}

/** Linki pomocy (strony obecnego sklepu). */
function gc_help_links() {
	$l = array(
		array( 'Tabela rozmiarów', gc_page_url( 'tabela-rozmiarow' ) ),
		array( 'Wysyłka i dostawa', gc_page_url( 'wysylka-i-dostawa' ) ),
		array( 'Zwroty i reklamacje', gc_page_url( 'refund_returns' ) ),
		array( 'Kontakt', gc_page_url( 'kontakt' ) ),
	);
	return array_values( array_filter( $l, fn( $x ) => $x[1] ) );
}
