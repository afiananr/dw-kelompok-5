# Integrasi OLAP View — 05-dashboard

## Isi perubahan
- `olap.php`: halaman OLAP View dengan enam pilihan query MDX (BQ1-A, BQ1-B, BQ2, BQ3, BQ4, BQ5).
- `index.php`: navigasi baru ke OLAP View.
- `analysis.php`: tautan dua arah dari setiap BQ ke query OLAP.
- `tomcat-mondrian/WEB-INF/queries/*.jsp`: fragmen query JPivot untuk disalin ke aplikasi Mondrian.

## Cara memasang

1. Backup folder dashboard yang sedang berjalan.
2. Ekstrak isi folder `05-dashboard` ke folder dashboard PHP yang sedang digunakan, lalu izinkan overwrite untuk `index.php` dan `analysis.php`. File `api/` tidak diubah.
3. Salin enam file dari `tomcat-mondrian/WEB-INF/queries/` ke:
   `C:\xampp\tomcat\webapps\mondrian\WEB-INF\queries\`
   Jangan menghapus `OnlineSales.xml` atau file query lain yang sudah ada.
4. Pastikan aplikasi Mondrian memiliki `testpage.jsp` di root webapp dan `testpage.jsp` memuat query berdasarkan parameter `query` dengan prefix `/WEB-INF/queries/` dan suffix `.jsp` (sesuai pola include JPivot yang sudah digunakan).
5. Restart Tomcat jika diperlukan, lalu buka `olap.php` dari dashboard.

## Endpoint yang digunakan
- XMLA: `http://localhost:8080/mondrian/xmla`
- JPivot page: `http://localhost:8080/mondrian/testpage.jsp?query=<query-key>`
- DataSource: `Provider=Mondrian;DataSource=Online Sales Data Warehouse;`
- Catalog: `Online Sales Schema`
- Cube: `Online Sales Cube`

## Catatan penting
- Query MDX disediakan untuk mata uang AUD agar agregasi nilai penjualan tidak menjumlahkan beberapa mata uang berbeda.
- Jika path `testpage.jsp` pada instalasi Mondrian berbeda, sesuaikan konstanta URL pada `olap.php`.
- Nama hierarchy dan level MDX disusun mengikuti `schema.xml` pekan 13 yang tersedia. Jalankan dan validasi masing-masing query di JPivot; query yang belum pernah diuji tidak dianggap tervalidasi.
- BQ1 memiliki dua query terpisah: tahunan dan bulanan. Total ada enam query untuk lima Business Questions.
