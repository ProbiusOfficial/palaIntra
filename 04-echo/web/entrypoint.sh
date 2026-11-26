#!/bin/bash
# 档案云 Box 边界机初始化
set -e

# 1) 应用降权运行账号（外包代维规范）
id -u tomcat9 >/dev/null 2>&1 || useradd -m -s /bin/bash tomcat9
chown -R tomcat9:tomcat9 /usr/local/tomcat

# 2) flag1（应用账号可读 —— 拿到 webshell 即可）
echo "$FLAG1" > /flag1.txt
chown tomcat9:tomcat9 /flag1.txt
chmod 644 /flag1.txt

# 3) flag3（root-only，需本地提权）
echo "$FLAG3" > /flag3.txt
chown root:root /flag3.txt
chmod 600 /flag3.txt

# 4) 历史事故遗留：/etc/passwd 被加固脚本误设为全可写（外包代维事故 2025-11，未回滚）
chmod 666 /etc/passwd

# 5) tomcat 前台（降权）
exec su -s /bin/bash -c "exec /usr/local/tomcat/bin/catalina.sh run" tomcat9
