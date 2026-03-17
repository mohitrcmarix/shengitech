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

<?php 

$other_services = get_field('other_services',$term); 

?>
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

<!-- template/parts code case studies -->
<section class="case-studeis-section py-60">
    <div class="container">
       <?php
       $term = get_queried_object();
        $case_title = get_field( 'case_studie_title',$term );
        $case_desc  = get_field( 'case_studie_description',$term );
        ?>

        <div class="title-wrap text-center">
            <?php if ( $case_title ) : ?>
                <h2 class="section-title">
                    <?php echo esc_html( $case_title ); ?>
                </h2>
            <?php endif; ?>

            <?php if ( $case_desc ) : ?>
                <p class="sub-title">
                    <?php echo esc_html( $case_desc ); ?>
                </p>
            <?php endif; ?>
        </div>


        <div class="case-studeis-swiper">
            <div class="swiper-wrapper">

                <?php
                // WP_Query for case_studies CPT
                $args = array(
                    'post_type'      => 'case_studies',
                    'posts_per_page' => -1, // all case studies, you can limit it
                    'orderby'        => 'date',
                    'order'          => 'ASC',
                );
                $case_query = new WP_Query( $args );
                $count = 1;

                if ( $case_query->have_posts() ) :
                    while ( $case_query->have_posts() ) : $case_query->the_post(); ?>
                        <div class="swiper-slide">
                            <picture class="case-img">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <?php the_post_thumbnail( 'medium_large' ); ?>
                                <?php else : ?>
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/casestudy-img.webp" alt="<?php the_title(); ?>">
                                <?php endif; ?>
                            </picture>

                            <span class="case-number"><?php echo sprintf('%02d', $count); ?></span>

                            <a href="<?php the_permalink(); ?>" class="case-link">
                                <span><?php the_title(); ?></span>
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M3.75 1.5C3.33579 1.5 3 1.16421 3 0.75C3 0.335786 3.33579 0 3.75 0H12.75C13.1642 0 13.5 0.335786 13.5 0.75V9.75C13.5 10.1642 13.1642 10.5 12.75 10.5C12.3358 10.5 12 10.1642 12 9.75V2.56066L1.28033 13.2803C0.987437 13.5732 0.512563 13.5732 0.21967 13.2803C-0.0732233 12.9874 -0.0732233 12.5126 0.21967 12.2197L10.9393 1.5H3.75Z" fill="#27B08F"/>
                                </svg>
                            </a>
                        </div>
                    <?php 
                    $count++;
                    endwhile;
                endif;
                wp_reset_postdata();
                ?>

            </div>
        </div>
    </div>
</section>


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

<!-- Template/parts code  what we do  -->
<?php 
$has_title = get_field('what_we_do_title',$term);
$has_desc = get_field('what_we_do_description',$term);
$has_slider = have_rows('what_we_do_slider',$term);

if ($has_title || $has_desc || $has_slider):
    ?>
    <section class="what-we-do-section py-60">
        <div class="cta-vector">
            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/we-do-vector.svg" alt="we-do-vector"
                height="294" width="441">
        </div>

        <div class="container">

            <!-- Title -->
            <div class="title-wrap text-center">
                <?php if ($has_title): ?>
                    <h2 class="section-title"><?php echo esc_html($has_title); ?></h2>
                <?php endif; ?>

                <?php if ($has_desc): ?>
                    <p class="sub-title"><?php echo esc_html($has_desc); ?></p>
                <?php endif; ?>
            </div>

            <?php if ($has_slider): ?>
                <div class="what-we-thumb-slider">

                    <!-- ================= Main Slider ================= -->
                    <div class="swiper what-we-slide">
                        <div class="swiper-wrapper">

                            <?php if (have_rows('what_we_do_slider',$term)): ?>
                                <?php while (have_rows('what_we_do_slider',$term)):
                                    the_row();

                                    $image = get_sub_field('slider_image');
                                    $title = get_sub_field('slider_title');
                                    $desc = get_sub_field('slider_title_description');
                                    $link = get_sub_field('slider_link');
                                    ?>

                                    <div class="swiper-slide">
                                        <div class="service-image">
                                            <?php if ($image): ?>
                                                <img src="<?php echo esc_url($image['url']); ?>"
                                                    alt="<?php echo esc_attr($image['alt']); ?>">
                                            <?php endif; ?>
                                        </div>

                                        <div class="service-content">
                                            <?php if ($title): ?>
                                                <h2 class="service-title"><?php echo esc_html($title); ?></h2>
                                            <?php endif; ?>

                                            <?php if ($desc): ?>
                                                <p class="service-description"><?php echo esc_html($desc); ?></p>
                                            <?php endif; ?>

                                            <?php if ($link): ?>
                                                <a href="<?php echo esc_url($link['url']); ?>" class="learmore-link"
                                                    target="<?php echo esc_attr($link['target'] ?: '_self'); ?>">
                                                    <?php echo esc_html($link['title']); ?>
                                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/link-arrow.svg"
                                                        alt="Link" height="13" width="18">
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                <?php endwhile; ?>
                            <?php endif; ?>

                        </div>
                    </div>

                    <!-- Navigation -->
                    <div class="what-we-prev swiper-button-prev">
                        <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M6.03174 0.150476C6.29382 0.375115 6.32417 0.769677 6.09953 1.03176L1.44817 6.45834L6.09953 11.8849C6.32417 12.147 6.29382 12.5416 6.03174 12.7662C5.76967 12.9909 5.3751 12.9605 5.15046 12.6984L0.150465 6.86509C-0.0501549 6.63103 -0.0501549 6.28566 0.150465 6.0516L5.15046 0.218267C5.3751 -0.043812 5.76967 -0.0741629 6.03174 0.150476Z"
                                fill="#27B08F" />
                        </svg>
                    </div>
                    <div class="what-we-next swiper-button-next">
                        <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M6.03174 0.150476C6.29382 0.375115 6.32417 0.769677 6.09953 1.03176L1.44817 6.45834L6.09953 11.8849C6.32417 12.147 6.29382 12.5416 6.03174 12.7662C5.76967 12.9909 5.3751 12.9605 5.15046 12.6984L0.150465 6.86509C-0.0501549 6.63103 -0.0501549 6.28566 0.150465 6.0516L5.15046 0.218267C5.3751 -0.043812 5.76967 -0.0741629 6.03174 0.150476Z"
                                fill="#27B08F" />
                        </svg>
                    </div>

                    <!-- ================= Thumbnail Slider ================= -->
                    <div class="swiper what-we-slide-thumbnail">
                        <div class="swiper-wrapper">

                            <?php if (have_rows('what_we_do_slider',$term)): ?>
                                <?php while (have_rows('what_we_do_slider',$term)):
                                    the_row();

                                    $image = get_sub_field('slider_image');
                                    $title = get_sub_field('slider_title');
                                    $desc = get_sub_field('slider_title_description');
                                    $link = get_sub_field('slider_link');
                                    ?>

                                    <div class="swiper-slide">
                                        <?php if ($image): ?>
                                            <img src="<?php echo esc_url($image['url']); ?>"
                                                alt="<?php echo esc_attr($image['alt']); ?>">
                                        <?php endif; ?>

                                        <div class="service-content">
                                            <h2 class="service-title"><?php echo esc_html($title); ?></h2>
                                            <p class="service-description"><?php echo esc_html($desc); ?></p>

                                            <?php if ($link): ?>
                                                <a href="<?php echo esc_url($link['url']); ?>" class="learmore-link">
                                                    <?php echo esc_html($link['title']); ?>
                                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/link-arrow.svg"
                                                        alt="Link" height="13" width="18">
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                <?php endwhile; ?>
                            <?php endif; ?>

                        </div>
                    </div>

                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>


<!-- sssstemplate parts code get in touch Profile -->
<?php 
$corp_title       = get_field('get_our_corporate_profile_title',$term);
$corp_desc        = get_field('get_our_corporate_profile_desc',$term);
$corp_form        = get_field('get_our_corporate_form_shortcode',$term);

/* Show section only if any data exists */
if ( $corp_title || $corp_desc || $corp_form ) :
?>
    <section class="get-in-touch-section py-60 common-contact-banner case-studies-common">
        <div class="container">

            <?php if ( $corp_title ) : ?>
                <h2 class="section-title">
                    <?php echo esc_html( $corp_title ); ?>
                </h2>
            <?php endif; ?>

            <?php if ( $corp_desc ) : ?>
                <div class="section-description">
                    <?php echo wp_kses_post( $corp_desc ); ?>
                </div>
            <?php endif; ?>

            <form id="get-in-touch-form" class="get-in-touch-form mt-40" method="POST">
        <div class="contact-form-wrap comment-wrap">

            <div class="form-group fw-33">
                <label>First Name</label>
                <input type="text" name="first_name" placeholder="First Name" required class="form-control">
            </div>

            <div class="form-group fw-33">
                <label>Last Name</label>
                <input type="text" name="last_name" placeholder="Last Name" required class="form-control">
            </div>

            <div class="form-group fw-33">
                <label>Company</label>
                <input type="text" name="company" placeholder="Company" required class="form-control">
            </div>

            <div class="form-group fw-33">
                <label>Work Email Address</label>
                <input type="email" name="email" placeholder="Enter Work Email Address" required class="form-control">
            </div>

            <div class="form-group fw-33">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="Enter Phone Number" required class="form-control">
            </div>

        </div>

        <div class="common-flexed">
            <button type="submit" name="download_pdf" value="corporate-profile" class="primary-btn">Download Corporate Profile</button>
            <button type="submit" name="download_pdf" value="mass-transfer" class="primary-btn">Download Mass Transfer Brochure</button>
        </div>
    </form>
    </div>
</section>
<?php endif; ?>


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

<?php get_template_part('template-parts/marquee', 'section'); ?>

<?php
get_footer();
?>