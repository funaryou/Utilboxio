<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

class DashbordController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        dd($user);
        return response()->json([
            'message' => 'Hello World',
            'user' => $user
        ]);
    }
    //
}
