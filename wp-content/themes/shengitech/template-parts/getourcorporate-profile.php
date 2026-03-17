<?php

$term=get_queried_object();

$corp_title       = get_field('get_our_corporate_profile_title',$term);
$corp_desc        = get_field('get_our_corporate_profile_desc',$term);
$corp_form        = get_field('get_our_corporate_form_shortcode',$term);

/* Show section only if any data exists */
if ( $corp_title || $corp_desc || $corp_form ) :
?>
    <section class="get-in-touch-section py-60 common-contact-banner case-studies-common">
        <div class="container">

            <?php if ( $corp_title ) : ?>
                <h2 class="section-title">
                    <?php echo esc_html( $corp_title ); ?>
                </h2>
            <?php endif; ?>

            <?php if ( $corp_desc ) : ?>
                <div class="section-description">
                    <?php echo wp_kses_post( $corp_desc ); ?>
                </div>
            <?php endif; ?>

            <form id="get-in-touch-form" class="get-in-touch-form mt-40" method="POST">
        <div class="contact-form-wrap comment-wrap">

            <div class="form-group fw-33">
                <label>First Name</label>
                <input type="text" name="first_name" placeholder="First Name" required class="form-control">
            </div>

            <div class="form-group fw-33">
                <label>Last Name</label>
                <input type="text" name="last_name" placeholder="Last Name" required class="form-control">
            </div>

            <div class="form-group fw-33">
                <label>Company</label>
                <input type="text" name="company" placeholder="Company" required class="form-control">
            </div>

            <div class="form-group fw-33">
                <label>Work Email Address</label>
                <input type="email" name="email" placeholder="Enter Work Email Address" required class="form-control">
            </div>

            <div class="form-group fw-33">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="Enter Phone Number" required class="form-control">
            </div>

        </div>

        <div class="common-flexed">
            <button type="submit" name="download_pdf" value="corporate-profile" class="primary-btn">Download Corporate Profile</button>
            <button type="submit" name="download_pdf" value="mass-transfer" class="primary-btn">Download Mass Transfer Brochure</button>
        </div>
    </form>
    </div>
</section>
<?php endif; ?>
