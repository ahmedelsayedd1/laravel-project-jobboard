<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800">All Jobs</h1>
    </x-slot>
    <div class="py-12">
        <div class="max-w-8xl mx-auto sm:px-3 lg:px-3">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('jobs.create') }}" 
                class="text-blue-900 hover:underline font-semibold text-xl">Create New</a> <br> <br>
                <form action="{{ route('jobs.search') }}"method="GET">
                    <input type="text" name="keywords" placeholder="keywords..." value="{{ request('keywords') }}">
                    <input type="text"name="location"placeholder="location..."value="{{ request('location') }}">
                    <button type="submit" 
                    class="text-blue-600 font-semibold text-xl">  Search For Jobs</button> <br> <br>
                </form>
                @foreach($jobs as $job)
                    <h3 class="font-semibold text-lg">Job-Title: {{ $job->{'title'} }}</h3>
                    <p class="text-gray-600">Requirements : {{ $job->requirements }}</p>
                    <p class="text-gray-600">Location: {{ $job->{'location'} }}</p> 
                    <p class="text-gray-600">Description: {{ $job->{'description'} }}</p> 
                    <p class="text-gray-600">Work Type: {{ $job->{'work-type'} }}</p> 
                    <p class="text-gray-600">Salary Range: {{ $job->{'salary-range'} }}$</p>
                    <div class="mt-2">
                                    <a href="{{ route('jobs.show',$job->id) }}" 
                                    class="text-blue-500 hover:underline">View Details</a> <br>
                                    <a href="{{ route('jobs.edit',$job->id) }}"
                                    class="text-blue-500 hover:underline">Edit</a>
                                </div>
                                <td>

    @if($job->status === 'pending')
    <form action="{{ route('jobs.approve', $job->id) }}" method="POST">
        @csrf
        @method('PUT')
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Approve</button>
    </form>
    <form action="{{ route('jobs.reject', $job->id) }}" method="POST">
        @csrf
        @method('PUT')
        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">Reject</button>
    
</form>
@else
    <span class="text-gray-500">{{ ucfirst($job->status) }}</span>
    
    <span class="badge bg-{{ $job->status === 'approved' ? 'green' : ($job->status === 'rejected' ? 'red' : 'yellow') }}-500">{{ ucfirst($job->status) }}</span>
    @endif
</td>
                        @endforeach
    </div>
             </div>
        </div>

    </div>
</x-app-layout>