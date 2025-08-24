<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800">Edit Job</h1>
    </x-slot>
    <div class="py-12">
        <div class="max-w-8xl mx-auto sm:px-3 lg:px-3">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
<form action="{{ route('jobs.update', $job->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div>
    <label>Job Title:</label>
    <input type="text" name="title" value="{{ $job->title }}"> <br>
</div>
<div>
    <label>Job Description</label>
    <textarea name="description">{{ $job->description }}</textarea> <br>
</div>
<div>
    <label>Job Location</label>
    <input type="text" name="location" value="{{ $job->location }}"> <br>
</div>
<div>
    <label>Job Requirements</label>
    <textarea name="requirements">{{ $job->requirements }}</textarea> <br>
</div>
<div>
    <label>Job-Worktype</label>
   <input type="radio" name="work-type" 
   value="remote" {{ $job->{'work-type'} == 'remote' ? 'checked' : '' }}> Remote
    <input type="radio" name="work-type" 
    value="on-site" {{ $job->{'work-type'} == 'on-site' ? 'checked' : '' }}> On-site <br> <br>
</div>
<div>
    <label>Job Keywords</label>
    <input type="text" name="keywords" value="{{ $job->keywords }}"> <br>
</div>
<div>
    <label>Job Benefits</label>
    <textarea name="benefits">{{ $job->benefits }}</textarea> <br>
</div>
<div>
    <label>Job Salary Range</label>
    <input type="number" name="salary-range" value="{{ $job->{'salary-range'} }}"> <br>
</div>
<a href="{{ route('jobs.index') }}"
 class="text-blue-600 hover:underline font-semibold text-l">Back to Jobs</a>  <br>
<button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">UPDATE</button>
</div>
</form>
</x-app-layout>