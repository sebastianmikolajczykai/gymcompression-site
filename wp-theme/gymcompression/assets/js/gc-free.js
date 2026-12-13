/**
 * Pasek darmowej dostawy: „Dokup za X zł, a dostawa kurierem i za pobraniem będzie darmowa”.
 * Liczy na żywo z aktualnej sumy koszyka (produkty po rabatach, z VAT), tak jak reguła w inc/shop.php.
 * Koszyk blokowy: dane z magazynu wc/store/cart (zmiana ilości bez przeładowania strony).
 * Pozostałe strony: po dodaniu lub usunięciu produktu pobiera koszyk ze Store API.
 */
( function () {
	var D = window.gcFree;
	if ( ! D || ! D.min ) return;
	var fmt = new Intl.NumberFormat( D.loc || 'pl-PL', { style: 'currency', currency: 'PLN' } );

	function paint( total, empty ) {
		var left = Math.max( 0, D.min - total ), done = left <= 0.001;
		var pct = done ? 100 : Math.min( 99, total / D.min * 100 );
		document.querySelectorAll( '[data-free]' ).forEach( function ( el ) {
			el.hidden = !! empty;
			el.classList.toggle( 'is-done', done );
			var msg = el.querySelector( '[data-free-msg]' ), fill = el.querySelector( '[data-free-fill]' );
			var html = done ? D.done : D.left.replace( '{kwota}', fmt.format( left ) );
			if ( msg && msg.innerHTML !== html ) msg.innerHTML = html;
			if ( fill ) fill.style.width = pct.toFixed( 1 ) + '%';
		} );
	}

	// Sumy ze Store API są w groszach (currency_minor_unit).
	function fromTotals( t, count ) {
		if ( ! t ) return;
		var u = Math.pow( 10, t.currency_minor_unit == null ? 2 : t.currency_minor_unit );
		var n = function ( k ) { return Number( t[ k ] || 0 ) / u; };
		paint( n( 'total_items' ) + n( 'total_items_tax' ) - n( 'total_discount' ) - n( 'total_discount_tax' ), ! count );
	}

	// Panel „Dodano do koszyka” (gc-added.js) podaje sumy z koszyka po dodaniu produktu.
	window.gcFreePaint = fromTotals;

	function fetchCart() {
		if ( ! window.fetch || ! D.cart ) return;
		fetch( D.cart, { credentials: 'same-origin', headers: { Accept: 'application/json' } } )
			.then( function ( r ) { return r.ok ? r.json() : null; } )
			.then( function ( c ) { if ( c ) fromTotals( c.totals, c.items_count ); } )
			.catch( function () {} );
	}

	// Licznik i suma w nagłówku: koszyk blokowy zmienia ilości bez przeładowania, a fragmenty WooCommerce tego nie widzą.
	function header( t, count ) {
		var u = Math.pow( 10, t.currency_minor_unit == null ? 2 : t.currency_minor_unit );
		var sum = ( Number( t.total_items || 0 ) + Number( t.total_items_tax || 0 ) - Number( t.total_discount || 0 ) - Number( t.total_discount_tax || 0 ) ) / u;
		document.querySelectorAll( '[data-cart-count]' ).forEach( function ( el ) { el.textContent = count ? String( count ) : ''; } );
		document.querySelectorAll( '[data-cart-sum]' ).forEach( function ( el ) { el.textContent = fmt.format( sum ); } );
	}

	// Koszyk i kasa na blokach: subskrypcja magazynu danych koszyka.
	function watchStore() {
		var data = window.wp && window.wp.data;
		if ( ! data || ! data.select ) return false;
		var sel = data.select( 'wc/store/cart' );
		if ( ! sel || ! sel.getCartTotals ) return false;
		var last = '';
		data.subscribe( function () {
			var s = data.select( 'wc/store/cart' );
			if ( s.hasFinishedResolution && ! s.hasFinishedResolution( 'getCartData' ) && ! s.getCartData().items.length ) return;
			var t = s.getCartTotals(), c = s.getCartData();
			var key = JSON.stringify( [ t.total_items, t.total_items_tax, t.total_discount, t.total_discount_tax, c.itemsCount ] );
			if ( key === last ) return;
			last = key;
			fromTotals( t, c.itemsCount );
			header( t, c.itemsCount );
		} );
		return true;
	}

	function boot() {
		if ( ! document.querySelector( '[data-free]' ) ) return;
		if ( ! watchStore() ) {
			// Bloki ładują magazyn chwilę później: spróbuj jeszcze raz.
			var tries = 0, iv = setInterval( function () { if ( watchStore() || ++tries > 20 ) clearInterval( iv ); }, 250 );
		}
	}
	if ( document.readyState === 'loading' ) document.addEventListener( 'DOMContentLoaded', boot ); else boot();

	// Klasyczne zdarzenia WooCommerce (jQuery): dodanie do koszyka AJAX, zmiana koszyka klasycznego.
	if ( window.jQuery ) {
		window.jQuery( document.body ).on( 'added_to_cart removed_from_cart updated_cart_totals updated_wc_div', fetchCart );
	}
} )();
