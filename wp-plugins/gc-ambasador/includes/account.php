<?php
/**
 * Panel „Moja sprzedaż” w Moim koncie. Widoczny tylko dla roli Ambasador.
 */
defined( 'ABSPATH' ) || exit;

class GC_Amb_Account {

	const EP = 'moja-sprzedaz';

	public static function init() {
		add_filter( 'woocommerce_get_query_vars', array( __CLASS__, 'query_vars' ) );
		add_filter( 'woocommerce_account_menu_items', array( __CLASS__, 'menu' ), 20 );
		add_action( 'woocommerce_account_' . self::EP . '_endpoint', array( __CLASS__, 'render' ) );
		add_filter( 'woocommerce_endpoint_' . self::EP . '_title', array( __CLASS__, 'title' ) );
		add_action( 'template_redirect', array( __CLASS__, 'guard' ) );
		add_filter( 'woocommerce_login_redirect', array( __CLASS__, 'login_redirect' ), 20, 2 );
	}

	public static function query_vars( $vars ) {
		$vars[ self::EP ] = self::EP;
		return $vars;
	}

	public static function title() {
		return 'Moja sprzedaż';
	}

	public static function menu( $items ) {
		if ( ! GC_Amb::is_ambassador() ) {
			unset( $items[ self::EP ] );
			return $items;
		}
		// Panel na początku listy, zaraz po Kokpicie.
		$new = array();
		foreach ( $items as $k => $v ) {
			$new[ $k ] = $v;
			if ( 'dashboard' === $k ) {
				$new[ self::EP ] = 'Moja sprzedaż';
			}
		}
		if ( ! isset( $new[ self::EP ] ) ) {
			$new = array( self::EP => 'Moja sprzedaż' ) + $new;
		}
		return $new;
	}

	/** Kto nie jest ambasadorem, nie zobaczy panelu: niezalogowany idzie do logowania, reszta do Mojego konta. */
	public static function guard() {
		global $wp;
		if ( ! function_exists( 'is_account_page' ) || ! is_account_page() || ! isset( $wp->query_vars[ self::EP ] ) ) {
			return;
		}
		if ( ! is_user_logged_in() ) {
			return; // WooCommerce sam pokaże formularz logowania
		}
		if ( ! GC_Amb::is_ambassador() ) {
			wp_safe_redirect( wc_get_page_permalink( 'myaccount' ) );
			exit;
		}
		nocache_headers();
	}

	public static function login_redirect( $redirect, $user ) {
		if ( $user instanceof WP_User && in_array( GC_Amb::ROLE, (array) $user->roles, true ) ) {
			return wc_get_account_endpoint_url( self::EP );
		}
		return $redirect;
	}

	private static function month_name( $ym ) {
		$names = array( '01' => 'styczeń', '02' => 'luty', '03' => 'marzec', '04' => 'kwiecień', '05' => 'maj', '06' => 'czerwiec', '07' => 'lipiec', '08' => 'sierpień', '09' => 'wrzesień', '10' => 'październik', '11' => 'listopad', '12' => 'grudzień' );
		$p     = explode( '-', $ym );
		return isset( $p[1], $names[ $p[1] ] ) ? $names[ $p[1] ] . ' ' . $p[0] : $ym;
	}

	public static function render() {
		$uid = get_current_user_id();
		if ( ! $uid || ! GC_Amb::is_ambassador( $uid ) ) {
			echo '<p>Ta strona jest dostępna tylko dla ambasadorów.</p>';
			return;
		}
		$o       = GC_Amb::opt();
		$codes   = GC_Amb::codes_of( $uid );
		$rows    = GC_Amb::rows( $uid );
		$sum     = GC_Amb::summary( $rows, $uid );
		$payouts = GC_Amb::payouts( $uid );
		$m       = 'GC_Amb::money';
		$this_m  = wp_date( 'Y-m' );
		$cur     = $sum['months'][ $this_m ] ?? array( 'orders' => 0, 'sales' => 0, 'counted' => 0, 'pending' => 0 );
		$base_t  = 'produkty po rabacie, ' . ( 'gross' === $o['tax'] ? 'z VAT' : 'bez VAT' ) . ( 'yes' === $o['shipping'] ? ', z dostawą' : ', bez dostawy' ) . ( 'yes' === $o['refunds'] ? ', po odjęciu zwrotów' : '' );
		$cnt_t   = implode( ', ', array_map( 'wc_get_order_status_name', (array) $o['counted'] ) );
		?>
		<div class="gc-amb">
			<style>
				.gc-amb{--gc-b:#e5e5e5;font-size:15px}
				.gc-amb h3{margin:1.6em 0 .6em;font-size:1.05em;text-transform:uppercase;letter-spacing:.03em}
				.gc-amb-codes{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 1em}
				.gc-amb-code{border:2px dashed #111;padding:8px 14px;font-weight:700;font-size:1.1em;letter-spacing:.05em}
				.gc-amb-code small{display:block;font-weight:400;font-size:.75em;letter-spacing:0}
				.gc-amb-cards{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}
				@media(min-width:768px){.gc-amb-cards{grid-template-columns:repeat(4,1fr)}}
				.gc-amb-card{border:1px solid var(--gc-b);padding:12px}
				.gc-amb-card span{display:block;font-size:.8em;color:#555}
				.gc-amb-card strong{display:block;font-size:1.25em;white-space:nowrap}.gc-amb-card strong *{display:inline!important;white-space:nowrap}.gc-amb-table .amount{white-space:nowrap}
				.gc-amb-card.is-main{background:#111;color:#fff;border-color:#111}
				.gc-amb-card.is-main span{color:#ddd}
				.gc-amb-table{width:100%;border-collapse:collapse;font-size:.92em}
				.gc-amb-table th,.gc-amb-table td{border-bottom:1px solid var(--gc-b);padding:8px 6px;text-align:left;vertical-align:top}
				.gc-amb-table td.n,.gc-amb-table th.n{text-align:right;white-space:nowrap}
				.gc-amb-st{display:inline-block;font-size:.8em;padding:2px 8px;border-radius:10px;background:#f0f0f0}
				.gc-amb-st.counted{background:#e3f5e8;color:#1b6b33}.gc-amb-st.pending{background:#fff4d6;color:#7a5a00}.gc-amb-st.void{background:#f6e3e3;color:#8a1f1f}
				.gc-amb-note{font-size:.85em;color:#555}
				@media(max-width:600px){.gc-amb-table.resp thead{display:none}.gc-amb-table.resp tr{display:block;border-bottom:1px solid var(--gc-b);padding:6px 0}.gc-amb-table.resp td{display:flex;justify-content:space-between;border:0;padding:3px 0}.gc-amb-table.resp td:before{content:attr(data-l);color:#555;margin-right:12px}.gc-amb-table.resp td.n{text-align:right}}
			</style>

			<?php if ( $codes ) : ?>
				<p>Twój kod rabatowy:</p>
				<div class="gc-amb-codes">
					<?php foreach ( $codes as $c ) : ?>
						<div class="gc-amb-code"><?php echo esc_html( strtoupper( $c['code'] ) ); ?>
							<small><?php
							echo esc_html( 'percent' === $c['type'] ? 'rabat ' . wc_format_localized_decimal( $c['amount'] ) . '%' : 'rabat ' . wp_strip_all_tags( wc_price( $c['amount'] ) ) );
							echo esc_html( ', Twoja prowizja ' . wc_format_localized_decimal( $c['rate'] ) . '%' );
							echo $c['active'] ? '' : esc_html( ', kod nieaktywny' );
							?></small>
						</div>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<p>Nie masz jeszcze przypisanego kodu rabatowego. Skontaktuj się ze sklepem.</p>
			<?php endif; ?>

			<div class="gc-amb-cards">
				<div class="gc-amb-card is-main"><span>Do wypłaty</span><strong><?php echo wp_kses_post( $m( max( 0, $sum['to_pay'] ) ) ); ?></strong></div>
				<div class="gc-amb-card"><span>Ten miesiąc, prowizja</span><strong><?php echo wp_kses_post( $m( $cur['counted'] + $cur['pending'] ) ); ?></strong></div>
				<div class="gc-amb-card"><span>W realizacji</span><strong><?php echo wp_kses_post( $m( $sum['pending'] ) ); ?></strong></div>
				<div class="gc-amb-card"><span>Wypłacono łącznie</span><strong><?php echo wp_kses_post( $m( $sum['paid'] ) ); ?></strong></div>
			</div>
			<p class="gc-amb-note">Prowizja jest naliczana od kwoty: <?php echo esc_html( $base_t ); ?>. Wchodzi do wypłaty, gdy zamówienie ma status: <?php echo esc_html( $cnt_t ); ?>. Zamówienia w realizacji czekają na wysyłkę i odbiór.</p>

			<h3>Podsumowanie miesięcy</h3>
			<?php if ( $sum['months'] ) : ?>
				<table class="gc-amb-table resp">
					<thead><tr><th>Miesiąc</th><th class="n">Zamówienia</th><th class="n">Sprzedaż</th><th class="n">Prowizja naliczona</th><th class="n">W realizacji</th></tr></thead>
					<tbody>
					<?php foreach ( $sum['months'] as $ym => $mm ) : ?>
						<tr>
							<td data-l="Miesiąc"><?php echo esc_html( self::month_name( $ym ) ); ?></td>
							<td class="n" data-l="Zamówienia"><?php echo (int) $mm['orders']; ?></td>
							<td class="n" data-l="Sprzedaż"><?php echo wp_kses_post( $m( $mm['sales'] ) ); ?></td>
							<td class="n" data-l="Prowizja naliczona"><?php echo wp_kses_post( $m( $mm['counted'] ) ); ?></td>
							<td class="n" data-l="W realizacji"><?php echo wp_kses_post( $m( $mm['pending'] ) ); ?></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php else : ?>
				<p>Nie ma jeszcze zamówień z Twoim kodem.</p>
			<?php endif; ?>

			<?php if ( $rows ) : ?>
				<h3>Zamówienia z Twoim kodem</h3>
				<table class="gc-amb-table resp">
					<thead><tr>
						<th>Data</th>
						<?php if ( 'yes' === $o['show_number'] ) : ?><th>Numer</th><?php endif; ?>
						<?php if ( 'yes' === $o['show_name'] ) : ?><th>Klient</th><?php endif; ?>
						<th>Status</th><th class="n">Kwota</th><th class="n">Prowizja</th>
					</tr></thead>
					<tbody>
					<?php foreach ( $rows as $r ) : ?>
						<tr>
							<td data-l="Data"><?php echo esc_html( $r['date'] ); ?></td>
							<?php if ( 'yes' === $o['show_number'] ) : ?><td data-l="Numer">#<?php echo esc_html( $r['number'] ); ?></td><?php endif; ?>
							<?php if ( 'yes' === $o['show_name'] ) : ?><td data-l="Klient"><?php echo esc_html( $r['name'] ); ?></td><?php endif; ?>
							<td data-l="Status"><span class="gc-amb-st <?php echo esc_attr( $r['state'] ); ?>"><?php echo esc_html( $r['status_txt'] ); ?></span></td>
							<td class="n" data-l="Kwota"><?php echo wp_kses_post( $m( $r['base'] ) ); ?></td>
							<td class="n" data-l="Prowizja"><span><?php echo wp_kses_post( $m( $r['commission'] ) ); ?> <small>(<?php echo esc_html( wc_format_localized_decimal( $r['rate'] ) ); ?>%)</small></span></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>

			<?php if ( $payouts ) : ?>
				<h3>Wypłaty</h3>
				<table class="gc-amb-table resp">
					<thead><tr><th>Data</th><th>Opis</th><th class="n">Kwota</th></tr></thead>
					<tbody>
					<?php foreach ( array_reverse( $payouts ) as $p ) : ?>
						<tr>
							<td data-l="Data"><?php echo esc_html( $p['date'] ); ?></td>
							<td data-l="Opis"><?php echo esc_html( $p['note'] ); ?></td>
							<td class="n" data-l="Kwota"><?php echo wp_kses_post( $m( $p['amount'] ) ); ?></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
		<?php
	}
}
GC_Amb_Account::init();
