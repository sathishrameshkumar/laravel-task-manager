<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('IsDelete', 0)->orderBy('id', 'DESC')->paginate(10);

        return view('task', compact('tasks'));
    }

    public function store(Request $request) {
        $title       = $request->input('title');
        $description = $request->input('description');
        $due_date    = $request->input('due_date');
        $status      = $request->input('status');
        $priority    = $request->input('priority');
        $category    = $request->input('category');
        // dd($title, $description, $due_date, $status, $priority, $category);

    Task::create([
        'title'       => $title,
        'description' => $description,
        'due_date'    => $due_date,
        'status'      => $status,
        'priority'    => $priority,
        'category'    => $category,
        'IsDelete'    => 0,
    ]);

        return redirect()->back()->with('success', 'Task created successfully.');
    }

    public function edit($id)
        {
            $task = Task::find($id);

            if (!$task) {
                return response()->json([
                    'status' => false,
                    'message' => 'Task not found'
                ]);
            }

            return response()->json($task);
        }

        public function update(Request $request, $id)
{
    $title       = $request->input('title');
    $description = $request->input('description');
    $due_date    = $request->input('due_date');
    $status      = $request->input('status');
    $priority    = $request->input('priority');
    $category    = $request->input('category');

    $task = Task::find($id);

   $Updatedata = Task::where('id', $id)->update([
        'title'       => $title,
        'description' => $description,
        'due_date'    => $due_date,
        'status'      => $status,
        'priority'    => $priority,
        'category'    => $category,
    ]);

    return redirect()->back()->with('success', 'Task updated successfully.');
}

public function destroy($id)
{
    Task::where('id', $id)->update([
        'IsDelete' => 1
    ]);

    return redirect()->back()->with('success', 'Task deleted successfully.');
}
}
