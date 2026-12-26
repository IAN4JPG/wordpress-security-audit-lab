# AgentBoard Website Update

Website layanan audit keamanan WordPress dan WooCommerce kini live dengan brand **AgentBoard**:

https://wordpress-audit.cavalierout.workers.dev/

Nama **Iman Maulana** ditampilkan kecil di bawah AgentBoard sebagai auditor yang mengerjakan layanan ini secara langsung. Logo Triad berwarna coral dipakai di header, footer, dan favicon agar identitas visualnya konsisten dengan palet website.

## Ringkasan pembaruan

- URL utama dipindahkan ke `wordpress-audit.cavalierout.workers.dev`.
- URL lama diarahkan permanen ke URL baru.
- Brand utama menjadi AgentBoard, dengan nama Iman Maulana kecil di bawahnya.
- Desain editorial terang dengan aksen coral dan navy, tipografi lebih ringkas, dan layout mobile yang diaudit agar tidak ada teks tertimpa atau keluar layar.
- Foto formal auditor menggantikan monogram lama pada section profil.
- Canonical, Open Graph, schema, sitemap, dan robots diperbarui ke URL baru.

## Fitur baru

### Audit Risk Simulator

Simulator interaktif untuk memetakan paparan scope berdasarkan jenis situs, WooCommerce, jumlah plugin, role pengguna, pembayaran, dan kode custom.

Simulator ini bukan scanner. Ia tidak mengakses atau menguji situs pengunjung. Hasilnya hanya membantu menentukan fokus audit dan rekomendasi paket.

### Contoh laporan interaktif

Contoh temuan sintetis dapat diklik untuk melihat:

- bukti yang disamarkan;
- dampak;
- prioritas;
- rekomendasi perbaikan;
- status uji ulang.

Tidak ada data klien, CVE karangan, atau klaim temuan produksi di contoh ini.

### Popup Report / Tanya

Popup melayang di kanan bawah untuk melaporkan error website atau bertanya soal fitur.

Perlindungan anti-spam meliputi:

- token server sekali pakai;
- pemeriksaan origin dan referer;
- honeypot;
- minimum waktu pengisian;
- rate limit;
- validasi server;
- batas jumlah tautan;
- blok pola kredensial;
- endpoint email alias, tanpa alamat tujuan telanjang di kode publik.

### Intro dan animasi

Intro pertama per sesi menampilkan logo Triad, garis scan, count up statistik riset, dan pesan bahwa website pengunjung mungkin berikutnya yang perlu diperiksa.

Animasi dibuat ringan dan aman:

- konten utama terlihat secara default;
- JavaScript mati tidak membuat halaman blank;
- jaringan lambat tetap menampilkan hero;
- reduced motion melewati intro dan mematikan animasi;
- reveal saat scroll tidak menjebak konten pada opacity nol.

## Statistik riset yang ditampilkan

Statistik di website dibatasi pada catatan yang dapat diverifikasi:

- 5 plugin terbukti di exact lab dengan kontrol negatif.
- 3 kandidat material masih HOLD dan belum diajukan.
- 1 laporan terkirim dan masih menunggu kepastian.

Angka tersebut bukan jumlah klien, bukan jumlah website produksi yang sudah diaudit, bukan laporan yang sudah diterima, dan bukan klaim CVE.

## Catatan keamanan dan privasi

- Website tidak memiliki login publik, database pengguna, atau halaman akun.
- Form tidak meminta password, API key, token, atau akses admin.
- Alamat email tujuan form tidak ditampilkan telanjang di HTML atau JavaScript publik.
- Contoh laporan memakai data sintetis dan bukti tersamarkan.
- Audit layanan hanya dilakukan setelah izin tertulis, scope jelas, dan backup terverifikasi.

## Verifikasi

Pembaruan diverifikasi pada desktop, mobile, dan lebar kecil. Pemeriksaan mencakup overflow, overlap teks, popup, simulator, contoh laporan, intro, reduced motion, JavaScript mati, dan jaringan lambat.

## Tautan

- Website: https://wordpress-audit.cavalierout.workers.dev/
- GitHub: https://github.com/IAN4JPG
- LinkedIn: https://www.linkedin.com/in/iman-maulana-955715309/
