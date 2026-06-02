<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        return response()->json(
            Event::with('category')->get()
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'category_id' => 'required|exists:categories,id'
        ]);

        $event = Event::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'category_id' => $request->category_id
        ]);

        return response()->json($event, 201);
    }

    public function show(string $id)
    {
        return response()->json(
            Event::with('category')->findOrFail($id)
        );
    }
}