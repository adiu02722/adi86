<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Aplikasi Aktivitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #f8f5f0;">

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #6d4c41;">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('admin.users.index') }}">Admin Panel</a>
        <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
    </form>
    </div>
</nav>

<div class="py-4">
    @yield('content')
</div>

</body>
</html>
