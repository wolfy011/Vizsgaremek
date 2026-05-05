<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Instruction;

class DashboardController extends Controller
{
public function index()
{
$tasks = Task::latest()->take(4)->get();
$instructions = Instruction::latest()->take(4)->get();

return view('dashboard.index',compact('tasks','instructions'));
}
}