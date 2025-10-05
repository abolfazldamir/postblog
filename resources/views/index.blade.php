<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پست‌ها</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- هدر -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">لوگو یا عنوان سایت</a>
        @if($user)
            <div>
                سلام {{$user->name}}
            </div>
        @endif
        <div class="ms-auto">
            @if(!$user)
                <a href="{{route('auth.login')}}" class="btn btn-outline-primary me-2">ورود</a>
                <a href="{{route('auth.register')}}" class="btn btn-primary">ثبت‌نام</a>
            @else
                <a href="{{route('own.index')}}" class="btn btn-info me-2">مدیریت پست ها</a>
                <a href="{{route('post.create')}}" class="btn btn-primary me-2">پست جدید</a>
                <a href="{{route('auth.logout')}}" class="btn btn-outline-primary me-2">خروج</a>
            @endif
        </div>
    </div>
</nav>

<!-- محتوا -->
<div class="container mt-5">
    <h1 class="mb-4">پست‌ها</h1>

    <!-- فرم جستجو -->
    <form action="{{ route('index') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="جستجو در پست‌ها..." value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit">جستجو</button>
        </div>
    </form>

    @foreach($posts as $post)
        <div class="card mb-4 shadow-sm">
            @if($post->image)
                <img src="{{ $post->image }}" class="card-img-top" alt="عکس پست" style="width: 800px; height: 300px">
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $post->title }}</h5>
                <p class="card-text">{{ $post->body }}</p>
                <p class="text-muted mb-0">تاریخ انتشار: {{ $post->created_at }}</p>
            </div>
        </div>
    @endforeach

    <div class="d-flex justify-content-center mt-4">
        {{ $posts->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
