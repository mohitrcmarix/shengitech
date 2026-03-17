<?php

// Template Name: New Contact us

get_header();
?>

<!-- Inner banner section -->

<?php get_template_part('template-parts/banner', 'section'); ?>

<!-- Common Green section -->
<?php get_template_part('template-parts/green', 'section'); ?>

<!-- Get in Touch section -->

<section class="get-in-touch-section py-60">
    <div class="container">
        <h2 class="section-title">
            <?php echo esc_html(get_field('get_in_touch_title')); ?>
        </h2>

        <?php
        $form_id = get_field('get_in_touch_form_shortcode');

        if ($form_id):
            // echo do_shortcode('[contact-form-7 id="' . esc_attr($form_id) . ' " class="get-in-touch-form"]');
            echo do_shortcode('[contact-form-7 id="8bf4b37" title="New contact form" html_class="get-in-touch-form"]');
        endif;
        ?>
    </div>
</section>


<!-- Our Global Offices and Locations -->

<section class="offices-location-section py-60">
    <div class="container">

        <?php if ($title = get_field('offices_section_title')): ?>
            <div class="title-wrap text-center">
                <h2 class="section-title"><?php echo esc_html($title); ?></h2>
            </div>
        <?php endif; ?>

        <?php if (have_rows('offices_list')): ?>
            <div class="offices-location-wrap">

                <?php while (have_rows('offices_list')):
                    the_row(); ?>

                    <div class="offices-box">

                        <?php if ($office_title = get_sub_field('office_title')): ?>
                            <h3 class="office-title"><?php echo esc_html($office_title); ?></h3>
                        <?php endif; ?>

                        <?php if ($office_sub = get_sub_field('office_subtitle')): ?>
                            <p class="office-sub-title"><?php echo esc_html($office_sub); ?></p>
                        <?php endif; ?>

                        <div class="office-list">

                            <!-- Phone Numbers -->
                            <?php if (have_rows('phone_numbers')): ?>
                                <div class="contact-info">
                                    <picture class="contact-icon">
                                        <img src="<?php echo esc_url(get_field('call_icons')); ?>" alt="phone">
                                    </picture>
                                    <div class="contact-details">
                                        <?php while (have_rows('phone_numbers')):
                                            the_row(); ?>
                                            <p>
                                                <a
                                                    href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', get_sub_field('phone_number'))); ?>">
                                                    <?php echo esc_html(get_sub_field('phone_number')); ?>
                                                </a>
                                            </p>
                                        <?php endwhile; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Email -->
                            <?php if ($email = get_sub_field('office_email')): ?>
                                <div class="contact-info">
                                    <picture class="contact-icon">
                                        <img src="<?php echo get_field('email_icons'); ?>" alt="mail">
                                    </picture>
                                    <div class="contact-details">
                                        <p>
                                            <a href="mailto:<?php echo esc_attr($email); ?>">
                                                <?php echo esc_html($email); ?>
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Google Map -->
                            <?php
                            $map_link = get_sub_field('google_map_url');
                            if ($map_link):
                                $map_url = $map_link['url'];
                                $map_title = $map_link['title'] ?: 'View on Google Maps';
                                $map_target = $map_link['target'] ?: '_self';
                                ?>
                                <div class="contact-info">
                                    <picture class="contact-icon">
                                        <img src="<?php echo get_field('map_icon'); ?>" alt="map">
                                    </picture>


                                    <div class="contact-details">
                                        <p>
                                            <a href="<?php echo esc_url($map_url); ?>"
                                                target="<?php echo esc_attr($map_target); ?>">
                                                <?php echo esc_html($map_title); ?>
                                            </a>
                                        </p>
                                    </div>
                                </div>
                            <?php endif; ?>


                            <!-- Address -->
                            <?php if ($address = get_sub_field('office_address')): ?>
                                <div class="contact-info">
                                    <picture class="contact-icon">
                                        <img src="<?php echo get_field('location_icon'); ?>" alt="location">
                                    </picture>
                                    <div class="contact-details">
                                        <p><?php echo esc_html($address); ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>

                <?php endwhile; ?>

            </div>
        <?php endif; ?>

    </div>
</section>

<!-- Client Testimonials Section -->
<?php get_template_part('template-parts/client', 'testimonials'); ?>

<!-- What We Do Section -->
<?php get_template_part('template-parts/whatwedo', 'section'); ?>

<!-- Text marquee section -->
<?php get_template_part('template-parts/marquee', 'section'); ?>

<?php get_footer(); ?>