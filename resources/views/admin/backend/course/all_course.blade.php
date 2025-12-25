@extends('admin.admin_master')
@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12">
           <div class="card mt-4">
  <div class="card-header">
        <h3>All Course
            <a href="{{ route('add.course') }}" class="btn btn-primary float-end">Add Course</a>
        </h3>
  </div>
  <div class="card-body">
 <table id="datatablesSimple">
        <thead>
            <tr>
                <th>SL</th>
                <th>Course Name</th>
                
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                @foreach ($course as $key=> $item)
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->course_name }}</td>

                <td>
                    <a href="{{ route('edit.course', $item->id) }}" class="btn btn-info">Edit</a>
                    <a href="{{ route('delete.course', $item->id) }}" class="btn btn-danger" id="delete">Delete</a>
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
