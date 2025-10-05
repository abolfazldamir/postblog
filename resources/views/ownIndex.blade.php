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
                <a href="{{route('index')}}" class="btn btn-info me-2">صفحه اصلی</a>
                <a href="{{route('post.create')}}" class="btn btn-primary me-2">پست جدید</a>
                <a href="{{route('auth.logout')}}" class="btn btn-outline-primary me-2">خروج</a>
            @endif
        </div>
    </div>
</nav>

<!-- محتوا -->
<div class="container mt-5">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
        </div>
    @endif

    <!-- ✅ نمایش خطاها -->
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>خطا در فرم:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
        </div>
    @endif

    <h1 class="mb-4"> مدیریت پست‌ها</h1>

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

                <div class="mt-3">
                    <!-- دکمه‌ها -->
                    <button class="btn btn-info me-2" data-bs-toggle="modal" data-bs-target="#editModal{{$post->id}}">ویرایش</button>
                    <button class="btn btn-danger me-2" data-bs-toggle="modal" data-bs-target="#deleteModal{{$post->id}}">حذف</button>
                    <button class="btn btn-warning me-2" data-bs-toggle="modal" data-bs-target="#statusModal{{$post->id}}">
                        {{ $post->is_published ? 'فعال' : 'غیرفعال' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal ویرایش -->
        <div class="modal fade" id="editModal{{$post->id}}" tabindex="-1" aria-labelledby="editModalLabel{{$post->id}}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('post.update', $post->id) }}" method="POST"  enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title" id="editModalLabel{{$post->id}}">ویرایش پست</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">عنوان</label>
                                <input type="text" name="title" class="form-control" value="{{ $post->title }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">متن پست</label>
                                <textarea name="body" class="form-control" rows="4" required>{{ $post->body }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">تصویر</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button>
                            <button type="submit" class="btn btn-info">ذخیره تغییرات</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal حذف -->
        <div class="modal fade" id="deleteModal{{$post->id}}" tabindex="-1" aria-labelledby="deleteModalLabel{{$post->id}}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{route('post.delete',$post->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="deleteModalLabel{{$post->id}}">حذف پست</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="بستن"></button>
                        </div>
                        <div class="modal-body">
                            آیا مطمئن هستید می‌خواهید پست <strong>{{ $post->title }}</strong> را حذف کنید؟
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                            <button type="submit" class="btn btn-danger">بله، حذف شود</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal تغییر وضعیت -->
        <div class="modal fade" id="statusModal{{$post->id}}" tabindex="-1" aria-labelledby="statusModalLabel{{$post->id}}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{route('post.toggleStatus',$post->id)}}" method="POST">
                        @csrf
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title" id="statusModalLabel{{$post->id}}">تغییر وضعیت پست</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button>
                        </div>
                        <div class="modal-body">
                            آیا می‌خواهید وضعیت پست <strong>{{ $post->title }}</strong> را تغییر دهید؟
                            <div class="mt-3 alert alert-info">
                                وضعیت فعلی: <strong>{{ $post->is_published ? 'فعال' : 'غیرفعال' }}</strong>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                            <button type="submit" class="btn btn-warning">تغییر وضعیت</button>
                        </div>
                    </form>
                </div>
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
