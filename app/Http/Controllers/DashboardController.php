<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Department;
use App\Models\Course;
use App\Models\Lecturer;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Student statistics by semester
        $studentStatsBySemester = Student::selectRaw('current_semester, COUNT(*) as count')
            ->groupBy('current_semester')
            ->orderBy('current_semester')
            ->get()
            ->pluck('count', 'current_semester');

        // Fill missing semesters with 0
        $semesterStats = [];
        for ($i = 1; $i <= 8; $i++) {
            $semesterStats[$i] = $studentStatsBySemester->get($i, 0);
        }

        // Other statistics
        $totalStudents = Student::count();
        $totalDepartments = Department::count();
        $totalCourses = Course::count();
        $totalLecturers = Lecturer::count();
        $totalStudyPrograms = StudyProgram::count();

        return view('dashboard', compact(
            'semesterStats',
            'totalStudents',
            'totalDepartments',
            'totalCourses',
            'totalLecturers',
            'totalStudyPrograms'
        ));
    }
}
