<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class MyController extends Controller
{
    public function tenth()
    {

        $books = Book::where('grade', '10')->get();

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

    public function eleventh()
    {
        $books = Book::where('grade', '11')->get();

        return view('High-school-2.eleventh', compact('books'));
    }

    public function show(Book $book)
    {

        return view('books.show', compact('book'));


    }

}
