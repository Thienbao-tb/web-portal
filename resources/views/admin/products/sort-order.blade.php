@extends('admin.layouts.app')
@section('title', 'Sắp xếp sản phẩm theo danh mục')
@section('styles')
    @include('layouts.head-css')
    <style>
        .sort-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .category-select {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 14px;
            min-width: 300px;
        }

        .category-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .sortable-list {
            list-style: none;
            padding: 0;
            margin: 0;
            min-height: 100px;
        }

        .sortable-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            margin-bottom: 4px;
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            cursor: grab;
            transition: all 0.2s;
            user-select: none;
        }

        .sortable-item:hover {
            background: #f0f4ff;
            border-color: #667eea;
        }

        .sortable-item:active {
            cursor: grabbing;
        }

        .sortable-item.dragging {
            opacity: 0.5;
            background: #e8ecff;
            border: 2px dashed #667eea;
        }

        .sortable-item .drag-handle {
            color: #adb5bd;
            font-size: 16px;
            flex-shrink: 0;
        }

        .sortable-item .item-order {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }

        .sortable-item .item-info {
            flex: 1;
            min-width: 0;
        }

        .sortable-item .item-name {
            font-weight: 600;
            font-size: 14px;
            color: #212529;
        }

        .sortable-item .item-code {
            font-size: 12px;
            color: #6c757d;
        }

        .sortable-item .item-price {
            font-weight: 600;
            color: #e74c3c;
            font-size: 14px;
            white-space: nowrap;
        }

        .sortable-item .item-brand {
            font-size: 12px;
            color: #6c757d;
            white-space: nowrap;
        }

        .save-btn {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            color: white;
            padding: 10px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }

        .save-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
            color: white;
        }

        .back-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 10px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .product-count-badge {
            background: #667eea;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 16px;
            color: #dee2e6;
        }

        /* Toast */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast-notification {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            border-radius: 10px;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            min-width: 280px;
            max-width: 400px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            animation: toastSlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .toast-notification.toast-out {
            animation: toastSlideOut 0.3s ease-in forwards;
        }

        .toast-notification.toast-success {
            background: linear-gradient(135deg, #28a745, #20c997);
        }

        .toast-notification.toast-error {
            background: linear-gradient(135deg, #dc3545, #e74c3c);
        }

        .toast-notification .toast-icon {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
        }

        .toast-notification .toast-body {
            flex: 1;
        }

        @keyframes toastSlideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes toastSlideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }

            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="sort-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 style="margin: 0;"><i class="fas fa-sort-amount-down me-2"></i>Sắp Xếp Sản Phẩm Theo Danh Mục</h3>
                <a href="{{ route('admin.product.index') }}" class="btn back-btn">
                    <i class="fas fa-arrow-left me-1"></i> Quay lại
                </a>
            </div>

            <div class="d-flex align-items-center gap-3 mb-4">
                <label class="fw-semibold" style="white-space: nowrap;">Chọn danh mục:</label>
                <select id="categorySelect" class="category-select" onchange="loadProductsByCategory()">
                    <option value="">-- Chọn danh mục --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </select>
                <span id="productCountBadge" class="product-count-badge" style="display: none;">0 sản phẩm</span>
                <button class="btn save-btn" id="btnSaveOrder" style="display: none;" onclick="saveSortOrder()">
                    <i class="fas fa-save me-1"></i> Lưu thứ tự
                </button>
            </div>

            <div id="productListContainer">
                <div class="empty-state">
                    <i class="fas fa-hand-pointer d-block"></i>
                    <p class="mb-0">Vui lòng chọn danh mục để sắp xếp sản phẩm</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <div class="toast-container" id="toastContainer"></div>
    <script>
        function showToast(message, type) {
            type = type || 'success';
            var container = document.getElementById('toastContainer');
            var icon = type === 'success' ? 'fa-check' : 'fa-times';

            var toast = document.createElement('div');
            toast.className = 'toast-notification toast-' + type;
            toast.innerHTML =
                '<div class="toast-icon"><i class="fas ' + icon + '"></i></div>' +
                '<div class="toast-body">' + message + '</div>';

            container.appendChild(toast);

            setTimeout(function() {
                if (toast.parentElement) {
                    toast.classList.add('toast-out');
                    setTimeout(function() {
                        toast.remove();
                    }, 300);
                }
            }, 2000);
        }

        let currentProducts = [];

        function loadProductsByCategory() {
            var categoryName = document.getElementById('categorySelect').value;
            var container = document.getElementById('productListContainer');
            var badge = document.getElementById('productCountBadge');
            var saveBtn = document.getElementById('btnSaveOrder');

            if (!categoryName) {
                container.innerHTML =
                    '<div class="empty-state">' +
                    '<i class="fas fa-hand-pointer d-block"></i>' +
                    '<p class="mb-0">Vui lòng chọn danh mục để sắp xếp sản phẩm</p>' +
                    '</div>';
                badge.style.display = 'none';
                saveBtn.style.display = 'none';
                return;
            }

            container.innerHTML =
                '<div class="text-center py-5">' +
                '<div class="spinner-border text-primary" role="status"></div>' +
                '<p class="mt-2 text-muted">Đang tải sản phẩm...</p></div>';

            $.ajax({
                url: '{{ route('admin.product.api.products-by-category') }}',
                type: 'GET',
                data: {
                    category_name: categoryName
                },
                success: function(res) {
                    currentProducts = res.data || [];
                    renderSortableList();
                    badge.textContent = currentProducts.length + ' sản phẩm';
                    badge.style.display = 'inline-block';
                    saveBtn.style.display = currentProducts.length > 0 ? 'inline-block' : 'none';
                },
                error: function() {
                    container.innerHTML =
                        '<div class="text-center py-4 text-danger">Có lỗi xảy ra khi tải dữ liệu</div>';
                    badge.style.display = 'none';
                    saveBtn.style.display = 'none';
                }
            });
        }

        function renderSortableList() {
            var container = document.getElementById('productListContainer');

            if (currentProducts.length === 0) {
                container.innerHTML =
                    '<div class="empty-state">' +
                    '<i class="fas fa-box-open d-block"></i>' +
                    '<p class="mb-0">Không có sản phẩm hiển thị trong danh mục này</p>' +
                    '</div>';
                return;
            }

            var html = '<ul class="sortable-list" id="sortableList">';
            currentProducts.forEach(function(product, index) {
                var price = parseFloat(product.price) || 0;
                var priceFormatted = price === 0 ? '0' : price.toLocaleString('vi-VN');

                html += '<li class="sortable-item" data-id="' + product.id + '">' +
                    '<span class="drag-handle"><i class="fas fa-grip-vertical"></i></span>' +
                    '<span class="item-order">' + (index + 1) + '</span>' +
                    '<div class="item-info">' +
                    '<div class="item-name">' + escapeHtml(product.name || '') + '</div>' +
                    '<div class="item-code">' + escapeHtml(product.code || '') + '</div>' +
                    '</div>' +
                    '<div class="text-end">' +
                    '<div class="item-price">' + priceFormatted + ' đ</div>' +
                    '<div class="item-brand">' + escapeHtml(product.brand_name || '') + ' · ' + escapeHtml(product
                        .unit_name || '') + '</div>' +
                    '</div>' +
                    '</li>';
            });
            html += '</ul>';

            container.innerHTML = html;
            initDragAndDrop();
        }

        function escapeHtml(str) {
            var div = document.createElement('div');
            div.textContent = str;
            return div.innerHTML;
        }

        function updateOrderNumbers() {
            var items = document.querySelectorAll('#sortableList .sortable-item');
            items.forEach(function(item, index) {
                item.querySelector('.item-order').textContent = index + 1;
            });
        }

        // ==================== AUTO SCROLL ====================
        var autoScrollSpeed = 0;
        var autoScrollRAF = null;
        var SCROLL_ZONE = 120; // px from edge to trigger scroll
        var SCROLL_MAX_SPEED = 40; // max px per frame

        function startAutoScroll(clientY) {
            var viewportH = window.innerHeight;
            var distTop = clientY;
            var distBottom = viewportH - clientY;

            if (distTop < SCROLL_ZONE) {
                autoScrollSpeed = -SCROLL_MAX_SPEED * (1 - distTop / SCROLL_ZONE);
            } else if (distBottom < SCROLL_ZONE) {
                autoScrollSpeed = SCROLL_MAX_SPEED * (1 - distBottom / SCROLL_ZONE);
            } else {
                autoScrollSpeed = 0;
            }

            if (autoScrollSpeed !== 0 && !autoScrollRAF) {
                autoScrollRAF = requestAnimationFrame(doAutoScroll);
            }
        }

        function doAutoScroll() {
            if (autoScrollSpeed === 0) {
                autoScrollRAF = null;
                return;
            }
            window.scrollBy(0, autoScrollSpeed);
            autoScrollRAF = requestAnimationFrame(doAutoScroll);
        }

        function stopAutoScroll() {
            autoScrollSpeed = 0;
            if (autoScrollRAF) {
                cancelAnimationFrame(autoScrollRAF);
                autoScrollRAF = null;
            }
        }

        // ==================== DRAG & DROP ====================
        let draggedItem = null;

        function initDragAndDrop() {
            var list = document.getElementById('sortableList');
            if (!list) return;

            var items = list.querySelectorAll('.sortable-item');

            items.forEach(function(item) {
                item.setAttribute('draggable', 'true');

                item.addEventListener('dragstart', function(e) {
                    draggedItem = this;
                    this.classList.add('dragging');
                    e.dataTransfer.effectAllowed = 'move';
                    e.dataTransfer.setData('text/html', this.innerHTML);
                });

                item.addEventListener('dragend', function() {
                    this.classList.remove('dragging');
                    draggedItem = null;
                    stopAutoScroll();
                    document.querySelectorAll('.sortable-item').forEach(function(el) {
                        el.style.borderTop = '';
                        el.style.borderBottom = '';
                    });
                    updateOrderNumbers();
                });

                item.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    e.dataTransfer.dropEffect = 'move';

                    startAutoScroll(e.clientY);

                    if (this === draggedItem) return;

                    var rect = this.getBoundingClientRect();
                    var midY = rect.top + rect.height / 2;

                    document.querySelectorAll('.sortable-item').forEach(function(el) {
                        el.style.borderTop = '';
                        el.style.borderBottom = '';
                    });

                    if (e.clientY < midY) {
                        this.style.borderTop = '3px solid #667eea';
                    } else {
                        this.style.borderBottom = '3px solid #667eea';
                    }
                });

                item.addEventListener('drop', function(e) {
                    e.preventDefault();
                    stopAutoScroll();

                    if (this === draggedItem) return;

                    var rect = this.getBoundingClientRect();
                    var midY = rect.top + rect.height / 2;

                    if (e.clientY < midY) {
                        this.parentNode.insertBefore(draggedItem, this);
                    } else {
                        this.parentNode.insertBefore(draggedItem, this.nextSibling);
                    }

                    this.style.borderTop = '';
                    this.style.borderBottom = '';
                    updateOrderNumbers();
                });

                item.addEventListener('dragleave', function() {
                    this.style.borderTop = '';
                    this.style.borderBottom = '';
                });
            });

            // Auto-scroll when dragging near viewport edges (covers gaps between items)
            document.addEventListener('dragover', function(e) {
                if (draggedItem) {
                    startAutoScroll(e.clientY);
                }
            });

            // Touch support for mobile
            initTouchDragAndDrop(list);
        }

        function initTouchDragAndDrop(list) {
            var touchItem = null;
            var touchClone = null;
            var touchStartY = 0;

            list.addEventListener('touchstart', function(e) {
                var item = e.target.closest('.sortable-item');
                if (!item) return;

                touchItem = item;
                touchStartY = e.touches[0].clientY;

                touchClone = item.cloneNode(true);
                touchClone.style.position = 'fixed';
                touchClone.style.zIndex = '9999';
                touchClone.style.width = item.offsetWidth + 'px';
                touchClone.style.opacity = '0.8';
                touchClone.style.pointerEvents = 'none';
                touchClone.style.boxShadow = '0 8px 24px rgba(0,0,0,0.2)';
                document.body.appendChild(touchClone);

                item.style.opacity = '0.3';
            }, {
                passive: true
            });

            list.addEventListener('touchmove', function(e) {
                if (!touchItem || !touchClone) return;
                e.preventDefault();

                var touch = e.touches[0];
                touchClone.style.left = touchItem.getBoundingClientRect().left + 'px';
                touchClone.style.top = (touch.clientY - 30) + 'px';

                // Auto-scroll for touch
                startAutoScroll(touch.clientY);

                var elemBelow = document.elementFromPoint(touch.clientX, touch.clientY);
                if (elemBelow) {
                    var target = elemBelow.closest('.sortable-item');
                    if (target && target !== touchItem) {
                        var rect = target.getBoundingClientRect();
                        var midY = rect.top + rect.height / 2;
                        if (touch.clientY < midY) {
                            list.insertBefore(touchItem, target);
                        } else {
                            list.insertBefore(touchItem, target.nextSibling);
                        }
                    }
                }
            }, {
                passive: false
            });

            list.addEventListener('touchend', function() {
                stopAutoScroll();
                if (touchClone) {
                    touchClone.remove();
                    touchClone = null;
                }
                if (touchItem) {
                    touchItem.style.opacity = '';
                    touchItem = null;
                }
                updateOrderNumbers();
            }, {
                passive: true
            });
        }

        // ==================== SAVE ====================
        function saveSortOrder() {
            var items = document.querySelectorAll('#sortableList .sortable-item');
            var data = [];

            items.forEach(function(item, index) {
                data.push({
                    id: parseInt(item.getAttribute('data-id')),
                    sort_order: index + 1
                });
            });

            if (data.length === 0) {
                showToast('Không có sản phẩm để lưu!', 'error');
                return;
            }

            var btn = document.getElementById('btnSaveOrder');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Đang lưu...';

            $.ajax({
                url: '{{ route('admin.product.api.save-sort-order') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    items: data
                },
                success: function(res) {
                    if (res.success) {
                        showToast(res.message, 'success');
                    } else {
                        showToast(res.message || 'Lưu thất bại!', 'error');
                    }
                },
                error: function(xhr) {
                    var msg = xhr.responseJSON ? xhr.responseJSON.message : 'Có lỗi xảy ra!';
                    showToast(msg, 'error');
                },
                complete: function() {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-save me-1"></i> Lưu thứ tự';
                }
            });
        }
    </script>
@endsection
