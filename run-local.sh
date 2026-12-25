#!/usr/bin/env bash
# Quick local preview for MMA Gym Manager (Whitelabel)
cd "$(dirname "$BASH_SOURCE")"
PORT="${1:-8080}"

echo "🥋 Starting MMA Gym Manager on http://localhost:$PORT ..."
echo "Press Ctrl+C to stop the server."
echo ""

# Open default browser after 1 second
(sleep 1 && open "http://localhost:$PORT") &

# Start PHP built-in web server
php -S "localhost:$PORT"
