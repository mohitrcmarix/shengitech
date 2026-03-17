<?php
/* 
Template Name: Individual Case Study
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

get_header(); ?>
<!-- Inner banner section -->
<?php get_template_part( 'template-parts/banner', 'section' ); ?>

<!-- Common Inner Section start here -->
<?php get_template_part( 'template-parts/green', 'section' ); ?>

<!-- Client Introduction -->
 <?php
$section_title      = get_field('section_title');
$left_content       = get_field('left_content');
$testimonial_quote  = get_field('testimonial_quote');
$avatar_image       = get_field('avatar_image');
$client_name        = get_field('client_name');
$client_designation = get_field('client_designation');

/* If no content exists, do not render section */
if ( ! $section_title && ! $left_content && ! $testimonial_quote ) {
    return;
}
?>
<section class="py-60 client-introduction-all bg-color-added">
    <div class="container">
        <div class="client-introduction">

            <?php if ( $section_title ) : ?>
                <h3><?php echo esc_html( $section_title ); ?></h3>
            <?php endif; ?>

            <div class="client-introduction-inner">

                <!-- Left Content -->
                <?php if ( $left_content ) : ?>
                    <div class="left-side-client-part">
                        <?php echo wp_kses_post( $left_content ); ?>
                    </div>
                <?php endif; ?>

                <!-- Right Testimonial -->
                <?php if ( $testimonial_quote ) : ?>
                    <div class="right-side-all-inner">
                        <div class="right-side-client-part">
                            <div class="grid-flex-inner">

                                <div class="testimonial-quote">
                                    <?php echo wp_kses_post( $testimonial_quote ); ?>
                                </div>

                                <?php if ( $avatar_image || $client_name || $client_designation ) : ?>
                                    <div class="avatar-img">

                                        <?php if ( $avatar_image ) : ?>
                                            <img src="<?php echo esc_url( $avatar_image['url'] ); ?>"
                                                 alt="<?php echo esc_attr( $avatar_image['alt'] ); ?>"
                                                 class="img-fluid avatar-main-cls">
                                        <?php endif; ?>

                                        <div class="flexing-columns">

                                            <?php if ( $client_name ) : ?>
                                                <div class="dummy-text">
                                                    <p><?php echo esc_html( $client_name ); ?></p>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ( $client_designation ) : ?>
                                                <div class="inner-texted">
                                                    <span><?php echo esc_html( $client_designation ); ?></span>
                                                </div>
                                            <?php endif; ?>

                                        </div>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>

<!-- Understanding the challenge start here -->
<?php if ( have_rows('challenge_sections') ) : ?>
    <?php while ( have_rows('challenge_sections') ) : the_row();

        $title        = get_sub_field('section_title');
        $description  = get_sub_field('description');
        $sub_heading  = get_sub_field('sub_heading');
        $bottom_text  = get_sub_field('bottom_text');
        $image        = get_sub_field('right_image');
        $reverse      = get_sub_field('reverse_layout');

        $section_class = $reverse ? 'bg-color-added' : '';
        $flex_class    = $reverse ? 'flex-direction-reverse-cls' : '';
    ?>

    <section class="py-60 understand-challenge <?php echo esc_attr( $section_class ); ?>">
        <div class="container">
            <div class="understand-flexing <?php echo esc_attr( $flex_class ); ?>">

                <!-- Left Content -->
                <div class="understand-challenge-inner">

                    <?php if ( $title ) : ?>
                        <h3 class="main-heading"><?php echo esc_html( $title ); ?></h3>
                    <?php endif; ?>

                    <?php if ( $description ) : ?>
                        <div class="common-paragrph">
                            <?php echo wp_kses_post( $description ); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $sub_heading ) : ?>
                        <h6 class="subheading-cls"><?php echo esc_html( $sub_heading ); ?></h6>
                    <?php endif; ?>

                    <?php if ( have_rows('bullet_points') ) : ?>
                        <ul class="challenge-listing">
                            <?php while ( have_rows('bullet_points') ) : the_row(); ?>
                                <li>
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/marked-check.svg" alt="icon">
                                    <?php echo esc_html( get_sub_field('point_text') ); ?>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if ( $bottom_text ) : ?>
                        <p class="subheading-parent"><?php echo esc_html( $bottom_text ); ?></p>
                    <?php endif; ?>

                </div>

                <!-- Right Image -->
                <?php if ( $image ) : ?>
                    <div class="understand-right-part">
                        <div class="understand-challenge-img">
                            <img src="<?php echo esc_url( $image['url'] ); ?>"
                                 alt="<?php echo esc_attr( $image['alt'] ); ?>"
                                 class="img-fluid">
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </section>

    <?php endwhile; ?>
<?php endif; ?>
 
<!-- Results and Impact Section -->
<?php if ( have_rows('case_study_sections') ) : ?>
     <?php $list_count = 0; ?>

    <?php while ( have_rows('case_study_sections') ) : the_row(); ?>

        <?php
        $bg = get_sub_field('background_color') ? 'bg-color-added' : '';
        ?>

        <!-- ================= TEXT SECTION ================= -->
        <?php if ( get_row_layout() === 'text_section' ) : ?>

            <section class="project-execution py-60 <?php echo esc_attr($bg); ?>">
                <div class="container">
                    <div class="execution-inner">

                        <?php if ( get_sub_field('heading') ) : ?>
                            <h6><?php echo esc_html( get_sub_field('heading') ); ?></h6>
                        <?php endif; ?>

                        <?php if ( get_sub_field('content') ) : ?>
                            <div class="content-area">
                                <?php echo wp_kses_post( get_sub_field('content') ); ?>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </section>

        <?php endif; ?>

        <!-- ================= LIST SECTION ================= -->
        <?php if ( get_row_layout() === 'list_section' ) : ?>
             <?php
            $list_count++;

            if ( $list_count === 1 ) {
                // First list section
                $section_class = 'result-delivered-section';
                $inner_class   = 'result-del';
            } else {
                // Second (or more) list section
                $section_class = 'explore-erp-page';
                $inner_class   = 'explore-erp-inner';
            }
            ?>

            <section class="<?php echo esc_attr( $section_class ); ?> py-60 <?php echo esc_attr( $bg ); ?>">
                <div class="container">
                    <div class="result-del">

                        <?php if ( get_sub_field('heading') ) : ?>
                            <h3 class="main-heading"><?php echo esc_html( get_sub_field('heading') ); ?></h3>
                        <?php endif; ?>

                        <?php if ( have_rows('list_items') ) : ?>
                            <ul class="challenge-listing">
                                <?php while ( have_rows('list_items') ) : the_row(); ?>
                                    <li>
                                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/marked-check.svg" alt="icon">
                                        <?php echo esc_html( get_sub_field('item_text') ); ?>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        <?php endif; ?>

                    </div>
                </div>
            </section>

        <?php endif; ?>

    <?php endwhile; ?>
<?php endif; ?>

<!-- What We Do Section -->
<?php get_template_part( 'template-parts/whatwedo', 'section' ); ?>
<?php get_template_part('template-parts/we-are-help'); ?>
<!-- Text marquee section -->
<?php get_template_part( 'template-parts/marquee', 'section' ); ?>

<?php get_footer(); ?>