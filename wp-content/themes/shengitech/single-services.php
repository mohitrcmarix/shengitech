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
        <h1 class="banner-title"><?php echo esc_html(the_title()); ?></h1>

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
<!-- template/parts code Turnkey Solution Services Section -->
<section class="solution-services-turnkey py-60 turnkey-project-cls">
    <div class="container">
        <div class="solutions-services-inner">
            <div class="solutions-services-left">
                <h3><?php echo esc_html(get_field('other_services',$term)['heading'] ?? 'Our other Turnkey project solution services'); ?>
                </h3>
               <?php if (!empty($other_services['section_description'])) : ?>
                    <p class="subtitle-all">
                        <?php echo esc_html($other_services['section_description']); ?>
                    </p>
                <?php endif; ?>
            </div>
            <div class="solutions-services-right">
                <?php
                $other_services = get_field('other_services',$term)['items'] ?? array();
                if (!empty($other_services)) {
                    foreach ($other_services as $service) {
                        echo '<div class="hoverpart-clickpart">';
                        echo '<div class="afterhoverremove clickexpandandhide">';
                        echo '<h6 class="whenhovernone">' . esc_html($service['title']) . '</h6>';
                        echo '</div>';
                        echo '<div class="initiallynone">';
                        if (!empty($service['image'])) {
                            echo '<picture><img src="' . esc_url($service['image']) . '" class="img-fluid w-100"></picture>';
                        }
                        echo '<h6>' . esc_html($service['title']) . '</h6>';
                        echo '<p>' . wp_kses_post($service['description']) . '</p>';
                        if (!empty($service['link'])) {
                            echo '<a href="' . esc_url($service['link']) . '"><button type="button" class="read-more-btn-cls">Read more</button></a>';
                        } else {
                            echo '<button type="button" class="read-more-btn-cls">Read more</button>';
                        }
                        echo '</div>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</section>

<!-- Turnkey Solution Services related over here -->
 <!-- Template parts code client -->
    <section class="client-testimonials-section py-60">
        <div class="container">
            <div class="title-wrap text-center">
                <h2 class="section-title"><?php the_field('testimonials_title'); ?></h2>
                <p class="sub-title"><?php the_field('testimonials_content'); ?></p>
            </div>
            <div class="client-swiper">
                <div class="swiper client-swiper-wrap">
                    <div class="swiper-wrapper">

                        <?php
                        $args = [
                            'post_type' => 'testimonials',
                            'posts_per_page' => -1,
                            'post_status' => 'publish',
                        ];

                        $testimonials = new WP_Query($args);

                        if ($testimonials->have_posts()):
                            while ($testimonials->have_posts()):
                                $testimonials->the_post();

                                $rating = (int) get_field('rating'); // ACF rating (1–5)
                                $rating = $rating ?: 5; // fallback
                                ?>

                                <div class="swiper-slide client-reivew-box">
                                    <div class="client-review-content">

                                        <!-- Rating -->
                                        <ul class="review-rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <li>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/Star-icon.svg"
                                                        alt="star" height="30" width="30"
                                                        style="<?php echo $i <= $rating ? '' : 'opacity:0.3;'; ?>">
                                                </li>
                                            <?php endfor; ?>
                                        </ul>

                                        <!-- Review text -->
                                        <p class="client-review-text">
                                            “<?php echo wp_trim_words(get_the_content(), 25); ?>”
                                        </p>

                                        <!-- Client profile -->
                                        <div class="client-profile">

                                            <picture class="client-image">
                                                <?php if (has_post_thumbnail()): ?>
                                                    <?php the_post_thumbnail('thumbnail', [
                                                        'alt' => get_the_title(),
                                                        'width' => 54,
                                                        'height' => 54,
                                                    ]); ?>
                                                <?php endif; ?>
                                            </picture>

                                            <div class="client-detail">
                                                <h3 class="client-name"><?php the_title(); ?></h3>

                                                <?php if (has_excerpt()): ?>
                                                    <p><?php the_excerpt(); ?></p>
                                                <?php endif; ?>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>

                    </div>
                </div>

                <!-- Navigation buttons -->
                <div class="client-prev swiper-button-prev">
                    <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M6.03174 0.150476C6.29382 0.375115 6.32417 0.769677 6.09953 1.03176L1.44817 6.45834L6.09953 11.8849C6.32417 12.147 6.29382 12.5416 6.03174 12.7662C5.76967 12.9909 5.3751 12.9605 5.15046 12.6984L0.150465 6.86509C-0.0501549 6.63103 -0.0501549 6.28566 0.150465 6.0516L5.15046 0.218267C5.3751 -0.043812 5.76967 -0.0741629 6.03174 0.150476Z"
                            fill="#27B08F" />
                    </svg>
                </div>
                <div class="client-next swiper-button-next">
                    <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M6.03174 0.150476C6.29382 0.375115 6.32417 0.769677 6.09953 1.03176L1.44817 6.45834L6.09953 11.8849C6.32417 12.147 6.29382 12.5416 6.03174 12.7662C5.76967 12.9909 5.3751 12.9605 5.15046 12.6984L0.150465 6.86509C-0.0501549 6.63103 -0.0501549 6.28566 0.150465 6.0516L5.15046 0.218267C5.3751 -0.043812 5.76967 -0.0741629 6.03174 0.150476Z"
                            fill="#27B08F" />
                    </svg>
                </div>
            </div>
        </div>
    </section>


<!-- We Are Help Section -->

<?php
// We Are Help Section with Contact Form
if (function_exists('get_field')) {
    // Get individual fields directly instead of grouping
    $section_image = get_field('section_image') ?? array();
    $main_image_alt = !empty($section_image['alt']) ? $section_image['alt'] : 'We are here to help';
    
    $contact_info = get_field('contact_info') ?? array();
    $phone_numbers = $contact_info['phone_numbers'] ?? array();
    $email = $contact_info['email'] ?? '';
    $address = $contact_info['address'] ?? '';
    
    $form_title = get_field('form_title') ?? "We're Here to Help";
    $form_subtitle = get_field('form_subtitle') ?? 'Bring Your Vision to Life With Us';
    $form_id = get_field('form_id') ?? '';
    
    if ($section_image || $phone_numbers || $email || $address || $form_id) {
        ?>

        <section class="we-are-on-help py-60">
            <div class="container">
                <div class="we-are-inner-portion">
                    <div class="left-side-portion-we-are">
                        <div class="image-portion-inner">
                            <?php if (!empty($section_image)): ?>
                                <picture>
                                    <img src="<?php echo esc_url($section_image['url']); ?>" class="collaborate-main-img" alt="<?php echo esc_attr($main_image_alt); ?>" />
                                </picture>
                            <?php endif; ?>
                            
                            <div class="bottom-contact-part">
                                <h6>Contact</h6>
                                <div class="contact-grid">
                                    <?php if (!empty($phone_numbers)): ?>
                                        <div class="contact-no-wrap">
                                            <div class="left-common-icon">
                                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/calls.svg" class="img-fluid collaborate-icon" alt="call">
                                            </div>
                                            <div class="right-common-details">
                                                <?php foreach ($phone_numbers as $phone): ?>
                                                    <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone['number'])); ?>" class="contact-no-link"><?php echo esc_html($phone['number']); ?></a>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($email)): ?>
                                        <div class="contact-no-wrap align-items-center">
                                            <div class="left-common-icon">
                                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/messages.svg" class="img-fluid collaborate-icon" alt="messages">
                                            </div>
                                            <div class="right-common-details">
                                                <a href="mailto:<?php echo esc_attr($email); ?>" class="f-menu-link"><?php echo esc_html($email); ?></a>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($address)): ?>
                                        <div class="contact-no-wrap align-items-center">
                                            <div class="left-common-icon">
                                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/maps.svg" class="img-fluid collaborate-icon" alt="maps">
                                            </div>
                                            <div class="right-common-details">
                                                <p><?php echo wp_kses_post($address); ?></p>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="right-side-portion-we-are get-in-touch-section">
                        <h2 class="section-title"><?php echo esc_html($form_title); ?></h2>
                        <p><?php echo esc_html($form_subtitle); ?></p>
                        
                        <?php
                        if (!empty($form_id)) {
                            echo do_shortcode($form_id);
                        }
                        ?>
                    </div>
                </div>
            </div>
        </section>

        <?php
    }
}

?>

<!-- template pasts code accordion faq -->
<?php
 $accordion_section = get_field('accordion_section',$term);
if (empty($accordion_section)) {
    return;
}

$heading = $accordion_section['heading'] ?? 'Frequently Asked Questions';
$items = $accordion_section['items'] ?? array();

if (empty($items)) {
    return;
}
?>
    <section class="faq-questions py-60">
        <div class="container">
            <div class="faq-inner-main">
                <div class="faq-heading">
                    <h3 class="sub-heading-faq"><?php echo esc_html($heading); ?></h3>
                </div>
                <div class="faq-paragraph">
                    <div class="accordion" id="accordionExample">
                        <?php
                        foreach ($items as $index => $item) {
                            $question = $item['question'] ?? '';
                            $answer = $item['answer'] ?? '';
                            
                            if (empty($question) || empty($answer)) {
                                continue;
                            }
                            
                            // Generate unique collapse ID
                            $collapse_id = 'collapse' . ($index + 1);
                            // Make first item expanded, rest collapsed
                            $is_first = $index === 0;
                            $active_class = $is_first ? '' : 'collapsed';
                            $show_class = $is_first ? 'show' : '';
                            $aria_expanded = $is_first ? 'true' : 'false';
                            ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button <?php echo esc_attr($active_class); ?>" 
                                            type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#<?php echo esc_attr($collapse_id); ?>"
                                            aria-expanded="<?php echo esc_attr($aria_expanded); ?>" 
                                            aria-controls="<?php echo esc_attr($collapse_id); ?>">
                                        <?php echo esc_html($question); ?>
                                    </button>
                                </h2>
                                <div id="<?php echo esc_attr($collapse_id); ?>" 
                                    class="accordion-collapse collapse <?php echo esc_attr($show_class); ?>" 
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <?php echo wp_kses_post(nl2br($answer)); ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!-- FAQ Related code over here -->

<!-- Text marquee section -->
<?php get_template_part('template-parts/marquee', 'section'); ?>

<?php get_footer(); ?>