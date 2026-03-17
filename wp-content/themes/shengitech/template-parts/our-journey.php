<?php
/**
 * Our Journey
 *
 * @package WordPress
 */

$title = get_field('our_journey_title');
$desc  = get_field('our_journey_description');
$link  = get_field('our_journey_link');
?>

<?php if ( $title || $desc || $link ) : ?>
<section class="journey-section-page py-60">
  <div class="container">
    <div class="journey-inner-page">

      <?php if ( $title ) : ?>
        <h5><?php echo esc_html( $title ); ?></h5>
      <?php endif; ?>

      <?php if ( $desc ) : ?>
        <div class="journey-description">
          <?php echo wp_kses_post( $desc ); ?>
        </div>
      <?php endif; ?>

      <?php if ( $link ) : ?>
        <a href="<?php echo esc_url( $link['url'] ); ?>"
           class="primary-about"
           target="<?php echo esc_attr( $link['target'] ?: '_self' ); ?>">
          <?php echo esc_html( $link['title'] ); ?>
        </a>
      <?php endif; ?>

    </div>
  </div>
</section>
<?php endif; ?>
