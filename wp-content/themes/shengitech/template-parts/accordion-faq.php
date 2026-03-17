<?php
// Template Part: Accordion FAQ Section
// Used with: group_accordion_faq.json

$term=get_queried_object();

$accordion_section = get_field('accordion_section',$term);
if (empty($accordion_section)) {
    return;
}

$heading = $accordion_section['heading'] ?? 'Frequently Asked Questions';
$items = $accordion_section['items'] ?? array();

if (empty($items)) {
    return;
}
?>
<section class="faq-questions py-60">
    <div class="container">
        <div class="faq-inner-main">
            <div class="faq-heading">
                <h3 class="sub-heading-faq"><?php echo esc_html($heading); ?></h3>
            </div>
            <div class="faq-paragraph">
                <div class="accordion" id="accordionExample">
                    <?php
                    foreach ($items as $index => $item) {
                        $question = $item['question'] ?? '';
                        $answer = $item['answer'] ?? '';
                        
                        if (empty($question) || empty($answer)) {
                            continue;
                        }
                        
                        // Generate unique collapse ID
                        $collapse_id = 'collapse' . ($index + 1);
                        // Make first item expanded, rest collapsed
                        $is_first = $index === 0;
                        $active_class = $is_first ? '' : 'collapsed';
                        $show_class = $is_first ? 'show' : '';
                        $aria_expanded = $is_first ? 'true' : 'false';
                        ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button <?php echo esc_attr($active_class); ?>" 
                                        type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#<?php echo esc_attr($collapse_id); ?>"
                                        aria-expanded="<?php echo esc_attr($aria_expanded); ?>" 
                                        aria-controls="<?php echo esc_attr($collapse_id); ?>">
                                    <?php echo esc_html($question); ?>
                                </button>
                            </h2>
                            <div id="<?php echo esc_attr($collapse_id); ?>" 
                                 class="accordion-collapse collapse <?php echo esc_attr($show_class); ?>" 
                                 data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <?php echo wp_kses_post(nl2br($answer)); ?>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>
