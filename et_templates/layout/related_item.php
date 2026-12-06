<?php
	if ( ! defined( 'ABSPATH' ) ) {
		exit;
	}
	add_action( 'abpet_related_item_template', function ( $related_item = '', $current_post_id = 0 ) {
		if ( ABPET_Function::on_off( 'related' ) && ! empty( $related_item ) ) {
			$post_ids = is_array( $related_item ) ? $related_item : explode( ',', (string) $related_item );
			$post_ids = array_values( array_unique( array_filter( array_map( 'absint', $post_ids ) ) ) );
			$post_ids = array_values( array_filter( $post_ids, static function ( $post_id ) use ( $current_post_id ) {
				return $post_id !== absint( $current_post_id ) && get_post_type( $post_id ) === ABPET_Function::get_cpt() && get_post_status( $post_id ) === 'publish';
			} ) );
			if ( empty( $post_ids ) || ! is_array( $post_ids ) ) {
				return;
			}
			$params['all_post'] = $post_ids;
			$params['related']  = 'yes';
            $brand_icon=ABPET_Function::icon();
			?>
            <section class="theme_card related_item_area">
                <div class="card_head _fj_between pro">
                    <div class="_gap_xs">
                        <span class="card_head_icon _fs_h5"><?php ABPET_Layout::image_icon($brand_icon);  ?></span>
                        <div class="card_head_info">
                            <label class="card_head_label"><?php esc_html_e( 'Check More Event', 'abp-event-ticket' ); ?></label>
                            <h5 class="abp card_head_title"><?php esc_html_e( 'Related Event', 'abp-event-ticket' ); ?></h5>
                        </div>
                    </div>
                    <div class="_gap_xs">
                        <h3 class="abp related_prev"><?php ABPET_Static::svg('prev'); ?></h3>
                        <h3 class="abp related_next"><?php ABPET_Static::svg('next'); ?></h3>
                    </div>
                </div>
                <div class="card_body ">
					<?php
						include_once ABPET_Function::template_path( 'list/default.php' );
						do_action( 'abpet_default_template', $params );
					?>
                </div>
            </section>
			<?php
		}
	}, 10, 2 );