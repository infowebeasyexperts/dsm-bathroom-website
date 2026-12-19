<?php
defined( 'ABSPATH' ) || exit;

// Theme updates don't trigger after_switch_theme. Initialise once per site.
function dsm_seed_missing_content() {
    if ( get_option( 'dsm_content_seed_complete' ) ) {
        return;
    }
    $defaults = null;
    foreach ( dsm_content_pages() as $page ) {
        $option = 'dsm_content_' . $page;
        if ( null !== get_option( $option, null ) ) {
            continue; // Even an empty array can be an intentional editor reset.
        }
        if ( null === $defaults ) {
            $path = __DIR__ . '/content-defaults.json';
            if ( ! is_readable( $path ) ) {
                return;
            }
            $defaults = json_decode( file_get_contents( $path ), true );
            if ( ! is_array( $defaults ) ) {
                return;
            }
        }
        $values = $defaults[ $page ] ?? null;
        if ( ! is_array( $values ) || ! $values || count( array_filter( $values, 'is_string' ) ) !== count( $values ) ) {
            return;
        }
        if ( ! add_option( $option, $values, '', false ) && null === get_option( $option, null ) ) {
            return;
        }
    }
    add_option( 'dsm_content_seed_complete', 1, '', true );
}
add_action( 'init', 'dsm_seed_missing_content' );

function dsm_content_url( $value ) {
    if ( 0 === strpos( $value, '{{assets}}/' ) ) {
        return trailingslashit( get_theme_file_uri( 'assets' ) ) . substr( $value, strlen( '{{assets}}/' ) );
    }
    if ( 0 === strpos( $value, '{{home}}/' ) ) {
        $path = substr( $value, strlen( '{{home}}/' ) );
        return 0 === strpos( $path, '#' ) ? dsm_section_url( $path ) : home_url( '/' . $path );
    }
    return $value;
}
