<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserControllers extends Controller
{
    public function create(){
        return view('student');

    }



    public function store(Request $request){
        // validation 
        $request->validate([
            'name' => ' required|max:50',
            'email' => 'required|email', 
            'age' => 'required|numeric| min: 18'
        ]);
        return "User Added Successfully";
    }

    public function edit($id){
        $student = [
            'id' => $id,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'age' => 20
        ];
        return view('edit-student', compact('student'));
    }
    public function update(Request $request, $id){
        $request-> validate([
            'name' => ' required|max:50',
            'email' => 'required|email',
            'age' => 'required|numeric| min: 18'
        ]);
        return "User Updated Successfully";
    }
}
