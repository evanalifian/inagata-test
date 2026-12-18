<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Error;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Task::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "title" => ["required", "min:1", "max:255"],
            "description" => ["nullable"],
            "status" => ["required", Rule::in(["to-do", "in-progress", "done"])],
            "category_id" => ["required"]
        ]);

        $task = new Task;
        $task->title = $request->title;
        $task->description = $request->description;
        $task->status = $request->status;
        $task->category_id = $request->category_id;
        $task->save();

        return response()->json([
            "status_code" => 201,
            "data" => Task::where("title", $task->title)->first()
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::find($id);
        if ($task) {
            return $task;
        } else {
            return response()->json([
                "status_code" => 404,
                "message" => "Data not found"
            ], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $task = Task::find($id);

            $request->validate([
                "title" => ["required", "min:1", "max:255"],
                "description" => ["nullable"],
                "status" => ["required", Rule::in(["to-do", "progress", "done"])],
                "category_id" => ["required"]
            ]);

            $task->title = $request->title;
            $task->description = $request->description;
            $task->status = $request->status;
            $task->category_id = $request->category_id;

            $task->save();

            return response()->json([
                "status_code" => 200,
                "data" => Task::where("title", $task->title)->first()
            ], 201);
        } catch (Error $e) {
            return response()->json([
                "status_code" => 404,
                "message" => "Data not found"
            ], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $flight = Task::find($id);
            $flight->delete();
            return response()->json([
                "status_code" => 200,
                "message" => "Data soccessfully deleted"
            ], 200);
        } catch (Error $e) {
            return response()->json([
                "status_code" => 404,
                "message" => "Data not found"
            ], 404);
        }
    }
}
