<?php
get_header();

$term = get_queried_object();

$banner_image = get_field('inner_banner_image', $term);
$banner_title = get_field('inner_banner_title', $term);
$banner_bg = $banner_image ? (is_array($banner_image) ? $banner_image['url'] : $banner_image) : get_template_directory_uri() . '/assets/images/inner-banner.webp';
$banner_title = $banner_title ? $banner_title : 'About Us';
?>
<section class="inner-common-banner" style="background: url(<?php echo esc_url($banner_bg); ?>) no-repeat;">
    <div class="container">
        <h1 class="banner-title"><?php echo esc_html(single_term_title()); ?></h1>

        <?php
        $banner_subtitle = get_field('sub_title', $term);
        if (!empty($banner_subtitle)) {
            echo '<p class="badge-filter">' . esc_html($banner_subtitle) . '</p>';
        }
        ?>
    </div>
</section>
<!-- Common Green section -->
<?php

$right_title = get_field('right-title', $term);
$left_description = get_field('left_descripation', $term);

// echo "hello";
// print_r($term);
// echo "111";

?>

<section class="common-green-section py-60">
    <div class="container">
        <div class="green-content">
            <!-- Green Section Title -->
            <h2 class="section-title">
                <?php echo $right_title; ?>
            </h2>
            <!-- Green Section Content -->
            <div class="cms-content">
                <p>
                    <?php echo $left_description; ?>
                </p>
            </div>
        </div>
    </div>
</section>


<?php //get_template_part('template-parts/banner', 'section'); ?>
<?php //get_template_part('template-parts/green', 'section'); ?>

<?php get_template_part('template-parts/turnkey', 'services'); ?>
<?php get_template_part('template-parts/casestudies', 'section'); ?>


<!-- How Build strong workface -->
<?php
$section_title = get_field('project_solutions_partner_title', $term);
?>

<section class="build-strong-workfoce py-60 why-choose-solutions-partner">
    <div class="container">

        <?php if ($section_title): ?>
            <h2 class="section-title text-center">
                <?php echo esc_html($section_title); ?>
            </h2>
        <?php endif; ?>

        <?php if (have_rows('partner_items', $term)): ?>
            <div class="challenge-listing build-strong-workfoce-grid">

                <?php while (have_rows('partner_items', $term)):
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

<?php get_template_part('template-parts/whatwedo', 'section'); ?>
<?php get_template_part('template-parts/getourcorporate', 'profile'); ?>


<?php get_template_part('template-parts/accordion', 'faq'); ?>
<?php get_template_part('template-parts/marquee', 'section'); ?>

<?php
get_footer();
?>