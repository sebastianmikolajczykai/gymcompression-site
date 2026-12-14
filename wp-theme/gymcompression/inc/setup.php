<?php
/**
 * Ustawienia sklepu, które nowa strona potrzebuje do działania.
 * Zakładane raz przy włączeniu motywu i do ponownego uruchomienia w Wygląd > Gym Compression.
 * Nic nie jest usuwane; zmieniane są tylko opcje wymienione poniżej.
 */
defined( 'ABSPATH' ) || exit;

function gc_apply_shop_settings() {
	$log = array();

	// Konta klientów: zakup bez konta zostaje, a konto można założyć przy zamówieniu i na stronie Moje konto.
	$opts = array(
		'woocommerce_enable_guest_checkout'               => 'yes',
		'woocommerce_enable_checkout_login_reminder'      => 'yes',
		'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
		'woocommerce_enable_myaccount_registration'       => 'yes',
		'woocommerce_registration_generate_username'      => 'yes',
		'woocommerce_registration_generate_password'      => 'no',
		'woocommerce_registration_privacy_policy_text'    => 'Twoje dane osobowe posłużą do obsługi konta i zamówień. Szczegóły znajdziesz w dokumencie [privacy_policy].',
		'woocommerce_checkout_privacy_policy_text'        => 'Twoje dane osobowe posłużą do realizacji zamówienia i obsługi konta. Szczegóły znajdziesz w dokumencie [privacy_policy].',
	);
	foreach ( $opts as $k => $v ) {
		if ( get_option( $k ) !== $v ) {
			update_option( $k, $v );
			$log[] = $k;
		}
	}
	if ( false === get_option( 'gc_free_shipping_min', false ) ) {
		update_option( 'gc_free_shipping_min', '300' );
		$log[] = 'gc_free_shipping_min=300';
	}

	// Strony WooCommerce: polskie nazwy i adresy; Moje konto musi być publiczne, inaczej klient nie zaloguje się ani nie założy konta.
	$pages = array(
		'myaccount' => array( 'Moje konto', 'moje-konto' ),
		'cart'      => array( 'Koszyk', 'koszyk' ),
		'checkout'  => array( 'Zamówienie', 'zamowienie' ),
		'shop'      => array( 'Sklep', 'sklep' ),
	);
	foreach ( $pages as $key => $v ) {
		$id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( $key ) : 0;
		if ( $id <= 0 || ! get_post( $id ) ) {
			continue;
		}
		$p   = get_post( $id );
		$upd = array( 'ID' => $id );
		if ( 'publish' !== $p->post_status ) {
			$upd['post_status'] = 'publish';
		}
		if ( in_array( $p->post_title, array( 'My account', 'Cart', 'Checkout', 'Shop' ), true ) ) {
			$upd['post_title'] = $v[0];
		}
		if ( in_array( $p->post_name, array( 'my-account', 'cart', 'checkout', 'shop' ), true ) && ! get_page_by_path( $v[1] ) ) {
			update_option( 'gc_old_slug_' . $key, $p->post_name );
			$upd['post_name'] = $v[1];
		}
		if ( count( $upd ) > 1 ) {
			wp_update_post( $upd );
			$log[] = 'strona ' . $key;
		}
	}

	// Strona tabeli rozmiarów (treść w szablonie motywu), jeśli jej nie ma.
	if ( ! get_page_by_path( 'tabela-rozmiarow' ) ) {
		$id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Tabela rozmiarów',
			'post_name'    => 'tabela-rozmiarow',
			'post_content' => '',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_wp_page_template', 'page-tabela-rozmiarow.php' );
			$log[] = 'strona tabela-rozmiarow';
		}
	}

	flush_rewrite_rules( false );
	update_option( 'gc_setup_done', current_time( 'mysql' ) );
	return $log;
}
add_action( 'after_switch_theme', 'gc_apply_shop_settings' );

// Stare adresy stron WooCommerce (/cart/, /checkout/, /my-account/, /shop/) przekierowują na nowe.
add_action( 'template_redirect', function () {
	if ( ! is_404() || ! function_exists( 'wc_get_page_id' ) ) {
		return;
	}
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	// Błędne linki we wpisach bloga obecnego sklepu (dają 404, test 14.12.2026). To samo mapowanie co w prototypie (src/lib/shop.ts).
	$fix = array(
		'przewodnik-po-odziezie-do-mma' => function () { return home_url( '/najlepsza-odziez-do-mma-co-wybrac/' ); },
		'rashguardy-dlugi-rekaw'        => function () { $t = get_term_by( 'slug', 'rashguardy-dlugi-rekaw', 'product_cat' ); return $t ? get_term_link( $t ) : ''; },
	);
	if ( isset( $fix[ $path ] ) ) {
		$url = $fix[ $path ]();
		if ( $url && ! is_wp_error( $url ) ) {
			wp_safe_redirect( $url, 301 );
			exit;
		}
	}
	$map  = array( 'cart' => 'cart', 'checkout' => 'checkout', 'my-account' => 'myaccount', 'shop' => 'shop' );
	foreach ( $map as $old => $key ) {
		if ( $path === $old || str_starts_with( $path, $old . '/' ) ) {
			$url = get_permalink( wc_get_page_id( $key ) );
			if ( $url ) {
				$rest = substr( $path, strlen( $old ) );
				$qs   = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY ); // phpcs:ignore
				wp_safe_redirect( untrailingslashit( $url ) . ( $rest ? $rest . '/' : '/' ) . ( $qs ? '?' . $qs : '' ), 301 );
				exit;
			}
		}
	}
} );


/* ---------- Pliki motywu (fonty, zdjęcia): uzupełnienie, gdy motyw wgrano bez nich ---------- */
function gc_asset_list() {
	$f = array();
	foreach ( array( 'barlowsc-latin-600', 'barlowsc-latin-700', 'barlowsc-latin-ext-600', 'barlowsc-latin-ext-700', 'opensans-cyrillic-400', 'opensans-cyrillic-600', 'opensans-cyrillic-700', 'opensans-latin-400', 'opensans-latin-600', 'opensans-latin-700', 'opensans-latin-ext-400', 'opensans-latin-ext-600', 'opensans-latin-ext-700', 'robotocond-cyrillic-600', 'robotocond-cyrillic-700' ) as $n ) {
		$f[ 'assets/fonts/' . $n . '.woff2' ] = 'fonts/' . $n . '.woff2';
	}
	$f['assets/img/logo-black-white-bg.png'] = 'img/logo-black-white-bg.png';
	$f['assets/img/logo-white.png']          = 'img/logo-white.png';
	foreach ( array( 'damskie', 'spartan', 'sporty-walki', 'zestawy' ) as $n ) {
		$f[ 'assets/img/' . $n . '-bg.webp' ] = 'img/hero/' . $n . '-bg.webp';
	}
	$f['assets/img/damskie-slajd.webp']     = 'img/p/allegro-3w1-gym-compression-noir-fit-bluza-top-legginsy-2-960.webp';
	// Kafelki kategorii według zastosowania (te same pliki co public/img/uz w prototypie).
	foreach ( array( 'bieganie', 'rower', 'outdoor', 'fitness', 'trening', 'walki', 'pilka', 'joga', 'dzieci' ) as $n ) {
		foreach ( array( 320, 640 ) as $w ) {
			$f[ 'assets/img/uz/' . $n . '-' . $w . '.webp' ] = 'img/uz/' . $n . '-' . $w . '.webp';
		}
	}
	return $f;
}
function gc_missing_assets() {
	return array_filter( gc_asset_list(), fn( $src, $dst ) => ! file_exists( GC_DIR . '/' . $dst ), ARRAY_FILTER_USE_BOTH );
}
/** Pobiera brakujące pliki z prototypu strony (ten sam zestaw plików co w paczce motywu). */
function gc_fetch_assets() {
	// Źródło plików: prototyp na Render (gałąź main). Do testu na kopii można podać inne źródło filtrem gc_asset_base.
	$base = apply_filters( 'gc_asset_base', 'https://gymcompression-prototyp.onrender.com/' );
	$done = array();
	foreach ( gc_missing_assets() as $dst => $src ) {
		$r = wp_remote_get( $base . $src, array( 'timeout' => 20 ) );
		if ( is_wp_error( $r ) || 200 !== wp_remote_retrieve_response_code( $r ) ) {
			continue;
		}
		$body = wp_remote_retrieve_body( $r );
		$path = GC_DIR . '/' . $dst;
		wp_mkdir_p( dirname( $path ) );
		if ( strlen( $body ) > 100 && false !== file_put_contents( $path, $body ) ) { // phpcs:ignore
			$done[] = $dst;
		}
	}
	return $done;
}

/* ---------- Wygląd > Gym Compression: stan gotowości sklepu ---------- */
add_action( 'admin_menu', function () {
	add_theme_page( 'Gym Compression', 'Gym Compression', 'manage_woocommerce', 'gc-status', 'gc_status_page' );
} );

function gc_status_rows() {
	$rows = array();
	$ok   = fn( $c ) => $c ? 'ok' : 'brak';
	$acc  = function_exists( 'wc_get_page_id' ) ? get_post( wc_get_page_id( 'myaccount' ) ) : null;
	$rows[] = array( 'Strona Moje konto publiczna', $ok( $acc && 'publish' === $acc->post_status ) );
	$rows[] = array( 'Zakup bez konta', $ok( 'yes' === get_option( 'woocommerce_enable_guest_checkout' ) ) );
	$rows[] = array( 'Zakładanie konta przy zamówieniu', $ok( 'yes' === get_option( 'woocommerce_enable_signup_and_login_from_checkout' ) ) );
	$rows[] = array( 'Zakładanie konta na stronie Moje konto', $ok( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) );
	$min    = get_option( 'gc_free_shipping_min', '' );
	$rows[] = array( 'Darmowa dostawa kurierem i za pobraniem od kwoty', '' !== $min ? $min . ' zł' : 'wyłączona' );
	if ( function_exists( 'WC' ) ) {
		$gw = WC()->payment_gateways() ? WC()->payment_gateways()->payment_gateways() : array();
		foreach ( $gw as $id => $g ) {
			if ( 'yes' === $g->enabled ) {
				$rows[] = array( 'Płatność włączona: ' . wp_strip_all_tags( $g->get_title() ), 'ok' );
			}
		}
	}
	$rows[] = array( 'Wysyłanie maili (WP Mail SMTP)', defined( 'WPMS_DO_NOT_SEND' ) && WPMS_DO_NOT_SEND ? 'wyłączone stałą' : 'sprawdź w WP Mail SMTP' );
	$rows[] = array( 'Widoczność dla Google', get_option( 'blog_public' ) ? 'włączona' : 'ukryta (noindex)' );
	return $rows;
}

function gc_status_page() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$log = null;
	if ( isset( $_POST['gc_apply'] ) && check_admin_referer( 'gc_apply' ) ) {
		$log = gc_apply_shop_settings();
	}
	$got = null;
	if ( isset( $_POST['gc_assets'] ) && check_admin_referer( 'gc_apply' ) ) {
		$got = gc_fetch_assets();
	}
	echo '<div class="wrap"><h1>Gym Compression: stan sklepu</h1>';
	if ( is_array( $log ) ) {
		echo '<div class="notice notice-success"><p>Ustawienia zastosowane. Zmienione: ' . esc_html( $log ? implode( ', ', $log ) : 'nic, wszystko było już ustawione' ) . '.</p></div>';
	}
	if ( is_array( $got ) ) {
		echo '<div class="notice notice-info"><p>Pobrane pliki: ' . esc_html( (string) count( $got ) ) . '.</p></div>';
	}
	$miss = gc_missing_assets();
	echo '<table class="widefat striped" style="max-width:760px"><tbody>';
	echo '<tr><td>Pliki motywu (fonty, logo, zdjęcia)</td><td><strong>' . ( $miss ? esc_html( count( $miss ) . ' brakuje' ) : 'ok' ) . '</strong></td></tr>';
	foreach ( gc_status_rows() as $r ) {
		echo '<tr><td>' . esc_html( $r[0] ) . '</td><td><strong>' . esc_html( $r[1] ) . '</strong></td></tr>';
	}
	echo '</tbody></table>';
	echo '<form method="post" style="margin-top:1rem">';
	wp_nonce_field( 'gc_apply' );
	echo '<p>Przycisk ustawia konta klientów, polskie nazwy stron sklepu i stronę tabeli rozmiarów. Niczego nie usuwa.</p>';
	echo '<button class="button button-primary" name="gc_apply" value="1">Zastosuj ustawienia sklepu</button> ';
	if ( $miss ) {
		echo '<button class="button" name="gc_assets" value="1">Uzupełnij pliki motywu</button>';
	}
	echo '</form>';
	echo '<p style="margin-top:1rem">Próg darmowej dostawy zmienisz w WooCommerce &gt; Ustawienia &gt; Wysyłka &gt; Opcje wysyłki.</p></div>';
}
