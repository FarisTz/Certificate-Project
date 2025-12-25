@extends('admin.admin_master')
@section('content')

<div class="container">
    <div class="row">
        <div class="col-md-12">
            {{-- @if(session('message'))
               <div class="alert alert-success alert-dismissible fade show" role="alert">
  <strong>Hello!</strong> {{ session('message') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
            @endif --}}

           <div class="card mt-4">
  <div class="card-header">
        <h3>All Colleges
            <a href="{{ route('add.college') }}" class="btn btn-primary float-end">Add College</a>
        </h3>

  </div>
  <div class="card-body">
 <table id="datatablesSimple">
        <thead>
            <tr>
                <th>SL</th>
                <th>College Name</th>
                <th>College Abbreviation</th>
                <th>Location</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                @foreach ($colleges as $key=> $item)
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->college_name }}</td>
                <td>{{ $item->college_abbreviation }}</td>
                <td>{{ $item->location }}</td>
                <td>
                    <a href="{{ route('edit.college', $item->id) }}" class="btn btn-info">Edit</a>
                    <a href="{{ route('delete.college', $item->id) }}"  class="btn btn-danger" id="delete">Delete</a>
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
