<?php

// Template Name: New career

get_header();
?>

<!-- Inner banner section -->
<?php get_template_part('template-parts/banner', 'section'); ?>

<!-- Common Green section -->
<?php get_template_part('template-parts/green', 'section'); ?>



<!-- Explore Current Opening Section start here -->
<section class="explore-current-openings py-60">
    <div class="container">
        <div class="middle-inner-section">
            <?php 
                $job_openings_title = get_field( 'job_openings_title' );
                if($job_openings_title) :
            ?>
            <div class="left-side-inner-section">
                <h3 class="text-center"><?php echo esc_html( $job_openings_title ); ?></h3>
            </div>
            <?php endif; ?>
            <div class="search-select-available">
                <div class="searhc-field">
                    <input type="text" id="job-search" placeholder="Search positions..." class="form-control" />
                    <div class="search-ics">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/search-icon.svg"
                            alt="search" />
                    </div>
                </div>

                <div class="select-field form-group">
                    <select id="company-filter" class="custom-select-picker">
                        <option value=""><?php esc_html_e( 'Select company' ); ?></option>
                        <?php
                        $terms = get_terms([
                            'taxonomy' => 'job_openings_categories',
                            'hide_empty' => true
                        ]);
                        foreach ($terms as $term) {
                            echo '<option value="' . $term->slug . '">' . $term->name . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="search-available-all">
                    <label class="label-count-available">
                        <div class="dot-type"></div>
                        <span id="job-count">0</span> positions available
                    </label>
                </div>
            </div>

            <div class="job-card" id="job-results"></div>
        </div>
    </div>
</section>



<!-- Explore Current Opening Section over here -->

<!-- Get in Touch section -->
<section class="get-in-touch-section py-60 career-touch-all-cls" id="career-apply-form">
    <div class="container">
        <h2 class="section-title">Apply Now</h2>
        <p class="inner-paragraph-text text-center">Submit Your Career Application</p>

        <?php
        $contact_form_shortcode = get_field('contact_form_shortcode');
        ?>

        <?php if ($contact_form_shortcode): ?>
            <?php echo do_shortcode($contact_form_shortcode); ?>
        <?php endif; ?>


    </div>
</section>


<!-- Discover what i liked start here -->
<section class="discover-like-at-engitech py-60">
    <div class="container">
        <div class="middle-inner-section">

            <?php
            $section_title = get_field('discover_section_title');
            $discover_images = get_field('discover_images');
            ?>

            <?php if ($section_title || $discover_images): ?>
                <div class="left-side-inner-section">
                    <?php if ($section_title): ?>
                        <h3 class="text-center">
                            <?php echo esc_html($section_title); ?>
                        </h3>
                    <?php endif; ?>
                </div>

                <?php if ($discover_images): ?>
                    <div class="discover-img">
                        <?php foreach ($discover_images as $row):
                            $image = $row['images'];
                            ?>
                            <?php if ($image): ?>
                                <div class="all-side-img">
                                    <picture class="discover-img-a">
                                        <img src="<?php echo esc_url($image['url']); ?>"
                                            alt="<?php echo esc_attr($image['alt'] ?: 'Discover Image'); ?>" />
                                    </picture>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

        </div>
    </div>
</section>
<!-- Discover what i liked over here -->

<!-- How Build strong workface -->
<?php
$section_title = get_field('build_a_strong_title');
$workforce_items = get_field('workforce_items');
?>
<section class="build-strong-workfoce py-60">
    <div class="container">

        <?php if ($section_title): ?>
            <h2 class="section-title text-center">
                <?php echo esc_html($section_title); ?>
            </h2>
        <?php endif; ?>

        <?php if ($workforce_items): ?>
            <div class="challenge-listing build-strong-workfoce-grid">

                <?php foreach ($workforce_items as $item):
                    $icon = $item['icon'];
                    $title = $item['title'];
                    $desc = $item['description'];
                    ?>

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

                        <?php if ($desc): ?>
                            <p class="challenge-desc">
                                <?php echo esc_html($desc); ?>
                            </p>
                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            </div>
        <?php endif; ?>

    </div>
</section>

<!-- How Build strong workface -->

<!-- Text marquee section -->
<?php get_template_part('template-parts/marquee', 'section'); ?>

<?php get_footer(); ?>
