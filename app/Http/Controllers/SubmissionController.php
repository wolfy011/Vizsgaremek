<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{

public function store(Request $request,$task)
{

Submission::create([
'user_id'=>Auth::id(),
'task_id'=>$task,
'answer'=>$request->answer
]);

return back();

}

}