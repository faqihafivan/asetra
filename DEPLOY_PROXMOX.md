# Panduan Deployment ASETRA v2.1 di Proxmox VE (SMK Negeri 3 Palu)

Dokumen ini menjelaskan langkah instalasi dan konfigurasi **ASETRA v2.1** pada VM atau LXC Container berbasis **Ubuntu Server 24.04 LTS / Debian 12** di server lokal **Proxmox VE SMKN 3 Palu** dengan arsitektur *Offline-First Intranet*.

---

## 1. Spesifikasi Rekomendasi VM / LXC di Proxmox VE
- **OS Template:** Ubuntu Server 24.04 LTS (atau Debian 12 Bookworm)
- **CPU:** 2–4 vCPU
- **RAM:** 4 GB
- **Storage (Disk):** 60–100 GB (disarankan partisi terpisah atau kapasitas lega untuk pertumbuhan folder `storage/app/public/gallery/`)
- **Jaringan:** Bridge `vmbr0` dengan **IP Statis LAN Sekolah** (misal `192.168.10.50/24`)

---

## 2. Konfigurasi IP Statis LAN (Netplan — Ubuntu 24.04)
Edit `/etc/netplan/50-cloud-init.yaml`:
```yaml
network:
  version: 2
  ethernets:
    eth0:
      dhcp4: false
      addresses:
        - 192.168.10.50/24
      routes:
        - to: default
          via: 192.168.10.1
      nameservers:
        addresses: [192.168.10.1, 8.8.8.8]
```
Terapkan dengan:
```bash
sudo netplan apply
```

---

## 3. Instalasi Paket Server (Nginx, PHP 8.3 FPM, MariaDB)
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y nginx mariadb-server git unzip curl \
  php8.3-fpm php8.3-cli php8.3-mysql php8.3-gd php8.3-mbstring \
  php8.3-xml php8.3-curl php8.3-zip php8.3-bcmath php8.3-intl
```

---

## 4. Setup Database MariaDB
Masuk ke MariaDB:
```bash
sudo mysql
```
Jalankan query berikut:
```sql
CREATE DATABASE asetra_smkn3palu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'asetra_user'@'localhost' IDENTIFIED BY 'GantiPasswordKuatDiSini!';
GRANT ALL PRIVILEGES ON asetra_smkn3palu.* TO 'asetra_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## 5. Deploy Kode Aplikasi ASETRA v2.1
```bash
cd /var/www
sudo git clone <URL_REPO_ASETRA> asetra
sudo chown -R www-data:www-data /var/www/asetra
cd /var/www/asetra

# Install dependency PHP (production)
composer install --no-dev --optimize-autoloader

# Konfigurasi .env
cp .env.example .env
php artisan key:generate
```

Sesuaikan `.env` untuk server lokal sekolah:
```env
APP_NAME="ASETRA SMKN 3 Palu"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://192.168.10.50

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=asetra_smkn3palu
DB_USERNAME=asetra_user
DB_PASSWORD=GantiPasswordKuatDiSini!
```

Jalankan migrasi, seeder awal SMKN 3 Palu, dan storage link:
```bash
php artisan migrate --seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Pastikan aset Vite (`public/build/`) sudah tersedia (atau jalankan `npm install && npm run build` jika build ulang di server).

---

## 6. Konfigurasi PHP-FPM & Nginx (Support Multi-Foto)
Edit `/etc/php/8.3/fpm/php.ini`:
```ini
upload_max_filesize = 32M
post_max_size = 32M
memory_limit = 256M
max_execution_time = 120
```
Restart PHP-FPM:
```bash
sudo systemctl restart php8.3-fpm
```

Buat virtual host Nginx `/etc/nginx/sites-available/asetra`:
```nginx
server {
    listen 80;
    server_name 192.168.10.50 asetra.smkn3palu.local;
    root /var/www/asetra/public;

    index index.php index.html;
    client_max_body_size 32M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_read_timeout 120;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```
Aktifkan dan reload Nginx:
```bash
sudo ln -s /etc/nginx/sites-available/asetra /etc/nginx/sites-enabled/
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t && sudo systemctl reload nginx
```

---

## 7. Jadwal Backup Otomatis Harian (Cron Proxmox Lokal)
Selain fitur **Unduh Full Backup (.ZIP)** di menu Admin, tambahkan cron harian di server Ubuntu untuk menyimpan cadangan database + galeri foto ke folder `/var/backups/asetra`:
```bash
sudo mkdir -p /var/backups/asetra
sudo crontab -e
```
Tambahkan baris berikut (jalan setiap pukul 23:00 WITA):
```cron
0 23 * * * mysqldump -u asetra_user -p'GantiPasswordKuatDiSini!' asetra_smkn3palu > /var/backups/asetra/db_$(date +\%Y\%m\%d).sql && tar -czf /var/backups/asetra/gallery_$(date +\%Y\%m\%d).tar.gz -C /var/www/asetra/storage/app/public . && find /var/backups/asetra -type f -mtime +30 -delete
```

---

## 8. Akun Bawaan Setelah Seeding
Segera ubah password bawaan setelah login pertama kali melalui menu **Data Master & Admin → Akun Petugas**:
- **Admin:** `admin@smkn3palu.sch.id` (username: `admin`) | Password: `password`
- **Operator 1:** `operator1@smkn3palu.sch.id` (username: `operator1`) | Password: `password`
- **Operator 2:** `operator2@smkn3palu.sch.id` (username: `operator2`) | Password: `password`
