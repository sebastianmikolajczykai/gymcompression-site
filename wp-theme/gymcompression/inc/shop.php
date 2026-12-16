<?php
/**
 * WooCommerce: licznik koszyka w nagłówku, siatka produktów, informacje o dostawie na karcie produktu,
 * darmowa dostawa kurierem od progu, pole NIP przy zamówieniu.
 */
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/* ---------- Nagłówek: licznik i suma koszyka (fragmenty WooCommerce) ---------- */
function gc_cart_count_html() {
	$n = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	return '<span class="cart-count" data-cart-count>' . ( $n ? (int) $n : '' ) . '</span>';
}
function gc_cart_sum_html() {
	$sum = WC()->cart ? (float) WC()->cart->get_cart_contents_total() + (float) WC()->cart->get_cart_contents_tax() : 0;
	return '<span class="cart-btn__sum" data-cart-sum>' . wp_strip_all_tags( wc_price( $sum ) ) . '</span>';
}
add_filter( 'woocommerce_add_to_cart_fragments', function ( $f ) {
	$f['span.cart-count']    = gc_cart_count_html();
	$f['span.cart-btn__sum'] = gc_cart_sum_html();
	return $f;
} );

/* ---------- Lista produktów ---------- */
// Sortowanie: tylko domyślne i po cenie w obie strony (Sebastian 16.12.2026).
// „relevance” zostaje w wynikach wyszukiwania. Strony /sport/* mają własną kolejność i nie używają tej listy.
add_filter( 'woocommerce_catalog_orderby', function ( $o ) {
	return array_intersect_key( $o, array_flip( array( 'relevance', 'menu_order', 'price', 'price-desc' ) ) );
}, 999 );
// Stare linki z usuniętym sortowaniem (np. ?orderby=date, popularity, rating) przekierowują 301 na ten sam adres bez sortowania.
add_action( 'template_redirect', function () {
	if ( ! isset( $_GET['orderby'] ) || is_admin() ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	if ( ! ( is_shop() || is_product_taxonomy() || is_search() ) ) {
		return;
	}
	$o = wc_clean( wp_unslash( $_GET['orderby'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( in_array( $o, array( 'menu_order', 'price', 'price-desc' ), true ) || ( 'relevance' === $o && is_search() ) ) {
		return;
	}
	wp_safe_redirect( remove_query_arg( array( 'orderby', 'order' ) ), 301 );
	exit;
} );
add_filter( 'loop_shop_columns', fn() => 4, 999 );
add_filter( 'loop_shop_per_page', fn() => 24, 999 );
add_filter( 'woocommerce_output_related_products_args', function ( $a ) {
	$a['posts_per_page'] = 4;
	$a['columns']        = 4;
	return $a;
} );
// Astra dodaje własne elementy w pętli produktów; karta produktu jest w woocommerce/content-product.php.
add_filter( 'astra_woo_shop_product_structure', fn() => array() );

/** Liczba elementów zestawu z nazwy (np. „5w1 Spartan …” = 5). */
function gc_pieces( $name ) {
	return preg_match( '/^(\d)w1/i', $name, $m ) ? (int) $m[1] : 1;
}
/** Linia produktu: Spartan albo Gym Compression. */
function gc_line( $name ) {
	return preg_match( '/spartan/i', $name ) ? 'Spartan' : 'Gym Compression';
}
/** Zakres rozmiarów z atrybutu Rozmiar (np. „M–3XL”). */
function gc_size_range( WC_Product $p ) {
	$opts = array();
	foreach ( $p->get_attributes() as $a ) {
		$name = is_object( $a ) ? $a->get_name() : (string) $a;
		if ( false === stripos( wc_attribute_label( $name ), 'rozmiar' ) && false === stripos( $name, 'rozmiar' ) ) {
			continue;
		}
		$opts = $a->is_taxonomy() ? wc_get_product_terms( $p->get_id(), $a->get_name(), array( 'fields' => 'names' ) ) : $a->get_options();
	}
	$opts = array_values( array_filter( array_map( 'trim', (array) $opts ) ) );
	if ( ! $opts ) {
		return '';
	}
	return count( $opts ) > 1 ? $opts[0] . '–' . end( $opts ) : $opts[0];
}

/* ---------- Karta produktu: dostawa i zwroty pod przyciskiem „Dodaj do koszyka” ---------- */
add_action( 'woocommerce_single_product_summary', function () {
	$min  = gc_free_shipping_min();
	$help = gc_page_url( 'wysylka-i-dostawa' );
	$ret  = gc_page_url( 'refund_returns' );
	$size = gc_page_url( 'tabela-rozmiarow' );
	?>
	<div class="pinfo">
		<?php if ( $size ) : ?><a class="pinfo__size" href="<?php echo esc_url( $size ); ?>">Tabela rozmiarów</a><?php endif; ?>
		<ul class="pinfo__list">
			<li><strong>Darmowa dostawa</strong> do Paczkomatu InPost i punktu DPD<?php echo $min > 0 ? ', kurierem i za pobraniem od ' . esc_html( wc_format_localized_price( $min ) ) . ' zł' : ''; ?></li>
			<li><strong>Wysyłka tego samego dnia</strong>: InPost przy zamówieniu do 13:30, DPD do 15:30</li>
			<li><strong>14 dni na zwrot</strong><?php if ( $ret ) : ?>, <a href="<?php echo esc_url( $ret ); ?>">zasady zwrotów</a><?php endif; ?></li>
			<li><strong>Bezpieczne płatności</strong> online przez Przelewy24 lub za pobraniem</li>
		</ul>
		<?php if ( $help ) : ?><a class="link-u" href="<?php echo esc_url( $help ); ?>">Wysyłka i dostawa</a><?php endif; ?>
	</div>
	<?php
}, 35 );

/* ---------- Darmowa dostawa kurierem i za pobraniem od progu (WooCommerce > Ustawienia > Wysyłka > Opcje wysyłki) ---------- */
function gc_free_shipping_min() {
	$v = get_option( 'gc_free_shipping_min', '' );
	return '' === $v ? 0.0 : (float) str_replace( ',', '.', $v );
}
add_filter( 'woocommerce_shipping_settings', function ( $s ) {
	$add = array(
		array(
			'title'    => 'Darmowa dostawa kurierem i za pobraniem od (zł)',
			'desc'     => 'Kurier i dostawa za pobraniem (InPost i DPD) za 0 zł od tej kwoty koszyka (po rabatach, z VAT). Puste pole wyłącza próg. Paczkomat i punkt DPD mają własne ceny w strefie wysyłki.',
			'id'       => 'gc_free_shipping_min',
			'type'     => 'text',
			'default'  => '',
			'desc_tip' => false,
		),
	);
	foreach ( $s as $i => $row ) {
		if ( isset( $row['type'] ) && 'sectionend' === $row['type'] ) {
			array_splice( $s, $i, 0, $add );
			break;
		}
	}
	return $s;
} );
add_filter( 'woocommerce_package_rates', function ( $rates, $package ) {
	$min = gc_free_shipping_min();
	if ( $min <= 0 || ! WC()->cart ) {
		return $rates;
	}
	$total = (float) WC()->cart->get_cart_contents_total() + (float) WC()->cart->get_cart_contents_tax();
	if ( $total + 0.001 < $min ) {
		return $rates;
	}
	foreach ( $rates as $rate ) {
		$label = $rate->get_label();
		// 13.12.2026 Daniel: od progu darmowe wszystkie formy dostawy, także za pobraniem.
		if ( false !== stripos( $label, 'kurier' ) || false !== stripos( $label, 'pobrani' ) ) {
			$rate->set_cost( 0 );
			$rate->set_taxes( array_map( fn() => 0, (array) $rate->get_taxes() ) );
		}
	}
	return $rates;
}, 20, 2 );

/* ---------- Koszyk: pasek „Dokup za X zł, a dostawa kurierem i za pobraniem będzie darmowa” ----------
 * Próg ten sam co w regule wysyłki wyżej (gc_free_shipping_min), więc komunikat dotyczy kuriera i pobrania.
 * Kwota liczona jak w regule: wartość produktów po rabatach, z VAT. Na żywo odświeża ją assets/js/gc-free.js
 * (koszyk blokowy: magazyn wc/store/cart; inne strony: Store API po dodaniu lub zmianie w koszyku).
 */
function gc_cart_goods_total() {
	return WC()->cart ? (float) WC()->cart->get_cart_contents_total() + (float) WC()->cart->get_cart_contents_tax() : 0.0;
}
/** Czy w strefach wysyłki jest włączona metoda „Paczkomat” albo „punkt” za 0 zł (wtedy dopisek, że to zawsze za darmo). */
function gc_lockers_free() {
	static $free = null;
	if ( null !== $free ) {
		return $free;
	}
	$free = false;
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return $free;
	}
	$zones = WC_Shipping_Zones::get_zones();
	foreach ( $zones as $z ) {
		foreach ( $z['shipping_methods'] as $m ) {
			$title = strtolower( remove_accents( (string) $m->get_title() ) );
			if ( 'yes' !== $m->enabled || ( false === strpos( $title, 'paczkomat' ) && false === strpos( $title, 'punkt' ) ) || false !== strpos( $title, 'pobrani' ) ) {
				continue;
			}
			$cost = isset( $m->instance_settings['cost'] ) ? (float) str_replace( ',', '.', (string) $m->instance_settings['cost'] ) : null;
			if ( 'free_shipping' === $m->id || ( null !== $cost && $cost <= 0 ) ) {
				$free = true;
				return $free;
			}
		}
	}
	return $free;
}
function gc_free_shipping_bar( $total = null ) {
	$min = gc_free_shipping_min();
	if ( $min <= 0 || ! WC()->cart ) {
		return '';
	}
	$total = null === $total ? gc_cart_goods_total() : (float) $total;
	$left  = max( 0, $min - $total );
	$pct   = $left <= 0.001 ? 100 : min( 99, $total / $min * 100 );
	$fmt   = fn( $v ) => wp_strip_all_tags( wc_price( $v ) );
	$done  = $left <= 0.001;
	$msg   = $done ? 'Masz darmową dostawę, także kurierem i za pobraniem.' : 'Dokup za <strong>' . esc_html( $fmt( $left ) ) . '</strong>, a dostawa kurierem i za pobraniem będzie darmowa.';
	$sub   = gc_lockers_free() ? '<p class="gc-free__sub">Paczkomat InPost i punkt DPD są za darmo przy każdej kwocie.</p>' : '';
	return '<div class="gc-free' . ( $done ? ' is-done' : '' ) . '" data-free data-min="' . esc_attr( $min ) . '"' . ( WC()->cart->is_empty() ? ' hidden' : '' ) . '>'
		. '<p class="gc-free__msg" data-free-msg role="status">' . $msg . '</p>'
		. '<div class="gc-free__bar" aria-hidden="true"><span data-free-fill style="width:' . esc_attr( round( $pct, 1 ) ) . '%"></span></div>'
		. $sub . '</div>';
}
// Koszyk blokowy (tak jest na sklepie): pasek nad koszykiem.
add_filter( 'render_block', function ( $html, $block ) {
	if ( 'woocommerce/cart' === ( $block['blockName'] ?? '' ) && ! is_admin() ) {
		$html = gc_free_shipping_bar() . $html;
	}
	return $html;
}, 10, 2 );
// Koszyk klasyczny (gdyby ktoś wrócił do shortcode).
add_action( 'woocommerce_before_cart', function () {
	echo gc_free_shipping_bar(); // phpcs:ignore
} );
// Karta produktu: komunikat „dodano do koszyka” z paskiem pod spodem (odpowiednik mini-koszyka).
add_filter( 'wc_add_to_cart_message_html', function ( $message ) {
	return $message . gc_free_shipping_bar();
}, 20 );
// Teksty dla skryptu: te same co w PHP, kwota wstawiana w {kwota}.
add_action( 'wp_enqueue_scripts', function () {
	if ( gc_free_shipping_min() <= 0 ) {
		return;
	}
	wp_enqueue_script( 'gc-free', GC_URI . '/assets/js/gc-free.js', array(), gc_v( 'assets/js/gc-free.js' ), true );
	wp_localize_script( 'gc-free', 'gcFree', array(
		'min'   => gc_free_shipping_min(),
		'cart'  => esc_url_raw( rest_url( 'wc/store/v1/cart' ) ),
		'left'  => 'Dokup za <strong>{kwota}</strong>, a dostawa kurierem i za pobraniem będzie darmowa.',
		'done'  => 'Masz darmową dostawę, także kurierem i za pobraniem.',
		'loc'   => 'pl-PL',
	) );
}, 30 );

/* ---------- Karta produktu: panel „Dodano do koszyka” (assets/js/gc-added.js) ----------
 * 13.12.2026 Sebastian: po kliknięciu „Dodaj do koszyka” klient ma od razu widzieć, co i ile dodał, i móc przejść do koszyka.
 * Formularz idzie w tle tymi samymi polami co zwykle; panel pokazuje nazwę, rozmiar, ilość, stan koszyka i pasek darmowej dostawy.
 * Gdy w WooCommerce włączone jest „Przekieruj do koszyka po dodaniu”, zostaje zwykłe przekierowanie.
 */
function gc_added_on() {
	return is_product() && 'yes' !== get_option( 'woocommerce_cart_redirect_after_add' );
}
add_action( 'wp_enqueue_scripts', function () {
	if ( ! gc_added_on() ) {
		return;
	}
	wp_enqueue_script( 'gc-added', GC_URI . '/assets/js/gc-added.js', array(), gc_v( 'assets/js/gc-added.js' ), true );
	wp_localize_script( 'gc-added', 'gcAdded', array(
		'store' => esc_url_raw( rest_url( 'wc/store/v1/cart' ) ),
		'frag'  => esc_url_raw( WC_AJAX::get_endpoint( 'get_refreshed_fragments' ) ),
		'qty'   => 'Ilość: {n} szt.',
		'cart'  => 'W koszyku masz {n} szt. za {kwota}.',
		'fail'  => 'Nie udało się dodać produktu do koszyka. Spróbuj jeszcze raz.',
		'less'  => 'Zmniejsz ilość',
		'more'  => 'Zwiększ ilość',
	) );
}, 30 );
add_action( 'wp_footer', function () {
	if ( ! gc_added_on() || ! WC()->cart ) {
		return;
	}
	$cart = wc_get_cart_url();
	?>
	<div class="added" data-added role="dialog" aria-modal="false" aria-labelledby="added-h" hidden>
		<div class="added__top">
			<p class="added__h" id="added-h"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg><span class="added__ok">Dodano do koszyka</span><span class="added__bad">Nie dodano do koszyka</span></p>
			<button type="button" class="added__x" data-added-close aria-label="Zamknij"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
		</div>
		<p class="added__err" data-added-err role="alert"></p>
		<div class="added__item">
			<img data-added-img alt="" width="72" height="90" />
			<div class="added__info">
				<p class="added__name" data-added-name></p>
				<p class="added__meta" data-added-meta></p>
				<p class="added__price" data-added-price></p>
			</div>
		</div>
		<p class="added__cart" data-added-cart role="status"></p>
		<?php echo gc_free_shipping_bar(); // phpcs:ignore ?>
		<div class="added__btns">
			<a class="btn btn--block added__go" href="<?php echo esc_url( $cart ); ?>">Przejdź do koszyka</a>
			<button type="button" class="btn btn--ghost btn--block" data-added-close>Kontynuuj zakupy</button>
		</div>
		<span class="added__timer" aria-hidden="true"><span data-added-timer></span></span>
	</div>
	<?php
} );

/* ---------- Zamówienie: NIP do faktury (kasa blokowa WooCommerce) ---------- */
add_action( 'woocommerce_init', function () {
	if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
		return;
	}
	woocommerce_register_additional_checkout_field( array(
		'id'                => 'gymcompression/nip',
		'label'             => 'NIP (jeśli chcesz fakturę na firmę)',
		'optionalLabel'     => 'NIP (jeśli chcesz fakturę na firmę)',
		'location'          => 'order',
		'type'              => 'text',
		'required'          => false,
		'sanitize_callback' => fn( $v ) => preg_replace( '/[^0-9A-Za-z]/', '', (string) $v ),
		'validate_callback' => function ( $v ) {
			if ( '' === $v ) {
				return;
			}
			$digits = preg_replace( '/\D/', '', $v );
			if ( ! preg_match( '/^(PL)?\d{10}$/i', $v ) ) {
				return new WP_Error( 'gc_nip', 'Sprawdź NIP: powinien mieć 10 cyfr.' );
			}
			if ( ! gc_nip_ok( $digits ) ) {
				return new WP_Error( 'gc_nip', 'Sprawdź NIP: ten numer nie jest poprawny, może jedna cyfra jest zmieniona.' );
			}
		},
	) );
} );
function gc_nip_ok( $nip ) {
	if ( strlen( $nip ) !== 10 ) {
		return false;
	}
	$w   = array( 6, 5, 7, 2, 3, 4, 5, 6, 7 );
	$sum = 0;
	for ( $i = 0; $i < 9; $i++ ) {
		$sum += $w[ $i ] * (int) $nip[ $i ];
	}
	return ( $sum % 11 ) % 10 === (int) $nip[9] && ( $sum % 11 ) !== 10;
}

/* ---------- Moje konto ---------- */
// Sklep nie sprzedaje plików do pobrania, więc zakładka „Pobrania” tylko myli klienta.
add_filter( 'woocommerce_account_menu_items', function ( $items ) {
	unset( $items['downloads'] );
	// „Płatności One click” (Przelewy24) pokazuje zapisane karty. Gdy szybka płatność jest wyłączona
	// dla karty i BLIK, zakładka jest zawsze pusta, więc ją chowamy. Po włączeniu One click wraca sama.
	$one = false;
	foreach ( array( 'p24-card', 'p24-blik' ) as $gw ) {
		$o = get_option( 'woocommerce_' . $gw . '_settings' );
		if ( is_array( $o ) && 'yes' === ( $o['enabled'] ?? '' ) && 'yes' === ( $o['one_click_enabled'] ?? '' ) ) {
			$one = true;
		}
	}
	if ( ! $one ) {
		unset( $items['p24-one-click'] );
	}
	return $items;
}, 99 );

/* ---------- Drobne ---------- */
// Breadcrumbs w stylu prototypu.
add_filter( 'woocommerce_breadcrumb_defaults', function ( $d ) {
	$d['delimiter']   = '<span class="sep" aria-hidden="true">/</span>';
	$d['wrap_before'] = '<nav class="crumbs woocommerce-breadcrumb" aria-label="Okruszki"><span>';
	$d['wrap_after']  = '</span></nav>';
	$d['home']        = 'Strona główna';
	return $d;
} );

/* ---------- Strona „Wysyłka i dostawa”: informacja o progu darmowej dostawy ----------
 * Treść strony jest w bazie sklepu (ceny bez progu), więc dopisek idzie z motywu: po wgraniu motywu na żywy sklep nie trzeba edytować strony.
 */
add_filter( 'the_content', function ( $html ) {
	$min = gc_free_shipping_min();
	if ( $min <= 0 || ! is_page( 'wysylka-i-dostawa' ) || ! in_the_loop() || ! is_main_query() ) {
		return $html;
	}
	$note = '<p class="gc-ship-note"><strong>Darmowa dostawa od ' . esc_html( wc_format_localized_price( $min ) ) . ' zł:</strong> przy takim zamówieniu kurier i dostawa za pobraniem są za darmo.'
		. ( gc_lockers_free() ? ' Paczkomat InPost i punkt DPD są za darmo przy każdej kwocie.' : '' ) . '</p>';
	return $note . $html;
}, 20 );
