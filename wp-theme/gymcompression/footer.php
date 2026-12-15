<?php
/**
 * Stopka nowej strony: kafelki korzyści, pas kontaktu (telefon i WhatsApp), kolumny linków, dolny pasek.
 */
defined( 'ABSPATH' ) || exit;
$gc_c    = gc_company();
$gc_shop = array(
	array( 'Odzież męska', gc_cat_url( 'odziez-meska' ) ),
	array( 'Odzież damska', gc_cat_url( 'odziez-damska' ) ),
	array( 'Odzież dziecięca', gc_kids_url() ),
	array( 'Zestawy kompresyjne', gc_cat_url( 'zestawy-kompresyjne-meskie' ) ),
	array( 'Edycja Spartan', gc_search_url( 'Spartan' ) ),
	array( 'Rashguardy z długim rękawem', gc_cat_url( 'rashguardy-dlugi-rekaw' ) ),
	array( 'Rashguardy z krótkim rękawem', gc_cat_url( 'rashguardy-krotki-rekaw' ) ),
	array( 'Legginsy kompresyjne', gc_cat_url( 'legginsy' ) ),
	array( 'Bluzy kompresyjne', gc_cat_url( 'bluzy' ) ),
);
$gc_buy = array(
	array( 'Koszyk', function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '' ),
	array( 'Moje konto', function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : '' ),
	array( 'Tabela rozmiarów', gc_page_url( 'tabela-rozmiarow' ) ),
	array( 'Wysyłka i dostawa', gc_page_url( 'wysylka-i-dostawa' ) ),
	array( 'Zwroty i reklamacje', gc_page_url( 'refund_returns' ) ),
	array( 'Blog', gc_page_url( 'blog' ) ),
);
$gc_law = array(
	array( 'Regulamin', gc_page_url( 'regulamin' ) ),
	array( 'Polityka prywatności', gc_page_url( 'polityka-prywatnosci' ) ),
	array( 'Polityka cookies', gc_page_url( 'polityka-cookies' ) ),
	array( 'Kontakt', gc_page_url( 'kontakt' ) ),
);
$gc_list = function ( $rows ) {
	foreach ( $rows as $r ) {
		if ( $r[1] ) {
			echo '<li><a href="' . esc_url( $r[1] ) . '">' . esc_html( $r[0] ) . '</a></li>';
		}
	}
};
$gc_ret = gc_page_url( 'refund_returns' );
$gc_ship = gc_page_url( 'wysylka-i-dostawa' );
$gc_reg = gc_page_url( 'regulamin' );
// Cały kafelek korzyści jest linkiem (gdy strony nie ma, zostaje zwykły tekst). Płatności: regulamin, przewinięty do Przelewy24.
$gc_perk = function ( $url, $inner ) {
	if ( $url ) {
		echo '<a class="perks__i" href="' . esc_url( $url ) . '">' . $inner . '</a>';
	} else {
		echo '<div class="perks__i">' . $inner . '</div>';
	}
};
?>
	<?php astra_content_bottom(); ?>
	</div><!-- .ast-container -->
</div><!-- #content -->
<?php astra_content_after(); ?>
<ul class="wrap perks" aria-label="Zakupy w Gym Compression">
	<li><?php $gc_perk( $gc_ship, '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M2.5 6.5h11v9.5h-11zM13.5 9.5h4.2l3.3 3.4V16h-7.5z"/><circle cx="6.5" cy="17.5" r="1.8"/><circle cx="17.5" cy="17.5" r="1.8"/></svg><strong>Darmowa dostawa</strong><span>do Paczkomatu InPost i punktu DPD</span>' ); ?></li>
	<li><?php $gc_perk( $gc_ship, '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.5 2"/></svg><strong>Wysyłka tego samego dnia</strong><span>InPost do 13:30, DPD do 15:30</span>' ); ?></li>
	<li><?php $gc_perk( $gc_ret, '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M4.5 12a7.5 7.5 0 1 0 2.2-5.3"/><path d="M4.5 4.5v4h4"/></svg><strong>Łatwe zwroty</strong><span>14 dni na zwrot</span>' ); ?></li>
	<li><?php $gc_perk( ( $gc_reg ? $gc_reg . '#:~:text=Przelewy24' : '' ), '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><rect x="5" y="10.5" width="14" height="9.5"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/></svg><strong>Bezpieczne płatności</strong><span>online przez Przelewy24</span>' ); ?></li>
</ul>
<footer class="ftr">
	<div class="wrap">
		<?php gc_newsletter_form(); ?>
		<div class="ftr__band">
			<div>
				<h2>Masz pytanie?</h2>
				<p>Zadzwoń lub napisz do nas na WhatsApp. Chętnie pomożemy w sprawie produktów, zamówień i dostawy.</p>
			</div>
			<div class="ftr__cta">
				<a class="btn" href="tel:<?php echo esc_attr( gc_tel() ); ?>"><?php echo esc_html( str_replace( '+48 ', '', $gc_c['phone'] ) ); ?></a>
				<a class="btn btn--ghost" href="https://wa.me/<?php echo esc_attr( preg_replace( '/\D/', '', $gc_c['phone'] ) ); ?>" rel="noopener">WhatsApp</a>
			</div>
		</div>
		<div class="ftr__grid">
			<details class="ftr__col" open data-fcol><summary><h2 class="ftr__h">Sklep</h2></summary><ul><?php $gc_list( $gc_shop ); ?></ul></details>
			<details class="ftr__col" open data-fcol><summary><h2 class="ftr__h">Zakupy</h2></summary><ul><?php $gc_list( $gc_buy ); ?></ul></details>
			<details class="ftr__col" open data-fcol><summary><h2 class="ftr__h">Regulaminy</h2></summary><ul><?php $gc_list( $gc_law ); ?></ul></details>
			<div class="ftr__about">
				<h2 class="ftr__h" style="margin:0">Kontakt</h2>
				<ul>
					<li><?php echo esc_html( $gc_c['street'] ); ?><br><?php echo esc_html( $gc_c['postal'] . ' ' . $gc_c['city'] ); ?></li>
					<li><a href="tel:<?php echo esc_attr( gc_tel() ); ?>"><?php echo esc_html( $gc_c['phone'] ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( $gc_c['email'] ); ?>"><?php echo esc_html( $gc_c['email'] ); ?></a></li>
				</ul>
			</div>
		</div>
		<div class="ftr__base">
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Gym Compression"><img src="<?php echo esc_url( GC_URI . '/assets/img/logo-white.png' ); ?>" width="360" height="108" alt="" loading="lazy" style="height:2rem;width:auto"></a>
			<span>Odzież kompresyjna i termoaktywna na siłownię, sporty walki, crossfit i bieganie.</span>
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Gym Compression</span>
		</div>
	</div>
</footer>
</div><!-- #page -->
<?php astra_body_bottom(); ?>
<?php wp_footer(); ?>
</body>
</html>
