# Requirement CRUD Customer

## Tujuan

Menyediakan pengelolaan data customer pada modul POS menggunakan pola layout admin dan Blade yang sudah digunakan modul Supplier.

## Data

Tabel `customers` memiliki kolom `id`, `name`, `customer_image`, `mobile_no`, `email`, `address`, `status`, `created_by`, `updated_by`, `created_at`, dan `updated_at`. Kolom profil dapat bernilai null; `status` berupa tiny integer dengan nilai bawaan `1`.

## Fitur

- Menampilkan daftar customer beserta nama, foto, nomor telepon, email, alamat, status, serta tindakan edit dan hapus.
- Menambah, mengubah, dan menghapus customer.
- Mengunggah foto JPG, JPEG, PNG, atau WebP dengan ukuran maksimum 2 MB.
- Memproses foto menggunakan Intervention Image 2.7 dan GD, menjaga rasio gambar, serta membatasi dimensi maksimal menjadi 300 x 300 piksel.
- Mengganti foto saat edit dan membersihkan file foto lama ketika diganti atau customer dihapus.
- Menyimpan foto di `public/upload/customer_images` agar dapat diakses melalui `asset()`.
- Mencatat ID pengguna yang membuat dan terakhir mengubah data jika pengguna sedang login.

## Implementasi

- Controller: `App\Http\Controllers\Pos\CustomerController`.
- Model: `App\Models\Customer`.
- Migration: membuat tabel `customers` sesuai skema yang diminta.
- Blade: `resources/views/backend/customer/` dengan pola halaman modul Supplier.
- Route bernama `customer.all`, `customer.add`, `customer.store`, `customer.edit`, `customer.update`, dan `customer.delete`.
- Menu Customer tersedia di sidebar admin.

## Verifikasi dan Eksekusi

- Jalankan `php artisan route:list --name=customer` untuk memeriksa route.
- Jalankan `php artisan migrate` untuk membuat tabel.
- Uji tambah, edit, ganti foto, hapus, dan validasi foto pada halaman Customer setelah login ke aplikasi.
