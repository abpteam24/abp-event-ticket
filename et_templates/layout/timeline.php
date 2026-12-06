<?php
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly
	}
	add_action( 'abpet_timelines', function ( $infos = [] ) {
		if ( ABPET_Function::on_off( 'timeline' ) && ! empty( $infos ) && is_array( $infos ) ) { ?>
            <section class="timeline_area theme_card">
                <div class="card_head">
                    <span class="fas fa-calendar-check card_head_icon"></span>
                    <div class="card_head_info">
                        <label class="card_head_label"><?php esc_html_e( 'Schedule', 'abp-event-ticket' ); ?></label>
                        <h5 class="abp card_head_title"><?php esc_html_e( 'Event Timeline', 'abp-event-ticket' ); ?></h5>
                    </div>
                </div>
                <div class="card_body">
                    <div class="card_lists">
						<?php foreach ( $infos as $item ) {
							$time  = $item['time'] ?? '';
							$title = $item['title'] ?? '';
							$des   = $item['des'] ?? '';
							if ( ! empty( $title ) ) {
								?>
                                <div class="card_item">
                                    <span class="item_dot"></span>
                                    <div class="card_content">
										<?php if ( ! empty( $time ) ) { ?>
                                            <label class="_color_theme"><span class="far fa-clock"></span><span><?php echo esc_html( $time ); ?></span></label>
										<?php } ?>
                                        <h6 class="abp"><?php echo esc_html( $title ); ?></h6>
										<?php if ( ! empty( $des ) ) { ?>
											<?php echo wp_kses_post( ABPET_Function::format_content( $des ) ); ?>
										<?php } ?>
                                    </div>
                                </div>
							<?php }
						} ?>
                    </div>
                </div>
            </section>
			<?php
		}
	} );