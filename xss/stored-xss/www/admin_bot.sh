#!/bin/bash

# Simple admin bot for stored XSS challenge
# This script runs in the background and periodically visits the stored XSS page

echo "Starting Admin Bot for Stored XSS Challenge..."
echo "Admin bot will visit the page every 30 seconds to trigger stored XSS"

while true; do
    echo "$(date): Admin bot visiting stored XSS page..."
    
    # Use curl to visit the page - this simulates an admin visiting
    curl -s -A "Mozilla/5.0 (UKL2025-Admin-Bot) Chrome/91.0.4472.124" http://localhost/ || echo "Failed to visit page"
    
    # Wait 30 seconds before next visit
    sleep 30
done