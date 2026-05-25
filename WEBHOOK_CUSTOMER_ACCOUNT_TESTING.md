# Customer Account Webhook - Testing Guide

## ✅ ĐÃ TRIỂN KHAI THÀNH CÔNG

### Files đã tạo/chỉnh sửa:

1. ✅ **Middleware**: `app/Http/Middleware/ValidateErpWebhookSignature.php`
2. ✅ **Controller**: `app/Http/Controllers/API/Webhook/CustomerAccountWebhookController.php`
3. ✅ **Kernel**: Đã đăng ký middleware `webhook.signature`
4. ✅ **RouteServiceProvider**: Đã config rate limiter `webhook`
5. ✅ **Routes**: Đã thêm endpoint `/api/erp/customer_account`

---

## 🔐 CẤU HÌNH BẢO MẬT

### File .env (ĐÃ CẤU HÌNH):

```env
ERP_API_KEY=gszjgproqj4nivesvgs4564zjgproqjnivesv
ERP_WEBHOOK_SECRET=df7e2ac4179f0ec36f841fcd1239e7f19a72de34b6c8
```

### Cấu hình ERP (đã có):

```php
$config['sync_webhook_customer_account'] = [
    ['url' => CMS_API_WEB_KH . '/api/erp/customer_account', 'secret' => 'df7e2ac4179f0ec36f841fcd1239e7f19a72de34b6c8'],
];
```

---

## 🎯 ENDPOINT WEBHOOK

**URL**: `POST /api/erp/customer_account`

**Full URL**: `https://your-domain.com/api/erp/customer_account`

**Middleware**:
- ✅ `webhook.signature` - Validate X-API-Key và X-Signature
- ✅ `throttle:webhook` - Rate limit 100 requests/minute per IP

---

## 📬 REQUEST FORMAT

### Headers (REQUIRED):

```http
Content-Type: application/json
X-API-Key: gszjgproqj4nivesvgs4564zjgproqjnivesv
X-Signature: <hmac-sha256-signature>
X-Event: customer_account.create
```

### Optional Headers:

```http
X-Delivery-Id: <unique-id-for-idempotency>
X-Sent-At: 2026-02-26T10:30:00Z
```

---

## 📝 PAYLOAD EXAMPLES

### 1. CREATE Operation

```json
{
  "op": "create",
  "customer_id": 123,
  "account_phone": "0987654321",
  "account_email": "test@example.com",
  "plain_password": "password123",
  "account_active": 1,
  "account_created_at": "2026-02-24 10:00:00",
  "customer_data": {
    "id": 123,
    "customer_code": "KH00123",
    "name": "Nguyen Van A",
    "company": "Cong ty ABC",
    "phone": "0987654321",
    "email": "test@example.com",
    "address": "123 Nguyen Trai, HCM",
    "warehouse_id": 5,
    "city_id": 1
  },
  "sent_at": "2026-02-24T10:00:00Z",
  "source": "https://erp.kimdopharma.com"
}
```

### 2. UPDATE Operation (Change Password)

```json
{
  "op": "update",
  "customer_id": 123,
  "account_phone": "0987654321",
  "account_email": "test@example.com",
  "plain_password": "new_password456",
  "account_active": 1,
  "customer_data": {
    "name": "Nguyen Van A Updated"
  },
  "sent_at": "2026-02-25T10:00:00Z",
  "source": "https://erp.kimdopharma.com"
}
```

### 3. UPDATE Operation (Deactivate Account)

```json
{
  "op": "update",
  "customer_id": 123,
  "account_active": 0,
  "sent_at": "2026-02-26T10:00:00Z",
  "source": "https://erp.kimdopharma.com"
}
```

### 4. DELETE Operation

```json
{
  "op": "delete",
  "customer_id": 123,
  "sent_at": "2026-02-26T10:00:00Z",
  "source": "https://erp.kimdopharma.com"
}
```

---

## 🧪 TESTING VỚI CURL

### Test từ terminal (Linux/Mac/WSL):

```bash
#!/bin/bash

# Config
API_KEY="gszjgproqj4nivesvgs4564zjgproqjnivesv"
SECRET="df7e2ac4179f0ec36f841fcd1239e7f19a72de34b6c8"
URL="http://localhost/api/erp/customer_account"

# Payload
PAYLOAD='{
  "op": "create",
  "customer_id": 999,
  "account_phone": "0999888777",
  "account_email": "test999@example.com",
  "plain_password": "test123456",
  "account_active": 1,
  "customer_data": {
    "id": 999,
    "customer_code": "KH00999",
    "name": "Test Customer",
    "phone": "0999888777"
  },
  "sent_at": "2026-02-26T10:00:00Z",
  "source": "https://erp.kimdopharma.com"
}'

# Tạo signature
SIGNATURE=$(echo -n "$PAYLOAD" | openssl dgst -sha256 -hmac "$SECRET" | cut -d' ' -f2)

# Gửi request
curl -X POST "$URL" \
  -H "Content-Type: application/json" \
  -H "X-API-Key: $API_KEY" \
  -H "X-Signature: $SIGNATURE" \
  -H "X-Event: customer_account.create" \
  -H "X-Delivery-Id: test-$(date +%s)" \
  -d "$PAYLOAD" \
  -v
```

### Test với PowerShell (Windows):

```powershell
# Config
$ApiKey = "gszjgproqj4nivesvgs4564zjgproqjnivesv"
$Secret = "df7e2ac4179f0ec36f841fcd1239e7f19a72de34b6c8"
$Url = "http://localhost/api/erp/customer_account"

# Payload
$Payload = @{
    op = "create"
    customer_id = 999
    account_phone = "0999888777"
    account_email = "test999@example.com"
    plain_password = "test123456"
    account_active = 1
    customer_data = @{
        id = 999
        customer_code = "KH00999"
        name = "Test Customer"
        phone = "0999888777"
    }
    sent_at = "2026-02-26T10:00:00Z"
    source = "https://erp.kimdopharma.com"
} | ConvertTo-Json -Compress

# Tạo HMAC signature
$hmacsha = New-Object System.Security.Cryptography.HMACSHA256
$hmacsha.Key = [Text.Encoding]::UTF8.GetBytes($Secret)
$signature = [BitConverter]::ToString($hmacsha.ComputeHash([Text.Encoding]::UTF8.GetBytes($Payload))).Replace('-','').ToLower()

# Gửi request
$headers = @{
    "Content-Type" = "application/json"
    "X-API-Key" = $ApiKey
    "X-Signature" = $signature
    "X-Event" = "customer_account.create"
    "X-Delivery-Id" = "test-$(Get-Date -Format 'yyyyMMddHHmmss')"
}

Invoke-RestMethod -Uri $Url -Method Post -Headers $headers -Body $Payload -Verbose
```

---

## ✅ EXPECTED RESPONSES

### Success (200 OK):

```json
{
  "status": "ok",
  "message": "Webhook processed successfully",
  "customer_id": 999,
  "op": "create",
  "delivery_id": "test-1234567890",
  "result": {
    "customer_id": 999,
    "user_id": 456,
    "username": "0999888777",
    "status": 1,
    "action": "created"
  }
}
```

### Error - Invalid API Key (401):

```json
{
  "success": false,
  "error": "unauthorized",
  "message": "Invalid API key"
}
```

### Error - Invalid Signature (401):

```json
{
  "success": false,
  "error": "invalid_signature",
  "message": "Webhook signature verification failed"
}
```

### Error - Rate Limit (429):

```json
{
  "success": false,
  "error": "rate_limit_exceeded",
  "message": "Too many webhook requests. Please try again later.",
  "retry_after": 60
}
```

---

## 🔍 KIỂM TRA LOGS

### Xem logs trong Laravel:

```bash
tail -f storage/logs/laravel.log
```

### Log patterns để tìm:

**Success:**
```
[WEBHOOK] Validation passed
[WEBHOOK] Customer account processed successfully
```

**Errors:**
```
[WEBHOOK] Invalid API key
[WEBHOOK] Invalid signature
[WEBHOOK] Processing failed
```

---

## 🔄 XỬ LÝ CỦA WEBHOOK

### CREATE Operation:
1. ✅ Tạo/Update Customer record (bảng `customers`)
2. ✅ Tạo User record (bảng `users`)
   - `username` = phone (chuẩn hóa)
   - `password` = Hash::make(plain_password)
   - `type` = 2 (Customer)
   - `status` = account_active
   - `id_customer` = customer_id
3. ✅ Validate username không trùng
4. ✅ Return customer_id và user_id

### UPDATE Operation:
1. ✅ Update Customer data nếu có
2. ✅ Update email nếu có
3. ✅ Update password nếu có → Revoke tokens
4. ✅ Update status nếu có → Revoke tokens nếu deactivate
5. ✅ Update username nếu đổi phone → Revoke tokens
6. ✅ Log tất cả changes

### DELETE Operation:
1. ✅ Soft delete: Set `users.status = 0`
2. ✅ Revoke tất cả Sanctum tokens
3. ✅ Xóa tất cả device_tokens
4. ✅ KHÔNG xóa record (giữ referential integrity)

---

## 🛡️ BẢO MẬT

### Layer 1: X-API-Key
- Static key để authenticate ERP
- Hash compare timing-safe

### Layer 2: HMAC-SHA256 Signature
- Verify data integrity
- Chống man-in-the-middle
- Secret: `df7e2ac4179f0ec36f841fcd1239e7f19a72de34b6c8`

### Rate Limiting:
- 100 requests/minute per IP
- HTTP 429 khi vượt limit

### Idempotency:
- Dùng X-Delivery-Id
- Cache 24 hours
- Prevent duplicate processing

---

## 📊 DATABASE CHANGES

### Bảng `customers`:
- Có thể tạo mới hoặc update
- Map từ `customer_data` trong payload

### Bảng `users`:
- Tạo mới khi CREATE
- Update khi UPDATE
- Soft delete (status=0) khi DELETE
- Fields quan trọng:
  - `username` ← `account_phone` (normalized)
  - `password` ← Hash::make(`plain_password`)
  - `type` = 2 (fixed)
  - `status` ← `account_active`
  - `id_customer` ← `customer_id`

### Bảng `personal_access_tokens` (Sanctum):
- Revoke khi:
  - Đổi password
  - Đổi username
  - Deactivate account
  - Delete account

### Bảng `device_tokens`:
- Xóa khi revoke tokens
- Force logout từ mobile app

---

## ⚠️ LƯU Ý QUAN TRỌNG

### 1. Password Security:
- ✅ ERP gửi plain_password
- ✅ Laravel hash bằng Hash::make()
- ✅ KHÔNG BAO GIỜ lưu plain password

### 2. Username Uniqueness:
- ✅ Validate username không trùng
- ✅ Throw exception nếu trùng

### 3. Transaction Safety:
- ✅ Dùng DB::beginTransaction()
- ✅ Rollback nếu có lỗi
- ✅ Đảm bảo data consistency

### 4. Idempotency:
- ✅ Dùng X-Delivery-Id
- ✅ Cache để prevent duplicate
- ✅ Return 200 OK nếu đã xử lý

### 5. Error Handling:
- ✅ Log đầy đủ
- ✅ Return proper HTTP codes
- ✅ Không lộ sensitive info

---

## 🚀 DEPLOYMENT CHECKLIST

- [x] Tạo middleware ValidateErpWebhookSignature
- [x] Đăng ký middleware vào Kernel
- [x] Tạo CustomerAccountWebhookController
- [x] Config rate limiter
- [x] Thêm route `/api/erp/customer_account`
- [ ] Set ERP_API_KEY trong .env production
- [ ] Set ERP_WEBHOOK_SECRET trong .env production
- [ ] Test với ERP staging
- [ ] Monitor logs sau deploy
- [ ] Test idempotency với duplicate requests

---

## 📞 SUPPORT

Nếu có lỗi, check:
1. Logs: `storage/logs/laravel.log`
2. Config: `.env` có đủ ERP_API_KEY và ERP_WEBHOOK_SECRET chưa
3. Database: Bảng customers và users có data đúng chưa
4. Cache: Clear cache nếu cần: `php artisan cache:clear`

---

**Status**: ✅ READY FOR TESTING
**Date**: 2026-02-26
**Version**: 1.0
