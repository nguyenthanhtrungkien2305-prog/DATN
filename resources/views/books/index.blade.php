<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách Sách - ChillChill</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .book-card { transition: transform 0.2s; height: 100%; position: relative; }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .book-img { height: 250px; object-fit: cover; }
        .discount-badge { position: absolute; top: 10px; right: 10px; z-index: 2; }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <h2 class="text-center mb-5 text-uppercase fw-bold text-primary">Thư viện Sách ChillChill</h2>
        
        <div class="row g-4">
            @foreach($books as $book)
            <div class="col-md-3">
                <div class="card book-card border-0 shadow-sm">
                    @if($book->discount > 0)
                        <span class="badge bg-danger discount-badge">-{{ $book->discount }}%</span>
                    @endif

                    @if($book->stock <= 0)
                        <span class="badge bg-secondary position-absolute top-50 start-50 translate-middle p-2" style="z-index: 2; font-size: 1rem; opacity: 0.9;">Hết hàng</span>
                        <img src="{{ $book->image }}" class="card-img-top book-img" style="opacity: 0.5;" alt="{{ $book->title }}">
                    @else
                        <img src="{{ $book->image }}" class="card-img-top book-img" alt="{{ $book->title }}">
                    @endif

                    <div class="card-body">
                        <span class="badge bg-info text-dark mb-2">{{ $book->category->name ?? 'Không xác định' }}</span>
                        <h5 class="card-title text-truncate" title="{{ $book->title }}">{{ $book->title }}</h5>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <p class="card-text text-muted small mb-0">Tác giả: {{ $book->author }}</p>
                            <small class="text-primary fw-bold">{{ number_format($book->sold_count) }} đã bán</small>
                        </div>
                        
                        @if($book->discount > 0)
                            @php 
                                $final_price = $book->price - ($book->price * $book->discount / 100); 
                            @endphp
                            <div class="d-flex flex-column">
                                <small class="text-muted text-decoration-line-through">{{ number_format($book->price) }} VNĐ</small>
                                <h6 class="text-danger fw-bold mb-0">{{ number_format($final_price) }} VNĐ</h6>
                            </div>
                        @else
                            <div class="d-flex flex-column justify-content-end" style="height: 40px;">
                                <h6 class="text-danger fw-bold mb-0">{{ number_format($book->price) }} VNĐ</h6>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer bg-white border-0 pb-3">
                        @if($book->stock <= 0)
                            <button class="btn btn-outline-secondary btn-sm w-100" disabled>Tạm hết hàng</button>
                        @else
                            <button class="btn btn-outline-primary btn-sm w-100">Xem chi tiết</button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>