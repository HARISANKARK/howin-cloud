<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $from = $request->from ?? date('Y-m-d');
        $to = $request->to ?? date('Y-m-d');

        $filters = $request->only(['from','to','status']);

        $tasks = Task::filter($filters)->get();

        return view('tasks.index',compact('tasks','from','to'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try
        {
            $request->validate([
                'title' => 'required|string',
                'status' => 'required',
                'due_date' => 'required|date',
                'description' => 'nullable|string'
            ]);

            $task = new Task;
            $task->title = $request->title;
            $task->status = $request->status;
            $task->due_date = $request->due_date;
            $task->description = $request->description;
            $task->created_by = authUserId();
            $task->save();

            return redirect()->back()->with('success','Task Added Successfully');
        }
        catch (\Exception $e)
        {
            // Handle the exception
            Log::error('An error occurred In TaskController: ' . $e->getMessage());
            // Validation failed
            return redirect()->back()->withInput()->with('danger','Something Went Wrong');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        session(['second_last_page' => url()->previous()]);

        $task = Task::find($id);

        return view('tasks.edit',compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try
        {
            $request->validate([
                'title' => 'required|string',
                'status' => 'required',
                'due_date' => 'required|date',
                'description' => 'nullable|string'
            ]);

            $task = Task::find($id);
            $task->title = $request->title;
            $task->status = $request->status;
            $task->due_date = $request->due_date;
            $task->description = $request->description;
            $task->save();

            return redirect(session('second_last_page'))->with('success','Task Updated Successfully');
        }
        catch (\Exception $e)
        {
            // Handle the exception
            Log::error('An error occurred In TaskController: ' . $e->getMessage());
            // Validation failed
            return redirect()->back()->withInput()->with('danger','Something Went Wrong');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::find($id);
        $task->delete();

        return redirect()->back()->with('success','Task Deleted Successfully');
    }
}
