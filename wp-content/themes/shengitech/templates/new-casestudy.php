<?php
/* 
Template Name: Case Study New
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

get_header(); ?>
<!-- Inner banner section -->
<?php get_template_part( 'template-parts/banner', 'section' ); ?>

<!-- Case Studies secton -->
<?php get_template_part( 'template-parts/casestudies', 'section' ); ?>

<!-- What We Do Section -->
<?php get_template_part( 'template-parts/whatwedo', 'section' ); ?>

  <!-- Get in Touch section -->
<?php
$help_title       = get_field('we’re_here_to_help_title');
$help_description = get_field('we’re_here_to_help_description');
$form_shortcode   = get_field('form_short_code');

/* Show section only if at least one field has data */
if ( $help_title || $help_description || $form_shortcode ) :
?>
<section class="get-in-touch-section py-60 common-contact-banner">
    <div class="container">

        <?php if ( $help_title ) : ?>
            <h2 class="section-title">
                <?php echo esc_html( $help_title ); ?>
            </h2>
        <?php endif; ?>

        <?php if ( $help_description ) : ?>
            <div class="section-description">
                <?php echo wp_kses_post( $help_description ); ?>
            </div>
        <?php endif; ?>

        <?php if ( $form_shortcode ) : ?>
            <!-- <div class="get-in-touch-form mt-40"> -->
                <?php echo do_shortcode( $form_shortcode ); ?>
            <!-- </div> -->
        <?php endif; ?>

    </div>
</section>
<?php endif; ?>


<!-- Explore Our Latest Blogs Section -->
<?php get_template_part('template-parts/latest', 'blog'); ?>

<!-- Get in Touch section -->

<!-- Text marquee section -->
<?php get_template_part( 'template-parts/getourcorporate', 'profile' ); ?>

<!-- Text marquee section -->
<?php get_template_part( 'template-parts/marquee', 'section' ); ?>

<?php get_footer(); ?>