<?php
/**
 * Client Testimonials
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SHEngitech
 */

?>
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