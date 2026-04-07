<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index() {
        return view('index', ['tasks' => Task::all()]);
    }

    public function store(Request $request) {
        Task::create(['title' => $request->title]);
        return redirect('/');
    }

    public function toggle($id) {
        $task = Task::find($id);
        $task->completed = !$task->completed;
        $task->save();
        return redirect('/');
    }

    public function delete($id) {
        Task::find($id)->delete();
        return redirect('/');
    }
}