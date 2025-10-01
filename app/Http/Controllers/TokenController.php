<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TokenController extends Controller
{
    public function generateToken(Request $request)
    {
        // Start the session if it's not already started
        if (!session()->has('token_value')) {
            session(['token_value' => 10]);
        }

        // Increment the token value
        $newTokenValue = session('token_value') + 1;

        // Update the session with the new token value
        session(['token_value' => $newTokenValue]);

        // Return the new token value as JSON
        return response()->json(['token' => $newTokenValue]);
        
    }
}
