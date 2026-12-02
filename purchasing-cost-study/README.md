# Summary Study Cost

Aplikasi Laravel 12 untuk membandingkan target engineering dengan quotation supplier, memilih pemenang per kelompok part, dan mencetak persetujuan biaya. Contoh **Renewal Dies MMKI 4L45W Batch 2** berisi data dari PDF yang dilampirkan.

## Menjalankan di Laragon pada Windows

1. Ekstrak ZIP ke folder **C:\laragon\www**. Pastikan file **C:\laragon\www\summary-study-cost\artisan** tersedia.
2. Pilih PHP 8.2 atau lebih baru yang kompatibel dengan Laravel 12, gunakan Composer 2, lalu buka Terminal Laragon atau PowerShell yang mengenali perintah **php** dan **composer**. Gunakan PHP 64-bit. Aktifkan **pdo_sqlite**, **mbstring**, **openssl**, **fileinfo**, **dom** dan **xml** pada PHP CLI. Composer memeriksa dependensi tambahan.
3. Jalankan perintah di bawah. Instalasi pertama memerlukan internet untuk mengambil paket Composer.

~~~powershell
cd C:\laragon\www\summary-study-cost
composer install
composer setup
php artisan serve
~~~

Buka **http://127.0.0.1:8000**. Pilih **Buat salinan Batch 2** untuk membuka contoh lengkap atau isi judul pada **Buat studi baru**. Tombol contoh selalu membuat dokumen baru. Perintah **composer setup** membuat **.env**, mengisi kunci aplikasi bila masih kosong, membuat file SQLite, dan menjalankan migrasi. Perintah ini bisa diulang untuk instalasi yang sama. Aset CSS dan JavaScript disajikan langsung oleh Laravel. Jika menggunakan virtual host Laragon, arahkan document root ke folder **public**.

Data tersimpan di **database/database.sqlite**. Setiap studi memiliki nomor revisi. Jika tab lain telah menyimpan revisi baru, aplikasi meminta pengguna menyelesaikan konflik sebelum mengganti data tersebut. Aplikasi disiapkan untuk penggunaan lokal di Laragon.

## Mengisi dan mencetak studi

| Bagian | Isi yang dapat diubah |
| --- | --- |
| Part & operasi | Part number dan part name multibaris, gambar part, supplier pemenang, jumlah part number award, description, jenis operasi, target engineering, catatan target, quotation per supplier |
| Keikutsertaan dan referensi | Status per pasangan part–supplier, referensi penawaran gabungan, anotasi atas dan bawah tabel |
| Supplier | Nama, jenis quotation, tanggal, catatan, jumlah angka desimal untuk profit rekap |
| Identitas studi | Judul, perusahaan, alamat footer, label anggaran engineering, ukuran kertas A3 atau A4 |
| Catatan & persetujuan | Catatan tambahan, nama, jabatan, dan gambar tanda tangan untuk Prepared, Checked, Approved, dan Acknowledge |

1. Pilih kelompok part di sisi kiri. Gunakan **+ Tambah part**, **+ Operasi**, dan tab **Supplier** untuk menambah struktur studi.
2. Ketik nominal rupiah bulat, misalnya **120000000**, **120.000.000**, atau **Rp 120.000.000**. Biarkan kosong ketika supplier belum memberi harga. Isi **0** untuk penawaran bernilai nol.
3. Untuk menempel dari Excel, gunakan urutan **Description → Target → harga setiap supplier**. Tempel mulai dari salah satu kolom tersebut. Blok Excel berisi harga, gap, dan persen juga dikenali bila ada penanda **%**. Gunakan sel harga untuk nilai supplier. Gap dan persentase dihitung ulang di server.
4. Pada bagian **Keikutsertaan dan referensi supplier**, pilih **Menawar**, **Tidak ikut**, atau **Gabungan**. Untuk harga yang sudah mencakup part lain, masukkan referensi seperti **Gang AL18** pada part yang biayanya sudah tercakup. Status tidak ikut tampil abu-abu di laporan. Harga yang sebelumnya diisi tetap tersedia apabila supplier diaktifkan kembali.
5. Pilih pemenang dan isi **Jumlah part number award** sesuai jumlah item renewal yang diberikan. Jumlah ini dapat berbeda dari jumlah baris pada kolom Part Number karena kolom tersebut juga dapat mencantumkan nomor assembly dan alias.
6. Klik **Simpan studi** untuk menyimpan ke database. Perubahan yang sedang diketik juga dicadangkan sebagai draf di browser apabila penyimpanan browser tersedia. **Lihat lembar cetak** menyimpan perubahan sebelum membuka laporan. Gunakan **Cetak / Simpan PDF**, pilih ukuran kertas yang sama dengan studi, gunakan skala 100%, dan matikan header/footer tambahan dari browser.

Foto part pada contoh berasal dari PDF. Kotak tanda tangan pada salinan baru disediakan untuk persetujuan dokumen tersebut.

## Pencocokan dengan PDF Batch 2

Contoh berisi tujuh kelompok part, 28 operasi, dan enam supplier. Dua kelompok **BULKHEAD 2ND SEAT STRIKER RH/LH** ikut masuk rekap. Angka referensi untuk pemeriksaan setelah instalasi adalah sebagai berikut.

| Rekap | Total |
| --- | ---: |
| Target engineering | Rp 8.324.867.205 |
| GTI | Rp 6.655.060.000 |
| YOSKA | Rp 905.000.000 |
| SJM | Rp 11.421.000.000 |
| OSI | Rp 9.653.480.000 |
| TCF | Rp 1.707.335.000 |
| Sasahara | Rp 13.712.979.000 |
| Total award GTI + YOSKA | Rp 7.560.060.000 |
| Cost saving | Rp 764.807.205 (9,2%) |

GTI mendapat empat kelompok dengan total enam part number. YOSKA mendapat tiga kelompok dengan total empat part number. Pada contoh, alokasi jumlah item per kelompok diisi berurutan **1, 2, 1, 1, 1, 2, 2** berdasarkan nomor detail dan catatan total award pada PDF. Angka per kelompok dapat diedit.

### Aturan perhitungan

- **Gap profit** dihitung sebagai target engineering dikurangi quotation. **Profit (%)** dihitung sebagai gap dibagi target, dikali 100. Nilai rupiah disimpan sebagai bilangan bulat, sementara pembulatan persentase dilakukan saat ditampilkan.
- **Common AL18** merupakan keterangan target untuk proses bersama. **Gang AL18** merupakan referensi penawaran gabungan OSI. Anggaran part gabungan masuk basis perbandingan supplier tanpa menambah harga quotation lagi. Anotasi SJM **Rp295,000,000** dan **Rp0** pada kelompok kedua disimpan sebagai teks referensi dan dikecualikan dari penjumlahan operasi.
- Untuk supplier yang belum mengisi semua proses reguler, rekap part menampilkan status **belum lengkap**. Subtotal quotation menjumlahkan harga yang sudah diisi. Basis profit penawaran parsial memakai target pada baris yang memiliki harga. Penghematan award hanya memperhitungkan kelompok ber-pemenang dengan penawaran lengkap.
- Harga proses tambahan tanpa target masuk total biaya. Gap barisnya sebesar nilai negatif quotation, dan tampilan **−100%** mengikuti konvensi baris tambahan di PDF. Untuk pembagian biasa dengan target nol, persentase tampil sebagai tanda pisah.
- Pada kelompok 5 untuk OSI, PDF mencantumkan profit **−3%** di baris PROFIT, tetapi total target **Rp 2.213.609.205** dan quotation **Rp 2.222.090.000** menghasilkan **−0,38%**. Aplikasi memakai hasil perhitungan tersebut untuk kedua baris rekap. Sel kosong yang dapat dihitung pada scan juga diisi menurut rumus.

## Memindahkan draf dari HTML lama

Jika sebelumnya mengisi file HTML di browser, buka file HTML lama di browser dan profil yang sama. Melalui Developer Tools → Console, jalankan potongan berikut untuk mengunduh salinan draf.

~~~javascript
const draft = localStorage.getItem('sl_quot_v1');
if (draft) {
    const url = URL.createObjectURL(new Blob([draft], {type: 'application/json'}));
    const link = document.createElement('a');
    link.href = url;
    link.download = 'draf-study-cost.json';
    link.click();
    setTimeout(() => URL.revokeObjectURL(url), 1000);
} else {
    console.info('Draf tidak ditemukan pada browser atau lokasi file ini.');
}
~~~

Buat studi kosong di Laravel. Buka **Identitas studi → Impor draf dari HTML lama** dan pilih JSON tersebut. Periksa jumlah part number award, tanggal, data tambahan, dan supplier pemenang sebelum menyimpan. Format lama memperkirakan jumlah award dari banyaknya baris part number.

## Struktur kode

| Lokasi | Tanggung jawab |
| --- | --- |
| app/Domain/StudyCost/StudyCalculator.php | Perhitungan per operasi, part, supplier, dan award |
| app/Domain/StudyCost/Comparison.php | Objek perbandingan harga yang menyimpan target, quotation, dan kelengkapan, serta menghitung gap dan persen |
| app/Domain/StudyCost/Display.php | Format rupiah, persentase, tanggal Indonesia, dan lokasi gambar untuk laporan |
| app/Domain/StudyCost/StudyTemplate.php | Pembuatan studi kosong atau salinan contoh |
| app/Models/Study.php | Model Eloquent untuk satu dokumen studi beserta revisinya |
| app/Http/Requests/StudyRequest.php dan app/Rules/WorksheetImage.php | Validasi struktur, referensi supplier, angka, tanggal, dan gambar |
| app/Http/Controllers/StudyController.php | Daftar, buat, edit, pratinjau, simpan, dan cetak |
| resources/views | Markup Blade untuk daftar studi, komponen formulir, dan laporan |
| public/css | Stylesheet aplikasi dan stylesheet cetak |
| public/js | Kelas editor dan worksheet, pembaca draf lama, serta penyesuaian ukuran cetak |
| database/templates/batch-2.json | Data referensi Batch 2 yang dapat diperiksa per operasi |
| tests | Pengujian angka acuan, penawaran kosong/nol, alur simpan, cetak, dan konflik revisi |

Satu worksheet tersimpan sebagai satu dokumen JSON di SQLite. Nomor supplier internal menjaga relasi harga saat nama supplier diubah. Judul, nomor revisi, dan waktu penyimpanan tersedia sebagai kolom tersendiri. Penyimpanan dengan pemeriksaan revisi mengganti dokumen dalam satu operasi database.

## Pengujian setelah instalasi

~~~powershell
composer test
~~~

PHPUnit menggunakan SQLite dalam memori. Pengujian mencakup enam subtotal supplier, total target dan award pada PDF, proses tambahan, gang/common, penyimpanan studi kosong dan studi contoh, validasi referensi, rendering laporan, dan penolakan penulisan dari revisi lama.
