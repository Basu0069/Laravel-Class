<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    // Store data
    public function store(Request $request)
    {
        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'price' => $request->price
        ]);

        return redirect('/');
    }

    // Update data
    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'price' => $request->price
        ]);

        return redirect('/');
    }

    // Delete data
    public function destroy($id)
    {
        Book::find($id)->delete();

        return redirect('/');
    }
}