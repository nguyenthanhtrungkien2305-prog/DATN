@extends('layouts.app') 

@section('content')
<div class="order-container">
    
    <div class="stepper-container">
        <div class="stepper-line"></div>
        <div class="step active">
            <div class="circle">1</div><span>Chọn Món</span>
        </div>
        <div class="step">
            <div class="circle">2</div><span>Tùy Chọn</span>
        </div>
        <div class="step">
            <div class="circle">3</div><span>Kiểm Tra</span>
        </div>
        <div class="step">
            <div class="circle">4</div><span>Hoàn Tất</span>
        </div>
    </div>
    <form action="{{ route('order.store') }}" method="POST" id="order-form">
        @csrf
        <div class="main-layout flex">
            
            <div class="left-column">
                <div class="filter-group">
                    <select name="category_id" id="category-select">
                        <option value="">--- Chọn Danh Mục ---</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <input type="text" id="search-product" placeholder="🔍 Nhập tên đồ uống...">
                </div>

                <div class="product-list" style="height: 280px;"> 
                    @foreach($products as $product)
                        <div class="product-item">
                            <span>{{ $product->name }} <br><small style="color:gray">{{ number_format($product->price) }}đ</small></span>
                            <button type="button" class="add-btn" onclick="openToppingModal('{{ $product->id }}', '{{ $product->name }}', {{ $product->price }})">+</button>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="right-column">
                <h3 style="text-align: center; margin-top: 0;">Thông Tin Chọn món</h3>
                
                <input type="text" name="customer_name" placeholder="Họ và tên của bạn" required>
                <input type="text" name="phone" placeholder="Số điện thoại liên hệ">

                <ul id="selected-items-list" style="height: 150px;"></ul> 

                <div class="total-section" style="display:flex; justify-content: space-between; font-weight:bold; margin-bottom: 15px;">
                    <label>TỔNG CỘNG</label>
                    <span id="total-price-text" style="color: #8c5a42; font-size: 18px;">0 đ</span>
                    <input type="hidden" id="total-price-input" name="total_price" value="0">
                </div>

                <button type="submit" class="submit-btn" style="background: #354e41; color: white; border: none;">XÁC NHẬN ĐẶT MÓN</button>
            </div>
            
        </div>
    </form>
</div>

<div class="modal-overlay" id="topping-modal">
    <div class="modal-content">
        <div class="modal-header" id="modal-title">Chọn Topping</div>
        
        <div class="topping-grid" style="max-height: 200px;">
            @foreach($toppings as $topping)
                <label class="topping-item" style="display:flex; flex-direction:column; align-items:center;">
                    <input type="checkbox" class="modal-topping-cb" data-name="{{ $topping->name }}" data-price="{{ $topping->price }}">
                    <span>{{ $topping->name }}</span>
                    <small>+{{ number_format($topping->price) }}đ</small>
                </label>
            @endforeach
        </div>

        <div class="modal-actions">
            <button type="button" class="btn-cancel" onclick="closeModal()">Hủy</button>
            <button type="button" class="btn-confirm" onclick="confirmProductWithTopping()">Thêm vào đơn</button>
        </div>
    </div>
</div>

<script>
    let currentTotal = 0;
    let tempProduct = null; 

    function openToppingModal(id, name, price) {
        tempProduct = { id: id, name: name, price: price };
        document.getElementById('modal-title').innerText = "Topping cho: " + name;
        document.querySelectorAll('.modal-topping-cb').forEach(cb => cb.checked = false);
        document.getElementById('topping-modal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('topping-modal').style.display = 'none';
        tempProduct = null;
    }

    function confirmProductWithTopping() {
        let toppingNames = [];
        let toppingTotalPrice = 0;

        document.querySelectorAll('.modal-topping-cb:checked').forEach(cb => {
            toppingNames.push(cb.getAttribute('data-name'));
            toppingTotalPrice += parseFloat(cb.getAttribute('data-price'));
        });

        let finalPrice = tempProduct.price + toppingTotalPrice;
        let displayName = tempProduct.name;
        
        if (toppingNames.length > 0) {
            displayName += `<br><small style="color:#888;">(+ ${toppingNames.join(', ')})</small>`;
        }

        // Thêm vào giao diện cột phải (Đã bổ sung nút Xóa)
        const list = document.getElementById('selected-items-list');
        list.innerHTML += `<li>
            <div>${displayName}</div> 
            <div style="display:flex; align-items:center;">
                <strong>${finalPrice.toLocaleString('vi-VN')}đ</strong>
                <button type="button" class="remove-btn" title="Xóa món này" onclick="removeProduct(this, ${finalPrice})">✕</button>
            </div>
        </li>`;
        
        updateTotal(finalPrice);
        closeModal();
    }

    function updateTotal(amount) {
        currentTotal += amount;
        document.getElementById('total-price-text').innerText = currentTotal.toLocaleString('vi-VN') + ' đ';
        document.getElementById('total-price-input').value = currentTotal;
    }

    document.getElementById('search-product').addEventListener('input', function() {
        let keyword = this.value.toLowerCase(); 
        let products = document.querySelectorAll('.product-item'); 
        products.forEach(function(item) {
            let productName = item.querySelector('span').innerText.toLowerCase();
            if(productName.includes(keyword)) {
                item.style.display = 'flex'; 
            } else {
                item.style.display = 'none'; 
            }
        });
    });
    // 5. Hàm Xóa món khỏi đơn hàng
    function removeProduct(buttonElement, itemPrice) {
        // Trừ tiền của món đó khỏi tổng tiền
        updateTotal(-itemPrice);
        
        // Tìm thẻ <li> chứa nút bấm này và xóa nó khỏi giao diện
        buttonElement.closest('li').remove();
    }
</script>
@endsection