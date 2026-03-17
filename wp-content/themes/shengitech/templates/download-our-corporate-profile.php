<?php
/* 
Template Name: Download our corporate profile
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

get_header(); ?>
<!-- Inner banner section -->
<?php get_template_part( 'template-parts/banner', 'section' ); ?>

<!-- Common Inner Section start here -->
<?php get_template_part( 'template-parts/green', 'section' ); ?>
<!-- Common Inner Section over here -->

<!-- Get in Touch section -->
<?php get_template_part( 'template-parts/getourcorporate', 'profile' ); ?>

<!-- Common Journey Section start here -->
<?php get_template_part( 'template-parts/our', 'journey' ); ?>
<!-- Common Journey Section over here -->

<!-- Case Studies secton -->
<?php get_template_part( 'template-parts/casestudies', 'section' ); ?>

<!-- Text marquee section -->
<?php get_template_part( 'template-parts/marquee', 'section' ); ?>

<?php get_footer(); ?>