<?php
/**
 * Template Name: Contact
 *
 * Contact page with a form (AJAX submission), map placeholder,
 * and restaurant contact details. The form sends an email to
 * the site admin and stores the submission in the database.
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
            <p><?php esc_html_e( 'We would love to hear from you', 'flavor-kitchen' ); ?></p>
        </div>
        <?php fk_breadcrumbs(); ?>
    </div>
</section>

<!-- Contact Section -->
<section class="section">
    <div class="container">
        <div class="contact-section">
            <!-- Contact Information -->
            <div class="contact-info">
                <h2><?php esc_html_e( 'Get in Touch', 'flavor-kitchen' ); ?></h2>
                <p><?php esc_html_e( 'Have a question, feedback, or want to book a private event? Reach out and we will get back to you within 24 hours.', 'flavor-kitchen' ); ?></p>

                <?php $phone = get_theme_mod( 'fk_phone', '+1 (555) 123-4567' ); ?>
                <div class="contact-detail">
                    <div class="contact-detail__icon"><?php echo fk_icon( 'phone' ); ?></div>
                    <div>
                        <h4><?php esc_html_e( 'Phone', 'flavor-kitchen' ); ?></h4>
                        <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
                    </div>
                </div>

                <?php $email = get_theme_mod( 'fk_email', get_option( 'admin_email' ) ); ?>
                <div class="contact-detail">
                    <div class="contact-detail__icon"><?php echo fk_icon( 'mail' ); ?></div>
                    <div>
                        <h4><?php esc_html_e( 'Email', 'flavor-kitchen' ); ?></h4>
                        <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
                    </div>
                </div>

                <div class="contact-detail">
                    <div class="contact-detail__icon"><?php echo fk_icon( 'location' ); ?></div>
                    <div>
                        <h4><?php esc_html_e( 'Address', 'flavor-kitchen' ); ?></h4>
                        <p>
                            <?php echo esc_html( get_theme_mod( 'fk_street', '742 Evergreen Terrace' ) ); ?><br>
                            <?php echo esc_html( get_theme_mod( 'fk_city', 'Springfield' ) ); ?>,
                            <?php echo esc_html( get_theme_mod( 'fk_state', 'IL' ) ); ?>
                            <?php echo esc_html( get_theme_mod( 'fk_zip', '62704' ) ); ?>
                        </p>
                    </div>
                </div>

                <div class="contact-detail">
                    <div class="contact-detail__icon"><?php echo fk_icon( 'clock' ); ?></div>
                    <div>
                        <h4><?php esc_html_e( 'Hours', 'flavor-kitchen' ); ?></h4>
                        <p>
                            <?php esc_html_e( 'Mon-Fri: 11:00 AM - 10:00 PM', 'flavor-kitchen' ); ?><br>
                            <?php esc_html_e( 'Sat-Sun: 10:00 AM - 11:00 PM', 'flavor-kitchen' ); ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="fk-form">
                <h3 style="margin-bottom: 1.5rem;"><?php esc_html_e( 'Send Us a Message', 'flavor-kitchen' ); ?></h3>

                <div id="fk-contact-message" style="display: none;"></div>

                <form id="fk-contact-form" method="post" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fk-name"><?php esc_html_e( 'Full Name', 'flavor-kitchen' ); ?> *</label>
                            <input type="text" id="fk-name" name="name" required placeholder="<?php esc_attr_e( 'John Smith', 'flavor-kitchen' ); ?>">
                        </div>
                        <div class="form-group">
                            <label for="fk-email"><?php esc_html_e( 'Email Address', 'flavor-kitchen' ); ?> *</label>
                            <input type="email" id="fk-email" name="email" required placeholder="<?php esc_attr_e( 'john@example.com', 'flavor-kitchen' ); ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="fk-phone"><?php esc_html_e( 'Phone Number', 'flavor-kitchen' ); ?></label>
                            <input type="tel" id="fk-phone" name="phone" placeholder="<?php esc_attr_e( '(555) 123-4567', 'flavor-kitchen' ); ?>">
                        </div>
                        <div class="form-group">
                            <label for="fk-subject"><?php esc_html_e( 'Subject', 'flavor-kitchen' ); ?></label>
                            <select id="fk-subject" name="subject">
                                <option value="General Inquiry"><?php esc_html_e( 'General Inquiry', 'flavor-kitchen' ); ?></option>
                                <option value="Private Event"><?php esc_html_e( 'Private Event', 'flavor-kitchen' ); ?></option>
                                <option value="Catering"><?php esc_html_e( 'Catering', 'flavor-kitchen' ); ?></option>
                                <option value="Feedback"><?php esc_html_e( 'Feedback', 'flavor-kitchen' ); ?></option>
                                <option value="Other"><?php esc_html_e( 'Other', 'flavor-kitchen' ); ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="fk-message"><?php esc_html_e( 'Message', 'flavor-kitchen' ); ?> *</label>
                        <textarea id="fk-message" name="message" rows="5" required placeholder="<?php esc_attr_e( 'How can we help you?', 'flavor-kitchen' ); ?>"></textarea>
                    </div>

                    <button type="submit" class="btn btn--primary" style="width: 100%;">
                        <?php esc_html_e( 'Send Message', 'flavor-kitchen' ); ?>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
