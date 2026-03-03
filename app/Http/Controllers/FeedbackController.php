<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    // Show feedback form
    public function create()
    {
        return view('feedback.create');
    }

    // Store feedback
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        Feedback::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Feedback submitted successfully!');
    }

    public function index(){
    $feedbacks = Feedback::latest()->get();
    return view('admin.feedback', compact('feedbacks'));
    }

    public function show($id)
{
    $feedback = Feedback::findOrFail($id);
    return view('admin.feedback-detail', compact('feedback'));
}

public function updateStatus(Request $request, $id){
    $feedback = Feedback::findOrFail($id);
    $feedback->status = $request->status;
    $feedback->save();

    return redirect()->back()->with('success', 'Status updated successfully!');
    }

public function adminDashboard()
{
    $total = \App\Models\Feedback::count();
    $pending = \App\Models\Feedback::where('status', 'Pending')->count();
    $reviewed = \App\Models\Feedback::where('status', 'Reviewed')->count();
    $closed = \App\Models\Feedback::where('status', 'Closed')->count();

    return view('admin.dashboard', compact('total','pending','reviewed','closed'));
}

public function myFeedback()
{
    $feedbacks = \App\Models\Feedback::where('email', auth()->user()->email)
                    ->latest()
                    ->get();

    return view('feedback.my-feedback', compact('feedbacks'));
}

}

