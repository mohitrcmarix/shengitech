<?php
/**
 * The template for displaying services archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package SHEngitech
 */

get_header();
?>

	<!-- Inner banner section -->
	<section class="inner-common-banner" style="background: url(<?php echo esc_url( get_field( 'services_archive_banner_bg', 'option' ) ?: get_stylesheet_directory_uri() . '/assets/images/innver-banner.webp' ); ?>) no-repeat;">
		<div class="container">
			<h1 class="banner-title">
				<?php
				if ( is_tax( 'service_category' ) ) {
					single_term_title();
				} else {
					echo esc_html( get_field( 'services_archive_banner_title', 'option' ) ?: 'Our Services' );
				}
				?>
			</h1>
			<?php
			if ( is_tax( 'service_category' ) ) {
				$term_description = term_description();	
				if ( ! empty( $term_description ) ) {
					echo '<p class="banner-subtitle">' . wp_kses_post( $term_description ) . '</p>';
				}
			} else {
				$banner_subtitle = get_field( 'services_archive_banner_subtitle', 'option' );
				if ( ! empty( $banner_subtitle ) ) {
					echo '<p class="banner-subtitle">' . wp_kses_post( $banner_subtitle ) . '</p>';
				}
			}
			?>
		</div>
	</section>

	<!-- Common Inner Section start here -->
	<?php if ( get_field( 'services_show_about_section', 'option' ) ) : ?>
	<section class="inner-section-page py-60 manufacturing-all-cls">
		<div class="container">
			<div class="middle-inner-section">
				<div class="left-side-inner-section">
					<h3><?php echo esc_html( get_field( 'services_about_title', 'option' ) ?: 'About Our Services' ); ?></h3>
				</div>
				<div class="right-side-inner-section">
					<?php the_field( 'services_about_description', 'option' ); ?>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>
	<!-- Common Inner Section over here -->

	<!-- Case Studies section -->
	<?php if ( get_field( 'services_show_case_studies', 'option' ) ) : ?>
	<section class="case-studeis-section py-60">
		<div class="container">
			<div class="title-wrap text-center">
				<h2 class="section-title"><?php echo esc_html( get_field( 'services_case_studies_title', 'option' ) ?: 'Projects That Showcase Our Expertise' ); ?></h2>
			</div>
			<div class="case-studeis-swiper">
				<div class="swiper-wrapper">
					<?php
					$case_studies = get_field( 'services_case_studies', 'option' );
					if ( $case_studies ) :
						$counter = 1;
						foreach ( $case_studies as $case ) :
							?>
							<div class="swiper-slide">
								<?php if ( $case['image'] ) : ?>
									<picture class="case-img"><img src="<?php echo esc_url( $case['image']['url'] ); ?>" alt="<?php echo esc_attr( $case['title'] ); ?>"></picture>
								<?php endif; ?>
								<span class="case-number"><?php echo str_pad( $counter, 2, '0', STR_PAD_LEFT ); ?></span>
								<a href="<?php echo esc_url( $case['link'] ?: '#' ); ?>" class="case-link">
									<span><?php echo esc_html( $case['title'] ); ?></span>
									<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path fill-rule="evenodd" clip-rule="evenodd"
											d="M3.75 1.5C3.33579 1.5 3 1.16421 3 0.75C3 0.335786 3.33579 0 3.75 0H12.75C13.1642 0 13.5 0.335786 13.5 0.75V9.75C13.5 10.1642 13.1642 10.5 12.75 10.5C12.3358 10.5 12 10.1642 12 9.75V2.56066L1.28033 13.2803C0.987437 13.5732 0.512563 13.5732 0.21967 13.2803C-0.0732233 12.9874 -0.0732233 12.5126 0.21967 12.2197L10.9393 1.5H3.75Z"
											fill="#27B08F" />
									</svg>
								</a>
							</div>
							<?php
							$counter++;
						endforeach;
					endif;
					?>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- Why Choose Us Section -->
	<?php if ( get_field( 'services_show_why_choose', 'option' ) ) : ?>
	<section class="build-strong-workfoce py-60 why-choose-solutions-partner">
		<div class="container">
			<h2 class="section-title text-center"><?php echo esc_html( get_field( 'services_why_choose_title', 'option' ) ?: 'Why Choose Us' ); ?></h2>
			<div class="challenge-listing build-strong-workfoce-grid">
				<?php
				$why_choose_items = get_field( 'services_why_choose_items', 'option' );
				if ( $why_choose_items ) :
					foreach ( $why_choose_items as $item ) :
						?>
						<div class="challenge-item">
							<?php if ( $item['icon'] ) : ?>
								<img src="<?php echo esc_url( $item['icon']['url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" class="img-fluid">
							<?php endif; ?>
							<h3 class="challenge-title"><?php echo esc_html( $item['title'] ); ?></h3>
						</div>
						<?php
					endforeach;
				endif;
				?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- Other Services Section -->
	<?php if ( get_field( 'services_show_other_services', 'option' ) ) : ?>
	<section class="what-we-do-section py-60">
		<div class="cta-vector"><img src="<?php echo esc_url( get_field( 'services_other_services_vector', 'option' ) ?: get_stylesheet_directory_uri() . '/assets/images/we-do-vector.svg' ); ?>" alt="we-do-vector"></div>
		<div class="container">
			<div class="title-wrap text-center">
				<h2 class="section-title"><?php echo esc_html( get_field( 'services_other_services_title', 'option' ) ?: 'Other Services We Offer' ); ?></h2>
			</div>
			<div class="what-we-thumb-slider">
				<!-- Main Slider -->
				<div class="swiper what-we-slide">
					<div class="swiper-wrapper">
						<?php
						$other_services = get_field( 'services_other_services_items', 'option' );
						if ( $other_services ) :
							foreach ( $other_services as $service ) :
								?>
								<div class="swiper-slide">
									<?php if ( $service['image'] ) : ?>
										<div class="service-image">
											<img src="<?php echo esc_url( $service['image']['url'] ); ?>" alt="<?php echo esc_attr( $service['title'] ); ?>" />
										</div>
									<?php endif; ?>
									<div class="service-content">
										<h2 class="service-title"><?php echo esc_html( $service['title'] ); ?></h2>
										<p class="service-description"><?php echo wp_kses_post( $service['description'] ); ?></p>
										<a href="<?php echo esc_url( $service['link'] ?: '#' ); ?>" class="learmore-link">
											<?php esc_html_e( 'Learn more', 'shengitech' ); ?>
											<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/link-arrow.svg' ); ?>" alt="Link" height="13" width="18">
										</a>
									</div>
								</div>
								<?php
							endforeach;
						endif;
						?>
					</div>
				</div>
				<!-- Navigation buttons -->
				<div class="what-we-prev swiper-button-prev">
					<svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path fill-rule="evenodd" clip-rule="evenodd"
							d="M6.03174 0.150476C6.29382 0.375115 6.32417 0.769677 6.09953 1.03176L1.44817 6.45834L6.09953 11.8849C6.32417 12.147 6.29382 12.5416 6.03174 12.7662C5.76967 12.9909 5.3751 12.9605 5.15046 12.6984L0.150465 6.86509C-0.0501549 6.63103 -0.0501549 6.28566 0.150465 6.0516L5.15046 0.218267C5.3751 -0.043812 5.76967 -0.0741629 6.03174 0.150476Z"
							fill="#27B08F" />
					</svg>
				</div>
				<div class="what-we-next swiper-button-next">
					<svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
						<path fill-rule="evenodd" clip-rule="evenodd"
							d="M6.03174 0.150476C6.29382 0.375115 6.32417 0.769677 6.09953 1.03176L1.44817 6.45834L6.09953 11.8849C6.32417 12.147 6.29382 12.5416 6.03174 12.7662C5.76967 12.9909 5.3751 12.9605 5.15046 12.6984L0.150465 6.86509C-0.0501549 6.63103 -0.0501549 6.28566 0.150465 6.0516L5.15046 0.218267C5.3751 -0.043812 5.76967 -0.0741629 6.03174 0.150476Z"
							fill="#27B08F" />
					</svg>
				</div>
				<!-- Thumbnail Slider -->
				<div class="swiper what-we-slide-thumbnail">
					<div class="swiper-wrapper">
						<?php
						if ( $other_services ) :
							foreach ( $other_services as $service ) :
								?>
								<div class="swiper-slide">
									<?php if ( $service['image'] ) : ?>
										<img src="<?php echo esc_url( $service['image']['url'] ); ?>" alt="<?php echo esc_attr( $service['title'] ); ?>" />
									<?php endif; ?>
									<div class="service-content">
										<h2 class="service-title"><?php echo esc_html( $service['title'] ); ?></h2>
										<p class="service-description"><?php echo wp_kses_post( $service['description'] ); ?></p>
										<a href="<?php echo esc_url( $service['link'] ?: '#' ); ?>" class="learmore-link">
											<?php esc_html_e( 'Learn more', 'shengitech' ); ?>
											<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/link-arrow.svg' ); ?>" alt="Link" height="13" width="18">
										</a>
									</div>
								</div>
								<?php
							endforeach;
						endif;
						?>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- Corporate Profile Section -->
	<?php if ( get_field( 'services_show_corporate_profile', 'option' ) ) : ?>
	<section class="get-in-touch-section py-60 common-contact-banner case-studies-common">
		<div class="container">
			<h2 class="section-title"><?php echo esc_html( get_field( 'services_corporate_profile_title', 'option' ) ?: 'Download Our Corporate Profile' ); ?></h2>
			<p><?php echo wp_kses_post( get_field( 'services_corporate_profile_subtitle', 'option' ) ); ?></p>
			<form class="get-in-touch-form mt-40">
				<div class="contact-form-wrap comment-wrap">
					<div class="form-group fw-33">
						<label><?php esc_html_e( 'First Name', 'shengitech' ); ?></label>
						<input type="text" placeholder="<?php esc_attr_e( 'First Name', 'shengitech' ); ?>" required class="form-control">
					</div>
					<div class="form-group fw-33">
						<label><?php esc_html_e( 'Last Name', 'shengitech' ); ?></label>
						<input type="text" placeholder="<?php esc_attr_e( 'Last Name', 'shengitech' ); ?>" required class="form-control">
					</div>
					<div class="form-group fw-33">
						<label><?php esc_html_e( 'Company', 'shengitech' ); ?></label>
						<input type="text" placeholder="<?php esc_attr_e( 'Company', 'shengitech' ); ?>" required class="form-control">
					</div>
					<div class="form-group fw-33">
						<label><?php esc_html_e( 'Work Email Address', 'shengitech' ); ?></label>
						<input type="email" placeholder="<?php esc_attr_e( 'Enter Work Email Address', 'shengitech' ); ?>" required class="form-control">
					</div>
					<div class="form-group fw-33">
						<label><?php esc_html_e( 'Phone Number', 'shengitech' ); ?></label>
						<input type="tel" placeholder="<?php esc_attr_e( 'Enter Phone Number', 'shengitech' ); ?>" required class="form-control">
					</div>
				</div>
				<button type="button" class="primary-btn"><?php echo esc_html( get_field( 'services_corporate_profile_button_text', 'option' ) ?: 'Download Corporate Profile' ); ?></button>
			</form>
	</section>
	<?php endif; ?>

	<!-- FAQ Section -->
	<?php if ( get_field( 'services_show_faq', 'option' ) ) : ?>
	<section class="faq-questions py-60">
		<div class="container">
			<div class="faq-inner-main">
				<div class="faq-heading">
					<h3 class="sub-heading-faq"><?php echo esc_html( get_field( 'services_faq_title', 'option' ) ?: 'Frequently Asked Questions' ); ?></h3>
				</div>
				<div class="faq-paragraph">
					<div class="accordion" id="servicesAccordion">
						<?php
						$faqs = get_field( 'services_faq_items', 'option' );
						if ( $faqs ) :
							$faq_counter = 1;
							foreach ( $faqs as $faq ) :
								$collapse_id = 'collapse' . $faq_counter;
								$is_active = $faq_counter === 1 ? 'show' : '';
								$expanded = $faq_counter === 1 ? 'true' : 'false';
								?>
								<div class="accordion-item">
									<h2 class="accordion-header">
										<button class="accordion-button <?php echo $is_active ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr( $collapse_id ); ?>" aria-expanded="<?php echo esc_attr( $expanded ); ?>" aria-controls="<?php echo esc_attr( $collapse_id ); ?>">
											<?php echo esc_html( $faq['question'] ); ?>
										</button>
									</h2>
									<div id="<?php echo esc_attr( $collapse_id ); ?>" class="accordion-collapse collapse <?php echo $is_active; ?>" data-bs-parent="#servicesAccordion">
										<div class="accordion-body">
											<?php echo wp_kses_post( $faq['answer'] ); ?>
										</div>
									</div>
								</div>
								<?php
								$faq_counter++;
							endforeach;
						endif;
						?>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

<?php
get_footer();
