@extends('admin.master')

@section('body')
<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="card-title">Submission Management</h4>
                        <h6 class="card-subtitle">Overview of all candidate task submissions</h6>
                    </div>
                </div>

                <div class="table-responsive m-t-40">
                    @if(session('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <table id="myTable" class="table table-hover table-striped border">
                        <thead class="bg-light">
                            <tr>
                                <th>SL</th>
                                <th>ID</th>
                                <th>Task Title</th>
                                <th>File</th>
                                <th>Submitted By</th>
                                <th>Submission Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($submissions as $submission)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>#{{ $submission->id }}</td>
                                <td><strong>{{ $submission->task->title }}</strong></td>
                                <td>
                                    @if($submission->submission_file)
                                        <a href="{{ asset('storage/' . $submission->submission_file) }}" 
                                           target="_blank" class="btn btn-outline-primary btn-xs">
                                           <i class="ti-file"></i> View File
                                        </a>
                                    @else
                                        <span class="text-muted small">No file</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small">
                                        {{ $submission->candidate->name }}<br>
                                        <span class="text-muted">{{ $submission->candidate->email }}</span>
                                    </div>
                                </td>
                                <td>{{ $submission->created_at->format('M d, Y') }}</td>
                                <td>{{ $submission->task->due_date->format('M d, Y') }}</td>
                                <td>
                                    @php
                                        $statusClass = match($submission->status) {
                                            'completed' => 'badge-success',
                                            'pending'   => 'badge-warning',
                                            'rejected'  => 'badge-danger',
                                            default     => 'badge-secondary'
                                        };
                                    @endphp
                                    <span class="badge {{ $statusClass }}">{{ ucfirst($submission->status) }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('submission.detail', $submission->id) }}" class="btn btn-info btn-sm" title="View Detail">View</a>
                                        <a href="{{ route('submission.edit', $submission->id) }}" class="btn btn-success btn-sm" title="Edit">Edit</a>
                                        
                                                                        
                                    <form action="{{ route('submission.delete', $submission->id) }}" 
                                    method="POST" 
                                    onsubmit="return confirm('Delete this submission permanently?')" 
                                    style="display:inline;">
                                    
                                    @csrf
                                    @method('DELETE') 
                                    
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                                    </div>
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