<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Truy cập bị từ chối</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <h1 class="display-1 text-muted">403</h1>
                <h2>Truy cập bị từ chối</h2>
                <p class="lead">Bạn không có quyền truy cập trang này.</p>
                <a href="{{ url('/') }}" class="btn btn-primary">Về trang chủ</a>
            </div>
        </div>
    </div>
</body>
</html>