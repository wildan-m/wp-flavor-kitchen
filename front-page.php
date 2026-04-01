<?php
/**
 * Template: Front Page (Homepage)
 *
 * The static front page with hero section, featured highlights,
 * menu preview, about teaser, and testimonials.
 *
 * @package FlavorKitchen
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero" <?php if ( has_post_thumbnail() ) : ?>style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'fk-hero' ) ); ?>');"<?php endif; ?>>
    <div class="container">
        <div class="hero__content">
            <h1><?php echo esc_html( get_the_title() ); ?></h1>
            <?php if ( get_the_content() ) : ?>
                <p><?php echo wp_kses_post( get_the_content() ); ?></p>
            <?php else : ?>
                <p><?php esc_html_e( 'Fresh ingredients, bold flavors, and a passion for craft cooking. Join us for an unforgettable dining experience.', 'flavor-kitchen' ); ?></p>
            <?php endif; ?>
            <div class="hero__buttons">
                <?php
                $menu_page = get_page_by_path( 'menu' );
                $reservation_page = get_page_by_path( 'reservations' );
                ?>
                <?php if ( $menu_page ) : ?>
                    <a href="<?php echo esc_url( get_permalink( $menu_page ) ); ?>" class="btn btn--primary btn--large">
                        <?php esc_html_e( 'View Our Menu', 'flavor-kitchen' ); ?>
                    </a>
                <?php endif; ?>
                <?php if ( $reservation_page ) : ?>
                    <a href="<?php echo esc_url( get_permalink( $reservation_page ) ); ?>" class="btn btn--outline btn--large">
                        <?php esc_html_e( 'Make a Reservation', 'flavor-kitchen' ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Featured Highlights -->
<section class="section">
    <div class="container">
        <div class="section__header">
            <h2><?php esc_html_e( 'Why Flavor Kitchen', 'flavor-kitchen' ); ?></h2>
            <p><?php esc_html_e( 'We believe great food starts with great ingredients and the people who prepare them.', 'flavor-kitchen' ); ?></p>
        </div>
        <div class="grid grid--3">
            <div class="feature-card">
                <div class="feature-card__icon"><?php echo fk_icon( 'leaf' ); ?></div>
                <h3><?php esc_html_e( 'Farm-Fresh Ingredients', 'flavor-kitchen' ); ?></h3>
                <p><?php esc_html_e( 'Sourced daily from local farms and markets, every dish starts with the freshest seasonal produce available.', 'flavor-kitchen' ); ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon"><?php echo fk_icon( 'chef' ); ?></div>
                <h3><?php esc_html_e( 'Expert Chefs', 'flavor-kitchen' ); ?></h3>
                <p><?php esc_html_e( 'Our culinary team brings decades of combined experience and a deep passion for creating memorable dishes.', 'flavor-kitchen' ); ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon"><?php echo fk_icon( 'utensils' ); ?></div>
                <h3><?php esc_html_e( 'Crafted with Care', 'flavor-kitchen' ); ?></h3>
                <p><?php esc_html_e( 'Every plate is thoughtfully composed, balancing flavor, texture, and presentation for a complete experience.', 'flavor-kitchen' ); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Menu Preview -->
<?php
$featured_items = get_posts( array(
    'post_type'      => 'fk_menu_item',
    'posts_per_page' => 4,
    'post_status'    => 'publish',
    'orderby'        => 'date',
    'order'          => 'DESC',
) );

if ( $featured_items ) :
?>
<section class="section section--alt">
    <div class="container">
        <div class="section__header">
            <h2><?php esc_html_e( 'From Our Kitchen', 'flavor-kitchen' ); ?></h2>
            <p><?php esc_html_e( 'A selection of dishes our guests keep coming back for.', 'flavor-kitchen' ); ?></p>
        </div>
        <div class="grid grid--2">
            <?php foreach ( $featured_items as $item ) : ?>
                <div class="menu-item">
                    <?php if ( has_post_thumbnail( $item->ID ) ) : ?>
                        <div class="menu-item__image">
                            <?php echo get_the_post_thumbnail( $item->ID, 'fk-menu-thumb' ); ?>
                        </div>
                    <?php endif; ?>
                    <div class="menu-item__content">
                        <div class="menu-item__header">
                            <h3><?php echo esc_html( get_the_title( $item ) ); ?></h3>
                            <?php $price = get_post_meta( $item->ID, '_fk_price', true ); ?>
                            <?php if ( $price ) : ?>
                                <span class="menu-item__price">$<?php echo esc_html( $price ); ?></span>
                            <?php endif; ?>
                        </div>
                        <p class="menu-item__description"><?php echo esc_html( wp_trim_words( $item->post_content, 20 ) ); ?></p>
                        <?php
                        $tags_raw = get_post_meta( $item->ID, '_fk_tags', true );
                        if ( $tags_raw ) :
                            $tags = array_map( 'trim', explode( ',', $tags_raw ) );
                        ?>
                            <div class="menu-item__tags">
                                <?php foreach ( $tags as $tag ) : ?>
                                    <span class="menu-item__tag"><?php echo esc_html( $tag ); ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ( $menu_page ) : ?>
            <div style="text-align: center; margin-top: 3rem;">
                <a href="<?php echo esc_url( get_permalink( $menu_page ) ); ?>" class="btn btn--primary">
                    <?php esc_html_e( 'See Full Menu', 'flavor-kitchen' ); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- About Teaser -->
<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image">
                <?php
                $about_page = get_page_by_path( 'about' );
                if ( $about_page && has_post_thumbnail( $about_page->ID ) ) {
                    echo get_the_post_thumbnail( $about_page->ID, 'large' );
                }
                ?>
            </div>
            <div class="about-content">
                <h2><?php esc_html_e( 'Our Story', 'flavor-kitchen' ); ?></h2>
                <p><?php esc_html_e( 'Founded on a simple belief that food brings people together, Flavor Kitchen has grown from a small neighborhood spot into a beloved culinary destination. We honor traditional techniques while embracing creative innovation.', 'flavor-kitchen' ); ?></p>
                <p><?php esc_html_e( 'Every dish tells a story — of the farms where our ingredients are grown, the hands that prepare them, and the tables where they are shared.', 'flavor-kitchen' ); ?></p>

                <?php if ( $about_page ) : ?>
                    <a href="<?php echo esc_url( get_permalink( $about_page ) ); ?>" class="btn btn--secondary">
                        <?php esc_html_e( 'Learn More About Us', 'flavor-kitchen' ); ?>
                    </a>
                <?php endif; ?>

                <div class="about-stats">
                    <div class="about-stat">
                        <span class="about-stat__number">12+</span>
                        <span class="about-stat__label"><?php esc_html_e( 'Years Open', 'flavor-kitchen' ); ?></span>
                    </div>
                    <div class="about-stat">
                        <span class="about-stat__number">40+</span>
                        <span class="about-stat__label"><?php esc_html_e( 'Menu Items', 'flavor-kitchen' ); ?></span>
                    </div>
                    <div class="about-stat">
                        <span class="about-stat__number">15k+</span>
                        <span class="about-stat__label"><?php esc_html_e( 'Happy Guests', 'flavor-kitchen' ); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section section--dark" style="text-align: center;">
    <div class="container">
        <h2><?php esc_html_e( 'Ready for a Great Meal?', 'flavor-kitchen' ); ?></h2>
        <p style="max-width: 600px; margin: 0 auto 2rem; opacity: 0.85;">
            <?php esc_html_e( 'Reserve your table today and let us take care of the rest. Walk-ins are welcome, but reservations guarantee your spot.', 'flavor-kitchen' ); ?>
        </p>
        <?php if ( $reservation_page ) : ?>
            <a href="<?php echo esc_url( get_permalink( $reservation_page ) ); ?>" class="btn btn--primary btn--large">
                <?php esc_html_e( 'Reserve a Table', 'flavor-kitchen' ); ?>
            </a>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
