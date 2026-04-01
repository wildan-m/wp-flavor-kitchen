<?php
/**
 * Template Name: Reservations
 *
 * Reservation request form with date/time/guest selection.
 * Submissions are stored as custom posts and emailed to the admin.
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
            <p><?php esc_html_e( 'Secure your table for an unforgettable dining experience', 'flavor-kitchen' ); ?></p>
        </div>
        <?php fk_breadcrumbs(); ?>
    </div>
</section>

<!-- Reservation Form -->
<section class="section">
    <div class="container">
        <div class="section__header">
            <h2><?php esc_html_e( 'Book a Table', 'flavor-kitchen' ); ?></h2>
            <p><?php esc_html_e( 'Fill out the form below and we will confirm your reservation by email within a few hours.', 'flavor-kitchen' ); ?></p>
        </div>

        <div class="reservation-form">
            <div class="fk-form">
                <div id="fk-reservation-message" style="display: none;"></div>

                <form id="fk-reservation-form" method="post" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fk-res-name"><?php esc_html_e( 'Full Name', 'flavor-kitchen' ); ?> *</label>
                            <input type="text" id="fk-res-name" name="name" required placeholder="<?php esc_attr_e( 'John Smith', 'flavor-kitchen' ); ?>">
                        </div>
                        <div class="form-group">
                            <label for="fk-res-email"><?php esc_html_e( 'Email Address', 'flavor-kitchen' ); ?> *</label>
                            <input type="email" id="fk-res-email" name="email" required placeholder="<?php esc_attr_e( 'john@example.com', 'flavor-kitchen' ); ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="fk-res-phone"><?php esc_html_e( 'Phone Number', 'flavor-kitchen' ); ?></label>
                            <input type="tel" id="fk-res-phone" name="phone" placeholder="<?php esc_attr_e( '(555) 123-4567', 'flavor-kitchen' ); ?>">
                        </div>
                        <div class="form-group">
                            <label for="fk-res-guests"><?php esc_html_e( 'Number of Guests', 'flavor-kitchen' ); ?> *</label>
                            <select id="fk-res-guests" name="guests" required>
                                <?php for ( $i = 1; $i <= 12; $i++ ) : ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?> <?php echo $i === 1 ? esc_html__( 'Guest', 'flavor-kitchen' ) : esc_html__( 'Guests', 'flavor-kitchen' ); ?></option>
                                <?php endfor; ?>
                                <option value="13"><?php esc_html_e( '13+ (Large Party)', 'flavor-kitchen' ); ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="fk-res-date"><?php esc_html_e( 'Preferred Date', 'flavor-kitchen' ); ?> *</label>
                            <input type="date" id="fk-res-date" name="date" required min="<?php echo date( 'Y-m-d' ); ?>">
                        </div>
                        <div class="form-group">
                            <label for="fk-res-time"><?php esc_html_e( 'Preferred Time', 'flavor-kitchen' ); ?> *</label>
                            <select id="fk-res-time" name="time" required>
                                <option value=""><?php esc_html_e( 'Select a time', 'flavor-kitchen' ); ?></option>
                                <option value="11:00">11:00 AM</option>
                                <option value="11:30">11:30 AM</option>
                                <option value="12:00">12:00 PM</option>
                                <option value="12:30">12:30 PM</option>
                                <option value="13:00">1:00 PM</option>
                                <option value="13:30">1:30 PM</option>
                                <option value="17:00">5:00 PM</option>
                                <option value="17:30">5:30 PM</option>
                                <option value="18:00">6:00 PM</option>
                                <option value="18:30">6:30 PM</option>
                                <option value="19:00">7:00 PM</option>
                                <option value="19:30">7:30 PM</option>
                                <option value="20:00">8:00 PM</option>
                                <option value="20:30">8:30 PM</option>
                                <option value="21:00">9:00 PM</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="fk-res-notes"><?php esc_html_e( 'Special Requests', 'flavor-kitchen' ); ?></label>
                        <textarea id="fk-res-notes" name="notes" rows="4" placeholder="<?php esc_attr_e( 'Dietary restrictions, celebrations, seating preferences...', 'flavor-kitchen' ); ?>"></textarea>
                    </div>

                    <button type="submit" class="btn btn--primary" style="width: 100%;">
                        <?php esc_html_e( 'Request Reservation', 'flavor-kitchen' ); ?>
                    </button>
                </form>
            </div>

            <div class="reservation-info">
                <h4><?php esc_html_e( 'Large Parties & Private Events', 'flavor-kitchen' ); ?></h4>
                <p>
                    <?php
                    printf(
                        esc_html__( 'For groups of 13 or more, or to book a private dining room, please call us directly at %s or use our contact form.', 'flavor-kitchen' ),
                        '<strong>' . esc_html( get_theme_mod( 'fk_phone', '+1 (555) 123-4567' ) ) . '</strong>'
                    );
                    ?>
                </p>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
