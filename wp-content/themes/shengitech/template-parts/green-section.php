<!-- Common Green section -->
<?php
$term=get_queried_object();
// echo "hello";
// print_r($term);
if (function_exists('get_field') && get_field('green_section_enable',$term)) {
// echo "111";

    // Green section fields
    $green_title = get_field('green_section_title',$term);
    $green_content = get_field('green_section_content');
    $do_you_want_an_image = get_field('do_you_want_an_image');
    $green_section_image = get_field('green_section_image');

    // Support section fields
    $support_enable = get_field('support_section');
    $support_title = get_field('support_title');
    $call_icon = get_field('call_icon');
    $contact_number = get_field('contact_number');
    $email_icon = get_field('email_icon');
    $email = get_field('email');

    $green_title = $green_title ?: 'Expertise and ISO Certified and Other Achievements';
    ?>

    <section class="common-green-section py-60">
        <div class="container">
            <div class="green-content <?php if ($do_you_want_an_image && $green_section_image): echo 'onlyforaboutuscls'; endif; ?>">
                <!-- Green Section Image -->
                <?php if ($do_you_want_an_image && $green_section_image): ?>
                    <div class="aboutsectionimg">
                        <!-- Green Section Title -->
                        <h2 class="section-title">
                            <?php echo $green_title; ?>
                        </h2>
                        <div class="green-picture-cls">
                            <picture>
                                <img src="<?php echo esc_url($green_section_image['url']); ?>"
                                    alt="<?php echo esc_attr($green_section_image['alt']); ?>">
                            </picture>
                        </div>
                    </div>
                <?php else: ?>
                    <h2 class="section-title">
                        <?php echo $green_title; ?>
                    </h2>
                <?php endif; ?>
                
                <!-- Green Section Content -->
                <div class="cms-content">
                    <?php echo $green_content; ?>
                    <?php
                    if (
                        $support_enable &&
                        ($support_title || $contact_number || $email)
                    ):
                        ?>
                        <div class="ready-to-explore-wrap">

                            <?php if ($support_title): ?>
                                <h3 class="rte-title">
                                    <?php echo esc_html($support_title); ?>
                                </h3>
                            <?php endif; ?>

                            <div class="rte-link-wrap">

                                <?php if ($contact_number): ?>
                                    <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $contact_number)); ?>"
                                        class="btn-primary">
                                        <?php if ($call_icon): ?>
                                            <picture>
                                                <img src="<?php echo esc_url($call_icon['url']); ?>"
                                                    alt="<?php echo esc_attr($call_icon['alt']); ?>">
                                            </picture>
                                        <?php endif; ?>
                                        <?php echo esc_html($contact_number); ?>
                                    </a>
                                <?php endif; ?>

                                <?php if ($email): ?>
                                    <a href="mailto:<?php echo esc_attr($email); ?>" class="btn-primary">
                                        <?php if ($email_icon): ?>
                                            <picture>
                                                <img src="<?php echo esc_url($email_icon['url']); ?>"
                                                    alt="<?php echo esc_attr($email_icon['alt']); ?>">
                                            </picture>
                                        <?php endif; ?>
                                        <?php echo esc_html($email); ?>
                                    </a>
                                <?php endif; ?>

                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

<?php } ?>