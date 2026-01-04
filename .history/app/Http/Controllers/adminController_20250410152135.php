<?php

namespace App\Http\Controllers;

use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class adminController extends Controller
{
    function index()
    {
        echo "hallo bos";
        echo "<h1>" . FacadesAuth::user()->name . "</h1>";
    }
}
