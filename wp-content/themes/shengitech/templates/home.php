<?php
/* 
Template Name: Homepage
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

get_header(); ?>

<!-- Hero Slider Section -->
<section class="hero-banner-section pb-60">
  <div class="hero-banner-thumb-slider">

    <!-- Main Slider -->
    <div class="swiper hero-slider-content">
      <div class="swiper-wrapper">

        <?php if ( have_rows('hero_slides') ) : ?>
          <?php while ( have_rows('hero_slides') ) : the_row(); ?>

            <?php
              $title = get_sub_field('banner_title');
              $desc  = get_sub_field('banner_description');
              $btn   = get_sub_field('banner_button');
            ?>

            <div class="swiper-slide">
              <?php if ( $title ) : ?>
                <h2 class="banner-title"><?php echo esc_html( $title ); ?></h2>
              <?php endif; ?>

              <?php if ( $desc ) : ?>
                <p class="banner-description"><?php echo esc_html( $desc ); ?></p>
              <?php endif; ?>

              <?php if ( $btn ) : ?>
                <a href="<?php echo esc_url( $btn['url'] ); ?>"
                   class="learmore-link"
                   <?php if ( $btn['target'] ) echo 'target="' . esc_attr( $btn['target'] ) . '"'; ?>>
                  <?php echo esc_html( $btn['title'] ); ?>
                </a>
              <?php endif; ?>
            </div>

          <?php endwhile; ?>
        <?php endif; ?>

      </div>

      <!-- Navigation -->
      <div class="hero-slider-button">
          <div class="hero-slider-prev ">
            <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd"
                d="M6.03174 0.150476C6.29382 0.375115 6.32417 0.769677 6.09953 1.03176L1.44817 6.45834L6.09953 11.8849C6.32417 12.147 6.29382 12.5416 6.03174 12.7662C5.76967 12.9909 5.3751 12.9605 5.15046 12.6984L0.150465 6.86509C-0.0501549 6.63103 -0.0501549 6.28566 0.150465 6.0516L5.15046 0.218267C5.3751 -0.043812 5.76967 -0.0741629 6.03174 0.150476Z"
                fill="#27B08F" />
            </svg>
          </div>
          <div class="hero-slider-next ">
            <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd"
                d="M6.03174 0.150476C6.29382 0.375115 6.32417 0.769677 6.09953 1.03176L1.44817 6.45834L6.09953 11.8849C6.32417 12.147 6.29382 12.5416 6.03174 12.7662C5.76967 12.9909 5.3751 12.9605 5.15046 12.6984L0.150465 6.86509C-0.0501549 6.63103 -0.0501549 6.28566 0.150465 6.0516L5.15046 0.218267C5.3751 -0.043812 5.76967 -0.0741629 6.03174 0.150476Z"
                fill="#27B08F" />
            </svg>
          </div>
        </div>
    </div>

    <!-- Thumbnail Slider -->
    <div class="swiper hero-slider-thumbnail">
      <div class="swiper-wrapper">

        <?php if ( have_rows('hero_slides') ) : ?>
          <?php while ( have_rows('hero_slides') ) : the_row(); ?>

            <?php $image = get_sub_field('banner_image'); ?>

            <div class="swiper-slide">
              <?php if ( $image ) : ?>
                <img
                  src="<?php echo esc_url( $image['url'] ); ?>"
                  alt="<?php echo esc_attr( $image['alt'] ?: get_sub_field('banner_title') ); ?>"
                />
              <?php endif; ?>
            </div>

          <?php endwhile; ?>
        <?php endif; ?>

      </div>
    </div>

  </div>
</section>


<!-- Our Clients section -->
<?php
$clients_title = get_field('clients_title');
$clients_desc  = get_field('clients_title_description');
?>
<section class="home-our-clients-section py-60">
  <div class="container">

    <div class="title-wrap text-center">
      <?php if ( $clients_title ) : ?>
        <h2 class="section-title">
          <?php echo esc_html( $clients_title ); ?>
        </h2>
      <?php endif; ?>

      <?php if ( $clients_desc ) : ?>
        <p class="sub-title">
          <?php echo esc_html( $clients_desc ); ?>
        </p>
      <?php endif; ?>
    </div>

    <!-- Top Slider -->
    <?php if ( have_rows('client_logos') ) : ?>
      <div class="swiper home-logo-swiper">
        <div class="swiper-wrapper">

          <?php while ( have_rows('client_logos') ) : the_row(); 
            $logo = get_sub_field('logo_image');
          ?>
            <div class="swiper-slide">
              <?php if ( $logo ) : ?>
                <img
                  src="<?php echo esc_url( $logo['url'] ); ?>"
                  alt="<?php echo esc_attr( $logo['alt'] ?: 'Client Logo' ); ?>">
              <?php endif; ?>
            </div>
          <?php endwhile; ?>

        </div>
      </div>
    <?php endif; ?>

    <!-- Reverse Slider -->
    <?php if ( have_rows('client_logos_reverse') ) : ?>
      <div class="swiper home-logo-swiper-reverse">
        <div class="swiper-wrapper">

          <?php while ( have_rows('client_logos_reverse') ) : the_row(); 
            $logo = get_sub_field('logo_image');
          ?>
            <div class="swiper-slide">
              <?php if ( $logo ) : ?>
                <img
                  src="<?php echo esc_url( $logo['url'] ); ?>"
                  alt="<?php echo esc_attr( $logo['alt'] ?: 'Client Logo' ); ?>">
              <?php endif; ?>
            </div>
          <?php endwhile; ?>

        </div>
      </div>
    <?php endif; ?>

  </div>
</section>


<!-- Turnkey Solution Services related start here -->
<?php
$title    = get_field('section_title');
$subtitle = get_field('section_subtitle');
$items    = get_field('what_we_do_items');
?>
  <section class="solution-services-turnkey py-60 turnkey-project-cls what-we-do-home-cls">
    <div class="container">
      <div class="solutions-services-inner">
         <div class="solutions-services-left">
          <?php if ( $title ) : ?>
            <h3><?php echo esc_html( $title ); ?></h3>
          <?php endif; ?>

          <?php if ( $subtitle ) : ?>
            <p class="subtitle-all"><?php echo esc_html( $subtitle ); ?></p>
          <?php endif; ?>
        </div>
        <div class="solutions-services-right">
         <?php if( have_rows('what_we_do_items') ):
              while( have_rows('what_we_do_items') ) : the_row();
            $item_title = get_sub_field('item_title');
            $item_desc  = get_sub_field('item_description');
            $item_img   = get_sub_field('item_image');
            $item_link  = get_sub_field('item_link');
            if ( ! $item_title && ! $item_img ) {
              continue;
            }
            ?>
          <div class="hoverpart-clickpart">
           <?php if ( $item_title ) : ?>
              <div class="afterhoverremove clickexpandandhide">
                <h6 class="whenhovernone">
                  <?php echo esc_html( $item_title ); ?>
                </h6>
              </div>
            <?php endif; ?>
            <div class="initiallynone">
             <?php if ( $item_img ) : ?>
                <picture>
                  <img 
                    src="<?php echo esc_url( $item_img['url'] ); ?>" 
                    alt="<?php echo esc_attr( $item_img['alt'] ); ?>" 
                    class="img-fluid w-100">
                </picture>
              <?php endif; ?>
              <?php if ( $item_title ) : ?>
                <h6><?php echo esc_html( $item_title ); ?></h6>
              <?php endif; ?>
              <?php if ( $item_desc ) : ?>
                <?php echo wp_kses_post( $item_desc ); ?>
              <?php endif; ?>
              <?php if ( $item_link ) : 
                  $link_url = $item_link['url'];
                  $link_title = $item_link['title'];
                  $link_target = $item_link['target'] ? $item_link['target'] : '_self';
                  ?>
                  <a class="read-more-btn-cls" href="<?php echo esc_url( $link_url ); ?>" target="<?php echo esc_attr( $link_target ); ?>"><?php echo esc_html( $link_title ); ?></a>
              <?php endif; ?>
            </div>
          </div>
          <?php endwhile;
            endif; ?>
        </div>
      </div>
    </div>
  </section>
  
<!-- Turnkey Solution Services related over here -->

<!-- Why Choose Us section -->
<?php
$section_title    = get_field('why_choose_title');
$section_subtitle = get_field('why_choose_description');
$stats            = get_field('why_choose_stats');
?>

<?php if ( $section_title || $section_subtitle || $stats ) : ?>
<section class="why-choose-us py-60">
  <div class="container">

    <!-- TITLE -->
    <?php if ( $section_title || $section_subtitle ) : ?>
      <div class="title-wrap text-center">
        <?php if ( $section_title ) : ?>
          <h2 class="section-title"><?php echo esc_html( $section_title ); ?></h2>
        <?php endif; ?>

        <?php if ( $section_subtitle ) : ?>
          <p class="sub-title"><?php echo esc_html( $section_subtitle ); ?></p>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <!-- STATS -->
    <?php if ( $stats ) : ?>
      <div class="stats-grid">

        <?php foreach ( $stats as $stat ) :

          $icon   = $stat['stat_icon'] ?? '';
          $value  = $stat['stat_value'] ?? '';
          $suffix = $stat['stat_value_suffix'] ?? '';
          $label  = $stat['stat_label'] ?? '';

          if ( ! $value && ! $label ) {
            continue;
          }
        ?>
          <div class="stat-card">
            <div class="stat-grid-bg"></div>

            <?php if ( $icon ) : ?>
              <div class="stat-icon">
                <img 
                  src="<?php echo esc_url( $icon['url'] ); ?>" 
                  alt="<?php echo esc_attr( $icon['alt'] ); ?>">
              </div>
            <?php endif; ?>

            <?php if ( $value ) : ?>
              <div class="stat-value" data-count="<?php echo esc_attr( $value ); ?>">
                0<span class="stat-value-plus"><?php echo esc_html( $suffix ); ?></span>
                
                
              </div>
            <?php endif; ?>

            <?php if ( $label ) : ?>
              <div class="stat-label"><?php echo esc_html( $label ); ?></div>
            <?php endif; ?>
          </div>

        <?php endforeach; ?>

      </div>
    <?php endif; ?>

  </div>
</section>
<?php endif; ?>

<!-- Case Studies section -->
<section class="case-studies py-60">
  <div class="container">
    <?php
    $case_title    = get_field('case_studies_title');
    $case_subtitle = get_field('case_studies_subtitle');
    ?>

    <div class="title-wrap text-center">

      <?php if ( $case_title ) : ?>
        <h2 class="section-title">
          <?php echo esc_html( $case_title ); ?>
        </h2>
      <?php endif; ?>

      <?php if ( $case_subtitle ) : ?>
        <p class="sub-title">
          <?php echo esc_html( $case_subtitle ); ?>
        </p>
      <?php endif; ?>

    </div>

  </div>

  <div class="case-studies-slider-wrap">
    <div class="swiper case-studies-swiper">
      <div class="swiper-wrapper">

        <?php
        $args = [
          'post_type'      => 'case_studies',
          'posts_per_page' => -1,
          'post_status'    => 'publish',
        ];

        $case_query = new WP_Query( $args );
        $count = 1;

        if ( $case_query->have_posts() ) :
          while ( $case_query->have_posts() ) :
            $case_query->the_post();

            $image = get_the_post_thumbnail_url( get_the_ID(), 'large' );
            $excerpt = get_the_excerpt();
        ?>
          <div class="swiper-slide">
            <div class="case-studies-card">

              <div class="case-studies-top">
                <span class="case-studies-count">
                  <?php echo str_pad( $count, 2, '0', STR_PAD_LEFT ); ?>
                </span>

                <?php if ( $image ) : ?>
                  <div class="case-studies-image">
                    <img src="<?php echo esc_url( $image ); ?>" alt="<?php the_title_attribute(); ?>">
                  </div>
                <?php endif; ?>
              </div>

              <div class="case-studies-content">
                <h3 class="case-studies-content-title">
                  <?php the_title(); ?>
                  <a href="<?php the_permalink(); ?>">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/green-arrow.svg" alt="Green Arrow">
                  </a>
                </h3>

                <?php if ( $excerpt ) : ?>
                  <p class="case-studies-content-desc">
                    “<?php echo esc_html( $excerpt ); ?>”
                  </p>
                <?php endif; ?>
              </div>

            </div>
          </div>
        <?php
            $count++;
          endwhile;
          wp_reset_postdata();
        endif;
        ?>

      </div>
    </div>

    <!-- NAVIGATION -->
    <div class="case-studies-button">
        <div class="case-studies-prev ">
          <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd"
              d="M6.03174 0.150476C6.29382 0.375115 6.32417 0.769677 6.09953 1.03176L1.44817 6.45834L6.09953 11.8849C6.32417 12.147 6.29382 12.5416 6.03174 12.7662C5.76967 12.9909 5.3751 12.9605 5.15046 12.6984L0.150465 6.86509C-0.0501549 6.63103 -0.0501549 6.28566 0.150465 6.0516L5.15046 0.218267C5.3751 -0.043812 5.76967 -0.0741629 6.03174 0.150476Z"
              fill="#27B08F" />
          </svg>
        </div>
        <div class="case-studies-next ">
          <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd"
              d="M6.03174 0.150476C6.29382 0.375115 6.32417 0.769677 6.09953 1.03176L1.44817 6.45834L6.09953 11.8849C6.32417 12.147 6.29382 12.5416 6.03174 12.7662C5.76967 12.9909 5.3751 12.9605 5.15046 12.6984L0.150465 6.86509C-0.0501549 6.63103 -0.0501549 6.28566 0.150465 6.0516L5.15046 0.218267C5.3751 -0.043812 5.76967 -0.0741629 6.03174 0.150476Z"
              fill="#27B08F" />
          </svg>
        </div>
      </div>

  </div>
</section>

<?php get_template_part('template-parts/we-are-help'); ?>

 <script>
    document.addEventListener("DOMContentLoaded", () => {
      const container = document.querySelector(".solutions-services-right");
      const items = Array.from(document.querySelectorAll(".hoverpart-clickpart"));
      if (!container || !items.length) return;

      let activeIndex = -1; // ✅ IMPORTANT: so first open works

      function setActive(index) {
        if (index === activeIndex) return;
        activeIndex = index;

        items.forEach((item, i) => {
          item.classList.toggle("active", i === index);
        });
      }

      // ✅ Always open first initially
      setActive(0);

      // ✅ Perfect hover (works on first item after refresh)
      container.addEventListener("mouseover", (e) => {
        const item = e.target.closest(".hoverpart-clickpart");
        if (!item) return;

        const index = items.indexOf(item);
        if (index !== -1) setActive(index);
      });

      // ✅ Mobile click (optional)
      items.forEach((item, index) => {
        const trigger = item.querySelector(".clickexpandandhide");
        if (!trigger) return;

        trigger.addEventListener("click", (e) => {
          e.preventDefault();
          setActive(index);
        });
      });
    });
  </script>
  <script>
document.addEventListener("DOMContentLoaded", function () {
  const counters = document.querySelectorAll(".stat-value");
  let hasRun = false;

  function runCounters() {
    if (hasRun) return;

    counters.forEach(counter => {
      const target = parseInt(counter.getAttribute("data-count"), 10);
      let count = 0;
      const speed = 150; // smaller = faster

      function update() {
        const increment = Math.ceil(target / speed);

        if (count < target) {
          count += increment;
          if (count > target) count = target;
          counter.childNodes[0].nodeValue = count;
          requestAnimationFrame(update);
        } else {
          counter.childNodes[0].nodeValue = target;
        }
      }

      update();
    });

    hasRun = true;
  }

  window.addEventListener("scroll", function () {
    const firstCounter = document.querySelector(".stat-value");
    if (!firstCounter) return;

    const top = firstCounter.getBoundingClientRect().top;
    const winHeight = window.innerHeight;

    if (top < winHeight - 100) {
      runCounters();
    }
  });
});
</script>

<?php get_footer(); ?>