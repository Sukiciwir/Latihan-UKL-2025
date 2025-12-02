# UKL 2025 TKJ - CTF Challenges

Kumpulan challenge Capture The Flag (CTF) untuk Uji Kompetensi Lain (UKL) 2025 jurusan Teknik Komputer dan Jaringan (TKJ).

## Daftar Challenge

### XSS (Cross-Site Scripting)
1. **Reflected XSS** - Port 8001
   - Kerentanan XSS yang inputnya langsung diproses dan ditampilkan ke pengguna
   - Teknik: Input langsung ditampilkan tanpa sanitasi
   - Flag: `UKL2025TKJ{refl3ct3d_1s_e4sy_r1ght?}`
   - Petunjuk: Coba input `<script>alert(1)</script>` di form pencarian
   - Pembelajaran: Input validation dan output sanitization

2. **Stored XSS** - Port 8002
   - Kerentanan XSS yang inputnya disimpan ke database dan ditampilkan ke pengguna lain
   - Teknik: Input disimpan ke database tanpa sanitasi
   - Flag: `UKL2025TKJ{st0r3d_xss_1s_d4ng3r0us}`
   - Petunjuk: Simpan payload di kolom komentar, buka halaman lagi
   - Pembelajaran: Penanganan input yang disimpan ke database

3. **DOM-Based XSS** - Port 8003
   - Kerentanan XSS yang terjadi di sisi client (browser) melalui manipulasi DOM
   - Teknik: Manipulasi URL hash atau parameter tanpa sanitasi
   - Flag: `UKL2025TKJ{d0m_x55_1s_cl13nt_s1d3}`
   - Petunjuk: Manipulasi hash URL di akhir alamat halaman
   - Pembelajaran: Perlindungan manipulasi DOM di sisi klien

4. **XSS Filter Bypass** - Port 8004
   - Challenge dengan filter WAF tetapi tetap bisa dibypass
   - Teknik: Menghindari filter karakter XSS
   - Flag: `UKL2025TKJ{byp4ss_bl4ckl1st_1s_fun}`
   - Petunjuk: Coba gunakan teknik case alternation atau karakter alternatif
   - Pembelajaran: Keterbatasan blacklist dan kebutuhan sanitasi yang baik

### SQL Injection
5. **Login Bypass SQLi** - Port 8005
   - Challenge bypass login dengan SQL injection
   - Teknik: Manipulasi query login untuk mengubah logika
   - Flag: `UKL2025TKJ{sql1_inj3cti0n_cl4ss1c}`
   - Petunjuk: Gunakan payload `' OR '1'='1' --` di form login
   - Pembelajaran: Penggunaan prepared statement

6. **Error-Based SQLi** - Port 8006
   - Challenge dengan error-based SQL injection
   - Teknik: Eksploitasi error message untuk mendapatkan informasi
   - Flag: `UKL2025TKJ{3rr0r_b4s3d_1nj3ct10n}`
   - Petunjuk: Masukkan karakter kutip untuk menyebabkan error
   - Pembelajaran: Penanganan error yang aman dan prepared statement

7. **Blind SQLi** - Port 8007
   - Challenge blind SQL injection tanpa output langsung
   - Teknik: Eksploitasi berdasarkan respons boolean atau waktu
   - Flag: `UKL2025TKJ{bl1nd_1nj3cti0n_m4st3r}`
   - Petunjuk: Gunakan kondisi boolean untuk mengetahui hasil query
   - Pembelajaran: Perlindungan terhadap semua bentuk SQLi

8. **Union-Based SQLi** - Port 8008
   - Challenge union-based SQL injection
   - Teknik: Gabungkan hasil query dari tabel lain
   - Flag: `UKL2025TKJ{un10n_s3l3ct_m4st3r}`
   - Petunjuk: Tentukan jumlah kolom dulu, lalu gunakan UNION
   - Pembelajaran: Validasi dan sanitasi input SQL

### Directory Traversal
9. **Directory Traversal** - Port 8009
   - Challenge akses file di luar direktori yang ditentukan
   - Teknik: Manipulasi path untuk mengakses file sistem
   - Flag: `UKL2025TKJ{d1r3ct0ry_tr4v3rs4l_4tt4ck}`
   - Petunjuk: Gunakan `../` untuk naik ke direktori parent
   - Pembelajaran: Canonicalization path dan validasi akses file

10. **Directory Traversal Bypass** - Port 8012
    - Challenge directory traversal dengan blacklist bypass
    - Teknik: Menemukan cara melewati filter path traversal
    - Flag: `UKL2025TKJ{tr4v3rs4l_bl4ckl1st_byp4ss}`
    - Petunjuk: Coba variasi seperti `....//` atau encoding URL
    - Pembelajaran: Keterbatasan blacklist dan solusi yang lebih aman

### File Inclusion & Other
11. **Log Poisoning → LFI** - Port 8010
    - Challenge log poisoning untuk Local File Inclusion
    - Teknik: Masukkan payload ke log, lalu include log sebagai file PHP
    - Flag: `UKL2025TKJ{l0g_p01s0n1ng_2_lf1}`
    - Petunjuk: Masukkan PHP payload di header HTTP, lalu include log
    - Pembelajaran: Keamanan terhadap file inclusion dan log handling

12. **Template Injection** - Port 8011
    - Challenge Server-Side Template Injection
    - Teknik: Eksploitasi template engine untuk eksekusi kode
    - Flag: `UKL2025TKJ{t3mpl4t3_1nj3ct10n_rce}`
    - Petunjuk: Coba input template syntax di form input
    - Pembelajaran: Penggunaan template yang aman dan sandbox

## Menjalankan Challenge

Jalankan semua challenge sekaligus:

```bash
./start.sh
```

Atau jalankan satu per satu:

```bash
docker compose -f [path-to-docker-compose.yml] up -d --build
```

Untuk menghentikan semua challenge:

```bash
./stop.sh
```

Untuk memeriksa status challenge:

```bash
./status.sh
```

## Struktur Proyek

```
latian-ukl/
├── xss/                    # XSS Challenges
│   ├── reflected-xss/
│   ├── stored-xss/
│   ├── dom-based-xss/
│   └── xss-filtered/
├── sql/                    # SQL Injection Challenges
│   ├── login-bypass/
│   ├── error-based-sqli/
│   ├── blind-sqli/
│   └── union-based-sqli/
├── file-include/           # File Inclusion Challenges
│   ├── directory-bypass/
│   ├── log-poisoning/
│   └── ssti/
├── README.md              # Dokumentasi utama
├── UKL_GUIDE.md           # Panduan UKL komprehensif
├── start.sh               # Script untuk menjalankan semua challenge
├── stop.sh                # Script untuk menghentikan semua challenge
└── status.sh              # Script untuk memeriksa status challenge
```

## Improvement yang Telah Dilakukan

1. **UI/UX Enhancement**: Semua challenge telah ditingkatkan tampilannya dengan:
   - Layout yang lebih responsif
   - Warna dan desain yang konsisten
   - Informasi petunjuk untuk pengguna
   - Catatan keamanan untuk pembelajaran

2. **Security Education**: Ditambahkan komentar-komentar pendidikan di kode untuk:
   - Menjelaskan kerentanan
   - Menyediakan contoh penanganan yang aman
   - Memberikan best practices kepada siswa

3. **Docker Configuration**:
   - Memastikan semua challenge dapat dijalankan bersamaan
   - Penambahan dokumentasi port untuk setiap challenge
   - Improvisasi dalam management volume dan dependencies

4. **Documentation**: Penambahan dokumentasi lengkap untuk:
   - Panduan menjalankan challenge
   - Informasi tentang setiap challenge
   - Tips dan trik untuk menyelesaikan challenge
   - UKL_GUIDE.md - Panduan komprehensif untuk UKL

## Tujuan Pembelajaran

- Memahami berbagai jenis kerentanan keamanan web
- Belajar bagaimana mengeksploitasi dan mengamankan aplikasi web
- Meningkatkan keterampilan penetration testing
- Mengenal best practices keamanan aplikasi
- Siap menghadapi UKL 2025 bidang keamanan siber

## Catatan Penting

Challenge ini dirancang untuk tujuan pendidikan. Semua kerentanan disengaja untuk pembelajaran keamanan siber. Gunakan secara bijak dan hanya untuk pembelajaran dan pelatihan.

Gunakan `UKL_GUIDE.md` sebagai panduan komprehensif untuk belajar dan berlatih semua jenis kerentanan yang mungkin muncul di UKL 2025.