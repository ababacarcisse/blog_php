<?php

if (!function_exists('base_path')) {
    function base_path($path = '') {
        return __DIR__ . '/../' . ltrim($path, '/');
    }
}

if (!function_exists('public_path')) {
    function public_path($path = '') {
        return __DIR__ . '/../public/' . ltrim($path, '/');
    }
}

if (!function_exists('view_path')) {
    function view_path($path = '') {
        return __DIR__ . '/../views/' . ltrim($path, '/');
    }
}