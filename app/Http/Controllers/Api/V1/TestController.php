<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;

class TestController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'API V1 working',
        ]);
    }
    public function test()
    {
        return "hi";
    }
}
