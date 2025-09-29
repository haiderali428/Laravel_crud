<!DOCTYPE html>
<html>

<head>
    <title>Books CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">
    <div class="mb-3">
        <h2>Books Management</h2>
        <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">Home</a>
        <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm">Add Book</a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">{{ $message }}</div>
    @endif

    @yield('content')
</body>

</html>
