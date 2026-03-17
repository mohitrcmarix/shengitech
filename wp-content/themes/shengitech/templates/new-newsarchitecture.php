<?php
/* 
Template Name: News and Achievements
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

get_header(); ?>
<!-- Inner banner section -->
<?php get_template_part( 'template-parts/banner', 'section' ); ?>
<?php
    $news_title       = get_field('news_title');
    $news_description = get_field('news_description');
?>
 <!-- stay updated new section -->
  <section class="stay-updated-news py-60">
    <div class="container">
      <div class="stay-updated-inner-portion">

        <?php if ( $news_title ) : ?>
            <h3 class="news-title">
                <?php echo esc_html( $news_title ); ?>
            </h3>
        <?php endif; ?>

        <?php if ( $news_description ) : ?>
            <div class="news-description">
                <?php echo wp_kses_post( $news_description ); ?>
            </div>
        <?php endif; ?>

      </div>
        <div class="latest-news-card" id="news-container">
            <?php
            $args = array(
                'post_type'      => 'achievements_news',
                'posts_per_page' => 3,
                'paged'          => 1,
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'achievements_news_categories',
                        'field'    => 'slug',
                        'terms'    => 'news',
                    ),
                ),
            );

            $news_query = new WP_Query($args);

            if ($news_query->have_posts()):
                while ($news_query->have_posts()): $news_query->the_post();
            ?>
                <div class="news-common-card">
                    <div class="news-card-img">
                        <?php the_post_thumbnail('medium', ['class' => 'img-fluid']); ?>
                    </div>

                    <div class="news-card-content">
                        <div class="news-badge-cls">
                            <span class="badge-all">News</span>
                        </div>

                        <h6 class="sub-added-all"><?php the_title(); ?></h6>
                        <p class="sub-heading-pg">
                            <?php echo wp_trim_words(get_the_excerpt(), 22); ?>
                        </p>
                    </div>
                </div>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            
            ?>
        </div>

        <div class="load-more-btn-cls text-center">
            <button 
                class="primary-btn load-more-news"
                data-page="1">
                <?php _e(' Load More' ); ?>
            </button>
        </div>
    </div>
  </section>
 
  <!-- Celebrating Achievements -->
<?php
    $achievements_title = get_field('achievements_title');
    $achievements_desc  = get_field('achievements_description');
?>

  <section class="celebrating-achievements py-60">
    <div class="container">
      <div class="celebrating-ineer">
       <div class="celebrating-left">
            <?php if ($achievements_title) : ?>
                <h4><?php echo esc_html($achievements_title); ?></h4>
            <?php endif; ?>

            <?php if ($achievements_desc) : ?>
                <?php echo wp_kses_post($achievements_desc); ?>
            <?php endif; ?>
        </div>
        <?php
            $args = array(
                'post_type'      => 'achievements_news',
                'posts_per_page' => -1, // show all posts
                'tax_query'      => array(
                    array(
                        'taxonomy' => 'achievements_news_categories',
                        'field'    => 'slug',
                        'terms'    => 'achievements',
                    ),
                ),
            );

            $achievements_query = new WP_Query($args);
            ?>

         <div class="celebrating-right">
        <div class="swiper celebrating-slider">
          <div class="swiper-wrapper">

            <?php if ($achievements_query->have_posts()) : ?>
              <?php while ($achievements_query->have_posts()) : $achievements_query->the_post(); ?>

                <div class="swiper-slide celebrating-inside">
                  <picture class="all-common-img-cls">
                    <?php if (has_post_thumbnail()) : ?>
                      <?php the_post_thumbnail('full', [
                        'class' => 'img-fluid',
                        'alt'   => get_the_title(),
                      ]); ?>
                    <?php endif; ?>
                  </picture>

                  <h6><?php the_title(); ?></h6>

                  <p><?php echo wp_trim_words(get_the_content(), 18); ?></p>
                </div>

              <?php endwhile; wp_reset_postdata(); ?>
            <?php endif; ?>

          </div>
        </div>
      </div>

      </div>
    </div>
  </section>
  <!-- Celebrating Achievements -->

<!-- Case Studies secton -->
<?php get_template_part( 'template-parts/casestudies', 'section' ); ?>

<!-- Common Journey Section start here -->
<?php get_template_part( 'template-parts/our', 'journey' ); ?>

<!-- Client Testimonials Section -->
<?php get_template_part('template-parts/client', 'testimonials'); ?>

<!-- Text marquee section -->
<?php get_template_part( 'template-parts/marquee', 'section' ); ?>
 <script>
    document.addEventListener("DOMContentLoaded", function () {
      const swiper = new Swiper(".celebrating-slider", {
        slidesPerView: 2.5,
        spaceBetween: 40,
        loop: false,
        speed: 600,
        grabCursor: true,

        freeMode: {
          enabled: true,
          sticky: true,
          momentum: true,
          momentumRatio: 0.6,
          momentumBounce: true,
          momentumBounceRatio: 0.6
        },

        // ✅ Make end drag feel natural (not dead)
        resistance: true,
        resistanceRatio: 0.6,
        followFinger: true,
        touchReleaseOnEdges: false,

        watchSlidesProgress: true,
        watchOverflow: true,
        observer: true,
        observeParents: true,

        breakpoints: {
          1920: { slidesPerView: 4.5, spaceBetween: 40 },
          1440: { slidesPerView: 3.5, spaceBetween: 40 },
          1281: { slidesPerView: 3.5, spaceBetween: 40 },
          1028: { slidesPerView: 3.2, spaceBetween: 30 },
          991: { slidesPerView: 3, spaceBetween: 20 },
          680: { slidesPerView: 2.3, spaceBetween: 15 },
          480: { slidesPerView: 1.8, spaceBetween: 15 },
          390: { slidesPerView: 1.4, spaceBetween: 10 },
          320: { slidesPerView: 1.2, spaceBetween: 10 }
        }
      });

      window.addEventListener("load", function () {
        swiper.update();
      });

      window.addEventListener("resize", function () {
        swiper.update();
      });
    });
  </script>
<?php get_footer(); ?>