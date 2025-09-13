<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Product Management</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 900px; margin: auto; }
        .top { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
        table { width:100%; border-collapse: collapse; }
        table th, table td { border:1px solid #ccc; padding:8px; text-align:left; }
        .alert { padding:10px; background:#e0ffe0; margin-bottom:10px; }
        .error { padding:10px; background:#ffe0e0; margin-bottom:10px; }
        a.button { background:#28a745; color:white; padding:6px 10px; text-decoration:none; border-radius:4px; }
    </style>
</head>
<body>
<div class="container">
    <div class="top">
        <h1>Product Management</h1>
        <div>
            <a href="{{ route('products.index') }}">List</a> |
            <a href="{{ route('products.create') }}">Add New</a> |
            <a href="{{ route('products.report') }}">Report</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>
