<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'title_en' => 'required',
            'description' => 'required',
            'study_type' => 'required|in:stručni,preddiplomski,diplomski'
        ]);

        Task::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'title_en' => $request->title_en,
            'description' => $request->description,
            'study_type' => $request->study_type,
        ]);

        return redirect()->back()->with('status', 'Rad uspješno dodan!');
    }

    public function index()
    {
        $tasks = Task::with('user')->get();

        return view('tasks.index', compact('tasks'));
    }

}
