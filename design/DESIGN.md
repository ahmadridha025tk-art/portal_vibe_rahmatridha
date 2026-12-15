# Design System — Portal Institusi Politeknik Negeri Banjarmasin (Poliban)

Sumber: Proyek Stitch `Portal_Institusi_Politeknik_Negeri_Banjarmasin` (`projects/4520609527814898229`), Design System **Poliban Academic Editorial** (`Portal Poliban — Design System`).

## Ringkasan Visual

Portal Institusi Politeknik Negeri Banjarmasin (Poliban) menggunakan gaya **Corporate / Modern Editorial**: permukaan terang yang bersih, hierarki tipografi yang jelas antara judul serif klasik (*Bodoni Moda*) dan teks antarmuka sans-serif yang presisi (*Instrument Sans*), serta panel membulat modern dengan bayangan ambient lembut.

- **Bahasa**: Bahasa Indonesia baku, resmi, hangat, dan informatif.
- **Tata Letak**: Desktop *Fixed-Max-Width Grid* 12 kolom (`max-width: 1280px` / `max-w-7xl`) agar optimal pada viewport `1366px`; seluler *Fluid Grid* 1 kolom (`360px`–`640px`).

---

## 1. Warna (Colors)

Palet utama menggunakan **Biru Kobalt** (`#005590` / `#006EB8`) sebagai identitas institusional, dipadukan dengan **Amber Hangat** (`#825500` / `#FFC16A` / `#FDBF68`) sebagai aksen sekunder untuk sorotan pengumuman, lencana prestasi, dan ajakan bertindak.

### Aksen & Status Global

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `accent` | `#FDBF68` | Aksen sorotan kuning emas hangat |
| `on-accent` | `#291800` | Teks di atas warna `accent` |
| `success` | `#146C2E` | Status berhasil / akreditasi |
| `on-success` | `#FFFFFF` | Teks di atas `success` |

### Mode Terang (Light Mode — Default Portal)

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `light-primary` | `#005590` | Warna utama navbar, tombol aksi utama, tautan aktif |
| `light-on-primary` | `#FFFFFF` | Teks/ikon di atas `light-primary` |
| `light-primary-container` | `#006EB8` | State hover tombol utama / kontainer primer |
| `light-on-primary-container` | `#E2EDFF` | Teks/ikon di atas `light-primary-container` |
| `light-secondary` | `#825500` | Aksen sekunder (label/penanda penting) |
| `light-on-secondary` | `#FFFFFF` | Teks di atas `light-secondary` |
| `light-secondary-container` | `#FFC16A` | Latar badge pengumuman / sorotan prestasi |
| `light-on-secondary-container` | `#774D00` | Teks di atas `light-secondary-container` |
| `light-tertiary` | `#666000` | Aksen tersier |
| `light-on-tertiary` | `#FFFFFF` | Teks di atas `light-tertiary` |
| `light-tertiary-container` | `#B8AE00` | Kontainer tersier |
| `light-on-tertiary-container` | `#454100` | Teks di atas `light-tertiary-container` |
| `light-error` | `#BA1A1A` | Status galat / validasi |
| `light-on-error` | `#FFFFFF` | Teks di atas `light-error` |
| `light-error-container` | `#FFDAD6` | Latar pesan galat |
| `light-on-error-container` | `#93000A` | Teks di atas `light-error-container` |
| `light-background` | `#FEF7FF` | Latar belakang utama halaman |
| `light-on-background` | `#211142` | Teks utama di atas `light-background` |
| `light-surface` | `#FEF7FF` | Permukaan dasar |
| `light-surface-dim` | `#E2D3FF` | Permukaan redup |
| `light-surface-bright` | `#FEF7FF` | Permukaan terang |
| `light-surface-container-lowest` | `#FFFFFF` | Latar kartu, navbar, form, dan tabel |
| `light-surface-container-low` | `#F9F1FF` | Latar bagian bernuansa lembut |
| `light-surface-container` | `#F4EAFF` | Kontainer permukaan standar |
| `light-surface-container-high` | `#EFE3FF` | Kontainer permukaan tinggi |
| `light-surface-container-highest` | `#EADDFF` | Kontainer permukaan tertinggi |
| `light-on-surface` | `#211142` | Teks utama di atas permukaan |
| `light-surface-variant` | `#DCE3EF` | Latar hover sekunder / placeholder media |
| `light-on-surface-variant` | `#404751` | Teks sekunder, metadata, deskripsi |
| `light-outline` | `#717782` | Garis tepi tegas |
| `light-outline-variant` | `#C0C7D3` | Garis pemisah tipis (`1px`) kartu & tabel |
| `light-inverse-surface` | `#362858` | Permukaan kontras gelap (mis. hero/footer) |
| `light-inverse-on-surface` | `#F6EDFF` | Teks di atas `light-inverse-surface` |
| `light-inverse-primary` | `#9ECAFF` | Tautan/aksen di atas permukaan gelap |
| `light-shadow` | `#000000` | Warna bayangan ambient |
| `light-scrim` | `#000000` | Overlay gelap (*scrim*) |

### Mode Gelap (Dark Mode — Token Referensi)

| Token | Hex | Token | Hex |
| :--- | :--- | :--- | :--- |
| `dark-primary` | `#9ECAFF` | `dark-on-primary` | `#003258` |
| `dark-primary-container` | `#006EB8` | `dark-on-primary-container` | `#E2EDFF` |
| `dark-secondary` | `#F9BB65` | `dark-on-secondary` | `#452B00` |
| `dark-secondary-container` | `#825500` | `dark-on-secondary-container` | `#FFD195` |
| `dark-tertiary` | `#D5CA00` | `dark-on-tertiary` | `#353200` |
| `dark-error` | `#FFB4AB` | `dark-on-error` | `#690005` |
| `dark-background` / `dark-surface` | `#19083A` | `dark-on-background` / `dark-on-surface` | `#EADDFF` |
| `dark-surface-container-lowest` | `#130235` | `dark-surface-container-low` | `#211142` |
| `dark-surface-container` | `#251646` | `dark-surface-container-high` | `#302151` |
| `dark-surface-container-highest` | `#3B2C5D` | `dark-surface-variant` | `#404751` |
| `dark-on-surface-variant` | `#C0C7D3` | `dark-outline` / `dark-outline-variant` | `#8A919C` / `#404751` |

---

## 2. Tipografi (Typography)

Sistem tipografi memadukan tiga keluarga font Google Fonts:
1. **Bodoni Moda** (`font-display`, `font-headline`): Judul utama (*display* dan *headline*) untuk wibawa editorial akademik.
2. **Instrument Sans** (`font-title`, `font-body`, `font-label`): Teks antarmuka, navigasi, paragraf berita, dan label tombol/formulir.
3. **Source Code Pro** (`font-mono`): Kode program studi, tahun angkatan, dan angka statistik (`tabular-nums`).

| Token | Font Family | Size | Weight | Line Height | Letter Spacing |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Bodoni Moda | `48px` | `700` | `54px` | `-0.5px` |
| `display-lg-mobile` | Bodoni Moda | `32px` | `700` | `38px` | `-0.25px` |
| `headline-lg` | Bodoni Moda | `36px` | `700` | `44px` | `-0.25px` |
| `headline-lg-mobile` | Bodoni Moda | `26px` | `700` | `32px` | `-0.2px` |
| `headline-md` | Bodoni Moda | `28px` | `600` | `34px` | `-0.15px` |
| `headline-sm` | Bodoni Moda | `22px` | `600` | `28px` | `0px` |
| `title-lg` | Instrument Sans | `20px` | `600` | `28px` | `0px` |
| `title-md` | Instrument Sans | `16px` | `600` | `24px` | `0.1px` |
| `body-lg` | Instrument Sans | `16px` | `400` | `24px` | `0px` |
| `body-md` | Instrument Sans | `14px` | `400` | `21px` | `0.1px` |
| `body-sm` | Instrument Sans | `12px` | `400` | `18px` | `0.2px` |
| `label-lg` | Instrument Sans | `14px` | `600` | `20px` | `0.1px` |
| `label-md` | Instrument Sans | `12px` | `600` | `16px` | `0.3px` |
| `label-sm` | Instrument Sans | `11px` | `600` | `14px` | `0.4px` |
| `mono-sm` | Source Code Pro | `12px` | `500` | `16px` | `0.2px` |

**Ikon**: Material Symbols Outlined (`Material+Symbols+Outlined`, weight `100..700`).

---

## 3. Jarak, Bentuk, & Gerak (Spacing, Shapes, & Motion)

### Skala Spasi (Spacing)

Berbasis kelipatan `4px` dan `8px`:

| Token | Nilai | Kegunaan |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Jarak mikro antar elemen rapat |
| `gutter-sm` | `8px` | Jarak internal badge/tombol |
| `gutter-md` | `16px` | Jarak standar antar elemen kartu/form |
| `gutter-lg` | `24px` | Jarak kolom grid & padding kartu (`p-6`) |
| `gutter-xl` | `32px` | Jarak antar blok konten besar |
| `section` | `48px` | Jarak vertikal antar seksi halaman |
| `page-margin` | `24px` | Margin horizontal halaman desktop |

### Radius Sudut (Border Radius)

| Token | Nilai | Kegunaan |
| :--- | :--- | :--- |
| `sm` | `4px` | Elemen kecil / tag |
| `DEFAULT` | `8px` | Tombol, kolom pencarian, input form |
| `md` | `12px` | Panel menengah |
| `lg` | `16px` | Kartu berita, panel utama, bingkai hero slider |
| `xl` | `24px` | Kontainer besar / modal |
| `full` | `9999px` | Badge kategori, chip filter, tombol ikon bulat |

### Transisi & Gerak (Motion)

Menghormati `prefers-reduced-motion`, hanya menganimasikan `transform`, `opacity`, dan warna:
- `state-change`: `120ms`, `0ms` delay, `ease-out` (hover tombol & tautan).
- `surface-enter`: `250ms`, `0ms` delay, `cubic-bezier(0.2, 0, 0, 1)` (slide hero, dropdown).
- `surface-exit`: `150ms`, `0ms` delay, `cubic-bezier(0.3, 0, 1, 1)` (penutupan panel/drawer).

---

## 4. Komponen (Components)

Komponen inti dari Design System Stitch:

1. **Badge (`badge`)**
   - `badge-status`: Pill `rounded-full`, `bg-light-secondary-container text-light-on-secondary-container` (mis. *Pengumuman Penting*).
   - `badge-numeric`: Pill `rounded-full`, `bg-light-primary text-light-on-primary tabular-nums` (mis. *24 Prodi*).
   - `badge-success`: Pill `rounded-full`, `bg-success text-on-success` (mis. *Akreditasi Baik Sekali*).
   - `badge-dot`: Indikator titik `w-2.5 h-2.5 rounded-full bg-light-primary`.

2. **Button (`button`)**
   - `button-primary`: `px-5 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container`, durasi `state-change`.
   - `button-secondary`: `px-5 py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant hover:bg-light-surface-variant`.
   - `button-primary-disabled`: `bg-light-surface-variant text-light-on-surface-variant opacity-60 cursor-not-allowed`.
   - `button-icon`: Tombol bulat `w-10 h-10 rounded-full border border-light-outline-variant` dengan ikon Material Symbols.
   - `button-with-icon`: Tombol primer dengan ikon di sebelah kiri teks.

3. **Card (`card`)**
   - `card-elevated`: `bg-light-surface-container-lowest rounded-lg border border-light-outline-variant p-6 shadow-sm`.
   - `card-action`: Kartu dengan header, body, dan footer berbatas `border-t border-light-outline-variant` + tautan aksi berikon panah.
   - `card-interactive`: Kartu berita bertautan (`<a>`) dengan rasio gambar `aspect-video` (`16:9`), `overflow-hidden`, dan efek hover `hover:border-light-primary`.

4. **Searchbar (`searchbar`)**
   - `searchbar-standard`: Form pencarian `role="search"` dengan input tanpa border dan tombol submit primer berikon `search`.

5. **Typography (`typography`)**
   - `typography-display`: `h1` dengan `font-display text-display-lg text-balance`.
   - `typography-body`: `p` dengan `font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose`.
   - `typography-label`: `span` dengan `font-label text-label-md text-light-on-surface-variant`.

6. **Pola Tata Letak Halaman**:
   - **Publik**: Top Utility Bar (`bg-light-primary`), Sticky Header Navbar (`bg-light-surface-container-lowest`), Hero Slider + Panel Pengumuman (grid asimetris 8:4), Sambutan Pimpinan, Berita, Program Studi, Fasilitas, Prestasi & Karya, Testimoni, dan Footer Tautan Sistem Informasi.
   - **Admin**: Halaman Login terpusat, Layout Dashboard dengan Sidebar tetap di kiri + area konten utama (kartu metrik, tabel data berbatas `outline-variant`, dan formulir CRUD).

---

## 5. Daftar Halaman Tersimpan (`design/`)

| Berkas HTML | Tangkapan Layar | Judul Halaman Stitch | Dimensi |
| :--- | :--- | :--- | :--- |
| [01-beranda-publik.html](01-beranda-publik.html) | [01-beranda-publik.png](01-beranda-publik.png) | Beranda Publik — Portal Poliban | 1280 × 3432 |
| [02-detail-beranda-pencarian-berita.html](02-detail-beranda-pencarian-berita.html) | [02-detail-beranda-pencarian-berita.png](02-detail-beranda-pencarian-berita.png) | Detail Beranda & Pencarian Berita — Portal Poliban | 1280 × 1883 |
| [03-daftar-prestasi-karya.html](03-daftar-prestasi-karya.html) | [03-daftar-prestasi-karya.png](03-daftar-prestasi-karya.png) | Daftar Prestasi & Karya Mahasiswa — Portal Poliban | 1280 × 1858 |
| [04-login-admin.html](04-login-admin.html) | [04-login-admin.png](04-login-admin.png) | Login Admin — Portal Poliban | 1280 × 1024 |
| [05-dashboard-admin.html](05-dashboard-admin.html) | [05-dashboard-admin.png](05-dashboard-admin.png) | Dashboard Admin — Portal Poliban | 1280 × 1024 |
| [06-kelola-berita-admin.html](06-kelola-berita-admin.html) | [06-kelola-berita-admin.png](06-kelola-berita-admin.png) | Kelola Berita Admin — Portal Poliban | 1280 × 1337 |
| [07-kelola-pengguna-hak-akses.html](07-kelola-pengguna-hak-akses.html) | [07-kelola-pengguna-hak-akses.png](07-kelola-pengguna-hak-akses.png) | Kelola Pengguna & Hak Akses — Portal Poliban | 1280 × 1024 |
| [08-profil-program-studi.html](08-profil-program-studi.html) | [08-profil-program-studi.png](08-profil-program-studi.png) | Profil & Program Studi — Portal Poliban | 1280 × 1937 |
| [09-kelola-prestasi-karya-admin.html](09-kelola-prestasi-karya-admin.html) | [09-kelola-prestasi-karya-admin.png](09-kelola-prestasi-karya-admin.png) | Kelola Prestasi & Karya Admin — Portal Poliban | 1280 × 1187 |
