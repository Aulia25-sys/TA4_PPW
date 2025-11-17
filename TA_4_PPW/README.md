### TUGAS AKHIR JUDUL 4 ###

# Sistem Manajemen Kontak #

## Deskripsi Sistem Tugas Akhir ##
Sistem ini dikembangkan sebagai komponen mandatori untuk penyelesaian Tugas Akhir (TA4) mata kuliah pemrograman web. Program ini berfungsi sebagai Sistem Manajemen Kontak dasar yang dirancang untuk mendemonstrasikan implementasi operasi CRUD (Create, Read, Update, Delete).

Secara teknis, sistem ini memanfaatkan PHP Sessions sebagai mekanisme penyimpanan data yang bersifat sementara (non-persisten), bukan database relasional. Antarmuka pengguna (User Interface) di-styling secara eksklusif menggunakan framework Tailwind CSS untuk menghasilkan tampilan yang terstruktur dan bersih, dengan skema warna dominan Teal/Tosca yang solid.


## Fungsionalitas Utama ##
Sistem ini dilengkapi dengan fungsionalitas inti yang diperlukan untuk manajemen data kontak:

- Tambah Data (Create): Menyediakan form input untuk merekam data kontak baru (Nama, Nomor Telepon, dan Email).

- Lihat Data (Read): Seluruh data kontak yang tersimpan akan disajikan dalam format tabel dinamis pada halaman utama.

- Ubah Data (Update): Fungsi edit memungkinkan modifikasi data kontak yang sudah ada.

- Hapus Data (Delete): Memfasilitasi penghapusan permanen data kontak dari daftar.

- Pemberitahuan (Flash Message): Sebuah mekanisme flash message diimplementasikan untuk memberikan umpan balik langsung kepada pengguna mengenai keberhasilan setiap operasi CRUD.

## Komponen Teknis ##
Seluruh logika program dan presentasi disatukan dalam satu file bernama TA4.php dan bergantung pada tiga komponen teknis utama:

1. PHP Murni
Berperan sebagai lingkungan eksekusi utama yang menangani semua logika server-side. Ini mencakup pemrosesan request (GET/POST), validasi input, dan eksekusi perintah CRUD.

2. Tailwind CSS
Digunakan untuk kebutuhan styling dan layout. Integrasi dilakukan melalui Content Delivery Network (CDN), memanfaatkan utility class Tailwind untuk menjamin desain yang konsisten dan responsif.

3. Manajemen Sesi (PHP Sessions)
Manajemen sesi adalah inti dari sistem penyimpanan data ini. Sesi digunakan untuk mempertahankan status dan data kontak di antara permintaan halaman (page requests):

- Inisialisasi (session_start()): Fungsi ini dipanggil di awal setiap pemuatan halaman untuk memulai atau melanjutkan sesi pengguna.

- Penyimpanan Data Kontak: Data kontak disimpan dalam array superglobal $ _SESSION['kontak']. Setiap operasi CRUD (Tambah, Edit, Hapus) memanipulasi array ini secara langsung.

- Pengelolaan Pesan Flash: Pesan keberhasilan operasi disimpan sementara dalam variabel sesi (misalnya $ _SESSION['success_message']) sebelum redirect (POST-Redirect-GET Pattern). Pesan ini dihapus (unset()) setelah ditampilkan di halaman berikutnya untuk mencegahnya muncul berulang kali.

- Sifat Data: Data yang tersimpan melalui sesi bersifat sementara (non-persisten). Data ini akan hilang setelah waktu sesi habis atau ketika pengguna menutup browser (menghancurkan sesi).


## Tampilan Sistem ##

### Mengubah data kontak ###
<img width="647" height="366" alt="image" src="https://github.com/user-attachments/assets/ec7abc63-7891-42f2-b8e4-3fa4a4067449" />

### Sistem  Berhasil  ditambahkan  ###
<img width="658" height="609" alt="image" src="https://github.com/user-attachments/assets/40bdd3ab-ea43-462b-93c5-aa06ca1e2fb6" />

### Nomor Telepon Salah Format ###
<img width="639" height="598" alt="image" src="https://github.com/user-attachments/assets/7448628f-c280-4273-8d64-3d81b5587080" />

### Menghapus Kontak ###
<img width="687" height="670" alt="image" src="https://github.com/user-attachments/assets/1ecc7c45-a512-41e7-b229-2d4775511903" />


