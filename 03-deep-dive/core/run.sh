#!/bin/bash
# 每日增量备份脚本（信息部运维 · 2025-12 上线）
# 由 cron 以 root 身份每分钟触发（演练环境加速）
tar czf /backup/home_$(date +%F_%H%M).tar.gz /home 2>/dev/null
find /backup -name "home_*.tar.gz" -mtime +7 -delete
