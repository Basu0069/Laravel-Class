<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    // show form 
    public function  form(){
        return view('test');
    }

    // handle the form 
    public function submit(Request $request){
        // validation 

        $request->validate([
            'name' => ['required', new CheckName]
        ]);
    }



}
