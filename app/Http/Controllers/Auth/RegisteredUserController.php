<?php


namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle registration using Supabase Auth
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        ]);

        // Call Supabase signup API
        $response = Http::withHeaders([
            'apikey' => env('SUPABASE_ANON_KEY'),
            'Content-Type' => 'application/json',
        ])->post(
            env('SUPABASE_URL') . '/auth/v1/signup',
            [
                'email' => $request->email,
                'password' => $request->password,
            ]
        );

        // If Supabase returns error
        if ($response->failed()) {
            return back()->withErrors([
                'email' => 'Registration failed. Email may already exist.',
            ]);
        }

        // SUCCESS → Supabase sends verification email
        return redirect()->route('login')
            ->with('status', 'Check your email to verify your account.');
    }
}