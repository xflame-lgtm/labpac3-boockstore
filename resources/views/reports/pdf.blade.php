<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Book Inventory Report</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        h2 {
            text-align: center;
            color: #243447;
        }

        p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #243447;
            color: white;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
        }
    </style>
</head>

<body>

    <h2>BOOKSTORE INVENTORY REPORT</h2>

    <p>Book Inventory Management System</p>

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
            @forelse($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category }}</td>
                    <td>PHP {{ number_format($book->unit_price, 2) }}</td>
                    <td>{{ $book->availability_status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No matching books found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Books: {{ $books->count() }}
    </div>

</body>
</html>
