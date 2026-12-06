<?php
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly
	}
	add_action( 'abpet_details_default_template', function ( $post_id, $form_data = [] ) {
		if ( ! empty( $post_id ) && $post_id > 0 && get_post_type( $post_id ) == ABPET_Function::get_cpt() && ( get_post_status( $post_id ) == 'publish' || is_admin() ) ) {
			$post_infos           = ABPET_Function::get_all_meta( $post_id );
			$form_data['form']    = 'inline';
			$form_data['post_id'] = $post_id;
			$all_dates            = ABPET_Function::date( $post_id );
			$time_infos           = $post_infos['time_infos'] ?? [];
			[ $all_dates, $start_date, $all_times, $start_time ] = ABPET_Function::event_schedule_selection( $all_dates, $time_infos );
			$show_date_list = ABPET_Function::on_off( 'event_date_list' ) && count( ABPET_Function::event_schedule_items( $post_id, $all_dates, $time_infos ) ) > 1;
			$upcoming_date  = '';
			if ( ! empty( $start_date ) ) {
				$upcoming_date = ! empty( $start_time ) ? gmdate( 'Y-m-d H:i', strtotime( $start_date . ' ' . $start_time ) ) : $start_date;
			}
			$form_data['all_dates']    = $all_dates;
			$form_data['all_times']    = $all_times;
			$form_data['start_date']   = $start_date;
			$form_data['start_time']   = $start_time;
			$form_data['session_time'] = $start_time;
			$form_data['event_date']   = $upcoming_date;
			$sale_continue             = $post_infos['sale_continue'] ?? 'on';
			$is_on_sale                = ( $sale_continue === 'on' );
			$location_text             = '';
			if ( ABPET_Function::on_off( 'location' ) && ( $post_infos['display_location'] ?? 'on' ) === 'on' ) {
				$locations = $post_infos['abpet_location'] ?? '';
				if ( ! empty( $locations ) ) {
					$loc_values = array_filter( array_map( 'trim', explode( ',', $locations ) ) );
					$labels     = [];
					foreach ( $loc_values as $loc ) {
						$labels[] = ABPET_Function::location_value( $loc );
					}
					$location_text = implode( ', ', $labels );
				} else {
					$location_text = __( 'Online / TBA', 'abp-event-ticket' );
				}
			}
			$total_capacity = $post_infos['capacity'] ?? 0;
			?>
            <div id="abpet_area" class="abpet_area default_theme">
                <div class="abp_container">
                    <section class="hero_area theme_card grid_400">
						<?php ABPET_Layout::post_thumb( $post_id ); ?>
                        <div class="hero_area_body">
							<?php ABPET_Layout::hero_kicker( $post_infos, $upcoming_date ); ?>
                            <h1 class="abp post_title"><?php ABPET_Layout::title( $post_infos ); ?></h1>
							<?php ABPET_Layout::sub_title( $post_infos ); ?>
                            <div class="_f_wrap_gap_xs">
								<?php ABPET_Layout::capacity( $post_infos );
									ABPET_Layout::category( $post_infos );
									ABPET_Layout::brand( $post_infos );
									ABPET_Layout::organizer( $post_infos, 'publish' );
									ABPET_Layout::location( $post_infos );
								?>
                            </div>
							<?php ABPET_Layout::item_feature( $post_infos['post_feature'] ?? '' );
								ABPET_Layout::description( $post_infos ); ?>
							<?php if ( $show_date_list ) { ?>
                                <div class="abpet_default_schedule">
									<?php do_action( 'abpet_event_schedule_list', $post_id, $all_dates, $time_infos, $start_date, $start_time, 'dropdown' ); ?>
                                </div>
							<?php } ?>
                        </div>
                    </section>
					<?php if ( sizeof( $all_dates ) > 0 ) { ?>
                        <section class="strip_area">
							<?php if ( ! empty( $start_date ) ) { ?>
                                <div class="abp_strip">
                                    <span class="strip_icon far fa-calendar-alt"></span>
                                    <div class="strip_info">
                                        <label class="strip_label"><?php esc_html_e( 'Date', 'abp-event-ticket' ); ?></label>
                                        <h6 class="abp strip_text"><?php echo esc_html( ABPET_Function::date_format( $start_date ) ); ?></h6>
                                    </div>
                                </div>
								<?php if ( ! empty( $start_time ) ) { ?>
                                    <div class="abp_strip">
                                        <span class="strip_icon"><i class="far fa-clock" aria-hidden="true"></i></span>
                                        <div class="strip_info">
                                            <label class="strip_label"><?php esc_html_e( 'Time', 'abp-event-ticket' ); ?></label>
                                            <h6 class="abp strip_text"><?php echo esc_html( ABPET_Function::date_format( $start_date . ' ' . $start_time ) ); ?></h6>
                                        </div>
                                    </div>
								<?php } ?>
							<?php } ?>
							<?php if ( ! empty( $location_text ) ) { ?>
                                <div class="abp_strip">
                                    <span class="strip_icon fas fa-map-marker-alt"></span>
                                    <div class="strip_info">
                                        <label class="strip_label"><?php echo esc_html( ABPET_Function::location_label() ); ?></label>
                                        <h6 class="abp strip_text"><?php echo esc_html( $location_text ); ?></h6>
                                    </div>
                                </div>
							<?php } ?>
							<?php if ( ABPET_Function::on_off( 'display_capacity' ) && ( $post_infos['display_capacity'] ?? 'on' ) === 'on' ) { ?>
                                <div class="abp_strip">
                                    <span class="strip_icon fas fa-users"></span>
                                    <div class="strip_info">
                                        <label class="strip_label"><?php esc_html_e( 'Attendees', 'abp-event-ticket' ); ?></label>
                                        <h6 class="abp strip_text"><?php echo esc_html( $total_capacity > 0 ? $total_capacity : esc_html__( 'Open', 'abp-event-ticket' ) ); ?></h6>
                                    </div>
                                </div>
							<?php } ?>
                        </section>
					<?php } ?>
					<?php ABPET_Layout::the_content( $post_id ); ?>
                    <div class="default_theme_content">
                        <div class="abpet_booking theme_card">
                            <div class="card_head pro">
                                <span class="fas fa-ticket-alt card_head_icon"></span>
                                <div class="card_head_info">
                                    <label class="card_head_label"><?php esc_html_e( 'Booking ?', 'abp-event-ticket' ); ?></label>
                                    <h5 class="abp"><?php esc_html_e( 'Get Tickets', 'abp-event-ticket' ); ?></h5>
                                </div>
                            </div>
                            <div class="card_body">
	                            <?php if ( $is_on_sale ) { ?>
                                    <div class="_f_wrap _fj_between_gap_xs">
			                            <?php ABPET_Layout::start_date( $all_dates, $start_date, $all_times, $time_infos, $post_id, $start_time );
				                            ABPET_Layout::start_time( $form_data ); ?>
                                    </div>
                                    <div class="_divider_xs"></div>
		                            <?php do_action( 'abpet_registration', $post_infos, $form_data );
	                            } else {
		                            ABPET_Layout::layout_warning_info( 'sale_close_msg' );
	                            } ?>
                            </div>
                        </div>
						<?php do_action( 'abpet_timelines', $post_infos['abpet_timeline'] ?? [] ); ?>
						<?php do_action( 'abpet_speakers', $post_infos['speaker'] ?? '' ); ?>
						<?php do_action( 'abpet_faq', $post_infos ); ?>
						<?php do_action( 'abpet_term_condition', $post_infos ); ?>
						<?php do_action( 'abpet_maps', $post_infos ); ?>
                    </div>
	                <?php do_action( 'abpet_slider', ( $post_infos['abpet_slider'] ?? [] ) ); ?>
					<?php do_action( 'abpet_related_item', ( $post_infos['related_item'] ?? '' ), $post_id ); ?>
                </div>
            </div>
			<?php
		}
	}, 10, 2 );