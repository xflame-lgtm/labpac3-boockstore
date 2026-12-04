@extends('layouts.app')

@section('title', 'Book Inventory')

@section('heading', 'Book Inventory')

@section('content')

<div class="card">

    <div style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h2>All Books</h2>
            <p>Manage your bookstore inventory.</p>
        </div>

        <a href="{{ route('books.create') }}" class="btn">
            + Add New Book
        </a>
    </div>

    @if($books->count() > 0)

        <table>
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Availability</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category }}</td>
                        <td>₱{{ number_format($book->unit_price, 2) }}</td>

                        <td>
                            <span class="status {{ $book->availability_status == 'Unavailable' ? 'unavailable' : '' }}">
                                {{ $book->availability_status }}
                            </span>
                        </td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('books.show', $book) }}" class="btn">View</a>

                                <a href="{{ route('books.edit', $book) }}" class="btn btn-secondary">Edit</a>

                                <form action="{{ route('books.destroy', $book) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this book?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else

        <p>No books found. Click Add New Book to get started.</p>

    @endif

</div>

@endsection
