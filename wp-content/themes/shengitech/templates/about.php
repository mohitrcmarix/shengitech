<?php
/* 
Template Name: About Us Page
*/
if(!defined('ABSPATH')){
    exit; // Exit if accessed directly
}
get_header(); ?>

   <?php get_template_part( 'template-parts/banner', 'section' ); ?>

   <?php get_template_part( 'template-parts/green', 'section' ); ?>

    <!-- Our Clients section -->
    <?php
        if ( function_exists( 'get_field' ) && get_field( 'clients_enable' ) ) {
            $clients_title = get_field( 'clients_title' ) ? get_field( 'clients_title' ) : 'Our Clients';
            $clients_subtitle = get_field( 'clients_subtitle' ) ? get_field( 'clients_subtitle' ) : 'Building Success Together with Our Clients';
            $clients_logos = get_field( 'clients_logos' );
            ?>
            <section class="our-clients-section py-60">
                <div class="container">
                    <div class="title-wrap">
                        <h2 class="section-title"><?php echo esc_html( $clients_title ); ?></h2>
                        <p class="sub-title"><?php echo esc_html( $clients_subtitle ); ?></p>
                    </div>
                    <?php if ( $clients_logos ) { ?>
                        <div class="swiper logo-swiper">
                            <div class="swiper-wrapper">
                                <?php foreach ( $clients_logos as $logo ) { 
                                    $logo_image = is_array( $logo['client_logo'] ) ? $logo['client_logo'] : array();
                                    $logo_url = isset( $logo_image['url'] ) ? $logo_image['url'] : '';
                                    $logo_alt = isset( $logo_image['alt'] ) ? $logo_image['alt'] : $logo['client_name'];
                                    ?>
                                    <div class="swiper-slide">
                                        <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $logo_alt ); ?>">
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </section>
            <?php
        }
    ?>

    <!-- Managing director section -->
    <?php
        if ( function_exists( 'get_field' ) && get_field( 'director_enable' ) ) {
            $director_image = get_field( 'director_image' );
            $director_img_url = is_array( $director_image ) ? $director_image['url'] : $director_image;
            $director_content = get_field( 'director_content' );
            $director_name = get_field( 'director_name' ) ? get_field( 'director_name' ) : 'FB Singh';
            $director_title = get_field( 'director_title' ) ? get_field( 'director_title' ) : 'A message from our Managing Director';
            $director_img_url = $director_img_url ? $director_img_url : get_template_directory_uri() . '/assets/images/director-img.webp';
            ?>
            <section class="manageing-driector-section py-60">
                <div class="container">
                    <div class="title-wrap">
                        <h2 class="section-title"><?php echo esc_html( $director_title ); ?></h2>
                    </div>
                    <div class="manageing-driector-wrap">
                        <div class="driector-img">
                            <img src="<?php echo esc_url( $director_img_url ); ?>" alt="Managing Director" height="495" width="548">
                        </div>
                        <div class="driector-info">
                            <?php
                                if ( $director_content ) {
                                    echo wp_kses_post( $director_content );
                                }
                            ?>
                            <h5><?php echo esc_html( $director_name ); ?></h5>
                        </div>
                    </div>
                </div>
            </section>
            <?php
        }
    ?>

    <!-- Mission Vission Section -->
    <?php
        if ( function_exists( 'get_field' ) && get_field( 'mvv_enable' ) ) {
            $mvv_items = get_field( 'mvv_items' );
            ?>
            <section class="mission-vission-section py-60">
                <div class="container">
                    <div class="mission-vission-wrap">
                        <?php 
                            if ( $mvv_items ) {
                                foreach ( $mvv_items as $item ) {
                                    $icon = is_array( $item['mvv_icon'] ) ? $item['mvv_icon']['url'] : $item['mvv_icon'];
                                    $title = $item['mvv_title'];
                                    $content = $item['mvv_content'];
                                    ?>
                                    <div class="vmv-box">
                                        <picture class="vmv-icon"><img src="<?php echo esc_url( $icon ); ?>" alt="<?php echo esc_attr( $title ); ?>" height="64" width="64"></picture>
                                        <h3 class="vmv-tile"><?php echo esc_html( $title ); ?></h3>
                                        <p><?php echo esc_html( $content ); ?></p>
                                    </div>
                                    <?php
                                }
                            }
                        ?>
                    </div>
                </div>
            </section>
            <?php
        }
    ?>

    <!-- Our Team Section -->
    <?php
        if ( function_exists( 'get_field' ) && get_field( 'team_enable' ) ) {
            $team_title = get_field( 'team_title' ) ? get_field( 'team_title' ) : 'Get to Know Our Team';
            $team_members = get_field( 'team_members' );
            ?>
            <section class="our-team-section py-60">
                <div class="container">
                    <div class="title-wrap">
                        <h2 class="section-title"><?php echo esc_html( $team_title ); ?></h2>
                    </div>
                    <?php if ( $team_members ) { ?>
                        <div class="our-team-wrap">
                            <?php foreach ( $team_members as $member ) {
                                $team_img = is_array( $member['team_image'] ) ? $member['team_image']['url'] : $member['team_image'];
                                $team_img = $team_img ? $team_img : get_template_directory_uri() . '/assets/images/team-img-1.webp';
                                $team_name = $member['team_name'];
                                $team_position = $member['team_position'];
                                $team_linkedin = $member['team_linkedin'];
                                $team_email = $member['team_email'];
                                ?>
                                <div class="team-box">
                                    <picture class="team-img"><img src="<?php echo esc_url( $team_img ); ?>" alt="<?php echo esc_attr( $team_name ); ?>" height="386" width="300"></picture>
                                    <div class="team-info">
                                        <h3><?php echo esc_html( $team_name ); ?></h3>
                                        <div class="profile-wrap">
                                            <?php echo esc_html( $team_position ); ?>
                                            <div class="profile-link">
                                                <?php if ( $team_linkedin ) { ?>
                                                    <a href="<?php echo esc_url( $team_linkedin ); ?>" target="_blank"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/in-icon.svg" alt="linkedin" height="14" width="14"></a>
                                                <?php } ?>
                                                <?php if ( $team_email ) { ?>
                                                    <a href="mailto:<?php echo esc_attr( $team_email ); ?>"><img src="<?php echo get_template_directory_uri(); ?>/assets/images/mail-icon.svg" alt="email" height="14" width="14"></a>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </section>
            <?php
        }
    ?>

    <!-- Trust and Transparency Section -->
    <?php
        if ( function_exists( 'get_field' ) && get_field( 'values_enable' ) ) {
            $values_title = get_field( 'values_title' ) ? get_field( 'values_title' ) : 'Our Promise of Trust and Transparency';
            $values_items = get_field( 'values_items' );
            ?>
            <section class="mission-vission-section py-60">
                <div class="container">
                    <div class="title-wrap">
                        <h2 class="section-title"><?php echo esc_html( $values_title ); ?></h2>
                    </div>
                    <?php if ( $values_items ) { ?>
                        <div class="mission-vission-wrap">
                            <?php foreach ( $values_items as $value ) {
                                $value_icon = is_array( $value['values_icon'] ) ? $value['values_icon']['url'] : $value['values_icon'];
                                $value_title = $value['values_title'];
                                $value_content = $value['values_content'];
                                ?>
                                <div class="vmv-box">
                                    <picture class="vmv-icon"><img src="<?php echo esc_url( $value_icon ); ?>" alt="<?php echo esc_attr( $value_title ); ?>" height="64" width="64"></picture>
                                    <h3 class="vmv-tile"><?php echo esc_html( $value_title ); ?></h3>
                                    <p><?php echo esc_html( $value_content ); ?></p>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </section>
            <?php
        }
    ?>

    <!-- Text marquee section -->
    <?php
        if ( function_exists( 'get_field' ) && get_field( 'marquee_enable' ) ) {
            $marquee_items = get_field( 'marquee_items' );
            ?>
            <section class="text-marquee-section">
                <div class="marquee-track">
                    <?php if ( $marquee_items ) { ?>
                        <ul>
                            <?php foreach ( $marquee_items as $item ) { ?>
                                <li><?php echo esc_html( $item['marquee_text'] ); ?></li>
                            <?php } ?>
                        </ul>
                        <ul>
                            <?php foreach ( $marquee_items as $item ) { ?>
                                <li><?php echo esc_html( $item['marquee_text'] ); ?></li>
                            <?php } ?>
                        </ul>
                    <?php } ?>
                </div>
            </section>
            <?php
        }
    ?>


<?php get_footer(); ?>