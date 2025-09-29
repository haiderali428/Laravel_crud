@extends('layout')

@section('content')
    <h4>Edit Book</h4>
    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Title:</label>
            <input type="text" name="title" value="{{ $book->title }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Author:</label>
            <input type="text" name="author" value="{{ $book->author }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description:</label>
            <textarea name="description" class="form-control">{{ $book->description }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
    </form>
@endsection
