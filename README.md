# Orbitask — CodeIgniter 3 + MySQL + MinIO

Metadata tugas disimpan di MySQL dan berkas disimpan di MinIO melalui API kompatibel Amazon S3.

## Instalasi Windows

Prasyarat: XAMPP, Composer 2, dan Docker Desktop. Dari terminal proyek jalankan:

    composer install
    copy .env.example .env
    docker compose up -d
    docker compose ps

Jalankan Apache dan MySQL di XAMPP, lalu impor database/taskcloud.sql melalui phpMyAdmin.

Tambahkan ke C:\xampp\apache\conf\extra\httpd-vhosts.conf lalu restart Apache:

    SetEnv APP_ENV development
    SetEnv APP_URL http://localhost/student-task-cloud/
    SetEnv APP_KEY orbitask-development-key-minimal-32-karakter
    SetEnv DB_HOST 127.0.0.1
    SetEnv DB_PORT 3306
    SetEnv DB_NAME taskcloud
    SetEnv DB_USER root
    SetEnv DB_PASS ""
    SetEnv MAX_UPLOAD_MB 10
    SetEnv AWS_REGION ap-southeast-1
    SetEnv AWS_S3_BUCKET orbitask-tasks
    SetEnv AWS_S3_PREFIX tugas-mahasiswa
    SetEnv AWS_ACCESS_KEY_ID minioadmin
    SetEnv AWS_SECRET_ACCESS_KEY minioadmin123
    SetEnv AWS_ENDPOINT http://127.0.0.1:9000

Buka aplikasi di http://localhost/student-task-cloud/.

Dashboard MinIO tersedia di http://localhost:9001 dengan username minioadmin dan password minioadmin123. Bucket orbitask-tasks dibuat otomatis oleh container create-bucket.

MinIO adalah object storage yang kompatibel dengan API S3, bukan Amazon S3 asli dan bukan Amazon EC2.
