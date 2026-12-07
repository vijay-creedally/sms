<?php
/**
 * Block Template: Benefits
 *
 * @param array $block The block settings and attributes.
 */

$attrs = get_block_wrapper_attributes([
    'class' => 'benefits position-relative',
]);

$allowed_blocks = ['core/paragraph', 'core/heading', 'core/list', 'core/buttons'];

$template = [
  ['core/paragraph', [
    'className' => 'benefits__label ani-top ani-fade',
  ]],
  ['core/heading', [
    'level'     => 2,
    'className' => 'benefits__heading ani-top ani-fade',
  ]],
  ['core/group', [
    'className' => 'benefits__card position-relative ani-top ani-fade',
  ], [
    ['core/list', [
      'className' => 'benefits__list ani-top ani-fade',
    ], [
      ['core/list-item', [
        'placeholder' => 'Benefit 1',
        'className'   => 'benefits__item position-relative ani-top ani-fade',
      ]],
    ]],
  ]],
  ['core/buttons', [
    'className' => 'benefits__buttons ani-top ani-fade',
  ], [
    ['core/button', [
      'className' => 'introduction__button position-relative text-uppercase',
    ]],
  ]],
];
?>

<section <?= $attrs; ?>>
  <div class="container">
    <InnerBlocks
      allowedBlocks="<?php echo esc_attr( wp_json_encode($allowed_blocks) ); ?>"
      template="<?php echo esc_attr( wp_json_encode($template) ); ?>"
    />
  </div>
</section>
