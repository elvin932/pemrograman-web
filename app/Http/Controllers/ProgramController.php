<?php
namespace App\Http\Controllers;
use App\Models\Program;
use App\Http\Requests\ProgramRequest;
class ProgramController {
 public function index(){ return view('program.index',['programs'=>Program::all()]); }
 public function create(){ return view('program.form',['program'=>new Program]); }
 public function store(ProgramRequest $request){ Program::create($request->validated()); return redirect()->route('program.index')->with('success','Program berhasil ditambahkan.'); }
 public function show(Program $program){ return view('program.show',compact('program')); }
 public function edit(Program $program){ return view('program.form',compact('program')); }
 public function update(ProgramRequest $request,Program $program){ $program->update($request->validated()); return redirect()->route('program.index')->with('success','Program berhasil diperbarui.'); }
 public function destroy(Program $program){ $program->delete(); return redirect()->route('program.index')->with('success','Program berhasil dihapus.'); }
}
