@extends('admin.master')
@section('body')

<div class="row mt-3">
   <div class="col-12">

    <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Data Table</h4>
                                <h6 class="card-subtitle">Data table example</h6>
                                <div class="table-responsive m-t-40">
                                    <p class="text-center text-success">{{ session('message') }}</p>
                                    <table id="myTable" class="table table-striped border">
                                        <thead>
                                           
                                            
                                            
                                            <tr>
                                                <th>SL No</th>
                                                <th>Submission No</th>
                                                <th>Task Title</th>
                                                <th>Submitted File</th>
                                                <th>Submitted By</th>
                                                <th>Submission Date</th>
                                                <th>Due Date</th>
                                                <th>Task Status</th>
                                                <th>Action</th>
                                            </tr>

                                           
                                        </thead>
                                        <tbody>
                                            @foreach ($submissions as $submission)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $submission->id }}</td>
                                                <td>{{ $submission->task->name }}</td>
                                                <td>
                                                    @if($submission->submission_file)
                                                        <a href="{{ asset('storage/' . $submission->submission_file) }}" target="_blank">View File</a>
                                                    @else
                                                        <p>No file submitted</p>
                                                    @endif
                                                </td>
                                                <td>{{ $submission->candidate->name. ' (' . $submission->candidate->email . ')'. '.('. $submission->candidate->mobile . ')' }}</td>
                                                <td>{{ $submission->created_at->format('d/m/Y') }}</td>
                                                <td>{{ $submission->task->due_date->format('d/m/Y') }}</td>
                                                <td>{{ $submission->status }}</td>
                                                <td>
                                                    <a href="{{ route('submission.detail', $submission->id) }}" class="btn btn-info btn-sm">View</a>
                                                    <a href="{{ route('submission.edit', $submission->id) }}" class="btn btn-success btn-sm">Edit</a>
                                                    <form action="{{ route('submission.delete', $submission->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this submission?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                                    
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