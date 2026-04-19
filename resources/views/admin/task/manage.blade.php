@extends('admin.master')
@section('body')

<div class="row mt-3">
   <div class="col-12">

    <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">All Tasks Information</h4>
                                <h6 class="card-subtitle">Tasks Data Table</h6>
                                <div class="table-responsive m-t-40">
                                    <p class="text-center text-success">{{ session('message') }}</p>
                                    <table id="myTable" class="table table-striped border">
                                        <thead>
                                           
                                            
                                            
                                            <tr>
                                                <th>SL No</th>
                                                <th>Name</th>
                                                <th>Code</th>
                                                <th>Priority</th>
                                                <th> Due Date</th>
                                                <th>Image</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>

                                           
                                        </thead>
                                        <tbody>
                                        @foreach ($tasks as $task)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $task->name }}</td> 
                                            <td>{{ $task->code }}</td>
                                            <td>{{ $task->priority }}</td>
                                            <td>{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y h:i A') : 'N/A' }}</td>
                                            <td><img src="{{ asset($task->image) }}" alt="{{ $task->name }}" width="100"></td>
                                            <td>{{ $task->status == 1 ? 'Published' : 'Unpublished' }}</td>
                                            
                                            <td>
                                                <a href="" class="btn btn-info btn-sm">
                                                    <i class="ti-reddit"></i>
                                                </a>


                                                <a href="{{ route('task.edit',$task->id) }}" class="btn btn-success btn-sm">
                                                    <i class="ti-reddit"></i>
                                                </a>
                                                <a href="{{ route('task.delete', $task->id) }}" 
                                                class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Are you sure?')">
                                                    <i class="ti-trash"></i>
                                                </a>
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