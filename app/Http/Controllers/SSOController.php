<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\User;
use Auth;

class SSOController extends Controller
{
   public function login(Request $request)
{
    $token = $request->token;

    // Verify token via Ecommerce API
    $response = Http::get("http://127.0.0.1:8000/api/verify-sso-token/".$token);

    if (!$response->successful()) {
        return redirect('/login')->with('error','Invalid SSO token');
    }

    $userData = $response->json();

    $user = User::firstOrCreate(
        ['email'=>$userData['email']],
        ['name'=>$userData['name'],'password'=>bcrypt('password')]
    );

    Auth::login($user);

    // Redirect to dashboard automatically
    return redirect('/dashboard');
}
}
