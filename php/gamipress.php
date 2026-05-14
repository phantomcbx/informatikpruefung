<?php
if ( ! defined('ABSPATH') ) exit;

/* ============================================================
   GamiPress – zentral (Informatik-Pruefung.de)
   Punkte-Typ-Slug: "punkt"
   ============================================================ */

if ( ! defined('IP_POINTS_TYPE') ) {
    define('IP_POINTS_TYPE', 'punkt');
}

/* ------------------------------------------------------------
   Basic AJAX helpers
------------------------------------------------------------ */

function ip_ajax_require_login() : int {
    if ( ! is_user_logged_in() ) {
        wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
    }
    return get_current_user_id();
}

function ip_ajax_verify_nonce_field( string $field, string $action ) : void {
    $nonce = isset($_POST[$field]) ? sanitize_text_field( wp_unslash($_POST[$field]) ) : '';
    if ( empty($nonce) || ! wp_verify_nonce($nonce, $action) ) {
        wp_send_json_error(['message' => 'Ungültige Anfrage / Nonce'], 403);
    }
}

function ip_post_int( string $key, int $default = 0 ) : int {
    return isset($_POST[$key]) ? (int) $_POST[$key] : $default;
}

function ip_post_text( string $key, string $default = '' ) : string {
    return isset($_POST[$key]) ? sanitize_text_field( wp_unslash($_POST[$key]) ) : $default;
}

/* ------------------------------------------------------------
   GamiPress helpers
------------------------------------------------------------ */

function ip_gamipress_require_points_type() : string {
    if ( ! function_exists('gamipress_get_points_type') ) {
        wp_send_json_error(['message' => 'GamiPress nicht verfügbar (gamipress_get_points_type fehlt)'], 500);
    }
    if ( ! gamipress_get_points_type(IP_POINTS_TYPE) ) {
        wp_send_json_error(['message' => "Punkttyp '" . IP_POINTS_TYPE . "' existiert nicht."], 400);
    }
    return IP_POINTS_TYPE;
}

function ip_gamipress_deduct_points( int $user_id, int $amount, string $type, array $log_args ) : bool {
    if ( function_exists('gamipress_deduct_points_to_user') ) {
        return (bool) gamipress_deduct_points_to_user($user_id, $amount, $type, $log_args);
    }
    if ( function_exists('gamipress_subtract_user_points') ) {
        return (bool) gamipress_subtract_user_points($user_id, $amount, $type, $log_args);
    }
    if ( function_exists('gamipress_award_points_to_user') ) {
        return (bool) gamipress_award_points_to_user($user_id, -$amount, $type, $log_args);
    }
    return false;
}

function ip_gamipress_floor_deduct_amount( int $user_id, int $amount, string $type ) : int {
    if ( ! function_exists('gamipress_get_user_points') ) return $amount;
    $current = (int) gamipress_get_user_points($user_id, $type);
    return min($amount, max(0, $current));
}

function ip_once_guard( int $user_id, string $meta_key ) : void {
    if ( get_user_meta($user_id, $meta_key, true) ) {
        wp_send_json_error(['message' => 'Bereits gebucht'], 409);
    }
}

function ip_points_apply_once(
    int $user_id,
    string $meta_key,
    int $amount,
    string $desc,
    bool $floor_zero = true
) : void {
    ip_once_guard($user_id, $meta_key);

    $type = ip_gamipress_require_points_type();

    if ( $amount === 0 ) {
        wp_send_json_error(['message' => 'Ungültige Punkte (0)'], 400);
    }

    if ( ! function_exists('gamipress_award_points_to_user') ) {
        wp_send_json_error(['message' => 'GamiPress award nicht verfügbar'], 500);
    }

    $log_args = ['description' => $desc];

    if ( $amount > 0 ) {
        $ok = (bool) gamipress_award_points_to_user($user_id, $amount, $type, $log_args);
    } else {
        $deduct = abs($amount);
        if ( $floor_zero ) {
            $deduct = ip_gamipress_floor_deduct_amount($user_id, $deduct, $type);
            if ( $deduct <= 0 ) {
                update_user_meta($user_id, $meta_key, time());
                return;
            }
        }
        $ok = ip_gamipress_deduct_points($user_id, $deduct, $type, $log_args);
    }

    if ( ! $ok ) {
        wp_send_json_error(['message' => 'Punkte konnten nicht verbucht werden'], 500);
    }

    update_user_meta($user_id, $meta_key, time());
}

/* ------------------------------------------------------------
   Nonce Shortcodes
------------------------------------------------------------ */

add_action('init', function () {

    // SQL Island
    add_shortcode('sqlisland_nonce', function () {
        if ( ! is_user_logged_in() ) return '';
        return '<span id="sqlisland-nonce" data-nonce="' . esc_attr( wp_create_nonce('sqlisland_reward') ) . '" data-user-id="' . get_current_user_id() . '" style="display:none"></span>';
    });

    add_shortcode('sqlisland_nonce_l2', function () {
        if ( ! is_user_logged_in() ) return '';
        return '<span id="sqlisland-nonce-l2" data-nonce="' . esc_attr( wp_create_nonce('sqlisland_reward_l2') ) . '" data-user-id="' . get_current_user_id() . '" style="display:none"></span>';
    });

    // Netzsim
    add_shortcode('netzsim_nonce', function () {
        if ( ! is_user_logged_in() ) return '';
        return '<div id="netzsim-nonce" data-nonce="' . esc_attr( wp_create_nonce('netzsim_reward_nonce') ) . '" data-user-id="' . get_current_user_id() . '" style="display:none"></div>';
    });

    // Firewall Trainer
    add_shortcode('fw_nonce', function () {
        if ( ! is_user_logged_in() ) return '';
        return '<div id="fw-nonce" data-nonce="' . esc_attr( wp_create_nonce('fw_reward') ) . '" data-user-id="' . get_current_user_id() . '" style="display:none"></div>';
    });

    // Hold-the-Button
    add_shortcode('holdbtn_nonce', function () {
        if ( ! is_user_logged_in() ) return '';
        return '<span class="ip-hold-nonce" data-nonce="' . esc_attr( wp_create_nonce('ip_hold_button_result') ) . '" style="display:none"></span>';
    });

    // ── NEU: Ticket Tactician ──────────────────────────────
    add_shortcode('sdesk_nonce', function () {
        if ( ! is_user_logged_in() ) return '';
        return '<span id="sdesk-nonce" data-nonce="' . esc_attr( wp_create_nonce('sdesk_reward') ) . '" data-user-id="' . get_current_user_id() . '" style="display:none"></span>';
    });

    // ── SQL Island Level 3 ────────────────────────────────
    add_shortcode('sqlisland_nonce_l3', function () {
        if ( ! is_user_logged_in() ) return '';
        return '<span id="sqlisland-nonce-l3" data-nonce="' . esc_attr( wp_create_nonce('sqlisland_reward_l3') ) . '" data-user-id="' . get_current_user_id() . '" style="display:none"></span>';
    });

    // ── Skill Tree ─────────────────────────────────────────
    add_shortcode('skilltree_nonce', function () {
        if ( ! is_user_logged_in() ) return '';
        return '<span id="skilltree-nonce" data-nonce="' . esc_attr( wp_create_nonce('skilltree_nonce') ) . '" data-user-id="' . get_current_user_id() . '" style="display:none"></span>';
    });

});

/* ------------------------------------------------------------
   SQL Island – Level 1 & 2
------------------------------------------------------------ */

add_action('wp_ajax_sqlisland_reward', function () {
    $user_id = ip_ajax_require_login();
    ip_ajax_verify_nonce_field('nonce', 'sqlisland_reward');

    // Accept actual score from client, cap 1–500 to prevent abuse
    $pts = 50; // Fixed completion bonus

    ip_points_apply_once($user_id, 'sqlisland_level1_rewarded', $pts, 'SQL Island – Level 1 abgeschlossen (' . $pts . ' P)');
    wp_send_json_success(['message' => $pts . ' Punkte vergeben.']);
});

// Per-task reward – called immediately when each task is solved
add_action('wp_ajax_sqlisland_task_reward', function () {
    $user_id = ip_ajax_require_login();
    ip_ajax_verify_nonce_field('nonce', 'sqlisland_reward'); // reuse same nonce

    $task_num = ip_post_int('task_num', 0);
    if ( $task_num < 1 || $task_num > 50 ) {
        wp_send_json_error(['message' => 'Ungültige Aufgabe'], 400);
    }

    $pts = ip_post_int('pts', 10);
    if ( $pts < 1 || $pts > 200 ) { $pts = 10; }

    $meta_key = 'sqlisland_task_' . $task_num . '_rewarded';
    ip_points_apply_once($user_id, $meta_key, $pts, 'SQL Island – Aufgabe ' . $task_num . ' (+' . $pts . ' P)');
    wp_send_json_success(['message' => $pts . ' P für Aufgabe ' . $task_num]);
});

add_action('wp_ajax_nopriv_sqlisland_task_reward', function () {
    wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
});

add_action('wp_ajax_sqlisland_reward_l2', function () {
    $user_id = ip_ajax_require_login();
    ip_ajax_verify_nonce_field('nonce', 'sqlisland_reward_l2');
    $pts = ip_post_int('pts', 50);
    if ( $pts < 1 || $pts > 800 ) { $pts = 50; }
    ip_points_apply_once($user_id, 'sqlisland_level2_rewarded', $pts, 'SQL Island – Level 2 abgeschlossen (' . $pts . ' P)');
    wp_send_json_success(['message' => $pts . ' Punkte (Level 2) vergeben.']);
});

// Per-task reward for Level 2
add_action('wp_ajax_sqlisland2_task_reward', function () {
    $user_id = ip_ajax_require_login();
    ip_ajax_verify_nonce_field('nonce', 'sqlisland_reward_l2');
    $task_num = ip_post_int('task_num', 0);
    if ( $task_num < 1 || $task_num > 50 ) { wp_send_json_error(['message' => 'Ungültige Aufgabe'], 400); }
    $pts = ip_post_int('pts', 15);
    if ( $pts < 1 || $pts > 300 ) { $pts = 15; }
    $meta_key = 'sqlisland2_task_' . $task_num . '_rewarded';
    ip_points_apply_once($user_id, $meta_key, $pts, 'SQL Island 2 – Aufgabe ' . $task_num . ' (+' . $pts . ' P)');
    wp_send_json_success(['message' => $pts . ' P für Aufgabe ' . $task_num]);
});
add_action('wp_ajax_nopriv_sqlisland2_task_reward', function () {
    wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
});

add_action('wp_ajax_nopriv_sqlisland_reward', function () {
    wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
});
add_action('wp_ajax_nopriv_sqlisland_reward_l2', function () {
    wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
});

/* ------------------------------------------------------------
   Netzsimulator – +20 Punkte je Level (1..50) einmalig pro Level
------------------------------------------------------------ */

add_action('wp_ajax_netzsim_reward', function () {
    $user_id = ip_ajax_require_login();
    ip_ajax_verify_nonce_field('nonce', 'netzsim_reward_nonce');

    $level = ip_post_int('level', 0);
    if ( $level < 1 || $level > 50 ) {
        wp_send_json_error(['message' => 'Ungültiges Level'], 400);
    }

    // Accept pts from client, but cap between 1 and 200 to prevent abuse
    $pts = ip_post_int('pts', 20);
    if ( $pts < 1 || $pts > 200 ) {
        $pts = 20; // fallback to default
    }

    $meta_key = 'netzsim_level_' . $level . '_rewarded';
    ip_points_apply_once($user_id, $meta_key, $pts, 'Netzwerksimulator – Level ' . $level . ' (' . $pts . ' P)');
    wp_send_json_success(['message' => '+' . $pts . ' Punkte gebucht (Level ' . $level . ')']);
});

// Returns which Netzwerk-Simulator levels the current user has completed
add_action('wp_ajax_netzsim_get_done', function () {
    $user_id = ip_ajax_require_login();
    ip_ajax_verify_nonce_field('nonce', 'netzsim_reward_nonce'); // reuse same nonce

    $completed = [];
    for ( $lvl = 1; $lvl <= 50; $lvl++ ) {
        if ( get_user_meta($user_id, 'netzsim_level_' . $lvl . '_rewarded', true) ) {
            $completed[] = $lvl;
        }
    }
    wp_send_json_success(['levels' => $completed]);
});

add_action('wp_ajax_nopriv_netzsim_reward', function () {
    wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
});

add_action('wp_ajax_nopriv_netzsim_get_done', function () {
    wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
});

/* ------------------------------------------------------------
   Firewall Trainer – +5 je Ticket einmalig
------------------------------------------------------------ */

add_action('wp_ajax_fw_reward', function () {
    $user_id = ip_ajax_require_login();
    ip_ajax_verify_nonce_field('nonce', 'fw_reward');

    $ticket = ip_post_text('ticket', '');
    if ( $ticket === '' ) {
        wp_send_json_error(['message' => 'missing-ticket'], 400);
    }

    $meta_key = '_fw_ticket_rewarded_' . $ticket;
    ip_points_apply_once($user_id, $meta_key, 5, 'Firewall-Ticket #' . $ticket . ' gelöst');
    wp_send_json_success(['awarded' => 5, 'ticket' => $ticket]);
});

add_action('wp_ajax_nopriv_fw_reward', function () {
    wp_send_json_error(['message' => 'login-required'], 401);
});

/* ------------------------------------------------------------
   Ticket Tactician – +5 je Ticket einmalig (Level 1)
   AJAX: action=sdesk_reward, POST: nonce, ticket
   Shortcode auf der Seite: [sdesk_nonce]
------------------------------------------------------------ */

add_action('wp_ajax_sdesk_reward', function () {
    $user_id = ip_ajax_require_login();
    ip_ajax_verify_nonce_field('nonce', 'sdesk_reward');

    $ticket = ip_post_text('ticket', '');
    if ( $ticket === '' ) {
        wp_send_json_error(['message' => 'missing-ticket'], 400);
    }

    $meta_key = '_sdesk_ticket_rewarded_' . $ticket;
    ip_points_apply_once($user_id, $meta_key, 5, 'Ticket Tactician – Ticket #' . $ticket . ' gelöst');
    wp_send_json_success(['awarded' => 5, 'ticket' => $ticket]);
});

add_action('wp_ajax_nopriv_sdesk_reward', function () {
    wp_send_json_error(['message' => 'login-required'], 401);
});

/* ------------------------------------------------------------
   Skill Tree – gibt Completion-Status aller 4 Spiele zurück
------------------------------------------------------------ */

add_action('wp_ajax_skilltree_get_status', function () {
    $user_id = ip_ajax_require_login();
    ip_ajax_verify_nonce_field('nonce', 'skilltree_nonce');

    // Get GamiPress points if available
    $points = 0;
    if ( function_exists( 'gamipress_get_user_points' ) ) {
        $points = (int) gamipress_get_user_points( $user_id );
    }

    wp_send_json_success([
        'sql_done'  => (bool) get_user_meta($user_id, 'sqlisland_level1_rewarded', true),
        'sql2_done' => (bool) get_user_meta($user_id, 'sqlisland_level2_rewarded', true),
        'sql3_done' => (bool) get_user_meta($user_id, 'sqlisland_level3_rewarded', true),
        'netz_done' => (bool) get_user_meta($user_id, 'netzsim_level_1_rewarded', true),
        'fw_done'   => (bool) get_user_meta($user_id, '_fw_ticket_rewarded_1', true),
        'tt_done'   => (bool) get_user_meta($user_id, '_sdesk_ticket_rewarded_1', true),
        'points'    => $points,
    ]);
});

add_action('wp_ajax_nopriv_skilltree_get_status', function () {
    wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
});


// SQL Island Level 3
add_action('wp_ajax_sqlisland_reward_l3', function () {
    $user_id = ip_ajax_require_login();
    ip_ajax_verify_nonce_field('nonce', 'sqlisland_reward_l3');
    $pts = ip_post_int('pts', 50);
    if ( $pts < 1 || $pts > 1200 ) { $pts = 50; }
    ip_points_apply_once($user_id, 'sqlisland_level3_rewarded', $pts, 'SQL Island – Level 3 abgeschlossen (' . $pts . ' P)');
    wp_send_json_success(['message' => $pts . ' Punkte (Level 3) vergeben.']);
});
add_action('wp_ajax_sqlisland3_task_reward', function () {
    $user_id = ip_ajax_require_login();
    ip_ajax_verify_nonce_field('nonce', 'sqlisland_reward_l3');
    $task_num = ip_post_int('task_num', 0);
    if ( $task_num < 1 || $task_num > 50 ) { wp_send_json_error(['message' => 'Ungültige Aufgabe'], 400); }
    $pts = ip_post_int('pts', 20);
    if ( $pts < 1 || $pts > 400 ) { $pts = 20; }
    ip_points_apply_once($user_id, 'sqlisland3_task_' . $task_num . '_rewarded', $pts, 'SQL Island 3 – Aufgabe ' . $task_num . ' (+' . $pts . ' P)');
    wp_send_json_success(['message' => $pts . ' P für Aufgabe ' . $task_num]);
});
add_action('wp_ajax_nopriv_sqlisland_reward_l3',     function(){ wp_send_json_error(['message'=>'Nicht eingeloggt'],401); });
add_action('wp_ajax_nopriv_sqlisland3_task_reward',  function(){ wp_send_json_error(['message'=>'Nicht eingeloggt'],401); });

/* ------------------------------------------------------------
   Bug Report – sendet E-Mail an frederik@informatik-pruefung.de
   Kein Login erforderlich (auch Gäste können Bugs melden)
------------------------------------------------------------ */

add_action('wp_ajax_ip_bug_report',        'ip_handle_bug_report');
add_action('wp_ajax_nopriv_ip_bug_report', 'ip_handle_bug_report');

function ip_handle_bug_report() {
    // Rate limiting: max 5 reports per session via transient (no IP stored)
    session_start();
    $session_key = 'ip_bugrep_' . md5(session_id());
    $count  = (int) get_transient($session_key);
    if ( $count >= 5 ) {
        wp_send_json_error(['message' => 'Zu viele Anfragen – bitte warte eine Stunde.'], 429);
    }
    set_transient($session_key, $count + 1, HOUR_IN_SECONDS);

    $message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
    $game    = sanitize_text_field( wp_unslash( $_POST['game']    ?? 'Unbekannt' ) );
    $url     = esc_url_raw( wp_unslash( $_POST['url']     ?? '' ) );

    if ( empty($message) || strlen($message) < 5 ) {
        wp_send_json_error(['message' => 'Nachricht zu kurz.'], 400);
    }

    $user     = is_user_logged_in() ? wp_get_current_user() : null;
    $user_str = $user ? $user->display_name . ' (ID ' . $user->ID . ')' : 'Nicht eingeloggt';

    $subject = '[Bug Report] ' . $game;
    $body    = "Ein Bug wurde gemeldet:\n\n"
             . "Spiel:   {$game}\n"
             . "URL:     {$url}\n"
             . "User:    {$user_str}\n"
             . "Zeit:    " . current_time('mysql') . "\n\n"
             . "Nachricht:\n{$message}\n";

    $sent = wp_mail(
        'frederik@informatik-pruefung.de',
        $subject,
        $body,
        ['Content-Type: text/plain; charset=UTF-8', 'From: informatik-pruefung.de <noreply@informatik-pruefung.de>']
    );

    if ( $sent ) {
        wp_send_json_success(['message' => 'Gesendet.']);
    } else {
        wp_send_json_error(['message' => 'E-Mail konnte nicht gesendet werden.'], 500);
    }
}

add_action('wp_ajax_click_challenge_result', function () {
    $user_id = ip_ajax_require_login();

    $result = ip_post_text('result', '');
    if ( $result !== 'win' && $result !== 'lose' ) {
        wp_send_json_error(['message' => 'Ungültiges Ergebnis'], 400);
    }

    $meta_key = 'click_challenge_done';
    $amount = ($result === 'win') ? 50 : -30;
    $desc   = ($result === 'win') ? 'Klick-Challenge gewonnen' : 'Klick-Challenge verloren';

    ip_points_apply_once($user_id, $meta_key, $amount, $desc);
    wp_send_json_success(['message' => 'Punkte verbucht', 'result' => $result, 'points' => $amount]);
});

add_action('wp_ajax_nopriv_click_challenge_result', function () {
    wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
});

/* ------------------------------------------------------------
   Hold-the-Button – Punkte buchen
------------------------------------------------------------ */

add_action('wp_ajax_ip_hold_button_result', function () {
    $user_id = ip_ajax_require_login();
    ip_ajax_verify_nonce_field('nonce', 'ip_hold_button_result');

    $points  = ip_post_int('points', 0);
    $held_ms = ip_post_int('held_ms', 0);
    $diff_ms = ip_post_int('diff_ms', 0);

    if ( $points === 0 ) {
        wp_send_json_error(['message' => 'Ungültige Punkte (0)'], 400);
    }

    $meta_key = 'hold_button_done';
    $desc = 'Hold-the-Button: ' . $held_ms . 'ms (diff ' . $diff_ms . 'ms)';

    ip_points_apply_once($user_id, $meta_key, $points, $desc);
    wp_send_json_success([
        'message'     => 'Punkte verbucht',
        'points_type' => IP_POINTS_TYPE,
        'points'      => $points,
        'held_ms'     => $held_ms,
        'diff_ms'     => $diff_ms,
    ]);
});

add_action('wp_ajax_nopriv_ip_hold_button_result', function () {
    wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
});

/* ------------------------------------------------------------
   VPN Ninja – einmalig -20 Punkte
------------------------------------------------------------ */

add_action('wp_ajax_vpn_ninja_attack', function () {
    $user_id  = ip_ajax_require_login();
    $meta_key = 'vpn_ninja_attack_given';
    ip_points_apply_once($user_id, $meta_key, -20, 'VPN – Network Ninja (Niederlage)');
    wp_send_json_success(['message' => '-20 Punkte durch VPN-Ninja verbucht.']);
});

add_action('wp_ajax_nopriv_vpn_ninja_attack', function () {
    wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
});

/* ------------------------------------------------------------
   Combat Punkte (Sieg/Niederlage) – einmalig pro Kampf
------------------------------------------------------------ */

add_action('wp_ajax_give_points_for_combat', function () {
    $user_id = ip_ajax_require_login();

    if ( get_user_meta($user_id, 'combat_points_given', true) ) {
        wp_send_json_error(['message' => 'Punkte wurden bereits vergeben.'], 409);
    }

    $punkte = ip_post_int('punkte', 0);
    if ( $punkte === 0 ) {
        wp_send_json_error(['message' => 'Keine Punkte angegeben.'], 400);
    }

    $type = ip_gamipress_require_points_type();
    $desc = ($punkte > 0) ? 'Network Ninja (Sieg)' : 'Network Ninja (Niederlage)';
    $log_args = ['description' => $desc];

    if ( $punkte > 0 ) {
        $ok = (bool) gamipress_award_points_to_user($user_id, $punkte, $type, $log_args);
    } else {
        $ok = ip_gamipress_deduct_points($user_id, abs($punkte), $type, $log_args);
    }

    if ( ! $ok ) {
        wp_send_json_error(['message' => 'Punkte konnten nicht verbucht werden'], 500);
    }

    update_user_meta($user_id, 'combat_points_given', 1);
    wp_send_json_success(['message' => "Punkte vergeben: $punkte"]);
});

add_action('wp_ajax_nopriv_give_points_for_combat', function () {
    wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
});

/* ------------------------------------------------------------
   Network Ninja Tippduell – einmalig win +50 / lose -50
------------------------------------------------------------ */

add_action('wp_ajax_network_ninja_duel_result', function () {
    $user_id = ip_ajax_require_login();

    $result = strtolower( trim( ip_post_text('result', '') ) );
    if ( $result !== 'win' && $result !== 'lose' ) {
        wp_send_json_error(['message' => 'Ungültiges Ergebnis: ' . $result], 400);
    }

    $meta_key = 'nn_typing_duel_done';
    $amount   = ($result === 'win') ? 50 : -50;
    $desc     = ($result === 'win') ? 'Tippduell gewonnen' : 'Tippduell verloren';

    ip_points_apply_once($user_id, $meta_key, $amount, $desc);
    wp_send_json_success([
        'user'   => $user_id,
        'result' => $result,
        'points' => $amount,
    ]);
});

add_action('wp_ajax_nopriv_network_ninja_duel_result', function () {
    wp_send_json_error(['message' => 'Nicht eingeloggt'], 401);
});
