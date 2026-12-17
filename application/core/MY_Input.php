<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Input extends CI_Input {

    public function post($index = NULL, $xss_clean = NULL) {
        // Get the original POST data
        $post_data = parent::post($index, $xss_clean);

        // If post is an array
        if (is_array($post_data)) {
            foreach ($post_data as $key => $value) {
                if (is_string($value)) {
                    $post_data[$key] = trim($value);
                }
            }
        } elseif (is_string($post_data)) {
            // Trim the specific input parameter
            $post_data = trim($post_data);
        }

        return $post_data;
    }

}
