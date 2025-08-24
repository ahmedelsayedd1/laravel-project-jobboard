<x-app-layout>
        <div class="py-12">
        <div class="max-w-15xl mx-auto sm:px-2 lg:px-">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
<div>
<h1 class="font-semibold text-xl text-gray-900 leading-tight">User Application</h1> <br> 
</div>
<div class="mt-2">
    <a href="{{ route('applications.index') }}" 
    class="text-blue-600 hover:underline font-semibold text-xl">Back to All Applications</a>
</div>
<div class="p-6 bg-white border-b border-gray-200">
    <p class="text-gray-600">name ( {{ $application->{'candidate-name'} }} )</p> <br>
    <p class="text-gray-600">cover-letter ( {{ $application->{'cover-letter'} }} )</p> <br>
    <p class="text-gray-600">email ( {{ $application->{'candidate-email'} }} )</p>  <br>
    <p class="text-gray-600">phone(whatsapp) ( {{ $application->{'candidate-phone'} }} )</p>  <br>
    <p class="text-gray-600">resume-name ( {{ $application->resume_original_name }} )</p>
    @if($application->resume_path)
    <a href="{{ asset('storage/' . $application->resume_path) }}" target="_blank"
    class="text-blue-500 hover:underline">View Resume</a>
</div>   
<a href="{{ asset('storage/' . $application->resume_path) }}" target="_blank"
class="text-blue-500 hover:underline">Download Resume</a> <br>
@endif
<form action="{{ route('applications.destroy',$application->id) }}" method="POST"> <br>
    @csrf
    @method('DELETE')
    <button type="submit" class="text-red-500 hover:underline">Delete Application</button>
</form>
</x-app-layout>