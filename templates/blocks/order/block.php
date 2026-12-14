<?php
    if( function_exists('acf_register_block_type') ):
        acf_register_block_type(array(
            'name' => 'order',
            'title' => 'Commande (meal prep)',
            'description' => 'Formulaire de commande avec calcul du total en direct',
            'category' => 'text',
            'keywords' => array(
            ),
            'post_types' => array(
            ),
            'mode' => 'auto',
            'align' => '',
            'align_content' => NULL,
            'render_callback' => 'cbo_render_order_block',
            'icon' => 'cart',
            'supports' => array(
                'align' => false,
                'mode' => false,
                'multiple' => false,
                'jsx' => false,
                'align_content' => false,
                'anchor' => true,
            ),
            'example' => [
                'attributes' => [
                    'mode' => 'preview',
                    'data' => ['is_example' => true],
                ]
            ]
        ));
    endif;

    /**
     * Rendu du bloc.
     */
    function cbo_render_order_block( $block, $content = '', $is_preview = false, $post_id = 0 ) {

        if ( ! empty( $block['data']['is_example'] ) ) {
            echo '<img src="' . esc_url( get_template_directory_uri() . '/library/img/previews/order.jpg' ) . '" alt="" style="display:block;width:100%;height:auto;">';
            return;
        }

        include get_template_directory() . '/templates/blocks/order/template.php';
    }

    /**
     * Configuration de la commande, envoyée avec le formulaire et signée :
     * le serveur recalcule le total et vérifie les choix sans faire confiance au navigateur.
     *  - people   : nombre maximum de personnes proposé
     *  - formulas : [ { name, price, courses: [ index des services du menu ] } ]
     *  - courses  : menu de la semaine (bloc « Menu de la semaine » de la même page)
     */
    function cbo_order_config() {
        $courses    = cbo_order_menu();
        $slots      = array('starter' => 0, 'main' => 1, 'dessert' => 2); // ordre des services dans le menu
        $config     = array(
            'people'    => max(1, min(12, (int) get_field('order_people_max') ?: 6)),
            'formulas'  => array(),
            'courses'   => $courses,
            'note'      => wp_strip_all_tags((string) get_field('order_note')),
        );

        if( have_rows('order_formulas') ):
            while( have_rows('order_formulas') ): the_row();
                $name = wp_strip_all_tags((string) get_sub_field('formula_name'));
                if( ! $name ):
                    continue;
                endif;

                $included = array();
                foreach ( (array) get_sub_field('formula_courses') as $slot ):
                    if( isset($slots[$slot]) && isset($courses[$slots[$slot]]) ):
                        $included[] = $slots[$slot];
                    endif;
                endforeach;
                sort($included);

                $config['formulas'][] = array(
                    'name'      => $name,
                    'price'     => (float) get_sub_field('formula_price'),
                    'courses'   => $included,
                );
            endwhile;
        endif;

        return $config;
    }

    /**
     * Menu de la semaine : lu dans le premier bloc « Menu de la semaine » (acf/recipe) de la page.
     * Retourne les services ayant au moins un plat : [ { name, dishes: [ { name, desc } ] } ].
     */
    function cbo_order_find_block( $blocks, $name ) {
        foreach ( $blocks as $block ):
            if( $block['blockName'] === $name ):
                return $block;
            endif;
            if( ! empty($block['innerBlocks']) ):
                $found = cbo_order_find_block($block['innerBlocks'], $name);
                if( $found ):
                    return $found;
                endif;
            endif;
        endforeach;
        return null;
    }

    function cbo_order_menu() {
        $post   = get_post();
        $block  = $post ? cbo_order_find_block(parse_blocks($post->post_content), 'acf/recipe') : null;
        if( ! $block || empty($block['attrs']['data']) || ! function_exists('acf_setup_meta') ):
            return array();
        endif;

        $meta_id = 'cbo_order_menu_' . $post->ID;
        acf_setup_meta($block['attrs']['data'], $meta_id);

        $courses = array();
        if( have_rows('recipe_courses', $meta_id) ):
            while( have_rows('recipe_courses', $meta_id) ): the_row();
                $dishes = array();
                if( have_rows('dishes') ):
                    while( have_rows('dishes') ): the_row();
                        $name = wp_strip_all_tags((string) get_sub_field('name'));
                        if( $name ):
                            $dishes[] = array(
                                'name'  => $name,
                                'desc'  => wp_strip_all_tags((string) get_sub_field('description')),
                            );
                        endif;
                    endwhile;
                endif;

                if( $dishes ):
                    $courses[] = array(
                        'name'      => wp_strip_all_tags((string) get_sub_field('course')),
                        'dishes'    => $dishes,
                    );
                endif;
            endwhile;
        endif;

        acf_reset_meta($meta_id);

        return $courses;
    }

    function cbo_order_sign( $json ) {
        return hash_hmac('sha256', $json, wp_salt('nonce'));
    }

    function cbo_order_price( $value ) {
        $value = round((float) $value, 2);
        return '$' . ( floor($value) == $value ? number_format($value, 0, '.', ',') : number_format($value, 2, '.', ',') );
    }

    /**
     * Réception de la commande : en AJAX (JS) ou en envoi classique (sans JS).
     */
    add_action('wp_ajax_cbo_order', 'cbo_order_submit');
    add_action('wp_ajax_nopriv_cbo_order', 'cbo_order_submit');
    add_action('admin_post_cbo_order', 'cbo_order_submit');
    add_action('admin_post_nopriv_cbo_order', 'cbo_order_submit');

    function cbo_order_submit() {
        $is_ajax    = wp_doing_ajax();
        $back       = wp_get_referer() ?: home_url('/');

        $fail = function( $message ) use ( $is_ajax, $back ) {
            if( $is_ajax ):
                wp_send_json_error(array('message' => $message), 400);
            endif;
            wp_safe_redirect(add_query_arg('order', 'error', $back) . '#order');
            exit;
        };

        if( ! isset($_POST['order_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['order_nonce'])), 'cbo_order') ):
            $fail('Your session has expired. Please reload the page and try again.');
        endif;

        // Champ piège : rempli uniquement par les robots
        if( ! empty($_POST['order_website']) ):
            $fail('Your order could not be sent.');
        endif;

        // Anti-doublon : une commande par adresse IP toutes les 30 secondes
        $ip_key = 'cbo_order_' . md5(isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : '');
        if( get_transient($ip_key) ):
            $fail('Your order was just sent. Please wait a moment before sending another one.');
        endif;

        $json   = isset($_POST['order_config']) ? wp_unslash($_POST['order_config']) : '';
        $sig    = isset($_POST['order_sig']) ? sanitize_text_field(wp_unslash($_POST['order_sig'])) : '';
        if( ! $json || ! hash_equals(cbo_order_sign($json), $sig) ):
            $fail('Your order could not be checked. Please reload the page and try again.');
        endif;
        $config     = json_decode($json, true);
        $courses    = ! empty($config['courses']) ? $config['courses'] : array();

        // Personnes : une formule chacune, et un plat par service inclus
        $count      = isset($_POST['order_people']) ? (int) $_POST['order_people'] : 0;
        $formulas   = isset($_POST['order_formula']) && is_array($_POST['order_formula']) ? wp_unslash($_POST['order_formula']) : array();
        $posted     = isset($_POST['order_menu']) && is_array($_POST['order_menu']) ? wp_unslash($_POST['order_menu']) : array();

        if( $count < 1 || $count > $config['people'] ):
            $fail('Please choose how many people are eating.');
        endif;

        $people = array();
        $total  = 0;
        for ( $p = 0; $p < $count; $p++ ):
            $f = isset($formulas[$p]) ? (int) $formulas[$p] : -1;
            if( ! isset($config['formulas'][$f]) ):
                $fail('Please choose a formula for every person.');
            endif;
            $formula    = $config['formulas'][$f];
            $dishes     = array();

            // Sans JS, pas de choix de plats envoyé : le client précise dans ses notes
            if( $posted ):
                foreach ( $formula['courses'] as $c ):
                    $d = isset($posted[$p][$c]) ? (int) $posted[$p][$c] : -1;
                    if( ! isset($courses[$c]['dishes'][$d]) ):
                        $fail('Please choose a dish for every course.');
                    endif;
                    $dishes[$c] = $d;
                endforeach;
            endif;

            $people[]   = array('formula' => $formula, 'dishes' => $dishes);
            $total      += $formula['price'];
        endfor;

        $name   = isset($_POST['order_name']) ? sanitize_text_field(wp_unslash($_POST['order_name'])) : '';
        $email  = isset($_POST['order_email']) ? sanitize_email(wp_unslash($_POST['order_email'])) : '';
        $phone  = isset($_POST['order_phone']) ? sanitize_text_field(wp_unslash($_POST['order_phone'])) : '';
        $notes  = isset($_POST['order_notes']) ? sanitize_textarea_field(wp_unslash($_POST['order_notes'])) : '';

        if( ! $name || ! is_email($email) || ! $phone ):
            $fail('Please fill in your name, a valid email and your phone number.');
        endif;

        // Détail par personne (mail boutique + récap client)
        $detail = '';
        foreach ( $people as $p => $person ):
            $detail .= 'Person ' . ( $p + 1 ) . ' — ' . $person['formula']['name'] . ' — ' . cbo_order_price($person['formula']['price']) . "\n";
            foreach ( $person['dishes'] as $c => $d ):
                $detail .= '  ' . $courses[$c]['name'] . ': ' . $courses[$c]['dishes'][$d]['name'] . "\n";
            endforeach;
        endforeach;

        // Quantités par plat, pour la cuisine
        $kitchen = '';
        foreach ( $courses as $c => $course ):
            $lines = '';
            foreach ( $course['dishes'] as $d => $dish ):
                $n = 0;
                foreach ( $people as $person ):
                    $n += ( isset($person['dishes'][$c]) && $person['dishes'][$c] === $d ) ? 1 : 0;
                endforeach;
                $lines .= $n ? '  ' . $n . ' × ' . $dish['name'] . "\n" : '';
            endforeach;
            $kitchen .= $lines ? $course['name'] . "\n" . $lines : '';
        endforeach;

        $body  = "New meal prep order from the website\n\n";
        $body .= 'Name: ' . $name . "\nEmail: " . $email . "\nPhone: " . $phone . "\n";
        $body .= $notes ? 'Notes / allergies: ' . $notes . "\n" : '';
        $body .= "\nTOTAL: " . cbo_order_price($total) . ' — ' . $count . ( $count > 1 ? ' people' : ' person' ) . "\n\n";
        $body .= "BY PERSON\n" . $detail;
        $body .= $kitchen ? "\nDISHES TO PREPARE\n" . $kitchen : '';
        $body .= "\nPage: " . esc_url_raw($back) . "\n";

        $to = get_field('global_email', 'option');
        $to = is_email($to) ? $to : get_option('admin_email');

        $sent = wp_mail(
            $to,
            'New order — ' . $name . ' — ' . cbo_order_price($total),
            $body,
            array('Reply-To: ' . str_replace(array("\r", "\n", '<', '>', '"'), '', $name) . ' <' . $email . '>')
        );

        if( ! $sent ):
            $fail('Your order could not be sent. Please call or email us directly.');
        endif;

        set_transient($ip_key, 1, 30);

        // Récapitulatif HTML envoyé au client (gabarit : templates/emails/order-recap.php)
        $site       = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
        $recap_rows = array();
        foreach ( $people as $p => $person ):
            $dishes = array();
            foreach ( $person['dishes'] as $c => $d ):
                $dishes[$courses[$c]['name']] = $courses[$c]['dishes'][$d]['name'];
            endforeach;
            $recap_rows[] = array(
                'label'     => count($people) > 1 ? 'Person ' . ( $p + 1 ) : 'Your meal',
                'formula'   => $person['formula']['name'],
                'price'     => cbo_order_price($person['formula']['price']),
                'dishes'    => $dishes,
            );
        endforeach;

        ob_start();
        get_template_part('templates/emails/order-recap', null, array(
            'name'      => $name,
            'people'    => $recap_rows,
            'total'     => cbo_order_price($total),
            'notes'     => $notes,
            'note'      => isset($config['note']) ? $config['note'] : '',
            'site'      => $site,
            'phone'     => get_field('global_phone', 'option'),
            'email'     => $to,
            'address'   => get_field('global_adress', 'option'),
        ));
        $recap = ob_get_clean();

        wp_mail(
            $email,
            'Your order is in — ' . $site,
            $recap,
            array('Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $site . ' <' . $to . '>')
        );

        if( $is_ajax ):
            wp_send_json_success(array('total' => cbo_order_price($total)));
        endif;
        wp_safe_redirect(add_query_arg('order', 'sent', $back) . '#order');
        exit;
    }
