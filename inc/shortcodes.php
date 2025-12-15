<?php

/**
 * [get_year]
 *
 * @return string
 */
function get_year()
{
	return date('Y');
}

add_shortcode('get_year', 'get_year');


/**
 * [certification_status status="certified"]
 *
 * @return string
 */
function certification_status(array $atts): string
{
	$atts = shortcode_atts(
		[
			'status' => '',
		],
		$atts,
		'certification_status'
	);

	$status = trim((string)$atts['status']);

	if ($status === 'certified') {
		return '<div class="certified"><img src="' . dirname(
				get_bloginfo('stylesheet_url')
			) . '/assets/images/rmtc.png" alt="Certified"></div>';
	}
	$statusText = ucfirst(str_replace('_', ' ', $status));

	return '<div class="certified certified_' . esc_attr($status) . '">' . $statusText . '</span>';
}

add_shortcode('certification_status', 'certification_status');

/**
 * [acf_date date="date"]
 *
 * @return string
 */
function acf_date(array $atts): string
{
	$atts = shortcode_atts(
		[
			'date' => '',
		],
		$atts,
		'acf_date'
	);

	if ( ! empty(trim($atts['date']))) {
		$date = DateTime::createFromFormat('Ymd', trim((string)$atts['date']));

		if ($date) {
			return $date->format('j F Y ');
		}
	}

	return '';
}

add_shortcode('acf_date', 'acf_date');
