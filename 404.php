<?php
/**
 * Template: 404 Not Found
 *
 * @package FlavorKitchen
 */

get_header();
?>

<section class="section" style="text-align: center; min-height: 60vh; display: flex; align-items: center; padding-top: calc(var(--header-height) + 4rem);">
    <div class="container">
        <h1 style="font-size: 6rem; color: var(--color-primary); margin-bottom: 0.5rem;">404</h1>
        <h2><?php esc_html_e( 'Page Not Found', 'flavor-kitchen' ); ?></h2>
        <p style="color: var(--color-text-light); max-width: 500px; margin: 1rem auto 2rem;">
            <?php esc_html_e( 'The page you are looking for might have been moved or no longer exists. Let us help you find your way back.', 'flavor-kitchen' ); ?>
        </p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
            <?php esc_html_e( 'Back to Homepage', 'flavor-kitchen' ); ?>
        </a>
    </div>
</section>

<?php get_footer(); ?>
