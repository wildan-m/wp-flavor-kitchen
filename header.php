<?php
/**
 * Theme Header
 *
 * Outputs the <head> section, site header with navigation, and custom logo.
 *
 * @package FlavorKitchen
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" role="banner">
    <div class="container">
        <!-- Logo / Site Title -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
            <?php if ( has_custom_logo() ) : ?>
                <?php
                $logo_id = get_theme_mod( 'custom_logo' );
                echo wp_get_attachment_image( $logo_id, 'full', false, array( 'alt' => get_bloginfo( 'name' ) ) );
                ?>
            <?php endif; ?>
            <span><?php bloginfo( 'name' ); ?></span>
        </a>

        <!-- Mobile Navigation Toggle -->
        <button class="nav-toggle" aria-label="<?php esc_attr_e( 'Toggle navigation', 'flavor-kitchen' ); ?>" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Primary Navigation -->
        <nav class="main-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'flavor-kitchen' ); ?>">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'depth'          => 2,
                'fallback_cb'    => 'fk_fallback_menu',
            ) );
            ?>
        </nav>
    </div>
</header>

<main id="content" role="main">

<?php
/**
 * Fallback navigation if no menu is assigned in the admin.
 */
function fk_fallback_menu() {
    echo '<ul>';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'flavor-kitchen' ) . '</a></li>';

    $pages = array( 'menu', 'about', 'contact', 'reservations' );
    foreach ( $pages as $slug ) {
        $page = get_page_by_path( $slug );
        if ( $page ) {
            echo '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( get_the_title( $page ) ) . '</a></li>';
        }
    }

    echo '</ul>';
}
?>
