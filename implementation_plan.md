# SEAPEDIA – Implementation Plan: Level 3 — Buyer Wallet, Cart & Checkout

Mengimplementasikan fitur buyer secara penuh: top-up wallet, manajemen alamat, keranjang belanja dengan aturan single-store, proses checkout dengan kalkulasi biaya (ongkir + PPN 12%), hingga riwayat pesanan.

---

## Catatan Penting

> [!NOTE]
> **Schema DB sudah siap**: Semua tabel (`wallets`, `wallet_transactions`, `delivery_addresses`, `cart_items`, `orders`, `order_items`) sudah ada di migration. Tidak perlu migration baru untuk Level 3.

> [!IMPORTANT]
> **Business Rule Checkout**:
> - Keranjang hanya boleh berisi produk dari **satu toko** (single-store checkout rule). Jika user menambah produk dari toko lain, keranjang lama harus dibersihkan atau ditolak.
> - Total order = `subtotal` + `delivery_fee` - `discount_amount` + `ppn_amount` (PPN 12% dari subtotal setelah diskon).
> - Ongkir berdasarkan metode pengiriman: `instant = 25.000`, `next_day = 15.000`, `regular = 10.000`.

> [!IMPORTANT]
> **Level 1 Test Case** (`registration_creates_user_with_roles_and_wallet`) mengharapkan redirect ke `route('login')` setelah register. Namun implementasi kita sudah mengubahnya ke `route('home')`. Test ini perlu di-update menyesuaikan perilaku baru (auto-login).

---

## Step A1 — Wallet: Top-Up & Riwayat Transaksi

**Tujuan**: Buyer bisa mengisi saldo wallet (top-up) dan melihat histori transaksi.

**Halaman baru**: `/buyer/wallet` — menampilkan saldo saat ini + tabel riwayat transaksi + form top-up.

---

### [NEW] `app/Http/Controllers/Buyer/WalletController.php`
- Method `index()`: tampilkan saldo wallet dan riwayat `WalletTransaction` (paginate 10).
- Method `topup(Request $request)`: validasi amount (min Rp 10.000, max Rp 10.000.000), tambah balance, catat `WalletTransaction` dengan type `topup`.

### [NEW] `resources/views/buyer/wallet/index.blade.php`
- Card saldo saat ini (besar, mencolok).
- Form top-up dengan quick select nominal (Rp 50K, 100K, 500K, 1Jt) + input manual.
- Tabel riwayat transaksi: type badge (topup/payment/refund), nominal, deskripsi, tanggal.

### [MODIFY] `routes/web.php`
- Tambah route group `role:buyer` untuk wallet:
  ```
  GET  /buyer/wallet          → WalletController@index    → 'buyer.wallet'
  POST /buyer/wallet/topup    → WalletController@topup    → 'buyer.wallet.topup'
  ```

### [MODIFY] `resources/views/profile/index.blade.php`
- Tombol "Top-up Wallet" di card saldo diarahkan ke `route('buyer.wallet')`.

---

## Step A2 — Alamat Pengiriman (CRUD)

**Tujuan**: Buyer bisa menambah, mengedit, menghapus, dan mengatur alamat default untuk pengiriman.

**Halaman**: `/buyer/addresses` — daftar alamat + form tambah/edit.

---

### [NEW] `app/Http/Controllers/Buyer/AddressController.php`
- `index()`: list semua alamat user.
- `store(Request $request)`: buat alamat baru. Jika `is_default = true`, reset semua alamat user lainnya ke `is_default = false` terlebih dahulu.
- `update(Request $request, DeliveryAddress $address)`: edit alamat (otorisasi ownership).
- `destroy(DeliveryAddress $address)`: hapus alamat (tidak boleh hapus alamat default jika masih ada alamat lain).
- `setDefault(DeliveryAddress $address)`: set alamat tertentu menjadi default.

### [NEW] `resources/views/buyer/addresses/index.blade.php`
- Grid kartu alamat: label, teks alamat, badge "Utama".
- Tombol Edit, Hapus, Set Utama per alamat.
- Form tambah/edit (modal atau inline form).

### [MODIFY] `routes/web.php`
- Tambah resource route `buyer.addresses`:
  ```
  GET    /buyer/addresses                → AddressController@index    → 'buyer.addresses.index'
  POST   /buyer/addresses                → AddressController@store    → 'buyer.addresses.store'
  PUT    /buyer/addresses/{address}      → AddressController@update   → 'buyer.addresses.update'
  DELETE /buyer/addresses/{address}      → AddressController@destroy  → 'buyer.addresses.destroy'
  PATCH  /buyer/addresses/{address}/default → AddressController@setDefault → 'buyer.addresses.setDefault'
  ```

### [MODIFY] `resources/views/profile/index.blade.php`
- Tambah link "Kelola Alamat" di profil buyer yang mengarah ke `route('buyer.addresses.index')`.

---

## Step A3 — Keranjang Belanja (Single-Store Rule)

**Tujuan**: Buyer bisa menambah produk ke keranjang, update qty, hapus item, dengan aturan single-store (hanya produk dari satu toko per sesi keranjang).

**Halaman**: `/cart` — tampilan keranjang lengkap.

---

### [NEW] `app/Http/Controllers/Buyer/CartController.php`
- `index()`: tampilkan semua item keranjang user (eager load product & store).
- `add(Request $request)`: 
  - Cek apakah keranjang kosong atau produk baru dari store yang sama.
  - Jika beda store → return error/warning: *"Keranjang hanya bisa dari satu toko. Kosongkan dulu?"* (dengan opsi konfirmasi di frontend Alpine.js).
  - Jika sama store atau kosong → tambah/increment qty. Cek stok tersedia.
- `update(Request $request, CartItem $item)`: update qty, validasi tidak melebihi stok.
- `remove(CartItem $item)`: hapus satu item dari keranjang.
- `clear()`: kosongkan semua item keranjang user.

### [NEW] `resources/views/buyer/cart/index.blade.php`
- Tabel/list item keranjang: gambar produk, nama, harga satuan, qty stepper, subtotal per item, tombol hapus.
- Ringkasan di kanan: total item, subtotal, tombol "Lanjut ke Checkout".
- State kosong (empty state) yang menarik.
- Warning banner jika produk kehabisan stok sejak ditambahkan.

### [MODIFY] `resources/views/products/show.blade.php`
- Tombol "Tambah ke Keranjang" (sebelumnya placeholder) dihubungkan ke `CartController@add` via AJAX (fetch/Alpine.js) agar tidak full page reload.
- Tampilkan feedback toast/notifikasi setelah berhasil ditambahkan.

### [MODIFY] `resources/views/components/navbar.blade.php`
- Update cart icon badge agar menampilkan jumlah item nyata dari DB (bukan hardcoded `0`).

### [MODIFY] `routes/web.php`
- Tambah route cart:
  ```
  GET    /cart                    → CartController@index   → 'cart.index'
  POST   /cart/add                → CartController@add     → 'cart.add'
  PUT    /cart/{item}             → CartController@update  → 'cart.update'
  DELETE /cart/{item}             → CartController@remove  → 'cart.remove'
  DELETE /cart                    → CartController@clear   → 'cart.clear'
  ```

---

## Step A4 — Checkout & Kalkulasi Biaya

**Tujuan**: Buyer memilih alamat, metode pengiriman, lalu konfirmasi bayar potong saldo wallet.

**Halaman**: `/checkout` — review order + form pilih alamat & metode pengiriman + ringkasan biaya.

---

### [NEW] `app/Http/Controllers/Buyer/CheckoutController.php`
- `index()`:
  - Validasi keranjang tidak kosong.
  - Load alamat-alamat buyer.
  - Hitung subtotal dari cart.
  - Tampilkan halaman checkout.
- `process(Request $request)`:
  - Validasi: `delivery_address_id` required, `delivery_method` required (`instant/next_day/regular`).
  - Hitung ulang subtotal, ongkir, PPN (12%), total.
  - Cek saldo wallet mencukupi → jika tidak: redirect kembali dengan error.
  - Cek stok semua produk di keranjang masih tersedia.
  - DB Transaction:
    1. Buat `Order` dengan `order_number` unik (format: `ORD-{timestamp}-{random}`).
    2. Buat `OrderItem` untuk setiap cart item (snapshot nama & harga saat itu).
    3. Kurangi stok produk.
    4. Kurangi saldo `Wallet`.
    5. Catat `WalletTransaction` type `payment`.
    6. Kosongkan `cart_items` user.
    7. Catat `OrderStatusHistory` awal: `sedang_dikemas`.
  - Redirect ke halaman sukses / detail order.

### [NEW] `resources/views/buyer/checkout/index.blade.php`
- Section pilih alamat (radio, daftar alamat tersimpan + link "Tambah Alamat Baru").
- Section pilih metode pengiriman (radio: Instant/Next Day/Regular) dengan harga ongkir real-time (Alpine.js update ringkasan).
- Ringkasan order: daftar produk, subtotal, ongkir, diskon voucher (jika ada), PPN 12%, **Total**.
- Tombol "Bayar Sekarang" dengan konfirmasi saldo.
- Tampilkan saldo wallet saat ini vs total yang harus dibayar.

### [NEW] `resources/views/buyer/checkout/success.blade.php`
- Halaman sukses setelah checkout berhasil dengan nomor order, ringkasan singkat, dan tombol "Lihat Detail Pesanan".

### [MODIFY] `routes/web.php`
- Tambah checkout routes:
  ```
  GET  /checkout          → CheckoutController@index    → 'checkout.index'
  POST /checkout/process  → CheckoutController@process  → 'checkout.process'
  ```

---

## Step A5 — Riwayat Pesanan Buyer

**Tujuan**: Buyer bisa melihat semua pesanan yang pernah dibuat, beserta status dan detail item-nya.

**Halaman**: `/buyer/orders` — list pesanan + `/buyer/orders/{order}` — detail pesanan.

---

### [NEW] `app/Http/Controllers/Buyer/OrderController.php`
- `index()`: list semua order buyer, urut terbaru, paginate 10. Filter by status (optional).
- `show(Order $order)`: detail order (validasi ownership — buyer hanya bisa lihat ordernya sendiri). Tampilkan items, status badge, info pengiriman.

### [NEW] `resources/views/buyer/orders/index.blade.php`
- Tabel/list pesanan: nomor order, nama toko, total, status badge berwarna, tanggal, tombol "Lihat Detail".
- Filter tab per status: Semua / Dikemas / Menunggu Pengirim / Dikirim / Selesai.
- Empty state jika belum ada pesanan.

### [NEW] `resources/views/buyer/orders/show.blade.php`
- Header: nomor order, tanggal, status badge.
- Tabel item pesanan: produk, harga, qty, subtotal.
- Rincian biaya: subtotal, ongkir, PPN, total.
- Info pengiriman: alamat, metode, driver (jika sudah ada dari Level 4).
- Timeline status order (jika `order_status_histories` ada datanya).

### [MODIFY] `routes/web.php`
- Tambah order routes buyer:
  ```
  GET /buyer/orders           → Buyer\OrderController@index  → 'buyer.orders.index'
  GET /buyer/orders/{order}   → Buyer\OrderController@show   → 'buyer.orders.show'
  ```

### [MODIFY] `resources/views/profile/index.blade.php`
- Link "Riwayat Pesanan" di card buyer diarahkan ke `route('buyer.orders.index')`.
- Tampilkan jumlah pesanan aktual dari DB (bukan placeholder "0 Pesanan").

### [MODIFY] `resources/views/components/navbar.blade.php`
- Link "Riwayat Pesanan" di dropdown profil diarahkan ke `route('buyer.orders.index')`.

---

## Summary File Changes Per Step

| Step | File Baru | File Diubah |
|------|-----------|-------------|
| **A1** | `WalletController`, `buyer/wallet/index` | `routes/web.php`, `profile/index` |
| **A2** | `AddressController`, `buyer/addresses/index` | `routes/web.php`, `profile/index` |
| **A3** | `CartController`, `buyer/cart/index` | `routes/web.php`, `navbar`, `products/show` |
| **A4** | `CheckoutController`, `buyer/checkout/index`, `buyer/checkout/success` | `routes/web.php` |
| **A5** | `Buyer\OrderController`, `buyer/orders/index`, `buyer/orders/show` | `routes/web.php`, `profile/index`, `navbar` |

---

## Verification Plan

| Step | Test Utama |
|------|-----------|
| A1 | Top-up +50K → saldo bertambah, transaksi tercatat type `topup` |
| A2 | Tambah alamat → tampil di daftar. Set default → badge Utama berpindah |
| A3 | Tambah produk store A → OK. Tambah produk store B → warning konfirmasi |
| A4 | Checkout saldo cukup → order terbuat, stok berkurang, wallet berkurang |
| A4 | Checkout saldo tidak cukup → redirect balik dengan error |
| A5 | Riwayat order tampil setelah checkout. User lain tidak bisa lihat order orang lain |
