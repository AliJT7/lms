<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class TestController extends Controller
{
    public function show(): Response
    {
        return response('Hello World');
    }
}