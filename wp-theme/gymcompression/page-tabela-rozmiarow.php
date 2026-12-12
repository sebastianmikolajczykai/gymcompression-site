<?php
/**
 * Template Name: Tabela rozmiarów (Gym Compression)
 * Tabela rozmiarów i kalkulator z prototypu (inc/sizes.html). Treść strony z edytora, jeśli jest, pokazuje się pod tabelą.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div id="primary" class="content-area gc-sizes">
	<?php
	if ( function_exists( 'woocommerce_breadcrumb' ) ) {
		woocommerce_breadcrumb();
	}
	echo file_get_contents( GC_DIR . '/inc/sizes.html' ); // phpcs:ignore -- statyczny HTML motywu
	while ( have_posts() ) {
		the_post();
		if ( trim( get_the_content() ) ) {
			echo '<div class="wrap prose" style="margin-top:2rem">';
			the_content();
			echo '</div>';
		}
	}
	?>
</div>
<?php
get_footer();
