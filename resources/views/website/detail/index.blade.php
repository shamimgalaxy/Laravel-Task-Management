@extends('website.master')

@section('title')
Task Detail: {{ $task->name }}
@endsection

@section('body')
<div class="breadcrumbs">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Task Details</h1>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <ul class="breadcrumb-nav">
                    <li><a href="{{ url('/') }}"><i class="lni lni-home"></i> Home</a></li>
                    <li><a href="#">Tasks</a></li>
                    <li>{{ $task->name }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<section class="item-details section">
    <div class="container">
        <div class="top-area">
            <div class="row align-items-center">
                
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="product-images">
                        <main id="gallery">
                            <div class="main-img">
                                <img src="{{ asset($task->image) }}" alt="{{ $task->name }}" class="img-fluid">
                            </div>
                        </main>
                    </div>
                </div>

                
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="product-info">
                        <h2 class="title">{{ $task->name }}</h2>
                        <p class="category">
                            <i class=""></i> Category: 
                            <a href="javascript:void(0)">{{ $task->category->name ?? 'N/A' }}</a>
                        </p>
                        <p class="priority">
                            <i class=""></i> Priority: 
                            <span class="badge bg-info text-dark">{{ $task->priority ?? 'N/A' }}</span>
                        </p>
                        
                        <h3 class="">Status: <span>Available</span></h3>
                        
                        <div class="info-text">
                            {!! $task->short_description !!}
                        </div>

                        <form action="{{ route('submit.task', $task->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label class="title-label">Click after finishing</label>
                                        <div class="single-checkbox checkbox-style-1">
                                            <input type="checkbox" id="checkbox-1" name="is_completed">
                                            <label for="checkbox-1"><span></span> Mark as Completed</label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 mt-3">
                                    <div class="form-group">
                                        <label>Submission File/Proof </label>
                                        <input type="file" name="submission_file" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="bottom-content mt-4">
                                <div class="button cart-button">
                                    <button type="submit" class="btn btn-primary w-100">Submit Task</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="product-details-info">
            <div class="single-block">
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="info-body custom-responsive-margin">
                            <h4>Detailed Instructions</h4>
                            <div class="long-description">
                                {!! $task->long_description !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection