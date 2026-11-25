<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function club100_enqueue_assets() {

    $theme_css_path = get_stylesheet_directory() . '/style.css';

    wp_enqueue_style(
        'club100-style',
        get_stylesheet_uri(),
        array(),
        file_exists( $theme_css_path )
            ? filemtime( $theme_css_path )
            : wp_get_theme()->get( 'Version' )
    );

    $global_css_path = get_template_directory() . '/assets/css/global.css';

    wp_enqueue_style(
        'club100-global',
        get_template_directory_uri() . '/assets/css/global.css',
        array( 'club100-style' ),
        file_exists( $global_css_path )
            ? filemtime( $global_css_path )
            : wp_get_theme()->get( 'Version' )
    );
}

add_action( 'wp_enqueue_scripts', 'club100_enqueue_assets' );


function club100_register_block_styles() {

    register_block_style(
        'core/button',
        array(
            'name'  => 'secondary',
            'label' => __( 'Secondary', 'club100' ),
        )
    );

    register_block_style(
        'core/button',
        array(
            'name'  => 'light',
            'label' => __( 'Light', 'club100' ),
        )
    );

    register_block_style(
        'core/group',
        array(
            'name'  => 'club100-card',
            'label' => __( 'Club100 Card', 'club100' ),
        )
    );
}

add_action( 'init', 'club100_register_block_styles' );

/**
 * Club100 favicon.
 */
function club100_favicon() {
	$icon = get_template_directory_uri()
		. '/assets/images/club100-logo/club100-favicon-512.png';

	echo '<link rel="icon" type="image/png" sizes="512x512" href="' . esc_url( $icon ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $icon ) . '">' . "\n";
}

add_action( 'wp_head', 'club100_favicon' );
add_action( 'admin_head', 'club100_favicon' );

add_theme_support( 'title-tag' );

require_once get_template_directory() . '/inc/seo.php';

/** Club100 Self trial marketing visibility — browser-side only, never an entitlement. */
function club100_enqueue_self_trial_offer() {
    if ( ! is_front_page() && ! is_page( 'ways-to-train' ) ) {
        return;
    }
    $base = get_template_directory();
    $uri  = get_template_directory_uri();
    $css  = '/assets/css/self-trial-offer.css';
    $js   = '/assets/js/self-trial-offer.js';
    wp_enqueue_style('club100-self-trial-offer', $uri . $css, array('club100-global'), filemtime($base . $css));
    wp_enqueue_script('club100-self-trial-offer', $uri . $js, array(), filemtime($base . $js), true);
    wp_add_inline_script('club100-self-trial-offer', 'window.club100TrialOfferConfig = ' . wp_json_encode(array(
        'isHome' => is_front_page(),
        'pwaUrl' => 'https://app.club100.fit/register?next=%2Ffree-assessment',
    )) . ';', 'before');
}
add_action('wp_enqueue_scripts', 'club100_enqueue_self_trial_offer');

/** Homepage platform assets. */
function club100_enqueue_home_platform() {
    if ( ! is_front_page() ) { return; }
    $base = get_template_directory();
    $uri = get_template_directory_uri();
    wp_enqueue_style( 'club100-home-platform', $uri . '/assets/css/home-platform.css', array('club100-global'), filemtime($base . '/assets/css/home-platform.css') );
    wp_enqueue_script( 'club100-home-platform', $uri . '/assets/js/home-platform.js', array(), filemtime($base . '/assets/js/home-platform.js'), true );
}
add_action( 'wp_enqueue_scripts', 'club100_enqueue_home_platform' );

require_once get_template_directory() . '/inc/program-directory.php';

/** Fitness landing page assets. */
function club100_enqueue_fitness_landing() {
    if ( ! is_page('fitness') ) { return; }
    $path = '/assets/css/fitness-landing.css';
    wp_enqueue_style('club100-fitness-landing', get_template_directory_uri() . $path, array('club100-global'), filemtime(get_template_directory() . $path));
}
add_action('wp_enqueue_scripts', 'club100_enqueue_fitness_landing');
