<?php
/**
 * Panel administratora: pole „Ambasador” w kuponie, strona WooCommerce > Ambasadorzy
 * (lista z sumami, dodawanie ambasadora, wypłaty, ustawienia).
 */
defined( 'ABSPATH' ) || exit;

class GC_Amb_Admin {

	const PAGE = 'gc-ambasadorzy';

	public static function init() {
		add_action( 'woocommerce_coupon_options', array( __CLASS__, 'coupon_fields' ), 20, 2 );
		add_action( 'woocommerce_coupon_options_save', array( __CLASS__, 'coupon_save' ), 20, 2 );
		add_action( 'admin_menu', array( __CLASS__, 'menu' ), 60 );
		add_action( 'admin_post_gc_amb_settings', array( __CLASS__, 'save_settings' ) );
		add_action( 'admin_post_gc_amb_add', array( __CLASS__, 'add_ambassador' ) );
		add_action( 'admin_post_gc_amb_payout', array( __CLASS__, 'add_payout' ) );
		add_action( 'admin_post_gc_amb_payout_del', array( __CLASS__, 'del_payout' ) );
	}

	private static function ambassadors() {
		return get_users( array( 'role' => GC_Amb::ROLE, 'orderby' => 'display_name', 'number' => 500 ) );
	}

	/* ---------- Kupon ---------- */

	public static function coupon_fields( $coupon_id, $coupon ) {
		$current = (int) get_post_meta( $coupon_id, GC_Amb::C_USER, true );
		$opts    = array( '' => 'Brak (zwykły kod)' );
		foreach ( self::ambassadors() as $u ) {
			$opts[ $u->ID ] = $u->display_name . ' (' . $u->user_email . ')';
		}
		echo '<div class="options_group">';
		woocommerce_wp_select( array(
			'id'          => 'gc_amb_user',
			'label'       => 'Ambasador',
			'options'     => $opts,
			'value'       => $current ? $current : '',
			'desc_tip'    => true,
			'description' => 'Zamówienia z tym kodem trafią do panelu „Moja sprzedaż” wybranego ambasadora.',
		) );
		woocommerce_wp_text_input( array(
			'id'          => 'gc_amb_rate',
			'label'       => 'Prowizja ambasadora (%)',
			'placeholder' => 'domyślnie ' . wc_format_localized_decimal( GC_Amb::opt( 'rate' ) ),
			'value'       => get_post_meta( $coupon_id, GC_Amb::C_RATE, true ),
			'type'        => 'number',
			'custom_attributes' => array( 'step' => '0.1', 'min' => '0', 'max' => '100' ),
			'desc_tip'    => true,
			'description' => 'Puste pole oznacza stawkę domyślną z WooCommerce > Ambasadorzy.',
		) );
		echo '</div>';
	}

	public static function coupon_save( $coupon_id, $coupon ) {
		// Nonce i uprawnienia sprawdza WooCommerce przed tym hookiem.
		$uid  = isset( $_POST['gc_amb_user'] ) ? absint( $_POST['gc_amb_user'] ) : 0; // phpcs:ignore
		$rate = isset( $_POST['gc_amb_rate'] ) ? trim( wc_clean( wp_unslash( $_POST['gc_amb_rate'] ) ) ) : ''; // phpcs:ignore
		if ( $uid && GC_Amb::is_ambassador( $uid ) ) {
			update_post_meta( $coupon_id, GC_Amb::C_USER, $uid );
		} else {
			delete_post_meta( $coupon_id, GC_Amb::C_USER );
		}
		if ( '' === $rate ) {
			delete_post_meta( $coupon_id, GC_Amb::C_RATE );
		} else {
			update_post_meta( $coupon_id, GC_Amb::C_RATE, min( 100, max( 0, (float) wc_format_decimal( $rate ) ) ) );
		}
	}

	/* ---------- Strona ---------- */

	public static function menu() {
		add_submenu_page( 'woocommerce', 'Ambasadorzy', 'Ambasadorzy', 'manage_woocommerce', self::PAGE, array( __CLASS__, 'page' ) );
	}

	private static function back( $msg ) {
		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGE, 'gc_msg' => rawurlencode( $msg ) ), admin_url( 'admin.php' ) ) );
		exit;
	}

	private static function check( $action ) {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( 'Brak uprawnień.' );
		}
		check_admin_referer( $action );
	}

	public static function page() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return;
		}
		$o    = GC_Amb::opt();
		$msg  = isset( $_GET['gc_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['gc_msg'] ) ) : ''; // phpcs:ignore
		$post = esc_url( admin_url( 'admin-post.php' ) );
		$st   = wc_get_order_statuses();
		?>
		<div class="wrap">
			<h1>Ambasadorzy</h1>
			<?php if ( $msg ) : ?><div class="notice notice-info is-dismissible"><p><?php echo esc_html( $msg ); ?></p></div><?php endif; ?>

			<h2>Lista i rozliczenia</h2>
			<table class="widefat striped">
				<thead><tr><th>Ambasador</th><th>Kody</th><th>Zamówienia</th><th>Sprzedaż</th><th>Naliczona</th><th>W realizacji</th><th>Wypłacono</th><th>Do wypłaty</th><th>Dodaj wypłatę</th></tr></thead>
				<tbody>
				<?php
				$list = self::ambassadors();
				if ( ! $list ) {
					echo '<tr><td colspan="9">Brak ambasadorów. Dodaj pierwszego poniżej.</td></tr>';
				}
				foreach ( $list as $u ) :
					$rows  = GC_Amb::rows( $u->ID );
					$s     = GC_Amb::summary( $rows, $u->ID );
					$codes = wp_list_pluck( GC_Amb::codes_of( $u->ID ), 'code' );
					?>
					<tr>
						<td><a href="<?php echo esc_url( get_edit_user_link( $u->ID ) ); ?>"><?php echo esc_html( $u->display_name ); ?></a><br><small><?php echo esc_html( $u->user_email ); ?></small></td>
						<td><?php echo esc_html( $codes ? strtoupper( implode( ', ', $codes ) ) : 'brak kodu' ); ?></td>
						<td><?php echo (int) $s['orders']; ?></td>
						<td><?php echo wp_kses_post( GC_Amb::money( $s['sales'] ) ); ?></td>
						<td><?php echo wp_kses_post( GC_Amb::money( $s['counted'] ) ); ?></td>
						<td><?php echo wp_kses_post( GC_Amb::money( $s['pending'] ) ); ?></td>
						<td><?php echo wp_kses_post( GC_Amb::money( $s['paid'] ) ); ?>
							<?php foreach ( GC_Amb::payouts( $u->ID ) as $i => $p ) : ?>
								<br><small><?php echo esc_html( $p['date'] . ' ' . wp_strip_all_tags( GC_Amb::money( $p['amount'] ) ) . ( $p['note'] ? ' (' . $p['note'] . ')' : '' ) ); ?>
								<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=gc_amb_payout_del&user=' . $u->ID . '&i=' . $i ), 'gc_amb_payout_del' ) ); ?>" onclick="return confirm('Usunąć tę wypłatę?')">usuń</a></small>
							<?php endforeach; ?>
						</td>
						<td><strong><?php echo wp_kses_post( GC_Amb::money( $s['to_pay'] ) ); ?></strong></td>
						<td>
							<form method="post" action="<?php echo $post; // phpcs:ignore ?>">
								<?php wp_nonce_field( 'gc_amb_payout' ); ?>
								<input type="hidden" name="action" value="gc_amb_payout"><input type="hidden" name="user" value="<?php echo (int) $u->ID; ?>">
								<input type="number" step="0.01" min="0.01" name="amount" placeholder="kwota" style="width:90px" required>
								<input type="date" name="date" value="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>">
								<input type="text" name="note" placeholder="opis, np. przelew" style="width:120px">
								<button class="button">Zapisz</button>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<p class="description">Wypłaty robisz ręcznie przelewem, a tutaj tylko zapisujesz kwotę. Ambasador widzi swoje wypłaty w panelu „Moja sprzedaż”.</p>

			<h2>Dodaj ambasadora</h2>
			<form method="post" action="<?php echo $post; // phpcs:ignore ?>">
				<?php wp_nonce_field( 'gc_amb_add' ); ?>
				<input type="hidden" name="action" value="gc_amb_add">
				<table class="form-table" role="presentation">
					<tr><th><label for="gc_n">Imię i nazwisko</label></th><td><input id="gc_n" name="name" class="regular-text" required></td></tr>
					<tr><th><label for="gc_e">E-mail</label></th><td><input id="gc_e" type="email" name="email" class="regular-text" required><p class="description">Jeśli konto z tym adresem już istnieje, dostanie rolę Ambasador.</p></td></tr>
					<tr><th><label for="gc_c">Kod rabatowy</label></th><td><input id="gc_c" name="code" class="regular-text" placeholder="np. JASKOPKA5" required></td></tr>
					<tr><th><label for="gc_d">Rabat dla klienta (%)</label></th><td><input id="gc_d" type="number" step="0.1" min="0" max="100" name="discount" value="5" required></td></tr>
					<tr><th><label for="gc_r">Prowizja (%)</label></th><td><input id="gc_r" type="number" step="0.1" min="0" max="100" name="rate" placeholder="domyślnie <?php echo esc_attr( wc_format_localized_decimal( $o['rate'] ) ); ?>"></td></tr>
					<tr><th>Łączenie kodów</th><td><label><input type="checkbox" name="individual" value="1" checked> Kod nie łączy się z innymi kodami rabatowymi</label></td></tr>
					<tr><th>Hasło</th><td><label><input type="checkbox" name="notify" value="1"> Wyślij ambasadorowi e-mail z linkiem do ustawienia hasła</label></td></tr>
				</table>
				<?php submit_button( 'Dodaj ambasadora i kod' ); ?>
			</form>

			<h2>Ustawienia prowizji</h2>
			<form method="post" action="<?php echo $post; // phpcs:ignore ?>">
				<?php wp_nonce_field( 'gc_amb_settings' ); ?>
				<input type="hidden" name="action" value="gc_amb_settings">
				<table class="form-table" role="presentation">
					<tr><th><label for="gc_rate">Domyślna prowizja (%)</label></th><td><input id="gc_rate" type="number" step="0.1" min="0" max="100" name="rate" value="<?php echo esc_attr( $o['rate'] ); ?>"><p class="description">Stawka zapisuje się w zamówieniu w chwili zakupu. Zmiana nie zmienia starych zamówień.</p></td></tr>
					<tr><th>Podstawa prowizji</th><td>
						<p>Produkty po rabacie z kodu, a do tego:</p>
						<label><input type="radio" name="tax" value="gross" <?php checked( $o['tax'], 'gross' ); ?>> z VAT (kwota, którą zapłacił klient)</label><br>
						<label><input type="radio" name="tax" value="net" <?php checked( $o['tax'], 'net' ); ?>> bez VAT</label><br><br>
						<label><input type="checkbox" name="shipping" value="yes" <?php checked( $o['shipping'], 'yes' ); ?>> doliczaj koszt dostawy</label><br>
						<label><input type="checkbox" name="refunds" value="yes" <?php checked( $o['refunds'], 'yes' ); ?>> zwroty zmniejszają prowizję</label>
					</td></tr>
					<tr><th>Prowizja naliczona przy statusie</th><td>
						<?php foreach ( $st as $k => $label ) : $k = substr( $k, 3 ); ?>
							<label style="margin-right:12px"><input type="checkbox" name="counted[]" value="<?php echo esc_attr( $k ); ?>" <?php checked( in_array( $k, (array) $o['counted'], true ) ); ?>> <?php echo esc_html( $label ); ?></label>
						<?php endforeach; ?>
					</td></tr>
					<tr><th>Pokazuj jako „w realizacji”</th><td>
						<?php foreach ( $st as $k => $label ) : $k = substr( $k, 3 ); ?>
							<label style="margin-right:12px"><input type="checkbox" name="pending[]" value="<?php echo esc_attr( $k ); ?>" <?php checked( in_array( $k, (array) $o['pending'], true ) ); ?>> <?php echo esc_html( $label ); ?></label>
						<?php endforeach; ?>
						<p class="description">Pozostałe statusy (np. anulowane, nieudane, zwrócone) nie dają prowizji.</p>
					</td></tr>
					<tr><th>Co widzi ambasador</th><td>
						<label><input type="checkbox" name="show_number" value="yes" <?php checked( $o['show_number'], 'yes' ); ?>> numer zamówienia</label><br>
						<label><input type="checkbox" name="show_name" value="yes" <?php checked( $o['show_name'], 'yes' ); ?>> imię klienta (bez nazwiska i danych kontaktowych; wymaga podstawy w polityce prywatności)</label>
					</td></tr>
				</table>
				<?php submit_button( 'Zapisz ustawienia' ); ?>
			</form>
		</div>
		<?php
	}

	public static function save_settings() {
		self::check( 'gc_amb_settings' );
		$keys = array_map( function ( $k ) { return substr( $k, 3 ); }, array_keys( wc_get_order_statuses() ) );
		$pick = function ( $name ) use ( $keys ) {
			$v = isset( $_POST[ $name ] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST[ $name ] ) ) : array(); // phpcs:ignore
			return array_values( array_intersect( $v, $keys ) );
		};
		$counted = $pick( 'counted' );
		$pending = array_values( array_diff( $pick( 'pending' ), $counted ) );
		$o       = array(
			'rate'        => min( 100, max( 0, (float) wc_format_decimal( wp_unslash( $_POST['rate'] ?? 15 ) ) ) ), // phpcs:ignore
			'tax'         => ( isset( $_POST['tax'] ) && 'net' === $_POST['tax'] ) ? 'net' : 'gross', // phpcs:ignore
			'shipping'    => isset( $_POST['shipping'] ) ? 'yes' : 'no',
			'refunds'     => isset( $_POST['refunds'] ) ? 'yes' : 'no',
			'counted'     => $counted ? $counted : array( 'completed' ),
			'pending'     => $pending,
			'show_name'   => isset( $_POST['show_name'] ) ? 'yes' : 'no',
			'show_number' => isset( $_POST['show_number'] ) ? 'yes' : 'no',
		);
		update_option( GC_Amb::OPT, $o, false );
		self::back( 'Ustawienia zapisane.' );
	}

	public static function add_ambassador() {
		self::check( 'gc_amb_add' );
		$name  = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ); // phpcs:ignore
		$email = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ); // phpcs:ignore
		$code  = wc_format_coupon_code( sanitize_text_field( wp_unslash( $_POST['code'] ?? '' ) ) ); // phpcs:ignore
		$disc  = min( 100, max( 0, (float) wc_format_decimal( wp_unslash( $_POST['discount'] ?? 5 ) ) ) ); // phpcs:ignore
		$rate  = trim( (string) wp_unslash( $_POST['rate'] ?? '' ) ); // phpcs:ignore
		if ( ! $name || ! is_email( $email ) || ! $code ) {
			self::back( 'Uzupełnij imię, poprawny e-mail i kod.' );
		}
		if ( wc_get_coupon_id_by_code( $code ) ) {
			self::back( 'Kod ' . strtoupper( $code ) . ' już istnieje. Wybierz inny albo przypisz ambasadora w edycji tego kuponu.' );
		}
		$user = get_user_by( 'email', $email );
		if ( $user ) {
			if ( user_can( $user, 'edit_posts' ) || user_can( $user, 'manage_woocommerce' ) ) {
				self::back( 'To konto ma uprawnienia pracownika sklepu. Użyj innego adresu dla ambasadora.' );
			}
			$user->add_role( GC_Amb::ROLE );
			$uid = $user->ID;
		} else {
			$parts = preg_split( '/\s+/', $name, 2 );
			$login = sanitize_user( current( explode( '@', $email ) ), true );
			$base  = $login ? $login : 'ambasador';
			$i     = 1;
			while ( username_exists( $login ) ) {
				$login = $base . $i++;
			}
			$uid = wp_insert_user( array(
				'user_login'   => $login,
				'user_email'   => $email,
				'user_pass'    => wp_generate_password( 24 ),
				'display_name' => $name,
				'first_name'   => $parts[0],
				'last_name'    => $parts[1] ?? '',
				'role'         => GC_Amb::ROLE,
			) );
			if ( is_wp_error( $uid ) ) {
				self::back( 'Nie udało się utworzyć konta: ' . $uid->get_error_message() );
			}
		}
		$c = new WC_Coupon();
		$c->set_code( $code );
		$c->set_discount_type( 'percent' );
		$c->set_amount( $disc );
		$c->set_individual_use( ! empty( $_POST['individual'] ) ); // phpcs:ignore
		$c->set_description( 'Kod ambasadora: ' . $name );
		$cid = $c->save();
		update_post_meta( $cid, GC_Amb::C_USER, $uid );
		if ( '' !== $rate ) {
			update_post_meta( $cid, GC_Amb::C_RATE, min( 100, max( 0, (float) wc_format_decimal( $rate ) ) ) );
		}
		if ( ! empty( $_POST['notify'] ) ) { // phpcs:ignore
			wp_new_user_notification( $uid, null, 'user' );
		}
		self::back( 'Dodano ambasadora ' . $name . ' z kodem ' . strtoupper( $code ) . '.' );
	}

	public static function add_payout() {
		self::check( 'gc_amb_payout' );
		$uid    = absint( $_POST['user'] ?? 0 ); // phpcs:ignore
		$amount = round( (float) wc_format_decimal( wp_unslash( $_POST['amount'] ?? 0 ) ), 2 ); // phpcs:ignore
		$date   = sanitize_text_field( wp_unslash( $_POST['date'] ?? '' ) ); // phpcs:ignore
		if ( ! GC_Amb::is_ambassador( $uid ) || $amount <= 0 ) {
			self::back( 'Podaj kwotę wypłaty większą od zera.' );
		}
		if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
			$date = wp_date( 'Y-m-d' );
		}
		$list   = GC_Amb::payouts( $uid );
		$list[] = array(
			'date'   => $date,
			'amount' => $amount,
			'note'   => sanitize_text_field( wp_unslash( $_POST['note'] ?? '' ) ), // phpcs:ignore
			'by'     => get_current_user_id(),
		);
		update_user_meta( $uid, GC_Amb::U_PAYOUTS, $list );
		self::back( 'Wypłata zapisana.' );
	}

	public static function del_payout() {
		self::check( 'gc_amb_payout_del' );
		$uid  = absint( $_GET['user'] ?? 0 ); // phpcs:ignore
		$i    = absint( $_GET['i'] ?? -1 ); // phpcs:ignore
		$list = GC_Amb::payouts( $uid );
		if ( isset( $list[ $i ] ) ) {
			array_splice( $list, $i, 1 );
			update_user_meta( $uid, GC_Amb::U_PAYOUTS, $list );
		}
		self::back( 'Wypłata usunięta.' );
	}
}
GC_Amb_Admin::init();
