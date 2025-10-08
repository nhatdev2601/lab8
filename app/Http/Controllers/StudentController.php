<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('courses')->get();
        return view('students.index', compact('students'));
    }
    
    // Bài tập 08: Lấy sinh viên kèm số lượng môn học
    public function withCourseCount()
    {
        $students = Student::withCount('courses')->get();
        return view('students.with-count', compact('students'));
    }
}
