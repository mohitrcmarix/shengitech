<?php
/**
 * Search Results Template
 *
 * @package SHEngitech
 */
get_header();
?>

<section class="blog-listing-section py-60">
    <div class="container">

        <!-- Title -->
        <div class="title-wrap">
            <h2 class="section-title">
                Search Results for: "<?php echo esc_html( get_search_query() ); ?>"
            </h2>
        </div>

        <!-- Blog Results -->
        <div class="blog-box-list">

            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>

                    <div class="blog-box">

                        <!-- Image -->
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

                                <!-- Category -->
                                <?php
                                $cats = get_the_category();
                                if ( ! empty( $cats ) ) :
                                ?>
                                    <span class="tag <?php echo esc_attr( $cats[0]->slug ); ?>">
                                        <?php echo esc_html( $cats[0]->name ); ?>
                                    </span>
                                <?php endif; ?>

                                <!-- Date -->
                                <span class="tag date">
                                    <?php echo get_the_date(); ?>
                                </span>

                                <!-- Comments -->
                                <a href="<?php comments_link(); ?>" class="chat-box">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/chat-icon.svg"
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
                            <p><?php echo wp_trim_words( get_the_excerpt(), 22 ); ?></p>

                            <a href="<?php the_permalink(); ?>" class="primary-btn">Read More</a>
                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else : ?>
                <p>No results found for your search.</p>
            <?php endif; ?>

        </div>

        <!-- Pagination -->
        <div class="pagination-wrap">
            <?php the_posts_pagination(); ?>
        </div>

    </div>
</section>

<?php
get_footer();
