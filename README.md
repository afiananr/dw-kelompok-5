# AdventureWorks Online Sales Data Warehouse

Panduan menjalankan proyek Data Warehouse penjualan online
AdventureWorks menggunakan MariaDB/MySQL, PHP dashboard, Apache, Apache
Tomcat, Mondrian, dan JPivot.

> Panduan ini memakai contoh Windows + XAMPP. Sesuaikan path, port,
> versi, dan kredensial pada komputer masing-masing. Jangan pernah
> commit password ke GitHub.

## 1. Arsitektur dan alamat lokal

  -----------------------------------------------------------------------------------------
  Komponen                Fungsi                  Port / URL
  ----------------------- ----------------------- -----------------------------------------
  Apache (XAMPP)          Menyajikan dashboard    `82`
                          PHP dan proxy ke        
                          Mondrian                

  MariaDB/MySQL           Database                `3306`
                          `dw_kelompok_5`         

  Apache Tomcat           Menjalankan aplikasi    `8080`
                          Mondrian/JPivot         

  Dashboard               Halaman utama           `http://localhost:82/`

  API dashboard           Data untuk Overview     `http://localhost:82/api/dashboard.php`

  Mondrian via Apache     Aplikasi OLAP           `http://localhost:82/mondrian/`

  Tomcat langsung         Pemeriksaan Tomcat      `http://localhost:8080/`
  -----------------------------------------------------------------------------------------

Port dapat berbeda pada komputer lain. Pastikan tidak ada konflik port.

## 2. Persyaratan

-   Windows 10/11 dan Git.
-   XAMPP dengan Apache, PHP, dan MariaDB/MySQL.
-   PHP extensions `PDO` dan `pdo_mysql` aktif.
-   Apache Tomcat yang kompatibel dengan distribusi Mondrian/JPivot
    proyek.
-   Paket aplikasi Mondrian/JPivot proyek.
-   Java runtime/JDK yang kompatibel dengan Tomcat dan Mondrian.
-   Driver JDBC MariaDB yang sesuai, misalnya
    `mariadb-java-client-3.3.3.jar`.
-   File dump database proyek (`.sql`).

Gunakan versi Java, Tomcat, Mondrian, JPivot, dan JDBC yang sudah diuji
bersama. Jangan mengganti beberapa versi sekaligus ketika
troubleshooting.

## 3. Clone repository

``` powershell
git clone <URL_REPOSITORY>
cd <NAMA_FOLDER_REPOSITORY>
```

Folder dashboard pada contoh proyek ini adalah `05-dashboard`, dengan
file utama seperti `index.php`, `analysis.php`, `olap.php`,
`eksplorasi.php`, dan folder `api/` yang berisi `config.php`,
`dashboard.php`, serta `exploration.php`. Ikuti struktur aktual
repository jika berubah.

## 4. Siapkan database

1.  Start MySQL/MariaDB dari XAMPP.
2.  Buka `http://localhost/phpmyadmin`.
3.  Buat database `dw_kelompok_5` jika belum tersedia.
4.  Pilih database tersebut, buka menu **Import**, lalu impor file dump
    `.sql`.
5.  Pastikan tabel-tabel proyek muncul setelah impor selesai.

Jika file dump terlalu besar untuk phpMyAdmin, gunakan klien MySQL dari
XAMPP:

``` powershell
C:\xampp\mysql\bin\mysql.exe -u root -p dw_kelompok_5 < "C:\path\ke\file.sql"
```

Sesuaikan lokasi file. Masukkan password root ketika diminta.

### Buat akun khusus aplikasi

Jangan gunakan akun `root` untuk aplikasi. Jalankan melalui phpMyAdmin →
SQL menggunakan akun administrator:

``` sql
CREATE USER 'dw_dashboard_ro'@'localhost'
IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';

CREATE USER 'dw_dashboard_ro'@'127.0.0.1'
IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';

GRANT SELECT ON `dw_kelompok_5`.*
TO 'dw_dashboard_ro'@'localhost';

GRANT SELECT ON `dw_kelompok_5`.*
TO 'dw_dashboard_ro'@'127.0.0.1';

FLUSH PRIVILEGES;
```

Jika akun sudah ada, gunakan `ALTER USER`, bukan `CREATE USER` lagi:

``` sql
ALTER USER 'dw_dashboard_ro'@'localhost'
IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';

ALTER USER 'dw_dashboard_ro'@'127.0.0.1'
IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';
```

Verifikasi:

``` sql
SELECT User, Host
FROM mysql.user
WHERE User = 'dw_dashboard_ro';

SHOW GRANTS FOR 'dw_dashboard_ro'@'localhost';
SHOW GRANTS FOR 'dw_dashboard_ro'@'127.0.0.1';
```

Akun diberi hak `SELECT` untuk akses baca. Tambahkan hak lain hanya jika
memang dibutuhkan.

## 5. Konfigurasi PHP dashboard

Edit `05-dashboard/api/config.php` sesuai server lokal:

``` php
<?php

declare(strict_types=1);

$host = '127.0.0.1';
$port = '3306';
$dbname = 'dw_kelompok_5';
$username = 'dw_dashboard_ro';
$password = 'GANTI_DENGAN_PASSWORD_YANG_SAMA';

$dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    throw new RuntimeException(
        'Database connection failed. Check server configuration.'
    );
}
```

Pastikan password sesuai dengan akun MariaDB. Periksa
`C:\xampp\php\php.ini`, pastikan ekstensi berikut aktif (tidak diawali
`;`):

``` ini
extension=pdo_mysql
```

Restart Apache setelah mengubah `php.ini`. Periksa ekstensi melalui:

``` powershell
C:\xampp\php\php.exe -m
```

Pastikan `PDO` dan `pdo_mysql` muncul.

### Tes koneksi PHP

Buat sementara `05-dashboard/test_db.php` di samping `index.php`:

``` php
<?php
require __DIR__ . '/api/config.php';
echo 'KONEKSI DATABASE BERHASIL!';
```

Buka `http://localhost:82/test_db.php`. Hapus file ini setelah tes
selesai; jangan tinggalkan endpoint diagnostik di server publik.

## 6. Instalasi dan konfigurasi Tomcat + Mondrian/JPivot

1.  Pasang atau ekstrak Tomcat. Contoh lokasi yang pernah digunakan:
    `C:\xampp\tomcat`.
2.  Jalankan Tomcat dan pastikan `http://localhost:8080/` dapat dibuka.
3.  Pasang aplikasi Mondrian/JPivot sebagai web application dengan
    context path `mondrian`. Contoh folder:
    `C:\xampp\tomcat\webapps\mondrian\`.
4.  Pastikan aplikasi memiliki `WEB-INF`, file `web.xml`,
    `datasources.xml`, folder `queries`, dan file schema.
5.  Salin driver JDBC MariaDB ke folder `lib` Tomcat, misalnya
    `C:\xampp\tomcat\lib\mariadb-java-client-3.3.3.jar`.
6.  Hindari beberapa versi driver MariaDB yang berbeda sekaligus.
    Restart Tomcat setelah menambahkan atau mengganti driver.

### File schema Mondrian

Pastikan schema berada pada path yang dirujuk konfigurasi. Contoh:

``` text
C:\xampp\tomcat\webapps\mondrian\WEB-INF\queries\OnlineSales.xml
```

Nama file, path, schema, cube, dimension, hierarchy, dan measure harus
cocok dengan isi query OLAP.

### `datasources.xml`

Contoh konfigurasi proyek. Simpan pada lokasi yang dirujuk `web.xml`,
pada setup ini
`C:\xampp\tomcat\webapps\mondrian\WEB-INF\datasources.xml`.

``` xml
<?xml version="1.0"?>
<DataSources>
    <DataSource>
        <DataSourceName>Provider=Mondrian;DataSource=Online Sales Data Warehouse;</DataSourceName>
        <DataSourceDescription>AdventureWorks Online Sales Data Warehouse</DataSourceDescription>
        <URL>http://localhost:8080/mondrian/xmla</URL>
        <DataSourceInfo>Provider=mondrian;Jdbc=jdbc:mariadb://localhost:3306/dw_kelompok_5;JdbcUser=dw_dashboard_ro;JdbcPassword=GANTI_DENGAN_PASSWORD_YANG_SAMA;JdbcDrivers=org.mariadb.jdbc.Driver;Catalog=/WEB-INF/queries/OnlineSales.xml;</DataSourceInfo>
        <ProviderName>Mondrian</ProviderName>
        <ProviderType>MDP</ProviderType>
        <AuthenticationMode>Unauthenticated</AuthenticationMode>
        <Catalogs>
            <Catalog name="Online Sales Schema">
                <Definition>/WEB-INF/queries/OnlineSales.xml</Definition>
            </Catalog>
        </Catalogs>
    </DataSource>
</DataSources>
```

Ganti placeholder password dengan password akun database lokal. Jangan
commit password asli.

### `web.xml`

Pastikan servlet XMLA memakai file datasource yang benar dan endpoint
`/xmla` terdaftar. Bagian konfigurasi yang relevan:

``` xml
<context-param>
    <param-name>connectString</param-name>
    <param-value>@mondrian.webapp.connectString@</param-value>
</context-param>

<servlet>
    <servlet-name>MondrianXmlaServlet</servlet-name>
    <servlet-class>mondrian.xmla.impl.DynamicDatasourceXmlaServlet</servlet-class>
    <init-param>
        <param-name>DataSourcesConfig</param-name>
        <param-value>file:C:/xampp/tomcat/webapps/mondrian/WEB-INF/datasources.xml</param-value>
    </init-param>
</servlet>

<servlet-mapping>
    <servlet-name>MondrianXmlaServlet</servlet-name>
    <url-pattern>/xmla</url-pattern>
</servlet-mapping>
```

Ini hanya potongan yang perlu diperiksa, bukan pengganti seluruh
`web.xml`. Pertahankan servlet, filter, listener, dan parameter lain
dari distribusi Mondrian/JPivot yang dipakai. Sesuaikan path absolut
jika Tomcat berada di folder lain.

### Halaman JPivot

Pastikan JSP menggunakan endpoint XMLA dan identitas datasource yang
sesuai konfigurasi:

``` jsp
<jp:xmlaQuery id="query01"
    uri="http://localhost:8080/mondrian/xmla"
    dataSource="Provider=Mondrian;DataSource=Online Sales Data Warehouse;"
    catalog="Online Sales Schema">
    ...
</jp:xmlaQuery>
```

Jika link JPivot dibuka melalui Apache pada port 82, gunakan URL relatif
agar tidak mengarahkan browser ke host/port yang salah. Contoh:

``` php
$jpivotUrl = '/mondrian/testpage.jsp?query=' . rawurlencode($selected) . '&fresh=1';
```

## 7. Konfigurasi Apache dan proxy Mondrian

Jika dashboard berada di luar `htdocs`, arahkan `DocumentRoot` ke folder
`05-dashboard`. Pastikan modul proxy aktif pada `httpd.conf`:

``` apache
LoadModule headers_module modules/mod_headers.so
LoadModule proxy_module modules/mod_proxy.so
LoadModule proxy_http_module modules/mod_proxy_http.so
LoadModule rewrite_module modules/mod_rewrite.so
```

Pastikan konfigurasi VirtualHost disertakan:

``` apache
Include conf/extra/httpd-vhosts.conf
```

Contoh VirtualHost untuk Apache port 82:

``` apache
Listen 82

<VirtualHost *:82>
    ServerName localhost
    DocumentRoot "C:/path/ke/dw-kelompok-5/05-dashboard"

    <Directory "C:/path/ke/dw-kelompok-5/05-dashboard">
        Options -Indexes
        AllowOverride All
        Require all granted
    </Directory>

    <Location "/api/config.php">
        Require all denied
    </Location>

    ProxyPreserveHost On
    ProxyPass        /mondrian/ http://127.0.0.1:8080/mondrian/
    ProxyPassReverse /mondrian/ http://127.0.0.1:8080/mondrian/

    ErrorLog  "logs/onlinesales-error.log"
    CustomLog "logs/onlinesales-access.log" combined
</VirtualHost>
```

Ubah `C:/path/ke/...` menjadi lokasi proyek di komputer masing-masing.
Jika `Listen 82` sudah ada di `httpd.conf`, jangan menambahkannya lagi.
Jangan menghapus VirtualHost lain yang masih dipakai. Restart Apache
setelah perubahan.

## 8. Menjalankan seluruh proyek

Setiap kali akan menggunakan proyek:

1.  Buka XAMPP Control Panel.
2.  Start **MySQL**.
3.  Start **Apache**.
4.  Jalankan **Tomcat**.
5.  Tunggu sampai Tomcat selesai startup.
6.  Buka dashboard: `http://localhost:82/`.

Pemeriksaan layanan:

  Layanan               URL
  --------------------- -----------------------------------------
  Dashboard             `http://localhost:82/`
  API dashboard         `http://localhost:82/api/dashboard.php`
  Eksplorasi            `http://localhost:82/eksplorasi.php`
  Mondrian via Apache   `http://localhost:82/mondrian/`
  Tomcat langsung       `http://localhost:8080/`

Pastikan Overview, grafik, filter, dan query OLAP menampilkan data yang
diharapkan.

## 9. Troubleshooting

### API `Unable to retrieve dashboard data`

-   Buka `http://localhost:82/api/dashboard.php` secara langsung.
-   Periksa host, port, database, username, dan password di
    `api/config.php`.
-   Pastikan akun memiliki `SELECT` pada `dw_kelompok_5`.
-   Pastikan `pdo_mysql` aktif.
-   Periksa log `C:\xampp\apache\logs\onlinesales-error.log` atau
    `C:\xampp\apache\logs\error.log`.
-   Jika koneksi PDO berhasil tetapi API gagal, periksa query dan nama
    tabel/kolom pada `api/dashboard.php`.

### PDO error 1045 --- Access denied

Password pada `config.php` harus sama dengan password akun MariaDB untuk
host yang digunakan (`localhost` atau `127.0.0.1`). Uji koneksi dengan
skrip sementara yang memuat `api/config.php`, lalu hapus skrip tersebut
setelah selesai.

### Mondrian/JPivot gagal

Periksa: - Tomcat aktif dan context `/mondrian` berhasil dimuat. -
Driver JDBC berada di folder `lib` Tomcat yang benar. -
`DataSourcesConfig` di `web.xml` menunjuk ke `datasources.xml` yang
benar. - `DataSourceName` di `datasources.xml` cocok dengan nilai
`dataSource` pada JSP. - `Catalog` dan `<Definition>` menunjuk ke file
`OnlineSales.xml` yang benar. - Nama schema, cube, dimension, dan
measure cocok dengan query. - Kredensial di `DataSourceInfo` benar. -
Periksa log pada folder `logs` milik instalasi Tomcat.

### `/mondrian/` gagal melalui Apache

Tes Tomcat langsung di `http://localhost:8080/`. Pastikan modul `proxy`
dan `proxy_http` aktif, serta `ProxyPass` dan `ProxyPassReverse`
mengarah ke port dan context Tomcat yang benar.

### Port sudah digunakan

Periksa port Apache (82), Tomcat (8080), dan MariaDB/MySQL (3306). Jika
mengubah port, sesuaikan semua URL dan konfigurasi yang merujuk port
tersebut.

## 10. Keamanan

-   Jangan commit password, token, atau file konfigurasi berisi rahasia.
-   Gunakan akun database khusus dengan hak minimum, bukan `root`.
-   Jangan membuka phpMyAdmin atau endpoint diagnostik ke internet
    publik.
-   Hapus `test_db.php` setelah pengujian.
-   Batasi akses langsung ke `api/config.php`.
-   Untuk deployment publik, gunakan HTTPS dan tinjau keamanan Apache,
    PHP, Tomcat, dan MariaDB.

## 11. Rilis

Tag rilis awal repository: `v1.0`. Lihat Release di GitHub untuk catatan
rilis dan commit yang ditandai.
