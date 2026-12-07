<?php
/**
 * Overview Block ACF fields.
 *
 * @package Sms
 */

use Extended\ACF\Location;
use Extended\ACF\Fields\TrueFalse;

$block_name = 'overview';

return register_extended_field_group(
    [
        'title'    => 'Overview Block',
        'key'      => 'group_' . $block_name,
        'fields'   => [
            TrueFalse::make('Fit Image to Content', 'fit_image')
                ->helperText('If enabled, the image will not stretch to fill the area.')
        ],
        'location' => [
            Location::where('block', 'sms/overview'),
        ],
    ]
);
