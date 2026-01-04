<?php

namespace App\Http\Controllers;

use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class adminController extends Controller
{
    function index()
    {
        echo "hallo bos";
        echo "<h1>" . Auth::user()r()->name . "</h1>";
    }
}
