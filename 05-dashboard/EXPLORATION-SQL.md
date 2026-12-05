# Eksplorasi Data — Online Sales DW

Halaman `eksplorasi.php` menampilkan lima sudut pandang tambahan dari `fact_online_sales`. Setiap visualisasi memuat tombol **Lihat SQL yang menghasilkan chart**. SQL yang ditampilkan memakai nilai filter aktif (mata uang dan tahun) sehingga dapat langsung disalin ke phpMyAdmin.

## Pertanyaan dan metrik

1. **Kuartal mana yang menghasilkan penjualan bersih tertinggi?** — `SUM(net_sales)` dan `COUNT(DISTINCT sales_order_id)` per tahun-kuartal.
2. **Kategori produk mana yang paling besar kontribusinya?** — `SUM(net_sales)` serta persentase terhadap total Net Sales pada ruang lingkup filter yang sama.
3. **Subkategori apa yang menjadi penggerak penjualan?** — 10 subkategori teratas dengan Net Sales, unit terjual, dan transaksi unik.
4. **Wilayah mana yang memiliki rata-rata nilai transaksi tertinggi?** — Average Order Value = `SUM(net_sales) / COUNT(DISTINCT sales_order_id)`.
5. **Seperti apa distribusi ukuran keranjang belanja?** — jumlah transaksi berdasarkan `SUM(order_qty)` per `sales_order_id`, dikelompokkan menjadi 1, 2–3, 4–5, 6–10, dan >10 unit.

## Aturan pembacaan

- Satu mata uang wajib dipilih. Nilai Net Sales dari mata uang berbeda tidak dijumlahkan bersama.
- Filter tahun bersifat opsional; seluruh visualisasi memakai filter yang sama.
- Grain fact adalah baris detail produk per transaksi. Karena itu jumlah transaksi dihitung dengan `COUNT(DISTINCT sales_order_id)`, bukan `COUNT(*)`.
- Ukuran keranjang dihitung dengan menjumlahkan `order_qty` pada setiap order terlebih dahulu, baru mengelompokkan order.
- API memakai penamaan tabel/kolom yang sama dengan API dashboard yang sudah ada pada proyek ini: `dim_tanggal.tanggal_key`, `dim_tanggal.tahun`, dan `dim_tanggal.kuartal`.

## File

- `eksplorasi.php` — UI, Chart.js, filter, dan panel SQL.
- `api/exploration.php` — prepared query, hasil chart, dan SQL ekuivalen yang ditampilkan.
