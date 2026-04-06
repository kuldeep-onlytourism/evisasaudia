<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

if ( ! defined( 'VISA_SAUDI_ASSET_VERSION' ) ) {
    // Bump this value (e.g. 1.0.0 -> 1.0.1) whenever you want to force-refresh CSS/JS cache.
    define( 'VISA_SAUDI_ASSET_VERSION', '1.0.8' );
}

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );
         
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        $theme_uri = trailingslashit( get_stylesheet_directory_uri() );
        $theme_dir = trailingslashit( get_stylesheet_directory() );
        $asset_version = VISA_SAUDI_ASSET_VERSION;

        wp_enqueue_style( 'chld_thm_cfg_child', $theme_uri . 'style.css', array(), $asset_version );

        if ( is_front_page() || is_page() || is_single() ) {
            wp_enqueue_style( 'dashicons' );
            wp_enqueue_style(
                'visa-saudi-choices',
                'https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css',
                array(),
                $asset_version
            );

            if ( file_exists( $theme_dir . 'static.css' ) ) {
                wp_enqueue_style(
                    'visa-saudi-static',
                    $theme_uri . 'static.css',
                    array( 'chld_thm_cfg_child', 'visa-saudi-choices' ),
                    $asset_version
                );
            }

            wp_enqueue_script(
                'visa-saudi-choices',
                'https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js',
                array(),
                $asset_version,
                true
            );

            if ( file_exists( $theme_dir . 'static.js' ) ) {
                wp_enqueue_script(
                    'visa-saudi-static',
                    $theme_uri . 'static.js',
                    array( 'visa-saudi-choices' ),
                    $asset_version,
                    true
                );
            }
        }
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );

if ( ! function_exists( 'visa_saudi_dequeue_astra_front_page_css' ) ) :
    function visa_saudi_dequeue_astra_front_page_css() {
        if ( ! ( is_front_page() || is_page() || is_single() ) ) {
            return;
        }

        $template_uri = trailingslashit( get_template_directory_uri() );

        wp_dequeue_style( 'astra-theme-css' );
        wp_deregister_style( 'astra-theme-css' );

        global $wp_styles;
        if ( ! ( $wp_styles instanceof WP_Styles ) ) {
            return;
        }

        foreach ( $wp_styles->registered as $handle => $style ) {
            $src = isset( $style->src ) ? (string) $style->src : '';
            if ( $src && false !== strpos( $src, $template_uri ) ) {
                wp_dequeue_style( $handle );
                wp_deregister_style( $handle );
            }
        }
    }
endif;
add_action( 'wp_enqueue_scripts', 'visa_saudi_dequeue_astra_front_page_css', 999 );

if ( ! function_exists( 'visa_saudi_force_theme_templates' ) ) :
    function visa_saudi_force_theme_templates( $template ) {
        if ( is_page() ) {
            $page_template = trailingslashit( get_stylesheet_directory() ) . 'page.php';
            if ( file_exists( $page_template ) ) {
                return $page_template;
            }
        }

        if ( is_single() ) {
            $single_template = trailingslashit( get_stylesheet_directory() ) . 'single.php';
            if ( file_exists( $single_template ) ) {
                return $single_template;
            }
        }

        return $template;
    }
endif;
add_filter( 'template_include', 'visa_saudi_force_theme_templates', 99 );

if ( ! function_exists( 'visa_saudi_is_application_page' ) ) :
    function visa_saudi_is_application_page() {
        return is_page( 'application' );
    }
endif;

if ( ! function_exists( 'visa_saudi_is_success_page' ) ) :
    function visa_saudi_is_success_page() {
        if ( ! is_page() ) {
            return false;
        }

        $queried_object = get_queried_object();
        if ( ! ( $queried_object instanceof WP_Post ) ) {
            return false;
        }

        return has_shortcode( (string) $queried_object->post_content, 'visa_application_thankyou' );
    }
endif;

if ( ! function_exists( 'visa_saudi_is_track_application_page' ) ) :
    function visa_saudi_is_track_application_page() {
        return is_page( array( 'track-application', 'track-your-application' ) );
    }
endif;

if ( file_exists( trailingslashit( get_stylesheet_directory() ) . 'inc/shortcodes.php' ) ) {
    require_once trailingslashit( get_stylesheet_directory() ) . 'inc/shortcodes.php';
}

// END ENQUEUE PARENT ACTION
