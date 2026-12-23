<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class MyController extends Controller
{
    public function tenth()
    {

    $books = Book::all();

    return view('High-school-2.tenth', compact('books'));
    }

    public function store (Request $request)
    {
        $request->validate([
            'fullname'=>'required | min:3 |alpha: | max:20',
            'grade' => 'required',
            'lesson' => 'required',
            'chapter' => 'required',

        ]);

        //

    }
}
