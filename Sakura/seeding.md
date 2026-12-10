# Spesifikasi Data Seeder Sistem Sakura (`seeding.md`)

Dokumen ini merinci seluruh data bawaan (akun pengguna, profil vendor, paket layanan, galeri foto, portofolio, transaksi contoh, pengaturan sistem, paket langganan, serta galeri inspirasi) yang dihasilkan oleh [DatabaseSeeder.php](file:///c:/xampp/htdocs/Lomba/LombaBPYESC/Sakura/database/seeders/DatabaseSeeder.php).

Seluruh operasi di dalam seeder bersifat **idempotent** (`updateOrCreate` / pengecekan data yang sudah ada) sehingga aman dijalankan berulang kali.

---

## 1. Perintah Menjalankan Seeder

```bash
# Migrasi skema sekaligus menjalankan seeder penuh
php artisan migrate --seed

# Atau jalankan seeder saja pada database yang sudah termigrasi
php artisan db:seed
```

---

## 2. Daftar Akun Pengguna (`users`)

Password default untuk seluruh akun demo adalah **`password123`** (status `active`, `email_verified_at` terisi otomatis).

| Role | Nama | Email | WhatsApp | Status Akun / Vendor | Keterangan |
|---|---|---|---|---|---|
| `admin` | Admin Sakura | `admin@sakura.test` | `081100000001` | `active` | Administrator utama pengelola validasi, transaksi, moderasi, inspirasi, dan pengaturan. |
| `vendor` | Raden Ayu Larasati | `vendor.approved@sakura.test` | `081200000002` | `approved` | Pemilik **Sekar Jagad Wedding Organizer** (Yogyakarta). Memiliki 3 paket aktif, 2 album portofolio, logo (`cover_url` kosong untuk input manual), dan riwayat transaksi selesai. |
| `vendor` | Nadia Prameswari | `vendor.aksara@sakura.test` | `081500000005` | `approved` | Pemilik **Aksara Wedding Story** (Jakarta Selatan). Rating `4.6` (`12` ulasan), 3 paket aktif. |
| `vendor` | Raka Wibisono | `vendor.bumi@sakura.test` | `081600000006` | `approved` | Pemilik **Bumi Lestari Event** (Bandung). Vendor baru (rating `0`, `0` ulasan), 2 paket aktif. |
| `vendor` | Dewi Anggraini | `vendor.jember1@sakura.test` | `082100000011` | `approved` | Pemilik **Jember Heritage Wedding** (Jember). Rating `4.7` (`28` ulasan), 5 paket aktif. |
| `vendor` | Fajar Ramadhan | `vendor.jember2@sakura.test` | `082100000012` | `approved` | Pemilik **Ratu Gading Organizer** (Jember). Rating `4.9` (`42` ulasan), 5 paket aktif. |
| `vendor` | Siti Nurhaliza | `vendor.jember3@sakura.test` | `082100000013` | `approved` | Pemilik **Pendopo Ajung Wedding** (Jember). Rating `4.5` (`18` ulasan), 4 paket aktif. |
| `vendor` | Bayu Setiawan | `vendor.jember4@sakura.test` | `082100000014` | `approved` | Pemilik **Sakura Timur WO** (Banyuwangi). Rating `4.3` (`12` ulasan), 5 paket aktif. |
| `vendor` | Rina Kartika | `vendor.jember5@sakura.test` | `082100000015` | `approved` | Pemilik **Lumajang Garden Party** (Lumajang). Rating `4.4` (`15` ulasan), 4 paket aktif. |
| `vendor` | Agus Prasetyo | `vendor.jember6@sakura.test` | `082100000016` | `approved` | Pemilik **Probolinggo Royal Wedding** (Probolinggo). Rating `4.6` (`22` ulasan), 5 paket aktif. |
| `vendor` | Bima Pratama | `vendor.pending@sakura.test` | `081300000003` | `pending` | Pemilik **Puspita Atelier & WO** (Bandung). Sudah mengunggah dokumen NIB & KTP dan menunggu persetujuan Admin. |
| `pelanggan` | Andini & Raditya | `pelanggan@sakura.test` | `081400000004` | `active` | Akun pengantin (`couple_name`: `Andini & Raditya`, target `2026`). Memiliki 1 booking konfirmasi dan 1 transaksi selesai beserta ulasan. |

---

## 3. Dokumen Wajib Verifikasi Vendor (`verification_documents`)

| Slug | Nama Dokumen | Wajib | Format Diizinkan | Maks Ukuran |
|---|---|---|---|---|
| `nib` | NIB (Nomor Induk Berusaha) | Ya | `pdf,jpg,jpeg,png` | `5120` KB (5 MB) |
| `ktp_pemilik` | KTP Pemilik | Ya | `pdf,jpg,jpeg,png` | `5120` KB (5 MB) |
| `selfie_ktp` | Selfie Memegang e-KTP | Tidak | `pdf,jpg,jpeg,png` | `5120` KB (5 MB) |
| `foto_kantor` | Foto Kantor / Studio | Tidak | `pdf,jpg,jpeg,png` | `5120` KB (5 MB) |

- Vendor `approved` (`Sekar Jagad Wedding Organizer`) dan `pending` (`Puspita Atelier & WO`) masing-masing dibekali 1 record `VendorVerification` beserta 2 berkas PDF dummy privat (`storage/app/private/vendor_verifications/{id}/...`).

---

## 4. Kategori & Paket Layanan (`package_categories`, `packages`, `package_images`)

### 4.1 Kategori Paket
1. `intimate-akad` — **Intimate & Akad**
2. `royal-ballroom` — **Royal Ballroom**
3. `outdoor-garden` — **Outdoor Garden**

### 4.2 Daftar Paket Aktif (Total 36 Paket)

Setiap paket disisakan **1 gambar cover + thumbnail** (selebihnya dikosongkan agar dapat diinput manual), dilengkapi fasilitas dasar, `seedCostBreakdowns()` dengan `pos_key`, dan timeline (`H-30` & `Hari-H`).

Ringkasan distribusi paket:
- **Sekar Jagad Wedding Organizer**: 3 paket (`25 jt` – `65 jt`)
- **Aksara Wedding Story**: 3 paket (`80 jt` – `120 jt`)
- **Bumi Lestari Event**: 2 paket (`35 jt` – `80 jt`)
- **Jember Heritage Wedding** (`vendor.jember1@sakura.test`): 5 paket (`18 jt` – `95 jt`, Jember)
- **Ratu Gading Organizer** (`vendor.jember2@sakura.test`): 5 paket (`15 jt` – `140 jt`, Jember)
- **Pendopo Ajung Wedding** (`vendor.jember3@sakura.test`): 4 paket (`17 jt` – `70 jt`, Jember)
- **Sakura Timur WO** (`vendor.jember4@sakura.test`): 5 paket (`19 jt` – `85 jt`, Banyuwangi / Bondowoso / Jember)
- **Lumajang Garden Party** (`vendor.jember5@sakura.test`): 4 paket (`16 jt` – `65 jt`, Lumajang / Jember Selatan)
- **Probolinggo Royal Wedding** (`vendor.jember6@sakura.test`): 5 paket (`14 jt` – `110 jt`, Probolinggo / Jember)

---

## 5. Portofolio Vendor (`vendor_portfolios`, `vendor_portfolio_images`)

Vendor **Sekar Jagad Wedding Organizer** memiliki 1 gambar logo (`vendors/demo_logo.png`, `cover_url = null`), dan 2 album portofolio dengan **1 foto cover + thumbnail** per album:

1. **Pernikahan Adat Jawa Klasik - Yogyakarta** (`indoor`, kota `Yogyakarta`, terhubung ke *Paket Intimate Akad & Syukuran*, status `visible`) — **1 foto cover**.
2. **Resepsi Garden Pastel Intimate - Bandung** (`outdoor`, kota `Bandung`, tanpa tautan paket, status `visible`) — **1 foto cover**.

---

## 6. Transaksi Demo Lengkap (`TRX-DEMO-COMPLETED`)

Digunakan untuk menguji alur riwayat, pembayaran, kontrak/invoice PDF, dokumentasi, dan ulasan:
- **Konsultasi**: status `accepted`, 2 pesan chat awal antara `Andini & Raditya` dan `Sekar Jagad WO`.
- **Transaksi**: kode `TRX-DEMO-COMPLETED`, status `completed`, total `Rp 25.000.000`.
- **Quote v1**: status `approved`, `dp_percentage = 30%`, 2 item rincian (*Jasa Wedding Organizer Intimate* `10 jt`, *Dekorasi & Dokumentasi Akad* `15 jt`).
- **Jadwal & Pembayaran**:
  - Termin 1: `DP (30%)` sebesar `Rp 7.500.000` (`paid`, `accepted`)
  - Termin 2: `Pelunasan (70%)` sebesar `Rp 17.500.000` (`paid`, `accepted`)
- **Dokumen & Jadwal**: `OrderSchedule` (`completed`), `Documentation` (`documentations/demo_hari_h.png`), 2 `Invoice`, dan 1 `Contract` (`CTR-TRX-DEMO-COMPLETED`).
- **Ulasan**: Rating `5/5` oleh `Andini & Raditya` beserta balasan vendor, memicu `recalculateRating()` pada `Sekar Jagad WO`.

---

## 7. Pengaturan Sistem & Paket Langganan

### 7.1 Pengaturan Sistem (`system_settings`)
| Key | Nilai Default | Keterangan |
|---|---|---|
| `min_dp_percentage` | `20` | Minimum persentase DP (%) |
| `bad_rating_threshold` | `2.5` | Batas rating buruk vendor |
| `held_expiry_days` | `7` | Durasi held kalender vendor (hari) |
| `vendor_response_hours` | `48` | Batas waktu respons konsultasi vendor (jam) |
| `grace_period_days` | `3` | Masa tenggang overdue pembayaran (hari) |
| `two_way_completion_required` | `0` | Wajib konfirmasi selesai 2 arah sebelum review (`0` = tidak wajib) |
| `free_package_quota` | `5` | Kuota paket aktif gratis untuk vendor |

### 7.2 Paket Langganan (`plans`)
| Slug | Nama | Target Role | Harga (Rp) | Limit / Kuota |
|---|---|---|---:|---|
| `pelanggan-free` | Pengantin Free | `pelanggan` | 0 | Kalkulator 5x/bulan |
| `pelanggan-plus` | Pengantin Plus | `pelanggan` | 99.000 | Unlimited + export PDF penuh |
| `vendor-free` | Mitra Dasar | `vendor` | 0 | Maksimal 5 paket aktif |
| `vendor-pro` | Mitra Pro | `vendor` | 299.000 | Hingga 50 paket aktif + lencana |

---

## 8. Galeri Inspirasi & Palet Warna (`inspirations`, `inspiration_images`)

Total **16 konsep inspirasi** (`published`), dibuat oleh `admin@sakura.test`, masing-masing disisakan **1 foto lokal**, lengkap dengan **Palet Warna**, **4 Info Highlight**, **Urutan Prosesi (`ritual_steps`)**, dan **Ubarampe & Perlengkapan (`equipment_items`)**:

- **4 konsep utama**: *Siraman & Jawa Klasik Berpadu Wangi Melati*, *Taman Terbuka Pastel untuk Resepsi Intimate*, *Sculptural Arch & Nuansa Champagne Nude*, *Editorial Tablescape Linen & Amber Light*.
- **12 konsep tambahan (`seedAdditionalInspirations`)**: *Rustic Barn & Golden Hour Jember*, *Beach Wedding Banyuwangi*, *Modern Javanese di Surabaya*, *Minimalist White Malang*, *Tropical Bali Garden*, *Industrial Chic Jakarta*, *Vintage Heritage Solo*, *Bohemian Rhapsody Yogyakarta*, *Royal Purple Grand Jember*, *Eco Green Sustainable Surabaya*, *Art Deco Glamour Jakarta*, *Pastel Dream Bandung*.
