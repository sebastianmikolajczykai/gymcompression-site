/**
 * Kalkulator rozmiaru na karcie produktu (inc/size-advisor.php). Ta sama logika co w prototypie:
 * mężczyźni: siatka wzrost × waga, sprzedawca poleca rozmiar o jeden mniejszy;
 * dzieci: rozmiar wg wzrostu i wg wagi, przy różnych większy;
 * kobiety: góra wg obwodu pod biustem, legginsy wg talii i bioder, zestaw większy z obu.
 * Wynik zaznacza rozmiar w formularzu WooCommerce (kafelek Variation Swatches albo lista wyboru).
 */
( function () {
	var MSG = {
		empty: 'Wpisz wzrost w cm i wagę w kg.',
		emptyW: 'Wpisz obwód pod biustem, w talii i w biodrach w cm.',
		out: 'Te wymiary są poza tabelą dopasowania. Zadzwoń lub napisz, pomożemy dobrać rozmiar:',
		outK: 'Te wymiary są poza tabelą rozmiarów dla dzieci. Zadzwoń lub napisz, pomożemy dobrać rozmiar:',
		outW: 'Te wymiary są poza tabelą rozmiarów damskich. Zadzwoń lub napisz, pomożemy dobrać rozmiar:',
		na: 'Ten produkt nie jest dostępny w tym rozmiarze.',
		forx: 'Dla {h} cm i {w} kg.',
		range: 'Zakres {s}: wzrost {h} cm, klatka {c} cm.',
		rec: 'Rekomendacja sprzedawcy',
		byTable: 'Według tabeli: {s}.',
		why: 'Odzież kompresyjna ma ściśle przylegać, dlatego zwykle polecamy rozmiar o jeden mniejszy niż w tabeli. Jeśli wolisz luźniejszy krój, wybierz rozmiar z tabeli.',
		same: 'To najmniejszy rozmiar w tabeli, więc rekomendacja jest taka sama.',
		sameNa: 'Mniejszego rozmiaru nie ma w tym produkcie, więc polecamy rozmiar z tabeli.',
		recK: 'Rozmiar dla dziecka',
		sameK: 'Wzrost i waga wskazują ten sam rozmiar.',
		diffK: 'Według wzrostu: {a}, według wagi: {b}. Polecamy większy, bo dziecko rośnie, a materiał jest elastyczny.',
		age: 'Wiek orientacyjny: {a} lat.',
		recW: { top: 'Twój rozmiar góry', bottom: 'Twój rozmiar legginsów', set: 'Twój rozmiar zestawu' },
		top: 'Góra (top, koszulka, longsleeve, bluza): {s}.',
		bottom: 'Legginsy: {s}.',
		setNote: 'Góra i dół wychodzą w różnych rozmiarach, więc do zestawu polecamy większy.',
		picked: 'Zaznaczyliśmy rozmiar {s} w wyborze poniżej.'
	};
	function esc( s ) { var d = document.createElement( 'div' ); d.textContent = String( s ); return d.innerHTML; }
	function norm( s ) { return String( s ).trim().toUpperCase().replace( /^2XL$/, 'XXL' ).replace( /^XXXL$/, '3XL' ); }

	// Zaznacza rozmiar w formularzu wariantów. Zwraca true, gdy się udało.
	function pickSize( form, size ) {
		if ( ! form ) return false;
		var want = norm( size ), done = false;
		form.querySelectorAll( 'select[name^="attribute_"]' ).forEach( function ( sel ) {
			if ( done ) return;
			var hit = null;
			Array.prototype.forEach.call( sel.options, function ( o ) { if ( o.value && ( norm( o.value ) === want || norm( o.textContent ) === want ) ) hit = o; } );
			if ( ! hit ) return;
			// Kafelki wtyczki Variation Swatches: klik w kafelek robi to samo co klient.
			var item = form.querySelector( '.variable-items-wrapper[data-attribute_name="' + sel.name + '"] .variable-item[data-value="' + hit.value + '"]' );
			if ( item && ! item.classList.contains( 'disabled' ) && ! item.classList.contains( 'selected' ) ) {
				item.click();
			} else if ( ! item ) {
				sel.value = hit.value;
				if ( window.jQuery ) window.jQuery( sel ).trigger( 'change' ); else sel.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			}
			done = sel.value === hit.value || ( item && item.classList.contains( 'selected' ) );
			var flash = item || sel; flash.classList.add( 'gc-sa-flash' ); setTimeout( function () { flash.classList.remove( 'gc-sa-flash' ); }, 1200 );
		} );
		return done;
	}

	document.querySelectorAll( '[data-gc-sa]' ).forEach( function ( root ) {
		var d; try { d = JSON.parse( root.getAttribute( 'data-gc-sa' ) ); } catch ( e ) { return; }
		var box = root.querySelector( '[data-sa-box]' ), btn = root.querySelector( '[data-open-sa]' ), out = root.querySelector( '[data-sa-out]' );
		var form = root.closest( 'form' ) || document.querySelector( 'form.variations_form' );
		var avail = ( d.available || [] ).map( norm );
		function inp( k ) { var i = root.querySelector( 'input[data-k="' + k + '"]' ); return i ? parseInt( i.value, 10 ) : NaN; }
		btn.addEventListener( 'click', function () {
			box.hidden = ! box.hidden;
			btn.setAttribute( 'aria-expanded', String( ! box.hidden ) );
			var i = box.querySelector( 'input' ); if ( ! box.hidden && i ) i.focus();
		} );
		root.querySelectorAll( 'input' ).forEach( function ( i ) {
			i.addEventListener( 'focus', function () { i.select(); } );
			i.addEventListener( 'keydown', function ( e ) { if ( 'Enter' === e.key ) { e.preventDefault(); go(); } } );
		} );
		root.querySelector( '[data-sa-go]' ).addEventListener( 'click', go );
		function outside( msg ) { out.innerHTML = '<div class="sa__res"><p>' + esc( msg ) + ' <span class="mono">' + esc( d.phone ) + '</span></p></div>'; }
		function show( size, label, text ) {
			var note = avail.length && avail.indexOf( norm( size ) ) === -1 ? ' ' + MSG.na : '';
			var ok = ! note && pickSize( form, size );
			out.innerHTML = '<div class="sa__res"><span class="sa__size">' + esc( size ) + '</span><p><span class="eyebrow">' + esc( label ) + '</span>' + text + esc( note ) + ( ok ? ' ' + esc( MSG.picked.replace( '{s}', size ) ) : '' ) + '</p></div>';
		}
		function range( v, lo, hi ) { return v >= lo && v <= hi; }
		function go() {
			if ( 'kids' === d.kind ) return kids();
			if ( 'women' === d.kind ) return women();
			var h = inp( 'h' ), w = inp( 'w' );
			if ( ! h || ! w ) { out.innerHTML = '<p class="sa__hint">' + esc( MSG.empty ) + '</p>'; return; }
			if ( ! range( h, 150, 220 ) || ! range( w, 45, 155 ) ) return outside( MSG.out );
			function closest( v, list ) { return list.reduce( function ( a, b ) { return Math.abs( b - v ) < Math.abs( a - v ) ? b : a; } ); }
			var size = d.matrix[ d.heights.indexOf( closest( h, d.heights ) ) ][ d.weights.indexOf( closest( w, d.weights ) ) ];
			var order = [ 'S', 'M', 'L', 'XL', 'XXL', '3XL' ], lower = order[ order.indexOf( size ) - 1 ];
			var pool = avail.length ? avail : d.table.map( function ( r ) { return r.size; } );
			var rec = lower && pool.indexOf( lower ) > -1 ? lower : size;
			var row = d.table.filter( function ( r ) { return r.size === size; } )[ 0 ];
			var text = esc( MSG.forx.replace( '{h}', h ).replace( '{w}', w ) + ' ' + ( rec === size ? ( lower ? MSG.sameNa : MSG.same ) : MSG.why ) ) +
				'<span class="sa__tbl">' + esc( MSG.byTable.replace( '{s}', size ) ) + '</span>' + ( row ? esc( MSG.range.replace( '{s}', size ).replace( '{h}', row.height ).replace( '{c}', row.chest ) ) : '' );
			show( rec, MSG.rec, text );
		}
		function kids() {
			var rows = d.rows, h = inp( 'h' ), w = inp( 'w' );
			if ( ! h || ! w ) { out.innerHTML = '<p class="sa__hint">' + esc( MSG.empty ) + '</p>'; return; }
			function pick( v, lo, hi ) {
				if ( v < rows[ 0 ][ lo ] || v > rows[ rows.length - 1 ][ hi ] ) return -1;
				var i = 0; rows.forEach( function ( r, k ) { if ( r[ lo ] <= v ) i = k; } ); return i;
			}
			var ih = pick( h, 'h0', 'h1' ), iw = pick( w, 'w0', 'w1' );
			if ( ih < 0 || iw < 0 ) return outside( MSG.outK );
			var r = rows[ Math.max( ih, iw ) ];
			var why = ih === iw ? MSG.sameK : MSG.diffK.replace( '{a}', rows[ ih ].size ).replace( '{b}', rows[ iw ].size );
			show( r.size, MSG.recK, esc( MSG.forx.replace( '{h}', h ).replace( '{w}', w ) + ' ' + why + ' ' + MSG.age.replace( '{a}', r.age ) ) );
		}
		function women() {
			var rows = d.rows, u = inp( 'u' ), w = inp( 'w' ), h = inp( 'h' );
			if ( ! u || ! w || ! h ) { out.innerHTML = '<p class="sa__hint">' + esc( MSG.emptyW ) + '</p>'; return; }
			function pick( v, key ) {
				if ( v < rows[ 0 ][ key ][ 0 ] || v > rows[ rows.length - 1 ][ key ][ 1 ] ) return -1;
				var i = 0; rows.forEach( function ( r, k ) { if ( r[ key ][ 0 ] <= v ) i = k; } ); return i;
			}
			var iu = pick( u, 'underbust' ), iw = pick( w, 'waist' ), ih = pick( h, 'hips' );
			if ( iu < 0 || iw < 0 || ih < 0 ) return outside( MSG.outW );
			var top = rows[ iu ].size, bottom = rows[ Math.max( iw, ih ) ].size, set = rows[ Math.max( iu, iw, ih ) ].size;
			var main = 'top' === d.part ? top : 'bottom' === d.part ? bottom : set;
			var lines = MSG.top.replace( '{s}', top ) + ' ' + MSG.bottom.replace( '{s}', bottom ) + ( 'set' === d.part && top !== bottom ? ' ' + MSG.setNote : '' );
			show( main, MSG.recW[ d.part ], esc( lines ) );
		}
	} );
}() );
