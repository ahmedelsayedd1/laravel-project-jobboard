@extends('layouts.data')
section('content')

<div>
    <h1>Edit Category</h1>

<form action="{{ route('categories.update') }}"method="POST">
@csrf
@method('PUT')
<div>
    <label>Name:</label>
    <input type="text" name="name">
</div>
<div>
    <label>Description:</label>
    <input type="text" name="description">
</div>
<button type="submit">UPDATE</button>
</form>
</div>
@endsection
