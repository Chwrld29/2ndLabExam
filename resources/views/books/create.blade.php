@extends('layouts.app')
@section('content')
<h2>Add Book</h2>
<form method="POST" action="{{ route('books.store') }}">
  @csrf
  <div class="mb-3">
    <label>Title</label>
    <input name="title" class="form-control" value="{{ old('title') }}" required>
  </div>
  <div class="mb-3">
    <label>Author</label>
    <input name="author" class="form-control" value="{{ old('author') }}" required>
  </div>
  <div class="mb-3">
    <label>Genre</label>
    <input name="genre" class="form-control" value="{{ old('genre') }}">
  </div>
  <div class="mb-3">
    <label>Pages</label>
    <input name="pages" type="number" class="form-control" value="{{ old('pages') }}">
  </div>
  <div class="mb-3">
    <label>ISBN</label>
    <input name="isbn" class="form-control" value="{{ old('isbn') }}">
  </div>
  <button class="btn btn-primary">Save</button>
  <a href="{{ route('books.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
