<section class="latest-blog-section py-60">
    <div class="container">
        <div class="title-wrap text-center">
            <h2 class="section-title">Explore Our Latest Blogs</h2>
        </div>
        <div class="blogs-swiper">
            <div class="swiper blogs-swiper-wrap">
                <div class="swiper-wrapper">
                 <?php
                    $args = array(
                        'post_type' => 'post',
                        'posts_per_page' => 6,
                        'post_status' => 'publish'
                    );
                    // Define color palette
                    $colors = [
                        '#c0c1ff', '#e1b7fd', '#87d0f8', '#92ebfd',
                        '#a0fac1', '#ecb18a', '#ddec78', '#d0f093'
                    ];

                    $category_colors = []; // map of category slug => color
                    $color_index = 0;

                    $latest_posts = new WP_Query($args);

                    if ($latest_posts->have_posts()):
                        while ($latest_posts->have_posts()):
                            $latest_posts->the_post();
                            $categories = get_the_category();
                            ?>
                            <div class="swiper-slide blog-box">

                                <picture class="blog-img">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php
                                        if (has_post_thumbnail()) {
                                            the_post_thumbnail('medium', array(
                                                'alt' => get_the_title(),
                                                'width' => 413,
                                                'height' => 300
                                            ));
                                        }
                                        ?>
                                    </a>
                                </picture>

                                <div class="blog-info">
                                    <div class="cat-date-wrap">
                                         <div class="flexwrapcls">
                                        <?php if (!empty($categories)):
                                            foreach ($categories as $cat):
                                                $slug = $cat->slug;

                                                // Assign color to category if not already assigned
                                                if (!isset($category_colors[$slug])) {
                                                    $category_colors[$slug] = $colors[$color_index % count($colors)];
                                                    $color_index++;
                                                }

                                                $bg_color = $category_colors[$slug];
                                                ?>
                                                <span class="tag <?php echo esc_attr($slug); ?>" style="background-color: <?php echo esc_attr($bg_color); ?>;">
                                                    <?php echo esc_html($cat->name); ?>
                                                </span>
                                            <?php endforeach;
                                        endif; ?>

                                        <!-- Publish Date -->
                                        <span class="tag date">
                                            <?php echo get_the_date('F j, Y'); ?>
                                        </span>
                                    </div>
                                        <!-- Comment Icon -->
                                        <a href="<?php the_permalink(); ?>#comment-section" class="chat-box">
                                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/chat-icon.svg"
                                                alt="chat" height="24" width="24">
                                        </a>

                                    </div>

                                    <!-- Title -->
                                    <h3 class="blog-title">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>

                                    <!-- Excerpt -->
                                    <p>
                                        <?php echo wp_trim_words(get_the_excerpt(), 22, '.......'); ?>
                                    </p>

                                    <!-- Read More -->
                                    <a href="<?php the_permalink(); ?>" class="primary-btn">Read More</a>
                                </div>

                            </div>

                        <?php endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            </div>

            <!-- Navigation buttons -->
            <div class="blogs-prev swiper-button-prev">
                <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M6.03174 0.150476C6.29382 0.375115 6.32417 0.769677 6.09953 1.03176L1.44817 6.45834L6.09953 11.8849C6.32417 12.147 6.29382 12.5416 6.03174 12.7662C5.76967 12.9909 5.3751 12.9605 5.15046 12.6984L0.150465 6.86509C-0.0501549 6.63103 -0.0501549 6.28566 0.150465 6.0516L5.15046 0.218267C5.3751 -0.043812 5.76967 -0.0741629 6.03174 0.150476Z"
                        fill="#27B08F" />
                </svg>
            </div>
            <div class="blogs-next swiper-button-next">
                <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M6.03174 0.150476C6.29382 0.375115 6.32417 0.769677 6.09953 1.03176L1.44817 6.45834L6.09953 11.8849C6.32417 12.147 6.29382 12.5416 6.03174 12.7662C5.76967 12.9909 5.3751 12.9605 5.15046 12.6984L0.150465 6.86509C-0.0501549 6.63103 -0.0501549 6.28566 0.150465 6.0516L5.15046 0.218267C5.3751 -0.043812 5.76967 -0.0741629 6.03174 0.150476Z"
                        fill="#27B08F" />
                </svg>
            </div>

        </div>
    </div>
</section>