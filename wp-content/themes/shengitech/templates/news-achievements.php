<?php
/* 
Template Name: News & Achievements Page
*/
get_header(); ?>

    <!-- Inner banner section -->
    <?php
        if ( function_exists( 'get_field' ) && get_field( 'inner_banner_enable' ) ) {
            $banner_image = get_field( 'inner_banner_image' );
            $banner_title = get_field( 'inner_banner_title' );
            $banner_bg = $banner_image ? ( is_array( $banner_image ) ? $banner_image['url'] : $banner_image ) : get_template_directory_uri() . '/assets/images/inner-banner.webp';
            $banner_title = $banner_title ? $banner_title : 'News & Achievements';
            ?>
            <section class="inner-common-banner" style="background: url(<?php echo esc_url( $banner_bg ); ?>) no-repeat;">
                <div class="container">
                    <h1 class="banner-title"><?php echo esc_html( $banner_title ); ?></h1>
                </div>
            </section>
            <?php
        }
    ?>

    <!-- Common Green section -->
    <?php
        if ( function_exists( 'get_field' ) && get_field( 'green_section_enable' ) ) {
            $green_title = get_field( 'green_section_title' );
            $green_content = get_field( 'green_section_content' );
            $green_title = $green_title ? $green_title : 'Awards and Recognition';
            ?>
            <section class="common-green-section py-60">
                <div class="container">
                    <div class="green-content">
                        <h2 class="section-title"><?php echo esc_html( $green_title ); ?></h2>
                        <div class="cms-content">
                            <?php
                                if ( $green_content ) {
                                    echo wp_kses_post( $green_content );
                                } 
                            ?>
                        </div>
                    </div>
                </div>
            </section>
            <?php
        }
    ?>

    <!-- News Section -->
    <?php
        if ( function_exists( 'get_field' ) && get_field( 'news_enable' ) ) {
            $news_title = get_field( 'news_title' ) ? get_field( 'news_title' ) : 'Latest News';
            $news_subtitle = get_field( 'news_subtitle' ) ? get_field( 'news_subtitle' ) : 'Stay Updated with Our News';
            $news_items = get_field( 'news_items' );
            ?>
            <section class="news-section py-60">
                <div class="container">
                    <div class="title-wrap">
                        <h2 class="section-title"><?php echo esc_html( $news_title ); ?></h2>
                        <p class="sub-title"><?php echo esc_html( $news_subtitle ); ?></p>
                    </div>
                    <?php if ( $news_items ) { ?>
                        <div class="news-wrap">
                            <?php foreach ( $news_items as $news ) {
                                $news_image = is_array( $news['news_image'] ) ? $news['news_image']['url'] : $news['news_image'];
                                $news_date = $news['news_date'];
                                $news_title_item = $news['news_item_title'];
                                $news_content = $news['news_content'];
                                $news_link = $news['news_link'];
                                ?>
                                <div class="news-card">
                                    <?php if ( $news_image ) { ?>
                                        <div class="news-img">
                                            <img src="<?php echo esc_url( $news_image ); ?>" alt="<?php echo esc_attr( $news_title_item ); ?>">
                                        </div>
                                    <?php } ?>
                                    <div class="news-info">
                                        <?php if ( $news_date ) { ?>
                                            <span class="news-date"><?php echo esc_html( $news_date ); ?></span>
                                        <?php } ?>
                                        <h3 class="news-title"><?php echo esc_html( $news_title_item ); ?></h3>
                                        <p class="news-excerpt"><?php echo esc_html( $news_content ); ?></p>
                                        <?php if ( $news_link ) { ?>
                                            <a href="<?php echo esc_url( $news_link ); ?>" class="read-more">Read More</a>
                                        <?php } ?>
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

    <!-- Achievements Section -->
    <?php
        if ( function_exists( 'get_field' ) && get_field( 'achievements_enable' ) ) {
            $achievements_title = get_field( 'achievements_title' ) ? get_field( 'achievements_title' ) : 'Our Achievements';
            $achievements_subtitle = get_field( 'achievements_subtitle' ) ? get_field( 'achievements_subtitle' ) : 'Milestones and Successes';
            $achievements_items = get_field( 'achievements_items' );
            ?>
            <section class="achievements-section py-60">
                <div class="container">
                    <div class="title-wrap">
                        <h2 class="section-title"><?php echo esc_html( $achievements_title ); ?></h2>
                        <p class="sub-title"><?php echo esc_html( $achievements_subtitle ); ?></p>
                    </div>
                    <?php if ( $achievements_items ) { ?>
                        <div class="achievements-wrap">
                            <?php foreach ( $achievements_items as $achievement ) {
                                $achievement_icon = is_array( $achievement['achievement_icon'] ) ? $achievement['achievement_icon']['url'] : $achievement['achievement_icon'];
                                $achievement_year = $achievement['achievement_year'];
                                $achievement_title = $achievement['achievement_title'];
                                $achievement_content = $achievement['achievement_content'];
                                ?>
                                <div class="achievement-box">
                                    <?php if ( $achievement_icon ) { ?>
                                        <div class="achievement-icon">
                                            <img src="<?php echo esc_url( $achievement_icon ); ?>" alt="<?php echo esc_attr( $achievement_title ); ?>">
                                        </div>
                                    <?php } ?>
                                    <div class="achievement-content">
                                        <?php if ( $achievement_year ) { ?>
                                            <span class="achievement-year"><?php echo esc_html( $achievement_year ); ?></span>
                                        <?php } ?>
                                        <h3 class="achievement-title"><?php echo esc_html( $achievement_title ); ?></h3>
                                        <p class="achievement-description"><?php echo esc_html( $achievement_content ); ?></p>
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

    <!-- Certifications Section -->
    <?php
        if ( function_exists( 'get_field' ) && get_field( 'certifications_enable' ) ) {
            $certifications_title = get_field( 'certifications_title' ) ? get_field( 'certifications_title' ) : 'Certifications & Standards';
            $certifications_subtitle = get_field( 'certifications_subtitle' ) ? get_field( 'certifications_subtitle' ) : 'Quality Certifications';
            $certifications_items = get_field( 'certifications_items' );
            ?>
            <section class="certifications-section py-60">
                <div class="container">
                    <div class="title-wrap">
                        <h2 class="section-title"><?php echo esc_html( $certifications_title ); ?></h2>
                        <p class="sub-title"><?php echo esc_html( $certifications_subtitle ); ?></p>
                    </div>
                    <?php if ( $certifications_items ) { ?>
                        <div class="certifications-grid">
                            <?php foreach ( $certifications_items as $cert ) {
                                $cert_logo = is_array( $cert['certification_logo'] ) ? $cert['certification_logo']['url'] : $cert['certification_logo'];
                                $cert_name = $cert['certification_name'];
                                $cert_description = $cert['certification_description'];
                                ?>
                                <div class="certification-card">
                                    <?php if ( $cert_logo ) { ?>
                                        <div class="cert-logo">
                                            <img src="<?php echo esc_url( $cert_logo ); ?>" alt="<?php echo esc_attr( $cert_name ); ?>">
                                        </div>
                                    <?php } ?>
                                    <h3 class="cert-name"><?php echo esc_html( $cert_name ); ?></h3>
                                    <?php if ( $cert_description ) { ?>
                                        <p class="cert-description"><?php echo esc_html( $cert_description ); ?></p>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            </section>
            <?php
        }
    ?>

<?php get_footer(); ?>
