# 🎛️ SoundCraft Studio — Audio & Music Production Platform

Aplikasi web pemesanan jasa produksi musik dan audio (*Custom Beat Production*, *Mixing & Mastering*, dan *Sound Design & SFX*) berbasis **Laravel 12**, **Tailwind CSS**, dan **MySQL**.

## Fitur Utama
- **Multi-Role Authentication (Client & Admin):** Hak akses terpisah menggunakan middleware khusus Produser.
- **Katalog Layanan & Preview Audio:** Pencarian layanan, filter kategori/budget, dan pemutar sampel portofolio audio.
- **Dual-Status Workflow:** Pemisahan status pembayaran (`unpaid`, `verified`, `rejected`) dan status pengerjaan proyek (`pending_payment`, `in_progress`, `revision`, `completed`, `cancelled`).
- **Deliverables Versioning & Revisi:** Pengiriman draft MP3 dan final master WAV/ZIP lengkap dengan riwayat versi dan batas kuota revisi.
- **Notifikasi Internal & Cetak Dokumen:** Notifikasi real-time dua arah, cetak invoice tagihan, dashboard statistik pendapatan, dan rekap laporan transaksi.