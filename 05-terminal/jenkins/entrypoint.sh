#!/bin/bash
# Jenkins 构建平台初始化：flag 落位（root）-> 降权到 jenkins 交回官方入口
set -e

chown -R jenkins:jenkins /var/jenkins_home 2>/dev/null || true

echo "$FLAG2" > /var/jenkins_home/flag2.txt
chown jenkins:jenkins /var/jenkins_home/flag2.txt
chmod 644 /var/jenkins_home/flag2.txt

echo "$FLAG3" > /flag3.txt
chown root:root /flag3.txt
chmod 600 /flag3.txt

exec gosu jenkins /usr/local/bin/jenkins.sh
