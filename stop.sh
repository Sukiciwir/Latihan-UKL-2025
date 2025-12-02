#!/bin/bash

echo "=================================================="
echo "Menghentikan dan membersihkan semua challenge UKL 2025 TKJ..."
echo "=================================================="

# Function to check if docker is available
check_docker() {
    if ! command -v docker &> /dev/null; then
        echo "❌ Docker tidak ditemukan. Mohon instal Docker terlebih dahulu."
        exit 1
    fi

    if ! docker info &> /dev/null; then
        echo "❌ Docker daemon tidak berjalan. Mohon jalankan Docker terlebih dahulu."
        exit 1
    fi
}

check_docker

# Stop all challenge containers
echo "🔄 Menghentikan semua kontainer challenge..."
docker compose -f xss/reflected-xss/docker-compose.yml down --remove-orphans
docker compose -f xss/stored-xss/docker-compose.yml down --remove-orphans
docker compose -f xss/dom-based-xss/docker-compose.yml down --remove-orphans
docker compose -f xss/xss-filtered/docker-compose.yml down --remove-orphans
docker compose -f sql/login-bypass/docker-compose.yml down --remove-orphans
docker compose -f sql/error-based-sqli/docker-compose.yml down --remove-orphans
docker compose -f sql/blind-sqli/docker-compose.yml down --remove-orphans
docker compose -f sql/union-based-sqli/docker-compose.yml down --remove-orphans
docker compose -f file-include/directory-traversal/docker-compose.yml down --remove-orphans
docker compose -f file-include/log-poisoning/docker-compose.yml down --remove-orphans
docker compose -f file-include/ssti/docker-compose.yml down --remove-orphans
docker compose -f file-include/directory-bypass/docker-compose.yml down --remove-orphans

# Stop admin bot if it exists
echo "🔄 Menghentikan admin bot..."
if [ -f "admin-bot/docker-compose.yml" ]; then
    docker compose -f admin-bot/docker-compose.yml down --remove-orphans
fi

# Remove all UKL-related containers that might still be running
echo "🧹 Membersihkan kontainer yang mungkin masih berjalan..."
docker ps -a --filter "name=ukl2025" --format "table {{.Names}}\t{{.Status}}" | grep -v NAMES | while read -r container_name status; do
    echo "Menghentikan dan menghapus kontainer: $container_name"
    docker stop "$container_name" 2>/dev/null
    docker rm "$container_name" 2>/dev/null
done

# Remove all UKL-related images
echo "🗑️  Menghapus images Docker yang terkait UKL 2025..."
docker images | grep "ukl2025\|latian-ukl" | awk '{print $3}' | xargs -r docker rmi -f 2>/dev/null

echo ""
echo "=================================================="
echo "Membersihkan Docker resources..."
echo "=================================================="

# Remove unused Docker resources
echo "🧹 Menghapus kontainer yang tidak digunakan..."
docker container prune -f

echo "🧹 Menghapus networks yang tidak digunakan..."
docker network prune -f

echo "🧹 Menghapus volumes yang tidak digunakan..."
docker volume prune -f

echo "🧹 Menghapus images yang tidak digunakan..."
docker image prune -f

# Optionally remove all unused Docker resources (including those not specifically for this project)
echo -n "Ingin menghapus semua build cache Docker juga? (y/N): "
read -r answer
if [[ "$answer" =~ ^[Yy]$ ]]; then
    echo "🗑️  Menghapus build cache Docker..."
    docker builder prune -af
fi

echo ""
echo "✅ PEMBERSIHAN SELESAI!"
echo "=================================================="
echo "Ringkasan:"
echo "- Semua kontainer UKL 2025 telah dihentikan dan dihapus"
echo "- Semua images terkait telah dihapus"
echo "- Resources Docker yang tidak digunakan telah dibersihkan"
echo "- Build cache: tergantung pilihan"
echo "=================================================="
echo ""
echo "Periksa status Docker saat ini:"
echo "┌─────────────────────────────────────────────────┐"
echo "│ docker ps - Semua kontainer yang sedang berjalan│"
echo "│ docker images - Semua images yang tersimpan     │"
echo "└─────────────────────────────────────────────────┘"