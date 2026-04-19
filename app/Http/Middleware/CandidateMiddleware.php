<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Session;

class CandidateMiddleware
{
      //param  Closure(Request): (Response)  $next

    public function handle(Request $request, Closure $next): Response
    {    if(Session::get('candidate_id'))
            {
                return $next($request);
            }
            else
                {
                    return redirect('/candidate-login');
                }
        
    }
}
