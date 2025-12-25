@extends('admin.admin_master')
@section('content')

<div class="container">
    <div class="row">





                        <h1 class="mt-4">Dashboard</h1>

                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body">Students
                                        <i  class="fas fa" ></i>

                                    </div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="#">View All student</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body">Warning Card</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="#">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body">Printed Certificate</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="#">View All printed  cerificates</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body">Danger Card</div>
                                    <div class="card-footer d-flex align-items-center justify-content-between">
                                        <a class="small text-white stretched-link" href="#">View Details</a>
                                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>







        <div class="col-md-12">
           <div class="card mt-4">
            <div class="card-header">
                    <h3>Recent Student
                        <a href="{{ route('all.student') }}" class="btn btn-primary float-end">All Student</a>
                    </h3>
           </div>
            <div class="card-body">
                    <table id="datatablesSimple">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Student Name</th>
                                    <th>College</th>
                                    <th>Level</th>
                                    <th>Department</th>
                                    <th>Course</th>
                                    <th>Address</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    @foreach ($students as $key=> $item)
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->student_name }}</td>
                                    <td>{{ App\Models\College::find($item->college_id)->college_name }}</td>
                                    <td>{{ $item->level }}</td>
                                    <td>{{ App\Models\Department::find($item->department_id)->department_name }}</td>
                                    <td>{{ App\Models\Course::find($item->course_id)->course_name }}</td>
                                    <td>{{ $item->address }}</td>
                                    <td>
                                        <a href="{{ route('edit.student', $item->id) }}" class="btn btn-info">Edit</a>
                                        <a href="{{ route('delete.student', $item->id) }}"  class="btn btn-danger" id="delete">Delete</a>
                                    </td>

                                </tr>

                                @endforeach

                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>




@endsection
