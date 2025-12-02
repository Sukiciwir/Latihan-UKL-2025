#!/bin/bash

echo "=================================================="
echo "Menyalakan semua challenge UKL 2025 TKJ..."
echo "=================================================="

# Function to check if docker and required tools are available
check_prerequisites() {
    echo "🔍 Memeriksa prasyarat sistem..."

    # Check Docker
    if ! command -v docker &> /dev/null; then
        echo "❌ Docker tidak ditemukan. Mohon instal Docker terlebih dahulu."
        echo "💡 Panduan instalasi Docker: https://docs.docker.com/engine/install/"
        exit 1
    fi

    # Check Docker daemon status
    if ! docker info &> /dev/null; then
        echo "❌ Docker daemon tidak berjalan. Mohon jalankan Docker terlebih dahulu."
        echo "💡 Jalankan aplikasi Docker di sistem Anda atau gunakan perintah: sudo systemctl start docker"
        exit 1
    fi

    # Check Docker Compose
    if ! command -v docker compose &> /dev/null; then
        echo "❌ Docker Compose tidak ditemukan. Mohon instal Docker Compose terlebih dahulu."
        echo "💡 Docker Compose biasanya sudah termasuk dalam instalasi Docker Desktop."
        exit 1
    fi

    # Check system resources
    echo "📊 Memeriksa sumber daya sistem..."
    available_memory=$(free -m | awk 'NR==2{printf "%.2f", $7/1024}')
    total_memory=$(free -m | awk 'NR==2{printf "%.2f", $2/1024}')

    echo "   Memori tersedia: ${available_memory}GB / ${total_memory}GB"

    if (( $(echo "$available_memory < 2" | bc -l) )); then
        echo "⚠️  Peringatan: Memori tersedia kurang dari 2GB. Ini mungkin menyebabkan masalah saat menjalankan semua challenge."
        read -p "Lanjutkan anyway? (y/N): " -n 1 -r
        echo
        if [[ ! $REPLY =~ ^[Yy]$ ]]; then
            echo "Operasi dibatalkan."
            exit 0
        fi
    fi

    # Check disk space
    available_disk=$(df . | awk 'NR==2{printf "%.2f", $4/1024/1024}')
    echo "   Ruang disk tersedia: ${available_disk}GB"

    if (( $(echo "$available_disk < 2" | bc -l) )); then
        echo "⚠️  Peringatan: Ruang disk tersedia kurang dari 2GB. Ini mungkin menyebabkan masalah saat membuild images Docker."
    fi

    echo "✅ Prasyarat sistem terpenuhi!"
}

# Panggil fungsi pengecekan
check_prerequisites

# Array untuk daftar challenge - termasuk admin bot untuk stored XSS
challenges=(
    "xss/reflected-xss/docker-compose.yml"
    "xss/stored-xss/docker-compose.yml"
    "admin-bot/docker-compose.yml"  # Menambahkan admin bot untuk stored XSS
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
