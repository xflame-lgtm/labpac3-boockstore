@extends('layouts.app')

@section('title', 'Edit Book')

@section('heading', 'Edit Book')

@section('content')

<div class="card">

    <h2>Update Book Information</h2>

    <form action="{{ route('books.update', $book) }}" method="POST">

        @csrf
        @method('PUT')

        <label>Book Title</label>
        <input type="text" name="title" value="{{ old('title', $book->title) }}">
        @error('title') <div class="error">{{ $message }}</div> @enderror

        <label>Author</label>
        <input type="text" name="author" value="{{ old('author', $book->author) }}">
        @error('author') <div class="error">{{ $message }}</div> @enderror

        <label>Category</label>
        <select name="category">
            @foreach(['Fiction', 'Nonfiction', 'Academic', "Children's Books"] as $category)
                <option value="{{ $category }}" {{ old('category', $book->category) == $category ? 'selected' : '' }}>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        @error('category') <div class="error">{{ $message }}</div> @enderror

        <label>Unit Price (₱)</label>
        <input type="number" name="unit_price" step="0.01" min="0" value="{{ old('unit_price', $book->unit_price) }}">
        @error('unit_price') <div class="error">{{ $message }}</div> @enderror

        <label>Description</label>
        <textarea name="description" rows="4">{{ old('description', $book->description) }}</textarea>
        @error('description') <div class="error">{{ $message }}</div> @enderror

        <label>Availability Status</label>
        <select name="availability_status">
            <option value="Available" {{ old('availability_status', $book->availability_status) == 'Available' ? 'selected' : '' }}>Available</option>
            <option value="Unavailable" {{ old('availability_status', $book->availability_status) == 'Unavailable' ? 'selected' : '' }}>Unavailable</option>
        </select>
        @error('availability_status') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn">Update Book</button>

        <a href="{{ route('books.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
