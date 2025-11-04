@extends('layouts.app')

@section('content')
<h2>Books List</h2>
<a href="{{ route('books.create') }}" class="btn btn-primary mb-3">Add Book</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Title</th><th>Author</th><th>Genre</th><th>Pages</th><th>ISBN</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
        <tr>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->genre }}</td>
            <td>{{ $book->pages }}</td>
            <td>{{ $book->isbn }}</td>
            <td>
                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this book?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
