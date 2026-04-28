<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(Request $request)
    {
        $query = User::query();

        // Apply search filter
        if ($request->has('search') && !empty($request->search)) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // Apply department filter
        if ($request->has('department') && !empty($request->department)) {
            $query->where('department', $request->department);
        }

        // Apply role filter
        if ($request->has('role') && !empty($request->role)) {
            $query->where('role', $request->role);
        }

        $users = $query->get();

        if ($request->ajax()) {
            return response()->json(['users' => $users]);
        }

        // Get unique departments and roles for filters
        $departments = User::select('department')->distinct()->pluck('department');
        $department = DB::table('departments')->pluck('department_name'); // Assuming your department table has a 'name' column
        $roles = User::select('role')->distinct()->pluck('role');

        foreach ($users as $user) {
            if (str_contains($user->role, 'student')) { // ✅ Check if 'student' exists in the role string
                $user->grades = DB::table('grade_logs')
                    ->select('course_no', 'descriptive_title', 'units', 'academic_period', 'academic_year', 'prelim', 'midterm', 'semi_finals', 'final', 'remarks', 'created_at')
                    ->where('studentID', $user->studentID)
                    ->get();
            }
        }

        return view('admin.users', compact('users', 'departments', 'roles', 'department'));
    }

public function editUser(Request $request)
{
    $request->validate([
        'user_id' => 'required',
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'gender' => 'required',
        'department' => 'required|string',
        'roles' => 'required|string', // Comma-separated string
    ]);

    try {
        $user = User::where('studentID', $request->user_id)->firstOrFail(); // Better to use ID than email
        $oldName = $user->name;

        $user->studentID = $request->user_id;
        $user->name = $request->name;
        $user->gender = $request->gender;
        $user->email = $request->email;
        $user->department = $request->department;

        // ================= ADDED =================
        // Normalize roles (lowercase + trim)
        $rolesArray = array_map('strtolower', array_map('trim', explode(',', $request->roles)));
        // =========================================

        // Existing logic (kept)
        $user->role = implode(',', $rolesArray);

        // ================= ADDED =================
        // Optional password update
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        // =========================================

        $user->save();

        // Update instructor name in other tables if needed
        if (in_array('instructor', $rolesArray)) {
            $tables = [
                'archived_final_grades',
                'archived_quizzesandscores',
                'classes',
                'final_grade',
                'grade_logs'
            ];

            foreach ($tables as $table) {
                DB::table($table)
                    ->where('instructor', $oldName)
                    ->update(['instructor' => $request->name]);
            }
        }

        return redirect(route("user.show"))->with("success", "User Updated Successfully");

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to update user. ' . $e->getMessage());
    }
}

public function updateSecurity(Request $request)
{
    $request->validate([
        'password' => 'required|min:8',
    ]);

    try {
        $user = User::findOrFail(Auth::id());

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->back()->with('success', 'Password updated successfully');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to update password');
    }
}

    public function destroy(Request $request)
    {
        $userId = $request->input('user_id');  // Get the user ID from the form

        // Find and delete the user
        $user = User::where('studentID', $userId);
        $user->delete();

        // Redirect back with a success message (or do whatever logic you want)
        return redirect()->route('user.show')->with('success', 'User deleted successfully!');
    }

    public function searchInstructor(Request $request)
{
    $query = $request->get('query', '');

    $instructors = User::where('role', 'like', '%instructor%')
                        ->where('name', 'LIKE', "%{$query}%")
                        ->limit(5)
                        ->get();

    return response()->json($instructors);
}
 public function getStudents()
{
    $students = User::where('role', 'student')
                    ->select('id', 'name', 'studentID', 'email', 'gender', 'department', 'role')
                    ->get();

    return response()->json($students);
}

}