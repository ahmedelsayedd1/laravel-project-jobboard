@extends('layouts.app')

@section('content')
<form action="{{ route('categories.store') }}" method="POST">
    @csrf
 <div>
    <h1>Create New Category</h1>
 </div>
 <div>
    <label>Name :</label>
    <input type="text" name="name">
 </div>
 <div>
    <label>description</label>
    <input type="text" name="description">
 </div>
 <div>
    <button type="submit">Create</button>
 </div>
</form>
@endsection