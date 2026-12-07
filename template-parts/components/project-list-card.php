<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$image_url     = !empty($args['image_url'])     ?  $args['image_url'] : '';
$image_alt     = !empty($args['image_alt'])     ?  $args['image_alt'] : '';
$title         = !empty($args['title'])         ?  $args['title'] : '';
$description   = !empty($args['description'])   ?  $args['description'] : '';
$link          = !empty($args['link'])          ?  $args['link']  : '#';
?>

<article class="project-list__card">
    <?php if ( $image_url ) : ?>
        <div class="project-list__image">
            <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $image_alt ); ?>">
        </div>
    <?php endif; ?>

    <div class="project-list__content">
        <div class="project-list__head">
            <?php if ( $title ) : ?>
                <h4 class="project-list__name">
                    <?php echo esc_html( $title ); ?>
                </h4>
            <?php endif; ?>

            <a href="<?php echo esc_url( $link ); ?>" class="project-list__link">
                <?php echo esc_html__( 'Read', 'sms' ); ?>
                <img class="project-list__arrow" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/case-studies-arrow.svg' ); ?>" width="24" height="24" alt="" aria-hidden="true">
                <span class="visually-hidden"><?php echo esc_html( $title ); ?></span>
            </a>
        </div>

        <?php if ( $description ) : ?>
            <p class="project-list__desc">
                <?php echo esc_html( $description ); ?>
            </p>
        <?php endif; ?>
    </div>
</article>