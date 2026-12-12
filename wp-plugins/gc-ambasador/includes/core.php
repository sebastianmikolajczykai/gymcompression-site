<?php
/**
 * Rdzeń: ustawienia, rola, przypisanie zamówień do ambasadora, liczenie prowizji.
 */
defined( 'ABSPATH' ) || exit;

class GC_Amb {

	const ROLE        = 'gc_ambasador';
	const OPT         = 'gc_amb_settings';
	const M_USER      = '_gc_amb_user';      // meta zamówienia: ID ambasadora
	const M_CODE      = '_gc_amb_code';      // meta zamówienia: użyty kod
	const M_RATE      = '_gc_amb_rate';      // meta zamówienia: stawka % w chwili zamówienia
	const C_USER      = '_gc_amb_user';      // meta kuponu: ID ambasadora
	const C_RATE      = '_gc_amb_rate';      // meta kuponu: własna stawka % (puste = domyślna)
	const U_PAYOUTS   = '_gc_amb_payouts';   // meta użytkownika: lista wypłat

	public static function init() {
		add_action( 'init', array( __CLASS__, 'maybe_flush' ), 99 );

		// Przypisanie zamówienia do ambasadora: kasa klasyczna, kasa na blokach, zmiana statusu, zamówienie z panelu.
		add_action( 'woocommerce_checkout_order_processed', array( __CLASS__, 'tag_order' ), 20, 1 );
		add_action( 'woocommerce_store_api_checkout_order_processed', array( __CLASS__, 'tag_order' ), 20, 1 );
		add_action( 'woocommerce_order_status_changed', array( __CLASS__, 'tag_order' ), 5, 1 );
		add_action( 'woocommerce_order_applied_coupon', array( __CLASS__, 'tag_order_after_coupon' ), 20, 2 );
		add_action( 'woocommerce_order_removed_coupon', array( __CLASS__, 'retag_after_remove' ), 20, 2 );

		// Ambasador nie wchodzi do wp-admin i nie widzi paska administracyjnego.
		add_action( 'admin_init', array( __CLASS__, 'block_admin' ), 1 );
		add_action( 'admin_page_access_denied', array( __CLASS__, 'block_admin' ), 1 );
		add_action( 'init', array( __CLASS__, 'block_admin_early' ), 1 );
		add_filter( 'show_admin_bar', array( __CLASS__, 'hide_admin_bar' ), 99 );
	}

	/* ---------- Ustawienia ---------- */

	public static function defaults() {
		return array(
			'rate'          => 15,            // % prowizji
			'tax'           => 'gross',       // gross = z VAT, net = bez VAT
			'shipping'      => 'no',          // czy dostawa wchodzi do podstawy
			'refunds'       => 'yes',         // zwroty zmniejszają podstawę
			'counted'       => array( 'completed' ),                 // statusy, przy których prowizja jest naliczona
			'pending'       => array( 'processing', 'on-hold' ),     // statusy pokazywane jako „w realizacji”
			'show_name'     => 'no',          // czy ambasador widzi imię klienta
			'show_number'   => 'yes',         // czy widzi numer zamówienia
		);
	}

	public static function opt( $key = null ) {
		$o = wp_parse_args( (array) get_option( self::OPT, array() ), self::defaults() );
		return null === $key ? $o : ( $o[ $key ] ?? null );
	}

	public static function maybe_flush() {
		if ( get_option( 'gc_amb_flush' ) ) {
			delete_option( 'gc_amb_flush' );
			flush_rewrite_rules();
		}
	}

	/* ---------- Rola ---------- */

	public static function add_role() {
		if ( ! get_role( self::ROLE ) ) {
			add_role( self::ROLE, 'Ambasador', array( 'read' => true ) );
		}
	}

	public static function is_ambassador( $user_id = 0 ) {
		$user = $user_id ? get_userdata( $user_id ) : wp_get_current_user();
		return $user && $user->exists() && in_array( self::ROLE, (array) $user->roles, true );
	}

	public static function block_admin() {
		if ( wp_doing_ajax() || ! self::is_ambassador() || current_user_can( 'edit_posts' ) ) {
			return;
		}
		wp_safe_redirect( self::panel_url() );
		exit;
	}

	/** Każda strona wp-admin (także te, które WordPress blokuje przed admin_init) wraca do panelu. */
	public static function block_admin_early() {
		if ( is_admin() && ! wp_doing_ajax() && ! wp_doing_cron() ) {
			self::block_admin();
		}
	}

	public static function hide_admin_bar( $show ) {
		return ( self::is_ambassador() && ! current_user_can( 'edit_posts' ) ) ? false : $show;
	}

	public static function panel_url() {
		return function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'moja-sprzedaz' ) : home_url( '/' );
	}

	/* ---------- Kupony ---------- */

	/** Ambasador przypisany do kodu (0 gdy brak lub użytkownik nie jest ambasadorem). */
	public static function coupon_owner( $code ) {
		$id = wc_get_coupon_id_by_code( $code );
		if ( ! $id ) {
			return 0;
		}
		$uid = (int) get_post_meta( $id, self::C_USER, true );
		return ( $uid && self::is_ambassador( $uid ) ) ? $uid : 0;
	}

	public static function coupon_rate( $code ) {
		$id   = wc_get_coupon_id_by_code( $code );
		$rate = $id ? get_post_meta( $id, self::C_RATE, true ) : '';
		return ( '' !== $rate && null !== $rate ) ? (float) $rate : (float) self::opt( 'rate' );
	}

	/** Kody przypisane do ambasadora. */
	public static function codes_of( $user_id ) {
		$ids = get_posts( array(
			'post_type'      => 'shop_coupon',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => 50,
			'fields'         => 'ids',
			'meta_key'       => self::C_USER, // phpcs:ignore
			'meta_value'     => (int) $user_id, // phpcs:ignore
		) );
		$out = array();
		foreach ( $ids as $id ) {
			$c     = new WC_Coupon( $id );
			$out[] = array(
				'code'   => $c->get_code(),
				'type'   => $c->get_discount_type(),
				'amount' => (float) $c->get_amount(),
				'rate'   => self::coupon_rate( $c->get_code() ),
				'active' => 'publish' === get_post_status( $id ),
			);
		}
		return $out;
	}

	/* ---------- Przypisanie zamówień ---------- */

	/** Kod dodany do zamówienia w panelu: hook działa przed zapisem pozycji kuponu, więc bierzemy kupon z argumentu. */
	public static function tag_order_after_coupon( $coupon, $order ) {
		if ( ! ( $order instanceof WC_Order ) || ! ( $coupon instanceof WC_Coupon ) || $order->get_meta( self::M_USER ) ) {
			return;
		}
		$uid = self::coupon_owner( $coupon->get_code() );
		if ( ! $uid ) {
			return;
		}
		$order->update_meta_data( self::M_USER, $uid );
		$order->update_meta_data( self::M_CODE, wc_format_coupon_code( $coupon->get_code() ) );
		$order->update_meta_data( self::M_RATE, self::coupon_rate( $coupon->get_code() ) );
		// WooCommerce zapisuje zamówienie zaraz po tym hooku.
	}

	/** Kod usunięty z zamówienia: przypisanie liczone od nowa z pozostałych kodów. */
	public static function retag_after_remove( $coupon, $order ) {
		if ( $order instanceof WC_Order ) {
			self::tag_order( $order, true );
		}
	}

	/**
	 * Zapisuje w zamówieniu ambasadora, kod i stawkę. Stawka zostaje z chwili zamówienia,
	 * więc późniejsza zmiana procentu nie zmienia historii.
	 */
	public static function tag_order( $order, $force = false ) {
		$order = $order instanceof WC_Order ? $order : wc_get_order( $order );
		if ( ! $order || 'shop_order' !== $order->get_type() ) {
			return;
		}
		if ( ! $force && $order->get_meta( self::M_USER ) ) {
			return;
		}
		$found = null;
		foreach ( $order->get_coupon_codes() as $code ) {
			$uid = self::coupon_owner( $code );
			if ( $uid ) {
				$found = array( $uid, wc_format_coupon_code( $code ), self::coupon_rate( $code ) );
				break;
			}
		}
		if ( $found && $found[1] === $order->get_meta( self::M_CODE ) && (int) $found[0] === (int) $order->get_meta( self::M_USER ) ) {
			return; // bez zmian, stawka z chwili zamówienia zostaje
		}
		if ( $found ) {
			$order->update_meta_data( self::M_USER, $found[0] );
			$order->update_meta_data( self::M_CODE, $found[1] );
			$order->update_meta_data( self::M_RATE, $found[2] );
		} elseif ( $force && $order->get_meta( self::M_USER ) ) {
			$order->delete_meta_data( self::M_USER );
			$order->delete_meta_data( self::M_CODE );
			$order->delete_meta_data( self::M_RATE );
		} else {
			return;
		}
		if ( $order->get_id() ) {
			$order->save_meta_data();
		}
	}

	/* ---------- Liczenie ---------- */

	/** Podstawa prowizji: produkty po rabacie, opcjonalnie z VAT, z dostawą, minus zwroty. */
	public static function base( WC_Order $order ) {
		$o     = self::opt();
		$gross = 'gross' === $o['tax'];
		$sum   = 0.0;
		foreach ( $order->get_items( 'line_item' ) as $id => $item ) {
			$line = (float) $item->get_total() + ( $gross ? (float) $item->get_total_tax() : 0 );
			if ( 'yes' === $o['refunds'] ) {
				$line -= (float) $order->get_total_refunded_for_item( $id );
				if ( $gross ) {
					foreach ( array_keys( (array) $item->get_taxes()['total'] ) as $rate_id ) {
						$line -= (float) $order->get_tax_refunded_for_item( $id, $rate_id );
					}
				}
			}
			$sum += max( 0, $line );
		}
		if ( 'yes' === $o['shipping'] ) {
			$ship = (float) $order->get_shipping_total() + ( $gross ? (float) $order->get_shipping_tax() : 0 );
			if ( 'yes' === $o['refunds'] ) {
				foreach ( $order->get_items( 'shipping' ) as $sid => $s ) {
					$ship -= (float) $order->get_total_refunded_for_item( $sid, 'shipping' );
				}
			}
			$sum += max( 0, $ship );
		}
		if ( 'yes' === $o['refunds'] && $order->has_status( 'refunded' ) ) {
			$sum = 0.0;
		}
		return round( $sum, 2 );
	}

	/** Stan prowizji z zamówienia: counted (naliczona), pending (w realizacji), void (nie należy się). */
	public static function state( WC_Order $order ) {
		$st = $order->get_status();
		if ( in_array( $st, (array) self::opt( 'counted' ), true ) ) {
			return 'counted';
		}
		if ( in_array( $st, (array) self::opt( 'pending' ), true ) ) {
			return 'pending';
		}
		return 'void';
	}

	/**
	 * Wiersze sprzedaży ambasadora. Zwraca wyłącznie dane potrzebne w panelu,
	 * bez adresów, maili, telefonów i nazwisk klientów.
	 */
	public static function rows( $user_id, $args = array() ) {
		$user_id = (int) $user_id;
		if ( ! $user_id ) {
			return array();
		}
		$q = array(
			'limit'      => -1,
			'type'       => 'shop_order',
			'status'     => array_keys( wc_get_order_statuses() ),
			'orderby'    => 'date',
			'order'      => 'DESC',
			'meta_query' => array( // phpcs:ignore
				array( 'key' => self::M_USER, 'value' => $user_id, 'compare' => '=' ),
			),
		);
		$orders    = wc_get_orders( array_merge( $q, $args ) );
		$show_name = 'yes' === self::opt( 'show_name' );
		$rows      = array();
		foreach ( $orders as $order ) {
			if ( (int) $order->get_meta( self::M_USER ) !== $user_id ) {
				continue; // podwójne zabezpieczenie
			}
			$rate  = (float) $order->get_meta( self::M_RATE );
			$base  = self::base( $order );
			$state = self::state( $order );
			$date  = $order->get_date_created();
			$rows[] = array(
				'date'       => $date ? $date->date_i18n( 'Y-m-d' ) : '',
				'month'      => $date ? $date->date_i18n( 'Y-m' ) : '',
				'number'     => $order->get_order_number(),
				'status'     => $order->get_status(),
				'status_txt' => wc_get_order_status_name( $order->get_status() ),
				'state'      => $state,
				'code'       => (string) $order->get_meta( self::M_CODE ),
				'base'       => $base,
				'rate'       => $rate,
				'commission' => 'void' === $state ? 0.0 : round( $base * $rate / 100, 2 ),
				'name'       => $show_name ? $order->get_billing_first_name() : '',
			);
		}
		return $rows;
	}

	public static function payouts( $user_id ) {
		$p = get_user_meta( (int) $user_id, self::U_PAYOUTS, true );
		return is_array( $p ) ? $p : array();
	}

	/** Podsumowanie: naliczona, w realizacji, wypłacona, do wypłaty, liczba zamówień, miesiące. */
	public static function summary( $rows, $user_id ) {
		$s = array( 'counted' => 0.0, 'pending' => 0.0, 'paid' => 0.0, 'orders' => 0, 'sales' => 0.0, 'months' => array() );
		foreach ( $rows as $r ) {
			if ( 'void' === $r['state'] ) {
				continue;
			}
			$s['orders']++;
			$s['sales']        += $r['base'];
			$s[ $r['state'] ]  += $r['commission'];
			$m = $r['month'];
			if ( ! isset( $s['months'][ $m ] ) ) {
				$s['months'][ $m ] = array( 'orders' => 0, 'sales' => 0.0, 'counted' => 0.0, 'pending' => 0.0 );
			}
			$s['months'][ $m ]['orders']++;
			$s['months'][ $m ]['sales']       += $r['base'];
			$s['months'][ $m ][ $r['state'] ] += $r['commission'];
		}
		foreach ( self::payouts( $user_id ) as $p ) {
			$s['paid'] += (float) $p['amount'];
		}
		$s['to_pay'] = round( $s['counted'] - $s['paid'], 2 );
		krsort( $s['months'] );
		return $s;
	}

	public static function money( $v ) {
		return wc_price( $v, array( 'currency' => get_woocommerce_currency() ) );
	}
}
GC_Amb::init();
