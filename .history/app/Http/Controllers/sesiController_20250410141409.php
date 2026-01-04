<?php

namespace App\Http\Controllers;

use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class sesiController extends Controller
{
    function index()
    {
        return view('auth.login');
    }

    function login(Request $request){

        $request->validate([
            'email'=> 'required',
            'password'=> 'required'

        ],[
            'email.required'=> 'Email wajib diisi',
            'password.required'=> 'Password wajib diisi',
        ]);

        $infologin=[
            'email'=> $request-> email,
            'passwrd'=> $request-> password,
        ];

        if (Auth::attempt(['email' => $email, 'password' => $password])($infologin)){
            echo"sukses";
            exit();
        } else {
            return redirect('')->withErrors('username dan password salah')->withInput();
        }
    }
}
