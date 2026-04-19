@extends('admin.master')
@section('body')

<div class="row mt-3">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Submission Status</h4>
                <hr/>

                <h4 class="text-center text-success">{{ session('message') }}</h4>
                
                <form action="{{ route('submission.update', $submission->id) }}" method="POST" class="form-horizontal p-t-20">
                    @csrf
                    
                    
                    <div class="form-group row">
                        <label class="col-sm-3 control-label">Task Name</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" value="{{ $submission->task?->name }}" disabled>
                        </div>
                    </div>

                    
                    <div class="form-group row">
                        <label class="col-sm-3 control-label">Candidate</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" value="{{ $submission->candidate?->name }}" disabled>
                        </div>
                    </div>

                    
                    <div class="form-group row">
                        <label for="status" class="col-sm-3 control-label">Submission Status</label>
                        <div class="col-sm-9">
                            <select name="status" class="form-control">
                                <option value="pending" {{ $submission->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ $submission->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $submission->status == 'completed' ? 'selected' : '' }}>Completed</option>
                               
                            </select>
                        </div>
                    </div>

                    <div class="form-group row m-b-0">
                        <div class="offset-sm-3 col-sm-9">
                            <button type="submit" class="btn btn-success waves-effect waves-light text-white">Update Submission</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection