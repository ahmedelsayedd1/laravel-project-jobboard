@if(session('success'))
<div class="alert alert-success">{{ session('success')}}</div>
@endif
<form action="{{ route('jobs.apply', $job) }}" method="POST" enctype="multipart/form-data">
@csrf
<div>
<label>Name:</label>
<input type="text" name="candidate-name" 
value="{{ old('candidate-name', auth()->user()->name ?? '') }}" required>
@error('candidate-name') <div>{{ $message }}</div> @enderror
</div>

<div>
<label>Email</label>
<input type="email" name="candidate-email" 
value="{{ old('candidate-email', auth->user()->email ?? '') }}"required>
@error('candidate-email') <div>{{ $message }}</div> @enderror 
</div>

<div>
<label>Resume (pdf/doc)</label>
<input type="file" name="resume" accept=".pdf,.doc,.docx" required>
@error('resume') <div>{{ $message }}</div> @enderror
</div>

<div>
<label>cover-letter</label>
<textarea name="cover-letter" >{{ old('cover-letter')}}</textarea>
</div>

<button type="submit" class="btn btn-primary">APPLY</button>
</form>


