<?php

if (!function_exists('vtbid_user')) {
    function vtbid_user()
    {
        return session('vtbid_user');
    }
}

if (!function_exists('vtbid_access_token')) {
    function vtbid_access_token()
    {
        return session('vtbid_access_token');
    }
}

if (!function_exists('vtbid_authenticated')) {
    function vtbid_authenticated(): bool
    {
        return session()->has('vtbid_access_token');
    }
}
