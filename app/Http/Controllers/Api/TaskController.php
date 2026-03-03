<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::all();

        return response()->json([
            'status' => true,
            'message' => 'Tasks Fetched Successfully',
            'data' => $tasks
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::find($id);

        return response()->json([
            'status' => true,
            'message' => 'Task Fetched Successfully',
            'data' => $task
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $task = Task::find($id);

        return response()->json([
            'status' => true,
            'message' => 'Task Fetched Successfully',
            'data' => $task
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::find($id)->forceDelete();

        if($task){
            return response()->json([
                'status' => true,
                'message' => 'Task Deeted Successfully',
                'data' => $task
            ], 201);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'Task Not Found',
                'data' => ''
            ], 404);
        }
    }
}
