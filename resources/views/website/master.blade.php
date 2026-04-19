<!DOCTYPE html>
<html class="no-js" lang="zxx">


<head>
<meta charset="utf-8" />
<meta http-equiv="x-ua-compatible" content="ie=edge" />
<title>MY Task - @yield('title')</title>
@include('website.includes.style')
</head>

<body>

@include('website.includes.header')

@yield('body')


@include('website.includes.footer')


@include('website.includes.script')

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
</body>


</html>