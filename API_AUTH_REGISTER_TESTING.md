# API Auth Register - Postman Testing

Base URL: `http://your-domain/api`

---

## 1. Endpoint đăng ký

```http
POST /api/auth/register
```

API này dùng để:

- Tạo bản ghi mới trong bảng `customers` trước
- Lấy `customers.id` vừa tạo
- Tạo bản ghi mới trong bảng `users`
- Gán `users.id_customer = customers.id`
- Lưu `users.username` chính là số điện thoại đã chuẩn hóa

Hai thao tác tạo `customer` và `user` được chạy trong cùng transaction.

---

## 2. Cấu hình trong Postman

### Method

```http
POST
```

### URL

```http
{{base_url}}/api/auth/register
```

Ví dụ:

```http
http://localhost/api/auth/register
```

### Headers

```http
Content-Type: application/json
Accept: application/json
```

### Body

Chọn `Body` -> `raw` -> `JSON`, sau đó gửi payload sau:

```json
{
    "phone": "0987654321",
    "password": "123456",
    "password_confirmation": "123456",
    "name": "Nguyen Van A",
    "address": "123 Nguyen Trai, Quan 1, TP.HCM"
}
```

---

## 3. Các trường request

| Field                   | Bắt buộc | Mô tả                                                                |
| ----------------------- | -------- | -------------------------------------------------------------------- |
| `phone`                 | Có       | Số điện thoại đăng ký. Sau khi chuẩn hóa sẽ lưu vào `users.username` |
| `password`              | Có       | Mật khẩu tài khoản                                                   |
| `password_confirmation` | Có       | Xác nhận lại mật khẩu                                                |
| `name`                  | Không    | Tên khách hàng, lưu vào `customers.name`                             |
| `address`               | Không    | Địa chỉ khách hàng, lưu vào `customers.address`                      |

---

## 4. Response thành công

**HTTP 200**

```json
{
    "success": true,
    "message": "Đăng ký thành công. Vui lòng đăng nhập.",
    "data": {
        "user_id": 101,
        "customer_id": 55,
        "username": "0987654321"
    }
}
```

Ý nghĩa:

- `customer_id` là id bản ghi vừa tạo trong bảng `customers`
- `user_id` là id bản ghi vừa tạo trong bảng `users`
- `username` chính là số điện thoại đã chuẩn hóa

Lưu ý:

- Quan hệ đúng hiện tại là `users.id_customer = customers.id`
- Không có yêu cầu `users.id = customers.id`

---

## 5. Response lỗi thường gặp

### Số điện thoại không hợp lệ

**HTTP 422**

```json
{
    "success": false,
    "message": "Số điện thoại không hợp lệ"
}
```

### Số điện thoại đã tồn tại

**HTTP 422**

```json
{
    "success": false,
    "message": "Số điện thoại đã tồn tại"
}
```

### Thiếu password_confirmation hoặc xác nhận sai

Laravel sẽ trả lỗi validate dạng:

```json
{
    "message": "The password field confirmation does not match.",
    "errors": {
        "password": ["The password field confirmation does not match."]
    }
}
```

---

## 6. Các bước test trong Postman

### Test 1: Đăng ký thành công

1. Tạo request `POST {{base_url}}/api/auth/register`
2. Thêm header `Content-Type: application/json`
3. Gửi body JSON mẫu ở trên
4. Nhấn `Send`
5. Kiểm tra response có `success = true`
6. Ghi lại `customer_id` và `user_id`

### Test 2: Đăng ký trùng số điện thoại

1. Gửi lại đúng payload cũ một lần nữa
2. Kỳ vọng response `422`
3. Kỳ vọng message là `Số điện thoại đã tồn tại`

### Test 3: Thiếu xác nhận mật khẩu

1. Xóa trường `password_confirmation`
2. Gửi lại request
3. Kỳ vọng response validate lỗi `422`

### Test 4: Kiểm tra login sau khi đăng ký

Endpoint:

```http
POST /api/auth/login
```

Body:

```json
{
    "phone": "0987654321",
    "password": "123456"
}
```

Kỳ vọng:

- Đăng nhập thành công
- Trong `data.user.id_customer` phải đúng bằng `customer_id` đã tạo ở bước đăng ký

---

## 7. Kiểm tra dữ liệu trong database

Sau khi đăng ký thành công, có thể kiểm tra bằng SQL.

### Kiểm tra user

```sql
SELECT id, username, id_customer, type, status
FROM users
WHERE username = '0987654321';
```

### Kiểm tra customer

```sql
SELECT id, name, address, phone
FROM customers
WHERE id = 55;
```

### Kiểm tra quan hệ đúng

```sql
SELECT u.id AS user_id, u.username, u.id_customer, c.id AS customer_id, c.name
FROM users u
JOIN customers c ON c.id = u.id_customer
WHERE u.username = '0987654321';
```

Kỳ vọng:

- `u.id_customer = c.id`
- `u.username = số điện thoại đăng ký`

---

## 8. Postman Test Script mẫu

Có thể thêm vào tab `Tests` trong Postman:

```javascript
pm.test("Status code is 200", function () {
    pm.response.to.have.status(200);
});

pm.test("Register success", function () {
    const json = pm.response.json();
    pm.expect(json.success).to.eql(true);
    pm.expect(json.data.user_id).to.exist;
    pm.expect(json.data.customer_id).to.exist;
    pm.expect(json.data.username).to.eql("0987654321");
});
```

---

## 9. Gợi ý tạo Postman Environment

Biến môi trường nên dùng:

| Key             | Example            |
| --------------- | ------------------ |
| `base_url`      | `http://localhost` |
| `phone_test`    | `0987654321`       |
| `password_test` | `123456`           |

Body có thể đổi sang dùng biến:

```json
{
    "phone": "{{phone_test}}",
    "password": "{{password_test}}",
    "password_confirmation": "{{password_test}}",
    "name": "Test Postman User",
    "address": "Dia chi test"
}
```
