<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use Auth;
use Session;

class SubmissionController extends Controller
{
    public function index() {
        
        return view('admin.submission.index');
    }

    public function manage() {
    $submissions = Submission::with('task','candidate')->get(); // ← $submissions not $tasks
    $summary = [
        'pending'     => Submission::where('status', 'pending')->count(),
        'in_progress' => Submission::where('status', 'in_progress')->count(),
        'completed'   => Submission::where('status', 'completed')->count(),
    ];
    return view('admin.submission.index', compact('submissions', 'summary'));
}

    public function updateStatus(Request $request, $id) {
        $submission = Submission::findOrFail($id);
        $submission->status = $request->input('status');
        $submission->save();

        return back()->with('message', 'Submission status updated successfully!');
    }

  

   

public function submitTask(Request $request, $id) 
{
    // 1. Auth Check
    if (!Session::has('candidate_id')) {
        return redirect()->route('candidate.login.form')
                         ->with('error', 'Please login first.');
    }

    // 2. Validation
    $request->validate([
        'submission_file' => 'required|file|max:102400',
    ]);

    // 3. File Upload Handling
    $filePath = null;
    if ($request->hasFile('submission_file')) {
        $file     = $request->file('submission_file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/submissions'), $fileName);
        $filePath = 'uploads/submissions/' . $fileName;
    }

    // 4. Save Submission
    $submission = new Submission();
    $submission->task_id = $id;
    $submission->candidate_id = Session::get('candidate_id');
    $submission->submission_file = $filePath;
    
    // FORCE PENDING STATUS HERE
    $submission->status = 'pending'; 
    
    $submission->save();

    return redirect()->route('candidate.dashboard')
                     ->with('message', 'Task submitted successfully and is now pending approval!');
}
    
    public function edit($id) {
        $submission = Submission::findOrFail($id);
        return view('admin.submission.edit', compact('submission'));
    }

        public function detail($id) {
            $submission = Submission::with('task','candidate')->findOrFail($id);
            return view('admin.submission.detail', compact('submission'));
        }

        public function dashboard()
{
    
    if (!Session::has('candidate_id')) {
        return redirect()->route('candidate.login.form')
                         ->with('error', 'Please login first.');
    }

    $submissions = Submission::with('task.category')
                    ->where('candidate_id', Session::get('candidate_id'))
                    ->get();

    
    $pendingCount    = $submissions->where('status', 'pending')->count();
    $inProgressCount = $submissions->where('status', 'in_progress')->count();
    $completedCount  = $submissions->where('status', 'completed')->count();

    return view('candidate.dashboard', compact(
        'submissions', 
        'pendingCount', 
        'inProgressCount', 
        'completedCount'
    ));
}

public function update(Request $request, $id) {
    $submission = Submission::findOrFail($id);
    
    
    $request->validate([
        'status' => 'required|in:pending,in_progress,completed'
    ]);

    $submission->status = $request->status;
    $submission->save();

    
    return redirect()->route('submission.manage')->with('message', 'Submission updated successfully!');
}
    public function delete($id) {
        $submission = Submission::findOrFail($id);
        $submission->delete();

        return redirect()->route('submission.manage')->with('message', 'Submission deleted successfully!');
    }
}