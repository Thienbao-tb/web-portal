# API Chi Tiết Đơn Hàng ERP

## Endpoint

```
GET /api/orders/erp-detail-structured
```

## Mô tả

API này lấy thông tin chi tiết đơn hàng ERP với cấu trúc đầy đủ bao gồm:

-   Thông tin đơn hàng
-   Danh sách sản phẩm mua (gift_id = 0)
-   Danh sách sản phẩm quà tặng (gift_id != 0)
-   Khuyến mãi áp dụng cho từng sản phẩm
-   Quà tặng của từng chương trình khuyến mãi

## Request

### Headers

```
Authorization: Bearer {token}
Content-Type: application/json
```

### Parameters

| Tên | Kiểu    | Bắt buộc | Mô tả                               |
| --- | ------- | -------- | ----------------------------------- |
| id  | integer | Có       | ID của đơn hàng ERP (erp_orders.id) |

### Ví dụ Request

```http
GET /api/orders/erp-detail-structured?id=47
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
```

## Response

### Success Response (200 OK)

```json
{
    "success": true,
    "message": "Lấy chi tiết đơn hàng thành công",
    "data": {
        "order": {
            "id": 47,
            "customer_order_id": 1,
            "date": "2026-01-09 23:23:00",
            "reference_no": "Customer/0013",
            "customer_id": 130483,
            "customer_name": "Chi Nhánh TP.Hồ Chí Minh - Công Ty Cổ Phần Dịch Vụ Thươ",
            "customer_address": "318/1 Phạm Hùng, phường 5, Quận 8",
            "customer_phone": null,
            "customer_email": "@kimdopharma.com",
            "sales_name": "Võ Quang Chiến",
            "sales_phone": "0849424747",
            "dieu_phoi_name": null,
            "biller_id": 3,
            "biller_name": "CÔNG TY TNHH DƯỢC KIM ĐÔ",
            "warehouse_id": 1,
            "warehouse_name": "Kim Đô Hồ Chí Minh",
            "warehouse_code": "KĐHCM",
            "note": null,
            "staff_note": null,
            "total": 568268.0,
            "product_discount": 25500.0,
            "order_discount": 0.0,
            "total_discount": 0.0,
            "product_tax": 44232.0,
            "order_tax": 0.0,
            "total_tax": 44232.0,
            "shipping": 0.0,
            "grand_total": 612500.0,
            "paid": 0.0,
            "sale_status": "pending",
            "delivery_status": null,
            "delivery_status_text": "Không xác định",
            "payment_status": "chuathanhtoan",
            "total_items": 8,
            "phieu_xuat_api_id": "23",
            "phieu_xuat_api_code": "Customer/0013",
            "vat_no": null,
            "invoice_status": "1",
            "synced_at": "2026-01-09 16:25:47",
            "created_at": "2026-01-09 23:25:47",
            "updated_at": "2026-01-09 23:25:47",
            "total_purchased_items": 2,
            "total_gift_items": 2,
            "total_promotions": 2
        },
        "purchased_items": [
            {
                "id": 106,
                "product_id": 176,
                "product_code": "TADIMAX-LO",
                "product_name": "Tadimax (Lọ)",
                "product_type": "standard",
                "product_unit_code": "Hộp",
                "quantity": 2,
                "unit_quantity": 2,
                "net_unit_price": 145455,
                "unit_price": 160000,
                "real_unit_price": 160000,
                "tax": "10.0000%",
                "item_tax": 29090,
                "discount": "9600",
                "item_discount": 9600,
                "subtotal": 310400,
                "gift_id": 0,
                "is_gift": false,
                "product_image": "no_image.png",
                "promotions": [
                    {
                        "promotion_id": 14,
                        "promotion_code": "KM260109-4036",
                        "promotion_name": "Khuyến mãi theo sản phẩm (2 sản phẩm)",
                        "promotion_type": "product",
                        "promotion_type_label": "Khuyến mãi sản phẩm",
                        "promotion_mode": "group",
                        "is_stackable": true,
                        "discount_percent": 3,
                        "discount_amount": 9600,
                        "discount_total": 9600,
                        "discount_text": "3% = 9,600đ",
                        "summary_text": "Tổng giảm sản phẩm: 25,500đ",
                        "applied_product_id": 176,
                        "applied_product_code": "TADIMAX-LO",
                        "applied_product_name": "Tadimax (Lọ)",
                        "applied_quantity": 2,
                        "applied_unit_price": 160000,
                        "applied_line_total": 320000,
                        "total_gift_value": 0,
                        "total_gift_items": 0,
                        "gifts": [
                            {
                                "product_id": 193,
                                "product_code": "Balo-Aki",
                                "product_name": "Balo Aki",
                                "quantity": 2,
                                "is_gift": true,
                                "sale_item_id": 105
                            }
                        ]
                    }
                ]
            },
            {
                "id": 107,
                "product_id": 177,
                "product_code": "TADIMAX-VI",
                "product_name": "Tadimax (Vỉ)",
                "product_type": "standard",
                "product_unit_code": "Hộp",
                "quantity": 2,
                "unit_quantity": 2,
                "net_unit_price": 151429,
                "unit_price": 159000,
                "real_unit_price": 159000,
                "tax": "5.0000%",
                "item_tax": 15142,
                "discount": "15900",
                "item_discount": 15900,
                "subtotal": 302100,
                "gift_id": 0,
                "is_gift": false,
                "product_image": "no_image.png",
                "promotions": [
                    {
                        "promotion_id": 14,
                        "promotion_code": "KM260109-4036",
                        "promotion_name": "Khuyến mãi theo sản phẩm (2 sản phẩm)",
                        "promotion_type": "product",
                        "promotion_type_label": "Khuyến mãi sản phẩm",
                        "promotion_mode": "group",
                        "is_stackable": true,
                        "discount_percent": 5,
                        "discount_amount": 15900,
                        "discount_total": 15900,
                        "discount_text": "5% = 15,900đ",
                        "summary_text": "Tổng giảm sản phẩm: 25,500đ",
                        "applied_product_id": 177,
                        "applied_product_code": "TADIMAX-VI",
                        "applied_product_name": "Tadimax (Vỉ)",
                        "applied_quantity": 2,
                        "applied_unit_price": 159000,
                        "applied_line_total": 318000,
                        "total_gift_value": 0,
                        "total_gift_items": 2,
                        "gifts": [
                            {
                                "product_id": 1,
                                "product_code": "Ao-Mua-Richter",
                                "product_name": "Áo Mưa Richter",
                                "quantity": 2,
                                "is_gift": true,
                                "sale_item_id": 104
                            }
                        ]
                    }
                ]
            }
        ],
        "gift_items": [
            {
                "id": 104,
                "product_id": 1,
                "product_code": "Ao-Mua-Richter",
                "product_name": "Áo Mưa Richter",
                "product_type": "standard",
                "product_unit_code": "Cái",
                "quantity": 2,
                "unit_quantity": 2,
                "net_unit_price": 0,
                "unit_price": 0,
                "real_unit_price": 0,
                "gift_id": 54,
                "is_gift": true,
                "product_image": "no_image.png",
                "batch_promotion_id": 0,
                "batch_promotion_code": null,
                "batch_promotion_name": null,
                "is_batch_gift": false
            },
            {
                "id": 105,
                "product_id": 193,
                "product_code": "Balo-Aki",
                "product_name": "Balo Aki",
                "product_type": "standard",
                "product_unit_code": "Cái",
                "quantity": 2,
                "unit_quantity": 2,
                "net_unit_price": 0,
                "unit_price": 0,
                "real_unit_price": 0,
                "gift_id": 55,
                "is_gift": true,
                "product_image": "no_image.png",
                "batch_promotion_id": 0,
                "batch_promotion_code": null,
                "batch_promotion_name": null,
                "is_batch_gift": false
            }
        ],
        "promotions": [
            {
                "id": 1,
                "promotion_id": 14,
                "promotion_code": "KM260109-4036",
                "promotion_name": "Khuyến mãi theo sản phẩm (2 sản phẩm)",
                "promotion_type": "product",
                "promotion_type_label": "Khuyến mãi sản phẩm",
                "promotion_mode": "group",
                "is_stackable": true,
                "discount_percent": 3,
                "discount_amount": 9600,
                "discount_total": 9600,
                "discount_text": "3% = 9,600đ",
                "summary_text": "Tổng giảm sản phẩm: 25,500đ",
                "sale_item_id": 106,
                "applied_product_id": 176,
                "applied_product_code": "TADIMAX-LO",
                "applied_product_name": "Tadimax (Lọ)",
                "applied_quantity": 2,
                "applied_unit_price": 160000,
                "applied_line_total": 320000,
                "total_gift_value": 0,
                "total_gift_items": 0,
                "created_at": "2026-01-09 23:25:48",
                "gifts": [
                    {
                        "product_id": 193,
                        "product_code": "Balo-Aki",
                        "product_name": "Balo Aki",
                        "quantity": 2,
                        "is_gift": true,
                        "sale_item_id": 105,
                        "applied_sale_item_id": 107
                    }
                ]
            },
            {
                "id": 2,
                "promotion_id": 14,
                "promotion_code": "KM260109-4036",
                "promotion_name": "Khuyến mãi theo sản phẩm (2 sản phẩm)",
                "promotion_type": "product",
                "promotion_type_label": "Khuyến mãi sản phẩm",
                "promotion_mode": "group",
                "is_stackable": true,
                "discount_percent": 5,
                "discount_amount": 15900,
                "discount_total": 15900,
                "discount_text": "5% = 15,900đ",
                "summary_text": "Tổng giảm sản phẩm: 25,500đ",
                "sale_item_id": 107,
                "applied_product_id": 177,
                "applied_product_code": "TADIMAX-VI",
                "applied_product_name": "Tadimax (Vỉ)",
                "applied_quantity": 2,
                "applied_unit_price": 159000,
                "applied_line_total": 318000,
                "total_gift_value": 0,
                "total_gift_items": 2,
                "created_at": "2026-01-09 23:25:48",
                "gifts": [
                    {
                        "product_id": 1,
                        "product_code": "Ao-Mua-Richter",
                        "product_name": "Áo Mưa Richter",
                        "quantity": 2,
                        "is_gift": true,
                        "sale_item_id": 104,
                        "applied_sale_item_id": 107
                    }
                ]
            }
        ]
    }
}
```

### Error Response (404 Not Found)

```json
{
    "success": false,
    "message": "Không tìm thấy đơn hàng"
}
```

### Error Response (422 Unprocessable Entity)

```json
{
    "success": false,
    "message": "Dữ liệu không hợp lệ",
    "errors": {
        "id": ["The id field is required."]
    }
}
```

### Error Response (500 Internal Server Error)

```json
{
    "success": false,
    "message": "Có lỗi xảy ra khi lấy chi tiết đơn hàng",
    "error": "Error message..."
}
```

## Cấu trúc dữ liệu

### 1. Order (Thông tin đơn hàng)

Chứa tất cả thông tin cơ bản của đơn hàng từ bảng `erp_orders`:

-   Thông tin khách hàng (tên, địa chỉ, điện thoại, email)
-   Thông tin bán hàng (sales, điều phối)
-   Thông tin kho (warehouse)
-   Thông tin tài chính (total, discount, tax, grand_total, paid)
-   Trạng thái (sale_status, delivery_status, payment_status)
-   Thống kê (total_purchased_items, total_gift_items, total_promotions)

### 2. Purchased Items (Sản phẩm mua)

Danh sách sản phẩm khách hàng đã mua (gift_id = 0):

-   Thông tin sản phẩm (code, name, type, unit)
-   Số lượng và đơn giá
-   Thuế và chiết khấu
-   **promotions**: Mảng các chương trình khuyến mãi áp dụng cho sản phẩm này
    -   Thông tin khuyến mãi (code, name, type)
    -   Giảm giá (discount_percent, discount_amount)
    -   **gifts**: Quà tặng của chương trình khuyến mãi này

### 3. Gift Items (Sản phẩm quà tặng)

Danh sách sản phẩm quà tặng (gift_id != 0):

-   Thông tin sản phẩm
-   Số lượng
-   Thông tin về batch promotion (nếu có)

### 4. Promotions (Tổng hợp khuyến mãi)

Danh sách tất cả chương trình khuyến mãi của đơn hàng:

-   Thông tin chương trình khuyến mãi
-   Sản phẩm được áp dụng (applied_product_id, applied_product_code)
-   Giảm giá
-   **gifts**: Quà tặng của chương trình
-   sale_item_id: Link đến sản phẩm trong erp_order_items

## Mối quan hệ dữ liệu

```
erp_orders (1)
  ├── erp_order_items (n) - Sản phẩm mua (gift_id = 0)
  │   └── erp_order_promotions (n) - Khuyến mãi (link qua sale_item_id)
  │       └── erp_promotion_gifts (n) - Quà tặng của khuyến mãi
  │
  └── erp_order_items (n) - Sản phẩm quà (gift_id != 0)
```

## Ví dụ sử dụng

### JavaScript/Fetch

```javascript
const getOrderDetail = async (orderId) => {
    const response = await fetch(
        `/api/orders/erp-detail-structured?id=${orderId}`,
        {
            headers: {
                Authorization: `Bearer ${token}`,
                "Content-Type": "application/json",
            },
        }
    );

    const data = await response.json();

    if (data.success) {
        console.log("Đơn hàng:", data.data.order);
        console.log("Sản phẩm mua:", data.data.purchased_items);
        console.log("Quà tặng:", data.data.gift_items);
        console.log("Khuyến mãi:", data.data.promotions);
    }
};
```

### PHP/Laravel

```php
use Illuminate\Support\Facades\Http;

$response = Http::withToken($token)
    ->get('/api/orders/erp-detail-structured', [
        'id' => 47
    ]);

$data = $response->json();

if ($data['success']) {
    $order = $data['data']['order'];
    $purchasedItems = $data['data']['purchased_items'];
    $giftItems = $data['data']['gift_items'];
    $promotions = $data['data']['promotions'];
}
```

## Notes

1. **Authentication**: API yêu cầu Bearer Token authentication
2. **Authorization**: Chỉ lấy được đơn hàng của khách hàng đang đăng nhập
3. **gift_id**:
    - `0` = Sản phẩm mua
    - `!= 0` = Sản phẩm quà tặng
4. **sale_item_id**: Link giữa khuyến mãi và sản phẩm trong erp_order_items
5. **applied_sale_item_id**: Link giữa quà tặng và sản phẩm áp dụng

## Database Schema

### erp_orders

Bảng chứa thông tin đơn hàng chính

### erp_order_items

Bảng chứa danh sách sản phẩm trong đơn (cả mua và quà)

-   `gift_id = 0`: Sản phẩm mua
-   `gift_id != 0`: Sản phẩm quà tặng

### erp_order_promotions

Bảng lưu thông tin khuyến mãi áp dụng

-   Link với đơn hàng qua `erp_order_id`
-   Link với sản phẩm qua `sale_item_id` (erp_order_items.id)

### erp_promotion_gifts

Bảng lưu quà tặng của chương trình khuyến mãi

-   Link với khuyến mãi qua `erp_order_promotion_id`
-   Link với sản phẩm áp dụng qua `applied_sale_item_id` (erp_order_items.id)
