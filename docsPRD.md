# PRD Portal Institusi Politeknik Negeri Banjarmasin

## 1. Latar belakang dan tujuan
Portal profil resmi Politeknik Negeri Banjarmasin sebagai pusat informasi publik bagi calon mahasiswa, mahasiswa, orang tua, dan mitra industri, yang seluruh kontennya dikelola secara terpusat oleh admin dan editor.

## 2. Pengguna
- Pengunjung: calon mahasiswa, mahasiswa, orang tua, mitra industri
- Editor: mengelola berita dan pengumuman
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik
Beranda (hero slider, sambutan direktur/pimpinan, berita, pengumuman, testimoni), profil (visi-misi), program studi, fasilitas, prestasi dan karya mahasiswa (filter berdasarkan tahun dan tingkat), detail dan pencarian berita, serta footer berisi tautan sistem informasi.

## 4. Fitur admin
Login, dashboard, CRUD: hero slider, sambutan, visi-misi, berita, pengumuman, program studi, fasilitas, testimoni, prestasi dan karya mahasiswa, tautan, pengguna.

## 5. Hak akses
Admin: semua modul. Editor: hanya berita dan pengumuman.

## 6. Data
users, posts, pages, study_programs, facilities, hero_slides, testimonials, achievements, site_links

## 7. Kebutuhan non-fungsional
Responsif, validasi di server, CSRF, hash password, paginasi, slug unik.

## 8. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal).
Kode harus portabel ke PostgreSQL: pakai Eloquent, hindari SQL khusus MySQL.

## 9. Di luar lingkup
PMB online, SIAKAD, pembayaran.

## 10. Kriteria selesai
- Konten yang disimpan admin tampil di halaman publik
- Prestasi atau karya mahasiswa yang ditambahkan admin tampil di halaman publik dan dapat difilter berdasarkan tahun atau tingkat
- Hasil pencarian berita menampilkan artikel yang cocok dengan kata kunci di halaman publik
- Editor ditolak (403) saat membuka manajemen pengguna maupun modul selain berita dan pengumuman
- Tampilan rapi pada lebar 360 px dan 1366 px