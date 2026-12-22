<?php
/**
 * Kalkulator rozmiaru na karcie produktu, tak jak w prototypie (src/components/SizeAdvisor, KidsSizeAdvisor, WomenSizeAdvisor).
 * 14.12.2026 (Gorilla S.H.O.P w grupie Telegram, zatwierdził Sebastian): dobór rozmiaru otwarty od razu po wejściu w produkt.
 * Dane tabel są te same co w prototypie (src/data/sizes.ts). Po wyliczeniu kalkulator zaznacza rozmiar w formularzu WooCommerce
 * (kafelek wtyczki Variation Swatches albo lista wyboru wariantu).
 */
defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/** Rozmiary produktu z atrybutu Rozmiar (nazwy, np. M, L, XL). Puste, gdy produkt nie ma rozmiarów. */
function gc_sa_sizes( WC_Product $p ) {
	foreach ( $p->get_attributes() as $a ) {
		if ( ! is_object( $a ) ) {
			continue;
		}
		$name = $a->get_name();
		if ( false === stripos( wc_attribute_label( $name ), 'rozmiar' ) && false === stripos( $name, 'rozmiar' ) ) {
			continue;
		}
		$opts = $a->is_taxonomy() ? wc_get_product_terms( $p->get_id(), $name, array( 'fields' => 'names' ) ) : $a->get_options();
		return array_values( array_filter( array_map( 'trim', (array) $opts ) ) );
	}
	return array();
}

/** Rodzaj kalkulatora: dzieci (kategoria dziecięca), kobiety (odzież damska), mężczyźni (reszta). */
function gc_sa_kind( WC_Product $p ) {
	$slugs = wc_get_product_terms( $p->get_id(), 'product_cat', array( 'fields' => 'slugs' ) );
	foreach ( (array) $slugs as $s ) {
		if ( false !== strpos( $s, 'dziec' ) ) {
			return 'kids';
		}
	}
	if ( in_array( 'odziez-damska', (array) $slugs, true ) ) {
		return 'women';
	}
	return 'men';
}

/** Dane do kalkulatora, te same co w prototypie (src/data/sizes.ts). */
function gc_sa_data( $kind ) {
	if ( 'kids' === $kind ) {
		return array(
			'rows' => array(
				array( 'size' => 'S', 'age' => '7+', 'h0' => 132, 'h1' => 140, 'w0' => 25, 'w1' => 30 ),
				array( 'size' => 'M', 'age' => '8+', 'h0' => 140, 'h1' => 146, 'w0' => 30, 'w1' => 35 ),
				array( 'size' => 'L', 'age' => '9+', 'h0' => 146, 'h1' => 152, 'w0' => 35, 'w1' => 40 ),
				array( 'size' => 'XL', 'age' => '10+', 'h0' => 152, 'h1' => 164, 'w0' => 40, 'w1' => 45 ),
			),
		);
	}
	if ( 'women' === $kind ) {
		return array(
			'rows' => array(
				array( 'size' => 'S', 'underbust' => array( 64, 70 ), 'waist' => array( 66, 70 ), 'hips' => array( 92, 96 ) ),
				array( 'size' => 'M', 'underbust' => array( 70, 75 ), 'waist' => array( 70, 74 ), 'hips' => array( 96, 100 ) ),
				array( 'size' => 'L', 'underbust' => array( 75, 80 ), 'waist' => array( 74, 78 ), 'hips' => array( 100, 104 ) ),
				array( 'size' => 'XL', 'underbust' => array( 80, 86 ), 'waist' => array( 78, 84 ), 'hips' => array( 104, 110 ) ),
			),
		);
	}
	return array(
		'heights' => array( 155, 165, 170, 175, 180, 185, 190, 200, 215 ),
		'weights' => array( 50, 55, 60, 65, 70, 75, 80, 85, 90, 95, 100, 105, 150 ),
		// Wiersz = wzrost, kolumna = waga (macierz z kalkulatora obecnego sklepu).
		'matrix'  => array(
			array( 'M', 'M', 'M', 'M', 'M', 'L', 'L', 'XL', 'XL', 'XXL', 'XXL', '3XL', '3XL' ),
			array( 'M', 'M', 'M', 'M', 'M', 'L', 'L', 'XL', 'XL', 'XXL', 'XXL', '3XL', '3XL' ),
			array( 'M', 'M', 'M', 'M', 'M', 'L', 'L', 'XL', 'XL', 'XXL', 'XXL', '3XL', '3XL' ),
			array( 'M', 'M', 'M', 'M', 'L', 'L', 'L', 'XL', 'XL', 'XXL', 'XXL', '3XL', '3XL' ),
			array( 'M', 'M', 'L', 'L', 'L', 'L', 'L', 'XL', 'XL', 'XL', 'XXL', '3XL', '3XL' ),
			array( 'L', 'L', 'L', 'L', 'L', 'L', 'L', 'XL', 'XL', 'XL', 'XXL', '3XL', '3XL' ),
			array( 'XL', 'XL', 'XL', 'XL', 'XL', 'XL', 'XL', 'XL', 'XL', 'XXL', 'XXL', '3XL', '3XL' ),
			array( 'XXL', 'XXL', 'XXL', 'XXL', 'XXL', 'XXL', 'XXL', 'XXL', 'XXL', 'XXL', '3XL', '3XL', '3XL' ),
			array( '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL' ),
		),
		'table'   => array(
			array( 'size' => 'M', 'height' => '155–175', 'chest' => '85–105' ),
			array( 'size' => 'L', 'height' => '175–185', 'chest' => '94–110' ),
			array( 'size' => 'XL', 'height' => '185–195', 'chest' => '100–115' ),
			array( 'size' => 'XXL', 'height' => '185–200', 'chest' => '104–120' ),
			array( 'size' => '3XL', 'height' => '190–215', 'chest' => '115–145' ),
		),
	);
}

/** Pole liczby w kalkulatorze. Bez atrybutu name, żeby nie trafiało do formularza koszyka. */
function gc_sa_field( $id, $k, $label, $v, $min, $max, $unit ) {
	printf(
		'<label for="%1$s"><span class="eyebrow">%2$s</span><span class="sa__field"><input id="%1$s" data-k="%3$s" type="number" inputmode="numeric" min="%4$d" max="%5$d" value="%6$d" placeholder="%6$d" /><span class="mono">%7$s</span></span></label>',
		esc_attr( $id ),
		esc_html( $label ),
		esc_attr( $k ),
		(int) $min,
		(int) $max,
		(int) $v,
		esc_html( $unit )
	);
}

/** Przycisk „Dobierz rozmiar” i otwarty kalkulator, w formularzu produktu nad wyborem rozmiaru. */
function gc_size_advisor_html() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$sizes = gc_sa_sizes( $product );
	if ( ! $sizes ) {
		return;
	}
	$kind = gc_sa_kind( $product );
	$id   = 'sa-' . (int) $product->get_id();
	$data = gc_sa_data( $kind );
	$data['kind']      = $kind;
	$data['available'] = $sizes;
	$data['part']      = preg_match( '/^\d\s*w\s*1/i', $product->get_name() ) ? 'set' : ( preg_match( '/legginsy/i', $product->get_name() ) ? 'bottom' : 'top' );
	$data['phone']     = gc_company()['phone'];
	$hint              = array(
		'men'   => 'Wpisane są przykładowe wartości: zmień je na swoje albo od razu kliknij „Dobierz rozmiar”. Pokażemy rozmiar z tabeli dopasowania Gym Compression i rekomendację sprzedawcy.',
		'kids'  => 'Wpisane są przykładowe wartości: zmień je na wzrost i wagę dziecka i kliknij „Dobierz rozmiar”. Wiek jest tylko wskazówką.',
		'women' => 'Wpisane są przykładowe wartości: zmierz się taśmą krawiecką i wpisz swoje obwody. Pod biustem mierz tuż pod biustem, talię w najwęższym miejscu, biodra w najszerszym.',
	);
	?>
	<div class="gc-sa" data-gc-sa="<?php echo esc_attr( wp_json_encode( $data ) ); ?>">
		<button type="button" class="sizebtn" data-open-sa aria-expanded="true" aria-controls="<?php echo esc_attr( $id ); ?>-box">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="2.5" y="8" width="19" height="8"/><path d="M6 8v3M9.5 8v4M13 8v3M16.5 8v4"/></svg>
			<span><?php echo 'kids' === $kind ? 'Jak dobrać rozmiar dla dziecka?' : 'Dobierz rozmiar'; ?></span>
			<svg class="sizebtn__chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 5 7 7-7 7"/></svg>
		</button>
		<div class="sa-box" id="<?php echo esc_attr( $id ); ?>-box" data-sa-box>
			<div class="sa">
				<div class="sa__form<?php echo 'women' === $kind ? ' sa__form--3' : ''; ?>" role="group" aria-label="Kalkulator rozmiaru">
					<?php
					if ( 'kids' === $kind ) {
						gc_sa_field( $id . '-h', 'h', 'Wzrost dziecka', 140, 100, 190, 'cm' );
						gc_sa_field( $id . '-w', 'w', 'Waga dziecka', 32, 15, 90, 'kg' );
					} elseif ( 'women' === $kind ) {
						gc_sa_field( $id . '-u', 'u', 'Pod biustem', 72, 40, 160, 'cm' );
						gc_sa_field( $id . '-w', 'w', 'Talia', 72, 40, 160, 'cm' );
						gc_sa_field( $id . '-h', 'h', 'Biodra', 98, 40, 160, 'cm' );
					} else {
						gc_sa_field( $id . '-h', 'h', 'Wzrost', 180, 140, 230, 'cm' );
						gc_sa_field( $id . '-w', 'w', 'Waga', 80, 40, 180, 'kg' );
					}
					?>
					<button class="btn" type="button" data-sa-go>Dobierz rozmiar</button>
				</div>
				<div class="sa__out" aria-live="polite" data-sa-out><p class="sa__hint"><?php echo esc_html( $hint[ $kind ] ); ?></p></div>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'woocommerce_before_variations_form', 'gc_size_advisor_html', 5 );

/**
 * Stary kalkulator rozmiaru jest wklejony w krótki opis części produktów (div#size-calculator i skrypt za nim).
 * Liczył inaczej niż nowy i stał tuż nad nim, więc na karcie produktu z nowym kalkulatorem go wycinamy.
 * Opisy w bazie zostają bez zmian.
 */
add_filter( 'woocommerce_short_description', function ( $html ) {
	if ( ! is_string( $html ) || false === strpos( $html, 'id="size-calculator"' ) || ! is_product() ) {
		return $html;
	}
	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product || ! $product->is_type( 'variable' ) || ! gc_sa_sizes( $product ) ) {
		return $html;
	}
	$out = preg_replace( '#<div id="size-calculator".*?</script>#s', '', $html, 1 );
	return is_string( $out ) ? preg_replace( '#<p>\s*</p>#', '', $out ) : $html;
}, 99 );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! is_product() ) {
		return;
	}
	wp_enqueue_script( 'gc-size-advisor', GC_URI . '/assets/js/gc-size-advisor.js', array(), gc_v( 'assets/js/gc-size-advisor.js' ), true );
}, 25 );
