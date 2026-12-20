<?php
/**
 * Strona główna wzorem sport2000.pl: kategorie tekstem (telefon), baner (karuzela, cały slajd klikalny), dwie marki, kafelki według sportu,
 * Nowości (Spartan), Bestsellery (2w1), dobór rozmiaru, opis.
 * Zdjęcia banera z biblioteki mediów sklepu (wp-content/uploads) albo z motywu (assets/img).
 */
defined( 'ABSPATH' ) || exit;
get_header();

$gc_up  = content_url( 'uploads/' );
$gc_img = GC_URI . '/assets/img/';

// 13.12.2026 Sebastian wybrał 8 slajdów, kolejność zmieniona 13.12 wieczorem (jak w prototypie). Slajd dziecięcy tylko przy kategorii dziecięcej
// i włączonym filtrze gc_show_kids_tile (zgoda Daniela na zdjęcie dzieci do potwierdzenia). Slajdy bez adresu są pomijane.
// 16.12.2026: nowe ostre zdjęcia z folderu Michała (Dysk „zdjecia na strone”, w mediach WP 2984 do 2989, tło przez klucz bgurl): outdoor (osoba na środku), rashguard (siłownia), cały strój (miejsce nad głową).
// 19.12.2026 (Daniel, Sebastian): bez napisu Spartan na stronie, zostaje sama marka Gym Compression (nazwy produktów bez zmian).
// 14.12.2026: slajd Spartan ze zdjęciem zestawu Spartan Grey & Camo (wcześniej był tu zestaw Gym Compression Obsidian Black).
// 19.12.2026 (PageSpeed): telefon pobiera mniejszy plik slajdu (np. 768 px zamiast 1600 px). Zdjęcia z mediów WP mają gotowe rozmiary
// (klucz 'id' = numer załącznika). Slajdy bez 'id' (zdjęcia z folderu motywu) zostają z samym src, jak dotąd.
if ( ! function_exists( 'gc_slide_srcset' ) ) {
	function gc_slide_srcset( $s ) {
		$set = '';
		if ( ! empty( $s['id'] ) ) {
			$set = (string) wp_get_attachment_image_srcset( (int) $s['id'], 'full' );
		}
		if ( '' === $set ) return '';
		// Telefon: pełna szerokość. Komputer: kadr 4:5 na wysokość banera (maks. 36rem), czyli ok. 1/3 szerokości ekranu.
		return ' srcset="' . esc_attr( $set ) . '" sizes="(max-width: 760px) 100vw, min(33.3vw, 461px)"';
	}
}
$gc_slides = array(
	array( 'img' => $gc_up . '2026/04/spartan-grey-and-camo-spodenki-2.webp', 'id' => 2179, 'bg' => 'spartan', 'eyebrow' => 'Nowości', 'title' => 'Kompresja na ciężki trening', 'cta' => 'Zobacz zestawy', 'url' => gc_cat_url( 'zestawy-kompresyjne-meskie' ) ),
	array( 'img' => $gc_up . '2026/12/karuzela-outdoor-park-slajd.webp', 'id' => 2984, 'w' => 1598, 'h' => 1997, 'pos' => '50% 20%', 'bg' => 'outdoor-park', 'bgurl' => $gc_up . '2026/12/karuzela-outdoor-park-bg.webp', 'eyebrow' => 'Outdoor', 'title' => 'Trening na świeżym powietrzu', 'cta' => 'Zobacz zestawy', 'url' => gc_cat_url( 'zestawy-kompresyjne-meskie' ) ),
	array( 'img' => $gc_img . 'codzien-slajd.webp', 'h' => 2161, 'pos' => '50% 20%', 'bg' => 'codzien', 'eyebrow' => 'Damskie Noir Fit', 'title' => 'Na trening i na co dzień', 'cta' => 'Zobacz damskie', 'url' => gc_cat_url( 'odziez-damska' ) ),
	array( 'img' => $gc_up . '2026/12/karuzela-rashguard-silownia-slajd.webp', 'id' => 2986, 'w' => 1600, 'h' => 2000, 'pos' => '50% 20%', 'bg' => 'rashguard-silownia', 'bgurl' => $gc_up . '2026/12/karuzela-rashguard-silownia-bg.webp', 'eyebrow' => 'Sporty walki i MMA', 'title' => 'Rashguardy na sparing i trening', 'cta' => 'Zobacz rashguardy', 'url' => gc_cat_url( 'rashguardy-dlugi-rekaw' ) ),
	array( 'img' => $gc_img . 'damskie-slajd.webp', 'pos' => '50% 10%', 'bg' => 'damskie', 'eyebrow' => 'Damskie', 'title' => 'Kompresja dla kobiet', 'cta' => 'Zobacz damskie', 'url' => gc_cat_url( 'odziez-damska' ) ),
	array( 'img' => $gc_img . 'dzieci-slajd.webp', 'w' => 1066, 'h' => 1600, 'pos' => '50% 30%', 'bg' => 'dzieci', 'eyebrow' => 'Dla dzieci', 'title' => 'Zestaw 5w1 dla dzieci', 'cta' => 'Zobacz dziecięce', 'url' => apply_filters( 'gc_show_kids_tile', false ) ? gc_kids_url() : '' ),
	array( 'img' => $gc_up . '2026/12/karuzela-zestaw-spartan-slajd.webp', 'id' => 2988, 'w' => 1445, 'h' => 1807, 'pos' => '50% 20%', 'bg' => 'zestaw-spartan', 'bgurl' => $gc_up . '2026/12/karuzela-zestaw-spartan-bg.webp', 'eyebrow' => 'Zestawy od 2w1 do 7w1', 'title' => 'Cały strój treningowy w jednym zestawie', 'cta' => 'Zobacz zestawy', 'url' => gc_cat_url( 'zestawy-kompresyjne-meskie' ) ),
	array( 'img' => $gc_up . '2025/11/gymcompression-zestaw-meski-5w1-obsidian-black-legginsy-2.webp', 'id' => 1153, 'bg' => 'bieg', 'eyebrow' => 'Bieganie', 'title' => 'Bluza z kapturem na poranny bieg', 'cta' => 'Zobacz bluzy', 'url' => gc_cat_url( 'bluzy' ) ),
);
$gc_slides = array_values( array_filter( $gc_slides, fn( $s ) => $s['url'] ) );

// Kategorie według zastosowania na górze strony (wzór sport2000.pl, ustalenia z Danielem 7.12.2026).
// Zdjęcia wybrane przez Sebastiana 11.12.2026: assets/img/uz/<img>-320/640.webp, źródła w scripts/zastosowania/ZRODLA.md repozytorium.
// 14.12.2026 (Sebastian): każde zastosowanie ma własną stronę /sport/<zastosowanie>/ z innym doborem i kolejnością (inc/uses.php). Dziecko na końcu.
// 13.12.2026 (Sebastian): bieganie, rower, outdoor, fitness (na komputerze pierwszy widok), potem piłka, walki, joga, trening.
// 14.12.2026 (Sebastian): kafelek Sporty zimowe usunięty.
// Kafelek dla dzieci pokazuje się tylko, gdy w sklepie jest kategoria dziecięca I włączony jest filtr gc_show_kids_tile
// (zgoda Daniela na zdjęcie dziecka do potwierdzenia): add_filter( 'gc_show_kids_tile', '__return_true' );
$gc_uses     = array(
	array( 'img' => 'bieganie', 'label' => 'Bieganie', 'url' => gc_use_url( 'bieganie' ) ),
	array( 'img' => 'rower', 'label' => 'Rower', 'url' => gc_use_url( 'rower' ) ),
	array( 'img' => 'outdoor', 'label' => 'Outdoor i góry', 'url' => gc_use_url( 'outdoor' ) ),
	array( 'img' => 'fitness', 'label' => 'Fitness i siłownia', 'url' => gc_use_url( 'fitness' ) ),
	array( 'img' => 'pilka', 'label' => 'Piłka nożna', 'url' => gc_use_url( 'pilka-nozna' ) ),
	array( 'img' => 'walki', 'label' => 'Sporty walki', 'url' => gc_use_url( 'sporty-walki' ) ),
	array( 'img' => 'joga', 'label' => 'Joga i stretching', 'url' => gc_use_url( 'joga' ) ),
	array( 'img' => 'trening', 'label' => 'Trening funkcjonalny', 'url' => gc_use_url( 'trening-funkcjonalny' ) ),
	array( 'img' => 'dzieci', 'label' => 'Dla dzieci', 'url' => apply_filters( 'gc_show_kids_tile', false ) ? gc_kids_url() : '' ),
);
$gc_uses = array_values( array_filter( $gc_uses, fn( $t ) => $t['url'] ) );

// 12.12.2026 (Sebastian): na górze bez zdjęć płci; kategorie tekstem z rozwijaną listą (na telefonie pasek niżej, na komputerze menu w nagłówku).
$gc_mnav = gc_nav();

// Pod banerem dwie marki zamiast 2w1 do 7w1 (Sebastian 12.12.2026). W sklepie nie ma kategorii marek, więc wyszukiwanie po nazwie.
// 13.12.2026 (Sebastian): same logotypy, bez ramek i podpisów. Spartan nie ma pliku logo, więc napis fontem nagłówków.
$gc_brands = array(
// 19.12.2026: bez napisu Spartan, zostaje samo logo Gym Compression prowadzące do całego sklepu.
	array( 'name' => 'Gym Compression', 'logo' => GC_URI . '/assets/img/logo-black-white-bg.png', 'url' => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ),
);

/** Karuzela produktów: lista produktów albo argumenty wc_get_products. */
$gc_rail = function ( $args, $label ) {
	$q = isset( $args[0] ) && $args[0] instanceof WC_Product ? $args : wc_get_products( array_merge( array( 'status' => 'publish', 'limit' => 12, 'stock_status' => 'instock', 'orderby' => 'date', 'order' => 'DESC', 'visibility' => 'catalog' ), $args ) );
	if ( ! $q ) {
		return;
	}
	echo '<div class="rail" data-rail>';
	echo '<button class="rail__btn rail__btn--prev" type="button" aria-label="Poprzednie produkty" disabled>' . gc_icon( 'prev' ) . '</button>'; // phpcs:ignore
	echo '<ul class="rail__track" aria-label="' . esc_attr( $label ) . '">';
	foreach ( $q as $p ) {
		$GLOBALS['product'] = $p; // phpcs:ignore
		wc_get_template_part( 'content', 'product' );
	}
	echo '</ul>';
	echo '<button class="rail__btn rail__btn--next" type="button" aria-label="Następne produkty">' . gc_icon( 'next' ) . '</button>'; // phpcs:ignore
	echo '</div>';
	wp_reset_postdata();
};

// Nowości: zestawy Spartan od największych (5w1, 4w1, 3w1, 2w1), wybór Sebastiana 12.12.2026.
// W sklepie nie ma kategorii Spartan, więc wybór po nazwie w kategorii zestawów męskich.
$gc_size    = fn( $p ) => preg_match( '/^(\d)w1/i', $p->get_name(), $m ) ? (int) $m[1] : 0;
$gc_spartan = array_values( array_filter(
	wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'stock_status' => 'instock', 'visibility' => 'catalog', 'category' => array( 'zestawy-kompresyjne-meskie' ) ) ),
	fn( $p ) => false !== stripos( $p->get_name(), 'spartan' ) && $gc_size( $p ) > 0
) );
usort( $gc_spartan, fn( $a, $b ) => $gc_size( $b ) <=> $gc_size( $a ) );
$gc_spartan = array_slice( $gc_spartan, 0, 12 );
// Bestsellery: zestawy 2w1 (wskazanie Sebastiana 12.12.2026, nie dane sprzedaży; do potwierdzenia z Danielem).
$gc_best_url = gc_cat_url( 'zestawy-kompresyjne-meskie-2w1' );
?>
<div id="primary" class="content-area home-main">
<nav class="mcats" aria-label="Główne kategorie" data-mcats>
	<ul class="mcats__bar">
		<?php foreach ( $gc_mnav as $n ) : ?>
			<li>
				<?php if ( ! empty( $n['cols'] ) ) : ?>
					<details class="mcats__dd">
						<summary class="mcats__top<?php echo ! empty( $n['hot'] ) ? ' is-hot' : ''; ?>"><?php echo esc_html( $n['label'] ); ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
						<div class="mcats__panel"><ul>
							<li><a class="mcats__all" href="<?php echo esc_url( $n['url'] ); ?>"><?php echo esc_html( $n['all'] ?? 'Zobacz wszystko' ); ?></a></li>
							<?php foreach ( $n['cols'] as $c ) : foreach ( $c['links'] as $l ) : ?>
								<li><a href="<?php echo esc_url( $l['url'] ); ?>"><?php echo esc_html( $l['label'] ); ?></a></li>
							<?php endforeach; endforeach; ?>
						</ul></div>
					</details>
				<?php else : ?>
					<a class="mcats__top<?php echo ! empty( $n['hot'] ) ? ' is-hot' : ''; ?>" href="<?php echo esc_url( $n['url'] ); ?>"><?php echo esc_html( $n['label'] ); ?></a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
<script>
(function () {
	var m = document.querySelector('[data-mcats]'); if (!m) return;
	var dd = m.querySelectorAll('details');
	dd.forEach(function (d) { d.addEventListener('toggle', function () { if (d.open) dd.forEach(function (o) { if (o !== d) o.open = false; }); }); });
	document.addEventListener('click', function (e) { if (!m.contains(e.target)) dd.forEach(function (d) { d.open = false; }); });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') dd.forEach(function (d) { d.open = false; }); });
})();
</script>
<section class="hero" aria-roledescription="carousel" aria-label="Polecane kategorie" style="--n:<?php echo (int) count( $gc_slides ); ?>" data-hero>
	<div class="hero__viewport">
		<div class="hero__track" id="hero-track" data-hero-track aria-live="off">
			<?php foreach ( $gc_slides as $i => $s ) : ?>
				<div class="slide<?php echo 0 === $i ? ' is-active' : ''; ?>" role="group" aria-roledescription="slide" aria-label="<?php echo (int) ( $i + 1 ) . ' / ' . count( $gc_slides ); ?>" id="slide-<?php echo (int) $i; ?>" style="--bg:url(<?php echo esc_url( $s['bgurl'] ?? $gc_img . $s['bg'] . '-bg.webp' ); ?>);--pos:<?php echo esc_attr( $s['pos'] ?? '50% 50%' ); ?>" data-slide>
					<a class="slide__hit" href="<?php echo esc_url( $s['url'] ); ?>" tabindex="-1" aria-hidden="true" draggable="false"></a>
					<img class="slide__img" src="<?php echo esc_url( $s['img'] ); ?>"<?php echo gc_slide_srcset( $s ); ?> width="<?php echo (int) ( $s['w'] ?? 1440 ); ?>" height="<?php echo (int) ( $s['h'] ?? 1800 ); ?>" alt="" loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>"<?php echo 0 === $i ? ' fetchpriority="high"' : ''; ?> decoding="async" draggable="false">
					<div class="wrap slide__in">
						<div class="slide__copy">
							<p class="slide__eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
							<h2 class="slide__title"><?php echo esc_html( $s['title'] ); ?></h2>
							<a class="btn-pill" href="<?php echo esc_url( $s['url'] ); ?>"<?php echo 0 === $i ? '' : ' tabindex="-1"'; ?> draggable="false"><?php echo esc_html( $s['cta'] ); ?></a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<button class="hero__arrow hero__arrow--prev" type="button" aria-label="Poprzedni slajd" aria-controls="hero-track" data-prev><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
	<button class="hero__arrow hero__arrow--next" type="button" aria-label="Następny slajd" aria-controls="hero-track" data-next><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
	<div class="hero__ctrl">
		<div class="hero__dots"><?php foreach ( $gc_slides as $i => $s ) : ?><button type="button" aria-label="Slajd <?php echo (int) ( $i + 1 ); ?>" aria-controls="slide-<?php echo (int) $i; ?>"<?php echo 0 === $i ? ' aria-current="true"' : ''; ?> data-dot="<?php echo (int) $i; ?>"><span></span></button><?php endforeach; ?></div>
		<button class="hero__pause" type="button" aria-label="Zatrzymaj przewijanie" aria-pressed="false" data-pause data-l-pause="Zatrzymaj przewijanie" data-l-play="Wznów przewijanie"><svg class="i-pause" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="7" y="6" width="3" height="12"/><rect x="14" y="6" width="3" height="12"/></svg><svg class="i-play" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z"/></svg></button>
	</div>
</section>

<nav class="wrap sets sets--brands" aria-label="Marki">
	<?php foreach ( $gc_brands as $b ) : ?>
		<a href="<?php echo esc_url( $b['url'] ); ?>" aria-label="<?php echo esc_attr( $b['name'] ); ?>">
			<?php if ( $b['logo'] ) : ?>
				<img src="<?php echo esc_url( $b['logo'] ); ?>" width="360" height="108" alt="" loading="lazy" decoding="async">
			<?php else : ?>
				<strong><?php echo esc_html( $b['name'] ); ?></strong>
			<?php endif; ?>
		</a>
	<?php endforeach; ?>
</nav>


<?php if ( $gc_uses ) : ?>
<div class="wrap uses-wrap">
	<div class="rail uses-rail" data-rail>
		<button class="rail__btn rail__btn--prev" type="button" aria-label="Poprzednie kategorie" disabled><?php echo gc_icon( 'prev' ); // phpcs:ignore ?></button>
		<nav class="rail__track uses" aria-label="Wybierz według sportu">
			<?php foreach ( $gc_uses as $i => $u ) : ?>
				<a class="use" href="<?php echo esc_url( $u['url'] ); ?>"><img src="<?php echo esc_url( $gc_img . 'uz/' . $u['img'] . '-320.webp?v=2' ); ?>" srcset="<?php echo esc_url( $gc_img . 'uz/' . $u['img'] . '-320.webp?v=2' ); ?> 320w, <?php echo esc_url( $gc_img . 'uz/' . $u['img'] . '-640.webp?v=2' ); ?> 640w" sizes="(max-width: 760px) 50vw, 24vw" width="320" height="400" alt="" loading="<?php echo $i < 5 ? 'eager' : 'lazy'; ?>" decoding="async"><span class="use__label"><?php echo esc_html( $u['label'] ); ?></span></a>
			<?php endforeach; ?>
		</nav>
		<button class="rail__btn rail__btn--next" type="button" aria-label="Następne kategorie"><?php echo gc_icon( 'next' ); // phpcs:ignore ?></button>
	</div>
</div>
<?php endif; ?>

<?php if ( $gc_spartan ) : ?>
<section class="section" aria-labelledby="new-h">
	<div class="wrap">
		<div class="section__head"><h2 id="new-h">Nowości</h2><a class="link-u" href="<?php echo esc_url( gc_cat_url( 'zestawy-kompresyjne-meskie' ) ); ?>">Zobacz wszystko</a></div>
		<?php $gc_rail( $gc_spartan, 'Nowości' ); ?>
	</div>
</section>
<?php endif; ?>

<?php if ( $gc_best_url ) : ?>
<section class="section" aria-labelledby="best-h">
	<div class="wrap">
		<div class="section__head"><h2 id="best-h">Bestsellery</h2><a class="link-u" href="<?php echo esc_url( $gc_best_url ); ?>">Zobacz wszystko</a></div>
		<?php $gc_rail( array( 'category' => array( 'zestawy-kompresyjne-meskie-2w1' ) ), 'Bestsellery' ); ?>
	</div>
</section>
<?php endif; ?>

<section class="section m-hide" aria-labelledby="sets-h">
	<div class="wrap">
		<div class="section__head"><h2 id="sets-h">Zestawy kompresyjne</h2><a class="link-u" href="<?php echo esc_url( gc_cat_url( 'zestawy-kompresyjne-meskie' ) ); ?>">Zobacz wszystko</a></div>
		<?php $gc_rail( array( 'category' => array( 'zestawy-kompresyjne-meskie' ) ), 'Zestawy kompresyjne' ); ?>
	</div>
</section>

<section class="section section--chalk" id="rozmiar" aria-labelledby="size-h">
	<div class="wrap">
		<div class="fit__copy" style="max-width:52rem">
			<p class="eyebrow">Dobór rozmiaru</p>
			<h2 id="size-h">Kompresja działa, gdy rozmiar się zgadza</h2>
			<p>Za luźna odzież nie wspiera mięśni, za ciasna ogranicza ruch. Sprawdź tabelę rozmiarów i dobierz rozmiar po wzroście i wadze.</p>
			<div class="fit__cta">
				<?php if ( gc_page_url( 'tabela-rozmiarow' ) ) : ?><a class="btn" href="<?php echo esc_url( gc_page_url( 'tabela-rozmiarow' ) ); ?>">Tabela rozmiarów</a><?php endif; ?>
				<a class="btn btn--ghost" href="https://wa.me/<?php echo esc_attr( preg_replace( '/\D/', '', gc_company()['phone'] ) ); ?>" rel="noopener">Zapytaj na WhatsApp</a>
			</div>
		</div>
	</div>
</section>

<section class="section about" aria-labelledby="about-h">
	<div class="wrap about__in">
		<h1 id="about-h">Odzież kompresyjna na&nbsp;każdy trening</h1>
		<p>Zestawy od 2 do 7 elementów, rashguardy, legginsy i bluzy. Termoaktywny, szybkoschnący materiał i krój, który trzyma mięśnie tam, gdzie trzeba.</p>
		<p class="m-hide">Każdy zestaw to komplet elementów, które nosisz razem lub osobno. Więcej elementów to więcej konfiguracji na chłodne i ciepłe dni.</p>
		<h2 class="about__h m-hide">Jak to działa</h2>
		<ul class="about__list m-hide">
			<li><strong>Termoaktywność</strong>: odprowadzanie potu, sucha skóra i komfort podczas wysiłku</li>
			<li><strong>Kompresja</strong>: wsparcie i stabilizacja mięśni w trakcie treningu</li>
			<li><strong>Elastyczność</strong>: dopasowanie do sylwetki i pełna swoboda ruchu</li>
			<li><strong>Zestaw</strong>: jeden komplet na różne warunki i dyscypliny</li>
		</ul>
	</div>
</section>
</div>
<?php
get_footer();
