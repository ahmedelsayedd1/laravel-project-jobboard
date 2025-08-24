<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\User;

class JobController extends Controller
{
        public function approve(Job $job) {
        $job->update(['status' => 'approved']);
        return redirect()->route('jobs.index');
    }
    public function reject(Job $job){
        $job->update(['status' => 'rejected']);
        return redirect()->route('jobs.index');
    }
    public function search(Request $request) {
        $query = Job::query();
        if($request->filled('keywords')) {
            $query->where(function ($q) use ($request){
            $q->where('title','LIKE', '%' . $request->keywords . '%')
            ->orWhere('requirements','LIKE','%' . $request->keywords . '%');
            });
        }
            if($request->filled('location')) {
        $query->where('location','LIKE','%' . $request->location . '%');
    }
    $user = auth()->user();
    if($user->role === 'admin') {

    }elseif ($user->role === 'employer'){
        $query->where('user_id', $user->id);
    }else {
        $query->where('status','approved');
    }
    $jobs = $query->latest()->paginate(10);
    return view('jobs.index',compact('jobs'));
    }

public function destroy($id)
{
    $job = Job::findOrFail($id);
    $job->delete();

    return redirect()->route('jobs.index')->with('success', 'The job is removed successfully.');
}


public function show(Job $job) {
    return view('jobs.show',compact('job'));
}

public function edit(Job $job) {
    return view('jobs.edit',compact('job'));
}
public function index() {
    $user = Auth::user();
    if($user->role === 'admin'){
        $jobs = Job::all();
    }
    elseif($user->role === 'employer') {
        $jobs = Job::where('user_id', $user->id)->get();
    }
    else{
        $jobs = Job::where('status','approved')->get();
    }
    return view('jobs.index', compact('jobs'));
}
public function create() {
    return view('jobs.create');
}
public function store(Request $request) {
    $validatedDate= $request->validate([
        'title'=> 'required|string|max:30',
        'description'=> 'required|string',
        'requirements'=> 'required|string|max:40',
        'location'=> 'required|string',
        'work-type'=> 'required|string|in:remote,on-site',
        'keywords' => 'required|string|max:255',
        'benefits' => 'required|string|max:255',
        'salary-range' => 'required|numeric|min:0',
    ],[
        'title.required' => 'A title is required',
        'description.required' => 'A description is required',
        'requirements.required' => 'Requirements are required',
        'location.required' => 'A location is required',
        'work-type.required' => 'Work type is required',
        'keywords.required' => 'Keywords are required',
        'benefits.required' => 'Benefits are required',
        'salary.required' => 'Salary is required',
        'salary.min' => 'Salary must be at least 0',
    ]);
    $job = Job::create([
        'user_id' => Auth::id(),
        'title' => $validatedDate['title'],
        'description' => $validatedDate['description'],
        'requirements' => $validatedDate['requirements'],
        'location' => $validatedDate['location'],
        'work-type' => $validatedDate['work-type'],
        'keywords' => $validatedDate['keywords'],
        'benefits' => $validatedDate['benefits'],
        'salary-range' => $validatedDate['salary-range'],
    ]);
    return redirect()->route('jobs.index')->with('success','new job is created');
}

public function update(Request $request, Job $job) {
    $validatedDate= $request->validate([
        'title'=> 'required|string|max:30',
        'description'=> 'required|string',
        'location'=> 'required|string',
        'requirements'=> 'required|string|max:40',
        'work-type'=> 'required|string|in:remote,on-site',
        'keywords'=> 'required|string|max:255',
        'benefits'=> 'required|string|max:255',
    ],[
        'title.required' => 'A title is required',  
        'description.required' => 'A description is required',
        'location.required' => 'A location is required',  
        'requirements.required' => 'Requirements are required',
        'work-type.required' => 'Work type is required',
        'keywords.required' => 'Keywords are required',
        'benefits.required' => 'Benefits are required',
    ]);
    $job->update($validatedDate);
    return redirect()->route('jobs.index')->with('success','the job is updated successfully');
}
}