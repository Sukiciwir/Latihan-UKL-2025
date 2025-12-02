#!/bin/bash

echo "Menghentikan semua challenge UKL 2025 TKJ..."

# Daftar semua docker-compose.yml files
docker compose -f xss/reflected-xss/docker-compose.yml down
docker compose -f xss/stored-xss/docker-compose.yml down
docker compose -f xss/dom-based-xss/docker-compose.yml down
docker compose -f xss/xss-filtered/docker-compose.yml down
docker compose -f sql/login-bypass/docker-compose.yml down
docker compose -f sql/error-based-sqli/docker-compose.yml down
docker compose -f sql/blind-sqli/docker-compose.yml down
docker compose -f sql/union-based-sqli/docker-compose.yml down
docker compose -f file-include/directory-traversal/docker-compose.yml down
docker compose -f file-include/log-poisoning/docker-compose.yml down
docker compose -f file-include/ssti/docker-compose.yml down
docker compose -f file-include/directory-bypass/docker-compose.yml down

echo ""
echo "SEMUA CHALLENGE TELAH DIHENTIKAN!"
echo "Gunakan 'docker ps' untuk memastikan tidak ada kontainer berjalan"
echo "Gunakan './start.sh' untuk menjalankan kembali challenge"