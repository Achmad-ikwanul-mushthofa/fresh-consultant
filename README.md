# Fresh Consultant

Tema WordPress buat lihat jadwal pelatihan, cari program yang cocok, dan kirim pendaftaran. Data pelatihan dan pendaftaran tersimpan di WordPress.

## Cara pasang

1. Taruh folder `fresh-consultant` di `wp-content/themes/`.
2. Buka **Tampilan → Tema**, lalu aktifkan **Fresh Consultant**.
3. Tambahkan program dari menu **Pelatihan**. Isi judul, deskripsi, foto, jadwal, lokasi, dan jenis sertifikasi. Klik **Publikasikan** supaya program muncul di katalog dan bisa dipilih saat mendaftar.
4. Kalau halaman detail masih 404, buka **Pengaturan → Permalink** lalu klik **Simpan Perubahan**.
5. Kalau mau mengganti susunan menu, atur **Primary Menu** dan **Footer Menu** dari **Tampilan → Menu**.

CSS dan JavaScript hasil build sudah ada di `assets/dist/`. Kalau mengubah file di `src/`, jalankan ini dari folder tema dengan Node.js 24.

```sh
npm ci
npm run build
```

## Cara coba

- Di beranda, cari program atau buka **Filter**. Hasilnya mengikuti data di WordPress. Katalognya bisa memuat sampai empat kartu per baris kalau ruangnya cukup.
- Klik satu kartu lalu pilih **Daftar pelatihan**. Programnya langsung terpilih. Isi jumlah peserta, perusahaan, dan kontak, lalu periksa datanya sebelum dikirim. Nomor referensi muncul setelah pengajuan tersimpan. Admin bisa membacanya dari menu **Pendaftaran**.
- Coba kirim isian kosong atau isi email dengan format yang salah untuk melihat pesan validasinya.
- Klik **Gelap** atau **Terang** di navbar. Situs mengikuti pengaturan perangkat sebelum ada pilihan, lalu mengingat mode yang dipilih di browser. Animasi teks mengikuti pengaturan **Kurangi gerakan** pada perangkat.

Untuk mengisi kurikulum, tulis satu modul per baris. Gunakan `## Nama kelompok` kalau ingin membagi modul menjadi beberapa kelompok. Isi persyaratan dan fasilitas dengan satu poin per baris juga.

## Yang berubah

- Navbar menyatu dengan foto di bagian atas beranda. Saat halaman mulai digulir, latar navbar muncul supaya menu tetap gampang dibaca.
- Judul bagian bergerak pelan saat masuk dan keluar dari area layar. Kartu dibuat lebih pendek. Ikon di menu, pencarian, kartu, dan kontak memakai satu set ikon Lucide.
- Mode gelap dan terang berlaku di beranda, detail pelatihan, formulir, dan halaman perusahaan.
- Pilihan pelatihan di formulir berasal dari program publik yang ada di katalog. Server memeriksa ulang pilihan dan isian sebelum menyimpan pengajuan.

## Referensi

- Arup jadi referensi untuk memberi ruang pada foto dan membuat judul utama langsung kelihatan. [Beranda Arup](https://www.arup.com/)
- Vitra jadi referensi untuk susunan katalog yang rapi dan gampang dipindai. [Katalog Vitra](https://www.vitra.com/en-us/product)
- Alamat, telepon, dan email di halaman kontak mengikuti informasi perusahaan. [Fresh Consultant](https://freshconsultant.co.id/)
- Ikon berasal dari [Lucide](https://lucide.dev/icons/). Lisensinya ada di `inc/lucide-LICENSE.txt`.

## Bantuan AI

Arah tampilan yang saya pilih adalah navbar yang menyatu dengan foto, kartu yang ringkas, serta animasi yang ringan. Prioritas fungsinya adalah pendaftaran dari katalog dan pesan yang jelas kalau ada isian yang salah. Saya memakai Codex untuk membantu mengubah tema, menulis dan merapikan kode, serta menguji tampilan dan formulir di WordPress lokal. Bagian **Yang berubah** mencatat hasil perubahan di proyek.
