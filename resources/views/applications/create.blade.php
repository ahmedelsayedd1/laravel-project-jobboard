<x-app-layout>
    <x-slot name="header">
        <h1 class="font-semibold text-xl text-gray-800 leading-tight">Create New Application</h1>
    </x-slot>

    <div class="py-12">
        <div class="max-w-8xl mx-auto sm:px-3 lg:px-3">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('applications.store') }}"
                method="POST" enctype="multipart/form-data">
                @csrf
                <div>
    <label>Name:</label>
    <input type="text" name="candidate-name" required>
</div>
<div>
<label>Email :</label>
<input type="email" name="candidate-email" required>
</div>
<div>
    <label>Resume :</label>
    <input type="file" name="resume" >
</div>
<div>
    <button type="submit">Save New Application</button>
</div>

</form>
@endsection