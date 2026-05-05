<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Instruction;

class InstructionController extends Controller
{

public function index()
{
$instructions = Instruction::all();
return view('instructions.index',compact('instructions'));
}

public function show($id)
{
$instruction = Instruction::findOrFail($id);
return view('instructions.show',compact('instruction'));
}

}