# Arjuntech Disable All Updates

Plugin WordPress ringan untuk mematikan seluruh mekanisme update (core, plugin, dan tema). Cocok untuk instalasi yang sudah banyak kustomisasi sehingga perubahan otomatis berpotensi merusak fungsionalitas.

## Fitur
- Menonaktifkan pengecekan dan notifikasi update WordPress core.
- Menonaktifkan pengecekan, notifikasi, dan auto-update plugin.
- Menonaktifkan pengecekan, notifikasi, dan auto-update tema.
- Menyembunyikan badge angka update di menu admin serta tombol update di UI.
- Tidak ada panggilan ke server eksternal; hanya menggunakan hook dan filter bawaan WordPress.

## Instalasi
1. Salin folder `arjuntech-disable-updates` ke direktori `wp-content/plugins/`.
2. Masuk ke **Dashboard > Plugins** dan aktifkan **Arjuntech Disable All Updates**.
3. Tidak ada pengaturan tambahan — efek langsung aktif setelah plugin diaktifkan.

## Catatan & Peringatan
- Menonaktifkan update dapat meningkatkan risiko keamanan jika tidak disertai pemantauan manual.
- Gunakan hanya bila Anda memahami konsekuensinya dan memiliki proses update terkontrol.
- Tidak disarankan untuk situs yang harus selalu mengikuti patch keamanan terbaru.

## Kompatibilitas
- WordPress: 5.0+
- PHP: 7.0+

## Development
- Prefix namespace: `arjuntech_` untuk menghindari bentrok dengan plugin lain.
- Tidak mengubah file core; seluruh logika melalui hook/filters.
- Kode utama: `arjuntech-disable-updates.php`.

## Lisensi
GPL-2.0-or-later. Lihat `LICENSE` jika tersedia.
