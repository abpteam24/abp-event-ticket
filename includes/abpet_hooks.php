<?php
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly
	}
	if ( ! class_exists( 'ABPET_Hooks' ) ) {
		class ABPET_Hooks {
			public function __construct() {
				add_action( 'abpet_load_details_template', [ $this, 'details_template' ] );
				add_action( 'abpet_search_form', [ $this, 'search_form' ], 10, 2 );
				add_action( 'abpet_post_filter', [ $this, 'post_filter' ], 10, 2 );
				add_action( 'abpet_ticket_type', [ $this, 'ticket_type' ], 10, 3 );
				add_action( 'abpet_sp_type', [ $this, 'sp_type' ], 10, 3 );
				add_action( 'abpet_registration', [ $this, 'registration' ], 10, 2 );
				add_action( 'abpet_additional', [ $this, 'additional' ], 10, 2 );
				add_action( 'abpet_client_form', [ $this, 'client_form' ], 10, 2 );
				add_action( 'abpet_pagination', [ $this, 'pagination' ] );
				add_action( 'abpet_display_cart_item', [ $this, 'display_cart_item' ] );
				add_action( 'abpet_faq', [ $this, 'faq' ], 10, 2 );
				add_action( 'abpet_term_condition', [ $this, 'term_condition' ], 10, 2 );
				add_action( 'abpet_related_item', [ $this, 'related_item' ], 10, 2 );
				add_action( 'abpet_slider', [ $this, 'slider' ], 10, 3 );
				add_action( 'abpet_slider_popup', [ $this, 'slider_popup' ], 10, 3 );
				add_action( 'abpet_event_schedule_list', [ $this, 'event_schedule_list' ], 10, 6 );
			}
			public function details_template( $post_id ): void {
				require_once ABPET_Function::details_template_path( $post_id );
				$template_name = sanitize_key( ABPET_Function::get_post_info( $post_id, 'abpet_template', 'default' ) );
				$template_name = in_array( $template_name, [ 'default', 'light', 'modern' ], true ) ? $template_name : 'default';
				do_action( 'abpet_details_' . $template_name . '_template', $post_id );
			}
			public function search_form( $post_infos = [] ): void {
				include_once ABPET_Function::template_path( 'layout/search_form.php' );
				do_action( 'abpet_search_form_template', $post_infos );
			}
			public function post_filter( $params = [] ): void {
				include_once ABPET_Function::template_path( 'layout/post_filter.php' );
				do_action( 'abpet_post_filter_template', $params );
			}
			public function ticket_type( $post_infos, $form_data = [] ): void {
				include_once ABPET_Function::template_path( 'layout/ticket_type.php' );
				do_action( 'abpet_ticket_type_template', $post_infos, $form_data );
			}
			public function sp_type( $post_infos, $form_data = [] ): void {
				include_once ABPET_Function::template_path( 'layout/sp_type.php' );
				do_action( 'abpet_sp_type_template', $post_infos, $form_data );
			}
			public function registration( $post_infos = [], $form_data = [] ): void {
				include_once ABPET_Function::template_path( 'layout/registration.php' );
				do_action( 'abpet_registration_template', $post_infos, $form_data );
			}
			public function additional( $post_infos = [] ): void {
				include_once ABPET_Function::template_path( 'layout/additional_services.php' );
				do_action( 'abpet_additional_template', $post_infos );
			}
			public function client_form( $post_infos = [] ): void {
				include_once ABPET_Function::template_path( 'layout/client_form.php' );
				do_action( 'abpet_client_form_template', $post_infos );
			}
			public function pagination( $args ): void {
				include_once ABPET_Function::template_path( 'layout/pagination.php' );
				do_action( 'abpet_pagination_template', $args );
			}
			public function display_cart_item( $cart_item = [] ): void {
				include_once ABPET_Function::template_path( 'layout/display_cart_item.php' );
				do_action( 'abpet_display_cart_item_template', $cart_item );
			}
			public function faq( $post_infos = [], $type = '' ): void {
				include_once ABPET_Function::template_path( 'layout/faq.php' );
				do_action( 'abpet_faq_template', $post_infos, $type );
			}
			public function term_condition( $post_infos = [], $type = '' ): void {
				include_once ABPET_Function::template_path( 'layout/term_condition.php' );
				do_action( 'abpet_term_condition_template', $post_infos, $type );
			}
			public function related_item( $related_item = '', int $current_post_id = 0 ): void {
				include_once ABPET_Function::template_path( 'layout/related_item.php' );
				do_action( 'abpet_related_item_template', $related_item, $current_post_id );
			}
			public function slider( $img_ids = '', $params = [] ): void {
				if ( ! empty( $img_ids ) ) {
					$img_ids      = explode( ',', $img_ids );
					$style        = $params['slider_style'] ?? '';
					$image_column = $params['column'] ?? '';
					$abpet_slider = ABPET_Function::get_option( 'abpet_slider' );
					//echo '<pre>';print_r($abpet_slider);echo '</pre>';
					if ( ! empty( $image_column ) ) {
						$abpet_slider['image_column'] = $image_column;
						$abpet_slider['show_item']    = ( $params['show'] ?? null ) ?: $image_column * 3;
					}
					if ( ! empty( $style ) ) {
						$slider_style = $style == 'gallery' ? 'gallery' : 'slider';
					} else {
						$slider_style = ( $abpet_slider['slider_style'] ?? null ) ?: 'slider';
					}
					include_once ABPET_Function::template_path( 'layout/' . $slider_style . '.php' );
					do_action( 'abpet_' . $slider_style . '_template', $img_ids, $abpet_slider );
				}
			}
			public function slider_popup( $abpet_slider, $img_ids, $popup_id = '#abpet_slider_' ): void {
				include_once ABPET_Function::template_path( 'layout/slider_popup.php' );
				do_action( 'abpet_slider_popup_template', $abpet_slider, $img_ids, $popup_id );
			}
			public function event_schedule_list( int $post_id, array $dates, array $time_infos, string $selected_date = '', string $selected_time = '', string $layout = 'dropdown' ): void {
				$items = ABPET_Function::event_schedule_items( $post_id, $dates, $time_infos );
				if ( ! ABPET_Function::on_off( 'event_date_list' ) || count( $items ) < 2 ) {
					return;
				}
				$is_scroll_layout = 'scroll' === $layout;
				$dropdown_id      = 'abpet-schedule-dropdown-' . $post_id;
				?>
				<?php if ( ! $is_scroll_layout ) : ?>
                    <div class="abpet_schedule_picker">
                    <button class="_btn_theme_xs abpet_schedule_toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $dropdown_id ); ?>">
                        <span class="fas fa-calendar-alt" aria-hidden="true"></span>
						<?php esc_html_e( 'View More Date', 'abp-event-ticket' ); ?>
                    </button>
                    <div id="<?php echo esc_attr( $dropdown_id ); ?>" class="abpet_schedule_dropdown" hidden>
				<?php endif; ?>
                <div class="abpet_schedule_list<?php echo esc_attr( $is_scroll_layout ? ' abpet_schedule_list--scroll' : '' ); ?>">
                    <div class="abpet_schedule_list_heading">
                        <span class="fas fa-calendar-alt" aria-hidden="true"></span>
                        <strong><?php esc_html_e( 'Available Schedule', 'abp-event-ticket' ); ?></strong>
                    </div>
                    <div class="abpet_schedule_list_items">
						<?php foreach ( $items as $item ) : ?>
                            <div class="abpet_event_schedule_day">
								<?php
									$all_times = $item['times'] ?? [];
									if ( ! empty( $all_times ) ) {
										foreach ( $all_times as $time ) :
											$is_active = $item['date'] === $selected_date && $time === $selected_time;
											?>
                                            <a class="abp <?php echo esc_attr( $is_active ? 'is-active' : '' ); ?>" href="<?php echo esc_url( ABPET_Function::event_schedule_url( $post_id, $item['date'], $time ) ); ?>">
                                                <time datetime="<?php echo esc_attr( $item['date'] . 'T' . $time ); ?>"><?php echo esc_html( ABPET_Function::date_format( $item['date'] . ' ' . $time ) ); ?></time>
                                            </a>
										<?php endforeach;
									} else {
										$is_active = $item['date'] === $selected_date;
										?>
                                        <a class="abp <?php echo esc_attr( $is_active ? 'is-active' : '' ); ?>" href="<?php echo esc_url( ABPET_Function::event_schedule_url( $post_id, $item['date'] ) ); ?>">
                                            <time datetime="<?php echo esc_attr( $item['date'] . 'T' ); ?>"><?php echo esc_html( ABPET_Function::date_format( $item['date'] ) ); ?></time>
                                        </a>
										<?php
									} ?>
                            </div>
						<?php endforeach; ?>
                    </div>
                </div>
				<?php if ( ! $is_scroll_layout ) : ?>
                    </div>
                    </div>
				<?php endif; ?>
				<?php
			}
		}
		new ABPET_Hooks();
	}
