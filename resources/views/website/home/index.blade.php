@extends('website.master')
@section('title')
Task Management
@endsection

@section('body')
<section class="trending-product section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title">
                    <h2>Latest Tasks</h2>
                    <p>There are many variations of passages of Lorem Ipsum available...</p>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach ($latestTasks as $task)
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-product">
                    <div class="product-image">
                        <img src="{{ asset($task->image) }}" alt="#">
                        <div class="button">
                            <a href="{{ route('task-detail', ['id' => $task->id]) }}" class="btn"><i class="lni lni-details"></i> See Details</a>
                        </div>
                    </div>
                    <div class="product-info">
                        <span class="category">
                            @if($task->category)
                                <a href="{{ route('task-category', ['id' => $task->category_id]) }}">{{ $task->category->name }}</a>
                            @else N/A @endif
                        </span>
                        <h4 class="title">
                            <a href="{{ route('task-detail', ['id' => $task->id]) }}">{{ $task->name }}</a>
                        </h4>
                        <div class="priority" class="badge bg-info text-dark">
                            <span class="badge bg-info text-dark">{{ $task->priority }}</span>
                        </div>
                        
                       <div class="task-countdown" data-expire="{{ $task->due_date }}">
    <small>Ends in: </small>
    <span class="timer-display">Calculating...</span>
</div>
    
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="trending-product section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title">
                    <h2>Oldest Tasks</h2>
                    <p>There are many variations of passages of Lorem Ipsum available...</p>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach ($oldestTasks as $task)
            <div class="col-lg-3 col-md-6 col-12">
                <div class="single-product">
                    <div class="product-image">
                        <img src="{{ asset($task->image) }}" alt="#">
                        <div class="button">
                            <a href="{{ route('task-detail', ['id' => $task->id]) }}" class="btn"><i class="lni lni-info"></i> See Details</a>
                        </div>
                    </div>
                    <div class="product-info">
                        <span class="category">
                            @if($task->category)
                                <a href="{{ route('task-category', ['id' => $task->category_id]) }}">{{ $task->category->name }}</a>
                            @else N/A @endif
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
    </div>
</section>

<script>
    function updateCountdowns() {
        const timers = document.querySelectorAll('.task-countdown');

        timers.forEach(timer => {
    const display = timer.querySelector('.timer-display');
    const rawDate = timer.getAttribute('data-expire');

    
    if (!rawDate || rawDate.trim() === "" || rawDate === "null") {
        display.innerHTML = "No Date";
        return;
    }

    
    const parts = rawDate.trim().split('-');
    if (parts.length !== 3) {
        display.innerHTML = "Format Error";
        return;
    }

    const year = parseInt(parts[0]);
    const month = parseInt(parts[1]) - 1; 
    const day = parseInt(parts[2]);

    const targetDate = new Date(year, month, day, 23, 59, 59).getTime();
    const now = new Date().getTime();
    const distance = targetDate - now;
    
    


            
            if (distance < 0) {
                display.innerHTML = "Deadline Passed";
                display.style.color = "#888";
                return;
            }

            
            const d = Math.floor(distance / (1000 * 60 * 60 * 24));
            const h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((distance % (1000 * 60)) / 1000);

            display.innerHTML = `${d}d ${h}h ${m}m ${s}s`;
            
            
            if (d === 0) {
                display.style.color = "red";
            } else {
                display.style.color = "#ff5e14";
            }
        });
    }

    
    setInterval(updateCountdowns, 1000);
    updateCountdowns();
</script>
@endsection