<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Application;
use App\Models\Job;

class ApplicationController extends Controller
{

    public function destroy(Application $application){
        $application->delete();
        return redirect()->route('applications.index')->with('success','Application deleted successfully');
    }
    public function show(Application $application) {
    return view('applications.show', compact('application'));
    }
    public function index() {
        $applications = Application::all(); 
        return view('applications.index',compact('applications'));
    }
    public function create(Job $job) {
        return view('applications.create', compact('job'));
    }
    public function store(Request $request, Job $job) {
        $validateddata = $request->validate([
            'candidate-name'=> 'required|string|max:255',
            'candidate-email'=> 'required|lowercase|email|max:255',
            'candidate-phone'=> 'nullable|string|max:11',
            'cover-letter'=> 'required|string|max:3000',
            'resume'=> 'required|file|mimes:pdf,docx,doc|max:2048',
        ],[
            'candidate-name.required'=> 'THE NAME IS REQUIRED',
            'candidate-email.required'=> 'THE EMAIL IS REQUIRED',
            'candidate-phone.max'=> 'THE PHONE NUMBER MUST NOT BE GREATER THAN 14 CHARACTERS',
            'resume.mimes'=> 'the resume must be pdf,doc,docx',
            'resume.max'=> 'the resume must not be greater than 2MB',
            'cover-letter.required'=> 'THE COVER LETTER MUST BE EXIST',
        ]);
        if(Application::where('job_id', $job->id)
            ->where('candidate-email', $request->{'candidate-email'})
            ->exists()) {
                return back()->withErrors(['you have already applied to this job with same email']);
            }
            $path=null;
            $origName=null;
            if($request->hasFile('resume')) {
                $file = $request->file('resume');
                $origName = $file->getClientOriginalName();
                $path = $file->storeAs('resumes', time() . '_' . $origName, 'public');
            }
            $application = $job->applications()->create([
                'job_id'=> $job->id,
                'user_id'=> auth()->id(),
                'resume_path'=>$path,
                'resume_original_name'=> $origName,
                'cover-letter'=>$validateddata['cover-letter'],
                'candidate-name'=>$validateddata['candidate-name'],
                'candidate-phone'=>$validateddata['candidate-phone'],
                'candidate-email'=>$validateddata['candidate-email'],
                'status'=> 'pending',
            ]);
            return back()->with('success','your application is created succefully');
    }
    public function remove(Application $application) {
        $user=auth()->user();
        if($user->role !=='admin' && $user->id !== $application->user_id){
            return back()->withErrors(['you are not authorized to delete this application']);
        }
        if($application->resume-path) {
            Storage::disk('private')->delete($application->resume-path);
        }
        $application->delete();
        return back()->with('success','your application is deleted successfully');
    }
    public function downloadResume(Application $application) {
        $user = auth()->user();                        //owner of job
        if($user->role === 'admin' || $user->id === $application->job->user_id){
            return storage::disk('private')->download(
                $application->resume-path,
                $application->resume-original-name,
            );
        }
        abort(403,'you are not authorized');
    }
}
