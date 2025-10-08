<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 8 Framework</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Lab 8</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('products.index') }}">Sản phẩm</a>
                <a class="nav-link" href="{{ route('students.index') }}">Sinh viên</a>
                <a class="nav-link" href="{{ route('profiles.index') }}">Profiles</a>
                <div class="dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Bài tập 08</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('products.expensive') }}">Sản phẩm đắt</a></li>
                        <li><a class="dropdown-item" href="{{ route('categories.count') }}">Đếm sản phẩm</a></li>
                        <li><a class="dropdown-item" href="{{ route('students.count') }}">Đếm môn học</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>