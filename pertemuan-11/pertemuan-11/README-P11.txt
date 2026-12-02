P11 - PEMENUHAN / SERAH TERIMA OBJEK TRANSAKSI

Artefak P11 ditambahkan secara kumulatif ke workspace dpwl-2522500006.

File baru:
- application/models/SerahTerima_model.php
- application/controllers/SerahTerima_controller.php
- application/views/admin/serah_terima.php
- application/views/admin/serah_terima_detail.php

File yang diperbarui:
- application/config/routes.php
- application/views/templates/sidebar.php

Route:
- /admin/serah-terima
- /admin/serah-terima/detail/{kode_sewa_dengan_slash_diganti_tilde}
- /admin/serah-terima/proses/{kode_sewa_dengan_slash_diganti_tilde}

Persyaratan database sesuai modul:
- t_sewa.status_sewa dan t_sewa.wkt_ambil tersedia.
- t_penyewa.ft_ktp dan t_penyewa.ft_sim_a tersedia.
- tabel t_pilih, t_mobil, t_bayar tersedia dengan kolom yang dipakai model.
- satu pembayaran DP untuk transaksi, dengan jns_byr='dp' dan sttus_byr='valid'.
- transaksi berstatus 'disetujui' sebelum serah terima.

Tidak ada tabel atau kolom baru yang dibuat. Model menggunakan koneksi global $db dari aplikasi.
Unggahan dokumen disimpan di uploads/penyewa/ dan dibatasi JPEG/PNG/WEBP maksimal 5 MB.
Proses berhasil mencatat waktu aktual ke t_sewa.wkt_ambil dan mengubah status_sewa menjadi 'aktif'.
Status unit kendaraan tidak diubah, sesuai ketentuan modul.

PENGUJIAN:
Pemeriksaan sintaks PHP dilakukan pada file P11. Pengujian fungsional harus dilakukan di Laragon dengan database pengguna, karena database tidak disertakan dalam ZIP.

URL pengujian:
http://localhost/dpwl-2522500006/admin/serah-terima
