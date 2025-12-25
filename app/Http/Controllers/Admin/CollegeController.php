<?php

namespace App\Http\Controllers\Admin;
use App\Models\College;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CollegeController extends Controller
{
    //
   function AllCollege() {
       // Code to list colleges
       $colleges = College::latest()->get();
       return view('admin.backend.college.all_college', compact('colleges'));
   }
   function CreateCollege(Request $request) {
       // Code to show form for creating a college
       return view('admin.backend.college.add_college');
   }

   function StoreCollege(Request $request) {
       // Code to save a new college
       $college = $request->validate([
           'college_name' => 'required|string|max:255',
           'college_abbreviation' => 'required|string|max:255',
           'location' => 'required|string|max:255',
       ]);
       $college = College::create($college);
       $notification = array(
           'message' => 'College Created Successfully',
           'alert-type' => 'success'
       );

       return redirect()->route('all.college' )->with($notification);
   }
   function EditCollege($id) {
       // Code to show form for editing a college
       $college = College::findOrFail($id);
       return view('admin.backend.college.edit_college', compact('college'));
   }

   function UpdateCollege(Request $request, $id) {
       // Code to update a college
       $college = College::findOrFail($id);
       $college = $request->validate([
           'college_name' => 'required|string|max:255',
           'college_abbreviation' => 'required|string|max:255',
           'location' => 'required|string|max:255',
       ]);

       College::where('id', $id)->update($college);
         $notification = array(
              'message' => 'College Updated Successfully',
              'alert-type' => 'success'
         );

       return redirect()->route('all.college')->with($notification);
   }

   function DestroyCollege($id) {

       // Code to delete a college
       College::findOrFail($id)->delete();
       $notification = array(
            'message' => 'College Deleted Successfully',
            'alert-type' => 'success'
       );

       return redirect()->route('all.college')->with($notification);
   }
}
