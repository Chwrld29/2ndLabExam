@extends('layouts.app')
@section('content')
<h2>Issue Book</h2>
<form action="{{ route('issuances.store') }}" method="POST">
  @csrf
  <div class="mb-3">
    <label>Book</label>
    <select name="book_id" class="form-control" required>
      <option value="">--Select book--</option>
      @foreach($books as $b)
        <option value="{{ $b->id }}">{{ $b->title }} ({{ $b->author }})</option>
      @endforeach
    </select>
  </div>
  <div class="mb-3">
    <label>Member</label>
    <select name="member_id" class="form-control" required>
      <option value="">--Select member--</option>
      @foreach($members as $m)
        <option value="{{ $m->id }}">{{ $m->name }}</option>
      @endforeach
    </select>
  </div>
  <div class="mb-3"><label>Due Date</label><input name="due_at" type="date" class="form-control"></div>
  <button class="btn btn-primary">Issue</button>
  <a href="{{ route('issuances.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
