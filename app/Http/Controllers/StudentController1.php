<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController1 extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'username' => 'required|min:3',
            'name' => 'required',
            'password' => 'required|min:6',
            'email' => 'required|email'
        ]);

        return "Form submitted successfully";
    }
}