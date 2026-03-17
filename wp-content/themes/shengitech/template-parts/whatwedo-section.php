<?php
/**
 *  What We Do Section
 *
 * @package WordPress
 */
?>
<?php

$term=get_queried_object();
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