<?php
/**
 * Theme Footer
 *
 * Renders the site footer with restaurant info, navigation links,
 * opening hours, and social media icons.
 *
 * @package FlavorKitchen
 */
?>
</main><!-- #content -->

<footer class="site-footer" role="contentinfo">
    <div class="container">
        <div class="footer-grid">
            <!-- About Column -->
            <div class="footer-col">
                <h4><?php bloginfo( 'name' ); ?></h4>
                <p><?php bloginfo( 'description' ); ?></p>

                <?php
                $social_links = array(
                    'facebook'  => get_theme_mod( 'fk_facebook' ),
                    'instagram' => get_theme_mod( 'fk_instagram' ),
                    'twitter'   => get_theme_mod( 'fk_twitter' ),
                    'yelp'      => get_theme_mod( 'fk_yelp' ),
                );
                $has_social = array_filter( $social_links );
                ?>

                <?php if ( $has_social ) : ?>
                    <div class="footer-social">
                        <?php foreach ( $has_social as $platform => $url ) : ?>
                            <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( ucfirst( $platform ) ); ?>">
                                <?php echo esc_html( ucfirst( $platform )[0] ); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h4><?php esc_html_e( 'Quick Links', 'flavor-kitchen' ); ?></h4>
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'depth'          => 1,
                    'fallback_cb'    => false,
                ) );
                ?>
            </div>

            <!-- Contact Info -->
            <div class="footer-col">
                <h4><?php esc_html_e( 'Contact', 'flavor-kitchen' ); ?></h4>
                <ul>
                    <?php $phone = get_theme_mod( 'fk_phone', '+1 (555) 123-4567' ); ?>
                    <?php if ( $phone ) : ?>
                        <li><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
                    <?php endif; ?>

                    <?php $email = get_theme_mod( 'fk_email', get_option( 'admin_email' ) ); ?>
                    <?php if ( $email ) : ?>
                        <li><a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></li>
                    <?php endif; ?>

                    <?php
                    $street = get_theme_mod( 'fk_street', '742 Evergreen Terrace' );
                    $city   = get_theme_mod( 'fk_city', 'Springfield' );
                    $state  = get_theme_mod( 'fk_state', 'IL' );
                    $zip    = get_theme_mod( 'fk_zip', '62704' );
                    ?>
                    <li><?php echo esc_html( "$street, $city, $state $zip" ); ?></li>
                </ul>
            </div>

            <!-- Opening Hours -->
            <div class="footer-col">
                <h4><?php esc_html_e( 'Opening Hours', 'flavor-kitchen' ); ?></h4>
                <ul class="footer-hours">
                    <li>
                        <span><?php esc_html_e( 'Mon - Fri', 'flavor-kitchen' ); ?></span>
                        <span>11:00 AM - 10:00 PM</span>
                    </li>
                    <li>
                        <span><?php esc_html_e( 'Saturday', 'flavor-kitchen' ); ?></span>
                        <span>10:00 AM - 11:00 PM</span>
                    </li>
                    <li>
                        <span><?php esc_html_e( 'Sunday', 'flavor-kitchen' ); ?></span>
                        <span>10:00 AM - 11:00 PM</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'flavor-kitchen' ); ?></p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
