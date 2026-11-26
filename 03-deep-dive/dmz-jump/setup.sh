#!/bin/bash
# DMZ 跳板（OA 遗留系统）初始化：flag、SUID 隐患、凭据线索、降权运行 tomcat
set -e

# 1) 运行账号（应用以低权限运行，RCE 只拿到该用户）
id -u tomcat8 >/dev/null 2>&1 || useradd -m -s /bin/bash tomcat8
chown -R tomcat8:tomcat8 /usr/local/tomcat

# 2) flag2（tomcat8 可读 —— Shiro RCE 即可拿到）
echo "$FLAG2" > /usr/local/tomcat/flag2.txt
chown tomcat8:tomcat8 /usr/local/tomcat/flag2.txt
chmod 644 /usr/local/tomcat/flag2.txt

# 3) flag3（root-only，需提权）
echo "$FLAG3" > /flag3.txt
chown root:root /flag3.txt
chmod 600 /flag3.txt

# 4) 历史遗留隐患：find 带 SUID（2025-10 系统加固脚本误配置，未回滚）
chmod u+s /usr/bin/find

# 5) root 的运维痕迹（提权到 root 后可见）
cat > /root/.bash_history <<'EOF'
ssh -i /root/.ssh/id_rsa bkp@10.66.0.20
cd /opt && ./deploy.sh
tail -f /usr/local/tomcat/logs/catalina.out
# 2026-07-31 core 备份服务器已切换为密钥登录，root 密码登录全部关闭
# 备份脚本：/opt/backup/run.sh（core 机器上），有异常找王工
ls -la /root/.ssh/
EOF
chmod 600 /root/.bash_history
chown root:root /root/.bash_history

# 6) 内网 hosts 记录（低权限可读，资产发现线索）
echo "10.66.0.20 core.lidao.local" >> /etc/hosts

# 7) tomcat 前台（降权）
exec su -s /bin/bash -c "exec /usr/local/tomcat/bin/catalina.sh run" tomcat8
