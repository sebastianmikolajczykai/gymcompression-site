/**
 * Potwierdzenie po dodaniu do koszyka na karcie produktu (13.12.2026, Sebastian: klient nie widział, że produkt się dodał).
 *
 * Zamiast przeładowania strony (komunikat lądował na górze, często poza ekranem) formularz wysyłamy w tle,
 * dokładnie tymi samymi polami co zwykle (warianty, ilość, pola wtyczek), więc WooCommerce i wtyczki obsługują
 * go tak samo jak klasyczne dodanie. Potem pokazujemy panel: zdjęcie, nazwa, rozmiar, ilość, cena, ile sztuk
 * i za ile jest w koszyku, pasek darmowej dostawy oraz przyciski „Przejdź do koszyka” i „Kontynuuj zakupy”.
 * Telefon: panel przy dolnej krawędzi. Komputer: okienko pod nagłówkiem po prawej. Zamyka się sam po 8 s.
 * Bez JavaScriptu albo przy błędzie sieci formularz wysyła się zwyczajnie (komunikat WooCommerce jak dotąd).
 * Ten sam panel w prototypie: src/components/AddedSheet.astro.
 */
( function () {
	var D = window.gcAdded;
	if ( ! D || ! window.fetch || ! window.FormData || ! window.DOMParser ) return;
	var box = document.querySelector( '[data-added]' );
	if ( ! box ) return;
	var fmt = new Intl.NumberFormat( 'pl-PL', { style: 'currency', currency: 'PLN' } );
	var tm, WAIT = 8000, bar = box.querySelector( '[data-added-timer]' );
	var $ = function ( s ) { return box.querySelector( s ); };

	/* ---------- Liczba sztuk: przyciski minus i plus przy polu ilości ---------- */
	document.querySelectorAll( 'form.cart .quantity' ).forEach( function ( q ) {
		var inp = q.querySelector( 'input.qty' );
		if ( ! inp || inp.type === 'hidden' || q.querySelector( '.gc-qb' ) ) return;
		function lim( k, d ) { var v = parseFloat( inp.getAttribute( k ) ); return isFinite( v ) && v > 0 ? v : d; }
		function btn( dir, label, path ) {
			var b = document.createElement( 'button' );
			b.type = 'button'; b.className = 'gc-qb'; b.setAttribute( 'aria-label', label );
			b.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="' + path + '"/></svg>';
			b.addEventListener( 'click', function () {
				var min = lim( 'min', 1 ), max = lim( 'max', 0 ), step = lim( 'step', 1 );
				var v = ( parseFloat( inp.value ) || min ) + dir * step;
				if ( v < min ) v = min;
				if ( max && v > max ) v = max;
				inp.value = v;
				inp.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			} );
			return b;
		}
		q.classList.add( 'gc-qty' );
		q.insertBefore( btn( -1, D.less, 'M5 12h14' ), inp );
		q.appendChild( btn( 1, D.more, 'M5 12h14M12 5v14' ) );
		function paint() {
			var v = parseFloat( inp.value ) || 1, max = lim( 'max', 0 );
			q.firstElementChild.disabled = v <= lim( 'min', 1 );
			q.lastElementChild.disabled = !! max && v >= max;
		}
		inp.addEventListener( 'change', paint );
		inp.addEventListener( 'input', paint );
		paint();
	} );

	/* ---------- Panel ---------- */
	function hide() {
		clearTimeout( tm );
		box.classList.remove( 'is-on' );
		setTimeout( function () { if ( ! box.classList.contains( 'is-on' ) ) box.hidden = true; }, 260 );
	}
	function hold() { clearTimeout( tm ); box.classList.add( 'is-held' ); }
	function open() {
		// Komputer: tuż pod nagłówkiem i menu, żeby nie zasłaniać koszyka w nagłówku.
		var hb = 0;
		document.querySelectorAll( '.hdr, .nav' ).forEach( function ( h ) { var r = h.getBoundingClientRect(); if ( r.height && r.bottom > hb ) hb = r.bottom; } );
		box.style.setProperty( '--added-top', Math.max( 12, Math.round( hb ) + 12 ) + 'px' );
		touched = false;
		box.hidden = false;
		box.classList.remove( 'is-held', 'is-on' );
		void box.offsetWidth;
		box.classList.add( 'is-on' );
		bar.style.animation = 'none'; void bar.offsetWidth; bar.style.animation = '';
		clearTimeout( tm );
		tm = setTimeout( hide, WAIT );
	}
	box.addEventListener( 'click', function ( e ) { if ( e.target.closest( '[data-added-close]' ) ) hide(); } );
	// Myszka nad panelem wstrzymuje odliczanie, po zjechaniu liczy od nowa. Dotknięcie albo klawiatura zatrzymuje je na stałe.
	var touched = false;
	box.addEventListener( 'pointerdown', function () { touched = true; hold(); } );
	box.addEventListener( 'keydown', function () { touched = true; hold(); } );
	box.addEventListener( 'pointerenter', function ( e ) { if ( e.pointerType === 'mouse' ) hold(); } );
	box.addEventListener( 'pointerleave', function ( e ) {
		if ( e.pointerType !== 'mouse' || touched || box.hidden || ! box.classList.contains( 'is-on' ) || box.classList.contains( 'is-err' ) ) return;
		box.classList.remove( 'is-held' );
		bar.style.animation = 'none'; void bar.offsetWidth; bar.style.animation = '';
		tm = setTimeout( hide, WAIT );
	} );
	document.addEventListener( 'keydown', function ( e ) { if ( e.key === 'Escape' && ! box.hidden ) hide(); } );

	function money( v, t ) { return fmt.format( Number( v || 0 ) / Math.pow( 10, t && t.currency_minor_unit != null ? t.currency_minor_unit : 2 ) ); }

	function showOk( form, qty, cart ) {
		box.classList.remove( 'is-err' );
		var pid = Number( ( form.querySelector( 'input[name=variation_id]' ) || {} ).value || 0 ) || Number( ( form.querySelector( '[name=add-to-cart]' ) || {} ).value || 0 );
		var items = cart.items || [], it = null;
		for ( var i = 0; i < items.length; i++ ) { if ( items[ i ].id === pid ) { it = items[ i ]; } }
		var title = document.querySelector( '.product_title' );
		var img = it && it.images && it.images[ 0 ] ? ( it.images[ 0 ].thumbnail || it.images[ 0 ].src ) : '';
		if ( ! img ) { var gi = document.querySelector( '.woocommerce-product-gallery__image img' ); img = gi ? ( gi.currentSrc || gi.src ) : ''; }
		var im = $( '[data-added-img]' ); im.src = img; im.hidden = ! img;
		var tmp = document.createElement( 'div' ); tmp.innerHTML = it ? it.name : ( title ? title.textContent : '' );
		$( '[data-added-name]' ).textContent = tmp.textContent.trim();
		var attrs = it && it.variation ? it.variation.map( function ( v ) { var d = document.createElement( 'div' ); d.innerHTML = v.attribute + ': ' + v.value; return d.textContent; } ) : [];
		attrs.push( D.qty.replace( '{n}', qty ) );
		$( '[data-added-meta]' ).textContent = attrs.join( ' · ' );
		$( '[data-added-price]' ).textContent = it ? money( Number( it.prices.price ) * qty, it.prices ) : '';
		var t = cart.totals || {};
		var goods = Number( t.total_items || 0 ) + Number( t.total_items_tax || 0 ) - Number( t.total_discount || 0 ) - Number( t.total_discount_tax || 0 );
		var line = $( '[data-added-cart]' );
		line.hidden = null == cart.items_count;
		line.textContent = line.hidden ? '' : D.cart.replace( '{n}', cart.items_count ).replace( '{kwota}', money( goods, t ) );
		// Nagłówek: licznik i suma; pasek darmowej dostawy w panelu (gc-free.js).
		if ( null == cart.items_count ) { open(); return; }
		document.querySelectorAll( '[data-cart-count]' ).forEach( function ( el ) { el.textContent = cart.items_count ? String( cart.items_count ) : ''; } );
		document.querySelectorAll( '[data-cart-sum]' ).forEach( function ( el ) { el.textContent = money( goods, t ); } );
		if ( window.gcFreePaint ) window.gcFreePaint( t, cart.items_count );
		document.querySelectorAll( '.cart-btn' ).forEach( function ( b ) { b.classList.remove( 'is-bump' ); void b.offsetWidth; b.classList.add( 'is-bump' ); } );
		open();
	}
	function showErr( msgs ) {
		box.classList.add( 'is-err' );
		$( '[data-added-err]' ).textContent = msgs.join( ' ' ) || D.fail;
		open();
		hold(); // komunikat o błędzie zostaje, aż klient go zamknie
	}

	/* ---------- Wysyłka formularza w tle ---------- */
	document.addEventListener( 'submit', function ( e ) {
		var form = e.target;
		if ( ! form.matches || ! form.matches( 'form.cart' ) || form.matches( '.grouped_form' ) || form.dataset.gcPlain ) return;
		if ( ! form.querySelector( '[name=add-to-cart]' ) ) return;
		var btn = e.submitter || form.querySelector( '.single_add_to_cart_button' );
		if ( btn && btn.classList.contains( 'disabled' ) ) return; // wariant niewybrany: WooCommerce sam pokazuje komunikat
		e.preventDefault();
		if ( form.classList.contains( 'gc-busy' ) ) return;
		var fd;
		try { fd = btn ? new FormData( form, btn ) : new FormData( form ); } catch ( x ) { fd = new FormData( form ); if ( btn && btn.name ) fd.append( btn.name, btn.value ); }
		var q = form.querySelector( 'input[name=quantity]' ), qty = q ? Math.max( 1, parseFloat( q.value ) || 1 ) : 1;
		form.classList.add( 'gc-busy' );
		if ( btn ) { btn.classList.add( 'loading' ); btn.setAttribute( 'aria-busy', 'true' ); }
		function done() { form.classList.remove( 'gc-busy' ); if ( btn ) { btn.classList.remove( 'loading' ); btn.removeAttribute( 'aria-busy' ); } }
		function plain() { done(); form.dataset.gcPlain = '1'; if ( btn && form.requestSubmit ) form.requestSubmit( btn ); else form.submit(); }
		var sent;
		try {
			sent = fetch( form.getAttribute( 'action' ) || location.href, { method: 'POST', body: fd, credentials: 'same-origin' } );
		} catch ( x ) { plain(); return; }
		// Błąd sieci przed odpowiedzią: zwykła wysyłka formularza. Po odpowiedzi już nigdy nie wysyłamy drugi raz (bez podwójnego dodania).
		sent.then( function ( r ) { return r.text(); }, function () { plain(); return null; } ).then( function ( html ) {
			if ( null === html ) return;
			var errs = [];
			try {
				var doc = new DOMParser().parseFromString( html, 'text/html' );
				doc.querySelectorAll( '.woocommerce-error a, .wc-block-components-notice-banner.is-error a' ).forEach( function ( a ) { a.remove(); } ); // link „Zobacz koszyk” z komunikatu: przycisk jest w panelu
				doc.querySelectorAll( '.woocommerce-error, .wc-block-components-notice-banner.is-error' ).forEach( function ( box ) {
					var li = box.querySelectorAll( 'li' );
					( li.length ? Array.prototype.slice.call( li ) : [ box ] ).forEach( function ( el ) { var t = el.textContent.replace( /\s+/g, ' ' ).trim(); if ( t ) errs.push( t ); } );
				} );
			} catch ( x ) {}
			if ( errs.length ) { done(); showErr( errs ); return; }
			return Promise.all( [
				fetch( D.store, { credentials: 'same-origin', headers: { Accept: 'application/json' } } ).then( function ( r ) { return r.json(); } ).catch( function () { return {}; } ),
				D.frag ? fetch( D.frag, { method: 'POST', credentials: 'same-origin' } ).then( function ( r ) { return r.ok ? r.json() : null; } ).catch( function () { return null; } ) : null,
			] ).then( function ( res ) {
				done();
				try { showOk( form, qty, res[ 0 ] || {} ); } catch ( x ) { open(); }
				// Zdarzenie jak przy zwykłym dodaniu AJAX WooCommerce: odświeża mini koszyk i daje znać wtyczkom (np. statystykom).
				if ( window.jQuery && res[ 1 ] && res[ 1 ].fragments ) {
					window.jQuery( document.body ).trigger( 'added_to_cart', [ res[ 1 ].fragments, res[ 1 ].cart_hash, window.jQuery( btn ) ] );
					// WooCommerce dokleja wtedy link „Zobacz koszyk” pod przyciskiem: mamy go w panelu, więc bez dubla.
					form.querySelectorAll( '.added_to_cart' ).forEach( function ( a ) { a.remove(); } );
					if ( btn ) btn.classList.remove( 'added' );
				}
			} );
		} );
	} );
} )();
