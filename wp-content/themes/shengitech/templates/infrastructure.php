<?php
/* Template Name: Infrastructure */ 
get_header();

    get_template_part( 'template-parts/banner', 'section' );
 ?>
    <!-- Common Inner Section start here -->
    <section class="inner-section-page py-60 manufacturing-all-cls discover-i-cls">
        <div class="container">
            <div class="middle-inner-section">
                <div class="left-side-inner-section">
                    <h3 class="section-title">
                        <?php 
                        $intro_title = get_field('intro_section1')['title'] ?? 'Our Advanced<br /> Manufacturing Infrastructure';
                        echo wp_kses_post(nl2br($intro_title)); 
                        ?>
                    </h3>
                    <div class="imgs">
                        <?php 
                        $intro_images = get_field('intro_section1')['images'] ?? array();
                        if (!empty($intro_images)) {
                            foreach ($intro_images as $img) {
                                echo '<picture><img src="' . esc_url($img['image']) . '" alt="infra-image" /></picture>';
                            }
                        }
                        ?>
                    </div>
                </div>
                <div class="right-side-inner-section">
                    <?php 
                    $intro_content = get_field('intro_section1')['content'] ?? '';
                    if (!empty($intro_content)) {
                        echo wp_kses_post($intro_content);
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
    <!-- Common Inner Section over here -->

    <!-- Comprehensive Manufacturing Facility Overview start -->
    <section class="overview py-60">
        <div class="container">
            <div class="section-title">
                <?php echo esc_html(get_field('manufacturing_facility')['title'] ?? 'Comprehensive Manufacturing Facility Overview'); ?>
            </div>
            <div class="main-wrapper">
                <div class="left-slider">
                    <h4 class="left-slider-title">
                        <?php echo esc_html(get_field('manufacturing_facility')['area_title'] ?? 'Overall Manufacturing Facility Area - 2,50,000 Sq Ft'); ?>
                    </h4>
					<div class="overview-slider-wrap">
						<div class="swiper overview-slider">
							<div class="swiper-wrapper">
								<?php 
								$facility_images = get_field('manufacturing_facility')['slider_images'] ?? array();
								if (!empty($facility_images)) {
									foreach ($facility_images as $slide) {
										echo '<div class="swiper-slide"><picture><img src="' . esc_url($slide['image']) . '" alt="overview" /></picture></div>';
									}
								}
								?>
							</div>
						</div>
						<div class="swiper-button-next"></div>
						<div class="swiper-button-prev"></div>
					</div>
                </div>
                <div class="right-inner-content">
                    <div class="table-responsive rounded-table">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Machines</th>
                                    <th>Facilities</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $facility_rows = get_field('manufacturing_facility')['table_rows'] ?? array();
                                if (!empty($facility_rows)) {
                                    foreach ($facility_rows as $row) {
                                        echo '<tr><td>' . esc_html($row['machine']) . '</td><td>' . esc_html($row['facility']) . '</td></tr>';
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Comprehensive Manufacturing Facility Overview End -->

    <!-- State-of-the-Art Quality Control Laboratory -->
    <section class="state-of-the-art py-60">
        <div class="container">
            <div class="top-inner-content">
                <h3 class="section-title">
                    <?php echo esc_html(get_field('quality_control')['title'] ?? 'State-of-the-Art Quality Control Laboratory'); ?>
                </h3>
                <h4 class="sub-title">
                    <?php echo esc_html(get_field('quality_control')['subtitle'] ?? 'SHEPL Inhouse Testing Facilities'); ?>
                </h4>
                <ul>
                    <?php 
                    $qc_features = get_field('quality_control')['features'] ?? array();
                    if (!empty($qc_features)) {
                        foreach ($qc_features as $feature) {
                            echo '<li><span>';
                            $icon = $feature['icon'] ?? get_stylesheet_directory_uri() . '/assets/images/marked-check.svg';
                            echo '<picture><img src="' . esc_url($icon) . '" alt="check-icon" /></picture>';
                            echo wp_kses_post($feature['text']);
                            echo '</span></li>';
                        }
                    }
                    ?>
                </ul>
            </div>
            <div class="middle-inner-section">
                <h4 class="sub-title">
                    <?php echo esc_html(get_field('quality_control')['finish_goods_label'] ?? 'Finish Goods'); ?>
                </h4>
                <div class="main-wrapper">
                    <div class="side-by-side-table-content">
                        <!-- left side table -->
                        <div class="table-responsive rounded-table">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Test Name</th>
                                        <th>Standard</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $test_rows = get_field('quality_control')['test_rows'] ?? array();
                                    $left_half = array_slice($test_rows, 0, ceil(count($test_rows) / 2));
                                    if (!empty($left_half)) {
                                        foreach ($left_half as $index => $test) {
                                            $sr_no = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                                            echo '<tr><td>' . esc_html($sr_no) . '</td><td>' . esc_html($test['test_name']) . '</td><td>' . wp_kses_post($test['standard']) . '</td></tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- right side table -->
                    <div class="side-by-side-table-content">
                        <div class="table-responsive rounded-table">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Test Name</th>
                                        <th>Standard</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $test_rows = get_field('quality_control')['test_rows'] ?? array();
                                    $right_half = array_slice($test_rows, 0, ceil(count($test_rows) / 2));
                                    if (!empty($right_half)) {
                                        foreach ($right_half as $index => $test) {
                                            $sr_no = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
                                            echo '<tr><td>' . esc_html($sr_no) . '</td><td>' . esc_html($test['test_name']) . '</td><td>' . wp_kses_post($test['standard']) . '</td></tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="top-bottom-slider">
        <!-- Top Bottom Slider -->
        <div class="showcase">
            <div class="swiper top-swiper">
                <div class="swiper-wrapper">
                    <?php 
                    $qc_top_images = get_field('quality_control')['slider_images'] ?? array();
                    if (!empty($qc_top_images)) {
                        foreach ($qc_top_images as $slide) {
                            echo '<div class="swiper-slide"><picture><img src="' . esc_url($slide['image']) . '" alt="top-slider-img" /></picture></div>';
                        }
                    }
                    ?>
                </div>
            </div>
            <div class="swiper bottom-slider">
                <div class="swiper-wrapper">
                    <?php 
                    $qc_bottom_images = get_field('quality_control')['slider_images'] ?? array();
                    if (!empty($qc_bottom_images)) {
                        foreach ($qc_bottom_images as $slide) {
                            echo '<div class="swiper-slide"><picture><img src="' . esc_url($slide['image']) . '" alt="bottom-slider-img" /></picture></div>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
    <!-- State-of-the-Art Quality Control Laboratory End -->

    <!-- Comprehensive Manufacturing Facility Overview start -->
    <section class="overview py-60">
        <div class="container">
            <div class="section-title">
                <?php echo esc_html(get_field('engineering_excellence')['title'] ?? 'Engineering Excellence in Design & Development'); ?>
            </div>
            <div class="main-wrapper">
                <div class="left-slider">
                    <div class="swiper overview-slider">
                        <div class="swiper-wrapper">
                            <?php 
                            $eng_images = get_field('engineering_excellence')['slider_images'] ?? array();
                            if (!empty($eng_images)) {
                                foreach ($eng_images as $slide) {
                                    echo '<div class="swiper-slide"><picture><img src="' . esc_url($slide['image']) . '" alt="Engineering Excellence" /></picture></div>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                <div class="right-inner-content engineering-excellence">
                    <h4 class="sub-title">
                        <?php echo esc_html(get_field('engineering_excellence')['subtitle'] ?? 'SHEPL Inhouse Testing Facilities'); ?>
                    </h4>
                    <ul>
                        <?php 
                        $eng_standards = get_field('engineering_excellence')['standards'] ?? array();
                        if (!empty($eng_standards)) {
                            foreach ($eng_standards as $standard) {
                                echo '<li><span>';
                                echo '<picture><img src="' . get_stylesheet_directory_uri() . '/assets/images/marked-check.svg" alt="check-icon" /></picture>';
                                echo esc_html($standard['text']);
                                echo '</span></li>';
                            }
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- Comprehensive Manufacturing Facility Overview End -->

    <!-- Turnkey Solutions for a Sustainable Green Environment -->
    <section class="turnkey-solutions py-60">
        <div class="container">
            <h3 class="section-title">
                <?php echo esc_html(get_field('turnkey_solutions')['title'] ?? 'Turnkey Solutions for a Sustainable Green Environment'); ?>
            </h3>
            <div class="process-sliders">
                <div class="swiper process">
                    <div class="swiper-wrapper">
                        <?php 
                        $turnkey_processes = get_field('turnkey_solutions')['processes'] ?? array();
                        if (!empty($turnkey_processes)) {
                            foreach ($turnkey_processes as $process) {
                                echo '<div class="swiper-slide">';
                                echo '<p>' . esc_html($process['name']) . '</p>';
                                echo '<picture><img src="' . esc_url($process['image']) . '" alt="' . esc_attr($process['name']) . '" /></picture>';
                                echo '</div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Turnkey Solutions for a Sustainable Green Environment End -->

    <!-- Discover what i liked start here -->
    <section class="discover-like-at-engitech py-5">
        <div class="container">
            <div class="middle-inner-section">
                <div class="left-side-inner-section">
                    <h3 class="text-center">
                        <?php echo esc_html(get_field('discover_section')['title'] ?? 'Discover What Life Is Like at SH Engitech'); ?>
                    </h3>
                </div>

                <div class="discover-img">
                    <?php 
                    $discover_images = get_field('discover_section')['images'] ?? array();
                    if (!empty($discover_images)) {
                        foreach ($discover_images as $img) {
                            echo '<div class="all-side-img">';
                            echo '<picture class="discover-img-a"><img src="' . esc_url($img['image']) . '" alt="discover-image" /></picture>';
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
    <!-- Discover what i liked over here -->
<?php get_template_part('template-parts/marquee', 'section'); ?>

<?php get_footer();
?>