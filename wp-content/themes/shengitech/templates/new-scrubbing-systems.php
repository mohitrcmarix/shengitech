<?php

// Template Name: New scrubbing Systems

get_header();
?>

<!-- Inner banner section -->
<?php get_template_part('template-parts/banner', 'section'); ?>
<?php get_template_part( 'template-parts/green', 'section' ); ?>
  <!-- explore our erp page -->
<section class="explore-erp-page py-60 scrubing-offer">
<div class="container">
    <div class="explore-erp-inner">
    <h3 class="main-heading"><?php echo esc_html(get_field('system_types')['heading'] ?? 'Types of Scrubbing Systems We Offer'); ?></h3>
    <ul class="challenge-listing">
        <?php
        $system_types = get_field('system_types')['items'] ?? array();
        if (!empty($system_types)) {
            foreach ($system_types as $type) {
                echo '<li><img src="' . get_stylesheet_directory_uri() . '/assets/images/multichecked.svg" alt="icon"> ' . esc_html($type['text']) . '</li>';
            }
        }
        ?>
    </ul>
    </div>
</div>
</section>
  <!-- explore our erp page -->

<section class="feature-application bg-color-added py-60">
    <div class="container">
        <div class="feature-inner-text">
        <h3 class="main-heading"><?php echo esc_html(get_field('features_applications')['heading'] ?? 'Features and Applications of SH Engitech Scrubbing Systems'); ?></h3>
        </div>
        <div class="features-table-wrapper">
        <table class="features-table">
            <thead>
            <tr>
                <th>Features</th>
                <th>Applications</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $features_apps = get_field('features_applications')['rows'] ?? array();
            if (!empty($features_apps)) {
                foreach ($features_apps as $row) {
                    echo '<tr>';
                    echo '<td>' . esc_html($row['feature']) . '</td>';
                    echo '<td>' . wp_kses_post(nl2br($row['applications'])) . '</td>';
                    echo '</tr>';
                }
            }
            ?>
            </tbody>
        </table>
        </div>

    </div>
</section>

<!-- why choose scrubing system page -->
<section class="explore-erp-page py-60 why-choose-scrubbing-cls">
<div class="container">
    <div class="explore-erp-inner">
    <h3 class="main-heading"><?php echo esc_html(get_field('why_choose')['heading'] ?? 'Why Choose SH Engitech for Your Scrubbing Systems Needs'); ?></h3>
    <p class="inner-title-scrub"><?php echo esc_html(get_field('why_choose')['subtitle'] ?? 'High-grade materials and efficient designs that power reliable scrubbing performance.'); ?></p>
    <div class="main-channlenge-all">
        <ul class="challenge-listing">
        <?php
        $why_choose_items = get_field('why_choose')['items'] ?? array();
        if (!empty($why_choose_items)) {
            foreach ($why_choose_items as $item) {
                $icon = $item['icon'] ?? get_stylesheet_directory_uri() . '/assets/images/scrubbing-system.svg';
                echo '<li>';
                echo '<img src="' . esc_url($icon) . '" alt="" aria-hidden="true">';
                echo '<div class="list-content">';
                echo '<p class="list-title">' . esc_html($item['title']) . '</p>';
                echo '<p class="list-desc">' . wp_kses_post($item['description']) . '</p>';
                echo '</div>';
                echo '</li>';
            }
        }
        ?>
        </ul>
    </div>
    </div>
</div>
</section>
<!-- why choose scrubing system page -->

<!-- Turnkey Solution Services related start here -->
<?php get_template_part('template-parts/turnkey', 'services'); ?>
<!-- Turnkey Solution Services related over here -->
<?php get_template_part('template-parts/client', 'testimonials'); ?>

<!-- We Are Help Section -->
<?php get_template_part('template-parts/we-are-help'); ?>

<?php get_template_part('template-parts/accordion', 'faq'); ?>
<!-- FAQ Related code over here -->

<!-- Text marquee section -->
<?php get_template_part('template-parts/marquee', 'section'); ?>

<?php get_footer(); ?>