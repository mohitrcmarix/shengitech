<?php
/**
 * Case Studies Section
 *
 * @package WordPress
 */
?>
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
