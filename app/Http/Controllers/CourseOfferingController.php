<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseOffering;
use App\Models\Lecturer;
use Illuminate\Http\Request;

class CourseOfferingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courseOfferings = CourseOffering::with(['course', 'lecturer'])->paginate(10);
        return view('course_offerings.index', compact('courseOfferings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::all();
        $lecturers = Lecturer::all();
        return view('course_offerings.create', compact('courses', 'lecturers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'semester' => 'required|string|max:255',
            'class_code' => 'required|string|max:255',
            'lecturer_id' => 'nullable|exists:lecturers,id',
        ]);

        CourseOffering::create($request->all());

        return redirect()->route('course_offerings.index')->with('success', 'Course Offering created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $courseOffering = CourseOffering::with(['course', 'lecturer'])->findOrFail($id);
        return view('course_offerings.show', compact('courseOffering'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $courseOffering = CourseOffering::findOrFail($id);
        $courses = Course::all();
        $lecturers = Lecturer::all();
        return view('course_offerings.edit', compact('courseOffering', 'courses', 'lecturers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'semester' => 'required|string|max:255',
            'class_code' => 'required|string|max:255',
            'lecturer_id' => 'nullable|exists:lecturers,id',
        ]);

        $courseOffering = CourseOffering::findOrFail($id);
        $courseOffering->update($request->all());

        return redirect()->route('course_offerings.index')->with('success', 'Course Offering updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $courseOffering = CourseOffering::findOrFail($id);
        $courseOffering->delete();

        return redirect()->route('course_offerings.index')->with('success', 'Course Offering deleted successfully.');
    }
}
