<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class NumberController extends Controller
{
    public function increment()
    {
        $currentNumber = Session::get('number', 0);
        $currentNumber++;
        Session::put('number', $currentNumber);

        return response()->json(['number' => $currentNumber]);
    }

    public function reset()
    {
        Session::forget('number');

        return response()->json(['message' => 'Number reset successfully.']);
    }

    public function currentNumber()
    {
        $currentNumber = Session::get('number', 0);

        return response()->json(['number' => $currentNumber]);
    }

    public function print()
    {
        $currentNumber = Session::get('number', 0);

        return view('print', compact('currentNumber'));
    }
}
