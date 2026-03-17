<?php

// Template Name: New Terms and Conditions

get_header();
?>

<!-- Inner banner section -->

<?php get_template_part('template-parts/banner', 'section'); ?>

<!-- Inner banner section -->
<section class="cms-page-content py-60">
    <div class="container">
        <div class="date-info">
            <p>
                <?php
                if (get_the_time('U') !== get_the_modified_time('U')) {
                    echo 'Last Updated: ' . get_the_modified_date('F j, Y');
                } else {
                    echo 'Last Updated: ' . get_the_date('F j, Y');
                }
                ?>
            </p>
            <p><?php echo get_field('term_and_conditions_date_info'); ?></p>
        </div>
        <?php echo the_content(); ?>
    </div>
</section>

<!-- Text marquee section -->
<?php get_template_part('template-parts/marquee', 'section'); ?>

<?php get_footer(); ?>