@extends('website.master')

@section('title', 'Dashboard | My Shop')

@section('body')
<div class="breadcrumbs">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Dashboard</h1>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <ul class="breadcrumb-nav">
                    <li><a href="{{ url('/') }}"><i class="lni lni-home"></i> Home</a></li>
                    <li><a href="#">{{ Session::get('candidate_name') }}</a></li>
                    <li>Dashboard</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<section class="checkout-wrapper section">
    <div class="container">
        <div class="row justify-content-center">

            {{-- Sidebar --}}
            <div class="col-md-3">
                <div class="list-group">
                    <a href="{{ route('candidate.dashboard') }}" class="list-group-item list-group-item-action active">Dashboard</a>
                    <a href="" class="list-group-item list-group-item-action">Profile</a>
                    <a href="" class="list-group-item list-group-item-action">Tasks</a>
                    <a href="" class="list-group-item list-group-item-action">Account</a>
                    <a href="#" class="list-group-item list-group-item-action">Change Password</a>
                    <a href="{{ route('candidate.logout') }}" class="list-group-item list-group-item-action text-danger">Logout</a>
                    <a href="" class="list-group-item list-group-item-action">Chat Support</a>
                </div>
            </div>

            {{-- Main Content --}}
            <div class="col-md-9">

                {{-- Welcome Card --}}
                <div class="card mb-4">
                   
                </div>

                {{-- Task Status Summary Cards --}}
                
{{-- Task Status Summary Cards --}}
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body text-center">
                <h6 class="card-title">Pending</h6>
                <h3 class="mb-0">{{ $pendingCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body text-center">
                <h6 class="card-title">In Progress</h6>
                <h3 class="mb-0">{{ $inProgressCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body text-center">
                <h6 class="card-title">Completed</h6>
                <h3 class="mb-0">{{ $completedCount }}</h3>
            </div>
        </div>
    </div>
</div>

                {{-- Task Table --}}
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">My Task List</h5>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Task Title</th>
                                    <th>Category</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($submissions as $submission)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $submission->task->name }}</td>
                                    <td>{{ $submission->task->category->name }}</td>
                                    <td>{{ $submission->task->due_date->format('d/m/Y') }}</td>
                                    <td>{{ $submission->status }}</td>
                                    <td><a href="{{ route('task-detail', $submission->id, $submission->task->id) }}" class="btn btn-info btn-sm">Submit Again</a></td>
                                </tr>
                                    
                                @endforeach

                               
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- End Task Table --}}

            </div>
        </div>
    </div>
</section>
@endsection