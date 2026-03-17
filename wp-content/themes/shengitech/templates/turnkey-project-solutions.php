<?php
/* Template Name: Turnkey Project Solutions */
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
get_header(); ?>

<?php get_template_part('template-parts/banner', 'section'); ?>
<?php get_template_part('template-parts/green', 'section'); ?>
<?php get_template_part('template-parts/turnkey', 'services'); ?>
<?php get_template_part('template-parts/casestudies', 'section'); ?>
<!-- How Build strong workface -->
<?php
$section_title = get_field('project_solutions_partner_title');
?>


<section class="build-strong-workfoce py-60 why-choose-solutions-partner">
    <div class="container">

        <?php if ($section_title): ?>
            <h2 class="section-title text-center">
                <?php echo esc_html($section_title); ?>
            </h2>
        <?php endif; ?>

        <?php if (have_rows('partner_items')): ?>
            <div class="challenge-listing build-strong-workfoce-grid">

                <?php while (have_rows('partner_items')):
                    the_row();
                    $icon = get_sub_field('solution_partner_image');
                    $title = get_sub_field('solution_partner_title');
                    ?>

                    <?php if ($icon || $title): ?>
                        <div class="challenge-item">

                            <?php if ($icon): ?>
                                <img src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt'] ?: $title); ?>"
                                    class="img-fluid">
                            <?php endif; ?>

                            <?php if ($title): ?>
                                <h3 class="challenge-title">
                                    <?php echo esc_html($title); ?>
                                </h3>
                            <?php endif; ?>

                        </div>
                    <?php endif; ?>

                <?php endwhile; ?>

            </div>
        <?php endif; ?>

    </div>
</section>


<!-- How Build strong workface -->
<?php get_template_part('template-parts/whatwedo', 'section'); ?>
<?php get_template_part('template-parts/getourcorporate', 'profile'); ?>
<?php get_template_part('template-parts/accordion', 'faq'); ?>
<?php get_template_part('template-parts/marquee', 'section'); ?>

<?php get_footer(); ?>