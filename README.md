<div align="center">

# 📦 Panel Bot Controller

**Telegram Bot Control Panel** — dashboard web all-in-one untuk mengelola beberapa bot Telegram sekaligus dari satu tempat. Kirim pesan & media, kelola grup/channel/member, pasang command, atur webhook, hingga lacak riwayat aktivitas — tanpa perlu ngoding ulang.

_by [Fynixorstudio](https://github.com/Fynixorstudio)_

[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Telegram Bot API](https://img.shields.io/badge/Telegram%20Bot%20API-Integrated-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://core.telegram.org/bots/api)
[![License](https://img.shields.io/badge/License-MIT-blue?style=for-the-badge)](#-lisensi)

</div>

---

## 👋 Tentang

**Panel Bot Controller** adalah aplikasi web berbasis **PHP native** (tanpa framework) yang memungkinkan kamu mengendalikan bot Telegram dari browser — layaknya dashboard admin. Cukup login, pilih bot aktif, dan semua kontrol tersedia: mulai dari sekadar kirim pesan sampai manajemen channel, grup, command, dan webhook.

Dirancang agar **ringan** (tidak butuh database server, semua data tersimpan sebagai **file JSON**) dan mudah dipindah-pindah. Ada juga varian **single-file HTML** yang bisa berjalan **100% offline tanpa server** — lihat bagian [Mode Offline](#-mode-offline-single-file-html).

## ✨ Fitur Utama

| Kategori | Fitur |
|---|---|
| 🔐 **Autentikasi** | Login multi-user (role `admin` & `user`), password di-hash dengan **bcrypt** |
| 🤖 **Manajemen Bot** | Tambah banyak bot, pilih bot aktif, lihat *bot info* (nama, username, status, jumlah chat) |
| ⚙️ **Pengaturan Bot** | Set *bot settings*, kelola & uji **webhook** langsung dari UI |
| 💬 **Pesan & Media** | Kirim teks (markdown/HTML), foto, video, dokumen, polling/quiz, hingga reaction |
| 👥 **Grup & Channel** | Kelola grup, channel, membership, dan buat **invite link** (dengan kadaluarsa & limit) |
| ⌨️ **Command** | Buat & atur daftar custom command bot |
| 🧩 **Ekstra** | Forum topics, stickers, games, payments — semua via Bot API |
| 🕵️ **User Lookup** | Cek informasi akun pengguna Telegram tertentu |
| 📜 **Log Aktivitas** | Riwayat lengkap aktivitas per user di panel |
| 🎨 **UI Modern** | Sidebar navigasi, theme dark/light, tampilan responsif (desktop & mobile) |

## 📸 Screenshot

<div align="center">

| Desktop | Mobile |
|---|---|
| ![Dashboard Desktop](docs/screenshots/dashboard-desktop.jpg) | ![Dashboard Mobile](docs/screenshots/dashboard-mobile.jpg) |

</div>

## 🧰 Persyaratan Sistem

- **PHP 7.4+** (disarankan PHP 8.x) dengan ekstensi `cURL`, `JSON`, dan `fileinfo` diaktifkan.
- **Web server**: Apache / Nginx / LiteSpeed, atau **PHP built-in server** untuk penggunaan lokal.
- **Akses jaringan keluar** ke `https://api.telegram.org` pada port 443.
- Minimal **PHP 7.4**; penyimpanan **JSON file-based** (tanpa database server).

> ⚠️ **Penting — pembatasan penyedia hosting gratis**
> Beberapa layanan *free hosting* (misalnya **InfinityFree**) secara resmi **memblokir akses ke `api.telegram.org`**, sehingga panel tidak bisa menghubungi Bot API dari server tersebut. Solusinya: gunakan hosting berbayar / VPS yang mengizinkan keluar port 443, atau jalankan panel **lokal** maupun dalam **Mode Offline** (lihat di bawah).

## 🚀 Instalasi & Menjalankan

### Opsi A — PHP Built-in Server (lokal)

```bash
# ekstrak zip, lalu dari dalam folder proyek:
php -S localhost:8000
```

Buka `http://localhost:8000` di browser.

### Opsi B — Shared Hosting / VPS

1. Upload **seluruh isi folder proyek** ke `public_html` (atau subfolder domain).
2. Pastikan PHP 7.4+ dan ekstensi cURL aktif.
3. Buka URL instalasinya di browser.

### Login Pertama

Gunakan akun default berikut, lalu **segera ganti** setelah masuk:

| Field | Nilai |
|---|---|
| **Username** | `YokotoFS` |
| **Password** | `Yokoto87654321` |

> Ganti kredensial lewat menu **Users** (atau **Profile** untuk akun sendiri) agar panel tidak bisa diakses orang lain.

### Menambahkan Bot

1. Buat bot di [@BotFather](https://t.me/BotFather) dan salin **token**-nya.
2. Buka menu **My Bots** → **Tambah Bot** → tempel token → simpan.
3. Pilih bot tersebut sebagai **bot aktif** di menu **Home** / **My Bots**.

> 🔒 Token bot **tidak pernah ditampilkan ulang** di panel setelah disimpan (manajemen bot berbasis ID) demi keamanan.

## 🖥️ Mode Offline (Single-file HTML) BERBAYAR YAK BTW GA FREE KALO HTML TUNGGAL

Selain versi PHP, proyek ini juga tersedia sebagai **satu file `telegram-bot-panel.html`** yang berjalan **100% di sisi klien** — tanpa PHP, tanpa server, tanpa database. Tapi berbayar🗿

- **Cara pakai**: klik dua kali file-nya → langsung terbuka di browser.
- **Login**: gunakan kredensial default yang sama, lalu tambahkan bot lewat menu **Bots**.
- **Penyimpanan**: semua data (login, token bot, riwayat chat) disimpan di **`localStorage` browser** — tidak ada yang dikirim ke server mana pun selain langsung ke Telegram Bot API.
- **Catatan**: karena datanya lokal, tiap browser/profil akan punya data sendiri. Hapus *site data* di pengaturan browser jika lupa password.

## ⚙️ Konfigurasi

Semua pengaturan inti ada di **`config.php`**:

| Konstanta | Keterangan | Default |
|---|---|---|
| `DB_TYPE` | Metode penyimpanan data | `json` |
| `JSON_DB_PATH` | Lokasi folder data | `./data/` |
| `TELEGRAM_API_BASE` | Base URL API Telegram (misal untuk proxy/mirror) | `https://api.telegram.org` |

Data tersimpan di folder **`data/`**:
- `users.json` — akun login (password bcrypt)
- `userdata/<username>/bots.json` — daftar bot per user
- `userdata/<username>/settings.json` — bot aktif & offset `getUpdates`
- `userdata/<username>/logs.json` — log aktivitas
- `userdata/<username>/avatars/` — cache foto profil bot

> Konstanta `TELEGRAM_API_BASE` berguna jika kamu memakai **proxy Bot API** atau mirror domain untuk mengakali jaringan yang memblokir `api.telegram.org`.

## 🔐 Keamanan (Wajib Dibaca)

- Folder **`data/`** dilindungi `.htaccess` (deny access) — **jangan** mengubah atau menghapusnya.
- **Ganti kredensial default** segera setelah instalasi pertama.
- Jangan pernah meng-commit token bot / kredensial asli ke repository publik — tambahkan `data/` ke `.gitignore`.
- Gunakan **HTTPS** di production agar session & token tidak bocor saat transit.
- Hati-hati berbagi akses login: pengguna dengan role `user` dapat melihat/berinteraksi dengan bot yang terdaftar.

## 🛠️ Troubleshooting

| Gejala | Kemungkinan Penyebab & Solusi |
|---|---|
| `Failed to connect to api.telegram.org` | Host memblokir Telegram API (umum di free hosting). Gunakan hosting yang mengizinkan keluar port 443, set `TELEGRAM_API_BASE` ke proxy, atau jalankan lokal / Mode Offline. |
| Bot **tidak menerima** pesan lewat menu Chat | Offset `getUpdates` belum maju atau ada **webhook aktif**. Hapus webhook di menu **Webhook** (endpoint `deleteWebhook`), lalu muat ulang chat. |
| Login gagal setelah ganti password | Reset manual: hapus baris user terkait di `data/users.json` (auto-recreate on next login), atau hapus *site data* untuk versi offline. |
| Foto profil bot tidak tampil | Avatar di-cache di `data/userdata/<username>/avatars/`. Muat ulang halaman atau hapus cache folder tersebut bila perlu. |
| Pesan tidak terkirim | Cek token sudah benar & bot aktif, jaringan server bisa keluar ke `api.telegram.org`. |

## 🗂️ Struktur Proyek

```
panel_bot_controler/
├── index.php               # Halaman login
├── dashboard.php           # Layout utama (sidebar + router halaman)
├── api.php                 # Endpoint API internal (AJAX handler)
├── config.php              # Konfigurasi & setting JSON storage
├── logout.php              # Proses logout
├── includes/
│   ├── auth.php            # Logika login/logout
│   ├── functions.php       # Fungsi bantu umum (fetch URL, offset, storage)
│   └── telegram.php        # Wrapper Telegram Bot API (cURL, IPv4, fallback)
├── pages/                  # Modul fitur (bot, chat, send, webhook, grup, dll.)
├── assets/
│   ├── css/style.css       # Styling dashboard
│   └── js/app.js           # Logika frontend AJAX
├── docs/
│   └── screenshots/        # Dokumentasi tampilan
└── data/                   # Penyimpanan JSON + .htaccess proteksi
```

## 🛣️ Roadmap

- [ ] Dashboard analytics multi-bot
- [ ] Export / import konfigurasi bot
- [ ] Notifikasi real-time via WebSocket
- [ ] Dukungan database eksternal (MySQL/PostgreSQL) sebagai opsi

## 🤝 Kontribusi

Pull request terbuka untuk siapa saja. Untuk perubahan besar, mohon buka *issue* terlebih dahulu untuk diskusi:

1. Fork repository ini
2. Buat branch baru (`git checkout -b fitur-baru`)
3. Commit perubahan (`git commit -m 'Tambah fitur baru'`)
4. Push ke branch (`git push origin fitur-baru`)
5. Buka Pull Request

## 📝 Lisensi

Didistribusikan di bawah lisensi **MIT** — lihat file `LICENSE` untuk detail.

---

<div align="center">

Dibuat dengan ❤️ oleh **Fynixorstudio** · © 2026

</div>
