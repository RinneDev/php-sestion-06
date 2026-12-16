<?php

namespace App\Http\Controllers;

use App\Models\Book;

class MyController extends Controller
{
    public function tenth()
    {

    $books = Book::all();

    return view('tenth', compact('books'));
    }
}
