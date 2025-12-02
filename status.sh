#!/bin/bash

echo "Memeriksa status challenge UKL 2025 TKJ..."
echo ""

# Mengecek kontainer yang berjalan
running_containers=$(docker ps --format "table {{.Names}}\t{{.Status}}\t{{.Ports}}" --filter "name=ukl2025")

if [ -z "$running_containers" ]; then
    echo "Tidak ada kontainer UKL 2025 yang sedang berjalan"
    echo ""
    echo "Jalankan './start.sh' untuk memulai challenge"
else
    echo "Daftar kontainer UKL 2025 yang sedang berjalan:"
    echo "$running_containers"
fi

echo ""
echo "Daftar challenge dan port yang seharusnya:"
echo "Port 8001 → Reflected XSS"
echo "Port 8002 → Stored XSS" 
echo "Port 8003 → DOM-based XSS"
echo "Port 8004 → XSS Filter Bypass"
echo "Port 8005 → Login Bypass SQLi"
echo "Port 8006 → Error-based SQLi"
echo "Port 8007 → Blind SQLi"
echo "Port 8008 → Union-based SQLi"
echo "Port 8009 → Directory Traversal"
echo "Port 8010 → Log Poisoning → LFI"
echo "Port 8011 → Template Injection"
echo "Port 8012 → Directory Traversal Bypass"
echo ""
echo "Gunakan './start.sh' untuk menjalankan challenge"
echo "Gunakan './stop.sh' untuk menghentikan challenge"