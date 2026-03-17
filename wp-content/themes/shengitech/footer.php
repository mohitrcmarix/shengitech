<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package SHEngitech
 */

?>

<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <!-- Footer Logo Section -->
            <div class="f-logo-section">
                <?php
                    // Display footer logo from ACF option
                    if ( function_exists( 'get_field' ) ) {
                        $footer_logo = get_field( 'footer_logo', 'option' );
                        $footer_logo_url = get_field( 'footer_logo_url', 'option' );
                        
                        if ( $footer_logo ) {
                            $logo_url = $footer_logo_url ? esc_url( $footer_logo_url ) : esc_url( home_url() );
                            ?>
                            <a href="<?php echo $logo_url; ?>" class="footer-logo">
                                <picture class="footer-logo-pic">
                                    <?php
                                        if ( is_array( $footer_logo ) ) {
                                            echo '<img src="' . esc_url( $footer_logo['url'] ) . '" alt="' . esc_attr( $footer_logo['alt'] ) . '" width="246" height="140">';
                                        } else {
                                            echo '<img src="' . esc_url( $footer_logo ) . '" alt="footer-logo" width="246" height="140">';
                                        }
                                    ?>
                                </picture>
                            </a>
                            <?php
                        }
                    }
                ?>
                <h4>Follow Us</h4>
                <ul class="footer-social-links">
                    <?php
                        // Display social links from ACF repeater field
                        if ( function_exists( 'have_rows' ) ) {
                            if ( have_rows( 'social_links', 'option' ) ) {
                                while ( have_rows( 'social_links', 'option' ) ) {
                                    the_row();
                                    $social_url = get_sub_field( 'social_url' );
                                    $social_icon = get_sub_field( 'social_icon' );
                                    $social_label = get_sub_field( 'social_label' );
                                    ?>
                                    <li class="social-link-item">
                                        <a href="<?php echo esc_url( $social_url ); ?>" class="f-social-link" target="_blank" rel="noopener noreferrer">
                                            <picture class="f-social-icon">
                                                <?php
                                                    if ( is_array( $social_icon ) ) {
                                                        echo '<img src="' . esc_url( $social_icon['url'] ) . '" alt="' . esc_attr( $social_label ) . '" height="24" width="24">';
                                                    } else {
                                                        echo '<img src="' . esc_url( $social_icon ) . '" alt="' . esc_attr( $social_label ) . '" height="24" width="24">';
                                                    }
                                                ?>
                                            </picture>
                                        </a>
                                    </li>
                                    <?php
                                }
                            }
                        }
                    ?>
                </ul>
            </div>

            <!-- Quick Links Menu -->
            <div class="footer-menu-wrap f-col1">
                <h3 class="f-menu-title">Quick Links</h3>
                <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer-quick',
                            'container'      => false,
                            'menu_class'     => 'f-menu-list',
                            'item_spacing'   => 'discard',
                            'fallback_cb'    => false,
                            'walker'         => new SHEngitech_Footer_Nav_Walker(),
                            'depth'          => 1,
                        )
                    );
                ?>
            </div>

            <!-- Services Menu -->
            <div class="footer-menu-wrap f-col2">
                <h3 class="f-menu-title">Services</h3>
                <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'footer-services',
                            'container'      => false,
                            'menu_class'     => 'f-menu-list',
                            'item_spacing'   => 'discard',
                            'fallback_cb'    => false,
                            'walker'         => new SHEngitech_Footer_Nav_Walker(),
                            'depth'          => 1,
                        )
                    );
                ?>
            </div>

            <!-- Contact Details Section -->
            <div class="footer-menu-wrap f-col2">
                <h3 class="f-menu-title">Contact</h3>
                <ul class="f-menu-list f-contact-list">
                    <?php
                        // Display contact details from ACF group field
                        if ( function_exists( 'get_field' ) ) {
                            $contact_details = get_field( 'contact_details', 'option' );
                            
                            if ( $contact_details ) {
                                // Phone Numbers
                                if ( ! empty( $contact_details['phone_numbers'] ) ) {
                                    ?>
                                    <li class="f-menu-item contact-no-item">
                                        <picture class="f-contact-icon">
                                            <?php
                                                $phone_icon = ! empty( $contact_details['phone_icon'] ) ? $contact_details['phone_icon'] : null;
                                                if ( $phone_icon ) {
                                                    if ( is_array( $phone_icon ) ) {
                                                        echo '<img src="' . esc_url( $phone_icon['url'] ) . '" alt="' . esc_attr( $phone_icon['alt'] ) . '" width="36" height="36">';
                                                    } else {
                                                        echo '<img src="' . esc_url( $phone_icon ) . '" alt="icon-phone" width="36" height="36">';
                                                    }
                                                } else {
                                                    echo '<img src="' . esc_url( get_template_directory_uri() ) . '/assets/images/f-icon-phone.svg" alt="icon-phone" width="36" height="36">';
                                                }
                                            ?>
                                        </picture>
                                        <div class="contact-no-wrap">
                                            <?php
                                                foreach ( $contact_details['phone_numbers'] as $phone_item ) {
                                                    if ( ! empty( $phone_item['phone_number'] ) ) {
                                                        echo '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone_item['phone_number'] ) ) . '" class="f-menu-link">' . esc_html( $phone_item['phone_number'] ) . '</a>';
                                                    }
                                                }
                                            ?>
                                        </div>
                                    </li>
                                    <?php
                                }
                                
                                // Email
                                if ( ! empty( $contact_details['email'] ) ) {
                                    ?>
                                    <li class="f-menu-item">
                                        <picture class="f-contact-icon">
                                            <?php
                                                $email_icon = ! empty( $contact_details['email_icon'] ) ? $contact_details['email_icon'] : null;
                                                if ( $email_icon ) {
                                                    if ( is_array( $email_icon ) ) {
                                                        echo '<img src="' . esc_url( $email_icon['url'] ) . '" alt="' . esc_attr( $email_icon['alt'] ) . '" width="36" height="36">';
                                                    } else {
                                                        echo '<img src="' . esc_url( $email_icon ) . '" alt="icon-email" width="36" height="36">';
                                                    }
                                                } else {
                                                    echo '<img src="' . esc_url( get_template_directory_uri() ) . '/assets/images/f-icon-email.svg" alt="icon-email" width="36" height="36">';
                                                }
                                            ?>
                                        </picture>
                                        <a href="mailto:<?php echo esc_attr( $contact_details['email'] ); ?>" class="f-menu-link"><?php echo esc_html( $contact_details['email'] ); ?></a>
                                    </li>
                                    <?php
                                }
                                
                                // Address
                                if ( ! empty( $contact_details['address'] ) ) {
                                    ?>
                                    <li class="f-menu-item">
                                        <picture class="f-contact-icon">
                                            <?php
                                                $address_icon = ! empty( $contact_details['address_icon'] ) ? $contact_details['address_icon'] : null;
                                                if ( $address_icon ) {
                                                    if ( is_array( $address_icon ) ) {
                                                        echo '<img src="' . esc_url( $address_icon['url'] ) . '" alt="' . esc_attr( $address_icon['alt'] ) . '" width="36" height="36">';
                                                    } else {
                                                        echo '<img src="' . esc_url( $address_icon ) . '" alt="icon-location" width="36" height="36">';
                                                    }
                                                } else {
                                                    echo '<img src="' . esc_url( get_template_directory_uri() ) . '/assets/images/f-icon-map-point.svg" alt="icon-location" width="36" height="36">';
                                                }
                                            ?>
                                        </picture>
                                        <span class="f-menu-link"><?php echo wp_kses_post( nl2br( $contact_details['address'] ) ); ?></span>
                                    </li>
                                    <?php
                                }
                            }
                        }
                    ?>
                </ul>
            </div>
        </div>

        <!-- Copyright Section -->
        <div class="footer-copyright-strip">
            <?php
                if ( function_exists( 'get_field' ) ) {
                    $copyright_text = get_field( 'copyright_text', 'option' );
                    if ( $copyright_text ) {                        
                        echo '<p>© ' . date('Y') . ' ' . wp_kses_post( $copyright_text ) . '</p>';
                    }
                }
            ?>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
