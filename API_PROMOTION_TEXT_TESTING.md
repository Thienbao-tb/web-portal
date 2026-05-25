# API Promotion Text - Postman Testing

Base URL: `http://your-domain/api`

---

## 1. Danh sách khuyến mãi

```
GET /api/promotion-text
```

**Params (optional):**

| Key      | Value | Mô tả            |
| -------- | ----- | ---------------- |
| page     | 1     | Trang hiện tại   |
| per_page | 20    | Số bản ghi/trang |
| search   | kim   | Tìm theo tiêu đề |

**Response 200:**

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "title": "Khuyến mãi tháng 4",
            "thumbnail": "promotion_image/1712345678_abc.jpg",
            "thumbnail_url": "http://your-domain/promotion_image/1712345678_abc.jpg",
            "content_html": "<p>Nội dung...</p>",
            "start_date": "2026-04-01 00:00:00",
            "end_date": "2026-04-30 23:59:59",
            "status": 1,
            "created_at": "2026-04-01 10:00:00"
        }
    ],
    "pagination": {
        "total": 5,
        "per_page": 20,
        "current_page": 1,
        "last_page": 1
    }
}
```

---

## 2. Chi tiết khuyến mãi

```
GET /api/promotion-text/{id}
```

**Ví dụ:** `GET /api/promotion-text/1`

**Response 200:**

```json
{
    "success": true,
    "data": {
        "id": 1,
        "title": "Khuyến mãi tháng 4",
        "thumbnail": "promotion_image/1712345678_abc.jpg",
        "thumbnail_url": "http://your-domain/promotion_image/1712345678_abc.jpg",
        "content_html": "<p>Nội dung...</p>",
        "start_date": "2026-04-01 00:00:00",
        "end_date": "2026-04-30 23:59:59",
        "status": 1,
        "created_at": "2026-04-01 10:00:00"
    }
}
```

**Response 404:**

```json
{
    "success": false,
    "message": "Không tìm thấy khuyến mãi."
}
```

---

## Lưu ý

- Cả 2 API đều **không yêu cầu auth** (public).
- Chỉ trả về khuyến mãi có `status = 1`.
