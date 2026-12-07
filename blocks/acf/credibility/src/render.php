<?php
/**
 * Block Template: Credibility
 *
 * @param array      $block The block settings and attributes.
 * @param string     $content The block inner HTML (empty).
 * @param bool       $is_preview True during backend preview render.
 * @param int|string $post_id The post ID the block is rendering content against.
 */

$hide_top_curve = get_field('hide_top_curve', $block['id']);
$hide_curve_class = !empty( $hide_top_curve ) ? 'hide-curve': '';

// Figure indexes (A.01, A.02 …) are on unless explicitly switched off.
// Blocks saved before these fields existed return null, which counts as "on".
$show_figure_index = get_field('show_figure_index', $block['id']);
$hide_index_class  = ( false === $show_figure_index || '0' === $show_figure_index ) ? 'credibility--no-index' : '';

$attrs = get_block_wrapper_attributes([
'class' => trim( 'credibility position-relative w-100 ' . $hide_curve_class . ' ' . $hide_index_class ),
]);

$allowed_blocks = ['core/heading', 'core/paragraph'];

$template = [
  ['core/heading', [
    'level' => 2,
    'className' => 'credibility__title ani-top ani-fade',
  ]],
  ['core/paragraph', [
    'className' => 'credibility__text ani-top ani-fade',
  ]],
];
?>

<section <?= $attrs; ?>>
  <div class="container">
    <div class="credibility__wrapper position-relative z-1 mx-auto">

      <InnerBlocks
        allowedBlocks="<?php echo esc_attr( wp_json_encode( $allowed_blocks ) ); ?>"
        template="<?php echo esc_attr( wp_json_encode( $template ) ); ?>"
      />

      <?php if ( have_rows('stats') ): ?>
        <div class="credibility__stats">
          <?php while ( have_rows('stats') ): the_row(); 
            $value = get_sub_field('value') ? get_sub_field('value') : '';
            $numeric_value = preg_replace('/[^0-9.]/', '', $value);
            $unit = preg_replace('/[0-9.\s]/', '', $value);
            $preffix = get_sub_field('preffix') ? get_sub_field('preffix') : '';
            $suffix = get_sub_field('suffix') ? get_sub_field('suffix') : '';
            $label  = get_sub_field('label')  ? get_sub_field('label')  : '';
            $show_index = get_sub_field('show_index');
            $stat_class = ( false === $show_index || '0' === $show_index ) ? ' credibility__stat--no-index' : '';
            ?>
            <div class="credibility__stat<?php echo esc_attr( $stat_class ); ?>">
              <div class="credibility__value">
                <?php if (!empty( $preffix )): ?>
                  <span class="credibility__prefix"><?php echo esc_html( $preffix ); ?></span>
                <?php endif; ?>
                  <span class="credibility__number" data-target="<?php echo esc_attr( $numeric_value ); ?>" data-unit="<?php echo esc_attr( $unit ); ?>"><?php echo esc_html($value); ?></span>
                <?php if ( $suffix ): ?>
                  <span class="credibility__suffix"><?php echo esc_html( $suffix ); ?></span>
                <?php endif; ?>
              </div>
              <p class="credibility__label mb-0"><?php echo esc_html( $label ); ?></p>
            </div>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php if ( have_rows('logos') ): ?>
      <div class="credibility__logos">
        <?php while ( have_rows('logos') ): the_row(); 
          $image = get_sub_field('image');
          $alt   = get_sub_field('alt') ?: $image['alt'];
          ?>
          <?php if ( $image ): ?>
            <div class="credibility__logo ani-top ani-fade"><img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $alt ); ?>"></div>
          <?php endif; ?>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
