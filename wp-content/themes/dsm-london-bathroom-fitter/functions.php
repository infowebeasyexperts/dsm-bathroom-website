<?php

add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
} );

add_action( 'wp_enqueue_scripts', function () {
    $version = wp_get_theme()->get( 'Version' );
    wp_enqueue_style( 'dsm-home', get_theme_file_uri( 'assets/home.css' ), array(), $version );
    wp_enqueue_script( 'dsm-home', get_theme_file_uri( 'assets/home.js' ), array(), $version, true );

    if ( dsm_is_service_request() ) {
        wp_enqueue_style( 'dsm-services', get_theme_file_uri( 'assets/services.css' ), array( 'dsm-home' ), $version );
    }
} );

add_filter( 'pre_get_document_title', function ( $title ) {
    if ( is_front_page() ) {
        return 'London Bathroom Fitter | DSM London Bathroom Fitter';
    }

    return dsm_is_service_request() ? get_the_title() . ' | DSM London Bathroom Fitter' : $title;
} );

add_action( 'wp_head', function () {
    if ( is_front_page() ) {
        echo '<meta name="description" content="Looking for a London bathroom fitter? DSM London Bathroom Fitter provides complete bathroom installation, renovation and refurbishment services across London.">' . "\n";
    } elseif ( dsm_is_service_request() ) {
        echo '<meta name="description" content="Professional bathroom installation, renovation, tiling, shower, wet room, plumbing and finishing services from DSM London Bathroom Fitter across Greater London.">' . "\n";
    }
} );

function dsm_section_url( $section ) {
    return is_front_page() ? $section : home_url( '/' ) . $section;
}

function dsm_is_service_request() {
    return (bool) dsm_requested_service_slug();
}

function dsm_requested_service_slug() {
    $slugs = array( 'bathroom-installation', 'bathroom-renovation', 'bathroom-tiling', 'showers-wet-rooms', 'bathroom-plumbing' );

    if ( is_page( $slugs ) ) {
        return get_post_field( 'post_name', get_queried_object_id() );
    }

    $request_path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
    if ( ! is_string( $request_path ) ) {
        return '';
    }

    foreach ( $slugs as $slug ) {
        if ( preg_match( '#/' . preg_quote( $slug, '#' ) . '/?$#', $request_path ) ) {
            return $slug;
        }
    }

    return '';
}

function dsm_service_url( $slug ) {
    return trailingslashit( home_url( '/' . trim( $slug, '/' ) . '/' ) );
}

// Compatibility for any cached footer markup while links migrate to slugs.
function dsm_services_url( $section = '' ) {
    $map = array( '#installation' => 'bathroom-installation', '#renovation' => 'bathroom-renovation', '#tiling' => 'bathroom-tiling', '#showers' => 'showers-wet-rooms', '#plumbing' => 'bathroom-plumbing' );
    return dsm_service_url( isset( $map[ $section ] ) ? $map[ $section ] : 'bathroom-installation' );
}

add_filter( 'template_include', function ( $template ) {
    $slug = dsm_requested_service_slug();
    if ( $slug ) {
        status_header( 200 );
        return get_theme_file_path( 'page-' . $slug . '.php' );
    }

    return $template;
} );

// Resolve bundled images at render time so imported content works on any domain.
add_filter( 'render_block_core/html', function ( $markup ) {
    $html = new WP_HTML_Tag_Processor( $markup );
    $prefix = 'dsm-theme-assets/';

    while ( $html->next_tag( 'IMG' ) ) {
        $src = $html->get_attribute( 'src' );
        if ( is_string( $src ) && 0 === strpos( $src, $prefix ) ) {
            $file = substr( $src, strlen( $prefix ) );
            if ( preg_match( '/\A[a-z0-9-]+\.(?:jpg|png)(?:\?v=[0-9]+)?\z/i', $file ) ) {
                $html->set_attribute( 'src', get_theme_file_uri( 'assets/' . $file ) );
            }
        }
    }

    return $html->get_updated_html();
} );
