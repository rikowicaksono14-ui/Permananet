# Permana Net — paket integrasi dashboard (database aktual)

Paket ini disesuaikan dengan struktur database `permananet` yang diperlihatkan melalui phpMyAdmin pada 18 Desember 2026. Nama tabel yang dipakai aplikasi adalah `users`, `pelanggan`, `laporan_gangguan`, `penugasan`, `tindak_lanjut`, `riwayat`, dan `notifikasi`.

## PENTING SEBELUM MEMASANG

1. Hentikan dulu perubahan pada folder proyek dan buat salinan cadangan `C:\xampp\htdocs\permananet`.
2. Di phpMyAdmin, ekspor database `permananet` sebagai cadangan.
3. Ekstrak ZIP ini. Di dalamnya terdapat folder `permananet - Copy`.
4. Salin isi folder tersebut ke `C:\xampp\htdocs\permananet`, lalu pilih **Replace** untuk file yang sama.
5. Jangan impor `database.sql` ke database lama dan jangan jalankan ulang migrasi kolom `aktif`. Database yang sedang dipakai sudah memiliki tabel/kolomnya sendiri; file backend pada paket ini sudah disesuaikan dengan nama kolom aktual tersebut.
6. Pastikan Apache dan MySQL aktif, lalu buka `http://localhost/permananet/login.php` dan tekan `Ctrl + F5` setelah login.

## Mode password

Mode demo lokal menggunakan password teks biasa, sesuai permintaan pemilik proyek. Login membandingkan password langsung dengan kolom `users.password`; pembuatan akun baru juga menyimpan teks biasa. Mode ini hanya untuk XAMPP lokal, bukan server publik.

## Alur yang dihubungkan

### NOC
- Dashboard NOC dan Laporan Gangguan: membaca tiket dari `laporan_gangguan`.
- Penugasan teknisi: menyimpan petugas pada `penugasan` dan memperbarui `laporan_gangguan.teknisi_id` serta status tiket.
- Tindak Lanjut: menyimpan catatan NOC ke `tindak_lanjut`, mencatat kronologi ke `riwayat`, dan mengirim notifikasi ke pelanggan/teknisi terkait.
- Riwayat: membaca `riwayat`.
- Notifikasi: membaca `notifikasi` berdasarkan akun NOC.
- Manajemen User: membuat akun pada `users`; akun pelanggan juga mendapat profil dasar pada `pelanggan`.

### Teknisi
- Tugas Penanganan: hanya menampilkan tiket yang ditugaskan ke ID teknisi yang sedang login.
- Input Tindak Lanjut: menyimpan tindakan dan status sebelum/sesudah pada `tindak_lanjut`, memperbarui status laporan dan penugasan.
- Riwayat Perbaikan: membaca kronologi laporan yang ditugaskan.
- Notifikasi Tugas: membaca notifikasi berdasarkan akun teknisi.

### Pelanggan
- Status Layanan Saya: membaca profil dari `pelanggan`.
- Buat Laporan Gangguan: membuat tiket pada `laporan_gangguan`, mencatat riwayat, dan memberi notifikasi kepada NOC serta pelanggan.
- Riwayat Laporan Saya: hanya menampilkan tiket milik akun pelanggan tersebut.
- Notifikasi: membaca notifikasi berdasarkan akun pelanggan.

Notifikasi dashboard diperbarui dengan polling setiap 3 detik (near-real-time), bukan WebSocket/push notification.

## Urutan uji fungsi setelah pemasangan

1. Login NOC, buka Manajemen User, buat akun teknisi dan pelanggan. Keduanya harus muncul pada tabel setelah refresh.
2. Login sebagai pelanggan, buat laporan gangguan. Laporan harus muncul pada NOC dan notifikasi NOC bertambah.
3. Login NOC, tugaskan laporan ke teknisi. Tiket harus muncul pada Tugas Penanganan teknisi dan notifikasi tugas.
4. Login teknisi, kirim tindak lanjut dengan status Diproses. Catatan dan status harus terlihat pada NOC dan pelanggan.
5. Kirim tindak lanjut dengan status Selesai. Status laporan dan penugasan harus berubah menjadi Selesai; riwayat dan notifikasi harus tercatat.
6. Uji Tindak Lanjut NOC dan tandai notifikasi telah dibaca pada setiap role.

Catatan: pemeriksaan sintaks PHP/JavaScript dilakukan pada paket ini. Pengujian integrasi langsung ke server MySQL lokal pengguna tetap harus dilakukan melalui urutan uji di atas karena saya tidak dapat mengakses XAMPP di komputer pengguna.


## Pengaturan profil dashboard (tanpa perubahan skema database)
- NOC mengelola profil melalui tombol Edit pada Manajemen User.
- Detail pelanggan disimpan pada tabel `pelanggan` yang sudah tersedia.
- Detail NOC/teknisi disimpan sebagai JSON di `storage/profiles/`.
- Pastikan folder `storage/profiles` dapat ditulis oleh PHP/XAMPP.
- Tidak ada migrasi SQL atau perubahan `database.sql` pada paket ini.
