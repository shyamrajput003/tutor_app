<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\TeacherHiddenDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HiddenDetailsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function($request, $next) {
            if (Auth::user()->type !== 'teacher') {
                abort(403, 'Only teachers can access this.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $hiddenDetails = TeacherHiddenDetail::firstOrCreate(
            ['teacher_id' => Auth::id()]
        );
        
        $payments = \App\Models\RequirementPayment::where('teacher_id', Auth::id())
            ->completed()
            ->latest()
            ->paginate(10);
            
        $totalEarnings = \App\Models\RequirementPayment::where('teacher_id', Auth::id())
            ->completed()
            ->sum('teacher_amount');
            
        return view('teacher.hidden-details', compact('hiddenDetails', 'payments', 'totalEarnings'));
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'full_address' => 'nullable|string',
            'alternate_phone' => 'nullable|string|max:20',
            'whatsapp_number' => 'nullable|string|max:20',
            'email_private' => 'nullable|email',
            'experience_details' => 'nullable|string',
            'qualification_documents' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'video_intro' => 'nullable|mimes:mp4,mov,avi|max:10240',
            'bank_details.account_holder' => 'nullable|string',
            'bank_details.account_number' => 'nullable|string',
            'bank_details.ifsc_code' => 'nullable|string',
            'bank_details.bank_name' => 'nullable|string'
        ]);
        
        $hiddenDetails = TeacherHiddenDetail::firstOrNew([
            'teacher_id' => Auth::id()
        ]);
        
        // Handle file uploads
        if ($request->hasFile('qualification_documents')) {
            $path = $request->file('qualification_documents')->store('teacher-documents', 'public');
            $hiddenDetails->qualification_documents = $path;
        }
        
        if ($request->hasFile('video_intro')) {
            $path = $request->file('video_intro')->store('teacher-videos', 'public');
            $hiddenDetails->video_intro_url = $path;
        }
        
        $hiddenDetails->fill($request->except([
            'qualification_documents', 
            'video_intro', 
            'bank_details'
        ]));
        
        if ($request->has('bank_details')) {
            $hiddenDetails->bank_details = $request->bank_details;
        }
        
        $hiddenDetails->save();
        
        return redirect()->back()->with('success', 'Hidden details updated successfully!');
    }
}