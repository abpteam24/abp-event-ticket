<?php
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly
	}
	add_action( 'abpet_maps', function ( $post_infos = [] ) {
		if ( ABPET_Function::on_off( 'google_map' ) && ABPET_Function::on_off( 'location' ) ) {
			$google_map_key = ABPET_Function::get_options( 'abpet_configuration', 'google_map_key', '' );
			$map_mode       = empty( $google_map_key ) ? 'iframe' : 'js';
			$locations      = $post_infos['abpet_location'] ?? '';
			$map_locations  = [];
			if ( ! empty( $locations ) ) {
				$loc_values = array_filter( array_map( 'trim', explode( ',', $locations ) ) );
				foreach ( $loc_values as $loc ) {
					$map_data      = ABPET_Location[ $loc ]['map'] ?? [];
					$map_term_meta = is_numeric( $loc ) ? get_term_meta( (int) $loc, '_abpet_map', true ) : [];
					$map_data      = is_array( $map_term_meta ) && ! empty( $map_term_meta ) ? $map_term_meta : $map_data;
					if ( ! empty( $map_data['lat'] ) && ! empty( $map_data['lng'] ) ) {
						$map_locations[] = [
							'id'      => $loc,
							'label'   => ABPET_Location[ $loc ]['label'] ?? $loc,
							'address' => $map_data['address'] ?? ABPET_Location[ $loc ]['description'] ?? '',
							'lat'     => $map_data['lat'],
							'lng'     => $map_data['lng'],
							'place'   => $map_data['place'] ?? '',
						];
					}
				}
			}
			if ( empty( $map_locations ) ) {
				return;
			}
			if ( $map_mode === 'js' && ! wp_script_is( 'abpet_gmaps', 'enqueued' ) ) {
				// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- External Google Maps API script; version is managed by Google.
				wp_enqueue_script( 'abpet_gmaps', 'https://maps.googleapis.com/maps/api/js?key=' . rawurlencode( $google_map_key ) . '&callback=abpet_gmap_frontend_init', array(), null, true );
			}
			$is_js = $map_mode === 'js';
			?>
            <section class="abpet_map abpet_map_default theme_card">
                <div class="card_head  pro">
                    <div class="_gap_xs">
                        <span class="fas fa-map-marker-alt card_head_icon"></span>
                        <div class="card_head_info">
                            <label class="card_head_label"><?php esc_html_e( 'Find Us', 'abp-event-ticket' ); ?></label>
                            <h5 class="abp card_head_title"><?php echo esc_html( ABPET_Function::location_label() ); ?></h5>
                        </div>
                    </div>
                </div>
                <div class="card_body">
					<?php foreach ( $map_locations as $map_loc ) { ?>
                        <div class="abpet_map_block">
							<?php if ( $is_js ) { ?>
                                <div class="abpet_map_canvas" data-map-lat="<?php echo esc_attr( $map_loc['lat'] ); ?>" data-map-lng="<?php echo esc_attr( $map_loc['lng'] ); ?>" data-map-label="<?php echo esc_attr( $map_loc['label'] ); ?>" data-map-address="<?php echo esc_attr( $map_loc['address'] ); ?>"></div>
							<?php } else { ?>
                                <iframe class="abpet_map_iframe" src="<?php echo esc_url( 'https://maps.google.com/maps?q=' . $map_loc['lat'] . ',' . $map_loc['lng'] . '&z=16&output=embed' ); ?>" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" title="<?php echo esc_attr( $map_loc['label'] ); ?>"></iframe>
							<?php } ?>
							<?php if ( ! empty( $map_loc['address'] ) ) { ?>
                                <div class="abpet_map_address">
                                    <i class="fas fa-map-signs" aria-hidden="true"></i>
                                    <span><?php echo esc_html( $map_loc['address'] ); ?></span>
                                </div>
							<?php } ?>
                        </div>
					<?php } ?>
                </div>
            </section>
			<?php
		}
	} );