@extends('layouts.app')

@section('content')
<h2>Issued Books</h2>
<a href="{{ route('issuances.create') }}" class="btn btn-primary mb-3">Issue a Book</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Book</th><th>Member</th><th>Status</th><th>Issued Date</th><th>Return Date</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($issuances as $issue)
        <tr>
            <td>{{ $issue->book->title }}</td>
            <td>{{ $issue->member->name }}</td>
            <td>{{ $issue->status }}</td>
            <td>{{ $issue->issued_at }}</td>
            <td>{{ $issue->returned_at }}</td>
            <td>
                <a href="{{ route('issuances.edit', $issue->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('issuances.destroy', $issue->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
