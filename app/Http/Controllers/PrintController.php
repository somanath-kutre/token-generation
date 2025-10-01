<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PrintController extends Controller
{
    public function showdata()
    {
        $data=[ 
            'printUrl'=>'result'
    ];
        return view('print-view'); // This view contains the content to be printed
    }
    public function printdata()
    {
      
        return view('main-view'); // This view contains the content to be printed
    }
   

    public function print()
    {
      
        return view('welcome'); // This view contains the content to be printed
    }
    public function show()
    {
      
        return view('token'); // This view contains the content to be printed
    }
}
