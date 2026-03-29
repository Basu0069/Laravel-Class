<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function store(Request $request){
        $name= $request->name;
        $email=$request->email;

        return "Name :" .$name."Email: ".$email;

    }
}


// steps 1 
// Create a controller thrugh command 
// create a view with form, name, email , button 
// create a route to return view and to execute post method 
// Create a function in controller which will help in working of post method. 




// Task 
// Create a form,product name and product price.
// on the click of button, details filled by user should be displayed
// on new route with POST





