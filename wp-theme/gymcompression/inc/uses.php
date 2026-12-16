<?php
/**
 * Strony według zastosowania: /sport/<zastosowanie>/ (Sebastian 14.12.2026).
 *
 * Każdy kafelek „Wybierz według sportu” na stronie głównej prowadzi do własnej strony z innym doborem
 * i inną kolejnością produktów (np. na rower najpierw spodenki rowerowe). Dobór jest ten sam co w prototypie
 * (src/data/catalog.ts, useCollections), produkty wskazane po slugu. Bez nowych stron w bazie i bez wtyczki.
 * Produkty, których nie ma albo są niedostępne, są pomijane.
 */
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

const GC_USES_VER = '1';

function gc_uses() {
	return array(
	'bieganie' => array(
		'name'  => 'Bieganie',
		'h1'    => 'Odzież kompresyjna do biegania',
		'desc'  => 'Odzież do biegania Gym Compression: spodenki z legginsami i kieszonką na telefon, lekkie zestawy 2w1, rashguardy, legginsy i bluzy na chłodne poranki.',
		'intro' => 'Na bieganie najbardziej przydają się spodenki z legginsami, lekka koszulka kompresyjna i bluza na chłodniejsze poranki.',
		'slugs' => array( 'spodenki-siatkowe-z-legginsami-gym-compression', '2w1-gym-compression-olive-black', '2w1-gym-compression-prime-black-plus', 'spodenki-z-wzorzystymi-legginsami-gym-compression', 'spodenki-z-legginsami-gym-compression', '2w1-gym-compression-active-graphite-plus', '2w1-gym-compression-prime-green-plus', 'rashguard-z-krotkim-rekawem-gym-compression-prime-black', 'rashguard-z-krotkim-rekawem-gym-compression-active-graphite', 'rashguard-z-dlugim-rekawem-gym-compression-dark-graphite', 'legginsy-gym-compression-prime-black', 'legginsy-gym-compression-eclipse-grey', 'bluza-gym-compression-dark-graphite', '3w1-gym-compression-olive-black', '3w1-gym-compression-prime-black', '3w1-gym-compression-dark-graphite', 'szorty-treningowe-gym-compression', '5w1-gym-compression-shadow-black', '5w1-gym-compression-obsidian-black' ),
	),
	'rower' => array(
		'name'  => 'Rower',
		'h1'    => 'Odzież kompresyjna na rower',
		'desc'  => 'Odzież na rower Gym Compression: spodenki rowerowe z legginsami, rashguardy z długim rękawem, legginsy i zestawy 3w1, które nie krępują ruchów.',
		'intro' => 'Na rower najlepiej sprawdzają się spodenki z wbudowanymi legginsami, rashguard z długim rękawem i legginsy kompresyjne.',
		'slugs' => array( 'spodenki-rowerowe-gym-compression', 'spodenki-z-wzorzystymi-legginsami-gym-compression', 'spodenki-z-legginsami-gym-compression', 'spodenki-siatkowe-z-legginsami-gym-compression', '3w1-gym-compression-olive-black', '3w1-gym-compression-dark-graphite', 'rashguard-z-dlugim-rekawem-gym-compression-dark-graphite', 'rashguard-z-dlugim-rekawem-gym-compression-obsidian-black', 'rashguard-z-dlugim-rekawem-gym-compression-blue-shadow', 'rashguard-z-dlugim-rekawem-gym-compression-shadow-matrix', 'legginsy-gym-compression-prime-black', 'legginsy-gym-compression-blue-shadow', 'legginsy-gym-compression-shadow-matrix', '2w1-gym-compression-prime-black-plus', '5w1-spartan-blue-black', '2w1-gym-compression-olive-black', 'bluza-gym-compression-dark-graphite' ),
	),
	'outdoor' => array(
		'name'  => 'Outdoor i góry',
		'h1'    => 'Odzież kompresyjna na outdoor i w góry',
		'desc'  => 'Odzież na trening w terenie i w góry: zestawy z bluzą z kapturem, rashguardy z długim rękawem i legginsy do łączenia warstw.',
		'intro' => 'Na dwór i w góry warto mieć warstwy: bluzę z kapturem, rashguard z długim rękawem i legginsy. Najwięcej dają zestawy 4w1 do 7w1.',
		'slugs' => array( '7w1-gym-compression-obsidian-black', '5w1-gym-compression-shadow-black', '4w1-gym-compression-olive-black', '5w1-gym-compression-obsidian-black', '5w1-gym-compression-dark-graphite', '5w1-gym-compression-shadow-matrix', '5w1-gym-compression-blue-shadow', '5w1-gym-compression-graphite-storm', 'bluza-gym-compression-dark-graphite', 'bluza-gym-compression-obsidian-black', 'bluza-gym-compression-shadow-matrix', 'bluza-gym-compression-urban-grey', 'rashguard-z-dlugim-rekawem-gym-compression-dark-graphite', 'rashguard-z-dlugim-rekawem-gym-compression-obsidian-black', 'rashguard-z-dlugim-rekawem-gym-compression-olive-black', 'legginsy-gym-compression-prime-black', '5w1-spartan-grey-camo', '5w1-spartan-black-grey' ),
	),
	'fitness' => array(
		'name'  => 'Fitness i siłownia',
		'h1'    => 'Odzież kompresyjna na fitness i siłownię',
		'desc'  => 'Odzież na siłownię i fitness: rashguardy z krótkim rękawem, szorty treningowe, zestawy 2w1 i 3w1 oraz komplety 5w1 Gym Compression i Spartan.',
		'intro' => 'Na siłownię wystarczy koszulka kompresyjna i szorty, a zestawy 3w1 i 5w1 dają strój na każdy trening.',
		'slugs' => array( 'rashguard-z-krotkim-rekawem-gym-compression-prime-black', 'rashguard-z-krotkim-rekawem-gym-compression-dark-graphite', 'rashguard-z-krotkim-rekawem-gym-compression-active-graphite', 'rashguard-z-krotkim-rekawem-gym-compression-prime-green', 'szorty-treningowe-gym-compression', '2w1-gym-compression-prime-black', '2w1-gym-compression-active-graphite', '2w1-gym-compression-prime-green', '3w1-gym-compression-prime-black', '2w1-gym-compression-olive-black', 'spodenki-z-legginsami-gym-compression', '3w1-spartan-black-grey', '3w1-spartan-titanic-black', '5w1-gym-compression-shadow-black', '5w1-gym-compression-black-pixel', '5w1-gym-compression-black-white', '5w1-spartan-black-grey', 'bluza-gym-compression-black-pixel', 'legginsy-gym-compression-prime-black' ),
	),
	'pilka-nozna' => array(
		'name'  => 'Piłka nożna',
		'h1'    => 'Odzież kompresyjna do piłki nożnej',
		'desc'  => 'Odzież do piłki nożnej: koszulki kompresyjne, spodenki z legginsami, zestawy 2w1 na trening oraz dziecięce komplety Spartan na WF i trening piłkarski.',
		'intro' => 'Na trening piłkarski przydaje się koszulka kompresyjna, spodenki z legginsami i legginsy na chłodniejsze dni. Są też komplety dla dzieci.',
		'slugs' => array( '2w1-gym-compression-prime-black', '2w1-gym-compression-prime-green', '2w1-gym-compression-street-hood', '2w1-gym-compression-active-graphite', 'spodenki-z-wzorzystymi-legginsami-gym-compression', 'spodenki-z-legginsami-gym-compression', 'rashguard-z-krotkim-rekawem-gym-compression-prime-black', 'rashguard-z-krotkim-rekawem-gym-compression-prime-green', 'legginsy-gym-compression-prime-black', 'szorty-treningowe-gym-compression', '2w1-spartan-dzieciecy', '3w1-spartan-dzieciecy-krotki-rekaw', '3w1-spartan-dzieciecy-dlugi-rekaw', '4w1-spartan-dzieciecy-krotki-rekaw', '5w1-spartan-dzieciecy' ),
	),
	'sporty-walki' => array(
		'name'  => 'Sporty walki',
		'h1'    => 'Odzież kompresyjna do sportów walki i MMA',
		'desc'  => 'Odzież do sportów walki i MMA: rashguardy z długim i krótkim rękawem, zestawy Spartan z rashguardem, legginsami i szortami oraz spodenki z legginsami.',
		'intro' => 'Na sparing i trening MMA najważniejszy jest rashguard. Do niego legginsy i szorty, najlepiej w zestawie.',
		'slugs' => array( 'rashguard-z-dlugim-rekawem-gym-compression-obsidian-black', 'rashguard-z-dlugim-rekawem-gym-compression-dark-graphite', 'rashguard-z-dlugim-rekawem-gym-compression-blue-shadow', 'rashguard-z-dlugim-rekawem-gym-compression-shadow-matrix', 'rashguard-z-dlugim-rekawem-gym-compression-blackwhite', 'rashguard-z-dlugim-rekawem-gym-compression-black-pixel', 'rashguard-z-dlugim-rekawem-gym-compression-eclipse-grey', 'rashguard-z-dlugim-rekawem-gym-compression-olive-black', '3w1-spartan-titanic-black', '3w1-spartan-black-grey', '3w1-spartan-grey-black', '3w1-spartan-grey-camo', '4w1-spartan-black-blue', '5w1-spartan-black', 'rashguard-z-krotkim-rekawem-gym-compression-dark-graphite', 'rashguard-z-krotkim-rekawem-gym-compression-prime-black', 'rashguard-z-kapturem-gym-compression-streed-hood', 'spodenki-z-legginsami-gym-compression', 'legginsy-gym-compression-prime-black' ),
	),
	'joga' => array(
		'name'  => 'Joga i stretching',
		'h1'    => 'Odzież na jogę i stretching',
		'desc'  => 'Damska odzież na jogę, pilates i stretching Noir Fit: legginsy, topy sportowe, koszulki, longsleeve’y oraz zestawy z legginsami.',
		'intro' => 'Na jogę i stretching najlepiej sprawdzają się dopasowane legginsy i top albo koszulka, które nie przesuwają się przy ruchu.',
		'slugs' => array( '2w1-gym-compression-noir-fit-top-legginsy', '2w1-gym-compression-noir-fit-koszulka-legginsy', '2w1-gym-compression-noir-fit-longsleeve-legginsy', 'legginsy-damskie-gym-compression-noir-fit', 'top-sportowy-gym-compression-noir-fit', 'koszulka-damska-z-krotkim-rekawem-gym-compression-noir-fit', 'longsleeve-damski-gym-compression-noir-fit', '3w1-gym-compression-noir-fit-bluza-top-legginsy', '3w1-gym-compression-noir-fit-bluza-koszulka-legginsy', '3w1-gym-compression-noir-fit-bluza-longsleeve-legginsy', 'bluza-damska-z-kapturem-gym-compression-noir-fit', '5w1-gym-compression-noir-fit' ),
	),
	'trening-funkcjonalny' => array(
		'name'  => 'Trening funkcjonalny',
		'h1'    => 'Odzież kompresyjna na trening funkcjonalny i crossfit',
		'desc'  => 'Odzież na trening funkcjonalny i crossfit: zestawy 3w1 i 4w1, rashguardy z taśmą Slip-Stop, spodenki z legginsami i szorty treningowe.',
		'intro' => 'Na trening funkcjonalny i crossfit przydaje się strój, który się nie podwija: rashguard z taśmą Slip-Stop, spodenki z legginsami i legginsy.',
		'slugs' => array( '3w1-gym-compression-prime-black', '3w1-gym-compression-olive-black', '4w1-gym-compression-eclipse-grey', '4w1-gym-compression-olive-black', 'rashguard-z-krotkim-rekawem-gym-compression-prime-black', 'rashguard-z-krotkim-rekawem-gym-compression-dark-graphite', 'rashguard-z-krotkim-rekawem-gym-compression-shadow-matrix', 'rashguard-z-krotkim-rekawem-gym-compression-blackwhite', 'spodenki-z-wzorzystymi-legginsami-gym-compression', 'spodenki-z-legginsami-gym-compression', 'szorty-treningowe-gym-compression', 'legginsy-gym-compression-prime-black', '3w1-spartan-grey-black', '3w1-spartan-black-grey', '5w1-gym-compression-shadow-black', '5w1-gym-compression-olive-black' ),
	),
	);
}
function gc_use_url( $slug ) {
	return home_url( '/sport/' . $slug . '/' );
}
function gc_current_use() {
	$u = get_query_var( 'gc_use' );
	$all = gc_uses();
	return ( $u && isset( $all[ $u ] ) ) ? $u : '';
}

add_action( 'init', function () {
	add_rewrite_rule( '^sport/([a-z0-9-]+)/?$', 'index.php?gc_use=$matches[1]', 'top' );
	if ( get_option( 'gc_uses_ver' ) !== GC_USES_VER ) {
		flush_rewrite_rules( false );
		update_option( 'gc_uses_ver', GC_USES_VER );
	}
}, 98 );
add_filter( 'query_vars', function ( $v ) {
	$v[] = 'gc_use';
	return $v;
} );
// Nieznane zastosowanie: zwykłe 404.
add_action( 'template_redirect', function () {
	if ( get_query_var( 'gc_use' ) && ! gc_current_use() ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
	}
} );
// All in One SEO traktuje /sport/<zastosowanie>/ jak stronę bloga (zły tytuł, rel="next" na nieistniejącą stronę 2).
// Na tych stronach wyłączamy jego wyjście; tytuł, opis i canonical ustawia motyw poniżej.
add_filter( 'aioseo_disable', function ( $d ) {
	return gc_current_use() ? true : $d;
} );
add_filter( 'aioseo_disable_title_rewrites', function ( $d ) {
	return gc_current_use() ? true : $d;
} );
add_filter( 'pre_get_document_title', function ( $t ) {
	$u = gc_current_use();
	return $u ? gc_uses()[ $u ]['h1'] . ' | ' . get_bloginfo( 'name' ) : $t;
}, 20 );
add_action( 'wp_head', function () {
	$u = gc_current_use();
	if ( $u ) {
		echo '<meta name="description" content="' . esc_attr( gc_uses()[ $u ]['desc'] ) . '">' . "\n";
		echo '<link rel="canonical" href="' . esc_url( gc_use_url( $u ) ) . '">' . "\n";
	}
}, 2 );
add_filter( 'body_class', function ( $c ) {
	if ( gc_current_use() ) {
		$c[] = 'woocommerce';
		$c[] = 'woocommerce-page';
		$c[] = 'gc-use-page';
	}
	return $c;
} );

/** Produkty zastosowania w ustalonej kolejności (tylko opublikowane i dostępne). */
function gc_use_products( $slug ) {
	$out = array();
	foreach ( gc_uses()[ $slug ]['slugs'] as $s ) {
		$post = get_page_by_path( $s, OBJECT, 'product' );
		$p    = $post ? wc_get_product( $post ) : null;
		if ( $p && $p->is_visible() && $p->is_in_stock() ) {
			$out[] = $p;
		}
	}
	return $out;
}

add_filter( 'template_include', function ( $tpl ) {
	$u = gc_current_use();
	if ( ! $u ) {
		return $tpl;
	}
	status_header( 200 );
	return GC_DIR . '/inc/use-page.php';
}, 99 );
