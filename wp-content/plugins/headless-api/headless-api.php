<?php
/**
 * Plugin Name: Headless API
 */

add_action('rest_api_init', function () {
    register_rest_route('custom/v1', '/hello', [
        'methods'  => 'GET',
        'callback' => function () {
            return [
                'message' => 'Hello from WordPress Backend'
            ];
        }
    ]);
});
