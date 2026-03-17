<?php
/**
 * Marquee Section
 *
 * @package WordPress
 */
$marquee_list = get_field('marquee_list', 'option');
?>
<!-- Text marquee section -->
<?php if ( $marquee_list ) : ?>
<section class="text-marquee-section">
    <div class="marquee-track">
        <ul>
            <?php
            // Duplicate list for smooth infinite marquee
            for ( $i = 0; $i < 2; $i++ ) :
                foreach ( $marquee_list as $item ) :
                    if ( ! empty( $item['title'] ) ) :
            ?>
                        <li><?php echo esc_html( $item['title'] ); ?></li>
            <?php
                    endif;
                endforeach;
            endfor;
            ?>
        </ul>
    </div>
</section>
<?php endif; ?>
