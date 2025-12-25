@extends('admin.admin_master')
@section('content')

<div class="container">
    <div class="row">

        <div class="col-md-12">

           <div class="card mt-4">
            <div class="card-header">
                    <h3>All Certificates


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
                                <th>Address</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                @foreach ($students as $key=> $item)
                                <td>{{ $key + 1 }}
                                    <input type="checkbox"  name="student_id" value="{{ $item->id }}">
                                    </td>
                                <td>{{ $item->student_name }}</td>
                                <td>{{ App\Models\College::find($item->college_id)->college_name }}</td>
                                <td>{{ $item->level }}</td>
                                <td>{{ App\Models\Department::find($item->department_id)->department_name }}</td>
                                <td>{{ $item->address }}</td>
                                <td>
                                    <button type="button" class="btn btn-info" href="{{ route('certificate.show', $item->id) }}" onclick="printCertificate()"> <i class="fas fa-print" ></i> Print Certificate</button>

                                </td>

                            </tr>

                            @endforeach

                        </tbody>
                    </table>

                </div>
</div>

    <script>
        function printCertificate() {
            let selected = document.querySelector('input[name="student_id"]:checked');
            if (selected) {
                window.open('/certificate/print/' + selected.value, '_blank');
            } else {

                Swal.fire({
                    title: 'Please',
                    text: " select a student first!",
                    icon: 'warning',
                    confirmButtonColor: '#3085d6',
                  });
            }
        }
    </script>


        </div>
    </div>
</div>




@endsection
