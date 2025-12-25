<?php

namespace App\Http\Controllers\Admin;


use App\Models\Student;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CertificateContoler extends Controller
{
    //show
    public function AllCertificate()
    {
        // Fetch the  certificate data from different sources
        $students = Student::latest()->get();

        return view('admin.backend.certificate.all_certificate', compact('students'));
    }
    //print certificate
    public function PrintCertificate($id)
    {
        $student = Student::findOrFail($id);
        // Return the view for printing the certificate
        return view('admin.backend.certificate.print_certificate', compact('student'));
    }

}
