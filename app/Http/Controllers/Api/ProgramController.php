<?php
namespace App\Http\Controllers\Api;
use App\Models\Program;
use App\Http\Requests\ProgramRequest;
class ProgramController {
 public function index(){ return response()->json(['data'=>Program::all()]); }
 public function store(ProgramRequest $request){ return response()->json(['data'=>Program::create($request->validated())],201); }
 public function show(Program $program){ return response()->json(['data'=>$program]); }
 public function update(ProgramRequest $request,Program $program){ $program->update($request->validated()); return response()->json(['data'=>$program]); }
 public function destroy(Program $program){ $program->delete(); return response()->json(['message'=>'Program berhasil dihapus.']); }
}
