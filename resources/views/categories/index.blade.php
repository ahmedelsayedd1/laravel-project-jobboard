@extends('layouts.app')

@section('content')
<div class="container">


<h1>categories</h1> <br> 
<a href="{{ route('categories.create') }}">Create New</a> <br> <br>

<table>
<tr>
    <th>name</th>
    <th>description</th>
    <th>Actions</th>
</tr>
@foreach($categories as $category)
<tr>
    <td>{{ $category->name }}</td>
    <td>{{ $category->description }} </td>
    <td><a href="{{ route('categories.edit',$category) }}" class="btn btn-success">edit</a>
    <form action="{{ route('categories.destroy',$category) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
</td>
</tr>
@endforeach
</table>
</div>
@endsection