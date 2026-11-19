# CleanWash Laundry — Sistem Informasi Manajemen Laundry Terintegrasi

Sistem Informasi Laundry **CleanWash** adalah aplikasi web berbasis **Laravel 11 (PHP 8.3/8.4)**, **MySQL 8**, dan **Blade + Tailwind CSS** yang dibangun secara ketat berdasarkan spesifikasi model UML (Class Diagram, Use Case Diagram, Activity Diagram, dan Sequence Diagram).

Aplikasi ini mengelola alur operasional laundry secara menyeluruh melalui **4 peran staf operasional (Role-Based Access Control / RBAC)** dengan layout, tema warna, dan hak akses server-side yang terisolasi, serta dilengkapi **Web Profile Publik & Pelacakan Mandiri** sesuai referensi desain *EXPRESS Fast and Clean*.

---

## 🚀 Panduan Instalasi & Menjalankan Aplikasi

### 1. Kebutuhan Sistem
- **PHP** >= 8.2 (direkomendasikan PHP 8.3 atau 8.4)
- Ekstensi PHP: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`
- **Composer** 2.x
- **MySQL Server** 8.0+

### 2. Langkah Instalasi Cepat

```bash
# 1. Clone atau buka direktori repositori
cd /path/to/cleanwash

# 2. Pasang dependensi PHP melalui Composer
composer install

# 3. Siapkan file konfigurasi environment
cp .env.example .env
php artisan key:generate

# 4. Sesuaikan konfigurasi database pada file .env
# Contoh:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=cleanwash
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Jalankan migrasi dan seeder database
php artisan migrate:fresh --seed

# 6. Jalankan server lokal
php artisan serve
```

- **Halaman Utama (Web Profile & Lacak Nota):** **`http://127.0.0.1:8000`**
- **Login Staf Operasional:** **`http://127.0.0.1:8000/login`**

---

## 👥 Daftar Akun Demo (4 Role Operasional)

Seeder telah menyiapkan akun demo untuk setiap peran operasional dengan kredensial bawaan sebagai berikut:

| Peran | Username | Password | Keterangan & Asosiasi | Aksen Warna UI |
|---|---|---|---|---|
| **Admin (Pemilik)** | `admin` | `admin123` | Pemilik usaha laundry (laporan finansial, master data, kelola staf) | **Indigo / Dark Slate** |
| **Kasir** | `kasir` | `kasir123` | Staf penerimaan cucian, cetak nota, pembayaran, & serah pakaian | **Emerald / Hijau** |
| **Produksi** | `produksi` | `produksi123` | Petugas cuci, pengeringan, setrika, timbang aktual, & kerusakan | **Amber / Emas Hangat** |
| **Pengantar** | `pengantar` | `pengantar123` | Kurir pengiriman pakaian bersih ke alamat pelanggan | **Sky / Biru Cerah** |

> **Catatan:** Role pelanggan tidak memerlukan akun login internal. Pelanggan dapat melacak status pesanan secara mandiri dan *real-time* langsung dari halaman utama web profile (*Public Order Tracking*) cukup dengan memasukkan nomor nota (misal `CW-YYYYMMDD-NNN`).

---

## 🛡️ Tabel Matriks Hak Akses per Peran

Aplikasi menerapkan otorisasi ketat di tingkat server (Middleware `role` dan `Policy`), bukan sekadar menyembunyikan menu pada tampilan Blade.

| Fitur / Modul | Admin (Pemilik) | Kasir | Produksi | Pengantar | Publik / Pelanggan |
|---|:---:|:---:|:---:|:---:|:---:|
| **Web Profile & Lacak Status Cucian Mandiri** | ✔ | ✔ | ✔ | ✔ | ✔ (Tanpa Login) |
| **Ringkasan Usaha** (Kas masuk, piutang, laporan kerusakan, omset per layanan) | ✔ | ❌ | ❌ | ❌ | ❌ |
| **Kelola Pengguna** (CRUD 4 akun staf dan penetapan role) | ✔ | ❌ | ❌ | ❌ | ❌ |
| **Kelola Layanan, Tarif & Tahap Produksi** | ✔ | ❌ | ❌ | ❌ | ❌ |
| **Kelola Master Voucher Diskon** | ✔ | ❌ | ❌ | ❌ | ❌ |
| **Kelola Data Pelanggan** | ✔ | ✔ | ❌ | ❌ | ❌ |
| **Buat & Kelola Transaksi, Cetak Nota, Revisi, Batal** | ✔ | ✔ | ❌ | ❌ | ❌ |
| **Pencatatan Pembayaran (DP, Pelunasan, Kembalian)** | ✔ | ✔ | ❌ | ❌ (COD) | ❌ |
| **Ubah Tahap Produksi Berurutan & Berat Aktual** | ✔ | ❌ | ✔ | ❌ | ❌ |
| **Buat Laporan Kerusakan / Kehilangan (Kompensasi)** | ✔ | ✔ | ✔ | ❌ | ❌ |
| **Kelola Kloter & Alur Pengantaran Kurir** | ✔ | ❌ | ❌ | ✔ | ❌ |

> 🔒 **Keamanan Data Pelanggan:** Jika role **Pelanggan** mencoba mengakses data transaksi milik pelanggan lain secara sengaja via URL, server otomatis menggagalkan akses dengan kode status **`403 Forbidden`**.

---

## 📊 Entity Relationship Diagram (ERD)

Diagram ERD di bawah ini memodelkan seluruh tabel, kolom, dan relasi integritas referensial:

```mermaid
erDiagram
    PELANGGAN ||--o{ TRANSAKSI : "memiliki"
    PELANGGAN ||--o| USERS : "terhubung_ke"
    USERS ||--o{ TRANSAKSI : "dibuat_oleh"
    USERS ||--o{ PEMBAYARAN : "diterima_oleh"
    USERS ||--o{ RIWAYAT_STATUS_PRODUKSI : "dicatat_oleh"
    USERS ||--o{ LAPORAN_KERUSAKAN : "dilaporkan_oleh"
    USERS ||--o{ PENGANTARAN : "diantar_oleh"

    JENIS_LAYANAN ||--o{ TARIF_LAYANAN : "memiliki_tarif"
    JENIS_LAYANAN ||--o{ TAHAP_LAYANAN : "memiliki_alur_tahap"
    JENIS_LAYANAN ||--o{ TRANSAKSI : "digunakan_pada"

    VOUCHER ||--o{ TRANSAKSI : "diterapkan_pada"

    TRANSAKSI ||--|{ DETAIL_PAKAIAN : "memuat_item"
    TRANSAKSI ||--o{ RIWAYAT_STATUS_PRODUKSI : "memiliki_riwayat"
    TRANSAKSI ||--o{ PERUBAHAN_TRANSAKSI : "mencatat_revisi"
    TRANSAKSI ||--o{ PEMBAYARAN : "memiliki_pembayaran"
    TRANSAKSI ||--o{ LAPORAN_KERUSAKAN : "memiliki_klaim"
    TRANSAKSI ||--o{ ITEM_PENGANTARAN : "dijadwalkan_pada"

    DETAIL_PAKAIAN ||--o{ LAPORAN_KERUSAKAN : "item_rusak"
    TAHAP_LAYANAN ||--o{ RIWAYAT_STATUS_PRODUKSI : "merujuk_tahap"
    PENGANTARAN ||--|{ ITEM_PENGANTARAN : "memuat_kloter"

    PELANGGAN {
        bigint id PK
        string nama
        string no_telepon UK
        text alamat
        boolean berhak_bayar_setelah_ambil
        timestamps timestamps
    }

    USERS {
        bigint id PK
        string nama
        string username UK
        string password
        enum role
        bigint pelanggan_id FK "nullable"
        timestamps timestamps
    }

    JENIS_LAYANAN {
        bigint id PK
        string nama UK
        enum metode_hitung "BERAT | JUMLAH"
        string satuan "kg | pcs"
        text deskripsi "nullable"
        timestamps timestamps
    }

    TARIF_LAYANAN {
        bigint id PK
        bigint jenis_layanan_id FK
        enum tingkat_kecepatan "REGULER | EXPRESS"
        bigint harga
        date berlaku_mulai
        date berlaku_sampai "nullable"
        timestamps timestamps
    }

    TAHAP_LAYANAN {
        bigint id PK
        bigint jenis_layanan_id FK
        string nama_tahap
        integer urutan
        timestamps timestamps
    }

    VOUCHER {
        bigint id PK
        string nomor_voucher UK
        bigint nilai_potongan
        date masa_berlaku
        enum status_penggunaan "AKTIF | SUDAH_DIGUNAKAN"
        timestamps timestamps
    }

    TRANSAKSI {
        bigint id PK
        string no_nota UK
        datetime tanggal_terima
        bigint pelanggan_id FK
        bigint jenis_layanan_id FK
        enum tingkat_kecepatan "REGULER | EXPRESS"
        decimal berat_aktual
        integer jumlah_pakaian
        bigint harga_satuan_tersimpan
        bigint total_biaya
        enum status_pembayaran "Belum Lunas | Lunas | Tertunda"
        enum status_transaksi "Diterima | Dicuci | Dikeringkan | Disetrika | Selesai | Sudah Diambil | Dibatalkan"
        text catatan_khusus "nullable"
        bigint voucher_id FK "nullable"
        text alasan_batal "nullable"
        datetime tanggal_serah "nullable"
        bigint dibuat_oleh FK
        timestamps timestamps
    }

    DETAIL_PAKAIAN {
        bigint id PK
        bigint transaksi_id FK
        string nama_pakaian
        integer jumlah
        decimal berat
        string kondisi_awal "nullable"
        timestamps timestamps
    }

    RIWAYAT_STATUS_PRODUKSI {
        bigint id PK
        bigint transaksi_id FK
        bigint tahap_layanan_id FK "nullable"
        string nama_tahap
        datetime waktu_ubah
        text catatan "nullable"
        bigint petugas_id FK
        timestamps timestamps
    }

    PERUBAHAN_TRANSAKSI {
        bigint id PK
        bigint transaksi_id FK
        enum jenis_perubahan "BERAT | LAYANAN"
        string nilai_lama
        string nilai_baru
        bigint selisih_biaya
        datetime waktu
        bigint petugas_id FK
        timestamps timestamps
    }

    PEMBAYARAN {
        bigint id PK
        bigint transaksi_id FK
        bigint jumlah
        datetime tanggal_bayar
        enum jenis "DP | PELUNASAN"
        enum metode_pembayaran "TUNAI | TRANSFER | QRIS"
        text catatan "nullable"
        bigint petugas_id FK
        timestamps timestamps
    }

    LAPORAN_KERUSAKAN {
        bigint id PK
        bigint transaksi_id FK
        bigint detail_pakaian_id FK "nullable"
        enum jenis_kejadian "RUSAK | HILANG"
        text deskripsi
        bigint nilai_kompensasi
        datetime tanggal
        bigint petugas_id FK
        timestamps timestamps
    }

    PENGANTARAN {
        bigint id PK
        datetime tanggal
        text keterangan "nullable"
        bigint petugas_id FK
        timestamps timestamps
    }

    ITEM_PENGANTARAN {
        bigint id PK
        bigint pengantaran_id FK
        bigint transaksi_id FK
        enum status "Menunggu | Diambil | Dalam Perjalanan | Diterima | Gagal"
        text alasan_gagal "nullable"
        datetime jadwal_ulang "nullable"
        integer jumlah_gagal
        datetime waktu_diterima "nullable"
        timestamps timestamps
    }
```

---

## ⚙️ Implementasi 11 Aturan Bisnis & Pengujian

Aplikasi telah lulus **62 automated feature tests** tanpa kegagalan:

1. **Biaya & Snapshot Tarif Satuan:** Biaya dihitung dari `tarif satuan × (berat/jumlah) − voucher` (minimal Rp 0). Tarif satuan disimpan permanen di kolom `harga_satuan_tersimpan` pada transaksi sehingga kenaikan tarif di masa depan tidak merubah nilai nota lama.
2. **Validasi Fisik Cucian:** Berat/jumlah wajib `> 0`. Transaksi wajib memuat minimal 1 baris detail pakaian saat dibuat.
3. **Validasi Voucher Tunggal:** Voucher hanya sah jika berstatus `AKTIF` dan belum kedaluwarsa. Setelah nota tersimpan, status voucher berubah menjadi `SUDAH_DIGUNAKAN` dalam transaksi basis data atomic (`DB::transaction`).
4. **Kalkulasi Sisa Tagihan & Kembalian:** Sisa tagihan dihitung dari `total − voucher − pembayaran − kompensasi`. Pembayaran kurang menghasilkan status `Belum Lunas` dan mencatat sisa; pelunasan menghitung kembalian.
5. **Pembatalan Transaksi:** Hanya dapat dilakukan saat cucian masih berstatus `Diterima` (belum diproses produksi). Alasan pembatalan wajib diisi. Jika terdapat pembayaran, nota ditandai perlu refund. Voucher yang dipakai dikembalikan ke status `AKTIF` jika masa berlakunya masih aktif.
6. **Revisi Berat/Layanan:** Menghitung ulang total biaya dan mencatat ke tabel `perubahan_transaksi`. Jika total baru lebih kecil dari jumlah yang sudah dibayar, sistem otomatis menampilkan selisih sebagai kelebihan bayar yang harus dikembalikan.
7. **Tahapan Produksi Berurutan:** Tahap produksi hanya dapat bergerak maju berurutan sesuai urutan (`urutan`) pada `tahap_layanan`. Mencoba melompat urutan tahap ditolak oleh sistem. Setiap perubahan dicatat pada `riwayat_status_produksi` lengkap dengan waktu dan petugas. Saat tahap terakhir selesai, status pesanan otomatis menjadi `Selesai`.
8. **Kompensasi Kerusakan/Kehilangan:** Petugas dapat mencatat insiden pakaian rusak atau hilang. Nilai kompensasi yang diberikan otomatis memotong sisa tagihan pelanggan. Jika kompensasi menutup seluruh sisa, status pembayaran menjadi `Lunas`.
9. **Serah Pakaian & Hak Bayar Setelah Ambil:** Pakaian hanya boleh diserahkan jika sudah berstatus `Selesai`. Jika belum lunas, penyerahan ditolak kecuali pelanggan memiliki hak khusus `berhak_bayar_setelah_ambil`, yang mengubah status pembayaran menjadi `Tertunda`. Tanggal serah dicatat dan status transaksi menjadi `Sudah Diambil`.
10. **Pengantaran Kurir & Batas Gagal 3x:** Pengantaran hanya dapat dibuat untuk transaksi berstatus `Selesai` dengan alamat lengkap. Satu pengantaran mendukung banyak transaksi dari berbagai pelanggan (batching). Alur status item: `Menunggu` &rarr; `Diambil` &rarr; `Dalam Perjalanan` &rarr; `Diterima` / `Gagal`. Gagal wajib mengisi alasan. Jika pengantaran gagal mencapai 3 kali, sistem otomatis menyarankan pelanggan untuk mengambil cucian sendiri di outlet CleanWash.
11. **Proteksi Hapus Layanan Aktif:** Master layanan yang sedang dipakai oleh transaksi aktif tidak dapat dihapus (`restrictOnDelete` / pengecekan controller).

---

## 🧪 Menjalankan Automated Feature Test

Jalankan perintah berikut untuk menguji seluruh aturan bisnis dan otorisasi:

```bash
php artisan test
```

Hasil pengujian: **62 tests passed, 257 assertions (100% lulus)**.
