<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 leading-tight">About Job</h1>
    </x-slot>
        <div class="py-12">
            <div class="max-w-8xl mx-auto sm:px-3 lg:px-3">
            <div class="bg-white shadow-sm sm:rounded-lg p-6"> 
<a href="{{ route('jobs.index') }}"
 class="text-blue-600 hover:underline font-semibold text-xl">Back to Jobs</a> 
<br> <br>
<p class="font-semibold text-lg">Job Title :</p> 
<h1 class="font-semibold text-lg">{{ $job->title }}</h1> <br>
<p class="font-semibold text-lg">Location :</p>
<p class="text-gray-600">{{ $job->location }}</p>
<br>
<h3 class="font-semibold text-lg">Job Description</h3> <br>
    <p class="text-gray-600">{{ $job->description }}</p> <br>  
    <h3 class="font-semibold text-lg">Job Benefits</h3> <br>
    <p class="text-gray-600">{{ $job->benefits }}</p> <br> 
    <h3 class="font-semibold text-lg">Requirements & Roles</h3> <br>
    <p class="text-gray-600">{{ $job->requirements }}</p> <br>
    <h3 class="font-semibold text-lg">Work Type</h3> 
    <p class="text-gray-600">{{ $job->{'work-type'} }}</p> <br>
    <h3 class="font-semibold text-lg">Salary Range</h3> 
    <p class="text-gray-600">{{ $job->{'salary-range'} }}$</p> <br>
    <h3 class="font-semibold text-lg">Apply Application :</h3> <br>
    <form action="{{ route('jobs.apply', $job->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <!-- Hidden fields for job_id and user_id -->
    <input type="hidden" name="job_id" value="{{ $job->id }}">
    <input type="hidden" name="user_id" value="{{ auth()->id() }}">

    <label>Your Name :</label> 
    <input type="text" name="candidate-name" value="{{ old('candidate-name') }}">
    @error('candidate-name') <div class="text-red-500">{{ $message }}</div> @enderror <br> <br>

    <label>Your Email :</label>
    <input type="email" name="candidate-email" value="{{ old('candidate-email') }}">
    @error('candidate-email') <div class="text-red-500">{{ $message }}</div> @enderror <br> <br>

    <label>Your Phone (whatsapp):</label>
    <input type="text" name="candidate-phone" value="{{ old('candidate-phone') }}">
    @error('candidate-phone') <div class="text-red-500">{{ $message }}</div> @enderror <br> <br>

    <label>Cover Letter :</label><br>
    <textarea name="cover-letter">{{ old('cover-letter') }}</textarea>
    @error('cover-letter') <div class="text-red-500">{{ $message }}</div> @enderror <br> <br>

    <label>Resume (PDF/DOC/DOCX) :</label><br>
    <input type="file" name="resume">
    @error('resume') <div class="text-red-500">{{ $message }}</div> @enderror <br> <br>

    <button type="submit" class="bg-blue-500 text-white px-3 py-3 rounded">Apply For Job</button>
</form>

</div>

</div>
            </div>
        </div>
    </div>
    </x-app-layout>
