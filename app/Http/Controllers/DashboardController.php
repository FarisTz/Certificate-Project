<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function index(){

         // Fetch all students or a specific student by ID
        $students = Student::limit(5)->get();

         return view('admin.index', compact('students'));
    }
}
