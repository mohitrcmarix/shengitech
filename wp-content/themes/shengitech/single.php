<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package SHEngitech
 */

get_header();
?>
<style>
    #comment-section {
        scroll-margin-top: 68px;
    }

    p.comment-form-cookies-consent {
        display: none !important;
    }

    .comment-reply-link {
        display: inline-block;
        margin-top: 8px;
        padding: 6px 14px;
        background: #000;
        color: #fff;
        border-radius: 4px;
        font-size: 14px;
        text-decoration: none;
    }

    .comment-reply-link:hover {
        background: #333;
    }

    .comment-box.reply {
        margin-left: 60px;
    }
</style>

<!-- Inner banner section -->
<section class="inner-common-banner" style="background: url(<?php echo has_post_thumbnail()
    ? get_the_post_thumbnail_url(get_the_ID(), 'full')
    : get_stylesheet_directory_uri() . '/assets/images/innver-banner.webp'; ?>) no-repeat;">
    <div class="container">
        <h1 class="banner-title"><?php the_title(); ?></h1>
    </div>
</section>


<!-- CMS Page content  -->
<section class="cms-page-content pt-60 pb-0">
    <div class="container">
        <?php the_content(); ?>
    </div>
</section>


<!-- Comment-section -->
<section class="comment-section pb-60" id="comment-section">
    <div class="container">

        <?php if (comments_open() || get_comments_number()): ?>
            <?php comments_template(); ?>
        <?php endif; ?>

    </div>

    <!-- here can i add code for entries and pagiantion  ? -->
</section>

<!-- Get in Touch section add comment section -->

<?php if (comments_open()): ?>

    <section class="get-in-touch-section py-60" id="respond">
        <div class="container">

            <h2 class="section-title leave-cmt-title" id="leave-cmt-title">
                Leave a Comment
            </h2>
            <?php
                $is_logged_in = is_user_logged_in();

                comment_form([
                    'title_reply'  => '',
                    'class_form'   => 'get-in-touch-form',
                    'label_submit' => 'Submit',
                    'class_submit' => 'primary-btn',

                    // Remove default notes & cookies
                    'comment_notes_before' => '',
                    'comment_notes_after'  => '',
                    'cookies'              => false,

                    // Build fields dynamically
                    'comment_field' => '
                        <div class="contact-form-wrap comment-wrap">

                            <div class="form-group full-form-field">
                                <label>Comment</label>
                                <textarea id="comment" name="comment" class="form-control" placeholder="Write Here" required></textarea>
                            </div>

                            ' . ( ! $is_logged_in ? '
                            <div class="form-group">
                                <label>First Name</label>
                                <input id="author" name="author" type="text" class="form-control" placeholder="First Name" required>
                            </div>

                            <div class="form-group">
                                <label>Work Email Address</label>
                                <input id="email" name="email" type="email" class="form-control" placeholder="Work Email Address" required>
                            </div>
                            ' : '' ) . '

                        </div>
                    ',

                    // Prevent WP from rendering default fields again
                    'fields' => [],

                    // Custom submit button
                    'submit_button' => '<button type="submit" class="%3$s">%4$s</button>',
                ]);

                ?>

            
        </div>
    </section>


<?php endif; ?>



<!-- <section class="get-in-touch-section py-60">
    <div class="container">
        <h2 class="section-title">Leave a Comment</h2>
        <form class="get-in-touch-form">
            <div class="contact-form-wrap comment-wrap">
                <div class="form-group full-form-field">
                    <label>Comment</label>
                    <textarea placeholder="Write Here" class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" placeholder="First Name" required class="form-control">
                </div>
                <div class="form-group">
                    <label>Work Email Address</label>
                    <input type="email" placeholder="Work Email Address" required class="form-control">
                </div>
            </div>
            <button type="submit" class="primary-btn">Submit</button>
        </form>
</section> -->

<!-- Explore Our Latest Blogs Section -->
<?php get_template_part('template-parts/latest', 'blog'); ?>

<!-- Subscribe to our newsletter Section -->
<?php get_template_part('template-parts/our', 'newsletter'); ?>

<!-- Text marquee section -->
<?php get_template_part('template-parts/marquee', 'section'); ?>


<?php
get_footer();