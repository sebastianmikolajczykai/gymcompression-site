<?php
/**
 * Ulubione (serduszko), wzorem listy zakupowej sport2000.pl.
 *
 * Gość: lista w przeglądarce (localStorage), bez logowania i bez ciasteczek śledzących.
 * Zalogowany klient: lista zapisana na koncie (meta użytkownika _gc_favorites), widoczna na każdym urządzeniu.
 * Po zalogowaniu lista gościa dopisuje się do konta (gc-fav.js).
 * Jeden adres dla wszystkich: Moje konto > Ulubione (/moje-konto/ulubione/). Gość widzi tam swoją listę,
 * a pod nią logowanie i rejestrację. Bez wtyczki, bez nowych tabel i bez nowych stron w bazie.
 */
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

const GC_FAV_META = '_gc_favorites';
const GC_FAV_MAX  = 100;
const GC_FAV_EP   = 'ulubione';
const GC_FAV_VER  = '1';

/* ---------- Dane ---------- */
/** Lista ID produktów klienta, najnowsze na początku. */
function gc_fav_get( $user_id ) {
	$ids = get_user_meta( $user_id, GC_FAV_META, true );
	return is_array( $ids ) ? array_values( array_filter( array_map( 'absint', $ids ) ) ) : array();
}
function gc_fav_set( $user_id, array $ids ) {
	$ids = array_slice( array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) ), 0, GC_FAV_MAX );
	update_user_meta( $user_id, GC_FAV_META, $ids );
	return $ids;
}
/** Tylko istniejące, opublikowane produkty (nie warianty). */
function gc_fav_clean( $ids ) {
	$out = array();
	foreach ( array_slice( (array) $ids, 0, GC_FAV_MAX * 2 ) as $id ) {
		$id = absint( $id );
		if ( $id && 'product' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) {
			$out[] = $id;
		}
	}
	return array_values( array_unique( $out ) );
}
function gc_fav_page_url() {
	return wc_get_account_endpoint_url( GC_FAV_EP );
}

/* ---------- REST: zapis na koncie i karty produktów do listy ---------- */
add_action( 'rest_api_init', function () {
	register_rest_route( 'gc/v1', '/favorites', array(
		array(
			'methods'             => 'GET',
			'permission_callback' => 'is_user_logged_in',
			'callback'            => function () {
				nocache_headers();
				return array( 'ids' => gc_fav_get( get_current_user_id() ) );
			},
		),
		array(
			// { add: [id, ...], remove: [id, ...] }. Nowe na początek listy, kolejność reszty bez zmian.
			'methods'             => 'POST',
			'permission_callback' => 'is_user_logged_in',
			'callback'            => function ( WP_REST_Request $r ) {
				nocache_headers();
				$uid  = get_current_user_id();
				$cur  = gc_fav_get( $uid );
				$add  = gc_fav_clean( (array) $r->get_param( 'add' ) );
				$rem  = array_map( 'absint', (array) $r->get_param( 'remove' ) );
				$next = array_merge( array_values( array_diff( $add, $cur ) ), $cur );
				$next = array_values( array_diff( $next, $rem ) );
				return array( 'ids' => gc_fav_set( $uid, $next ) );
			},
		),
	) );
	// Karty produktów w wyglądzie listy sklepu (ten sam szablon co kategorie). Publiczne: zwraca tylko widoczne produkty.
	register_rest_route( 'gc/v1', '/favorites/cards', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'args'                => array( 'ids' => array( 'type' => 'string', 'required' => true ) ),
		'callback'            => function ( WP_REST_Request $r ) {
			$ids  = gc_fav_clean( array_slice( explode( ',', (string) $r->get_param( 'ids' ) ), 0, GC_FAV_MAX ) );
			$html = '';
			$ok   = array();
			foreach ( $ids as $id ) {
				$p = wc_get_product( $id );
				if ( ! $p || ! $p->is_visible() ) {
					continue;
				}
				$GLOBALS['product'] = $p; // phpcs:ignore
				ob_start();
				wc_get_template_part( 'content', 'product' );
				$html .= ob_get_clean();
				$ok[]  = $id;
			}
			wp_reset_postdata();
			return array( 'ids' => $ok, 'html' => $html );
		},
	) );
} );

/* ---------- Moje konto > Ulubione ---------- */
// Adres /moje-konto/ulubione/ rejestruje WooCommerce (punkt końcowy konta). Po wgraniu motywu odświeżamy adresy raz,
// bez tego nowy adres dałby 404.
add_action( 'init', function () {
	if ( get_option( 'gc_fav_ver' ) !== GC_FAV_VER ) {
		flush_rewrite_rules( false );
		update_option( 'gc_fav_ver', GC_FAV_VER );
	}
}, 99 );
add_filter( 'woocommerce_get_query_vars', function ( $v ) {
	$v[ GC_FAV_EP ] = GC_FAV_EP;
	return $v;
} );
add_filter( 'woocommerce_endpoint_' . GC_FAV_EP . '_title', fn() => 'Ulubione' );
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	$out = array();
	foreach ( $items as $k => $v ) {
		$out[ $k ] = $v;
		if ( 'orders' === $k ) {
			$out[ GC_FAV_EP ] = 'Ulubione';
		}
	}
	if ( ! isset( $out[ GC_FAV_EP ] ) ) {
		$out = array_slice( $out, 0, 1, true ) + array( GC_FAV_EP => 'Ulubione' ) + array_slice( $out, 1, null, true );
	}
	return $out;
}, 20 );
add_action( 'woocommerce_account_' . GC_FAV_EP . '_endpoint', 'gc_fav_list_html' );
// Gość na /moje-konto/ulubione/: WooCommerce pokazuje tu logowanie, więc lista idzie nad formularzami.
add_action( 'woocommerce_before_customer_login_form', function () {
	if ( is_wc_endpoint_url( GC_FAV_EP ) ) {
		gc_fav_list_html();
	}
} );

// Krótki adres /ulubione/ (np. do podania klientowi) prowadzi do listy.
add_action( 'template_redirect', function () {
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ); // phpcs:ignore
	if ( GC_FAV_EP === $path && ! get_page_by_path( GC_FAV_EP ) ) {
		wp_safe_redirect( gc_fav_page_url(), 301 );
		exit;
	}
}, 1 );

// Listy ulubionych nie indeksujemy (to strona prywatna klienta).
add_filter( 'wp_robots', function ( $r ) {
	if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( GC_FAV_EP ) ) {
		$r['noindex'] = true;
		$r['follow']  = true;
	}
	return $r;
} );

/* ---------- Wspólny widok listy (strona /ulubione/ i Moje konto) ---------- */
function gc_fav_list_html() {
	$shop = gc_shop_url();
	?>
	<div class="fav-list" data-fav-list>
		<p class="fav-load" data-fav-load>Wczytuję ulubione</p>
		<div class="fav-empty" data-fav-empty hidden>
			<span class="fav-empty__ico" aria-hidden="true"><?php echo gc_icon( 'heart' ); // phpcs:ignore ?></span>
			<h2 class="fav-empty__h">Lista ulubionych jest pusta</h2>
			<p>Kliknij serduszko przy produkcie, a zapiszemy go tutaj na później.</p>
			<a class="button" href="<?php echo esc_url( $shop ); ?>">Rozpocznij zakupy</a>
		</div>
		<p class="fav-count-line" data-fav-total hidden></p>
		<ul class="products columns-4" data-fav-grid></ul>
		<?php if ( ! is_user_logged_in() ) : ?>
			<p class="fav-note">Ulubione zapisujemy w tej przeglądarce. Zaloguj się lub załóż konto poniżej, a lista zapisze się na koncie i zobaczysz ją na każdym urządzeniu.</p>
		<?php endif; ?>
		<noscript><p>Lista ulubionych potrzebuje włączonej obsługi JavaScript w przeglądarce.</p></noscript>
	</div>
	<?php
}

/* ---------- Serduszko na karcie produktu (lista) i na stronie produktu ---------- */
function gc_fav_button( WC_Product $p ) {
	return '<button type="button" class="fav" data-fav="' . (int) $p->get_id() . '" aria-pressed="false" aria-label="Dodaj do ulubionych" title="Dodaj do ulubionych">' . gc_icon( 'heart' ) . '</button>';
}
add_action( 'woocommerce_single_product_summary', function () {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	echo '<button type="button" class="fav-pdp" data-fav="' . (int) $product->get_id() . '" aria-pressed="false"><span>Ulubione</span>' . gc_icon( 'heart' ) . '</button>'; // phpcs:ignore
}, 31 );

/* ---------- Skrypt i style ---------- */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'gc-fav', GC_URI . '/assets/css/gc-fav.css', array( 'gc-base' ), gc_v( 'assets/css/gc-fav.css' ) );
	wp_enqueue_script( 'gc-fav', GC_URI . '/assets/js/gc-fav.js', array(), gc_v( 'assets/js/gc-fav.js' ), true );
	$user = is_user_logged_in();
	// Strony gości trafiają do pamięci podręcznej (LiteSpeed), więc dla gościa nie ma tu nic osobistego.
	wp_localize_script( 'gc-fav', 'gcFav', array(
		'user'  => $user,
		'ids'   => $user ? gc_fav_get( get_current_user_id() ) : array(),
		'rest'  => esc_url_raw( rest_url( 'gc/v1/favorites' ) ),
		'cards' => esc_url_raw( rest_url( 'gc/v1/favorites/cards' ) ),
		'nonce' => $user ? wp_create_nonce( 'wp_rest' ) : '',
		'url'   => esc_url_raw( gc_fav_page_url() ),
		'max'   => GC_FAV_MAX,
		'l'     => array(
			'add'     => 'Dodaj do ulubionych',
			'remove'  => 'Usuń z ulubionych',
			'added'   => 'Dodano do ulubionych',
			'removed' => 'Usunięto z ulubionych',
			'view'    => 'Zobacz ulubione',
			'error'   => 'Nie udało się zapisać. Spróbuj jeszcze raz.',
			'full'    => 'Masz już ' . GC_FAV_MAX . ' ulubionych. Usuń któryś, żeby dodać nowy.',
			'one'     => 'produkt',
			'few'     => 'produkty',
			'many'    => 'produktów',
		),
	) );
}, 25 );
