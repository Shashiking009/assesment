<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>College Exam Portal</title>
    <meta name="viewport" content="width=1366, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-width: 1200px; background: #f6f8fb; }
        .sidebar { min-height: calc(100vh - 56px); }
        .question-palette button { width: 40px; margin: 4px; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand" href="{{ route('home') }}">College Exam Portal</a>
    <div class="ms-auto text-white">{{ auth()->user()->name ?? 'Guest' }}</div>
</nav>
<div class="container-fluid py-4">
    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @yield('content')
</div>
</body>
</html>
