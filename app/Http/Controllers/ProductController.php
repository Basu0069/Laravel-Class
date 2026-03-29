<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function showForm()
    {
        return view('product_form');
    }

    public function handleForm(Request $request)
    {
        $name = $request->input('name');
        $price = $request->input('price');

        return view('product_result', compact('name', 'price'));
    }
}
