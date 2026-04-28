<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentsImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{


    public function store(Request $request)
    {
        $request->validate([
            'fname'        => 'required|string|max:255',
            'mname'        => 'nullable|string|max:255',
            'lname'        => 'required|string|max:255',
            'studentID'    => 'required|string|max:50|unique:student_tbl,studentID',
            'department'   => 'required|string',
            'email'   => 'required|email',
            'abbreviation' => 'required|string',
            'gender'       => 'required|string',
            'nationality'  => 'required|string|max:100',
            'batch_year'   => 'required|string|max:50',
            'major'   => 'nullable|string|max:100',
        ]);

        Student::create([
            'fname'        => $request->fname,
            'mname'        => $request->mname,
            'lname'        => $request->lname,
            'studentID'    => $request->studentID,
            'department'   => $request->department,
            'email'   => $request->email,
            'abbreviation' => $request->abbreviation,
            'gender'       => $request->gender,
            'nationality'  => $request->nationality,
            'batch_year'   => $request->batch_year,
            'major'   => $request->major,
        ]);

        return redirect()->back()->with('success', 'Student successfully added!');
    }

    public function import(Request $request)
{
    $request->validate([
        'studentFile' => 'required|file|mimes:csv,xlsx'
    ]);

    try {
        Excel::import(new StudentsImport, $request->file('studentFile'));

        return redirect()->back()->with('success', 'Multiple students uploaded successfully!');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Upload failed: ' . $e->getMessage());
    }
}

   public function settings()
    {
        $user = Auth::user();

        // CONNECT logged-in studentID to student_tbl
        $student = Student::where('studentID', $user->studentID)->first();

        return view('student.setting', compact('student'));
    }


public function index()
{
    $students = Student::orderBy('studentID', 'asc')->get();
    return view('admin.students', compact('students'));
}

public function adminStudents()
{
    $students = Student::orderBy('studentID', 'asc')->get();
    return view('admin.students', compact('students'));
}
}
