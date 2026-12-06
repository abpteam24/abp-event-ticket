<?php
	if ( ! defined( 'ABSPATH' ) ) {
		exit; // Exit if accessed directly
	}
	add_action( 'abpet_speakers', function ( $sp_ids ) {
		if ( ABPET_Function::on_off( 'speaker' ) && ! empty( $sp_ids ) ) {
			$sp_ids      = array_filter( array_map( 'absint', explode( ',', (string) $sp_ids ) ) );
			$social_data = [ 'twitter' => 'fab fa-twitter', 'linkedin' => 'fab fa-linkedin', 'facebook' => 'fab fa-facebook', 'instagram' => 'fab fa-instagram', ];
			if ( count( $sp_ids ) > 0 ) { ?>
                <section class="speaker_area theme_card">
                    <div class="card_head _fj_between pro">
                        <div class="_gap_xs">
                            <span class="fas fa-microphone-alt card_head_icon"></span>
                            <div class="card_head_info">
                                <label class="card_head_label"><?php esc_html_e( 'Meet the', 'abp-event-ticket' ); ?></label>
                                <h5 class="abp card_head_title"><?php echo esc_html( ABPET_Function::speaker_label() ); ?></h5>
                            </div>
                        </div>
                        <span class="_circle_icon_xs"><?php echo esc_html( count( $sp_ids ) ); ?></span>
                    </div>
                    <div class="card_body">
                        <div class="card_lists">
							<?php foreach ( $sp_ids as $sp_id ) {
								$term        = get_term( absint( $sp_id ), 'abpet_speaker' );
								$meta        = get_term_meta( $term->term_id, '_abpet_speaker_meta', true );
								$meta        = is_array( $meta ) ? $meta : [];
								$image_id    = isset( $meta['photo'] ) ? absint( $meta['photo'] ) : 0;
								$designation = $meta['designation'] ?? '';
								$company     = $meta['company'] ?? '';
								$bio         = $term->description;
								$website     = $meta['website'] ?? '';
								$social      = $meta['social'] ?? [];
								$image_url   = ABPET_Function::get_image_url( '', $image_id );
								$image_url   = $image_url ?: ABPET_BLANK_IMG_URL;
								$link        = get_term_link( $term );
								//echo '<pre>';        print_r($meta);        echo '</pre>';
								?>
                                <div class="card_item">
                                    <div class="card_content">
                                        <div>
                                            <div class="abp_image " data-href="<?php echo esc_url( $link ); ?>">
                                                <img class="_img_control" src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $term->name ); ?>">
                                            </div>
                                        </div>
                                        <div class="speaker_details">
                                            <h5 class="abp _color_navy_blue" data-href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $term->name ); ?></h5>
											<?php if ( '' !== $designation || '' !== $company ) { ?>
                                                <label class="_color_theme">
													<?php echo esc_html( $designation ); ?>
													<?php if ( $company ) { ?>
                                                        <span aria-hidden="true">&bull;</span><?php echo esc_html( $company ); ?>
													<?php } ?>
                                                </label>
											<?php } ?>
											<?php if ( ! empty( $bio ) ) { ?>
												<?php echo wp_kses_post( ABPET_Function::format_content( $bio ) ); ?>
											<?php } ?>
											<?php if ( ! empty( $social ) || '' !== $website ) { ?>
                                                <div class="group_item">
													<?php if ( '' !== $website ) { ?>
                                                        <a class="abp" href="<?php echo esc_url( $website ); ?>" target="_blank" rel="noopener noreferrer" title="<?php echo esc_attr( $website ); ?>"><i class="fas fa-globe" aria-hidden="true"></i></a>
													<?php } ?>
													<?php foreach ( $social as $key => $item ) { ?>
                                                        <a class="<?php echo esc_attr( $key ); ?>" href="<?php echo esc_url( $item ); ?>" target="_blank" rel="noopener noreferrer" title="<?php echo esc_attr( $key ); ?>"><i class="<?php echo esc_attr( $social_data[ $key ] ?? '' ); ?>" aria-hidden="true"></i></a>
													<?php } ?>
                                                </div>
											<?php } ?>
                                        </div>
                                    </div>
                                </div>
							<?php } ?>
                        </div>
                    </div>
                </section>
				<?php
			}
		}
	} );