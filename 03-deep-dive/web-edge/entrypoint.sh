#!/bin/bash
# 招聘站边界机：落 flag1 -> 降权运行 Flask
set -e

echo "$FLAG1" > /flag1.txt
chown root:root /flag1.txt
chmod 644 /flag1.txt

cd /app
exec su -s /bin/bash -c "exec python3 -u app.py" appuser
