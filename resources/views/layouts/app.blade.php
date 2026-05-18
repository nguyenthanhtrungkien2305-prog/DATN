<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Điểm Cộng Coffee - Đặt Đồ Uống</title>
    <style>
        /* 1. Đưa toàn bộ giao diện ra chính giữa màn hình */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #fcf9f5; 
            color: #5c3a21; 
            margin: 0;
            min-height: 100vh; /* Chiều cao tối thiểu 100% màn hình */
            display: flex;
            justify-content: center; /* Căn giữa ngang */
            align-items: center; /* Căn giữa dọc */
            padding: 20px;
            box-sizing: border-box;
        }

        /* 2. Khung viền ngoài cùng */
        .order-container {
            width: 100%;
            max-width: 1000px;
            background: #fff;
            border: 2px solid #8c5a42;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* 3. Chia 2 cột Trái/Phải */
        .main-layout { display: flex; gap: 30px; }
        .left-column { flex: 2; }
        .right-column { flex: 1; border-left: 2px solid #efe4d8; padding-left: 20px; }

        /* 4. Nhóm ô Tìm kiếm và Chọn loại sản phẩm */
        /* 4. Nhóm ô Tìm kiếm và Chọn loại sản phẩm */
.filter-group { display: flex; gap: 15px; margin-bottom: 15px; }
.filter-group select, .filter-group input { 
    flex: 1; 
    width: 50%; /* Ép chia đều chính xác 50% */
    margin-bottom: 0; 
    padding: 10px; 
    border: 1px solid #ccc; 
    border-radius: 4px; 
    box-sizing: border-box; /* Giữ padding không làm phình kích thước */
    height: 42px; /* Chốt cứng chiều cao cho 2 ô bằng nhau */
}
        input[type="text"] { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; box-sizing: border-box; border-radius: 4px; }

        /* 5. Khung Danh sách sản phẩm (Giới hạn 3 món ~ 150px) */
        .product-list {
    height: 150px; /* SỬA Ở ĐÂY: Thay max-height thành height */
    overflow-y: auto;
    padding-right: 10px;
    border: 1px solid #efe4d8;
    border-radius: 8px;
    padding: 10px;
    background-color: #fffaf5;
    margin-bottom: 15px;
}
        .product-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 10px; border: 1px solid #ddd; margin-bottom: 8px; background-color: #fff;
        }
        .add-btn { background: none; border: 1px solid #ccc; padding: 5px 15px; cursor: pointer; border-radius: 4px; }
        .add-btn:hover { background-color: #efe4d8; }

        /* 6. Khung Topping */
        .topping-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); 
            gap: 10px; 
            max-height: 180px; 
            overflow-y: auto; 
            padding-right: 5px; 
        }
        .topping-item { border: 1px solid #ccc; padding: 10px; text-align: center; cursor: pointer; font-size: 12px; background-color: #fff; border-radius: 4px;}

        /* 7. Khung Đơn hàng đã chọn bên cột phải */
        /* 7. Khung Đơn hàng đã chọn bên cột phải (Khóa cứng 120px) */
#selected-items-list {
    height: 120px; /* SỬA Ở ĐÂY: Thay max-height thành height để khoét sẵn một ô trống */
    overflow-y: auto;  
    padding: 5px 10px;
    margin: 0 0 15px 0;
    list-style: none;
    border: 1px solid #ccc;
    border-radius: 4px;
    background-color: #fffaf5;
}
        #selected-items-list li {
            padding: 8px 0;
            border-bottom: 1px dashed #ccc;
            font-size: 14px;
            display: flex;
            justify-content: space-between;
        }
        #selected-items-list li:last-child { border-bottom: none; }

        /* 8. Nút thanh toán */
        .submit-btn {
            width: 100%; padding: 15px; background: transparent; 
            border: 2px solid #8c5a42; color: #8c5a42; font-weight: bold; cursor: pointer; border-radius: 4px;
        }
        .submit-btn:hover { background: #8c5a42; color: white; }

        /* 9. Làm đẹp Thanh cuộn (Đồng bộ cho Sản phẩm, Topping và Đơn hàng) */
        .product-list::-webkit-scrollbar, 
        .topping-grid::-webkit-scrollbar,
        #selected-items-list::-webkit-scrollbar {
            width: 6px; 
        }
        .product-list::-webkit-scrollbar-track, 
        .topping-grid::-webkit-scrollbar-track,
        #selected-items-list::-webkit-scrollbar-track {
            background: #f1f1f1; 
            border-radius: 10px;
        }
        .product-list::-webkit-scrollbar-thumb, 
        .topping-grid::-webkit-scrollbar-thumb,
        #selected-items-list::-webkit-scrollbar-thumb {
            background: #8c5a42; 
            border-radius: 10px;
        }
        .product-list::-webkit-scrollbar-thumb:hover, 
        .topping-grid::-webkit-scrollbar-thumb:hover,
        #selected-items-list::-webkit-scrollbar-thumb:hover {
            background: #5c3a21; 
        }
        /* --- 10. THANH TIẾN TRÌNH (STEPPER) --- */
.stepper-container { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 30px; position: relative; }
.stepper-line { position: absolute; top: 15px; left: 30px; right: 30px; height: 1px; background: #ddd; z-index: 1; }
.step { display: flex; flex-direction: column; align-items: center; gap: 10px; z-index: 2; background: #fff; padding: 0 10px; }
.step .circle { width: 30px; height: 30px; border-radius: 50%; background: #efe4d8; color: #8c5a42; display: flex; justify-content: center; align-items: center; font-weight: bold; font-size: 14px; }
.step.active .circle { background: #354e41; color: white; } /* Màu xanh lá đậm giống thiết kế của bạn */
.step span { font-size: 11px; font-weight: bold; text-transform: uppercase; color: #888; letter-spacing: 1px; }
.step.active span { color: #354e41; }

/* --- 11. CỬA SỔ POPUP CHỌN TOPPING (MODAL) --- */
.modal-overlay { 
    display: none; /* Ẩn mặc định */
    position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
    background: rgba(0,0,0,0.5); z-index: 1000; 
    justify-content: center; align-items: center; 
}
.modal-content { background: white; padding: 20px; border-radius: 8px; width: 400px; max-width: 90%; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
.modal-header { border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px; font-weight: bold; font-size: 18px; color: #8c5a42; }
.modal-actions { display: flex; gap: 10px; margin-top: 20px; }
.btn-cancel { flex: 1; padding: 10px; background: #f1f1f1; border: none; border-radius: 4px; cursor: pointer; color: #333; }
.btn-confirm { flex: 1; padding: 10px; background: #354e41; border: none; border-radius: 4px; cursor: pointer; color: white; font-weight: bold; }
/* --- NÚT XÓA MÓN BÊN CỘT ĐƠN HÀNG --- */
.remove-btn {
    background: transparent;
    border: none;
    color: #e74c3c; /* Màu đỏ nổi bật */
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    padding: 0 5px;
    margin-left: 10px;
    transition: transform 0.2s;
}
.remove-btn:hover {
    color: #c0392b;
    transform: scale(1.2); /* Phóng to nhẹ khi rê chuột vào */
}
    </style>
</head>
<body>

    @yield('content')

</body>
</html>