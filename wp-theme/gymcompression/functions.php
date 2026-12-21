<?php
/**
 * Gym Compression: motyw potomny Astry.
 * Wygląd nowej strony (prototyp 2026) na obecnym WooCommerce. Adresy produktów i kategorii bez zmian.
 */
defined( 'ABSPATH' ) || exit;

define( 'GC_VER', '1.0.0' );
define( 'GC_DIR', get_stylesheet_directory() );
define( 'GC_URI', get_stylesheet_directory_uri() );

/** Wersja pliku do adresu (data zmiany), żeby przeglądarki i cache brały nową wersję po aktualizacji. */
function gc_v( $rel ) {
	$p = GC_DIR . '/' . $rel;
	return file_exists( $p ) ? GC_VER . '.' . filemtime( $p ) : GC_VER;
}

require GC_DIR . '/inc/data.php';
require GC_DIR . '/inc/setup.php';
require GC_DIR . '/inc/shop.php';
require GC_DIR . '/inc/newsletter.php';
require GC_DIR . '/inc/favorites.php';
require GC_DIR . '/inc/size-advisor.php';
require GC_DIR . '/inc/uses.php';

/* ---------- Style, fonty, skrypty ---------- */
add_action( 'wp_enqueue_scripts', function () {
	$parent = wp_style_is( 'astra-theme-css', 'registered' ) ? array( 'astra-theme-css' ) : array();
	wp_enqueue_style( 'gc-base', GC_URI . '/assets/css/gc-base.css', $parent, gc_v( 'assets/css/gc-base.css' ) );
	wp_enqueue_style( 'gc-woo', GC_URI . '/assets/css/gc-woo.css', array( 'gc-base' ), gc_v( 'assets/css/gc-woo.css' ) );
	wp_add_inline_style( 'gc-base', gc_font_faces() );
	if ( is_front_page() ) {
		wp_enqueue_style( 'gc-home', GC_URI . '/assets/css/gc-home.css', array( 'gc-base' ), gc_v( 'assets/css/gc-home.css' ) );
		wp_enqueue_script( 'gc-home', GC_URI . '/assets/js/gc-home.js', array(), gc_v( 'assets/js/gc-home.js' ), true );
	}
	if ( is_page( 'tabela-rozmiarow' ) ) {
		wp_enqueue_style( 'gc-sizes', GC_URI . '/assets/css/gc-sizes.css', array( 'gc-base' ), gc_v( 'assets/css/gc-sizes.css' ) );
	}
	wp_enqueue_style( 'gc-newsletter', GC_URI . '/assets/css/gc-newsletter.css', array( 'gc-base' ), gc_v( 'assets/css/gc-newsletter.css' ) );
	wp_enqueue_script( 'gc-newsletter', GC_URI . '/assets/js/gc-newsletter.js', array(), gc_v( 'assets/js/gc-newsletter.js' ), true );
	wp_enqueue_script( 'gc', GC_URI . '/assets/js/gc.js', array(), gc_v( 'assets/js/gc.js' ), true );
	wp_localize_script( 'gc', 'gcData', array(
		'store'  => esc_url_raw( rest_url( 'wc/store/v1/products' ) ),
		'search' => esc_url_raw( home_url( '/' ) ),
		'cats'   => gc_search_cats(),
		'l'      => array(
			'products' => 'Produkty',
			'cats'     => 'Kategorie',
			'all'      => 'Pokaż wszystkie wyniki',
			'none'     => 'Brak wyników. Sprawdź pisownię albo wybierz kategorię z menu.',
		),
	) );
	// Licznik i suma koszyka w nagłówku odświeżane przez fragmenty WooCommerce (strony z pamięci podręcznej też).
	if ( function_exists( 'WC' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' );
	}
}, 20 );

/** Fonty z motywu (licencja OFL, pliki z @fontsource): Open Sans, Barlow Semi Condensed, Roboto Condensed dla cyrylicy. */
function gc_font_faces() {
	$u   = GC_URI . '/assets/fonts/';
	$lat = 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD';
	$ext = 'U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF';
	$cyr = 'U+0301,U+0400-045F,U+0490-0491,U+04B0-04B1,U+2116';
	$css = '';
	foreach ( array( 400, 600, 700 ) as $w ) {
		foreach ( array( 'latin' => $lat, 'latin-ext' => $ext, 'cyrillic' => $cyr ) as $sub => $range ) {
			$css .= "@font-face{font-family:'Open Sans';font-style:normal;font-display:swap;font-weight:$w;src:url({$u}opensans-$sub-$w.woff2) format('woff2');unicode-range:$range}";
		}
	}
	foreach ( array( 600, 700 ) as $w ) {
		$css .= "@font-face{font-family:'Barlow Semi Condensed';font-style:normal;font-display:swap;font-weight:$w;src:url({$u}barlowsc-latin-$w.woff2) format('woff2');unicode-range:$lat}";
		$css .= "@font-face{font-family:'Barlow Semi Condensed';font-style:normal;font-display:swap;font-weight:$w;src:url({$u}barlowsc-latin-ext-$w.woff2) format('woff2');unicode-range:$ext}";
		$css .= "@font-face{font-family:'Barlow Semi Condensed';font-style:normal;font-display:swap;font-weight:$w;src:url({$u}robotocond-cyrillic-$w.woff2) format('woff2');unicode-range:$cyr}";
	}
	return $css;
}

add_action( 'wp_head', function () {
	echo '<link rel="preload" href="' . esc_url( GC_URI . '/assets/fonts/opensans-latin-400.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preload" href="' . esc_url( GC_URI . '/assets/fonts/barlowsc-latin-600.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<meta name="color-scheme" content="only light">' . "\n";
}, 1 );

/* Favicon: znak S marki. Główne źródło to Ikona witryny w WordPressie (Wygląd > Dostosuj > Tożsamość witryny),
   ustawiona na ten sam znak. Gdy ikona witryny nie jest ustawiona, motyw podaje własny zestaw z assets/img/icons. */
add_action( 'wp_head', function () {
	if ( function_exists( 'has_site_icon' ) && has_site_icon() ) {
		return;
	}
	$u = GC_URI . '/assets/img/icons/';
	echo '<link rel="icon" href="' . esc_url( $u . 'favicon.ico?v=4' ) . '" sizes="48x48">' . "\n";
	echo '<link rel="icon" type="image/png" href="' . esc_url( $u . 'favicon-32.png?v=4' ) . '" sizes="32x32">' . "\n";
	echo '<link rel="icon" type="image/png" href="' . esc_url( $u . 'icon-192.png?v=4' ) . '" sizes="192x192">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $u . 'apple-touch-icon.png?v=4' ) . '" sizes="180x180">' . "\n";
}, 2 );

// 19.12.2026 (PageSpeed): pusty koszyk składa się skryptem i rośnie do ok. 2000 px, a stopka (pasek korzyści) skakała w dół.
// Gdy w koszyku nic nie ma (brak ciasteczka woocommerce_items_in_cart), blok rezerwuje min. 1100 px (gc-woo.css), gotowy ma ok. 2000 px.
add_action( 'wp_head', function () {
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		echo "<script>if(document.cookie.indexOf('woocommerce_items_in_cart=')<0)document.documentElement.classList.add('gc-cart-empty');</script>\n";
	}
}, 2 );

/* ---------- Układ Astry: bez paska bocznego, pełna szerokość, własny nagłówek i stopka ---------- */
// Listy produktów: filtry WooCommerce w lewej kolumnie (na telefonie przycisk „Filtry”); reszta bez paska bocznego.
function gc_is_archive() {
	return function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() || ( is_search() && 'product' === get_query_var( 'post_type' ) ) );
}
add_filter( 'astra_page_layout', fn() => gc_is_archive() ? 'left-sidebar' : 'no-sidebar', 99 );
add_filter( 'astra_get_content_layout', fn() => 'plain-container' );
add_filter( 'astra_the_title_enabled', function ( $on ) {
	return ( is_front_page() || is_page( 'tabela-rozmiarow' ) || ( function_exists( 'is_product' ) && is_product() ) ) ? false : $on;
} );
add_filter( 'body_class', function ( $c ) {
	$c[] = 'gc';
	if ( is_front_page() ) {
		$c[] = 'gc-front';
	}
	if ( gc_is_archive() ) {
		$c[] = 'gc-archive';
	}
	return $c;
} );

/* ---------- Pomocnicze ---------- */
function gc_icon( $name ) {
	$i = array(
		'menu'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>',
		'user'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20.5c.8-3.9 3.8-6 7.5-6s6.7 2.1 7.5 6"/></svg>',
		'cart'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3.5 8.5h17l-1.4 11.5H4.9z"/><path d="M8.5 8.5V7a3.5 3.5 0 0 1 7 0v1.5"/></svg>',
		'search' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4.5 4.5"/></svg>',
		'next'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>',
		'prev'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m15 5-7 7 7 7"/></svg>',
		'heart'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true"><path d="M12 20.3 4.6 13a4.6 4.6 0 0 1 6.5-6.5l.9.9.9-.9a4.6 4.6 0 0 1 6.5 6.5z"/></svg>',
		'close'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>',
	);
	return $i[ $name ] ?? '';
}

function gc_search_form( $id, $variant = 'top' ) {
	?>
	<form class="search search--<?php echo esc_attr( $variant ); ?>" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" data-search>
		<label class="sr-only" for="<?php echo esc_attr( $id ); ?>">Szukaj w sklepie</label>
		<input id="<?php echo esc_attr( $id ); ?>" class="search__input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Czego szukasz?" autocomplete="off" enterkeyhint="search" role="combobox" aria-expanded="false" aria-controls="<?php echo esc_attr( $id ); ?>-pop" aria-autocomplete="list">
		<input type="hidden" name="post_type" value="product">
		<button class="search__btn" type="submit" aria-label="Szukaj"><?php echo gc_icon( 'search' ); // phpcs:ignore ?></button>
		<div class="search__pop" id="<?php echo esc_attr( $id ); ?>-pop" role="listbox" hidden data-pop></div>
	</form>
	<?php
}

/** Kategorie do podpowiedzi wyszukiwarki: nazwa, adres, liczba produktów. */
function gc_search_cats() {
	$out   = array();
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) );
	if ( is_wp_error( $terms ) ) {
		return $out;
	}
	foreach ( $terms as $t ) {
		if ( 'uncategorized' === $t->slug ) {
			continue;
		}
		$out[] = array( 'n' => $t->name, 'u' => get_term_link( $t ), 'q' => (int) $t->count );
	}
	return $out;
}

/*
 * Wydajność (test obciążenia 21.12.2026): skrypt licznika koszyka (wc-cart-fragments) ładuje się tylko,
 * gdy gość ma coś w koszyku. Bez tego każdy nowy gość przy pierwszej stronie wysyłał dynamiczne
 * zapytanie ?wc-ajax=get_refreshed_fragments, którego cache nie obsługuje.
 * Sprawdzenie ciasteczka jest w przeglądarce, więc działa też na stronach z pamięci podręcznej.
 * Po dodaniu do koszyka licznik odświeża odpowiedź add_to_cart (gc-added.js), a na kolejnych stronach
 * ciasteczko już jest i skrypt ładuje się normalnie (po DOMContentLoaded, czyli po jQuery i js-cookie).
 */
add_filter( 'script_loader_tag', function ( $tag, $handle, $src ) {
	if ( 'wc-cart-fragments' !== $handle || is_admin() || ! $src ) {
		return $tag;
	}
	$loader = '<script id="wc-cart-fragments-js">(function(){var c=document.cookie;'
		. 'if(c.indexOf("woocommerce_items_in_cart=")<0&&c.indexOf("woocommerce_cart_hash=")<0){return;}'
		. 'var go=function(){var s=document.createElement("script");s.src=' . wp_json_encode( $src ) . ';document.head.appendChild(s);};'
		. 'if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",go);}else{go();}})();</script>';
	$out = preg_replace( '#<script[^>]*id=["\']wc-cart-fragments-js["\'][^>]*></script>#', $loader, $tag, 1, $n );
	return $n ? $out : $tag;
}, 10, 3 );
