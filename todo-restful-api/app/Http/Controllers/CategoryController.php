<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            "status_code" => 200,
            "data" => Category::all()
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => ["required", "min:2", "max:255"]
        ]);

        $category = new Category;
        $category->name = $request->name;
        $category->save();

        return response()->json([
            "status_code" => 201,
            "message" => "Data successfully created",
            "data" => Category::where("name", $category->name)->first()
        ], 201);
    }
}
