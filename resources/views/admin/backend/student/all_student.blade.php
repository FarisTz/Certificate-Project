@extends('admin.admin_master')
@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12">
           <div class="card mt-4">
            <div class="card-header">
                    <h3>All Students
                        <a href="{{ route('add.student') }}" class="btn btn-primary float-end">Add Student</a>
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
