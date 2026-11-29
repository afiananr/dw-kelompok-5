# Laporan Progres Pekan 13

**Kelompok:** Kelompok 5\
**Proses bisnis:** Online Sales\
**Database sumber:** MySQL `adventureworks`\
**Database Data Warehouse:** MySQL `dw_kelompok_5`\
**OLAP Engine:** Mondrian\
**OLAP Tool:** Schema Workbench 9.4.0.0-343\
**Status:** Progres OLAP selesai pada ruang lingkup pengujian; status
keseluruhan proyek perlu dikonfirmasi Project Manager.

> Pada Pekan 14, implementasi Online Sales Cube menggunakan Mondrian
> telah dilakukan berdasarkan desain OLAP Cube V2. Cube menggunakan satu
> fact table dan enam dimension, termasuk shared Time Dimension melalui
> `DimensionUsage`. Lima Business Questions telah diuji menggunakan MDX
> dan dibandingkan dengan query SQL pada Data Warehouse. Pengujian
> tambahan dilakukan untuk calculated members dan pemeriksaan pemetaan
> promosi terhadap database sumber. Hasil agregasi yang diuji
> menunjukkan kesesuaian MDX dan SQL. Integrasi dashboard dan
> kelengkapan seluruh bukti screenshot perlu dikonfirmasi sebelum
> laporan diserahkan.

------------------------------------------------------------------------

## 1. Target dan Capaian

| No. | Target Pekan Ini | Status | Bukti / Keterangan |
|---:|---|---|---|
| 1 | Mengimplementasikan schema Mondrian berdasarkan desain OLAP Cube V2. | Selesai pada konfigurasi yang diuji | File [Schema XML](/04-OLAP/schema.xml) dibuat menggunakan Schema Workbench. Schema berisi `Online Sales Cube`, fact table `fact_online_sales`, dan enam dimension. |
| 2 | Menghubungkan Online Sales Cube dengan database `dw_kelompok_5`. | Selesai | Koneksi [Koneksi Database](/laporan/tugas_pekan_13/1_Koneksi_Database.png) berhasil digunakan pada Schema Workbench. |
| 3 | Mendefinisikan Time Dimension pada tingkat Schema. | Selesai | [Dimensi Time](/laporan/tugas_pekan_13/2_Definisi_Time_Dimensi.png) didefinisikan pada tingkat Schema dan digunakan oleh cube melalui `DimensionUsage` dengan foreign key `tanggal_key`. |
| 4 | Membuat calculated members Average Discount dan Average Selling Price. | Selesai pada konfigurasi dan pengujian MDX | [Calculated Member](/laporan/tugas_pekan_13/3_Calculated_Member.png) Kedua calculated members berhasil dipanggil melalui query MDX. Formula menangani kondisi pembagian dengan nol. |
| 5 | Menguji BQ1: tren Net Sales dan Transaction Count berdasarkan tahun. | Selesai | Hasil [MDX](/laporan/tugas_pekan_13/5_MDX_BQ1A.png) dibandingkan dengan [SQL BQ1 A](/laporan/tugas_pekan_13/5_SQL_BQ1A.png) berdasarkan `dim_tanggal.tahun`; nilai agregasi yang diuji sesuai. |
| 6 | Menguji BQ1: tren Net Sales dan Transaction Count berdasarkan bulan. | Selesai | [MDX](/laporan/tugas_pekan_13/5_MDX_BQ1B.png) menampilkan 38 anggota bulan yang memiliki transaksi, dari Mei 2011 sampai Juni 2014. Hasil dibandingkan dengan [SQL](/laporan/tugas_pekan_13/5_SQL_BQ1B.png) pada tingkat tahun dan bulan; nilai yang diuji sesuai. |
| 7 | Menguji BQ2: Net Sales dan Total Quantity berdasarkan kategori produk. | Selesai | Bikes, Accessories, dan Clothing menghasilkan nilai [MDX](/laporan/tugas_pekan_13/5_MDX_BQ2.png) yang sesuai dengan [SQL](/laporan/tugas_pekan_13/5_SQL_BQ2.png). Anggota kategori tanpa transaksi ditampilkan kosong pada MDX. |
| 8 | Menguji BQ3: Net Sales dan Transaction Count berdasarkan wilayah. | Selesai | Kedua measures ditampilkan pada [MDX](/laporan/tugas_pekan_13/5_MDX_BQ3.png) dan sesuai dengan hasil [SQL](/laporan/tugas_pekan_13/5_SQL_BQ3.png). untuk wilayah yang memiliki transaksi. |
| 9 | Menguji BQ4: Top 10 pelanggan berdasarkan Net Sales dan Transaction Count. | Selesai | [MDX](/laporan/tugas_pekan_13/5_MDX_BQ4.png)  menampilkan 10 pelanggan teratas. Nama, Net Sales, dan Transaction Count sesuai dengan hasil [SQL](/laporan/tugas_pekan_13/5_SQL_BQ4.png) yang diuji. |
| 10 | Menguji BQ5: Net Sales, Transaction Count, dan Average Discount berdasarkan promosi. | Selesai untuk anggota yang memiliki transaksi | Hasil [MDX](/laporan/tugas_pekan_13/5_MDX_BQ5.png) dan [SQL](/laporan/tugas_pekan_13/5_SQL_BQ5.png) sesuai untuk empat anggota promosi yang memiliki transaksi. `No Promotion` tersedia pada dimension, tetapi tidak memiliki transaksi pada dataset online yang diuji. |
| 11 | Menyusun query MDX dan SQL untuk dokumentasi pengujian. | Selesai pada tahap penyusunan query | [Query](/laporan/tugas_pekan_13/4_query.mdx) BQ1–BQ5 serta query tambahan calculated members telah disusun. File final `olap/query.mdx` dan query SQL perlu dipastikan tersimpan pada repository. |

### 1.1 Ringkasan Struktur OLAP Cube

Online Sales Cube menggunakan satu fact table dan enam dimension.

  -----------------------------------------------------------------------
  Komponen                Nama Tabel              Fungsi
  ----------------------- ----------------------- -----------------------
  Fact                    `fact_online_sales`     Menyimpan detail
                                                  transaksi penjualan
                                                  online pada grain satu
                                                  baris detail produk per
                                                  transaksi.

  Dimension               `dim_tanggal`           Analisis penjualan
                                                  berdasarkan tahun,
                                                  semester, kuartal,
                                                  bulan, dan tanggal.

  Dimension               `dim_product`           Analisis berdasarkan
                                                  kategori, subkategori,
                                                  model, dan produk.

  Dimension               `dim_customer`          Analisis berdasarkan
                                                  tipe dan pelanggan.

  Dimension               `dim_territory`         Analisis berdasarkan
                                                  kelompok wilayah,
                                                  negara/region, dan
                                                  wilayah penjualan.

  Dimension               `dim_promotion`         Analisis berdasarkan
                                                  tipe penawaran,
                                                  kategori, dan promosi.

  Dimension               `dim_currency`          Analisis berdasarkan
                                                  mata uang transaksi.
  -----------------------------------------------------------------------

Relasi fact dan dimension menggunakan foreign key `tanggal_key`,
`product_key`, `customer_key`, `territory_key`, `promotion_key`, dan
`currency_key`.

### 1.2 Ringkasan Measures dan Calculated Members

  -------------------------------------------------------------------------------------------------
  Measure                 Kolom / Formula                                   Agregasi
  ----------------------- ------------------------------------------------- -----------------------
  Gross Sales             `gross_sales`                                     SUM

  Discount Amount         `discount_amount`                                 SUM

  Net Sales               `net_sales`                                       SUM

  Total Quantity          `order_qty`                                       SUM

  Transaction Count       `sales_order_id`                                  Distinct Count

  Average Discount (%)    `SUM(discount_amount) / SUM(gross_sales) * 100`   Calculated

  Average Selling Price   `SUM(net_sales) / SUM(order_qty)`                 Calculated
  -------------------------------------------------------------------------------------------------

`Transaction Count` menggunakan distinct count karena satu transaksi
dapat memiliki beberapa baris detail produk. `Average Discount (%)`
menggunakan rasio total diskon terhadap total Gross Sales, bukan
rata-rata sederhana persentase diskon per baris. `Average Selling Price`
menggunakan total Net Sales dibagi total Quantity.

### 1.3 Ringkasan Hasil Pengujian BQ1--BQ5

  -----------------------------------------------------------------------
  ID                Business Question Measures yang     Hasil
                                      Diuji             
  ----------------- ----------------- ----------------- -----------------
  BQ1-A             Tren penjualan    Net Sales,        Sesuai antara MDX
                    berdasarkan tahun Transaction Count dan SQL

  BQ1-B             Tren penjualan    Net Sales,        Sesuai antara MDX
                    berdasarkan bulan Transaction Count dan SQL; 38
                                                        periode bulan
                                                        memiliki
                                                        transaksi

  BQ2               Penjualan         Net Sales, Total  Sesuai untuk
                    berdasarkan       Quantity          kategori yang
                    kategori produk                     memiliki
                                                        transaksi

  BQ3               Kontribusi        Net Sales,        Sesuai untuk
                    penjualan         Transaction Count wilayah yang
                    berdasarkan                         memiliki
                    wilayah                             transaksi

  BQ4               Top 10 pelanggan  Net Sales,        Sesuai untuk 10
                    berdasarkan       Transaction Count pelanggan yang
                    pembelian                           diuji

  BQ5               Penjualan         Net Sales,        Sesuai untuk
                    berdasarkan       Transaction       anggota promosi
                    promosi           Count, Average    yang memiliki
                                      Discount          transaksi
  -----------------------------------------------------------------------

### 1.4 Ringkasan Hasil BQ1 --- Analisis Tahunan

  Tahun         Net Sales   Transaction Count
  ------- --------------- -------------------
  2011       3,863,120.21               1,201
  2012       6,390,599.95               2,743
  2013      10,732,127.33              12,584
  2014       8,372,829.73              11,131

Tahun 2013 memiliki Net Sales tertinggi pada hasil tahunan yang
ditampilkan, yaitu 10,732,127.33 dengan 12.584 transaksi. Pengujian
bulanan menampilkan 38 periode bulan yang memiliki transaksi, dari Mei
2011 sampai Juni 2014. Hasil bulanan dibandingkan dengan SQL menggunakan
pengelompokan tahun dan nomor bulan.

### 1.5 Ringkasan Hasil BQ2 --- Kategori Produk

  Kategori            Net Sales   Total Quantity
  ------------- --------------- ----------------
  Bikes           28,318,144.65           15,205
  Accessories        700,759.96           36,092
  Clothing           339,772.61            9,101

Bikes memiliki Net Sales tertinggi, sedangkan Accessories memiliki Total
Quantity tertinggi di antara tiga kategori yang memiliki transaksi.
Nilai MDX dan SQL sesuai setelah Net Sales dibulatkan menjadi dua angka
desimal.

### 1.6 Ringkasan Hasil BQ3 --- Wilayah

  Wilayah               Net Sales   Transaction Count
  ---------------- -------------- -------------------
  Australia          9,061,000.58               6,718
  Southwest          5,718,150.81               5,473
  Northwest          3,649,866.55               4,058
  United Kingdom     3,391,712.21               3,031
  Germany            2,894,312.34               2,484
  France             2,644,017.71               2,484
  Canada             1,977,844.86               3,375
  Southeast             12,238.85                  17
  Northeast              6,532.47                  10
  Central                3,000.83                   9

Australia merupakan wilayah dengan Net Sales tertinggi, yaitu
9,061,000.58 dengan 6.718 transaksi. Hasil MDX untuk Net Sales dan
Transaction Count sesuai dengan query SQL yang diuji.

### 1.7 Ringkasan Hasil BQ4 --- Top 10 Pelanggan

    Peringkat Pelanggan               Net Sales   Transaction Count
  ----------- --------------------- ----------- -------------------
            1 Nichole Nara            13,295.38                   5
            2 Kaitlyn J Henderson     13,294.27                   5
            3 Margaret He             13,269.27                   5
            4 Randall M Dominguez     13,265.99                   5
            5 Adriana L Gonzalez      13,242.70                   5
            6 Rosa K Hu               13,215.65                   5
            7 Brandi D Gill           13,195.64                   5
            8 Brad She                13,173.19                   5
            9 Francisco A Sara        13,164.64                   5
           10 Maurice M Shan          12,909.67                   6

Nichole Nara menempati peringkat pertama berdasarkan Net Sales. Nama
pelanggan, Net Sales, dan Transaction Count pada MDX sesuai dengan hasil
SQL yang diuji.

### 1.8 Ringkasan Hasil BQ5 --- Promosi

  Promosi                          Net Sales   Transaction Count   Average Discount
  -------------------------- --------------- ------------------- ------------------
  No Discount                  27,307,607.08              27,119              0.00%
  Volume Discount 11 to 14      2,005,230.23               2,075              0.00%
  Touring-1000 Promotion           30,992.91                  13              0.00%
  Touring-3000 Promotion           14,847.00                  20              0.00%

Pemeriksaan tambahan pada `dim_promotion` dan database sumber
menunjukkan bahwa transaksi online hanya menggunakan `specialofferid` 1,
2, 13, dan 14. Anggota `No Promotion` dengan `special_offer_id = 0`
tersedia pada dimension, tetapi tidak memiliki transaksi yang terhubung
pada fact table. Kondisi yang sama ditemukan pada database sumber
`adventureworks`.

Jumlah detail transaksi dari empat anggota yang digunakan adalah 60.398,
sama dengan jumlah detail transaksi online pada sumber dan Data
Warehouse. Hasil Average Discount untuk anggota yang memiliki transaksi
adalah 0,00%. Oleh karena itu, cube dapat menganalisis penjualan
berdasarkan anggota promosi yang memiliki transaksi, tetapi belum dapat
membandingkan kelompok dengan dan tanpa promosi secara aktual.

### 1.9 Ringkasan Pemeriksaan Calculated Members

Dua calculated members telah dibuat dan berhasil dipanggil melalui query
MDX.

  -------------------------------------------------------------------------------------------------
  Calculated Member       Formula Bisnis                                    Tujuan
  ----------------------- ------------------------------------------------- -----------------------
  Average Discount (%)    `SUM(discount_amount) / SUM(gross_sales) * 100`   Mengukur persentase
                                                                            diskon tertimbang
                                                                            terhadap Gross Sales.

  Average Selling Price   `SUM(net_sales) / SUM(order_qty)`                 Mengukur rata-rata Net
                                                                            Sales per unit produk.
  -------------------------------------------------------------------------------------------------

Pengujian tambahan menggunakan query SQL disiapkan untuk membandingkan
kedua formula pada tingkat tahun. Hasil numerik per tahun perlu
dilampirkan bersama bukti query apabila pengujian SQL tersebut telah
dijalankan dan disimpan.

------------------------------------------------------------------------

## 2. Kendala Pengerjaan

1.  **Anggota No Promotion tidak memiliki transaksi.** Pemeriksaan pada
    database sumber dan Data Warehouse menunjukkan transaksi online
    hanya menggunakan `specialofferid` 1, 2, 13, dan 14. Anggota
    `No Promotion` dengan ID 0 tetap tersedia pada dimension tetapi
    tidak memiliki transaksi. Karena itu, perbandingan aktual antara
    transaksi dengan dan tanpa promosi tidak dapat dilakukan menggunakan
    dataset yang tersedia.
2.  **Average Discount menghasilkan 0,00%.** Seluruh anggota promosi
    yang memiliki transaksi menunjukkan Average Discount 0,00%. Kondisi
    ini membatasi analisis besaran diskon dan efektivitas promosi. Hasil
    tersebut tidak boleh ditafsirkan sebagai bukti bahwa promosi tidak
    efektif.
3.  **Analisis lintas mata uang memerlukan kebijakan konversi.** Nilai
    penjualan disimpan dalam mata uang transaksi. Nilai dari mata uang
    berbeda tidak boleh dijumlahkan sebagai satu total yang sebanding
    tanpa konversi ke mata uang dasar yang disepakati.
4.  **Beberapa anggota dimension tidak memiliki transaksi.** MDX dapat
    menampilkan anggota kategori, wilayah, atau promosi dengan nilai
    kosong. Anggota tersebut perlu dibedakan dari anggota yang memiliki
    transaksi dengan nilai penjualan nol.
5.  **Kelengkapan bukti pengujian perlu dipastikan.** Hasil query MDX
    dan SQL telah diperiksa, tetapi seluruh screenshot perlu disimpan
    dengan penamaan dan struktur folder yang konsisten sebelum laporan
    diserahkan.
6.  **Integrasi dashboard belum terkonfirmasi.** Laporan ini mencatat
    implementasi dan pengujian OLAP. Status integrasi cube dengan
    dashboard perlu dikonfirmasi berdasarkan bukti implementasi aktual.

------------------------------------------------------------------------

## 3. Kendala Tim

Belum tersedia informasi terverifikasi mengenai kendala koordinasi,
komunikasi, pembagian beban kerja, atau keterlambatan anggota selama
Pekan 14.

------------------------------------------------------------------------

## 4. Keputusan yang Membutuhkan Persetujuan Sponsor

1.  Konfirmasi apakah ruang lingkup BQ5 dapat dinyatakan sebagai
    analisis penjualan berdasarkan anggota promosi yang memiliki
    transaksi, dengan keterbatasan bahwa kelompok `No Promotion` tidak
    memiliki transaksi pada dataset online.
2.  Konfirmasi kebijakan analisis mata uang: menggunakan filter per mata
    uang atau melakukan konversi ke mata uang dasar yang disepakati.
3.  Konfirmasi apakah pengembangan lanjutan perlu menambahkan analisis
    profit dan profit margin, yang membutuhkan measure biaya aktual.
4.  Konfirmasi prioritas pengembangan berikutnya, khususnya integrasi
    dashboard dan penambahan kebutuhan analisis di luar lima Business
    Questions.

------------------------------------------------------------------------

## 5. Rencana Pekan Berikutnya

  -----------------------------------------------------------------------
  Target                              Penanggung Jawab
  ----------------------------------- -----------------------------------
  Memastikan file `schema.xml`,       Reva Luvika Apriliani --- OLAP
  `query.mdx`, query SQL, dan bukti   Developer
  hasil pengujian tersimpan pada      
  repository.                         

  Meninjau kembali kesesuaian         Zyndi Auralia Wibowo --- Data
  hierarki, level, measures, dan      Modeler
  calculated members dengan desain    
  Cube V2.                            

  Memastikan konsistensi data fact    Vernanda Pramudya Sejati --- ETL
  dan dimension serta dokumentasi     Developer
  hasil validasi MDX dan SQL.         

  Meninjau kesiapan kebutuhan data    Caroline Febryanty --- Dashboard
  dan integrasi Online Sales Cube     Developer
  dengan dashboard.                   

  Mengkoordinasikan pembagian tugas,  Afiana Nurani --- Project Manager
  mengumpulkan bukti, mengonfirmasi   
  keputusan sponsor, dan menyusun     
  laporan progres berikutnya.         
  -----------------------------------------------------------------------

*Rencana di atas merupakan usulan tindak lanjut berdasarkan hasil
pekerjaan Pekan 14 dan perlu dikonfirmasi oleh tim.*

------------------------------------------------------------------------

## 6. Kontribusi Anggota

| No. | Nama Anggota | Peran | Kontribusi / Tanggung Jawab | Bukti Commit |
|---:|---|---|---|---|
| 1 | Afiana Nurani | Project Manager | Mengkoordinasikan pengerjaan proyek, memantau progres setiap anggota, dan memastikan hasil pekerjaan sesuai target pekan. | |
| 2 | Vernanda Pramudya Sejati | ETL Developer | Menangani proses ETL, pemuatan data ke Data Warehouse, serta pemeriksaan hasil pemuatan data. | |
| 3 | Zyndi Auralia Wibowo | Data Modeler | Menyusun dan memelihara rancangan dimensional Data Warehouse, termasuk fact table dan dimension table. | |
| 4 | Reva Luvika Apriliani | OLAP Developer | Mengembangkan schema OLAP Mondrian, mengonfigurasi cube, measures, dimensions, calculated members, serta menguji query MDX dan membandingkannya dengan SQL. |[Bukti Commit](laporan/tugas_pekan_13/bukti_commit_reva.png) |
| 5 | Caroline Febryanty | Dashboard Developer | Menangani perancangan dan pengembangan dashboard berdasarkan kebutuhan analisis Online Sales serta menyiapkan integrasi hasil OLAP. | |

------------------------------------------------------------------------

## Kesimpulan

Pada Pekan 14, Kelompok 5 telah mengimplementasikan Online Sales Cube
menggunakan Mondrian berdasarkan desain OLAP Cube V2. Cube menggunakan
satu fact table dan enam dimension. Dimensi Time didefinisikan pada
tingkat Schema dan digunakan melalui `DimensionUsage`. Lima measures
utama dan dua calculated members juga telah dikonfigurasi.

Pengujian dilakukan terhadap lima Business Questions yang mencakup tren
penjualan berdasarkan waktu, kategori produk, wilayah, pelanggan, dan
promosi. BQ1 diuji pada tingkat tahunan dan bulanan. Hasil MDX
dibandingkan dengan query SQL pada Data Warehouse dan menunjukkan
kesesuaian nilai agregasi pada tingkat analisis yang diuji.

Pemeriksaan tambahan terhadap data promosi pada database sumber dan Data
Warehouse menunjukkan bahwa transaksi online menggunakan empat
`specialofferid`, yaitu 1, 2, 13, dan 14. Anggota `No Promotion`
tersedia pada dimension tetapi tidak memiliki transaksi pada dataset
yang diuji. Average Discount pada anggota promosi yang memiliki
transaksi menghasilkan nilai 0,00%, sehingga analisis efektivitas
promosi belum dapat disimpulkan.

Secara keseluruhan, Online Sales Cube telah dapat menjawab lima Business
Questions dalam ruang lingkup data yang tersedia dan menghasilkan
agregasi yang konsisten dengan query SQL. Keterbatasan terkait transaksi
tanpa promosi, data diskon, analisis lintas mata uang, dan kebutuhan
measure profit perlu diperhatikan dalam interpretasi hasil serta
pengembangan selanjutnya.


[def]: 04-OLAP
[def2]: 04