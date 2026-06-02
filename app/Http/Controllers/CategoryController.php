<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(Category::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        $category = Category::create([
            'nombre' => $request->nombre
        ]);

        return response()->json($category, 201);
    }

    public function show(string $id)
    {
        return response()->json(
            Category::findOrFail($id)
        );
    }
}