<?php
/**
 * Karta produktu na liście (wygląd prototypu): ramka, pole zdjęcia, etykieta w rogu, linia, nazwa, cena z jednostką, rozmiary.
 *
 * @package gymcompression
 * @version 9.4.0
 */
defined( 'ABSPATH' ) || exit;

global $product;
if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
$gc_name  = $product->get_name();
$gc_n     = gc_pieces( $gc_name );
$gc_in    = $product->is_in_stock();
$gc_sale  = $product->is_on_sale();
$gc_label = ! $gc_in ? '' : ( $gc_n > 1 ? 'Zestaw ' . $gc_n . 'w1' : '' );
$gc_unit  = $gc_n > 1 ? 'zestaw' : 'szt.';
$gc_img   = $product->get_image_id();
$gc_sizes = gc_size_range( $product );
$gc_min   = (float) wc_get_price_to_display( $product );
$gc_from  = $product->is_type( 'variable' ) && (float) $product->get_variation_price( 'max', true ) > (float) $product->get_variation_price( 'min', true );
?>
<li <?php wc_product_class( 'gc-li', $product ); ?>>
	<article class="card">
		<?php if ( ! $gc_in ) : ?>
			<span class="badge badge--out">Brak w magazynie</span>
		<?php elseif ( $gc_sale ) : ?>
			<span class="badge badge--sale">Promocja</span>
		<?php elseif ( $gc_label ) : ?>
			<span class="badge"><?php echo esc_html( $gc_label ); ?></span>
		<?php endif; ?>
		<?php echo function_exists( 'gc_fav_button' ) ? gc_fav_button( $product ) : ''; // phpcs:ignore ?>
		<div class="card__img">
			<?php
			if ( $gc_img ) {
				echo wp_get_attachment_image( $gc_img, 'medium_large', false, array(
					'sizes'    => '(max-width: 760px) calc(50vw - 36px), (max-width: 1100px) 33vw, 25vw',
					'loading'  => 'lazy',
					'decoding' => 'async',
					'alt'      => $gc_name,
				) );
			} else {
				echo wc_placeholder_img( 'woocommerce_thumbnail' ); // phpcs:ignore
			}
			?>
		</div>
		<div class="card__body">
			<span class="card__kind"><?php echo esc_html( gc_line( $gc_name ) ); ?></span>
			<h3 class="card__name"><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $gc_name ); ?></a></h3>
			<div class="card__meta">
				<span class="card__price">
					<?php if ( $gc_from ) : ?><span class="unit">od</span><?php endif; ?>
					<span class="price<?php echo $gc_sale ? ' price--sale' : ''; ?>"><?php echo wp_strip_all_tags( wc_price( $gc_min ) ); // phpcs:ignore ?></span>
					<span class="unit">/ <?php echo esc_html( $gc_unit ); ?></span>
				</span>
				<?php if ( $gc_sizes ) : ?><span class="card__sizes"><?php echo esc_html( $gc_sizes ); ?></span><?php endif; ?>
			</div>
		</div>
	</article>
</li>
