<?php
    if (!defined('ABSPATH')) {
        exit;
    }
    add_action('abpet_term_condition_template', function ($post_infos = [], $type = '') {
        if (ABPET_Function::on_off('tc')) {
            $infos = '';
            if (!empty($post_infos) && is_array($post_infos)) {
                $display = $post_infos['display_tc'] ?? 'on';
                $active_global_tc = $post_infos['active_global_tc'] ?? 'on';
                if ($display === 'on') {
                    $infos = ($active_global_tc === 'on') ? ABPET_Function::get_option('abpet_tc', '') : ($post_infos['abpet_tc'] ?? '');
                }
            } elseif ($type === 'global') {
                $infos = ABPET_Function::get_option('abpet_tc', '');
            }
            if (!empty($infos) && is_string($infos)) {
                ?>
                <section class="term_condition theme_card">
                    <div class="card_head">
                        <span class="card_head_icon _fs_h3">🤝</span>
                        <div class="card_head_info">
                            <label class="card_head_label"><?php esc_html_e( 'To be Continue', 'abp-event-ticket' ); ?></label>
                            <h5 class="abp card_head_title"><?php esc_html_e( 'Term & Condition', 'abp-event-ticket' ); ?></h5>
                        </div>
                    </div>
                    <div class="card_body">
	                    <?php echo wp_kses_post( ABPET_Function::format_content( $infos ) ); ?>
                    </div>
                </section>
                <?php
            }
        }
    }, 10, 2);