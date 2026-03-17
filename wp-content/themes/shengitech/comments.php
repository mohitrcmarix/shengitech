<?php
/**
 * The template for displaying comments
 *
 * This is the template that displays the area of the page that contains both the current comments
 * and the comment form.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SHEngitech
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */


if (post_password_required()) {
	return;
}
?>

<?php
$parent_comment_count = get_comments([
	'post_id' => get_the_ID(),
	'parent' => 0,
	'count' => true,
]);
?>

<h2 class="common-title">
	Comments (<?php echo esc_html($parent_comment_count); ?>)
</h2>
<?php if (have_comments()): ?>

	<?php
	wp_list_comments([
		'walker' => new Custom_Comment_Walker(),
		'style' => 'div',
		'max_depth' => 2,
	]);
	?>

	<?php
	// ===============================
	// COMMENT PAGINATION (CORRECT)
	// ===============================

	if (get_option('page_comments')):

		// Count ONLY parent comments
		$parent_comment_count = get_comments([
			'post_id' => get_the_ID(),
			'parent' => 0,
			'count' => true,
		]);

		$comments_per_page = (int) get_option('comments_per_page');
		$total_pages = ceil($parent_comment_count / $comments_per_page);
		$current_page = get_query_var('cpage') ? (int) get_query_var('cpage') : 1;

		if ($total_pages > 1):

			$start = (($current_page - 1) * $comments_per_page) + 1;
			$end = min($current_page * $comments_per_page, $parent_comment_count);
			?>
			<?php
			$links = paginate_comments_links([
				'current' => $current_page,
				'total' => $total_pages,
				'mid_size' => 1,
				'prev_next' => false,
				'type' => 'array',
			]);

			if ($links):
				?>
				<div class="paggination-wrap">

					<!-- Showing entries -->
					<span class="paggination-vlaue">
						Showing <?php echo esc_html($start); ?>
						to <?php echo esc_html($end); ?>
						of <?php echo esc_html($parent_comment_count); ?> entries
					</span>

					<div class="paggination-list">

						<!-- Prev arrow -->
						<?php if ($current_page > 1): ?>
							<a href="<?php echo esc_url(get_comments_pagenum_link($current_page - 1)); ?>" class="arrow left">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/right-arrow.svg" alt="arrow">
							</a>
						<?php endif; ?>

						<!-- Page numbers -->
						<?php foreach ($links as $link): ?>
							<?php
							if (strpos($link, 'current') !== false) {
								echo str_replace('page-numbers current', 'active', $link);
							} else {
								echo str_replace('page-numbers', '', $link);
							}
							?>
						<?php endforeach; ?>

						<!-- Next arrow -->
						<?php if ($current_page < $total_pages): ?>
							<a href="<?php echo esc_url(get_comments_pagenum_link($current_page + 1)); ?>" class="arrow right">
								<img src="<?php echo get_template_directory_uri(); ?>/assets/images/right-arrow.svg" alt="arrow">
							</a>
						<?php endif; ?>

					</div>
				</div>
			<?php endif; ?>

			<?php
		endif;
	endif;
	?>


<?php else: ?>

	<p class="no-comments">No comments yet.</p>

<?php endif; ?>




<!-- <div id="comments" class="comments-area"> -->

<?php
// You can start editing here -- including this comment!
// if ( have_comments() ) :
// 	 ?>
<!-- // 	<h2 class="comments-title"> -->
<?php
// 		$shengitech_$parent_comment_count = get_comments_number();
// 		if ( '1' === $shengitech_comment_count ) {
// 			printf(
// 				/* translators: 1: title. */
// 				esc_html__( 'One thought on &ldquo;%1$s&rdquo;', 'shengitech' ),
// 				'<span>' . wp_kses_post( get_the_title() ) . '</span>'
// 			);
// 		} else {
// 			printf( 
// 				/* translators: 1: comment count number, 2: title. */
// 				esc_html( _nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $shengitech_comment_count, 'comments title', 'shengitech' ) ),
// 				number_format_i18n( $shengitech_comment_count ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
// 				'<span>' . wp_kses_post( get_the_title() ) . '</span>'
// 			);
// 		}
// 		 ?>
</h2><!-- .comments-title -->

<?php // the_comments_navigation(); ?>

<!-- <ol class="comment-list"> -->
<?php
// 		wp_list_comments(
// 			array(
// 				'style'      => 'ol',
// 				'short_ping' => true,
// 			)
// 		);
// 		 ?>
</ol><!-- .comment-list -->

<?php
// 	the_comments_navigation();

// 	// If comments are closed and there are comments, let's leave a little note, shall we?
// 	if ( ! comments_open() ) :
// 		 ?>
<!-- // 		<p class="no-comments"><?php //  esc_html_e( 'Comments are closed.', 'shengitech' ); ?></p> -->
<?php
// 	endif;

// endif; // Check for have_comments().

// comment_form();
?>

<!-- </div>#comments -->