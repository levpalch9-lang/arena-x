#!/usr/bin/env bash
set -euo pipefail

if ! pgrep -f "artisan serve --host=0.0.0.0 --port=8000" >/dev/null 2>&1; then
  nohup php artisan serve --host=0.0.0.0 --port=8000 >/tmp/arena-x-server.log 2>&1 &
fi
