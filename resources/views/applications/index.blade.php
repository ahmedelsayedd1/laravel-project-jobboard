<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 leading-tight">All Applications</h1>
    </x-slot>
        <div class="py-12">
        <div class="max-w-8xl mx-auto sm:px- lg:px-">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <h1 class="font-semibold text-xl text-gray-800 leading-tight">All Applications</h1> <br>
@foreach($applications as $application)
<div class="p-3 bg-white border-b border-gray-200">

<h3 class="font-semibold text-lg">Name : {{ $application->{'candidate-name'} }}</h3> 
<p class="text-gray-600">Email : {{ $application->{'candidate-email'} }}</p>  
<p class="text-gray-600">Applied for : {{ $application->job->title }}</p> 
<div class="mt-2">
<a href="{{ route('applications.show',$application->id) }}" 
class="text-blue-500 hover:underline">View Details</a>
</div>
</div>
@endforeach
</x-app-layout>