<?php
/**
 * Newsletter: własna lista adresów w bazie sklepu, zgodna z RODO.
 *
 * Skąd przychodzą zapisy: formularz w stopce, pole przy zamówieniu, pole przy zakładaniu konta, Moje konto > Dane konta.
 * Każda zgoda jest osobna i domyślnie NIE zaznaczona. Zapis wymaga potwierdzenia linkiem z maila (double opt-in).
 * Zapisujemy dowód zgody: treść zgody, źródło, datę, IP. Każdy mail ma link do wypisania.
 * Wysyłka newsletterów: z zewnętrznego narzędzia (eksport CSV w Wygląd > Newsletter albo akcje
 * gc_newsletter_confirmed / gc_newsletter_unsubscribed do automatycznej synchronizacji).
 */
defined( 'ABSPATH' ) || exit;

const GC_NL_DB = '1';

function gc_nl_table() {
	global $wpdb;
	return $wpdb->prefix . 'gc_newsletter';
}

/* ---------- Tabela ---------- */
function gc_nl_install() {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$t = gc_nl_table();
	$c = $wpdb->get_charset_collate();
	dbDelta( "CREATE TABLE $t (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		email varchar(190) NOT NULL,
		status varchar(20) NOT NULL DEFAULT 'pending',
		lang varchar(5) NOT NULL DEFAULT 'pl',
		source varchar(20) NOT NULL DEFAULT '',
		user_id bigint(20) unsigned NOT NULL DEFAULT 0,
		consent_text text NOT NULL,
		consent_at datetime NULL,
		consent_ip varchar(45) NOT NULL DEFAULT '',
		confirmed_at datetime NULL,
		confirmed_ip varchar(45) NOT NULL DEFAULT '',
		unsub_at datetime NULL,
		token varchar(64) NOT NULL DEFAULT '',
		mailed_at datetime NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY email (email),
		KEY status (status),
		KEY token (token)
	) $c;" );
	update_option( 'gc_nl_db', GC_NL_DB, false );
}
add_action( 'after_switch_theme', 'gc_nl_install' );
add_action( 'init', function () {
	if ( get_option( 'gc_nl_db' ) !== GC_NL_DB ) {
		gc_nl_install();
	}
} );

/* ---------- Teksty PL / EN / UK ---------- */
function gc_nl_lang( $lang = '' ) {
	$l = $lang ? $lang : ( function_exists( 'determine_locale' ) ? determine_locale() : get_locale() );
	$l = strtolower( substr( (string) $l, 0, 2 ) );
	if ( 'uk' === $l || 'ua' === $l ) {
		return 'uk';
	}
	return 'en' === $l ? 'en' : 'pl';
}

function gc_nl_t( $key, $lang = '' ) {
	static $s = array(
		'kick'      => array( 'pl' => 'Newsletter', 'en' => 'Newsletter', 'uk' => 'Розсилка' ),
		'title'     => array( 'pl' => 'Bądź na bieżąco z nowościami', 'en' => 'Stay up to date with new arrivals', 'uk' => 'Дізнавайтеся про новинки першими' ),
		'lead'      => array(
			'pl' => 'Nowe zestawy, promocje i porady treningowe prosto na Twój e-mail. Z listy wypiszesz się w każdej chwili jednym kliknięciem.',
			'en' => 'New sets, special offers and training tips straight to your inbox. You can unsubscribe at any time with one click.',
			'uk' => 'Нові комплекти, акції та поради щодо тренувань на вашу пошту. Відписатися можна будь-коли одним кліком.',
		),
		'email_ph'  => array( 'pl' => 'Twój adres e-mail', 'en' => 'Your email address', 'uk' => 'Ваша електронна адреса' ),
		'email_lbl' => array( 'pl' => 'Adres e-mail', 'en' => 'Email address', 'uk' => 'Електронна адреса' ),
		'btn'       => array( 'pl' => 'Zapisz się', 'en' => 'Subscribe', 'uk' => 'Підписатися' ),
		'consent'   => array(
			'pl' => 'Chcę otrzymywać na podany e-mail newsletter Gym Compression z informacjami o nowościach i promocjach. Zgodę mogę wycofać w każdej chwili.',
			'en' => 'I want to receive the Gym Compression newsletter with news and special offers at this email address. I can withdraw my consent at any time.',
			'uk' => 'Я хочу отримувати на цю адресу розсилку Gym Compression з новинками та акціями. Я можу відкликати згоду будь-коли.',
		),
		'consent_short' => array(
			'pl' => 'Chcę otrzymywać newsletter Gym Compression z nowościami i promocjami. Zgodę mogę wycofać w każdej chwili.',
			'en' => 'I want to receive the Gym Compression newsletter with news and special offers. I can withdraw my consent at any time.',
			'uk' => 'Я хочу отримувати розсилку Gym Compression з новинками та акціями. Я можу відкликати згоду будь-коли.',
		),
		'privacy'   => array( 'pl' => 'Polityka prywatności', 'en' => 'Privacy policy', 'uk' => 'Політика конфіденційності' ),
		'err_email' => array( 'pl' => 'Wpisz poprawny adres e-mail.', 'en' => 'Enter a valid email address.', 'uk' => 'Введіть правильну електронну адресу.' ),
		'err_consent' => array( 'pl' => 'Zaznacz zgodę, żeby zapisać się do newslettera.', 'en' => 'Tick the consent box to subscribe.', 'uk' => 'Позначте згоду, щоб підписатися.' ),
		'err_fail'  => array( 'pl' => 'Nie udało się zapisać. Spróbuj ponownie za chwilę albo napisz do nas na WhatsApp.', 'en' => 'Something went wrong. Please try again in a moment or message us on WhatsApp.', 'uk' => 'Не вдалося підписатися. Спробуйте ще раз або напишіть нам у WhatsApp.' ),
		'sent'      => array( 'pl' => 'Dziękujemy! Wysłaliśmy e-mail z linkiem. Kliknij go, żeby potwierdzić zapis.', 'en' => 'Thank you! We have sent you an email. Click the link in it to confirm your subscription.', 'uk' => 'Дякуємо! Ми надіслали лист із посиланням. Натисніть його, щоб підтвердити підписку.' ),
		'ok'        => array( 'pl' => 'Zapis potwierdzony. Dziękujemy, jesteś na liście newslettera Gym Compression.', 'en' => 'Subscription confirmed. Thank you, you are now on the Gym Compression newsletter list.', 'uk' => 'Підписку підтверджено. Дякуємо, ви в списку розсилки Gym Compression.' ),
		'unsub'     => array( 'pl' => 'Wypisaliśmy ten adres z newslettera. Nie będziemy już wysyłać wiadomości marketingowych.', 'en' => 'This address has been unsubscribed. We will not send you any more marketing emails.', 'uk' => 'Цю адресу відписано від розсилки. Ми більше не надсилатимемо рекламних листів.' ),
		'bad'       => array( 'pl' => 'Ten link jest nieaktualny. Jeśli chcesz się zapisać, wpisz adres poniżej.', 'en' => 'This link is no longer valid. To subscribe, enter your address below.', 'uk' => 'Це посилання недійсне. Щоб підписатися, введіть адресу нижче.' ),
		'mail_subj' => array( 'pl' => 'Potwierdź zapis do newslettera Gym Compression', 'en' => 'Confirm your Gym Compression newsletter subscription', 'uk' => 'Підтвердіть підписку на розсилку Gym Compression' ),
		'mail_head' => array( 'pl' => 'Potwierdź zapis', 'en' => 'Confirm your subscription', 'uk' => 'Підтвердіть підписку' ),
		'mail_body' => array(
			'pl' => 'Ktoś (prawdopodobnie Ty) zapisał ten adres do newslettera Gym Compression. Żeby otrzymywać informacje o nowościach i promocjach, potwierdź zapis:',
			'en' => 'Someone (probably you) subscribed this address to the Gym Compression newsletter. To receive news and special offers, please confirm:',
			'uk' => 'Хтось (імовірно, ви) підписав цю адресу на розсилку Gym Compression. Щоб отримувати новинки та акції, підтвердіть підписку:',
		),
		'mail_btn'  => array( 'pl' => 'Potwierdzam zapis', 'en' => 'Confirm subscription', 'uk' => 'Підтверджую підписку' ),
		'mail_ign'  => array( 'pl' => 'Jeśli to nie Ty, zignoruj tę wiadomość. Bez potwierdzenia nie wyślemy żadnego newslettera.', 'en' => 'If this was not you, just ignore this email. Without confirmation we will not send you any newsletter.', 'uk' => 'Якщо це були не ви, просто проігноруйте цей лист. Без підтвердження ми не надсилатимемо розсилку.' ),
		'mail_out'  => array( 'pl' => 'Wypisz mnie', 'en' => 'Unsubscribe', 'uk' => 'Відписатися' ),
		'acc_lbl'   => array( 'pl' => 'Newsletter', 'en' => 'Newsletter', 'uk' => 'Розсилка' ),
		'acc_wait'  => array( 'pl' => 'Czeka na potwierdzenie: sprawdź skrzynkę e-mail.', 'en' => 'Waiting for confirmation: check your inbox.', 'uk' => 'Очікує підтвердження: перевірте пошту.' ),
		'acc_ok'    => array( 'pl' => 'Zapisany, potwierdzony.', 'en' => 'Subscribed and confirmed.', 'uk' => 'Підписано, підтверджено.' ),
	);
	$l = gc_nl_lang( $lang );
	return $s[ $key ][ $l ] ?? ( $s[ $key ]['pl'] ?? $key );
}

/* ---------- Dane ---------- */
function gc_nl_get( $email ) {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . gc_nl_table() . ' WHERE email = %s', strtolower( trim( $email ) ) ) ); // phpcs:ignore
}
function gc_nl_get_by_token( $token ) {
	global $wpdb;
	if ( ! preg_match( '/^[a-f0-9]{40}$/', (string) $token ) ) {
		return null;
	}
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . gc_nl_table() . ' WHERE token = %s', $token ) ); // phpcs:ignore
}
function gc_nl_ip() {
	return isset( $_SERVER['REMOTE_ADDR'] ) ? substr( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ), 0, 45 ) : ''; // phpcs:ignore
}
function gc_nl_now() {
	return current_time( 'mysql', true );
}

/**
 * Zapis z wyrażoną zgodą. Zawsze kończy się statusem „pending” i mailem z linkiem potwierdzającym,
 * chyba że adres jest już potwierdzony (wtedy nic nie zmieniamy).
 * Zwraca: 'sent', 'already', 'invalid', 'limit' albo 'error'.
 */
function gc_nl_subscribe( $email, $source, $lang = '', $user_id = 0 ) {
	global $wpdb;
	$email = strtolower( trim( (string) $email ) );
	if ( ! is_email( $email ) || strlen( $email ) > 190 ) {
		return 'invalid';
	}
	$lang = gc_nl_lang( $lang );
	$row  = gc_nl_get( $email );
	if ( $row && 'confirmed' === $row->status ) {
		if ( $user_id && ! (int) $row->user_id ) {
			$wpdb->update( gc_nl_table(), array( 'user_id' => (int) $user_id ), array( 'id' => $row->id ) );
		}
		return 'already';
	}
	// Ten sam adres: najwyżej jeden mail potwierdzający na 10 minut (ochrona przed zasypaniem cudzej skrzynki).
	if ( $row && 'pending' === $row->status && $row->mailed_at && strtotime( $row->mailed_at . ' UTC' ) > time() - 600 ) {
		return 'sent';
	}
	$data = array(
		'email'        => $email,
		'status'       => 'pending',
		'lang'         => $lang,
		'source'       => substr( sanitize_key( $source ), 0, 20 ),
		'user_id'      => (int) $user_id ? (int) $user_id : ( $row ? (int) $row->user_id : 0 ),
		'consent_text' => gc_nl_t( 'checkout' === $source || 'register' === $source || 'account' === $source ? 'consent_short' : 'consent', $lang ),
		'consent_at'   => gc_nl_now(),
		'consent_ip'   => gc_nl_ip(),
		'confirmed_at' => null,
		'confirmed_ip' => '',
		'unsub_at'     => null,
		'token'        => bin2hex( random_bytes( 20 ) ),
	);
	$ok = $row ? $wpdb->update( gc_nl_table(), $data, array( 'id' => $row->id ) ) : $wpdb->insert( gc_nl_table(), $data );
	if ( false === $ok ) {
		return 'error';
	}
	gc_nl_send_confirm( $email, $data['token'], $lang );
	$wpdb->update( gc_nl_table(), array( 'mailed_at' => gc_nl_now() ), array( 'email' => $email ) );
	return 'sent';
}

function gc_nl_confirm( $row ) {
	global $wpdb;
	if ( 'pending' !== $row->status ) {
		return 'confirmed' === $row->status;
	}
	$wpdb->update( gc_nl_table(), array( 'status' => 'confirmed', 'confirmed_at' => gc_nl_now(), 'confirmed_ip' => gc_nl_ip() ), array( 'id' => $row->id ) );
	do_action( 'gc_newsletter_confirmed', gc_nl_get( $row->email ) );
	return true;
}

function gc_nl_unsubscribe( $email ) {
	global $wpdb;
	$row = gc_nl_get( $email );
	if ( ! $row || 'unsubscribed' === $row->status ) {
		return false;
	}
	$wpdb->update( gc_nl_table(), array( 'status' => 'unsubscribed', 'unsub_at' => gc_nl_now() ), array( 'id' => $row->id ) );
	do_action( 'gc_newsletter_unsubscribed', gc_nl_get( $email ) );
	return true;
}

function gc_nl_link( $type, $token ) {
	return add_query_arg( array( 'gc_nl_' . $type => $token ), home_url( '/' ) );
}

/** Czy wysyłanie maili jest celowo wyłączone (kopia testowa: WP Mail SMTP „Nie wysyłaj”). */
function gc_nl_mail_off() {
	if ( defined( 'WPMS_DO_NOT_SEND' ) && WPMS_DO_NOT_SEND ) {
		return true;
	}
	$o = get_option( 'wp_mail_smtp' );
	return is_array( $o ) && ! empty( $o['general']['do_not_send'] );
}

function gc_nl_send_confirm( $email, $token, $lang ) {
	$c     = gc_company();
	$yes   = gc_nl_link( 'confirm', $token );
	$no    = gc_nl_link( 'unsub', $token );
	$head  = gc_nl_t( 'mail_head', $lang );
	$body  = '<p>' . esc_html( gc_nl_t( 'mail_body', $lang ) ) . '</p>';
	$body .= '<p style="margin:24px 0"><a href="' . esc_url( $yes ) . '" style="display:inline-block;padding:14px 26px;background:#c8352b;color:#ffffff;text-decoration:none;font-weight:bold">' . esc_html( gc_nl_t( 'mail_btn', $lang ) ) . '</a></p>';
	$body .= '<p style="font-size:13px">' . esc_html( gc_nl_t( 'mail_ign', $lang ) ) . '</p>';
	$body .= '<p style="font-size:12px;color:#777">' . esc_html( $c['name'] . ', ' . $c['street'] . ', ' . $c['postal'] . ' ' . $c['city'] ) . ' · <a href="' . esc_url( $no ) . '">' . esc_html( gc_nl_t( 'mail_out', $lang ) ) . '</a></p>';
	$html = $body;
	if ( function_exists( 'WC' ) && WC()->mailer() ) {
		$html = WC()->mailer()->wrap_message( $head, $body );
	}
	$headers = array( 'Content-Type: text/html; charset=UTF-8', 'List-Unsubscribe: <' . esc_url_raw( $no ) . '>' );
	return wp_mail( $email, gc_nl_t( 'mail_subj', $lang ), $html, $headers );
}

/* ---------- Formularz w stopce: wysyłka ---------- */
function gc_nl_handle_post() {
	$lang  = gc_nl_lang( isset( $_POST['lang'] ) ? sanitize_key( wp_unslash( $_POST['lang'] ) ) : '' ); // phpcs:ignore
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : ''; // phpcs:ignore
	$hp    = ! empty( $_POST['website'] ); // phpcs:ignore
	$ok    = ! empty( $_POST['consent'] ); // phpcs:ignore
	$res   = 'sent';
	if ( ! $hp ) {
		if ( ! is_email( $email ) ) {
			$res = 'invalid';
		} elseif ( ! $ok ) {
			$res = 'consent';
		} else {
			// Limit z jednego IP: 8 prób na godzinę.
			$key = 'gc_nl_ip_' . md5( gc_nl_ip() );
			$n   = (int) get_transient( $key );
			if ( $n >= 8 ) {
				$res = 'limit';
			} else {
				set_transient( $key, $n + 1, HOUR_IN_SECONDS );
				$res = gc_nl_subscribe( $email, 'footer', $lang, get_current_user_id() );
				if ( 'already' === $res ) {
					$res = 'sent'; // nie zdradzamy, czy adres jest na liście
				}
			}
		}
	}
	$map = array( 'sent' => 'sent', 'invalid' => 'err_email', 'consent' => 'err_consent', 'limit' => 'err_fail', 'error' => 'err_fail' );
	$msg = gc_nl_t( $map[ $res ] ?? 'err_fail', $lang );
	if ( wp_doing_ajax() || ( isset( $_SERVER['HTTP_ACCEPT'] ) && false !== strpos( sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT'] ) ), 'application/json' ) ) ) { // phpcs:ignore
		wp_send_json( array( 'ok' => 'sent' === $res, 'msg' => $msg ), 'sent' === $res ? 200 : 400 );
	}
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'gc_nl', 'sent' === $res ? 'sent' : 'fail', remove_query_arg( 'gc_nl', $back ) ) . '#newsletter' );
	exit;
}
add_action( 'admin_post_nopriv_gc_nl', 'gc_nl_handle_post' );
add_action( 'admin_post_gc_nl', 'gc_nl_handle_post' );

/* ---------- Linki z maila: potwierdzenie i wypisanie ---------- */
add_action( 'template_redirect', function () {
	foreach ( array( 'confirm', 'unsub' ) as $type ) {
		if ( empty( $_GET[ 'gc_nl_' . $type ] ) ) { // phpcs:ignore
			continue;
		}
		$row = gc_nl_get_by_token( sanitize_text_field( wp_unslash( $_GET[ 'gc_nl_' . $type ] ) ) ); // phpcs:ignore
		$st  = 'bad';
		if ( $row ) {
			if ( 'confirm' === $type && 'unsubscribed' !== $row->status ) {
				gc_nl_confirm( $row );
				$st = 'ok';
			} elseif ( 'unsub' === $type ) {
				gc_nl_unsubscribe( $row->email );
				$st = 'unsub';
			}
		}
		nocache_headers();
		wp_safe_redirect( add_query_arg( array( 'gc_nl' => $st, 'gc_l' => $row ? $row->lang : gc_nl_lang() ), home_url( '/' ) ) . '#newsletter' );
		exit;
	}
} );

/* ---------- Formularz w stopce: wygląd ---------- */
function gc_newsletter_form() {
	$lang  = gc_nl_lang( isset( $_GET['gc_l'] ) ? sanitize_key( wp_unslash( $_GET['gc_l'] ) ) : '' ); // phpcs:ignore
	$state = isset( $_GET['gc_nl'] ) ? sanitize_key( wp_unslash( $_GET['gc_nl'] ) ) : ''; // phpcs:ignore
	$msgs  = array( 'sent' => array( 'sent', 'is-ok' ), 'ok' => array( 'ok', 'is-ok' ), 'unsub' => array( 'unsub', 'is-ok' ), 'bad' => array( 'bad', 'is-err' ), 'fail' => array( 'err_fail', 'is-err' ) );
	$pp    = function_exists( 'get_privacy_policy_url' ) && get_privacy_policy_url() ? get_privacy_policy_url() : gc_page_url( 'polityka-prywatnosci' );
	?>
	<section class="nl" id="newsletter" aria-labelledby="nl-h">
		<div class="nl__txt">
			<p class="nl__kick"><?php echo esc_html( gc_nl_t( 'kick', $lang ) ); ?></p>
			<h2 id="nl-h"><?php echo esc_html( gc_nl_t( 'title', $lang ) ); ?></h2>
			<p><?php echo esc_html( gc_nl_t( 'lead', $lang ) ); ?></p>
		</div>
		<form class="nl__form<?php echo in_array( $state, array( 'sent', 'ok' ), true ) ? ' is-done' : ''; ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-nl novalidate>
			<input type="hidden" name="action" value="gc_nl">
			<input type="hidden" name="lang" value="<?php echo esc_attr( $lang ); ?>">
			<div class="nl__row">
				<label class="nl__f">
					<span class="sr-only"><?php echo esc_html( gc_nl_t( 'email_lbl', $lang ) ); ?></span>
					<input type="email" name="email" autocomplete="email" inputmode="email" required maxlength="190" placeholder="<?php echo esc_attr( gc_nl_t( 'email_ph', $lang ) ); ?>" aria-describedby="nl-msg">
				</label>
				<button class="btn nl__btn" type="submit"><?php echo esc_html( gc_nl_t( 'btn', $lang ) ); ?></button>
			</div>
			<label class="nl__ok">
				<input type="checkbox" name="consent" value="1" required>
				<span><?php echo esc_html( gc_nl_t( 'consent', $lang ) ); ?><?php if ( $pp ) : ?> <a href="<?php echo esc_url( $pp ); ?>"><?php echo esc_html( gc_nl_t( 'privacy', $lang ) ); ?></a><?php endif; ?></span>
			</label>
			<div class="nl__hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
			<p id="nl-msg" class="nl__msg<?php echo isset( $msgs[ $state ] ) ? ' ' . esc_attr( $msgs[ $state ][1] ) : ''; ?>" role="status" aria-live="polite"<?php echo isset( $msgs[ $state ] ) ? '' : ' hidden'; ?>><?php echo isset( $msgs[ $state ] ) ? esc_html( gc_nl_t( $msgs[ $state ][0], $lang ) ) : ''; ?></p>
			<template data-msg="email"><?php echo esc_html( gc_nl_t( 'err_email', $lang ) ); ?></template>
			<template data-msg="consent"><?php echo esc_html( gc_nl_t( 'err_consent', $lang ) ); ?></template>
			<template data-msg="fail"><?php echo esc_html( gc_nl_t( 'err_fail', $lang ) ); ?></template>
		</form>
	</section>
	<?php
}

/* ---------- Zgoda przy zamówieniu (kasa blokowa i klasyczna) ---------- */
add_action( 'woocommerce_init', function () {
	if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
		return;
	}
	woocommerce_register_additional_checkout_field( array(
		'id'       => 'gymcompression/newsletter',
		'label'         => gc_nl_t( 'consent_short' ),
		'optionalLabel' => gc_nl_t( 'consent_short' ),
		'location'      => 'order',
		'type'          => 'checkbox',
		'required'      => false,
	) );
} );

function gc_nl_order_wants( $order ) {
	if ( ! $order instanceof WC_Order ) {
		return false;
	}
	foreach ( array( '_wc_other/gymcompression/newsletter', '_wc_additional/gymcompression/newsletter', '_gc_newsletter' ) as $k ) {
		$v = $order->get_meta( $k );
		if ( $v && 'false' !== $v && '0' !== (string) $v ) {
			return true;
		}
	}
	return false;
}
function gc_nl_from_order( $order ) {
	if ( ! gc_nl_order_wants( $order ) || $order->get_meta( '_gc_newsletter_done' ) ) {
		return;
	}
	gc_nl_subscribe( $order->get_billing_email(), 'checkout', '', (int) $order->get_customer_id() );
	$order->update_meta_data( '_gc_newsletter_done', 1 );
	$order->save_meta_data();
}
add_action( 'woocommerce_store_api_checkout_order_processed', 'gc_nl_from_order' );

// Kasa klasyczna (gdyby była używana zamiast blokowej).
add_action( 'woocommerce_review_order_before_submit', function () {
	echo '<p class="form-row gc-nl-check"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox"><input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="gc_newsletter" value="1"> <span>' . esc_html( gc_nl_t( 'consent_short' ) ) . '</span></label></p>';
} );
add_action( 'woocommerce_checkout_order_processed', function ( $order_id, $data, $order ) {
	if ( ! empty( $_POST['gc_newsletter'] ) ) { // phpcs:ignore
		$order->update_meta_data( '_gc_newsletter', 1 );
		$order->save_meta_data();
		gc_nl_from_order( $order );
	}
}, 10, 3 );

/* ---------- Zgoda przy zakładaniu konta (Moje konto) ---------- */
add_action( 'woocommerce_register_form', function () {
	echo '<p class="form-row gc-nl-check"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox"><input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox" name="gc_newsletter" value="1"> <span>' . esc_html( gc_nl_t( 'consent_short' ) ) . '</span></label></p>';
} );
add_action( 'woocommerce_created_customer', function ( $user_id ) {
	if ( empty( $_POST['gc_newsletter'] ) || ! empty( $_POST['woocommerce_checkout_place_order'] ) ) { // phpcs:ignore
		return; // przy zamówieniu zgoda idzie przez pole zamówienia
	}
	$u = get_userdata( $user_id );
	if ( $u ) {
		gc_nl_subscribe( $u->user_email, 'register', '', $user_id );
	}
} );

/* ---------- Moje konto > Dane konta: włącz albo wyłącz newsletter ---------- */
add_action( 'woocommerce_edit_account_form', function () {
	$u   = wp_get_current_user();
	$row = $u->exists() ? gc_nl_get( $u->user_email ) : null;
	$on  = $row && in_array( $row->status, array( 'pending', 'confirmed' ), true );
	echo '<fieldset class="gc-nl-acc"><legend>' . esc_html( gc_nl_t( 'acc_lbl' ) ) . '</legend>';
	echo '<p class="form-row"><label class="woocommerce-form__label woocommerce-form__label-for-checkbox"><input type="hidden" name="gc_newsletter_shown" value="1"><input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox" name="gc_newsletter" value="1"' . checked( $on, true, false ) . '> <span>' . esc_html( gc_nl_t( 'consent_short' ) ) . '</span></label></p>';
	if ( $row && 'pending' === $row->status ) {
		echo '<p class="gc-nl-acc__st">' . esc_html( gc_nl_t( 'acc_wait' ) ) . '</p>';
	} elseif ( $row && 'confirmed' === $row->status ) {
		echo '<p class="gc-nl-acc__st">' . esc_html( gc_nl_t( 'acc_ok' ) ) . '</p>';
	}
	echo '</fieldset>';
} );
add_action( 'woocommerce_save_account_details', function ( $user_id ) {
	if ( empty( $_POST['gc_newsletter_shown'] ) ) { // phpcs:ignore
		return;
	}
	$u   = get_userdata( $user_id );
	$row = $u ? gc_nl_get( $u->user_email ) : null;
	$on  = $row && in_array( $row->status, array( 'pending', 'confirmed' ), true );
	if ( ! empty( $_POST['gc_newsletter'] ) && ! $on ) { // phpcs:ignore
		gc_nl_subscribe( $u->user_email, 'account', '', $user_id );
	} elseif ( empty( $_POST['gc_newsletter'] ) && $on ) { // phpcs:ignore
		gc_nl_unsubscribe( $u->user_email );
	}
} );

/* ---------- RODO: eksport i usunięcie danych (Narzędzia > Eksport/Usuwanie danych osobowych) ---------- */
add_filter( 'wp_privacy_personal_data_exporters', function ( $e ) {
	$e['gc-newsletter'] = array(
		'exporter_friendly_name' => 'Newsletter Gym Compression',
		'callback'               => function ( $email ) {
			$row  = gc_nl_get( $email );
			$data = array();
			if ( $row ) {
				$f = array();
				foreach ( array( 'email', 'status', 'source', 'consent_text', 'consent_at', 'consent_ip', 'confirmed_at', 'unsub_at' ) as $k ) {
					$f[] = array( 'name' => $k, 'value' => (string) $row->$k );
				}
				$data[] = array( 'group_id' => 'gc-newsletter', 'group_label' => 'Newsletter', 'item_id' => 'nl-' . $row->id, 'data' => $f );
			}
			return array( 'data' => $data, 'done' => true );
		},
	);
	return $e;
} );
add_filter( 'wp_privacy_personal_data_erasers', function ( $e ) {
	$e['gc-newsletter'] = array(
		'eraser_friendly_name' => 'Newsletter Gym Compression',
		'callback'             => function ( $email ) {
			global $wpdb;
			$row = gc_nl_get( $email );
			if ( $row ) {
				do_action( 'gc_newsletter_unsubscribed', $row );
				$wpdb->delete( gc_nl_table(), array( 'id' => $row->id ) );
			}
			return array( 'items_removed' => (bool) $row, 'items_retained' => false, 'messages' => array(), 'done' => true );
		},
	);
	return $e;
} );

/* ---------- Panel: Wygląd > Newsletter (lista, eksport CSV, ręczne wypisanie) ---------- */
add_action( 'admin_menu', function () {
	add_theme_page( 'Newsletter', 'Newsletter', 'manage_woocommerce', 'gc-newsletter', 'gc_nl_admin_page' );
} );

add_action( 'admin_post_gc_nl_csv', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'gc_nl_csv' ) ) {
		wp_die( 'Brak uprawnień.' );
	}
	global $wpdb;
	$all  = ! empty( $_GET['all'] ); // phpcs:ignore
	$rows = $wpdb->get_results( 'SELECT email, status, lang, source, consent_at, confirmed_at, unsub_at, consent_text FROM ' . gc_nl_table() . ( $all ? '' : " WHERE status = 'confirmed'" ) . ' ORDER BY id', ARRAY_A ); // phpcs:ignore
	nocache_headers();
	header( 'Content-Type: text/csv; charset=UTF-8' );
	header( 'Content-Disposition: attachment; filename=newsletter-' . ( $all ? 'wszystkie' : 'potwierdzeni' ) . '-' . gmdate( 'Y-m-d' ) . '.csv' );
	$out = fopen( 'php://output', 'w' );
	fwrite( $out, "\xEF\xBB\xBF" );
	fputcsv( $out, array( 'email', 'status', 'jezyk', 'zrodlo', 'zgoda_utc', 'potwierdzenie_utc', 'wypisanie_utc', 'tresc_zgody' ) );
	foreach ( $rows as $r ) {
		// Ochrona przed formułami w Excelu.
		$r = array_map( fn( $v ) => is_string( $v ) && preg_match( '/^[=+\-@]/', $v ) ? "'" . $v : $v, $r );
		fputcsv( $out, $r );
	}
	fclose( $out ); // phpcs:ignore
	exit;
} );

function gc_nl_admin_page() {
	global $wpdb;
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$t    = gc_nl_table();
	$note = '';
	if ( isset( $_POST['gc_nl_unsub_email'] ) && check_admin_referer( 'gc_nl_admin' ) ) {
		$e    = sanitize_email( wp_unslash( $_POST['gc_nl_unsub_email'] ) );
		$note = gc_nl_unsubscribe( $e ) ? 'Wypisano: ' . $e : 'Nie znaleziono aktywnego zapisu dla: ' . $e;
	}
	$cnt  = $wpdb->get_results( "SELECT status, COUNT(*) n FROM $t GROUP BY status", OBJECT_K ); // phpcs:ignore
	$n    = fn( $s ) => isset( $cnt[ $s ] ) ? (int) $cnt[ $s ]->n : 0;
	$rows = $wpdb->get_results( "SELECT * FROM $t ORDER BY id DESC LIMIT 100" ); // phpcs:ignore
	$csv  = wp_nonce_url( admin_url( 'admin-post.php?action=gc_nl_csv' ), 'gc_nl_csv' );
	$off  = gc_nl_mail_off();
	echo '<div class="wrap"><h1>Newsletter</h1>';
	if ( $note ) {
		echo '<div class="notice notice-info"><p>' . esc_html( $note ) . '</p></div>';
	}
	if ( $off ) {
		echo '<div class="notice notice-warning"><p>Wysyłanie maili jest wyłączone (WP Mail SMTP: „Nie wysyłaj”). Maile potwierdzające nie wychodzą, dlatego poniżej widać linki potwierdzenia do testów.</p></div>';
	}
	echo '<p>Potwierdzeni: <strong>' . esc_html( (string) $n( 'confirmed' ) ) . '</strong> · czekają na potwierdzenie: <strong>' . esc_html( (string) $n( 'pending' ) ) . '</strong> · wypisani: <strong>' . esc_html( (string) $n( 'unsubscribed' ) ) . '</strong></p>';
	echo '<p><a class="button button-primary" href="' . esc_url( $csv ) . '">Pobierz CSV: potwierdzeni</a> <a class="button" href="' . esc_url( add_query_arg( 'all', 1, $csv ) ) . '">CSV: wszystkie wpisy</a></p>';
	echo '<p style="max-width:760px">Newslettery wysyła się tylko do potwierdzonych. Plik CSV importujesz do narzędzia mailingowego. Przed każdą wysyłką pobierz świeży plik, żeby wypisani nie dostali wiadomości. Każdy newsletter musi mieć link do wypisania (narzędzia mailingowe dodają go same).</p>';
	echo '<form method="post" style="margin:1rem 0">';
	wp_nonce_field( 'gc_nl_admin' );
	echo '<label>Wypisz adres ręcznie (np. prośba mailem): <input type="email" name="gc_nl_unsub_email" required class="regular-text"></label> <button class="button">Wypisz</button></form>';
	echo '<table class="widefat striped"><thead><tr><th>E-mail</th><th>Status</th><th>Źródło</th><th>Język</th><th>Zgoda (UTC)</th><th>Potwierdzenie (UTC)</th>' . ( $off ? '<th>Link potwierdzenia (test)</th>' : '' ) . '</tr></thead><tbody>';
	$lab = array( 'confirmed' => 'potwierdzony', 'pending' => 'czeka', 'unsubscribed' => 'wypisany' );
	$src = array( 'footer' => 'stopka', 'checkout' => 'zamówienie', 'register' => 'rejestracja', 'account' => 'Moje konto' );
	foreach ( $rows as $r ) {
		echo '<tr><td>' . esc_html( $r->email ) . '</td><td>' . esc_html( $lab[ $r->status ] ?? $r->status ) . '</td><td>' . esc_html( $src[ $r->source ] ?? $r->source ) . '</td><td>' . esc_html( $r->lang ) . '</td><td>' . esc_html( (string) $r->consent_at ) . '</td><td>' . esc_html( (string) $r->confirmed_at ) . '</td>';
		if ( $off ) {
			echo '<td>' . ( 'pending' === $r->status ? '<a href="' . esc_url( gc_nl_link( 'confirm', $r->token ) ) . '" target="_blank" rel="noopener">otwórz</a>' : '' ) . '</td>';
		}
		echo '</tr>';
	}
	if ( ! $rows ) {
		echo '<tr><td colspan="7">Brak zapisów.</td></tr>';
	}
	echo '</tbody></table></div>';
}
