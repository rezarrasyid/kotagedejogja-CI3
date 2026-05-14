<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('is_active')) {
  /**
   * Menambahkan class active jika URI cocok
   * @param string $segment - URI segment yang ingin dicocokkan
   * @return string
   */
  function is_active($segment) {
    $CI =& get_instance();
    $uri = $CI->uri->uri_string(); // ambil uri sekarang, misalnya: 'tour/sample-slug'

    return ($uri === $segment || strpos($uri, $segment.'/') === 0) ? 'active' : '';
  }
}
