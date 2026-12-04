@extends('layouts.app')

@section('title', 'Add New Book')

@section('heading', 'Add New Book')

@section('content')

<div class="card">

    <h2>Book Information</h2>
    <p>Enter the details of the new book.</p>

    <form action="{{ route('books.store') }}" method="POST">

        @csrf

        <label>Book Title</label>
        <input type="text" name="title" value="{{ old('title') }}" placeholder="Enter book title">
        @error('title') <div class="error">{{ $message }}</div> @enderror

        <label>Author</label>
        <input type="text" name="author" value="{{ old('author') }}" placeholder="Enter author's name">
        @error('author') <div class="error">{{ $message }}</div> @enderror

        <label>Category</label>
        <select name="category">
            <option value="">Select Category</option>
            @foreach(['Fiction', 'Nonfiction', 'Academic', "Children's Books"] as $category)
                <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        @error('category') <div class="error">{{ $message }}</div> @enderror

        <label>Unit Price (₱)</label>
        <input type="number" name="unit_price" step="0.01" min="0" value="{{ old('unit_price') }}" placeholder="0.00">
        @error('unit_price') <div class="error">{{ $message }}</div> @enderror

        <label>Description</label>
        <textarea name="description" rows="4" placeholder="Enter book description">{{ old('description') }}</textarea>
        @error('description') <div class="error">{{ $message }}</div> @enderror

        <label>Availability Status</label>
        <select name="availability_status">
            <option value="">Select Status</option>
            <option value="Available" {{ old('availability_status') == 'Available' ? 'selected' : '' }}>Available</option>
            <option value="Unavailable" {{ old('availability_status') == 'Unavailable' ? 'selected' : '' }}>Unavailable</option>
        </select>
        @error('availability_status') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn">Save Book</button>

        <a href="{{ route('books.index') }}" class="btn btn-secondary">
            Cancel
        </a>

    </form>

</div>

@endsection
