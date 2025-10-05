<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعداد تلاش‌ها زیاد است</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
<div class="text-center">
    <h1 class="display-4 text-danger">429</h1>
    <h3>تعداد تلاش‌ها زیاد است</h3>
    <p>لطفاً بعد از {{ 60 }} ثانیه دوباره تلاش کنید.</p>
    <a href="{{ url()->previous() }}" class="btn btn-primary mt-3">بازگشت</a>
</div>
</body>
</html>
