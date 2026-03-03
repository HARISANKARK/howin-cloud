<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

if (!function_exists('authUserId')) {
    function authUserId()
    {
        $id = Auth::user()->id;
        return $id;
    } 
}

if (!function_exists('formatDate')) {
    function formatDate($date, $format = 'd-m-Y')
    {
        return Carbon::parse($date)->format($format);
    }
}
