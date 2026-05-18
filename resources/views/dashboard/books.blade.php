<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Kho sách - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .table-container { background: white; border-radius: 10px; padding: 20px; shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .sort-link { color: white; text-decoration: none; display: flex; align-items: center; gap: 5px; }
        .sort-link:hover { color: #adb5bd; }
        .stock-input { width: 80px !important; }
        .badge-discount { font-size: 0.75rem; vertical-align: middle; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-uppercase fw-bold text-dark">Quản lý Kho hàng & Khuyến mãi</h2>
        <a href="/" class="btn btn-outline-secondary"><i class="bi bi-house"></i> Về Trang Chủ</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title fw-bold mb-3"><i class="bi bi-percent me-2"></i>Chương trình khuyến mãi</h5>
            <form id="bulk-discount-form" action="{{ route('books.applyDiscount') }}" method="POST">
                @csrf
                <div class="row align-items-end g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Mức giảm giá (%)</label>
                        <input type="number" name="discount_value" class="form-control" placeholder="Ví dụ: 15" min="0" max="100" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-lightning-charge"></i> Áp dụng cho mục đã chọn
                        </button>
                    </div>
                    <div class="col-md-5 text-end text-muted small italic">
                        * Tích chọn các sách trong bảng dưới đây để áp dụng giảm giá.
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="table-container shadow-sm">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th width="40"><input type="checkbox" id="selectAll" class="form-check-input"></th>
                    <th>Tên sách</th>
                    
                    <th width="150">
                        @php
                            $newSortDir = ($sortBy == 'sold_count' && $sortDir == 'desc') ? 'asc' : 'desc';
                        @endphp
                        <a href="{{ request()->fullUrlWithQuery(['sort_by' => 'sold_count', 'sort_dir' => $newSortDir]) }}" class="sort-link">
                            Lượt bán
                            @if($sortBy == 'sold_count')
                                <i class="bi bi-sort-numeric-{{ $sortDir == 'desc' ? 'down' : 'up' }}"></i>
                            @else
                                <i class="bi bi-arrow-down-up small opacity-50"></i>
                            @endif
                        </a>
                    </th>

                    <th>Giá niêm yết</th>
                    <th width="220">Số lượng tồn kho</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                <tr>
                    <td>
                        <input type="checkbox" name="product_ids[]" value="{{ $book->id }}" form="bulk-discount-form" class="form-check-input">
                    </td>
                    <td>
                        <div class="fw-bold">{{ $book->title }}</div>
                        <div class="text-muted small">Tác giả: {{ $book->author }}</div>
                    </td>
                    <td class="text-primary fw-bold">{{ number_format($book->sold_count) }}</td>
                    <td>
                        @if($book->discount > 0)
                            <div class="text-muted text-decoration-line-through small">{{ number_format($book->price) }}</div>
                            <div class="text-danger fw-bold">
                                {{ number_format($book->price * (1 - $book->discount / 100)) }} đ
                                <span class="badge bg-danger badge-discount">-{{ $book->discount }}%</span>
                            </div>
                        @else
                            <div class="fw-bold">{{ number_format($book->price) }} đ</div>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('books.updateStock', $book->id) }}" method="POST" class="d-flex gap-2">
                            @csrf
                            <input type="number" name="stock" value="{{ $book->stock }}" 
                                   class="form-control form-control-sm stock-input @if($book->stock < 5) border-danger text-danger fw-bold @endif" 
                                   min="0">
                            <button type="submit" class="btn btn-sm btn-success">Lưu</button>
                            
                            @if($book->stock < 5)
                                <span class="text-danger p-1" title="Sắp hết hàng!">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </span>
                            @endif
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    // Xử lý Checkbox "Chọn tất cả"
    document.getElementById('selectAll').onclick = function() {
        let checkboxes = document.getElementsByName('product_ids[]');
        for (let checkbox of checkboxes) {
            checkbox.checked = this.checked;
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>