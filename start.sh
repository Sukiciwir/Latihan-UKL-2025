#!/bin/bash

echo "=================================================="
echo "Menyalakan semua challenge UKL 2025 TKJ..."
echo "=================================================="

# Fungsi untuk mengecek apakah docker compose berjalan
check_docker() {
    if ! command -v docker &> /dev/null; then
        echo "❌ Docker tidak ditemukan. Mohon instal Docker dan Docker Compose terlebih dahulu."
        exit 1
    fi

    if ! docker info &> /dev/null; then
        echo "❌ Docker daemon tidak berjalan. Mohon jalankan Docker terlebih dahulu."
        exit 1
    fi
}

# Panggil fungsi pengecekan
check_docker

# Array untuk daftar challenge
challenges=(
    "xss/reflected-xss/docker-compose.yml"
    "xss/stored-xss/docker-compose.yml"
    "xss/dom-based-xss/docker-compose.yml"
    "xss/xss-filtered/docker-compose.yml"
    "sql/login-bypass/docker-compose.yml"
    "sql/error-based-sqli/docker-compose.yml"
    "sql/blind-sqli/docker-compose.yml"
    "sql/union-based-sqli/docker-compose.yml"
    "file-include/directory-traversal/docker-compose.yml"
    "file-include/log-poisoning/docker-compose.yml"
    "file-include/ssti/docker-compose.yml"
    "file-include/directory-bypass/docker-compose.yml"
)

# Jalankan semua challenge
success_count=0
total_challenges=${#challenges[@]}

for challenge in "${challenges[@]}"; do
    echo "🔄 Menjalankan: $challenge"
    if docker compose -f "$challenge" up -d --build; then
        echo "✅ Sukses: $challenge"
        ((success_count++))
    else
        echo "❌ Gagal: $challenge"
    fi
    echo "---"
done

echo ""
echo "=================================================="
echo "Ringkasan:"
echo "✅ Berhasil: $success_count/$total_challenges"
echo "=================================================="

if [ $success_count -eq $total_challenges ]; then
    echo "🎉 SEMUA CHALLENGE SUDAH JALAN!"
else
    echo "⚠️ Beberapa challenge gagal dijalankan. Silakan cek log di atas."
fi

echo ""
echo "Daftar Challenge dan Port:"
echo "┌─────────────────────────────────────────────────┐"
echo "│ Port → Challenge                                 │"
echo "├─────────────────────────────────────────────────┤"
echo "│ 8001 → Reflected XSS                            │"
echo "│ 8002 → Stored XSS                               │"
echo "│ 8003 → DOM-based XSS                            │"
echo "│ 8004 → XSS Filter Bypass                        │"
echo "│ 8005 → Login Bypass SQLi                        │"
echo "│ 8006 → Error-based SQLi                         │"
echo "│ 8007 → Blind SQLi                               │"
echo "│ 8008 → Union-based SQLi                         │"
echo "│ 8010 → Log Poisoning → LFI                      │"
echo "│ 8011 → Template Injection                        │"
echo "│ 8012 → Directory Traversal Bypass               │"
echo "└─────────────────────────────────────────────────┘"
echo ""
echo "📋 Perintah yang berguna:"
echo "   ./status.sh  → Periksa status challenge"
echo "   ./stop.sh    → Hentikan semua challenge"
echo "   docker ps    → Lihat kontainer yang berjalan"
echo ""
echo "🌐 Buka di browser: http://localhost:[port]"
echo "📖 Lihat UKL_GUIDE.md untuk panduan lengkap"
echo "📖 Lihat hints/ untuk bantuan dan pembelajaran"
