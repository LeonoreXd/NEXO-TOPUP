# NexoTopup (Laravel 11/12 · PHP 8.2+ · MySQL)

> Developer: **LeonoreMods**
> Design: **Full Manga Edition**

## Cara pakai (HP-only, via GitHub)
1. Upload isi ZIP ini ke repo GitHub baru.
2. Tab Actions → "Build Full Laravel TopUp" → Run workflow.
3. Download artifact `topup-siap-pakai` → ZIP Laravel lengkap (dengan vendor).
4. Upload ke hosting, point domain ke folder `public/`, edit `.env` (DB), lalu jalankan:
   `php artisan migrate --seed --force`  (atau import via terminal hosting)

## Alternatif: server/proot
`bash install.sh`

## Login admin default
admin@topup.test / admin123 → langsung ganti di Admin → Pengguna.

## Setelah login admin
- Admin → Konfigurasi: isi Digiflazz, ApiGames, Tripay, WhatsApp, diskon level, markup.
- Webhook Tripay:    https://DOMAIN/callback/tripay
- Webhook Digiflazz: https://DOMAIN/callback/digiflazz
- Admin → Games: isi kolom `brand` (sesuai brand Digiflazz) lalu klik Import untuk tarik produk + markup.

## Catatan jujur
- Belum ditest dengan API asli (butuh akun Digiflazz/Tripay/ApiGames kamu). Cek endpoint ApiGames
  (`HomeController@validateId`) sesuai dokumentasi akunmu.
- "Cek mutasi OVO/GoPay" TIDAK ada (butuh layanan mutasi pihak ketiga). Pakai Tripay otomatis
  atau metode MANUAL + konfirmasi admin (ubah status pesanan → paid).
- Order manual yang dikonfirmasi admin hanya mengubah status; kirim ke Digiflazz otomatis hanya
  untuk Tripay & Saldo.
