# Purchasing Study Cost

Aplikasi Laravel 12 untuk permintaan quotation tooling antara Purchasing dan supplier. Purchasing menerbitkan satu RFQ kepada beberapa supplier. Setiap supplier mengisi penawaran di akunnya. Total penawaran final tersedia pada halaman perbandingan RFQ. Modul Studi Biaya sebelumnya tersedia dari navigasi Purchasing.

## Menjalankan di Laragon

Gunakan PHP CLI 64-bit versi 8.2 atau lebih baru yang kompatibel dengan dependensi terkunci dan Composer 2. Aktifkan ekstensi yang diperiksa Composer, termasuk PDO SQLite, mbstring, fileinfo dan XML. Buka terminal Laragon atau PowerShell di direktori yang berisi file `artisan` dan `composer.json`. Pada hasil clone GitHub, aplikasi berada di subfolder `purchasing-cost-study`.

~~~powershell
composer install
composer setup
php artisan purchasing:user
php artisan serve
~~~

Buka **http://127.0.0.1:8000** dan masuk dengan email serta kata sandi yang dibuat melalui perintah ketiga. Pada instalasi yang sudah memiliki akun Purchasing, jalankan perintah pembuatan akun hanya ketika memerlukan akun tambahan. Perintah setup dapat diulang untuk menerapkan migrasi ke database yang sudah ada.

## Alur quotation tooling

1. Buka **Supplier**, daftarkan nama perusahaan dan email, lalu bagikan tautan aktivasi secara pribadi. Supplier menentukan kata sandinya sendiri. Tautan aktivasi berlaku tujuh hari dan bisa dibuat ulang untuk akun yang belum aktif.
2. Pilih **Quotation → Buat RFQ**. Isi referensi unik, kurs IDR per 1 CNY, target respons bila diperlukan, dan supplier penerima. Periksa identitas part serta operasi. Tambah atau hapus part dan operasi sesuai kebutuhan, lalu pilih **Terbitkan ke supplier**. Spesifikasi dan kurs menjadi acuan bersama untuk semua penerima.
3. Supplier membuka **Permintaan saya → Isi penawaran**. Part, material, thickness, process, homeline, status tooling, OP/ST, dan jenis tooling berasal dari Purchasing. Jumlah Dies/Jig/CF, tonnage, die height, kategori, dan kurs juga ditetapkan oleh Purchasing. Supplier cukup mengisi harga penawaran CNY per operasi. **Simpan draf** memungkinkan isian dilanjutkan pada perangkat lain.
4. Setelah setiap operasi memiliki harga, pilih **Kirim penawaran final**. Nilai nol menyatakan operasi tanpa biaya. Harga kosong diizinkan pada draf. Target respons adalah tanggal rencana. Penawaran final dikunci, dan Purchasing dapat melihat rinciannya serta mencetaknya ke PDF.
5. Buka RFQ di akun Purchasing untuk membandingkan total CNY dan IDR dari seluruh penawaran final. Detail harga pada draf hanya terlihat oleh pemiliknya.

## Kesesuaian lembar Quotation Tooling

| Bagian lembar | Penerapan |
| --- | --- |
| Supplier Name dan Supplier Logo | Nama dari akun supplier. Purchasing dapat memasang logo opsional dari halaman RFQ sebelum penawaran final. |
| No, NEW/COMMON/MODIFY, Part No., Part Name, Material Spec, Thickness | Part bernomor urut otomatis dengan satu atau beberapa operasi |
| Process Name, Homeline, NEW DIES/MODIF/COMMON, OP/ST, Process Name tooling, TOOLING | Identitas dan spesifikasi tiap operasi |
| Dies, Jig, CF, Tonnage, Die Height, Category | Ditentukan Purchasing dan ditampilkan sebagai informasi baca-saja untuk supplier |
| Exchange Rate, Currency (CNY), IDR | Kurs per RFQ dan kalkulasi desimal di server |
| TOTAL | Jumlah Dies/Jig/CF, harga CNY, dan hasil konversi IDR seluruh operasi |

Harga CNY merupakan harga **per baris operasi**. IDR = harga CNY × kurs. Jumlah dies, jig, dan CF dijumlahkan secara terpisah. Total IDR dihitung dengan presisi penuh lalu ditampilkan dua desimal, sesuai spreadsheet. Harga kosong menghasilkan sel IDR kosong (ditampilkan sebagai tanda pisah).

Formulir awal menyediakan empat operasi stamping dan satu CF. Untuk memasang data contoh part internal, tempatkan berkas `tooling-template.json` di `storage/app/private/`. Laravel membacanya saat formulir RFQ baru dibuka. Data referensi, kurs, part, dan operasi dapat diedit sebelum publikasi. Spreadsheet, akun, dan harga transaksi disimpan di lingkungan masing-masing. Tidak diperlukan unggahan Excel, SMTP, atau proses build Node.js.

## Penggunaan oleh supplier eksternal

Pasang aplikasi di server PHP yang dapat diakses supplier melalui HTTPS. Arahkan document root ke **public/**, tetapkan **APP_URL** sesuai domain, **APP_ENV=production**, **APP_DEBUG=false** dan **SESSION_SECURE_COOKIE=true**. Pastikan server dapat menulis ke **storage**, **bootstrap/cache**, dan lokasi database. Konfigurasikan origin publik sebelum membagikan tautan aktivasi. Simpan APP_KEY dan cadangan database secara privat. Alamat localhost pada Laragon digunakan untuk pengujian di komputer sendiri.

## Struktur dan pengujian

Controller menangani alur HTTP, Form Request memvalidasi masukan, model Eloquent menyimpan RFQ dan penawaran, dan `app/Domain/Tooling/ToolingTotals.php` menghitung nominal. Markup Blade ada di `resources/views/tooling`, styling di `public/css/tooling.css`, dan interaksi formulir di `public/js/tooling.js`. Nomor revisi pada penawaran mencegah perubahan tab lama menimpa draf yang lebih baru.

~~~powershell
composer test
~~~

Petunjuk editor dan perhitungan modul **Studi Biaya** tersedia di [panduan modul](STUDI-BIAYA.md).
