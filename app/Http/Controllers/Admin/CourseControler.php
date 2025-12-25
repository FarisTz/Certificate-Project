<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;



class CourseControler extends Controller
{
    //
    public function AllCourse()
    {

            $course = Course::latest()->get();   // Fetch departments from the database or any data source
        return view('admin.backend.course.all_course', compact('course'));
    }
    public function AddCourse()
    {
        return view('admin.backend.course.add_course'); // Return the view for adding a new department
    }
    public function StoreCourse(Request $request)
    {
         $request->validate([
            'course_name' => 'required|string|max:255',
        ]);

        $exist = Course::where('course_name',$request->course_name)->exists();
        if($exist){

             $notification = array(
            'message' => 'Course already exist',
            'alert-type' => 'error'
        );
        // Redirect back to the all departments page with a success message
        return redirect()->back()->with($notification);
        }else{


            Course::create([
            'course_name' => $request->course_name,
        ]);
        $notification = array(
            'message' => 'course added successfully',
            'alert-type' => 'success'
        );
        // Redirect back to the all departments page with a success message

        return redirect()->route('all.course')->with($notification);


        }






    }
     public function EditCourse($id)
    {
        $course = Course::findOrFail($id);
        return view('admin.backend.course.edit_course',compact('course')); // Return the view for adding a new department
    }
     public function UpdateCourse(Request $request,$id)
    {
        $request->validate([
            'course_name' => 'required|string|max:255',

        ]);
        $course = Course::findOrFail($id);
        $course->update([
            'course_name' => $request->course_name,
        ]);

         // Redirect back to the all departments page with a success message
        $notification = array(
            'message' => 'course updated successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('all.course')->with($notification);
    }
     public function DestroyCourse($id){
        $course = course::findOrFail($id);
        $course->delete();

        $notification = array(
            'message' => 'course deleted successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.course')->with($notification);
    }



}
