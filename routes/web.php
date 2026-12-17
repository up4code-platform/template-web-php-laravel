<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $clicks = $request->integer('clicks');
    $next = $clicks + 1;

    return <<<HTML
        <!doctype html>
        <body style="margin: 0; height: 100vh; display: grid; place-items: center">
        <a href="?clicks=$next" style="font-size: 32px; color: inherit; text-decoration: none">You clicked $clicks times</a>
        HTML;
});
