<?php
/**
 * Template: Default Page
 *
 * Used for any WordPress page that does not have a specific
 * page template assigned (e.g., Privacy Policy, Terms of Service).
 *
 * @package FlavorKitchen
 */

get_header();
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <div class="page-banner__content">
            <h1><?php the_title(); ?></h1>
        </div>
        <?php fk_breadcrumbs(); ?>
    </div>
</section>

<!-- Page Content -->
<section class="section">
    <div class="container" style="max-width: 800px;">
        <?php
        while ( have_posts() ) :
            the_post();
            the_content();
        endwhile;
        ?>
    </div>
</section>

<?php get_footer(); ?>
