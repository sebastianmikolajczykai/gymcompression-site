<?php
/**
 * Nagłówek nowej strony: pasek informacyjny, logo, wyszukiwarka, konto, koszyk, menu z panelem kategorii,
 * na telefonie szuflada z zakładkami. Struktura wrapperów jak w Astrze, żeby szablony WooCommerce działały bez zmian.
 */
defined( 'ABSPATH' ) || exit;
$gc_nav  = gc_nav();
$gc_help = gc_help_links();
$gc_acc  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$gc_cart = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
$gc_ship = gc_page_url( 'wysylka-i-dostawa' );
// Próg darmowej dostawy z WooCommerce > Ustawienia > Wysyłka (domyślnie 250 zł od 19.12.2026), widoczny w górnym pasku jak na sport2000.pl.
$gc_free = function_exists( 'gc_free_shipping_min' ) && function_exists( 'wc_format_localized_price' ) ? gc_free_shipping_min() : 0;
?><!DOCTYPE html>
<?php astra_html_before(); ?>
<html <?php language_attributes(); ?>>
<head>
<?php astra_head_top(); ?>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
<?php astra_head_bottom(); ?>
</head>
<body <?php body_class(); ?>>
<?php astra_body_top(); ?>
<?php wp_body_open(); ?>
<a class="sr-only skip-link" href="#content">Przejdź do treści</a>
<div id="page" class="hfeed site">
<div class="topbar" role="note">
	<div class="wrap topbar__in">
		<p class="topbar__msg"><a href="<?php echo esc_url( $gc_ship ?: $gc_cart ); ?>"><strong><?php echo $gc_free > 0 ? 'Darmowa dostawa od ' . esc_html( wc_format_localized_price( $gc_free ) ) . ' zł' : 'Darmowa dostawa do Paczkomatu InPost i punktu DPD'; ?></strong></a></p>
		<nav class="topbar__links" aria-label="Pomoc">
			<?php foreach ( $gc_help as $h ) : ?><a href="<?php echo esc_url( $h[1] ); ?>"><?php echo esc_html( $h[0] ); ?></a><?php endforeach; ?>
			<a class="mono" href="tel:<?php echo esc_attr( gc_tel() ); ?>"><?php echo esc_html( str_replace( '+48 ', '', gc_company()['phone'] ) ); ?></a>
		</nav>
	</div>
</div>
<header class="hdr">
	<div class="wrap hdr__in">
		<button class="icon-btn menu-btn" type="button" aria-label="Menu" aria-expanded="false" data-menu-open><?php echo gc_icon( 'menu' ); // phpcs:ignore ?></button>
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Gym Compression, strona główna"><img src="<?php echo esc_url( GC_URI . '/assets/img/logo-black-white-bg.png' ); ?>" width="360" height="108" alt=""></a>
		<?php gc_search_form( 'q-top', 'top' ); ?>
		<div class="tools">
			<a class="icon-btn acc-btn" href="<?php echo esc_url( $gc_acc ); ?>" aria-label="Moje konto" title="Moje konto"><?php echo gc_icon( 'user' ); // phpcs:ignore ?><span class="acc-btn__label"><?php echo is_user_logged_in() ? 'Moje konto' : 'Konto'; ?></span></a>
			<?php if ( function_exists( 'gc_fav_page_url' ) ) : ?><a class="icon-btn fav-btn" href="<?php echo esc_url( gc_fav_page_url() ); ?>" aria-label="Ulubione" title="Ulubione"><?php echo gc_icon( 'heart' ); // phpcs:ignore ?><span class="fav-count" data-fav-count></span></a><?php endif; ?>
			<a class="icon-btn cart-btn" href="<?php echo esc_url( $gc_cart ); ?>" aria-label="Koszyk" title="Koszyk"><?php echo gc_icon( 'cart' ); // phpcs:ignore ?><?php echo function_exists( 'gc_cart_count_html' ) ? gc_cart_count_html() . gc_cart_sum_html() : ''; // phpcs:ignore ?></a>
		</div>
	</div>
</header>
<nav class="nav" aria-label="Główne kategorie">
	<ul class="wrap nav__list">
		<?php foreach ( $gc_nav as $n ) : ?>
			<li class="nav__item">
				<a class="top<?php echo ! empty( $n['hot'] ) ? ' is-hot' : ''; ?>" href="<?php echo esc_url( $n['url'] ); ?>"><?php echo esc_html( $n['label'] ); ?></a>
				<?php if ( ! empty( $n['cols'] ) ) : ?>
					<div class="mega"><div class="wrap mega__in">
						<?php foreach ( $n['cols'] as $col ) : ?>
							<div class="mega__col"><p class="mega__title"><?php echo esc_html( $col['title'] ); ?></p>
								<ul><?php foreach ( $col['links'] as $l ) : ?><li><a href="<?php echo esc_url( $l['url'] ); ?>"><?php echo esc_html( $l['label'] ); ?></a></li><?php endforeach; ?></ul>
							</div>
						<?php endforeach; ?>
						<div class="mega__col mega__col--end">
							<a class="mega__all" href="<?php echo esc_url( $n['url'] ); ?>"><?php echo esc_html( $n['all'] ?? 'Zobacz wszystko' ); ?></a>
							<?php if ( gc_page_url( 'tabela-rozmiarow' ) ) : ?><a class="mega__help" href="<?php echo esc_url( gc_page_url( 'tabela-rozmiarow' ) ); ?>">Tabela rozmiarów</a><?php endif; ?>
						</div>
					</div></div>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
<div class="msearch"><div class="wrap"><?php gc_search_form( 'q-mob', 'mob' ); ?></div></div>
<div class="drawer" data-drawer hidden>
	<div class="drawer__panel" role="dialog" aria-modal="true" aria-label="Menu">
		<div class="dtabs dtabs--2" role="tablist">
			<button type="button" role="tab" id="dt-menu" aria-controls="dp-menu" aria-selected="true" data-tab="menu"><?php echo gc_icon( 'menu' ); // phpcs:ignore ?>Menu</button>
			<button type="button" role="tab" id="dt-help" aria-controls="dp-help" aria-selected="false" tabindex="-1" data-tab="help">Pomoc</button>
			<button class="dtabs__close" type="button" aria-label="Zamknij menu" data-menu-close><?php echo gc_icon( 'close' ); // phpcs:ignore ?></button>
		</div>
		<div class="dpane" role="tabpanel" id="dp-menu" aria-labelledby="dt-menu" data-pane="menu">
			<div data-dmain>
				<?php gc_search_form( 'q-drw', 'drw' ); ?>
				<nav class="dlist" aria-label="Menu mobilne">
					<?php foreach ( $gc_nav as $i => $n ) : ?>
						<?php if ( ! empty( $n['cols'] ) ) : ?>
							<button type="button" class="dlist__row<?php echo ! empty( $n['hot'] ) ? ' is-hot' : ''; ?>" data-dsub-open="<?php echo (int) $i; ?>" aria-expanded="false" aria-controls="dsub-<?php echo (int) $i; ?>"><?php echo esc_html( $n['label'] ); ?><?php echo gc_icon( 'next' ); // phpcs:ignore ?></button>
						<?php else : ?>
							<a class="dlist__row" href="<?php echo esc_url( $n['url'] ); ?>"><?php echo esc_html( $n['label'] ); ?></a>
						<?php endif; ?>
					<?php endforeach; ?>
				</nav>
				<?php if ( function_exists( 'gc_fav_page_url' ) ) : ?><a class="dlist__row dacc dfav" href="<?php echo esc_url( gc_fav_page_url() ); ?>"><span><?php echo gc_icon( 'heart' ); // phpcs:ignore ?>Ulubione</span><span class="fav-count fav-count--row" data-fav-count></span></a><?php endif; ?>
				<a class="dlist__row dacc" href="<?php echo esc_url( $gc_acc ); ?>"><span><?php echo gc_icon( 'user' ); // phpcs:ignore ?><?php echo is_user_logged_in() ? 'Moje konto' : 'Zaloguj się lub załóż konto'; ?></span></a>
			</div>
			<?php foreach ( $gc_nav as $i => $n ) : ?>
				<?php if ( empty( $n['cols'] ) ) { continue; } ?>
				<div class="dsub" id="dsub-<?php echo (int) $i; ?>" data-dsub="<?php echo (int) $i; ?>" hidden>
					<button type="button" class="dsub__back" data-dsub-back><?php echo gc_icon( 'prev' ); // phpcs:ignore ?><?php echo esc_html( $n['label'] ); ?></button>
					<a class="dlist__row dlist__row--all" href="<?php echo esc_url( $n['url'] ); ?>"><?php echo esc_html( $n['all'] ?? 'Zobacz wszystko' ); ?></a>
					<?php foreach ( $n['cols'] as $col ) : ?>
						<?php if ( count( $n['cols'] ) > 1 ) : ?><p class="dsub__title"><?php echo esc_html( $col['title'] ); ?></p><?php endif; ?>
						<?php foreach ( $col['links'] as $l ) : ?><a class="dlist__row" href="<?php echo esc_url( $l['url'] ); ?>"><?php echo esc_html( $l['label'] ); ?></a><?php endforeach; ?>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="dpane" role="tabpanel" id="dp-help" aria-labelledby="dt-help" data-pane="help" hidden>
			<nav class="dlist" aria-label="Pomoc">
				<?php foreach ( $gc_help as $h ) : ?><a class="dlist__row" href="<?php echo esc_url( $h[1] ); ?>"><?php echo esc_html( $h[0] ); ?></a><?php endforeach; ?>
				<?php if ( gc_page_url( 'blog' ) ) : ?><a class="dlist__row" href="<?php echo esc_url( gc_page_url( 'blog' ) ); ?>">Blog</a><?php endif; ?>
				<a class="dlist__row mono" href="tel:<?php echo esc_attr( gc_tel() ); ?>"><?php echo esc_html( gc_company()['phone'] ); ?></a>
			</nav>
		</div>
	</div>
</div>
<?php astra_content_before(); ?>
<div id="content" class="site-content">
	<div class="ast-container">
	<?php astra_content_top(); ?>
