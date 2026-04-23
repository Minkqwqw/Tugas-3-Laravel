<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        // Mengambil semua data author
        $authors = Author::all();

        return response()->json([
            'success' => true,
            'message' => 'Daftar Data Author',
            'data'    => $authors
        ], 200);
    }
}