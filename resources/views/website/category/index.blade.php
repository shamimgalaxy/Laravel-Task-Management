@extends('website.master')


@section('title')

Category page 


@endsection


@section('body')


<div class="breadcrumbs">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-6 col-md-6 col-12">
<div class="breadcrumbs-content">
<h1 class="page-title">Shop Grid</h1>
</div>
</div>
<div class="col-lg-6 col-md-6 col-12">
<ul class="breadcrumb-nav">
<li><a href="index.html"><i class="lni lni-home"></i> Home</a></li>
<li><a href="javascript:void(0)">Shop</a></li>
<li>Shop Grid</li>
</ul>
</div>
</div>
</div>
</div>


<section class="product-grids section">
<div class="container">
<div class="row">
<div class="col-lg-3 col-12">

<div class="product-sidebar">

<div class="single-widget search">
<h3>Search Product</h3>
<form action="#">
<input type="text" placeholder="Search Here...">
<button type="submit"><i class="lni lni-search-alt"></i></button>
</form>
</div>


<div class="single-widget">
<h3>All Categories</h3>

</div>


<div class="single-widget range">
<h3> Range</h3>
<input type="range" class="form-range" name="range" step="1" min="100" max="10000" value="10" onchange="rangePrimary.value=value">
<div class="range-inner">
<label></label>
<input type="text" id="rangePrimary" placeholder="100" />
</div>
</div>


<div class="single-widget condition">
<h3>Filter by </h3>
<div class="form-check">
 <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault1">
<label class="form-check-label" for="flexCheckDefault1">

</label>
</div>
<div class="form-check">
<input class="form-check-input" type="checkbox" value="" id="flexCheckDefault2">
<label class="form-check-label" for="flexCheckDefault2">

</label>
</div>
<div class="form-check">
<input class="form-check-input" type="checkbox" value="" id="flexCheckDefault3">
<label class="form-check-label" for="flexCheckDefault3">

</label>
</div>
<div class="form-check">
<input class="form-check-input" type="checkbox" value="" id="flexCheckDefault4">
<label class="form-check-label" for="flexCheckDefault4">

</label>
</div>
</div>




</div>

</div>
<div class="col-lg-9 col-12">
<div class="product-grids-head">
<div class="product-grid-topbar">
<div class="row align-items-center">
<div class="col-lg-7 col-md-8 col-12">
<div class="product-sorting">
<label for="sorting">Sort by:</label>
<select class="form-control" id="sorting">
<option>Popularity</option>
<option>Low - High Price</option>
<option>High - Low Price</option>
<option>Average Rating</option>
<option>A - Z Order</option>
<option>Z - A Order</option>
</select>
<h3 class="total-show-product">Showing: <span>1 - 12 items</span></h3>
</div>
</div>
<div class="col-lg-5 col-md-4 col-12">
<nav>
<div class="nav nav-tabs" id="nav-tab" role="tablist">
<button class="nav-link active" id="nav-grid-tab" data-bs-toggle="tab" data-bs-target="#nav-grid" type="button" role="tab" aria-controls="nav-grid" aria-selected="true"><i class="lni lni-grid-alt"></i></button>
<button class="nav-link" id="nav-list-tab" data-bs-toggle="tab" data-bs-target="#nav-list" type="button" role="tab" aria-controls="nav-list" aria-selected="false"><i class="lni lni-list"></i></button>
</div>
</nav>
</div>
</div>
</div>
<div class="tab-content" id="nav-tabContent">
<div class="tab-pane fade show active" id="nav-grid" role="tabpanel" aria-labelledby="nav-grid-tab">
<div class="row">




@foreach ($tasks as $task)




<div class="col-lg-4 col-md-6 col-12">

<div class="single-product">
<div class="product-image">
<img src="{{ asset($task->image) }}" alt="{{ $task->name }}">
<div class="button">
<a href="{{ route('task-detail', ['id' => $task->id]) }}" class="btn"><i class="lni lni-details"></i> See Details</a>
</div>
</div>
<div class="product-info">
<span class="category">
    @if($task->category)
        <a href="{{ route('task-category', ['id' => $task->category_id]) }}">
            {{ $task->category->name }}
        </a>
    @else
        N/A
    @endif
</span>
<h4 class="title">
    <a href="{{ route('task-detail', ['id' => $task->id]) }}">{{ $task->name }}</a>
</h4>

           <div class="priority">
                            <span>{{ $task->priority }}</span>
                        </div>

                        <div class="task-countdown" data-expire="{{ $task->due_date ? $task->due_date : '' }}">
                            <small>Ends in: </small>
                            <span class="timer-display">Calculating...</span>
                        </div>


</div>
</div>

</div>

@endforeach


</div>
<div class="row">
<div class="col-12">
 
<div class="pagination left">
<ul class="pagination-list">
<li><a href="javascript:void(0)">1</a></li>
<li class="active"><a href="javascript:void(0)">2</a></li>
<li><a href="javascript:void(0)">3</a></li>
<li><a href="javascript:void(0)">4</a></li>
<li><a href="javascript:void(0)"><i class="lni lni-chevron-right"></i></a></li>
</ul>
</div>

</div>
</div>
</div>
<div class="tab-pane fade" id="nav-list" role="tabpanel" aria-labelledby="nav-list-tab">
<div class="row">


@foreach ($tasks as $task)



<div class="col-lg-12 col-md-12 col-12">

<div class="single-product">
<div class="row align-items-center">
<div class="col-lg-4 col-md-4 col-12">
<div class="product-image">
<img src="{{ asset($task->image) }}" alt="{{ $task->name }}">
<div class="button">
<a href="{{ route('task-detail', ['id' => $task->id]) }}" class="btn"><i class="lni lni-cart"></i> Add to
Cart</a>
</div>
</div>
</div>
<div class="col-lg-8 col-md-8 col-12">
<div class="product-info">
<span class="category">
    @if($task->category)
        <a href="{{ route('task-category', ['id' => $task->category_id]) }}">
            {{ $task->category->name }}
        </a>
    @else
        N/A
    @endif
</span>
<h4 class="title">
    <a href="{{ route('task-detail', ['id' => $task->id]) }}">{{ $task->name }}</a>
</h4>
<ul class="review">
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star-filled"></i></li>
<li><i class="lni lni-star"></i></li>
<li><span>4.0 Review(s)</span></li>
</ul>

</div>
</div>
</div>
</div>

@endforeach
</div>



<div class="row">
 <div class="col-12">

<div class="pagination left">
<ul class="pagination-list">
<li><a href="javascript:void(0)">1</a></li>
<li class="active"><a href="javascript:void(0)">2</a></li>
<li><a href="javascript:void(0)">3</a></li>
<li><a href="javascript:void(0)">4</a></li>
<li><a href="javascript:void(0)"><i class="lni lni-chevron-right"></i></a></li>
</ul>
</div>

</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>

@endsection