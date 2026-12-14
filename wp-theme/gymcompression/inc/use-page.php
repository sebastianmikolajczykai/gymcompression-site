<?php
/**
 * Szablon strony według zastosowania (/sport/<zastosowanie>/), wywoływany z inc/uses.php.
 */
defined( 'ABSPATH' ) || exit;

$gc_u     = gc_current_use();
$gc_all   = gc_uses();
$gc_d     = $gc_all[ $gc_u ];
$gc_items = gc_use_products( $gc_u );

get_header();
?>
<div class="ast-container gc-use">
	<main id="main" class="site-main">
		<nav class="crumbs woocommerce-breadcrumb" aria-label="Okruszki"><span><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Strona główna</a><span class="sep" aria-hidden="true">/</span><?php echo esc_html( $gc_d['name'] ); ?></span></nav>
		<header class="woocommerce-products-header">
			<h1 class="woocommerce-products-header__title page-title"><?php echo esc_html( $gc_d['h1'] ); ?></h1>
			<div class="term-description"><p><?php echo esc_html( $gc_d['intro'] ); ?></p></div>
		</header>
		<nav class="gc-use__nav" aria-label="Wybierz według sportu">
			<?php foreach ( $gc_all as $gc_s => $gc_x ) : ?>
				<a href="<?php echo esc_url( gc_use_url( $gc_s ) ); ?>"<?php echo $gc_s === $gc_u ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $gc_x['name'] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<?php if ( $gc_items ) : ?>
			<?php
			wc_set_loop_prop( 'columns', 4 );
			woocommerce_product_loop_start();
			foreach ( $gc_items as $gc_p ) {
				$GLOBALS['product'] = $gc_p; // phpcs:ignore
				$GLOBALS['post']    = get_post( $gc_p->get_id() ); // phpcs:ignore
				setup_postdata( $GLOBALS['post'] );
				wc_get_template_part( 'content', 'product' );
			}
			woocommerce_product_loop_end();
			wp_reset_postdata();
			?>
		<?php else : ?>
			<p class="woocommerce-info">Produkty z tej listy są chwilowo niedostępne.</p>
		<?php endif; ?>
	</main>
</div>
<style>
	.gc-use { padding-block: 1rem 3rem; }
	.gc-use .woocommerce-products-header { margin: 1rem 0 1.25rem; }
	.gc-use__nav { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: 1.5rem; }
	.gc-use__nav a { padding: .5rem .9rem; border: 1px solid #d9d9d9; text-decoration: none; color: inherit; font-size: .9rem; }
	.gc-use__nav a[aria-current="page"] { border-color: #111; font-weight: 600; }
</style>
<?php
get_footer();
