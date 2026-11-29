## Cancel Order (Customer)

- **Method:** `PATCH`
- **URL:** `/api/v1/orders/{order}/cancel`
- **Authorization:** `Authorization: Bearer <4|dkfR0GQJuNJZQScX73gTTXtQSdmBEnnYbLaHsm6Ha643c8dc>`
- **Header:** `Accept: application/json`
- **Request body:** tidak ada
- **Aturan:** hanya pesanan milik sendiri dengan status `pending`. Stok dikembalikan dan dicatat di `stock_movements` (type `IN`).

### Response sukses (200)

```json
{
  "message": "Pesanan berhasil dibatalkan dan stok dikembalikan.",
  "data": {
    "id": 12,
    "code": "ORD-20261128-AB12CD",
    "status": "cancelled",
    "items": [
      { "product_id": 1, "product_name": "Mouse Wireless", "quantity": 2 }
    ]
  }
}
```

### Response error

| Status | Kondisi | Body |
|---|---|---|
| 401 | Token tidak ada/tidak valid | `{"message":"Unauthenticated."}` |
| 403 | Token role admin | (salin dari Postman) |
| 404 | Order bukan milik pengguna | `{"message":"Pesanan tidak ditemukan."}` |
| 409 | Status bukan pending | `{"message":"Hanya pesanan berstatus pending yang dapat dibatalkan oleh pelanggan."}` |