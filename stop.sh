#!/bin/bash

echo "🛑 Stopping Math Quiz App..."

# Dừng tất cả containers
docker-compose down

# Xóa volumes (tùy chọn)
# docker-compose down -v

echo "✅ Math Quiz App stopped!"
