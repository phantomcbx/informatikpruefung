<?php
if ( ! defined('ABSPATH') ) exit;

/**
 * Login Redirect Fix (Eduma / LearnPress)
 */
add_filter('login_redirect', function($redirect_to, $request, $user) {

    if ( ! empty($request) ) return $request;

    if ( function_exists('learn_press_get_page_id') ) {
        $pid = learn_press_get_page_id('profile');
        if ( $pid ) return get_permalink($pid);
    }

    return home_url();

}, 999, 3);

add_filter('learn-press/login-redirect', function($redirect, $user){
    if ( function_exists('learn_press_get_page_id') ) {
        $pid = learn_press_get_page_id('profile');
        if ( $pid ) return get_permalink($pid);
    }
    return home_url();
}, 999, 2);

add_filter('thim_default_login_redirect', function(){
    if ( function_exists('learn_press_get_page_id') ) {
        $pid = learn_press_get_page_id('profile');
        if ( $pid ) return get_permalink($pid);
    }
    return home_url();
});
