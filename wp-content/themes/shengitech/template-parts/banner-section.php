 <!-- Inner banner section -->
<?php
$term = get_queried_object();

// print_r($term);

    if ( function_exists( 'get_field' ) && get_field( 'inner_banner_enable',$term ) ) {

        $banner_image = get_field( 'inner_banner_image',$term);
        $banner_title = get_field( 'inner_banner_title',$term );
        $banner_bg = $banner_image ? ( is_array( $banner_image ) ? $banner_image['url'] : $banner_image ) : get_template_directory_uri() . '/assets/images/inner-banner.webp';
        $banner_title = $banner_title ? $banner_title : 'About Us';
        ?>
        <section class="inner-common-banner" style="background: url(<?php echo esc_url( $banner_bg ); ?>) no-repeat;">
            <div class="container">
                <h1 class="banner-title"><?php echo esc_html( $banner_title ); ?></h1>
                <?php
                $banner_subtitle = get_field( 'sub_title',$term );
                if ( !empty( $banner_subtitle ) ) {
                    echo '<p class="badge-filter">' . esc_html( $banner_subtitle ) . '</p>';
                }
                ?>
            </div>
        </section>
        <?php
    }
?>
