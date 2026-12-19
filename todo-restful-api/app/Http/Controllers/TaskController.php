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
    public function index(Request $request)
    {
        $status = $request->query("status");
        $category_id = $request->query("category_id");
        $task = Task::query()
            ->when($status, fn ($q) => $q->where("status", $status))
            ->when($category_id, fn ($q) => $q->where("category_id", $category_id))
            ->get();

        return response()->json([
            "status_code" => 200,
            "data" => $task
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "title" => ["required", "string", "min:1", "max:255"],
            "description" => ["nullable", "string"],
            "status" => ["required", Rule::in(["to-do", "in-progress", "done"])],
            "category_id" => ["required", "integer"]
        ]);

        $task = new Task;
        $task->title = $request->title;
        $task->description = $request->description;
        $task->status = $request->status;
        $task->category_id = $request->category_id;
        $task->save();

        return response()->json([
            "status_code" => 201,
            "data" => $task
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::find($id);

        if ($task) {
            return response()->json([
                "status_code" => 200,
                "data" => $task
            ], 200);
        } else {
            return response()->json([
                "status_code" => 404,
                "message" => "Data not found"
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $task = Task::find($id);

        if ($task) {
            $validated = $request->validate([
                "title" => ["sometimes", "required", "string", "min:1", "max:255"],
                "description" => ["sometimes", "nullable", "string"],
                "status" => ["sometimes", "required", Rule::in(["to-do", "in-progress", "done"])],
                "category_id" => ["sometimes", "required", "integer",]
            ]);

            $task->title = $request->title;
            $task->description = $request->description;
            $task->status = $request->status;
            $task->category_id = $request->category_id;
            $task->save();

            return response()->json([
                "status_code" => 200,
                "data" => $task
            ], 200);
        } else {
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
        $task = Task::find($id);

        if ($task) {
            $task->delete();
            return response()->json([
                "status_code" => 200,
                "message" => "Data successfully deleted"
            ], 200);
        } else {
            return response()->json([
                "status_code" => 404,
                "message" => "Data not found"
            ], 404);
        }
    }
}
