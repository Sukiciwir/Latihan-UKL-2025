# Indeks Hints dan Pembelajaran - UKL 2025 TKJ

File ini berisi indeks dari semua hints dan informasi pembelajaran untuk UKL 2025 TKJ.

## Daftar File Hints

1. [xss_hints.md](xss_hints.md) - Hints dan pembelajaran untuk semua jenis XSS:
   - Reflected XSS
   - Stored XSS
   - DOM-based XSS
   - XSS Filter Bypass

2. [sql_hints.md](sql_hints.md) - Hints dan pembelajaran untuk semua jenis SQL Injection:
   - Login Bypass SQLi
   - Error-Based SQLi
   - Blind SQLi
   - Union-Based SQLi

3. [file_inclusion_hints.md](file_inclusion_hints.md) - Hints dan pembelajaran untuk File Inclusion dan Directory Traversal:
   - Directory Traversal
   - Local File Inclusion (LFI)
   - Remote File Inclusion (RFI)
   - Log Poisoning

4. [ssti_hints.md](ssti_hints.md) - Hints dan pembelajaran untuk Template Injection dan Injection lainnya:
   - Server-Side Template Injection (SSTI)
   - Command Injection

## Tips Umum untuk UKL

### Sebelum Mengerjakan Challenge
1. Baca deskripsi challenge dengan teliti
2. Pahami tujuan dan format flag yang dicari
3. Periksa apakah ada petunjuk tambahan di source code
4. Gunakan tools pendukung seperti browser dev tools, burp suite, dll

### Saat Mengerjakan Challenge
1. Lakukan reconnaissance (cari semua input point)
2. Uji setiap input dengan payload sederhana
3. Perhatikan response dari aplikasi
4. Dokumentasikan langkah-langkah yang diambil
5. Catat payload yang berhasil digunakan

### Setelah Menemukan Flag
1. Pastikan flag sesuai format: `UKL2025TKJ{...}`
2. Coba pahami bagaimana kerentanan bisa dieksploitasi
3. Pikirkan cara mengamankan aplikasi dari kerentanan tersebut
4. Bandingkan dengan best practices keamanan

### Tools yang Berguna
- Browser Dev Tools (F12)
- Burp Suite Community Edition
- OWASP ZAP
- Postman atau curl
- SQLMap (untuk SQLi)

## Konsep Keamanan Web Penting

1. **Input Validation**: Validasi dan sanitasi semua input dari pengguna
2. **Output Encoding**: Encode output yang ditampilkan ke pengguna
3. **Principle of Least Privilege**: Berikan hak akses sesedikit mungkin
4. **Defense in Depth**: Gunakan beberapa lapisan keamanan
5. **Secure by Default**: Asumsikan semua input tidak aman