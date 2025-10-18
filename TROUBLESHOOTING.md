# Troubleshooting Guide SIAKU

Dokumentasi ini berisi berbagai error yang ditemui selama pengembangan dan cara menyelesaikannya.

## Format Dokumentasi Error

Setiap error akan didokumentasikan dengan format berikut:

```markdown
## [Nomor]. [Nama Error]
### Masalah
- Deskripsi error yang muncul
- Screenshot error (opsional)
- Error message atau kode error

### Penyebab
Penjelasan mengapa error ini terjadi

### Solusi
1. Langkah pertama
   ```bash
   command yang digunakan
   ```
2. Langkah kedua
   - Sub langkah (jika ada)
   - Detail tambahan

### Pencegahan
Tips untuk menghindari error yang sama terjadi lagi

### Referensi
- Link dokumentasi terkait (jika ada)
- Sumber solusi
```

## 1. Error MySQL Service
### Masalah
MySQL service tidak dapat dijalankan setelah instalasi.

### Solusi
1. Hapus instalasi MySQL yang bermasalah:
```bash
sudo apt-get remove --purge mysql-*
sudo rm -rf /var/lib/mysql
sudo rm -rf /etc/mysql
```

2. Install ulang MySQL:
```bash
sudo apt-get install mysql-server
```

3. Inisialisasi database dan atur password:
```bash
sudo mysql
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY 'passwordku';
CREATE DATABASE siaku;
```

## 2. Error MariaDB Conflict
### Masalah
Terjadi konflik antara MariaDB dan MySQL yang terinstall bersamaan.

### Solusi
1. Hapus semua komponen MariaDB:
```bash
sudo apt-get remove --purge mariadb-*
sudo apt-get autoremove
```

2. Bersihkan sisa file konfigurasi:
```bash
sudo rm -rf /etc/mysql/mariadb.* /etc/mysql/conf.d/* /var/log/mysql/* /var/log/mariadb/*
```

## 3. Laravel Encryption Key Error
### Masalah
```
RuntimeException - Internal Server Error
Unsupported cipher or incorrect key length. Supported ciphers are: 
aes-128-cbc, aes-256-cbc, aes-128-gcm, aes-256-gcm.
```

### Solusi
1. Generate APP_KEY baru:
```bash
php artisan key:generate --force
```

2. Clear cache konfigurasi:
```bash
php artisan config:clear
php artisan cache:clear
```

## Tips Tambahan
1. Selalu backup file `.env` sebelum melakukan perubahan besar
2. Gunakan `php artisan config:clear` setelah mengubah konfigurasi di `.env`
3. Pastikan hanya ada satu jenis database server (MySQL atau MariaDB) yang terinstall
4. Periksa log error di `/var/log/mysql/error.log` jika mengalami masalah dengan MySQL

## Referensi Konfigurasi
File `.env` yang bekerja dengan baik:
```env
APP_NAME=Siaku
APP_ENV=local
APP_KEY=[your-generated-key]
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=siaku
DB_USERNAME=root
DB_PASSWORD=passwordku
```