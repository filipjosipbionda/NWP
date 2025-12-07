<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Application;

class ApplicationController extends Controller
{
    public function store($taskId)
    {
        Application::create([
            'task_id' => $taskId,
            'student_id' => auth()->id(),
        ]);

        return back()->with('status', 'Uspješno ste se prijavili na rad!');
    }

    public function teacherView()
    {
        $tasks = Task::where('user_id', auth()->id())
            ->with(['applications.student'])
            ->get();

        return view('applications.teacher', compact('tasks'));
    }

    public function accept($applicationId)
    {
        $application = Application::findOrFail($applicationId);

        $application->accepted = true;
        $application->save();

        return back()->with('status', 'Student je prihvaćen!');
    }
}
