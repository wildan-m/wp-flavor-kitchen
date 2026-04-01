<?php
/**
 * Template: Blog Index
 *
 * Fallback template used when no more specific template applies.
 * Displays a list of posts.
 *
 * @package FlavorKitchen
 */

get_header();
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <div class="page-banner__content">
            <h1><?php esc_html_e( 'Blog', 'flavor-kitchen' ); ?></h1>
            <p><?php esc_html_e( 'News, recipes, and stories from behind the pass', 'flavor-kitchen' ); ?></p>
        </div>
    </div>
</section>

<!-- Posts -->
<section class="section">
    <div class="container">
        <?php if ( have_posts() ) : ?>
            <div class="grid grid--2">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article class="feature-card" style="text-align: left;">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>" style="display: block; margin: -2.5rem -2rem 1.5rem; border-radius: 8px 8px 0 0; overflow: hidden;">
                                <?php the_post_thumbnail( 'large' ); ?>
                            </a>
                        <?php endif; ?>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <p style="font-size: 0.85rem; color: var(--color-text-light); margin-bottom: 1rem;">
                            <?php echo esc_html( get_the_date() ); ?>
                        </p>
                        <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 25 ) ); ?></p>
                        <a href="<?php the_permalink(); ?>" class="btn btn--outline" style="margin-top: 0.5rem;">
                            <?php esc_html_e( 'Read More', 'flavor-kitchen' ); ?>
                        </a>
                    </article>
                <?php endwhile; ?>
            </div>

            <div style="text-align: center; margin-top: 3rem;">
                <?php
                the_posts_pagination( array(
                    'prev_text' => '&laquo; ' . esc_html__( 'Previous', 'flavor-kitchen' ),
                    'next_text' => esc_html__( 'Next', 'flavor-kitchen' ) . ' &raquo;',
                ) );
                ?>
            </div>
        <?php else : ?>
            <p style="text-align: center; color: var(--color-text-light);">
                <?php esc_html_e( 'No posts found.', 'flavor-kitchen' ); ?>
            </p>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
