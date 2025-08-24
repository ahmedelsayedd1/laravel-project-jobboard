<x-app-layout>
    <div class="py-12">
        <div class="max-w-8xl mx-auto sm:px-3 lg:px-3">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
<a href="{{ route('jobs.index') }}"
 class="text-blue-600 hover:underline font-semibold text-xl">Back to Jobs</a> <br> <br>
<div>
    <h1 class="font-semibold text-xl text-gray-800">Create New Job</h1>
</div>
<form action="{{ route('jobs.store') }}" method="POST" enctype="multipart/form-data">
@csrf
<div class="mt-4">
    <label>Job Title:</label>
    <input type="text" name="title" required> <br>
</div>
<div class="mt-4">
    <label>Job Description</label>
    <textarea name="description" required></textarea> <br>
</div>
<div class="mt-4">
    <label>Job Location</label>
    <input type="text" name="location" required> <br>
</div>
<div class="mt-4">
    <label>Job Requirements</label>
    <input type="text" name="requirements" required> <br>
</div>
<div class="mt-4">
    <label>Job Work Type</label> <br>
    <input type="radio" name="work-type" value="remote">  remote
    <input type="radio" name="work-type" value="on-site"> on-site
</div> <br>
<div class="mt-4">
    <label>Keywords:</label>
    <input type="text" name="keywords" required> <br>
</div>
<div class="mt-4">
    <label>Job Benefits:</label>
    <input type="text" name="benefits" required> <br>
</div>
<div class="mt-4">
    <label>Salary Range:</label>
    <input type="number" name="salary-range" required> <br>
</div>
<div class="mt-4">
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Save
    </button>
</div>
</form>
</x-app-layout>