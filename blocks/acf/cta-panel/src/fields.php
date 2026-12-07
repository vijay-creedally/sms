<?php
use Extended\ACF\Location;

$block_name = "cta-panel";

return register_extended_field_group([
	'title' => __('CTA Panel', 'sms'),
	'key' => $block_name,
	'fields' => [],
	'location' => [
		Location::where('block', 'sms/cta-panel'),
	]
]);
