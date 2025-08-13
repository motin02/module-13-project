<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    public function registerPage(){
        return view('register');
    }
    public function loginPage(){
        return view("login");

    }
    public function register(Request $request){
       $request->validate([
        "name" =>"required|string|max:255",
        "email" =>"required|email|unique:users,email",
        "password" =>"required|min:6|confirmed"


       ]);
       user::create([
              "name" =>$request->name,
        "email" =>$request->email,
        "password" =>Hash::make($request->password),
       ]);
       return redirect("/login-page")->with("success","Registration Successful. Please Login");
    }


  public function login(Request $request)
  {
    $request->validate([
        "email" => "required|email",
        "password" => "required"
    ]);

    $user = User::where("email", $request->email)->first();

    // Fail if user not found OR password does not match
    if (!$user || !Hash::check($request->password, $user->password)) {
        return back()->withErrors([
            "email" => "Invalid credentials"
        ])->withInput();
    }// Success — redirect and set cookies
    return redirect("/dashboard")
        ->withCookie(cookie("user_id", $user->id, 60))
        ->withCookie(cookie("user_email", $user->email, 60));
  }

    public function logout(){
        return redirect("/login-page")
        ->withCookie(cookie()->forget("user_id"))
        ->withCookie(cookie()->forget("user_name"));

    }
}
