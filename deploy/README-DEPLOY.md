# Deploy Dashboard OLAP (Kelompok 5) ke Azure for Students

Hasil akhir: satu alamat HTTPS gratis, misalnya `https://dw-kelompok5.southeastasia.cloudapp.azure.com`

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

## Tahap 2: Aktifkan Azure for Students

1. Buka https://azure.microsoft.com/free/students dan klik **Start free**.
2. Login atau buat akun Microsoft memakai **email kampus** (@student.upnjatim.ac.id), lalu verifikasi
   lewat email kampus dan nomor HP. Tidak perlu kartu kredit.
3. Setelah aktif, buka https://portal.azure.com. Subscription bernama **Azure for Students** dengan
   kredit $100 akan muncul.

Soal biaya: subscription ini tidak terhubung ke kartu apa pun. Kalau ada pemakaian di luar jatah gratis,
yang terpotong adalah kredit $100, bukan uang kamu. Pantau di **Cost Management** atau halaman
subscription.

## Tahap 3: Buat VM

Portal Azure > **Virtual machines** > **Create** > **Azure virtual machine**:

| Kolom | Isi |
|---|---|
| Subscription | Azure for Students |
| Resource group | Create new: `dw-kelompok5-rg` |
| Virtual machine name | `dw-kelompok5` |
| Region | **(Asia Pacific) Southeast Asia** (Singapura). Kalau ditolak karena kebijakan region, pilih region Asia lain yang diizinkan |
| Image | **Ubuntu Server 24.04 LTS - x64 Gen2** |
| Size | **B2ats_v2** (2 vCPU, 1 GB). Kalau tidak tersedia, **B1s**. Keduanya termasuk 750 jam gratis per bulan |
| Authentication type | SSH public key |
| Username | `azureuser` |
| SSH public key source | Generate new key pair, nama `dw-kelompok5-key` |
| Public inbound ports | Allow selected ports: **SSH (22), HTTP (80), HTTPS (443)** |

Tab **Disks**: OS disk type **Premium SSD**, ukuran **64 GiB (P6)**, sesuai jatah disk gratis.

Klik **Review + create** > **Create**, lalu **Download private key and create resource**.
Simpan file `dw-kelompok5-key.pem` baik-baik. Tanpa file ini kamu tidak bisa masuk ke server.

### Domain gratis dari Azure

1. Buka VM > **Overview** > klik **Public IP address**.
2. Menu **Configuration** > isi **DNS name label**: `dw-kelompok5` > **Save**.
3. Domain kamu jadi `dw-kelompok5.southeastasia.cloudapp.azure.com` (nama region mengikuti region VM).
   Tidak perlu DuckDNS.

## Tahap 4: Masuk ke server dan jalankan

Dari laptop (PowerShell), di folder tempat file `.pem` disimpan:

```powershell
ssh -i .\dw-kelompok5-key.pem azureuser@dw-kelompok5.southeastasia.cloudapp.azure.com
```

Kalau muncul error permission pada file `.pem` di Windows, jalankan dulu:
`icacls .\dw-kelompok5-key.pem /inheritance:r /grant:r "$($env:USERNAME):(R)"`

Di dalam server:

```bash
# Swap 2 GB (wajib, karena RAM VM hanya 1 GB)
sudo fallocate -l 2G /swapfile && sudo chmod 600 /swapfile
sudo mkswap /swapfile && sudo swapon /swapfile
echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab

# Pasang Docker
curl -fsSL https://get.docker.com | sudo sh
sudo usermod -aG docker $USER && newgrp docker

# Ambil repo dan isi konfigurasi
git clone https://github.com/afiananr/dw-kelompok-5.git
cd dw-kelompok-5/deploy
cp .env.example .env
nano .env        # isi DOMAIN, DB_ROOT_PASS, DB_PASS (password panjang acak)

# Build dan jalankan (build pertama bisa 10 sampai 15 menit di VM kecil)
docker compose up -d --build
docker compose logs -f
```

Di Azure tidak perlu mengatur iptables. Port sudah dibuka lewat "Public inbound ports" di Tahap 3.

Di log `mondrian` harus muncul baris `DataSourcesConfig -> ...` dan `Koneksi JDBC disesuaikan: datasources.xml`.
Tekan Ctrl+C untuk keluar dari tampilan log (container tetap jalan).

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
- **HTTPS gagal**: port 80/443 belum dibuka (VM > Networking > Add inbound port rule) atau `DOMAIN` di `.env`
  tidak sama dengan DNS name label Azure.
- **Lambat atau container mati sendiri**: cek RAM dengan `free -h` dan `docker stats`. Pastikan swap aktif.
  VM ini disetel untuk RAM 1 GB (MariaDB 64 MB buffer, Tomcat maksimal 384 MB).

## Perawatan

- Update kode: `cd ~/dw-kelompok-5 && git pull && cd deploy && docker compose up -d --build`
- Semua perintah `docker compose` dijalankan dari folder `deploy/`
- Restart: `docker compose restart`
- Backup database: `docker compose exec db mariadb-dump -uroot -p dw_kelompok_5 > backup.sql`
- Azure for Students berlaku 12 bulan dan bisa diperpanjang selama masih mahasiswa. Cek email
  dari Microsoft menjelang masa berakhir.

## Catatan keamanan

- Dashboard dan Mondrian memakai user read-only (hanya SELECT). Root MariaDB tidak pernah diekspos keluar.
- Port database (3306) dan Tomcat (8080) tidak dibuka ke internet; semua lewat Caddy.
- `api/test_connection.php` sengaja tidak ikut di paket produksi.
