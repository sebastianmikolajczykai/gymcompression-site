<?php
/**
 * Plugin Name: Gym Compression Ambasadorzy
 * Description: Kody rabatowe ambasadorów, prowizja od sprzedaży z kodem i panel „Moja sprzedaż” w Moim koncie. Ambasador widzi tylko zamówienia ze swoim kodem, bez danych klientów.
 * Version: 1.0.0
 * Author: Gym Compression
 * Requires PHP: 7.4
 * Requires Plugins: woocommerce
 * WC requires at least: 8.0
 * Text Domain: gc-ambasador
 */
defined( 'ABSPATH' ) || exit;

define( 'GC_AMB_VER', '1.0.0' );
define( 'GC_AMB_FILE', __FILE__ );
define( 'GC_AMB_DIR', __DIR__ );

// Zgodność z tabelami zamówień HPOS i kasą na blokach (wtyczka nie zmienia kasy).
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', GC_AMB_FILE, true );
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', GC_AMB_FILE, true );
	}
} );

require GC_AMB_DIR . '/includes/core.php';
require GC_AMB_DIR . '/includes/account.php';
if ( is_admin() ) {
	require GC_AMB_DIR . '/includes/admin.php';
}

register_activation_hook( __FILE__, function () {
	GC_Amb::add_role();
	update_option( 'gc_amb_flush', 1 );
} );
register_deactivation_hook( __FILE__, function () {
	flush_rewrite_rules();
} );
