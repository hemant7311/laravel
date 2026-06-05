<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    function login(){
        $data=['vivek', 22, 'jaipur'];
        return view('admin.login', ['data' => $data]);
    }
}
