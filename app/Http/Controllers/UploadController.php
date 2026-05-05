<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Instruction;
use Illuminate\Support\Facades\Auth;

class UploadController extends Controller
{

public function index()
{
return view('upload.index');
}

public function store(Request $request)
{

$file = $request->file('file');
$name = time().$file->getClientOriginalName();

$file->move(public_path('uploads'),$name);

Instruction::create([
'title'=>$request->title,
'description'=>$request->description,
'file'=>$name,
'user_id'=>Auth::id()
]);

return back();

}

}