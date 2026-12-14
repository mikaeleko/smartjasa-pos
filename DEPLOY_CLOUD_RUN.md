# Pasang SmartJasa POS di Google Cloud Run + Firebase Hosting

Alurnya: **domain → Firebase Hosting → Cloud Run (PHP) → TiDB Cloud Starter (database, kompatibel MySQL) + Cloud Storage (file unggahan)**.

Semua perintah dijalankan di **Google Cloud Shell** (tombol `>_` di https://console.cloud.google.com),
jadi tidak perlu memasang apa pun di komputer. Jalankan satu blok demi satu blok.

## 0. Sebelum mulai

- Akun Google Cloud dengan **billing aktif** (di Firebase disebut paket Blaze). Cloud Run, Storage, dan
  Artifact Registry biasanya masih dalam kuota gratis untuk pemakaian ringan. Pasang *Budget alert* di menu Billing.
- Database memakai **TiDB Cloud Starter** (gratis dalam kuota). Yang perlu diketahui:
  - Kuota gratis 5 GiB data dan 50 juta Request Unit per bulan. Bila habis, **koneksi baru ditolak**
    sampai bulan berikutnya.
  - Backup otomatis hanya disimpan **1 hari**. Buat backup sendiri secara rutin (lihat bagian Backup).
  - Nomor ID bisa loncat, tidak selalu berurutan.
  - Aplikasi ini **belum diuji dengan TiDB**. Uji dulu sebelum dipakai berjualan.
- Dari hosting lama (cPanel), siapkan:
  1. backup database dari cPanel → **Backup** → *Download a MySQL Database Backup* (file `.sql.gz`).
     **Jangan pakai ekspor phpMyAdmin**: format default-nya menambahkan primary key dan AUTO_INCREMENT
     belakangan, yang tidak didukung TiDB.
  2. isi folder `storage/app/public` (dikompres menjadi zip).

## 1. Ambil kode

```bash
gh auth login
```
```bash
gh repo clone mikaeleko/smartjasa-pos -- -b deploy/cloud-run && cd smartjasa-pos
```

## 2. Variabel (ganti PROJECT_ID; ulangi blok ini bila Cloud Shell tersambung ulang)

```bash
export PROJECT_ID=ganti-dengan-project-id
export REGION=asia-southeast1
export BUCKET=$PROJECT_ID-smartjasa
export SA=smartjasa-run@$PROJECT_ID.iam.gserviceaccount.com
export IMAGE=$REGION-docker.pkg.dev/$PROJECT_ID/smartjasa/app
gcloud config set project $PROJECT_ID
```

## 3. Aktifkan layanan

```bash
gcloud services enable run.googleapis.com secretmanager.googleapis.com artifactregistry.googleapis.com cloudbuild.googleapis.com storage.googleapis.com firebasehosting.googleapis.com
```

## 4. Database TiDB

1. Daftar di https://tidbcloud.com, lalu buat instance **Starter**. Pilih region **Singapore** bila tersedia.
   Biarkan *spending limit* 0 supaya tidak ada tagihan.
2. Buka instance → **Connect** → jenis koneksi **Public** → **Generate Password**.
   Password hanya tampil sekali; simpan di tempat aman.
3. Di Cloud Shell, masukkan data dari layar Connect (username berbentuk `xxxxxxxx.root`):
```bash
read -p "Host: " DBHOST; read -p "Username: " DBUSER
```
```bash
read -s -p "Password database: " DBPASS; echo
```
```bash
export TIDB="mysql -h $DBHOST -P 4000 -u $DBUSER -p --ssl-mode=VERIFY_IDENTITY --ssl-ca=/etc/ssl/certs/ca-certificates.crt"
$TIDB -e "CREATE DATABASE smartjasa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
```

Cloud Run tidak punya alamat IP tetap, jadi aturan firewall TiDB dibiarkan pada bawaannya (semua IP boleh).
Artinya pengaman database hanya username dan password: pakai password dari tombol **Generate Password**
dan jangan menyimpannya di GitHub atau chat.

## 5. Simpan rahasia

```bash
printf '%s' "$DBPASS" | gcloud secrets create smartjasa-db-password --data-file=-
printf 'base64:%s' "$(openssl rand -base64 32)" | gcloud secrets create smartjasa-app-key --data-file=-
openssl rand -base64 48 | tr -d '\n' | gcloud secrets create smartjasa-jwt-secret --data-file=-
unset DBPASS
```

`JWT_SECRET` yang baru membuat pengguna aplikasi mobile harus login ulang. Ini disengaja,
karena nilai lama ikut tersimpan di `.env.example`.

## 6. Penyimpanan file dan izin

```bash
gcloud storage buckets create gs://$BUCKET --location=$REGION --uniform-bucket-level-access --public-access-prevention
```
```bash
gcloud iam service-accounts create smartjasa-run
```
```bash
for s in smartjasa-db-password smartjasa-app-key smartjasa-jwt-secret; do gcloud secrets add-iam-policy-binding $s --member=serviceAccount:$SA --role=roles/secretmanager.secretAccessor; done
gcloud storage buckets add-iam-policy-binding gs://$BUCKET --member=serviceAccount:$SA --role=roles/storage.objectUser
```

## 7. Pindahkan data lama

Unggah `data.sql.gz` (backup cPanel, ganti namanya) dan `public.zip` lewat menu ⋮ → **Upload** di Cloud Shell.

```bash
gunzip ~/data.sql.gz
sed -i -e '1{/sandbox mode/d}' -e 's/utf8mb4_uca1400_ai_ci/utf8mb4_unicode_ci/g' ~/data.sql
```
```bash
$TIDB smartjasa < ~/data.sql
```
```bash
$TIDB smartjasa -e "SHOW TABLES"
```
```bash
mkdir -p ~/upload && unzip -o ~/public.zip -d ~/upload
```
Pastikan isi `~/upload` langsung berupa folder seperti `category`, `products`, dan seterusnya
(kalau ada folder `public` di dalamnya, pakai `~/upload/public/*` di perintah berikut):
```bash
gcloud storage cp -r ~/upload/* gs://$BUCKET/public/
```
Setelah selesai, hapus salinan data pelanggan:
```bash
rm -rf ~/data.sql ~/public.zip ~/upload
```

Bila impor gagal, kirim pesan errornya (tanpa data pelanggan).

**Tidak punya database lama?** Jangan jalankan `db:seed` sembarangan: seeder membuat akun contoh
dengan password yang mudah ditebak, dan perlu paket pengembangan yang tidak ada di image ini.

## 8. Bangun image

```bash
gcloud artifacts repositories create smartjasa --repository-format=docker --location=$REGION
```
```bash
gcloud builds submit --tag $IMAGE
```
Bila muncul error izin pada Cloud Build, beri role `Cloud Build Service Account` ke service account
`NOMOR_PROJECT-compute@developer.gserviceaccount.com` di menu IAM, lalu ulangi.

## 9. Konfigurasi

```bash
cp deploy/env.yaml.example deploy/env.yaml && sed -i "s/PROJECT_ID/$PROJECT_ID/g" deploy/env.yaml
```
```bash
cloudshell edit deploy/env.yaml
```
Isi `DB_HOST` dan `DB_USERNAME` sesuai layar Connect TiDB, lalu bagian email. Password email disimpan terpisah (lewati bila belum pakai email):
```bash
read -s -p "Password SMTP: " MAILPASS; echo
printf '%s' "$MAILPASS" | gcloud secrets create smartjasa-mail-password --data-file=-; unset MAILPASS
gcloud secrets add-iam-policy-binding smartjasa-mail-password --member=serviceAccount:$SA --role=roles/secretmanager.secretAccessor
```

```bash
export SECRETS=APP_KEY=smartjasa-app-key:latest,JWT_SECRET=smartjasa-jwt-secret:latest,DB_PASSWORD=smartjasa-db-password:latest
```
Bila membuat password SMTP di atas, tambahkan juga:
```bash
export SECRETS=$SECRETS,MAIL_PASSWORD=smartjasa-mail-password:latest
```

## 10. Migrasi database

Menambah tabel `sessions`, `cache`, `cache_locks` (dan migrasi lain yang belum jalan).

```bash
gcloud run jobs deploy smartjasa-migrate --image=$IMAGE --region=$REGION --service-account=$SA --env-vars-file=deploy/env.yaml --set-secrets=$SECRETS --command=php --args=artisan,migrate,--force --execute-now --wait
```

## 11. Jalankan aplikasi di Cloud Run

```bash
gcloud run deploy smartjasa-pos --image=$IMAGE --region=$REGION --service-account=$SA --allow-unauthenticated --execution-environment=gen2 --memory=512Mi --concurrency=20 --max-instances=3 --env-vars-file=deploy/env.yaml --set-secrets=$SECRETS --add-volume='mount-path=/var/www/html/storage/app,type=cloud-storage,bucket='$BUCKET',mount-options="uid=33;gid=33;implicit-dirs"'
```

## 12. Firebase Hosting

1. Buka https://console.firebase.google.com → **Add project** → pilih project Google Cloud yang sama.
2. Di Cloud Shell:
```bash
firebase login --no-localhost
```
```bash
firebase deploy --only hosting --project $PROJECT_ID
```
3. Buka `https://PROJECT_ID.web.app`. Bila alamat yang diberikan Firebase berbeda, perbarui `APP_URL`
   (perintah di bawah).
4. Domain sendiri: Firebase Console → Hosting → **Add custom domain**, ikuti petunjuk DNS. Setelah aktif:
```bash
gcloud run services update smartjasa-pos --region=$REGION --update-env-vars=APP_URL=https://domainanda.com
```
Ubah juga `APP_URL` di `deploy/env.yaml`, supaya tidak tertimpa saat deploy berikutnya.

## 13. Periksa

- [ ] Login, buka POS, buat satu transaksi tunai. Cek stok, laporan, pembelian, dan retur juga (TiDB belum diuji).
- [ ] Unggah gambar produk, lalu muat ulang halaman.
- [ ] **Ganti password semua akun**, terutama super admin dan akun contoh.
- [ ] Coba login dari aplikasi mobile (bila dipakai).
- [ ] Arahkan webhook/callback payment gateway ke domain baru.

Log error: Cloud Console → Cloud Run → smartjasa-pos → **Logs**.

## Backup database

Lakukan minimal seminggu sekali: TiDB console → instance → **Data** → **Import** → **Export Data to** →
**Local File**, format SQL. File diunduh dengan perintah `ticloud` yang ditampilkan di detail tugas
(perlu TiDB Cloud CLI) dan harus diambil dalam 2 hari. Simpan di luar TiDB.

## Memperbarui aplikasi

```bash
git pull
gcloud builds submit --tag $IMAGE
gcloud run jobs update smartjasa-migrate --image=$IMAGE --region=$REGION && gcloud run jobs execute smartjasa-migrate --region=$REGION --wait
gcloud run services update smartjasa-pos --image=$IMAGE --region=$REGION
```

## Yang berbeda dari cPanel

- Pengaturan email dan zona waktu diubah di `deploy/env.yaml`, bukan dari menu aplikasi.
- Hanya cookie `__session` yang diteruskan Firebase Hosting, jadi "ingat saya" tidak berlaku.
- Permintaan yang lebih lama dari 60 detik diputus oleh Firebase Hosting.
- Ukuran unggahan maksimal 20 MB.
- File bahasa disimpan di bucket. Terjemahan baru dari pembaruan kode tidak otomatis tergabung.
- Tombol backup database di aplikasi kemungkinan gagal dengan TiDB; pakai cara di bagian Backup.
- Laravel 10 dan paket-paket lama masih perlu diperbarui; pemindahan hosting tidak mengubahnya.
