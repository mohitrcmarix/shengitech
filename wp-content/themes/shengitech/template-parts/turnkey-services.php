<?php
$term = get_queried_object();

$other_services = get_field('other_services',$term); 

?>
<!-- Turnkey Solution Services Section -->
<section class="solution-services-turnkey py-60 turnkey-project-cls">
    <div class="container">
        <div class="solutions-services-inner">
            <div class="solutions-services-left">
                <h3><?php echo esc_html(get_field('other_services',$term)['heading'] ?? 'Our other Turnkey project solution services'); ?>
                </h3>
               <?php if (!empty($other_services['section_description'])) : ?>
                    <p class="subtitle-all">
                        <?php echo esc_html($other_services['section_description']); ?>
                    </p>
                <?php endif; ?>
            </div>
            <div class="solutions-services-right">
                <?php
                $other_services = get_field('other_services',$term)['items'] ?? array();
                if (!empty($other_services)) {
                    foreach ($other_services as $service) {
                        echo '<div class="hoverpart-clickpart">';
                        echo '<div class="afterhoverremove clickexpandandhide">';
                        echo '<h6 class="whenhovernone">' . esc_html($service['title']) . '</h6>';
                        echo '</div>';
                        echo '<div class="initiallynone">';
                        if (!empty($service['image'])) {
                            echo '<picture><img src="' . esc_url($service['image']) . '" class="img-fluid w-100"></picture>';
                        }
                        echo '<h6>' . esc_html($service['title']) . '</h6>';
                        echo '<p>' . wp_kses_post($service['description']) . '</p>';
                        if (!empty($service['link'])) {
                            echo '<a href="' . esc_url($service['link']) . '"><button type="button" class="read-more-btn-cls">Read more</button></a>';
                        } else {
                            echo '<button type="button" class="read-more-btn-cls">Read more</button>';
                        }
                        echo '</div>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
        </div>
    </div>
</section>