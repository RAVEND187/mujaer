<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $studyPrograms = StudyProgram::with('department')->paginate(10);
        return view('study_programs.index', compact('studyPrograms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        return view('study_programs.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:study_programs',
            'description' => 'nullable|string',
            'degree_level' => 'nullable|string|max:255',
        ]);

        StudyProgram::create($request->all());

        return redirect()->route('study_programs.index')->with('success', 'Study Program created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $studyProgram = StudyProgram::with('department')->findOrFail($id);
        return view('study_programs.show', compact('studyProgram'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $studyProgram = StudyProgram::findOrFail($id);
        $departments = Department::all();
        return view('study_programs.edit', compact('studyProgram', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:study_programs,code,' . $id,
            'description' => 'nullable|string',
            'degree_level' => 'nullable|string|max:255',
        ]);

        $studyProgram = StudyProgram::findOrFail($id);
        $studyProgram->update($request->all());

        return redirect()->route('study_programs.index')->with('success', 'Study Program updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $studyProgram = StudyProgram::findOrFail($id);
        $studyProgram->delete();

        return redirect()->route('study_programs.index')->with('success', 'Study Program deleted successfully.');
    }
}
