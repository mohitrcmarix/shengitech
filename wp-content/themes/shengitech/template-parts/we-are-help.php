<?php
// We Are Help Section with Contact Form
if (function_exists('get_field')) {
    // Get individual fields directly instead of grouping
    $section_image = get_field('section_image') ?? array();
    $main_image_alt = !empty($section_image['alt']) ? $section_image['alt'] : 'We are here to help';
    
    $contact_info = get_field('contact_info') ?? array();
    $phone_numbers = $contact_info['phone_numbers'] ?? array();
    $email = $contact_info['email'] ?? '';
    $address = $contact_info['address'] ?? '';
    
    $form_title = get_field('form_title') ?? "We're Here to Help";
    $form_subtitle = get_field('form_subtitle') ?? 'Bring Your Vision to Life With Us';
    $form_id = get_field('form_id') ?? '';
    
    if ($section_image || $phone_numbers || $email || $address || $form_id) {
        ?>

        <section class="we-are-on-help py-60">
            <div class="container">
                <div class="we-are-inner-portion">
                    <div class="left-side-portion-we-are">
                        <div class="image-portion-inner">
                            <?php if (!empty($section_image)): ?>
                                <picture>
                                    <img src="<?php echo esc_url($section_image['url']); ?>" class="collaborate-main-img" alt="<?php echo esc_attr($main_image_alt); ?>" />
                                </picture>
                            <?php endif; ?>
                            
                            <div class="bottom-contact-part">
                                <h6>Contact</h6>
                                <div class="contact-grid">
                                    <?php if (!empty($phone_numbers)): ?>
                                        <div class="contact-no-wrap">
                                            <div class="left-common-icon">
                                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/calls.svg" class="img-fluid collaborate-icon" alt="call">
                                            </div>
                                            <div class="right-common-details">
                                                <?php foreach ($phone_numbers as $phone): ?>
                                                    <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone['number'])); ?>" class="contact-no-link"><?php echo esc_html($phone['number']); ?></a>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($email)): ?>
                                        <div class="contact-no-wrap align-items-center">
                                            <div class="left-common-icon">
                                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/messages.svg" class="img-fluid collaborate-icon" alt="messages">
                                            </div>
                                            <div class="right-common-details">
                                                <a href="mailto:<?php echo esc_attr($email); ?>" class="f-menu-link"><?php echo esc_html($email); ?></a>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($address)): ?>
                                        <div class="contact-no-wrap align-items-center">
                                            <div class="left-common-icon">
                                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/maps.svg" class="img-fluid collaborate-icon" alt="maps">
                                            </div>
                                            <div class="right-common-details">
                                                <p><?php echo wp_kses_post($address); ?></p>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="right-side-portion-we-are get-in-touch-section">
                        <h2 class="section-title"><?php echo esc_html($form_title); ?></h2>
                        <p><?php echo esc_html($form_subtitle); ?></p>
                        
                        <?php
                        if (!empty($form_id)) {
                            echo do_shortcode($form_id);
                        }
                        ?>
                    </div>
                </div>
            </div>
        </section>

        <?php
    }
}
