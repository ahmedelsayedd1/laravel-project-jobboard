<td>
    @if($job->status === 'pending')
    <form action="{{ route('jobs.approve', $job->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Approve</button>
    </form>
    <form action="{{ route('jobs.reject', $job->id) }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">Reject</button>
    
</form>
@else
    <span class="text-gray-500">{{ ucfirst($job->status) }}</span>
    @endif
    <span class="badge bg-{{ $job->status === 'approved' ? 'green' : ($job->status === 'rejected' ? 'red' : 'yellow') }}-500">{{ ucfirst($job->status) }}</span>
    @endif
</td>