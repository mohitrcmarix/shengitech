<?php
/**
 * Subscribe to our newsletter Section
 *
 * @package WordPress
 */

$newsletter_image       = get_field('newsletter_image', 'option');
$newsletter_title       = get_field('newsletter_title', 'option');
$newsletter_description = get_field('newsletter_description', 'option');
$newsletter_shortcode   = get_field('newsletter_form_shortcode', 'option');
?>
<section class="ournewsletter-section py-60">
    <div class="container">
        <div class="ournewsletter-wrap">

            <!-- Image -->
            <?php if ( $newsletter_image ) : ?>
                <picture class="ournewsletter-img">
                    <img src="<?php echo esc_url( $newsletter_image['url'] ); ?>"
                         alt="<?php echo esc_attr( $newsletter_image['alt'] ); ?>"
                         height="500" width="500">
                </picture>
            <?php endif; ?>

            <!-- Content -->
            <div class="ournewsletter-info">

                <?php if ( $newsletter_title ) : ?>
                    <h2 class="section-title">
                        <?php echo esc_html( $newsletter_title ); ?>
                    </h2>
                <?php endif; ?>

                <?php if ( $newsletter_description ) : ?>
                    <div class="newsletter-description">
                        <?php echo wp_kses_post( $newsletter_description ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( $newsletter_shortcode ) : ?>
                    <div class="ournewsletter-form form-group">
                        <?php echo do_shortcode( $newsletter_shortcode ); ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <div class="cta-vector">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/cta-vector.svg"
             alt="cta-vector" height="232" width="470">
    </div>
</section>

