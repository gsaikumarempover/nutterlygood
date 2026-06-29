<li <?php wc_product_class( $item_classes . ' ng-farmley-popular-item' ); ?>>
	<?php greenpath_core_template_part( 'plugins/woocommerce/shortcodes/product-list', 'templates/post-info/countdown' ); ?>
	<div class="qodef-e-inner ng-farmley-popular-card">
		<?php if ( has_post_thumbnail() ) { ?>
			<div class="qodef-e-media">
				<?php greenpath_core_template_part( 'plugins/woocommerce/shortcodes/product-list', 'templates/post-info/image', '', $params ); ?>
				<?php greenpath_core_template_part( 'plugins/woocommerce/shortcodes/product-list', 'templates/post-info/link' ); ?>
			</div>
		<?php } ?>
		<div class="qodef-e-content ng-farmley-popular-card__body">
			<?php greenpath_core_template_part( 'plugins/woocommerce/shortcodes/product-list', 'templates/post-info/title', '', $params ); ?>
			<?php
			if ( function_exists( 'nuttergood_farmley_render_popular_product_weight' ) ) {
				nuttergood_farmley_render_popular_product_weight();
			}
			?>
			<div class="ng-farmley-popular-card__foot">
				<?php
				if ( function_exists( 'nuttergood_farmley_render_product_card_price' ) ) {
					nuttergood_farmley_render_product_card_price();
				} else {
					greenpath_core_template_part( 'plugins/woocommerce/shortcodes/product-list', 'templates/post-info/price', '', $params );
				}
				if ( function_exists( 'nuttergood_farmley_render_popular_product_buy_now' ) ) {
					nuttergood_farmley_render_popular_product_buy_now();
				}
				?>
			</div>
		</div>
	</div>
</li>
