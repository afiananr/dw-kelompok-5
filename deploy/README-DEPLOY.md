# Deploy Dashboard OLAP (Kelompok 5) ke Oracle Cloud Free + DuckDNS

Hasil akhir: satu alamat HTTPS gratis, misalnya `https://dw-kelompok5.duckdns.org`

- `/` : dashboard PHP (Overview, Sales Analysis, Eksplorasi, OLAP View)
- `/mondrian/...` : JPivot + XMLA Mondrian (dipanggil oleh iframe di `olap.php`)

## Struktur di repo

Folder `deploy/` hanya berisi konfigurasi server. Kode dashboard dan query OLAP
tetap diambil dari `05-dashboard/`, jadi tidak ada kode yang dobel.

```
dw-kelompok-5/
├── .dockerignore                 build image hanya membawa 05-dashboard dan deploy
├── 05-dashboard/                 kode PHP + tomcat-mondrian/WEB-INF/queries/bq*.jsp
└── deploy/
    ├── README-DEPLOY.md          panduan ini
    ├── docker-compose.yml        4 container: db, php, mondrian, proxy
    ├── .env.example              template domain dan password
    ├── php/Dockerfile            PHP 8.2 + Apache, menyalin 05-dashboard
    ├── php/config.php            config.php versi server (baca dari env)
    ├── mondrian/Dockerfile       Tomcat 9 + Java 8
    ├── mondrian/entrypoint.sh    menyesuaikan setting XAMPP ke container saat start
    ├── mondrian/webapp/          webapp Mondrian + JPivot dari XAMPP (sudah dirampingkan)
    ├── db/init/01-...slim.sql    fact + 6 dimensi saja (9,6 MB, tanpa tabel stg_*)
    ├── db/init/02-...user.sh     membuat user read-only (SELECT saja)
    └── proxy/Caddyfile           reverse proxy + HTTPS otomatis
```

Catatan `config.php`: file `05-dashboard/api/config.php` di-.gitignore, jadi di server dipakai
`deploy/php/config.php` yang membaca kredensial dari `.env`. Tidak ada password yang tertulis di repo.

Catatan Mondrian: `entrypoint.sh` otomatis mengubah `DataSourcesConfig` di `web.xml`
(`file:C:/xampp/...`) dan koneksi `jdbc:mariadb://localhost:3306` user `root` di `datasources.xml`
menjadi host `db` dengan user read-only. Setting XAMPP di laptop tidak perlu diubah.

## Tahap 1: Update repo GitHub

1. Pastikan isi `05-dashboard/` di repo adalah versi terbaru dari laptop
   (versi di GitHub per 6 Desember lebih lama dari versi di laptop).
2. Taruh folder `deploy/` dan file `.dockerignore` di root repo.
3. Commit dan push:
   ```bash
   git add 05-dashboard deploy .dockerignore
   git commit -m "Tambah konfigurasi deploy Docker"
   git push
   ```
4. Repo boleh tetap public: tidak ada password di dalamnya (`.env` sudah di-.gitignore).

## Tahap 2: Buat server di Oracle Cloud

1. Daftar di https://www.oracle.com/cloud/free/ (butuh kartu kredit untuk verifikasi, tidak ditagih
   selama hanya memakai resource Always Free). Pilih home region terdekat, misalnya Singapore.
2. Compute > Instances > Create instance:
   - Image: Ubuntu 22.04 atau 24.04
   - Shape: `VM.Standard.A1.Flex` (Ampere), 2 OCPU, 12 GB RAM (batas Always Free saat ini)
   - Kalau muncul "Out of capacity", coba lagi nanti atau pilih 1 OCPU / 6 GB dulu
   - Upload SSH public key kamu
3. Buka port 80 dan 443 di **dua tempat** (sering terlewat):
   - Networking > VCN > Security List: tambah Ingress Rule TCP 80 dan 443 dari `0.0.0.0/0`
   - Di dalam VM (image Ubuntu Oracle punya iptables sendiri):
     ```bash
     sudo iptables -I INPUT 6 -m state --state NEW -p tcp --dport 80 -j ACCEPT
     sudo iptables -I INPUT 6 -m state --state NEW -p tcp --dport 443 -j ACCEPT
     sudo netfilter-persistent save
     ```
4. Catat Public IP instance.

## Tahap 3: Domain gratis DuckDNS

1. Login di https://www.duckdns.org (pakai akun GitHub/Google).
2. Buat subdomain, misalnya `dw-kelompok5`, lalu isi kolom IP dengan Public IP dari Tahap 2.
3. Cek dari laptop: `ping dw-kelompok5.duckdns.org` harus mengarah ke IP tadi.

## Tahap 4: Pasang Docker dan jalankan

SSH ke server (`ssh ubuntu@IP_PUBLIK`), lalu:

```bash
# Docker + Compose
curl -fsSL https://get.docker.com | sudo sh
sudo usermod -aG docker $USER && newgrp docker

# Ambil repo
git clone https://github.com/afiananr/dw-kelompok-5.git
cd dw-kelompok-5/deploy

# Isi konfigurasi
cp .env.example .env
nano .env        # isi DOMAIN, DB_ROOT_PASS, DB_PASS (password panjang acak)

# Build dan jalankan
docker compose up -d --build
docker compose logs -f
```

Saat pertama kali jalan, MariaDB mengimport dump (beberapa detik) dan Caddy meminta sertifikat HTTPS.
Di log `mondrian` harus muncul baris `DataSourcesConfig -> ...` dan `Koneksi JDBC disesuaikan: datasources.xml`.

## Tahap 5: Cek hasil

| Cek | Alamat | Yang diharapkan |
|---|---|---|
| Dashboard | `https://DOMAIN/` | KPI dan chart tampil |
| API | `https://DOMAIN/api/dashboard.php` | JSON `"status": "success"` |
| Sales Analysis | `https://DOMAIN/analysis.php` | chart dan explorer tampil |
| JPivot langsung | `https://DOMAIN/mondrian/testpage.jsp?query=bq1_year` | tabel pivot BQ1 |
| OLAP View | `https://DOMAIN/olap.php` | iframe JPivot tampil, 6 query bisa dipilih |

Jalankan dan cek keenam query (bq1_year, bq1_month, bq2, bq3, bq4, bq5) satu per satu.

## Troubleshooting

- **Dashboard error "Database connection failed"**: `docker compose logs db php`. Kalau `.env` diubah
  setelah database pertama kali dibuat, user lama tetap tersimpan. Reset total:
  `docker compose down -v && docker compose up -d --build` (menghapus volume database lalu import ulang).
- **JPivot error koneksi / Access denied**: lihat `docker compose logs mondrian`. Cek isi
  `datasources.xml` di container: `docker compose exec mondrian cat webapps/mondrian/WEB-INF/datasources.xml`.
  Pastikan host `db:3306`, user dan password sesuai `.env`.
- **JPivot error class/JSTL**: versi Tomcat tidak cocok. Cek versi Tomcat di XAMPP
  (`C:\xampp\tomcat\RELEASE-NOTES`) lalu sesuaikan baris `FROM` di `mondrian/Dockerfile`,
  misalnya `tomcat:8.5-jre8-temurin`. Jangan pakai Tomcat 10 ke atas.
- **HTTPS gagal**: port 80/443 belum terbuka (Tahap 2 poin 3) atau DuckDNS belum mengarah ke IP yang benar.
- **Mondrian kehabisan memori**: naikkan `-Xmx` di `CATALINA_OPTS` pada `docker-compose.yml`.

## Perawatan

- Update kode: `cd ~/dw-kelompok-5 && git pull && cd deploy && docker compose up -d --build`
- Semua perintah `docker compose` dijalankan dari folder `deploy/`
- Restart: `docker compose restart`
- Backup database: `docker compose exec db mariadb-dump -uroot -p dw_kelompok_5 > backup.sql`
- Oracle bisa menganggap instance Always Free yang sangat jarang dipakai sebagai idle. Buka dashboard
  sesekali, terutama menjelang presentasi.

## Catatan keamanan

- Dashboard dan Mondrian memakai user read-only (hanya SELECT). Root MariaDB tidak pernah diekspos keluar.
- Port database (3306) dan Tomcat (8080) tidak dibuka ke internet; semua lewat Caddy.
- `api/test_connection.php` sengaja tidak ikut di paket produksi.
