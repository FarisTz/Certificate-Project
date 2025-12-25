<?php

namespace App\Http\Controllers\Admin;

use App\Models\Course;
use App\Models\College;
use App\Models\Student;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StudentControler extends Controller
{
    //
     public function AllStudent()
    {
        // Fetch all students or a specific student by ID
        $students = Student::latest()->get();
        return view('admin.backend.student.all_student', compact('students'));
    }

    public function CreateStudent()
    {
        // Fetch departments for the dropdown
        $departments = Department::all();
        //Fetch college for the drop down
        $colleges = College::all();
        //fetch courses for the drop down
        $courses = Course::all();
        return view('admin.backend.student.add_student', compact('departments', 'colleges', 'courses'));
    }
    public function StoreStudent(Request $request)
    {
        // Validate and store the student data
        $data=$request->validate([
            'student_name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:255',
            'college_id' => 'required|string|max:255',
            'course_id' => 'required|string|max:255',
            'level' => 'required|string|max:255',
            'department_id' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        Student::create($data);
        $notification = array(
            'message' => ' Student added successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('all.student')->with( $notification);

    }

    public function EditStudent($id)
    {
        $student = Student::findOrFail($id);
        return view('admin.backend.student.edit_student', compact('student'));
    }
    public function UpdateStudent(Request $request, $id)
    {
        // Validate and update the student data
        $data = $request->validate([
            'student_name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:255',
            'college' => 'required|string|max:255',
            'course_name' => 'required|string|max:255',
            'level' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'gender' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);
        Student::where('id', $id)->update($data);

         $notification = array(
            'message' => ' Student updated successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('all.student')->with( $notification );
    }
    public function DestroyStudent($id)
    {
        // Delete the student
        $student = Student::findOrFail($id);
        $student->delete();
        return redirect()->route('all.student')->with('success', 'Student deleted successfully');
    }
}
