<?php
/**
 * Side cart drawer — progress bar, recommendations, burst animation.
 * Scoped to the cart widget only; does not alter global header/footer layout.
 *
 * @package NutterlyGood
 */

if ( ! function_exists( 'nuttergood_farmley_side_cart_milestones' ) ) {
	/**
	 * @return array<int, array{amount:int,label:string,icon:string}>
	 */
	function nuttergood_farmley_side_cart_milestones() {
		return apply_filters(
			'nuttergood_farmley_side_cart_milestones',
			array(
				array(
					'amount' => 899,
					'label'  => __( 'Extra 8% OFF', 'nuttergood' ),
					'icon'   => 'truck',
				),
				array(
					'amount' => 2500,
					'label'  => __( 'Free delivery', 'nuttergood' ),
					'icon'   => 'gift',
				),
			)
		);
	}
}

if ( ! function_exists( 'nuttergood_farmley_side_cart_subtotal' ) ) {
	function nuttergood_farmley_side_cart_subtotal() {
		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			return 0.0;
		}
		return (float) WC()->cart->get_displayed_subtotal();
	}
}

if ( ! function_exists( 'nuttergood_farmley_side_cart_progress_data' ) ) {
	/**
	 * @return array<string, mixed>
	 */
	function nuttergood_farmley_side_cart_progress_data() {
		$milestones = nuttergood_farmley_side_cart_milestones();
		$defaults   = array(
			'milestones'   => $milestones,
			'subtotal'     => 0.0,
			'max'          => ! empty( $milestones ) ? (int) end( $milestones )['amount'] : 2500,
			'percent'      => 0,
			'next'         => ! empty( $milestones ) ? $milestones[0] : null,
			'all_unlocked' => false,
			'item_count'   => 0,
		);

		if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
			return $defaults;
		}

		$subtotal = nuttergood_farmley_side_cart_subtotal();
		$max        = ! empty( $milestones ) ? (int) end( $milestones )['amount'] : 2500;
		$max        = max( 1, $max );
		$percent    = min( 100, ( $subtotal / $max ) * 100 );

		$next = null;
		foreach ( $milestones as $milestone ) {
			if ( $subtotal < (float) $milestone['amount'] ) {
				$next = $milestone;
				break;
			}
		}

		$all_unlocked = null === $next;
		$item_count   = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;

		if ( $all_unlocked ) {
			$percent = 100;
		}

		return compact( 'milestones', 'subtotal', 'max', 'percent', 'next', 'all_unlocked', 'item_count' );
	}
}

if ( ! function_exists( 'nuttergood_farmley_render_side_cart_progress' ) ) {
	function nuttergood_farmley_render_side_cart_progress() {
		if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
			return;
		}

		$data = nuttergood_farmley_side_cart_progress_data();
		?>
		<div class="ng-farmley-sc-progress" data-ng-sc-progress data-percent="<?php echo esc_attr( (string) round( $data['percent'] ) ); ?>">
			<?php if ( $data['all_unlocked'] ) : ?>
				<p class="ng-farmley-sc-progress__msg ng-farmley-sc-progress__msg--done">
					<span aria-hidden="true">🎉</span>
					<?php esc_html_e( 'Congratulations! You unlocked all cart rewards.', 'nuttergood' ); ?>
				</p>
			<?php else : ?>
				<p class="ng-farmley-sc-progress__msg">
					<span aria-hidden="true">🚚</span>
					<?php
					printf(
						/* translators: 1: price remaining, 2: reward label */
						esc_html__( 'Add items worth %1$s more to unlock %2$s', 'nuttergood' ),
						wp_kses_post( wc_price( max( 0, (float) $data['next']['amount'] - $data['subtotal'] ) ) ),
						'<strong>' . esc_html( $data['next']['label'] ) . '</strong>'
					);
					?>
				</p>
			<?php endif; ?>

			<div class="ng-farmley-sc-progress__track" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo esc_attr( (string) round( $data['percent'] ) ); ?>">
				<div class="ng-farmley-sc-progress__fill" data-ng-sc-fill style="width:<?php echo esc_attr( (string) round( $data['percent'] ) ); ?>%"></div>
				<?php foreach ( $data['milestones'] as $milestone ) :
					$marker_pct = min( 100, ( (float) $milestone['amount'] / $data['max'] ) * 100 );
					$reached    = $data['subtotal'] >= (float) $milestone['amount'];
					?>
					<div class="ng-farmley-sc-progress__pin<?php echo $reached ? ' is-on' : ''; ?>" style="left:<?php echo esc_attr( (string) $marker_pct ); ?>%" title="<?php echo esc_attr( wc_price( $milestone['amount'] ) . ' — ' . $milestone['label'] ); ?>">
						<span class="ng-farmley-sc-progress__pin-icon" aria-hidden="true"><?php echo 'gift' === $milestone['icon'] ? '🎁' : '🚚'; ?></span>
						<span class="ng-farmley-sc-progress__pin-label"><?php echo esc_html( $milestone['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>

			<p class="ng-farmley-sc-progress__count">
				<?php
				echo esc_html(
					sprintf(
						/* translators: %d: item count */
						_n( '%d item in cart', '%d items in cart', $data['item_count'], 'nuttergood' ),
						$data['item_count']
					)
				);
				?>
			</p>
		</div>
		<?php
	}
}

if ( ! function_exists( 'nuttergood_farmley_get_side_cart_recommended_ids' ) ) {
	/**
	 * @param int $limit Max products.
	 * @return array<int>
	 */
	function nuttergood_farmley_get_side_cart_recommended_ids( $limit = 4 ) {
		if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
			return array();
		}

		$in_cart = array();
		foreach ( WC()->cart->get_cart() as $item ) {
			$in_cart[] = (int) $item['product_id'];
		}

		$related = array();
		foreach ( array_unique( $in_cart ) as $pid ) {
			$related = array_merge( $related, wc_get_related_products( $pid, 4 ) );
		}

		$related = array_values(
			array_filter(
				array_unique( array_map( 'intval', $related ) ),
				static function ( $id ) use ( $in_cart ) {
					$p = wc_get_product( $id );
					return $p && $p->is_purchasable() && $p->is_in_stock() && ! in_array( $id, $in_cart, true );
				}
			)
		);

		if ( count( $related ) < $limit ) {
			$exclude = array_merge( $in_cart, $related );
			$fallback = wc_get_products(
				array(
					'limit'    => $limit * 2,
					'status'   => 'publish',
					'orderby'  => 'popularity',
					'order'    => 'DESC',
					'exclude'  => $exclude,
					'return'   => 'ids',
				)
			);
			foreach ( $fallback as $fid ) {
				$fid = (int) $fid;
				if ( $fid && ! in_array( $fid, $related, true ) && ! in_array( $fid, $in_cart, true ) ) {
					$related[] = $fid;
				}
				if ( count( $related ) >= $limit ) {
					break;
				}
			}
		}

		return array_slice( $related, 0, $limit );
	}
}

if ( ! function_exists( 'nuttergood_farmley_render_side_cart_recommendations' ) ) {
	function nuttergood_farmley_render_side_cart_recommendations() {
		if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
			return;
		}

		$ids = nuttergood_farmley_get_side_cart_recommended_ids( 6 );
		if ( empty( $ids ) ) {
			return;
		}
		?>
		<section class="ng-farmley-sc-reco" data-ng-sc-reco aria-label="<?php esc_attr_e( 'Recommended products', 'nuttergood' ); ?>">
			<div class="ng-farmley-sc-reco__head">
				<h3 class="ng-farmley-sc-reco__title"><?php esc_html_e( 'Recommended products for you', 'nuttergood' ); ?></h3>
				<div class="ng-farmley-sc-reco__nav" aria-hidden="false">
					<button type="button" class="ng-farmley-sc-reco__btn ng-farmley-sc-reco__prev" aria-label="<?php esc_attr_e( 'Previous products', 'nuttergood' ); ?>">
						<span aria-hidden="true">&#8249;</span>
					</button>
					<button type="button" class="ng-farmley-sc-reco__btn ng-farmley-sc-reco__next" aria-label="<?php esc_attr_e( 'Next products', 'nuttergood' ); ?>">
						<span aria-hidden="true">&#8250;</span>
					</button>
				</div>
			</div>
			<div class="ng-farmley-sc-reco__viewport">
				<div class="ng-farmley-sc-reco__row">
				<?php foreach ( $ids as $product_id ) :
					$product = wc_get_product( $product_id );
					if ( ! $product ) {
						continue;
					}
					?>
					<article class="ng-farmley-sc-reco__item">
						<a class="ng-farmley-sc-reco__img" href="<?php echo esc_url( $product->get_permalink() ); ?>">
							<?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail' ) ); ?>
						</a>
						<div class="ng-farmley-sc-reco__body">
							<h4 class="ng-farmley-sc-reco__name">
								<a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
							</h4>
							<p class="ng-farmley-sc-reco__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
							<?php if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) : ?>
								<a href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
									class="ng-farmley-sc-reco__add add_to_cart_button ajax_add_to_cart"
									data-quantity="1"
									data-product_id="<?php echo esc_attr( (string) $product_id ); ?>"
									aria-label="<?php echo esc_attr( $product->add_to_cart_description() ); ?>">
									<?php esc_html_e( '+ Add', 'nuttergood' ); ?>
								</a>
							<?php else : ?>
								<a class="ng-farmley-sc-reco__add ng-farmley-sc-reco__add--view" href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php esc_html_e( 'View', 'nuttergood' ); ?></a>
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}

if ( ! function_exists( 'nuttergood_farmley_render_side_cart_coupon' ) ) {
	function nuttergood_farmley_render_side_cart_coupon() {
		if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() || ! wc_coupons_enabled() ) {
			return;
		}

		$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#';
		?>
		<div class="ng-farmley-sc-coupon">
			<div class="ng-farmley-sc-coupon__main">
				<span class="ng-farmley-sc-coupon__icon" aria-hidden="true">🏷️</span>
				<p class="ng-farmley-sc-coupon__text">
					<?php
					echo wp_kses_post(
						sprintf(
							/* translators: %s: coupon code */
							__( 'Get 8%% OFF on orders above ₹899 — Code %s', 'nuttergood' ),
							'<strong>SAVER8</strong>'
						)
					);
					?>
				</p>
				<a class="ng-farmley-sc-coupon__apply" href="<?php echo esc_url( $cart_url ); ?>"><?php esc_html_e( 'Apply', 'nuttergood' ); ?></a>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'nuttergood_farmley_get_side_cart_coupon_html' ) ) {
	function nuttergood_farmley_get_side_cart_coupon_html() {
		ob_start();
		nuttergood_farmley_render_side_cart_coupon();
		return ob_get_clean();
	}
}

if ( ! function_exists( 'nuttergood_farmley_get_side_cart_reco_html' ) ) {
	function nuttergood_farmley_get_side_cart_reco_html() {
		ob_start();
		nuttergood_farmley_render_side_cart_recommendations();
		return ob_get_clean();
	}
}

if ( ! function_exists( 'nuttergood_farmley_side_cart_hooks' ) ) {
	function nuttergood_farmley_side_cart_hooks() {
		add_action( 'greenpath_core_action_woocommerce_before_side_area_cart_content', 'nuttergood_farmley_render_side_cart_progress', 12 );
	}
	add_action( 'init', 'nuttergood_farmley_side_cart_hooks', 20 );
}

if ( ! function_exists( 'nuttergood_farmley_side_cart_fragment' ) ) {
	function nuttergood_farmley_side_cart_fragment( $fragments ) {
		if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
			return $fragments;
		}

		ob_start();
		nuttergood_farmley_render_side_cart_progress();
		$fragments['.ng-farmley-sc-progress'] = ob_get_clean();

		ob_start();
		echo '<div class="ng-farmley-sc-reco-slot">';
		nuttergood_farmley_render_side_cart_recommendations();
		echo '</div>';
		$fragments['.ng-farmley-sc-footer .ng-farmley-sc-reco-slot'] = ob_get_clean();

		return $fragments;
	}
	add_filter( 'woocommerce_add_to_cart_fragments', 'nuttergood_farmley_side_cart_fragment', 99 );
}

if ( ! function_exists( 'nuttergood_farmley_side_cart_should_load' ) ) {
	function nuttergood_farmley_side_cart_should_load() {
		return ! is_admin() && class_exists( 'WooCommerce' );
	}
}

if ( ! function_exists( 'nuttergood_farmley_side_cart_assets' ) ) {
	function nuttergood_farmley_side_cart_assets() {
		if ( ! nuttergood_farmley_side_cart_should_load() ) {
			return;
		}

		$dir = get_template_directory();
		$uri = get_template_directory_uri();

		$css = $dir . '/assets/css/farmley-side-cart.css';
		if ( file_exists( $css ) ) {
			wp_enqueue_style(
				'nuttergood-farmley-side-cart',
				$uri . '/assets/css/farmley-side-cart.css',
				array( 'greenpath-core-style' ),
				filemtime( $css )
			);
		}

		if ( wp_script_is( 'gsap', 'registered' ) ) {
			wp_enqueue_script( 'gsap' );
		}

		$js = $dir . '/assets/js/farmley-side-cart.js';
		if ( file_exists( $js ) ) {
			wp_enqueue_script(
				'nuttergood-farmley-side-cart',
				$uri . '/assets/js/farmley-side-cart.js',
				array( 'jquery', 'gsap', 'greenpath-core-script' ),
				filemtime( $js ),
				true
			);

			$data = function_exists( 'WC' ) && WC()->cart && ! WC()->cart->is_empty()
				? nuttergood_farmley_side_cart_progress_data()
				: array( 'percent' => 0 );
			wp_localize_script(
				'nuttergood-farmley-side-cart',
				'ngFarmleySideCart',
				array(
					'percent'     => round( $data['percent'] ),
					'itemCount'   => isset( $data['item_count'] ) ? (int) $data['item_count'] : 0,
					'recoHtml'    => nuttergood_farmley_get_side_cart_reco_html(),
					'couponHtml'  => nuttergood_farmley_get_side_cart_coupon_html(),
					'cartLabel'   => __( 'Your cart', 'nuttergood' ),
				)
			);
		}
	}
	add_action( 'wp_enqueue_scripts', 'nuttergood_farmley_side_cart_assets', 41 );
}
