@extends('layouts.app')

@section('title', 'Inventory Reports')

@section('heading', 'Inventory Reports')

@section('content')

<div class="card">

    <h2>Book Inventory Report</h2>
    <p>Filter and review your bookstore inventory.</p>

    <!-- Report Filters -->
    <form action="{{ route('reports.index') }}" method="GET">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">

            <div>
                <label>Filter by Category</label>

                <select name="category">
                    <option value="">All Categories</option>

                    @foreach(['Fiction', 'Nonfiction', 'Academic', "Children's Books"] as $category)

                        <option value="{{ $category }}"
                            {{ request('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div>
                <label>Availability Status</label>

                <select name="availability_status">
                    <option value="">All Statuses</option>

                    <option value="Available"
                        {{ request('availability_status') == 'Available' ? 'selected' : '' }}>
                        Available
                    </option>

                    <option value="Unavailable"
                        {{ request('availability_status') == 'Unavailable' ? 'selected' : '' }}>
                        Unavailable
                    </option>

                </select>
            </div>

        </div>

        <button type="submit" class="btn">
            Apply Filters
        </button>

        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
            Reset Filters
        </a>

    </form>

    <hr>

    <!-- Report Results -->
    <h3>Report Results</h3>
    <div style="display:flex; gap:10px; margin:20px 0;">

    <a href="{{ route('reports.export.pdf', request()->query()) }}"
       class="btn btn-danger">
        Download PDF
    </a>

    <a href="{{ route('reports.export.excel', request()->query()) }}"
       class="btn">
        Download Excel
    </a>

</div>
    <p>
        Total Matching Books: <strong>{{ $books->count() }}</strong>
    </p>

    @if($books->count() > 0)

        <table>

            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Unit Price</th>
                    <th>Availability</th>
                </tr>
            </thead>

            <tbody>

                @foreach($books as $book)

                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category }}</td>

                        <td>
                            ₱{{ number_format($book->unit_price, 2) }}
                        </td>

                        <td>
                            <span class="status {{ $book->availability_status == 'Unavailable' ? 'unavailable' : '' }}">
                                {{ $book->availability_status }}
                            </span>
                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <div style="padding:25px; text-align:center; color:#777;">
            <h3>No Records Found</h3>
            <p>No books match your selected filters.</p>
        </div>

    @endif

</div>

@endsection
