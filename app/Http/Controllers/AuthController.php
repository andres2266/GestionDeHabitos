<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{


     public function showRegister(){

        return view('auth.register');

    }

    public function register(RegisterRequest $request){
        $data = $request->validated();

        $user = User::create([

            'name' => $data['name'],

            'email' => $data['email'],

            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);

        return redirect()->route('home');
    }

    public function showLogin(){
        return view('auth.login');
    }

    public function login(LoginRequest $request){
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {

            return back()->withErrors([

                'email' => 'Las credenciales no son correctas.'

            ])->withInput();
        }

        return redirect()->route('home');
    }
}
