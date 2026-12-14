<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    public function create(){
       return view('auth.login');
    }
   public function store(LoginRequest $request)
   {
      $credintiles = $request->safe()->only(['email', 'password']);
      $remember    = $request->boolean('remember');
      $attemped    = Auth::attempt($credintiles, $remember);
      if($attemped){
         $request->session()->regenerate();
         return redirect()->intended(route('dashboard'));
      }else{
      return back()->withErrors([
         'email' => 'The provided credentials do not match our records.',
      ])->onlyInput('email');
      }
   }
}
