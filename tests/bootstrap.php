<?php
/**
 * PHPUnit bootstrap file
 */

// Composer autoloader must be loaded before WP_PHPUNIT__DIR will be available
require_once dirname( __DIR__ ) . '/vendor/autoload.php';

// Le même simulacre WordPress sert au noyau et aux tests des réglages Gratuité.
if ( ! function_exists( 'get_option' ) ) {
    function get_option( $name, $default = null ) {
        if ( 'configuration_orgues-nouvelles_numeros_on' === $name ) {
            return $GLOBALS['numeros'];
        }
        return $GLOBALS['on_gratuite_test_options'][ $name ] ?? $default;
    }
}

// Load the plugin core file
require_once dirname( __DIR__ ) . '/includes/core/orgues-nouvelles.php';
