<?php
/* 
Template Name: Blog New
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

get_header(); ?>
<!-- Inner banner section -->
<?php get_template_part( 'template-parts/banner', 'section' ); ?>

<!-- Blog listing secton -->
<section class="blog-listing-section py-60">
    <div class="container">

        <!-- Title -->
         <?php 
            $latest_blogs_title = get_field( 'latest_blogs_title' );
            if ( $latest_blogs_title ) :
         ?>
            <div class="title-wrap">
                <h2 class="section-title"><?php echo esc_html( $latest_blogs_title ); ?></h2>
            </div>
        <?php endif; ?>
            <?php
            $colors = [
                    '#ddec78', '#d0f093', '#ecb18a', '#92ebfd',
                    '#a0fac1', '#c0c1ff', '#e1b7fd', '#87d0f8'
                ];
            $color_count = count($colors);              
        ?>

        <!-- Category Filter + Search -->
        <div class="blog-filer-wrap">
            <div class="fliter-list">
                <a href="#"
                class="tag all-tag active"
                data-cat="all">
                    <span>All</span>
                </a>
               <?php
                    $categories = get_categories();
                    foreach ( $categories as $cat ) :
                    $color = $colors[ $cat->term_id % $color_count ];
                    ?>
                    <a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"
                        class="tag"
                        data-cat="<?php echo esc_attr( $cat->term_id ); ?>"
                        >
                        <span style="--cat-color: <?php echo esc_attr($color); ?>;"><?php echo esc_html( $cat->name ); ?></span>
                    </a>
                    <?php endforeach; ?>
            </div>


            <!-- Search -->
            <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="search-form form-group">
                <input class="form-control" type="search" name="s"
                       placeholder="Search blogs..."
                       value="<?php echo get_search_query(); ?>">
                <button class="search-btn">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/search-icon.svg"
                         alt="search" height="15" width="15">
                </button>
            </form>
        </div>

        <!-- Blog Listing -->
        <div class="blog-box-list">

            <?php
            $paged = get_query_var( 'paged' ) ? get_query_var( 'paged' ) : 1;

            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => 6,
                'paged'          => $paged,
            );

            // Category filter
            if ( is_category() ) {
                $args['cat'] = get_queried_object_id();
            }

            // Search
            if ( get_search_query() ) {
                $args['s'] = get_search_query();
            }

            $blog_query = new WP_Query( $args );
            ?>

            <?php if ( $blog_query->have_posts() ) : ?>
                <?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); ?>

                    <div class="blog-box">

                        <picture class="blog-img">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'medium_large', array(
                                    'alt' => get_the_title(),
                                ) ); ?>
                            <?php else : ?>
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/blog-img.webp"
                                     alt="<?php the_title(); ?>" height="300" width="413">
                            <?php endif; ?>
                        </picture>

                        <div class="blog-info">
                            <div class="cat-date-wrap">

                            <div class="flexwrapcls">
                                <!-- Category -->
                             <?php
                                    $cats = get_the_category();

                                    if ( ! empty( $cats ) ) :
                                        foreach ( $cats as $cat ) :
                                            $color = $colors[ $cat->term_id % $color_count ];
                                            ?>
                                            <span class="tag"
                                                style="--cat-color: <?php echo esc_attr( $color ); ?>;">
                                                <?php echo esc_html( $cat->name ); ?>
                                            </span>
                                            <?php
                                        endforeach;
                                    endif;
                                    ?>

                                <!-- Date -->
                                <span class="tag date">
                                    <?php echo get_the_date(); ?>
                                </span>
                                
                            </div>
                                <!-- Comments -->
                                <a href="<?php comments_link(); ?>" class="chat-box">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/chat-icon.svg"
                                         alt="chat" height="24" width="24">
                                </a>
                            </div>

                            <h3 class="blog-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>

                            <p><?php echo wp_trim_words( get_the_excerpt(), 22 ); ?></p>

                            <a href="<?php the_permalink(); ?>" class="primary-btn">Read More</a>
                        </div>
                    </div>

                <?php endwhile; ?>

            <?php else : ?>
                <p class="no-blogs-found">No blogs found.</p>
            <?php endif; ?>

            <?php wp_reset_postdata(); ?>
        </div>

        <!-- Pagination -->
       <div class="pagination-wrap blog-page paginationwrapeed-cls">
            <?php
            echo paginate_links( array(
                'total'     => $blog_query->max_num_pages,
                'prev_text' => '&laquo;', // only left arrow
                'next_text' => '&raquo;', // only right arrow
            ) );
            ?>
        </div>


    </div>
</section>

<!-- Case Studies section -->
<?php get_template_part( 'template-parts/casestudies', 'section' ); ?>

<!-- What We Do Section -->
<?php get_template_part( 'template-parts/whatwedo', 'section' ); ?>

<!-- Achievements & News section -->
<section class="achievements-news-section py-60">
    <div class="container">
        <?php $achievements_and_news_title = get_field( 'achievements_and_news_title' );
        if ( $achievements_and_news_title ) : ?>
        <div class="title-wrap text-center">
            <h2 class="section-title"><?php echo esc_html( $achievements_and_news_title ); ?></h2>
        </div>
        <?php endif; ?>
        <div class="achievements-wrap">

            <?php
            $args = array(
                'post_type'      => 'achievements_news',
                'posts_per_page' => 3,
                'post_status'    => 'publish',
            );

            $achievements_query = new WP_Query( $args );

            if ( $achievements_query->have_posts() ) :
                while ( $achievements_query->have_posts() ) :
                    $achievements_query->the_post();
            ?>

                <div class="achievements-box">

                    <!-- Image -->
                    <picture class="achievements-img">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <?php the_post_thumbnail( 'medium_large', array(
                                'alt' => get_the_title(),
                            ) ); ?>
                        <?php else : ?>
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/blog-img.webp"
                                 alt="<?php the_title(); ?>" height="300" width="413">
                        <?php endif; ?>
                    </picture>

                    <div class="achievements-info">

                        <!-- Category / Tag -->
                        <?php
                        $terms = get_the_terms( get_the_ID(), 'achievements_news_categories' ); // or achievement_category
                        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) :
                        ?>
                            <span class="tag">
                                <?php echo esc_html( $terms[0]->name ); ?>
                            </span>
                        <?php endif; ?>

                        <!-- Title -->
                        <h3 class="achievements-title">
                            <?php the_title(); ?>
                        </h3>

                        <!-- Description -->
                        <p>
                            <?php echo wp_trim_words( get_the_excerpt(), 18 ); ?>
                        </p>

                        <!-- Link -->
                        <a href="<?php the_permalink(); ?>" class="primary-btn">
                            Read More
                        </a>

                    </div>
                </div>

            <?php
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>No achievements found.</p>';
            endif;
            ?>

        </div>
    </div>
</section>



<!-- Subscribe to our newsletter Section -->
<?php get_template_part( 'template-parts/our', 'newsletter' ); ?>

<!-- Text marquee section -->
<?php get_template_part( 'template-parts/marquee', 'section' ); ?>

<?php get_footer(); ?>