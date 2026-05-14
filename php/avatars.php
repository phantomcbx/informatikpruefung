<?php
if ( ! defined('ABSPATH') ) exit;

/**
 * Avatare: Gravatar deaktivieren, Simple Local Avatar bevorzugen,
 * sonst eigenes Default-Bild.
 */
add_filter('get_avatar_url', function( $url, $id_or_email, $args ) {

    $user = false;

    if ( is_numeric($id_or_email) ) {
        $user = get_user_by('id', absint($id_or_email));
    } elseif ( is_string($id_or_email) ) {
        $user = get_user_by('email', $id_or_email);
    } elseif ( is_object($id_or_email) && ! empty($id_or_email->user_id) ) {
        $user = get_user_by('id', absint($id_or_email->user_id));
    }

    if ( $user ) {
        $avatar = get_user_meta($user->ID, 'simple_local_avatar', true);
        if ( ! empty($avatar['full']) ) {
            return esc_url_raw($avatar['full']);
        }
    }

    return content_url('/uploads/default-avatar.png');
}, 10, 3);
