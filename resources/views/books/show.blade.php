@extends('layouts.app')
@section('content')
<h2>{{ $book->title }}</h2>
<p><strong>Author:</strong> {{ $book->author }}</p>
<p><strong>Genre:</strong> {{ $book->genre }}</p>
<p><strong>Pages:</strong> {{ $book->pages }}</p>
<p><strong>Status:</strong> {{ ucfirst($book->status) }}</p>

<h4>Issuance history</h4>
@if($book->issuances->count())
  <table class="table">
    <thead><tr><th>Member</th><th>Issued At</th><th>Due At</th><th>Returned At</th><th>Status</th></tr></thead>
    <tbody>
      @foreach($book->issuances as $i)
        <tr>
          <td>{{ $i->member->name }}</td>
          <td>{{ $i->issued_at }}</td>
          <td>{{ $i->due_at }}</td>
          <td>{{ $i->returned_at ?? '-' }}</td>
          <td>{{ ucfirst($i->status) }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
@else
  <p>No issuance records.</p>
@endif
<a href="{{ route('books.index') }}" class="btn btn-secondary">Back</a>
@endsection
