<?php

use Zeyadrezk\ApiResponse\ApiResponse;

if (! function_exists('api')) {
    function api(): ApiResponse
    {
        return new ApiResponse;
    }
}
