@extends('layouts.app')

@section('title', 'Book Details')

@section('heading', 'Book Details')

@section('content')

<div class="card">

    <h2>{{ $book->title }}</h2>

    <p><strong>Author:</strong> {{ $book->author }}</p>

    <p><strong>Category:</strong> {{ $book->category }}</p>

    <p><strong>Unit Price:</strong> ₱{{ number_format($book->unit_price, 2) }}</p>

    <p><strong>Availability:</strong> {{ $book->availability_status }}</p>

    <hr>

    <h3>Description</h3>

    <p>{{ $book->description }}</p>

    <br>

    <a href="{{ route('books.edit', $book) }}" class="btn">
        Edit Book
    </a>

    <a href="{{ route('books.index') }}" class="btn btn-secondary">
        Back to Inventory
    </a>

</div>

@endsection
