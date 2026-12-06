# Laporan Progres Pekan 14

**Kelompok:** Kelompok 5  
**Proses bisnis:** Online Sales  
**Database sumber:** MySQL `adventureworks`  
**Database Data Warehouse:** MySQL `dw_kelompok_5`  
**Backend:** PHP pada `dashboard/api/`  
**OLAP Engine:** Mondrian  
**OLAP Tool:** JPivot  
**Web Server OLAP:** Apache Tomcat 9  
**Status:** Implementasi dashboard, Analysis, OLAP view, validasi angka, dan dokumentasi telah disertai bukti screenshot pada folder `tugas_pekan_14/`.

> Pada Pekan 14, pekerjaan difokuskan pada penyelesaian dashboard Online Sales, penyediaan backend API, laman Analysis, integrasi OLAP view menggunakan Mondrian dan JPivot, navigasi antarlaman, serta pemeriksaan kesesuaian angka antara Dashboard, OLAP view, dan SQL. Bukti visual untuk setiap target disertakan sebagai tautan pada tabel capaian. Pengujian angka dilakukan dengan filter mata uang AUD dan perbandingan tahunan 2011–2014.

---

## 1. Target dan Capaian

| No. | Target Pekan 14 | Status | Bukti / Keterangan |
|---:|---|---|---|
| 1 | Menyediakan backend di `dashboard/api/` dengan query berparameter, akses database baca-saja, dan `config.php` yang masuk `.gitignore`. | Selesai berdasarkan bukti yang dilampirkan | Struktur backend: [1_backend.png](tugas_pekan_14/1_backend.png). Implementasi query berparameter: [1_query_berparameter.png](tugas_pekan_14/1_query_berparameter.png). Hak akses user baca-saja: [1_user_read_only.png](tugas_pekan_14/1_user_read_only.png). Pengecualian konfigurasi pada `.gitignore`: [1_config_masuk_gitignore.png](tugas_pekan_14/1_config_masuk_gitignore.png). |
| 2 | Membuat laman Dashboard sesuai wireframe Pekan 10, menjawab minimal lima pertanyaan bisnis, dan menyediakan filter global. | Selesai berdasarkan bukti yang dilampirkan | Dashboard menampilkan lima pertanyaan bisnis: [2_lima_pertanyaan_bisnis_dashboard.png](tugas_pekan_14/2_lima_pertanyaan_bisnis_dashboard.png). Filter global mencakup tahun, semester, kuartal, bulan, kategori produk, wilayah, dan mata uang: [2_filter_global.png](tugas_pekan_14/2_filter_global.png). Fitur cross-filter melalui pemilihan titik pada chart: [2_cross-filter.png](tugas_pekan_14/2_cross-filter.png). Tampilan data bulanan setelah dashboard dijalankan dari awal: [2_mulai_dari_nol_menampilkan_setiap_bulan.png](tugas_pekan_14/2_mulai_dari_nol_menampilkan_setiap_bulan.png). |
| 3 | Membuat laman Analysis mengikuti dimensi pada `schema.xml`, berisi minimal tiga temuan dan tiga rekomendasi, menggunakan `data-v` dan `data-expect`, serta menyediakan Catatan data dan penjelajah. | Selesai berdasarkan bukti yang dilampirkan | Penyesuaian bagian analisis dengan dimensi schema: [3_dimensi_megikuti_schema.png](tugas_pekan_14/3_dimensi_megikuti_schema.png). Penerapan atribut `data-v`: [3_memakai_data-v.png](tugas_pekan_14/3_memakai_data-v.png). Temuan dan rekomendasi: [3_temuan_dan_rekomendasi.png](tugas_pekan_14/3_temuan_dan_rekomendasi.png). Catatan data: [3_catatan.png](tugas_pekan_14/3_catatan.png). Penjelajah data: [3_penjelajah.png](tugas_pekan_14/3_penjelajah.png). |
| 4 | Menyediakan laman OLAP view menggunakan Mondrian dan JPivot pada Tomcat 9, dengan satu query untuk setiap bagian Analysis (minimal lima), serta tautan dua arah antara Analysis dan query OLAP. | Selesai berdasarkan bukti yang dilampirkan | BQ1-A Net Sales dan Transactions per Year: [4_olap_bq1-A.png](tugas_pekan_14/4_olap_bq1-A.png). BQ1-B Net Sales dan Transactions per Month: [4_olap_bq1-B.png](tugas_pekan_14/4_olap_bq1-B.png). BQ2 Product Sales Analysis: [4_olap_bq2.png](tugas_pekan_14/4_olap_bq2.png). BQ3 Territory Sales Analysis: [4_olap_bq3.png](tugas_pekan_14/4_olap_bq3.png). BQ4 Customer Analysis: [4_olap_bq4.png](tugas_pekan_14/4_olap_bq4.png). BQ5 Promotion Analysis: [4_olap_bq5.png](tugas_pekan_14/4_olap_bq5.png). |
| 5 | Menyediakan navigasi tiga laman sehingga dari laman mana pun dua laman lainnya dapat dibuka dengan satu klik. | Selesai berdasarkan bukti yang dilampirkan | Bukti navigasi antarlaman: [5_navigasi_laman.png](tugas_pekan_14/5_navigasi_laman.png). |
| 6 | Memvalidasi bukti angka: angka dari Dashboard atau Analysis harus sama dengan OLAP view dan hasil SQL pembanding, dengan perbandingan per tahun. | Selesai untuk Net Sales, Transaction Count, dan Total Quantity pada mata uang AUD tahun 2011–2014 | Dashboard per tahun: [2011](tugas_pekan_14/6_angka_netsales_dashboard_2011.png), [2012](tugas_pekan_14/6_angka_netsales_dashboard_2012.png), [2013](tugas_pekan_14/6_angka_netsales_dashboard_2013.png), dan [2014](tugas_pekan_14/6_angka_netsales_dashboard_2014.png). Hasil OLAP tahunan: [6_angka_netsales_olap.png](tugas_pekan_14/6_angka_netsales_olap.png). Hasil query SQL pembanding: [6_angka_netsales_sql.png](tugas_pekan_14/6_angka_netsales_sql.png). Rincian angka ditampilkan pada Bagian 1.1. |
| 7 | Menyediakan README berisi langkah menjalankan proyek dari awal, termasuk Tomcat, dan membuat tag rilis `v1.0`. | README tersedia berdasarkan bukti screenshot; keberadaan tag perlu diverifikasi pada repository | Bukti README: [7_readme.png](tugas_pekan_14/7_readme.png). Tag `v1.0` perlu dipastikan sudah dibuat dan dikirim ke remote GitHub sebelum pengumpulan. |

**Catatan status:** Status pada tabel menyatakan bahwa bukti screenshot untuk target terkait tersedia di folder yang disertakan. Status tersebut tidak menggantikan pemeriksaan langsung terhadap repository, konfigurasi server, maupun commit/tag pada GitHub.



### 1.1 Ringkasan Arsitektur Dashboard dan Backend

Implementasi dashboard menggunakan database Data Warehouse `dw_kelompok_5` sebagai sumber data utama.

Komponen backend yang dikembangkan meliputi:

| Komponen              | Fungsi                                                                                                      |
| --------------------- | ----------------------------------------------------------------------------------------------------------- |
| `api/config.php`      | Mengatur koneksi database menggunakan PDO.                                                                  |
| `api/dashboard.php`   | Menyediakan data KPI, tren penjualan, produk, wilayah, pelanggan, dan promosi untuk Dashboard dan Analysis. |
| `api/exploration.php` | Menyediakan data untuk halaman Eksplorasi, termasuk hasil agregasi dan SQL yang digunakan.                  |
| `index.php`           | Menampilkan halaman utama Dashboard.                                                                        |
| `analysis.php`        | Menampilkan temuan, rekomendasi, dan analisis penjualan.                                                    |
| `eksplorasi.php`      | Menampilkan eksplorasi data berdasarkan berbagai dimensi.                                                   |
| `olap.php`            | Menampilkan halaman OLAP View dan menghubungkan Business Questions dengan query Mondrian + JPivot.          |

Backend menggunakan PDO untuk menghubungkan aplikasi PHP dengan database MySQL.

Parameter filter divalidasi sebelum digunakan dalam query. Nilai parameter diteruskan menggunakan prepared statements untuk mengurangi risiko SQL injection.

Akun database aplikasi dirancang menggunakan akun khusus `dw_dashboard_ro`, bukan akun administrator `root`. Akun tersebut didokumentasikan dengan hak akses `SELECT` pada database `dw_kelompok_5`.

Konfigurasi koneksi database disimpan secara lokal pada `api/config.php`, sehingga kredensial tidak perlu ditulis langsung pada halaman dashboard.

**Catatan:** Bukti bahwa `config.php` benar-benar telah dikecualikan melalui `.gitignore` dan bukti hak akses aktual akun database perlu dilampirkan.

### 1.2 Ringkasan Laman Dashboard

Dashboard dikembangkan mengikuti rancangan wireframe Pekan 10 dengan tema Online Sales Performance.

Fitur yang tersedia meliputi:

**A. Global Filters**

Dashboard menyediakan tujuh filter yang digunakan untuk membatasi data analisis.

| Filter           | Fungsi                                          |
| ---------------- | ----------------------------------------------- |
| Year             | Memfilter data berdasarkan tahun.               |
| Semester         | Memfilter data berdasarkan semester.            |
| Quarter          | Memfilter data berdasarkan kuartal.             |
| Month            | Memfilter data berdasarkan bulan.               |
| Product Category | Memfilter data berdasarkan kategori produk.     |
| Territory        | Memfilter data berdasarkan wilayah penjualan.   |
| Currency         | Memfilter data berdasarkan mata uang transaksi. |

Filter digunakan untuk memperbarui nilai KPI dan visualisasi berdasarkan ruang lingkup data yang dipilih.

Filter Currency digunakan untuk menghindari penjumlahan langsung antar-mata uang yang berbeda tanpa konversi.

**B. Lima Pertanyaan Bisnis pada Dashboard**

| Nomor | Bagian Dashboard   | Pertanyaan Bisnis                                                          |
| ----- | ------------------ | -------------------------------------------------------------------------- |
| 01    | Sales Trend        | Bagaimana perkembangan Net Sales dan jumlah transaksi dari waktu ke waktu? |
| 02    | Product Analysis   | Produk apa yang memberikan kontribusi penjualan tertinggi?                 |
| 03    | Territory Analysis | Wilayah mana yang memberikan kontribusi Net Sales terbesar?                |
| 04    | Customer Analysis  | Siapa sepuluh pelanggan dengan kontribusi Net Sales tertinggi?             |
| 05    | Promotion Analysis | Bagaimana performa penjualan berdasarkan promosi yang digunakan?           |

Setiap bagian dashboard dilengkapi visualisasi atau tabel yang membantu pengguna memahami hasil analisis.

Dashboard juga menyediakan KPI Summary, antara lain:

- Total Net Sales.
- Total Transactions.
- Total Quantity.
- Average Discount.

### 1.3 Ringkasan Laman Analysis

Halaman Analysis digunakan untuk menyajikan interpretasi hasil pengolahan data, bukan hanya menampilkan visualisasi.

Komponen yang tersedia meliputi:

1. **Analysis Filters:** Menggunakan filter waktu, kategori produk, wilayah, dan mata uang.
2. **OLAP Analysis – Business Questions:** Menyediakan tautan ke query MDX yang sesuai dengan setiap pertanyaan bisnis.
3. **KPI Summary:** Menampilkan Total Net Sales, Total Transactions, Average Order Value, dan Average Discount.
4. **Monthly Sales Trend:** Menampilkan tren penjualan bulanan dan menyediakan interaksi cross-filter.
5. **Key Findings:** Menampilkan tiga temuan utama yang diperbarui mengikuti filter.
6. **Business Recommendations:** Menampilkan tiga rekomendasi berdasarkan hasil analisis.
7. **Data Notes:** Menjelaskan ruang lingkup data dan keterbatasan interpretasi.

**Tiga Key Findings yang dikembangkan:**

| No. | Temuan                   | Fokus Analisis                                                                                  |
| --: | ------------------------ | ----------------------------------------------------------------------------------------------- |
|   1 | Sales and Order Activity | Menganalisis Net Sales, jumlah transaksi, kuantitas, dan Average Order Value.                   |
|   2 | Leading Product          | Mengidentifikasi produk dengan peringkat penjualan tertinggi pada hasil filter yang dipilih.    |
|   3 | Promotion Record Mix     | Menganalisis kontribusi penjualan berdasarkan kelompok promosi dan jumlah diskon yang tercatat. |

**Tiga Business Recommendations yang dikembangkan:**

| No. | Rekomendasi                   | Tujuan                                                                                 |
| --: | ----------------------------- | -------------------------------------------------------------------------------------- |
|   1 | Monitor Sales and Order Value | Memantau perkembangan penjualan dan nilai rata-rata transaksi berdasarkan periode.     |
|   2 | Review the Leading Product    | Mengevaluasi ketersediaan dan pergerakan penjualan produk dengan kontribusi tertinggi. |
|   3 | Validate Promotion Records    | Meninjau jenis promosi, jumlah diskon, dan kelengkapan pencatatan promosi.             |

Rekomendasi tersebut merupakan saran berdasarkan pola data yang diamati dan tidak dimaksudkan sebagai bukti hubungan sebab-akibat.

**Catatan Data**

Halaman Analysis juga menyediakan Data Notes yang menjelaskan:

- Nilai Net Sales hanya ditampilkan untuk satu mata uang yang dipilih.
- Nilai penjualan dari beberapa mata uang tidak boleh dijumlahkan tanpa kurs konversi yang sesuai.
- Average Discount dihitung berdasarkan total Discount Amount dibagi total Gross Sales.
- Pengelompokan promosi menggambarkan atribut transaksi yang tercatat, bukan bukti bahwa promosi menyebabkan peningkatan atau penurunan penjualan.
- Tren bulanan hanya mencakup bulan yang memiliki transaksi pada ruang lingkup filter yang dipilih.

### 1.4 Ringkasan Laman Eksplorasi

Laman Eksplorasi digunakan untuk memberikan kesempatan kepada pengguna dalam meninjau data secara lebih mendalam berdasarkan dimensi Data Warehouse.

Halaman ini menyediakan lima visualisasi eksplorasi:

| No. | Pertanyaan Eksplorasi                                          | Analisis                     |
| --: | -------------------------------------------------------------- | ---------------------------- |
|  01 | Bagaimana distribusi penjualan berdasarkan kuartal?            | Quarter Analysis             |
|  02 | Bagaimana distribusi penjualan berdasarkan kategori produk?    | Product Category Analysis    |
|  03 | Bagaimana distribusi penjualan berdasarkan subkategori produk? | Product Subcategory Analysis |
|  04 | Bagaimana kontribusi penjualan berdasarkan wilayah?            | Territory Analysis           |
|  05 | Bagaimana distribusi ukuran keranjang belanja?                 | Basket Size Analysis         |

Pengguna dapat memilih mata uang dan tahun untuk membatasi ruang lingkup eksplorasi.

Setiap visualisasi juga menyediakan fitur untuk melihat SQL yang menghasilkan grafik dan menyalin query tersebut.

Backend Eksplorasi menggunakan prepared statements serta validasi parameter sebelum query dijalankan.

### 1.5 Ringkasan Integrasi OLAP View

OLAP View menggunakan Mondrian dan JPivot untuk melakukan analisis multidimensional berdasarkan Online Sales Cube.

Enam pilihan query tersedia pada halaman OLAP View.

| ID    | Business Question                 | Dimensi Analisis | Measures                                       |
| ----- | --------------------------------- | ---------------- | ---------------------------------------------- |
| BQ1-A | Net Sales & Transactions by Year  | Time – Year      | Net Sales, Transaction Count                   |
| BQ1-B | Net Sales & Transactions by Month | Time – Month     | Net Sales, Transaction Count                   |
| BQ2   | Product Sales Analysis            | Product          | Net Sales, Total Quantity                      |
| BQ3   | Territory Sales Analysis          | Territory        | Net Sales, Transaction Count                   |
| BQ4   | Customer Analysis                 | Customer         | Net Sales, Transaction Count                   |
| BQ5   | Promotion Analysis                | Promotion        | Net Sales, Transaction Count, Average Discount |

Setiap bagian Analysis dihubungkan dengan query MDX yang sesuai. Sebaliknya, OLAP View menyediakan navigasi kembali menuju halaman Analysis.

Struktur Online Sales Cube tetap menggunakan satu fact table dan enam dimension berdasarkan schema Pekan 13.

| Komponen  | Tabel               |
| --------- | ------------------- |
| Fact      | `fact_online_sales` |
| Time      | `dim_tanggal`       |
| Product   | `dim_product`       |
| Customer  | `dim_customer`      |
| Territory | `dim_territory`     |
| Promotion | `dim_promotion`     |
| Currency  | `dim_currency`      |

Measures utama yang digunakan adalah Gross Sales, Discount Amount, Net Sales, Total Quantity, dan Transaction Count.

Calculated members yang tersedia adalah Average Discount dan Average Selling Price.

### 1.6 Ringkasan Bukti Kesesuaian Angka Dashboard, OLAP, dan SQL

Pengujian kesesuaian angka dilakukan dengan membandingkan hasil Dashboard, OLAP View, dan query SQL pada database Data Warehouse.

Pengujian terbaru dilakukan menggunakan filter mata uang AUD.

**BQ1-A – Net Sales dan Transaction Count berdasarkan Tahun**

Filter yang digunakan:

- Currency: AUD.
- Periode: 2011–2014.
- Measure: Net Sales dan Transaction Count.

Hasil SQL:

| Tahun | Currency | Total Net Sales | Total Transactions | Total Quantity |
| ----: | -------- | --------------: | -----------------: | -------------: |
|  2011 | AUD      |  1,532,156.3052 |                463 |            463 |
|  2012 | AUD      |  2,124,783.1831 |                892 |            892 |
|  2013 | AUD      |  3,243,352.0861 |              2,937 |          6,237 |
|  2014 | AUD      |  2,151,696.5100 |              2,258 |          5,396 |

**Perbandingan hasil SQL dan OLAP:**

| Tahun |  Net Sales SQL | Net Sales OLAP | Transactions SQL | Transactions OLAP |
| ----: | -------------: | -------------: | ---------------: | ----------------: |
|  2011 | 1,532,156.3052 |   1,532,156.31 |              463 |               463 |
|  2012 | 2,124,783.1831 |   2,124,783.18 |              892 |               892 |
|  2013 | 3,243,352.0861 |   3,243,352.09 |            2,937 |             2,937 |
|  2014 | 2,151,696.5100 |   2,151,696.51 |            2,258 |             2,258 |

Hasil pengujian menunjukkan bahwa seluruh nilai Net Sales dan Transaction Count pada OLAP View sesuai dengan hasil SQL setelah memperhatikan pembulatan desimal.

**Perbandingan Dashboard tahun 2013:**

| Metrik             |    Dashboard |            SQL |                         OLAP |
| ------------------ | -----------: | -------------: | ---------------------------: |
| Total Net Sales    | 3,243,352.09 | 3,243,352.0861 |                 3,243,352.09 |
| Total Transactions |        2,937 |          2,937 |                        2,937 |
| Total Quantity     |        6,237 |          6,237 | Belum ditampilkan pada BQ1-A |

Dengan demikian, pengujian tahun 2013 telah menunjukkan kesesuaian nilai antara ketiga komponen.

**Catatan pengujian:** BQ1-A merupakan bukti validasi terbaru yang telah tersedia. Untuk memenuhi persyaratan Pekan 14 secara menyeluruh, setiap bagian BQ1-B sampai BQ5 masih perlu dilengkapi matriks pembanding angka Dashboard atau Analysis, OLAP, dan SQL dengan ruang lingkup tahunan yang sama. Hasil pengujian BQ1–BQ5 pada Pekan 13 menjadi bukti pendukung, tetapi tidak menggantikan bukti validasi tahunan Pekan 14.

### 1.7 Ringkasan README dan Rilis

README proyek disusun sebagai dokumentasi untuk menjalankan keseluruhan sistem dari awal.

Dokumentasi mencakup:

1. Arsitektur sistem dan alamat lokal.
2. Persyaratan perangkat lunak.
3. Proses clone repository.
4. Persiapan dan import database MySQL.
5. Pembuatan akun database khusus baca-saja.
6. Konfigurasi koneksi PHP menggunakan PDO.
7. Instalasi dan konfigurasi Apache Tomcat.
8. Instalasi Mondrian dan JPivot.
9. Konfigurasi JDBC dan `datasources.xml`.
10. Konfigurasi Apache proxy.
11. Langkah menjalankan Dashboard dan OLAP.
12. Troubleshooting koneksi database, API, dan Mondrian.
13. Dokumentasi keamanan dan rilis `v1.0`.

README menggunakan contoh lingkungan Windows dan XAMPP. Port yang didokumentasikan adalah Apache 82, MySQL/MariaDB 3306, dan Tomcat 8080.

Tag rilis `v1.0` menjadi target penandaan versi awal proyek. Keberadaan tag pada repository GitHub perlu dipastikan melalui pemeriksaan halaman Tags atau perintah `git tag`.

---

## 2. Kendala Pengerjaan

1. **Pengamanan konfigurasi database.** Backend membutuhkan konfigurasi kredensial lokal pada `api/config.php`. Oleh karena itu, file tersebut harus dipastikan tidak masuk ke repository GitHub. Pemeriksaan `.gitignore` dan staged files diperlukan sebelum rilis.

2. **Penggunaan akun database baca-saja.** Aplikasi memerlukan akun khusus agar proses pembacaan data tidak menggunakan akun administrator. README sudah mendokumentasikan `dw_dashboard_ro` dengan hak `SELECT`, tetapi bukti aktual privilege perlu disimpan.

3. **Kesesuaian filter mata uang pada OLAP.** Pada pengujian BQ1-A, filter mata uang AUD sempat menghasilkan error MDX. Permasalahan berhasil diatasi dengan menyesuaikan penulisan member Currency pada query MDX. Setelah perbaikan, slicer menampilkan Australian Dollar dan hasil tahunannya sesuai dengan SQL.

4. **Perbedaan presisi angka.** SQL menghasilkan angka Net Sales dengan presisi desimal lebih tinggi dibandingkan tampilan OLAP dan Dashboard yang menggunakan dua angka desimal. Perbedaan tersebut merupakan pembulatan tampilan, bukan perbedaan hasil agregasi.

5. **Validasi seluruh Business Questions.** BQ1-A telah memiliki bukti perbandingan tahunan menggunakan mata uang AUD. Bukti dengan metode yang sama untuk BQ1-B sampai BQ5 perlu disusun agar seluruh bagian memenuhi kriteria pembuktian Pekan 14.

6. **Kepatuhan atribut pada Analysis.** Persyaratan `data-v` untuk angka dan `data-expect` untuk kalimat yang bergantung pada arah perubahan perlu diperiksa kembali pada source code dan hasil render halaman Analysis.

7. **Kelengkapan dokumentasi dan bukti.** Screenshot Dashboard, Analysis, Eksplorasi, OLAP, hasil SQL, konfigurasi backend, serta README perlu disimpan dalam struktur folder repository yang konsisten.

---

## 3. Kendala Tim

Belum tersedia informasi terverifikasi mengenai kendala koordinasi, komunikasi, pembagian beban kerja, atau keterlambatan anggota selama Pekan 14.

Pembagian pekerjaan tetap mengikuti struktur peran Kelompok 5. Apabila terdapat perubahan pembagian tugas atau kendala antaranggota, informasi tersebut perlu dikonfirmasi kepada Project Manager sebelum laporan diserahkan.

---

## 4. Keputusan yang Membutuhkan Persetujuan Sponsor

1. Konfirmasi bahwa implementasi Dashboard, Analysis, Eksplorasi, dan OLAP View telah memenuhi ruang lingkup kebutuhan analisis Online Sales.
2. Konfirmasi kebijakan penggunaan mata uang pada analisis, yaitu menggunakan filter satu mata uang atau konversi ke mata uang dasar yang telah ditentukan.
3. Konfirmasi bahwa lima Business Questions yang telah dikembangkan sudah sesuai dengan kebutuhan analisis bisnis.
4. Konfirmasi bahwa dokumentasi dan rilis `v1.0` telah memenuhi kebutuhan penyerahan proyek.

Tidak dilaksanakan Steering Review terpisah pada Pekan 14. Hasil pekerjaan akan dibawa untuk dipresentasikan pada Pekan 15.

---

## 5. Rencana Pekan Berikutnya – Presentasi Pekan 15

| Target                                                                                                                       | Penanggung Jawab                                    |
| ---------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------- |
| Menyiapkan presentasi arsitektur Data Warehouse, alur data, dan hasil pengembangan Dashboard.                                | Afiana Nurani – Project Manager                     |
| Memastikan konsistensi data fact dan dimension serta menyiapkan bukti validasi data.                                         | Vernanda Pramudya Sejati – ETL Developer            |
| Menjelaskan rancangan dimensional, fact table, dimension table, dan hubungan antardimensi.                                   | Zyndi Auralia Wibowo – Data Modeler                 |
| Menyiapkan demonstrasi Online Sales Cube, query MDX, dan hasil perbandingan OLAP dengan SQL.                                 | Reva Luvika Apriliani – OLAP Developer              |
| Menyiapkan demonstrasi Dashboard, filter global, Analysis, Eksplorasi, Backend API, dan integrasi OLAP.                      | Caroline Febryanty – Dashboard Developer            |
| Melengkapi bukti angka cocok untuk setiap Business Question, memeriksa keamanan konfigurasi, README, serta tag rilis `v1.0`. | Seluruh anggota sesuai tanggung jawab masing-masing |

Rencana tersebut merupakan persiapan untuk presentasi Pekan 15 dan perlu disesuaikan dengan pembagian pekerjaan aktual tim.

---

## 6. Kontribusi Anggota

| No. | Nama Anggota             | Peran               | Kontribusi / Tanggung Jawab                                                                                                                                                   |
| --: | ------------------------ | ------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
|   1 | Afiana Nurani            | Project Manager     | Mengkoordinasikan pengerjaan proyek, memantau progres setiap anggota, memastikan kesesuaian hasil pekerjaan dengan target pekan, serta mengoordinasikan persiapan presentasi. |
|   2 | Vernanda Pramudya Sejati | ETL Developer       | Menangani proses ETL, pemuatan data ke Data Warehouse, serta pemeriksaan konsistensi data fact dan dimension.                                                                 |
|   3 | Zyndi Auralia Wibowo     | Data Modeler        | Menyusun dan memelihara rancangan dimensional Data Warehouse, termasuk fact table, dimension table, grain, dan hubungan antardimensi.                                         |
|   4 | Reva Luvika Apriliani    | OLAP Developer      | Mengembangkan schema OLAP Mondrian, mengonfigurasi cube, measures, dimensions, calculated members, query MDX, dan melakukan validasi hasil OLAP dengan SQL.                   |
|   5 | Caroline Febryanty       | Dashboard Developer | Mengembangkan Dashboard, halaman Analysis, Eksplorasi, Backend API, filter global, visualisasi, integrasi OLAP View, serta dokumentasi penggunaan dashboard.[Bukti Commit](tugas_pekan_14/bukti_commit_caroline.png)                  |

**Catatan:** Kontribusi di atas mengikuti pembagian peran proyek. Bukti commit masing-masing anggota perlu ditambahkan berdasarkan riwayat Git yang sebenarnya.

---

## Kesimpulan

Pada Pekan 14, Kelompok 5 telah melanjutkan pengembangan proyek AdventureWorks Online Sales Data Warehouse dengan mengintegrasikan database MySQL `dw_kelompok_5` ke dalam aplikasi Dashboard berbasis PHP.

Pengembangan mencakup backend API, halaman Dashboard, halaman Analysis, halaman Eksplorasi, serta OLAP View menggunakan Mondrian dan JPivot. Dashboard menyediakan lima pertanyaan bisnis yang mencakup analisis waktu, produk, wilayah, pelanggan, dan promosi. Filter global digunakan untuk membatasi data berdasarkan tahun, semester, kuartal, bulan, kategori produk, wilayah, dan mata uang.

Halaman Analysis dikembangkan untuk menyajikan tiga temuan utama, tiga rekomendasi bisnis, visualisasi tren bulanan, serta catatan data yang membantu pengguna memahami hasil analisis. Halaman Eksplorasi menyediakan visualisasi multidimensional dan SQL yang digunakan untuk menghasilkan data. Sementara itu, OLAP View menghubungkan lima Business Questions dengan enam query MDX yang sesuai.

Pengujian terbaru pada BQ1-A dengan filter mata uang AUD menunjukkan kesesuaian hasil Net Sales dan Transaction Count antara Dashboard, OLAP View, dan SQL untuk tahun 2011 sampai 2014. Pengujian tersebut menjadi bukti bahwa filter mata uang dan agregasi OLAP telah berjalan sesuai dengan hasil perhitungan SQL pada ruang lingkup yang diuji.

Dokumentasi README juga telah disusun untuk menjelaskan arsitektur, kebutuhan perangkat lunak, persiapan database, konfigurasi backend, instalasi Tomcat, Mondrian, JPivot, Apache proxy, serta langkah menjalankan proyek dari awal.

Secara keseluruhan, Pekan 14 berfokus pada penyelesaian integrasi aplikasi analitik dan persiapan dokumentasi proyek. Sebelum presentasi Pekan 15, tim perlu memastikan kelengkapan bukti kesesuaian angka untuk seluruh Business Questions, pemeriksaan atribut `data-v` dan `data-expect`, keamanan konfigurasi database, serta keberadaan tag rilis `v1.0` pada repository GitHub.

