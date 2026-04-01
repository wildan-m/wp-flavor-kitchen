<?php
/**
 * Template Name: About
 *
 * The About page template with story section, team highlights,
 * and a gallery area.
 *
 * @package FlavorKitchen
 */

get_header();
?>

<!-- Page Banner -->
<section class="page-banner" <?php if ( has_post_thumbnail() ) : ?>style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'fk-hero' ) ); ?>');"<?php endif; ?>>
    <div class="container">
        <div class="page-banner__content">
            <h1><?php the_title(); ?></h1>
            <p><?php esc_html_e( 'The story behind every plate we serve', 'flavor-kitchen' ); ?></p>
        </div>
        <?php fk_breadcrumbs(); ?>
    </div>
</section>

<!-- Our Story -->
<section class="section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image">
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'large' ); ?>
                <?php endif; ?>
            </div>
            <div class="about-content">
                <?php
                while ( have_posts() ) :
                    the_post();
                    the_content();
                endwhile;
                ?>
            </div>
        </div>
    </div>
</section>

<!-- Values -->
<section class="section section--alt">
    <div class="container">
        <div class="section__header">
            <h2><?php esc_html_e( 'What We Stand For', 'flavor-kitchen' ); ?></h2>
            <p><?php esc_html_e( 'Our guiding principles shape every decision, from sourcing to service.', 'flavor-kitchen' ); ?></p>
        </div>
        <div class="grid grid--3">
            <div class="feature-card">
                <div class="feature-card__icon"><?php echo fk_icon( 'leaf' ); ?></div>
                <h3><?php esc_html_e( 'Sustainability', 'flavor-kitchen' ); ?></h3>
                <p><?php esc_html_e( 'We partner with local farms and suppliers who share our commitment to sustainable practices and responsible sourcing.', 'flavor-kitchen' ); ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon"><?php echo fk_icon( 'utensils' ); ?></div>
                <h3><?php esc_html_e( 'Quality', 'flavor-kitchen' ); ?></h3>
                <p><?php esc_html_e( 'No shortcuts. Every sauce is made from scratch, every ingredient is inspected, and every dish meets our exacting standards.', 'flavor-kitchen' ); ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-card__icon"><?php echo fk_icon( 'chef' ); ?></div>
                <h3><?php esc_html_e( 'Community', 'flavor-kitchen' ); ?></h3>
                <p><?php esc_html_e( 'We believe a restaurant is more than a place to eat. It is a gathering point — a place where neighbors become friends.', 'flavor-kitchen' ); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="section">
    <div class="container" style="text-align: center;">
        <div class="about-stats" style="justify-content: center; gap: 5rem;">
            <div class="about-stat">
                <span class="about-stat__number">12+</span>
                <span class="about-stat__label"><?php esc_html_e( 'Years Serving', 'flavor-kitchen' ); ?></span>
            </div>
            <div class="about-stat">
                <span class="about-stat__number">25</span>
                <span class="about-stat__label"><?php esc_html_e( 'Team Members', 'flavor-kitchen' ); ?></span>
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
</section>

<?php get_footer(); ?>
