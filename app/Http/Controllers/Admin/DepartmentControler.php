<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentControler extends Controller
{
    public function AllDepartment()
    {

            $departments = Department::latest()->get();   // Fetch departments from the database or any data source
        return view('admin.backend.department.all_department', compact('departments'));
    }
    public function AddDepartment()
    {
        return view('admin.backend.department.add_department'); // Return the view for adding a new department
    }

    public function StoreDepartment(Request $request)
    {
        $request->validate([
            'department_name' => 'required|string|max:255',
        ]);

        $exist = Department::where('department_name',$request->department_name)->exists();
        if($exist){

             $notification = array(
            'message' => 'Department already exist',
            'alert-type' => 'error'
        );
        // Redirect back to the all departments page with a success message

        return redirect()->back()->with($notification);
        }else{

             Department::create([
            'department_name' => $request->department_name,
        ]);

        $notification = array(
            'message' => 'Department added successfully',
            'alert-type' => 'success'
        );
        // Redirect back to the all departments page with a success message

        return redirect()->route('all.department')->with($notification);

        }
    }

    public function EditDepartment($id)
    {
        $department = Department::findOrFail($id); // Find the department by ID
        return view('admin.backend.department.edit_department', compact('department')); // Return the edit view with the department data
    }
    public function UpdateDepartment(Request $request, $id)
    {
        $request->validate([
            'department_name' => 'required|string|max:255',
        ]);

        $department = Department::findOrFail($id);
        $department->update([
            'department_name' => $request->department_name,
        ]);

        $notification = array(
            'message' => 'Department updated successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.department')->with($notification);
    }

    public function DestroyDepartment($id)
    {
        $department = Department::findOrFail($id);
        $department->delete();

        $notification = array(
            'message' => 'Department deleted successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.department')->with($notification);
    }
}
