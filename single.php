<?php
/**
 * Template: Single Post / Menu Item
 *
 * Handles both standard blog posts and single menu item views.
 *
 * @package FlavorKitchen
 */

get_header();

the_post();
?>

<!-- Page Banner -->
<section class="page-banner" <?php if ( has_post_thumbnail() ) : ?>style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'fk-hero' ) ); ?>');"<?php endif; ?>>
    <div class="container">
        <div class="page-banner__content">
            <h1><?php the_title(); ?></h1>
            <?php if ( 'fk_menu_item' === get_post_type() ) : ?>
                <?php
                $categories = wp_get_post_terms( get_the_ID(), 'fk_menu_category', array( 'fields' => 'names' ) );
                if ( $categories ) :
                ?>
                    <p><?php echo esc_html( implode( ', ', $categories ) ); ?></p>
                <?php endif; ?>
            <?php else : ?>
                <p><?php echo esc_html( get_the_date() ); ?></p>
            <?php endif; ?>
        </div>
        <?php fk_breadcrumbs(); ?>
    </div>
</section>

<!-- Content -->
<section class="section">
    <div class="container" style="max-width: 800px;">
        <?php if ( 'fk_menu_item' === get_post_type() ) : ?>
            <?php
            $price    = get_post_meta( get_the_ID(), '_fk_price', true );
            $tags_raw = get_post_meta( get_the_ID(), '_fk_tags', true );
            $tags     = $tags_raw ? array_map( 'trim', explode( ',', $tags_raw ) ) : array();
            ?>

            <?php if ( $price ) : ?>
                <p class="menu-item__price" style="font-size: 1.5rem; margin-bottom: 1.5rem;">$<?php echo esc_html( $price ); ?></p>
            <?php endif; ?>

            <?php if ( has_post_thumbnail() ) : ?>
                <div style="margin-bottom: 2rem; border-radius: 8px; overflow: hidden;">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="entry-content">
                <?php the_content(); ?>
            </div>

            <?php if ( $tags ) : ?>
                <div class="menu-item__tags" style="margin-top: 2rem;">
                    <?php foreach ( $tags as $tag ) : ?>
                        <span class="menu-item__tag"><?php echo esc_html( $tag ); ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        <?php else : ?>
            <!-- Standard blog post -->
            <?php if ( has_post_thumbnail() ) : ?>
                <div style="margin-bottom: 2rem; border-radius: 8px; overflow: hidden;">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="entry-content">
                <?php the_content(); ?>
            </div>

            <?php if ( comments_open() || get_comments_number() ) : ?>
                <?php comments_template(); ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
