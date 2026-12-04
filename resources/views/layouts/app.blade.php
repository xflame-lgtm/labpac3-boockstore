
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Bookstore Inventory')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f7f5f0;
        }

        .sidebar {
            width: 230px;
            background: #243447;
            color: white;
            height: 100vh;
            position: fixed;
            padding: 25px 18px;
            box-sizing: border-box;
        }

        .sidebar h2 {
            color: #f4bd78;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 8px;
        }

        .sidebar a:hover {
            background: #3b5068;
        }

        .main {
            margin-left: 230px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .btn {
            display: inline-block;
            background: #b66b36;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #925329;
        }

        .btn-secondary {
            background: #64748b;
        }

        .btn-danger {
            background: #dc4444;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f5f2ed;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-top: 7px;
            margin-bottom: 17px;
            box-sizing: border-box;
        }

        label {
            font-weight: bold;
        }

        .alert {
            padding: 12px;
            background: #d9f5df;
            color: #246b35;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 12px;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            background: #e0f2e9;
            color: #24734a;
        }

        .unavailable {
            background: #fee2e2;
            color: #b91c1c;
        }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>📚 Bookstore</h2>

    <a href="{{ route('books.index') }}">📖 Book Inventory</a>
    <a href="{{ route('reports.index') }}">📊 Reports</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">
            Logout
        </button>
    </form>
</div>

<div class="main">

    <div class="topbar">
        <h2>@yield('heading', 'Dashboard')</h2>

        <span>
            Welcome, {{ Auth::user()->name }}
        </span>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>
