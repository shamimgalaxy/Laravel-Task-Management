<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer; 
use Illuminate\Support\Facades\Session; 
use Illuminate\Support\Facades\Hash;
use App\Models\Candidate;
use App\Models\Submission;

class CandidateAuthController extends Controller
{
    public function index() {
        return view('candidate.index');
    }

public function login(Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $candidate = Candidate::where('email', $request->email)->first();

    
    if ($candidate && Hash::check($request->password, $candidate->password)) {
        $request->session()->regenerate();

        Session::put('candidate_id', $candidate->id);
        Session::put('candidate_name', $candidate->name);

        return redirect()->route('candidate.dashboard')->with('message', 'Login successful!');
    }

    
    return back()->with('error', 'Invalid email or password. Please try again.');
}

public function register(Request $request) {
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:candidates,email',
        'password' => 'required|min:6',
        'mobile'   => 'required' 
    ]);

   
    $candidate = Candidate::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'mobile' => $request->mobile
    ]);

    
    Session::put('candidate_id', $candidate->id);
    Session::put('candidate_name', $candidate->name);

   
    return redirect()->route('candidate.dashboard')->with('message', 'Registration successful!');
}
    public function logout(Request $request) {
    Session::flush();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Change this to the login form route
    return redirect()->route('candidate.login.form')->with('message', 'Logged out successfully');
}
   public function showLogin()
{
    return view('candidate.index'); 
}


public function dashboard() {
    if(!Session::has('candidate_id')){
        return redirect()->route('candidate.login.form');
    }

    $submissions = Submission::with('task.category')
                    ->where('candidate_id', Session::get('candidate_id'))
                    ->get();

    return view('candidate.dashboard', compact('submissions'));
}

public function profile() {
    if(!Session::has('candidate_id')){
        return redirect()->route('candidate.login.form'); 
    }
    return view('candidate.profile');
}



    //end fuction
}