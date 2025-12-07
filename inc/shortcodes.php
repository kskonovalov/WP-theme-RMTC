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
add_shortcode('get_year','get_year');

