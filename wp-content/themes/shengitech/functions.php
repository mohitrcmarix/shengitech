<?php
/**
 * SHEngitech functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package SHEngitech
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Load custom navigation walker
 */
function allow_svg_uploads($mimes)
{
	$mimes['svg'] = 'image/svg+xml';
	$mimes['svgz'] = 'image/svg+xml';
	return $mimes;
}
add_filter('upload_mimes', 'allow_svg_uploads');
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function shengitech_setup()
{
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on SHEngitech, use a find and replace
	 * to change 'shengitech' to the name of your theme in all the template files.
	 */
	load_theme_textdomain('shengitech', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support('title-tag');

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support('post-thumbnails');

	/*
	 * Enable support for custom logo
	 */
	add_theme_support(
		'custom-logo',
	);

	// This theme uses wp_nav_menu() in multiple locations.
	register_nav_menus(
		array(
			'primary' => esc_html__('Primary', 'shengitech'),
			'footer-quick' => esc_html__('Footer Quick Links', 'shengitech'),
			'footer-services' => esc_html__('Footer Services', 'shengitech'),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'svg',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'shengitech_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height' => 250,
			'width' => 250,
			'flex-width' => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'shengitech_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function shengitech_content_width()
{
	$GLOBALS['content_width'] = apply_filters('shengitech_content_width', 640);
}
add_action('after_setup_theme', 'shengitech_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function shengitech_widgets_init()
{
	register_sidebar(
		array(
			'name' => esc_html__('Sidebar', 'shengitech'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Add widgets here.', 'shengitech'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title">',
			'after_title' => '</h2>',
		)
	);
}
add_action('widgets_init', 'shengitech_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function shengitech_scripts()	
{
	wp_enqueue_style('shengitech-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_style_add_data('shengitech-style', 'rtl', 'replace');
	wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), _S_VERSION);
	wp_enqueue_style('bootstrap-select', 'https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css', array(), _S_VERSION);
	wp_enqueue_style('swiper', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css', array(), _S_VERSION);
	wp_enqueue_style('custom-style', get_stylesheet_directory_uri() . '/assets/css/scss/style.css', array(), _S_VERSION);
	wp_enqueue_style('custom-style2', get_stylesheet_directory_uri() . '/assets/css/custom-style.css', array(), _S_VERSION);

	wp_enqueue_script('shengitech-navigation', get_stylesheet_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);
	wp_enqueue_script('bootstrap-bundle', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('bootstrap-select', 'https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('swiper', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('lazysizes', 'https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('custom-js', get_stylesheet_directory_uri() . '/assets/js/custom.js', array(), _S_VERSION, true);
	wp_localize_script('custom-js', 'ajaxurl', array(
		'ajax_url' => admin_url('admin-ajax.php'),
		'home_url' => home_url(),
	));
	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'shengitech_scripts');

/**
 * Register custom post type for Services.
 */
function shengitech_register_services_post_type()
{
	$args = array(
		'labels' => array(
			'name' => esc_html__('Services', 'shengitech'),
			'singular_name' => esc_html__('Service', 'shengitech'),
			'menu_name' => esc_html__('Services', 'shengitech'),
			'all_items' => esc_html__('All Services', 'shengitech'),
			'edit_item' => esc_html__('Edit Service', 'shengitech'),
			'view_item' => esc_html__('View Service', 'shengitech'),
			'view_items' => esc_html__('View Services', 'shengitech'),
			'create_item' => esc_html__('Create Service', 'shengitech'),
			'insert_into_item' => esc_html__('Insert into Service', 'shengitech'),
			'uploaded_to_this_item' => esc_html__('Uploaded to this Service', 'shengitech'),
			'filter_items_list' => esc_html__('Filter Services list', 'shengitech'),
			'items_list_navigation' => esc_html__('Services list navigation', 'shengitech'),
			'items_list' => esc_html__('Services list', 'shengitech'),
		),
		'description' => esc_html__('Services offered by SHEngitech', 'shengitech'),
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true,
		'show_in_menu' => true,
		'show_in_nav_menus' => true,
		'show_in_rest' => true,
		'rest_base' => 'services',
		'rest_controller_class' => 'WP_REST_Posts_Controller',
		'query_var' => true,
		'rewrite' => array(
			'slug' => 'services',
			'with_front' => true,
		),
		'capability_type' => 'post',
		'has_archive' => true,
		'hierarchical' => false,
		'menu_position' => 5,
		'menu_icon' => 'dashicons-briefcase',
		'supports' => array(
			'title',
			'editor',
			'excerpt',
			'thumbnail',
			'custom-fields',
		),
	);

	register_post_type('services', $args);
}
add_action('init', 'shengitech_register_services_post_type');

/**
 * Register custom taxonomy for Service Categories.
 */
function shengitech_register_services_taxonomy()
{
	$args = array(
		'labels' => array(
			'name' => esc_html__('Service Categories', 'shengitech'),
			'singular_name' => esc_html__('Service Category', 'shengitech'),
			'menu_name' => esc_html__('Categories', 'shengitech'),
			'all_items' => esc_html__('All Service Categories', 'shengitech'),
			'edit_item' => esc_html__('Edit Service Category', 'shengitech'),
			'view_item' => esc_html__('View Service Category', 'shengitech'),
			'update_item' => esc_html__('Update Service Category', 'shengitech'),
			'add_new_item' => esc_html__('Add New Service Category', 'shengitech'),
			'new_item_name' => esc_html__('New Service Category Name', 'shengitech'),
			'parent_item' => esc_html__('Parent Service Category', 'shengitech'),
			'parent_item_colon' => esc_html__('Parent Service Category:', 'shengitech'),
			'search_items' => esc_html__('Search Service Categories', 'shengitech'),
			'popular_items' => esc_html__('Popular Service Categories', 'shengitech'),
			'separate_items_with_commas' => esc_html__('Separate Service Categories with commas', 'shengitech'),
			'add_or_remove_items' => esc_html__('Add or remove Service Categories', 'shengitech'),
			'choose_from_most_used' => esc_html__('Choose from the most used Service Categories', 'shengitech'),
			'not_found' => esc_html__('No Service Categories found.', 'shengitech'),
			'no_terms' => esc_html__('No Service Categories', 'shengitech'),
			'items_list_navigation' => esc_html__('Service Categories list navigation', 'shengitech'),
			'items_list' => esc_html__('Service Categories list', 'shengitech'),
			'most_used' => esc_html__('Most Used', 'shengitech'),
			'back_to_items' => esc_html__('Back to Service Categories', 'shengitech'),
		),
		'description' => esc_html__('Service Categories for organizing services', 'shengitech'),
		'public' => true,
		'publicly_queryable' => true,
		'show_ui' => true,
		'show_in_menu' => true,
		'show_in_nav_menus' => true,
		'show_in_rest' => true,
		'rest_base' => 'service-categories',
		'rest_controller_class' => 'WP_REST_Terms_Controller',
		'hierarchical' => true,
		'rewrite' => array(
			'slug' => 'service_category',
			'with_front' => true,
			'hierarchical' => true,
		),
		'sort' => true,
	);

	register_taxonomy('service_category', 'services', $args);
}
add_action('init', 'shengitech_register_services_taxonomy');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Navigation Walker for menu rendering.
 */
require get_template_directory() . '/inc/nav-walker.php';

/**
 * ACF Setup and Field Groups.
 */
// require get_template_directory() . '/inc/acf-setup.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

add_action('wp_ajax_filter_blog_posts', 'filter_blog_posts');
add_action('wp_ajax_nopriv_filter_blog_posts', 'filter_blog_posts');

function filter_blog_posts()
{
	$cat_id = isset($_POST['cat_id']) ? $_POST['cat_id'] : 'all';
	$search = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';
	$paged = isset($_POST['paged']) ? intval($_POST['paged']) : 1;

	$posts_per_page = ($cat_id === 'all') ? 6 : 2;

	$args = array(
		'post_type' => 'post',
		'posts_per_page' => $posts_per_page,
		'paged' => $paged,
	);

	// Filter by category
	if ($cat_id !== 'all' && !empty($cat_id)) {
		$args['cat'] = intval($cat_id);
	}

	// Search query
	if (!empty($search)) {
		$args['s'] = $search;
	}

	$query = new WP_Query($args);

	if ($query->have_posts()): ?>
 
		<?php while ($query->have_posts()):
			$query->the_post(); ?>
			<div class="blog-box">
				<picture class="blog-img">
					<?php if (has_post_thumbnail()): ?>
						<?php the_post_thumbnail('medium_large'); ?>
					<?php else: ?>
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/blog-img.webp"
							alt="<?php the_title(); ?>">
					<?php endif; ?>
				</picture>

				<div class="blog-info">
					<div class="cat-date-wrap">
						 <div class="flexwrapcls">
						<?php
						$cats = get_the_category();

						if (!empty($cats)):

							$colors = [
								'#ddec78',
								'#d0f093',
								'#ecb18a',
								'#92ebfd',
								'#a0fac1',
								'#c0c1ff',
								'#e1b7fd',
								'#87d0f8'
							];
							$color_count = count($colors);

							foreach ($cats as $cat):
								$color = $colors[$cat->term_id % $color_count];
								?>
								<span class="tag" style="--cat-color: <?php echo esc_attr($color); ?>;">
									<?php echo esc_html($cat->name); ?>
								</span>
								<?php
							endforeach;
						endif;
						?>

						<span class="tag date"><?php echo get_the_date(); ?></span>
					</div>
					  <!-- Comments -->
                                <a href="<?php comments_link(); ?>" class="chat-box">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/chat-icon.svg"
                                         alt="chat" height="24" width="24">
                                </a>
					</div>


					<h3 class="blog-title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h3>

					<p><?php echo wp_trim_words(get_the_excerpt(), 22); ?></p>

					<a href="<?php the_permalink(); ?>" class="primary-btn">Read More</a>
				</div>
			</div>
		<?php endwhile; ?>
					
		
		<?php $big = 999999999; // need an unlikely integer
		$paginate_links = paginate_links(array(
			'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
			'format' => '?paged=%#%',
			'current' => max(1, $paged),
			'total' => $query->max_num_pages,
			'prev_text' => '&laquo;',
			'next_text' => '&raquo;',
			'type' => 'array',
		));

		if ($paginate_links):
			echo '<div class="pagination-wrap newwrapedpaginationcls">';
			foreach ($paginate_links as $link) {
				if (strpos($link, 'href') !== false) {
					preg_match('/href=["\']?([^"\'>]+)["\']?/', $link, $matches);
					$page_num = isset($matches[1]) ? (int) preg_replace('/.*paged=([0-9]+)/', '$1', $matches[1]) : 1;
					$link = preg_replace('/<a[^>]*>/', '<a href="#" class="ajax-page" data-page="' . $page_num . '">', $link);
				}
				echo $link;
			}
			echo '</div>';
		endif;

	else:
		echo '<p class="no-blogs-found">No blogs found.</p>';
	endif;

	wp_reset_postdata();
	wp_die();
}

// comment code for post details page 


// =====================================
// Custom Comment Walker
// =====================================
class Custom_Comment_Walker extends Walker_Comment
{

	public function start_el(&$output, $comment, $depth = 0, $args = [], $id = 0)
	{

		$GLOBALS['comment'] = $comment;

		// ===============================
		// PARENT COMMENT
		// ===============================
		if ($depth === 0) {

			$output .= '<div class="comment-box" id="comment-' . esc_attr($comment->comment_ID) . '">
				<div class="comment-info-wrap">

					<picture class="commenter-image">
						' . get_avatar($comment, 54) . '
					</picture>

					<div class="commenter-info">

						<h3 class="commenter-name">
							' . esc_html(get_comment_author($comment)) . '
							<span class="commenter-date">
								' . esc_html(get_comment_date('F j, Y', $comment)) . '
							</span>
						</h3>

						<p class="commenter-text">
							' . esc_html(get_comment_text($comment)) . '
						</p>

						<div class="comment-actions">';

			// ✅ Reply link (NO button wrapper!)
			$output .= get_comment_reply_link(array_merge($args, [
				'reply_text' => 'Reply',
				'depth' => $depth + 1,
				'max_depth' => $args['max_depth'],
			]), $comment->comment_ID);

			$output .= '</div>
					</div>
				</div>';
		}

		// ===============================
		// REPLY COMMENT
		// ===============================
		if ($depth === 1) {

			$output .= '<div class="comment-box reply">
				<div class="comment-info-wrap inner-wrap">

					<picture class="commenter-image">
						' . get_avatar($comment, 48) . '
					</picture>

					<div class="commenter-info">

						<h3 class="commenter-name">
							' . esc_html(get_comment_author($comment)) . '
							<span class="commenter-date">
								' . esc_html(get_comment_date('F j, Y', $comment)) . '
							</span>
						</h3>

						<p class="commenter-text">
							' . esc_html(get_comment_text($comment)) . '
						</p>

					</div>
				</div>
			</div>';
		}
	}

	public function end_el(&$output, $comment, $depth = 0, $args = [])
	{
		if ($depth === 0) {
			$output .= '</div>';
		}
	}
}


// =====================================
// Enable threaded comment replies
// =====================================
function enable_comment_reply_script()
{
	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'enable_comment_reply_script');



//  Job Openings Filter AJAX in career page

add_action('wp_ajax_filter_jobs', 'filter_jobs_callback');
add_action('wp_ajax_nopriv_filter_jobs', 'filter_jobs_callback');

function filter_jobs_callback()
{

	$search = sanitize_text_field($_POST['search']);
	$company = sanitize_text_field($_POST['company']);

	$args = [
		'post_type' => 'job_openings',
		'posts_per_page' => -1,
		's' => $search,
		'orderby' => 'date',
		'order' => 'ASC'
	];

	if ($company) {
		$args['tax_query'] = [
			[
				'taxonomy' => 'job_openings_categories',
				'field' => 'slug',
				'terms' => $company
			]
		];
	}

	$query = new WP_Query($args);
	$count = 0;

	if ($query->have_posts()) {


		echo '<div class="common-grid-cls">';

		while ($query->have_posts()) {
			$query->the_post();
			$count++;

			// Close grid after 2 posts
			if ($count === 3) {
				echo '</div>';
			}

			$card_class = ($count === 3) ? 'job-common-card fit-content-cls' : 'job-common-card';
			?>

			<div class="<?php echo esc_attr($card_class); ?>">
				<div class="job-location flexing-location">
					<h4 class="job-title"><?php the_title(); ?></h4>
					<p class="job-location newjob-location-cls">
						<img src="<?php echo get_template_directory_uri(); ?>/assets/images/Map Point.svg">
						<?php the_field('location'); ?>
					</p>
				</div>

				<div class="manager-type">
					<label class="job-title-common bg-blue"><?php the_field('job_type'); ?></label>
					<label class="job-title-common bg-yellow"><?php the_field('experience'); ?></label>
					<label class="job-title-common bg-sky">
						Positions : <?php the_field('positions'); ?>
					</label>
				</div>

				<div class="current-job-title">
					<?php
					$qualification = get_field('qualification', get_the_ID());

					if ( $qualification ) : ?>
						<p>
							<strong>Qualification :</strong>
							<?php echo wp_kses_post( $qualification ); ?>
						</p>
					<?php endif; ?>


					<?php if (get_field('requirements')): ?>
						<?php the_field('requirements'); ?>
					<?php endif; ?>

					<?php if ( get_field('responsibilities') ) : ?>
						<div class="expand-wrap">
							<div class="readmore-list collapsed">
							<?php the_field('responsibilities'); ?>
							</div>
						</div>
						<?php endif; ?>


					<a href="#career-apply-form" class="primary-btn apply-now-cls">
						Apply Now
					</a>
				</div>
			</div>

			<?php
		}

		// Close wrappers safely
		if ($count < 3) {
			echo '</div>';
		}


		echo '<script>document.getElementById("job-count").innerHTML = ' . $query->found_posts . ';</script>';

	} else {
		echo '<p>No job openings found.</p>';
		echo '<script>document.getElementById("job-count").innerHTML = 0;</script>';
	}

	wp_reset_postdata();
	wp_die();
}


//News load more 
add_action('wp_ajax_load_more_news', 'load_more_news');
add_action('wp_ajax_nopriv_load_more_news', 'load_more_news');

function load_more_news()
{

	$paged = isset($_POST['page']) ? intval($_POST['page']) : 1;
	$paged++;

	$args = array(
		'post_type' => 'achievements_news',
		'posts_per_page' => 3,
		'paged' => $paged,
		'tax_query' => array(
			array(
				'taxonomy' => 'achievements_news_categories',
				'field' => 'slug',
				'terms' => 'news',
			),
		),
	);

	$query = new WP_Query($args);

	if ($query->have_posts()):
		while ($query->have_posts()):
			$query->the_post();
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
					<p class="sub-heading-pg"><?php echo wp_trim_words(get_the_excerpt(), 22); ?></p>
				</div>
			</div>
			<?php
		endwhile;
	endif;

	wp_die();
}

add_action('init', function() {
    if( isset($_POST['download_pdf']) ) {

        // Sanitize input
        $first_name = sanitize_text_field($_POST['first_name']);
        $last_name  = sanitize_text_field($_POST['last_name']);
        $company    = sanitize_text_field($_POST['company']);
        $email      = sanitize_email($_POST['email']);
        $phone      = sanitize_text_field($_POST['phone']);
        $pdf_choice = sanitize_text_field($_POST['download_pdf']);

        // Set PDF path based on button clicked
        $pdfs = [
            'corporate-profile' => '/wp-content/uploads/corporate-profile.pdf',
            'mass-transfer'     => '/wp-content/uploads/mass-transfer.pdf'
        ];

        if( !isset($pdfs[$pdf_choice]) ) return;

        $pdf_file = ABSPATH . ltrim($pdfs[$pdf_choice], '/'); // Full server path

        // Send Email
        $to = 'dhara.aparnathi@cmarix.com'; // Your email
        $subject = 'New Download Request: ' . $pdf_choice;
        $message = "Name: $first_name $last_name\nCompany: $company\nEmail: $email\nPhone: $phone\nRequested PDF: $pdf_choice";
        $headers = ['Content-Type: text/plain; charset=UTF-8'];

        wp_mail($to, $subject, $message, $headers);

        // Download PDF
        if(file_exists($pdf_file)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="'.basename($pdf_file).'"');
            header('Content-Length: ' . filesize($pdf_file));
            readfile($pdf_file);
            exit;
        }
    }
});
