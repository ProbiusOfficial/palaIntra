-- 华信科技门户 CMS 初始化数据
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS cms DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE cms;

CREATE TABLE IF NOT EXISTS users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password VARCHAR(64) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'user'
);
INSERT INTO users (username, password, role) VALUES
('admin', 'e10adc3949ba59abbe56e057f20f883e', 'admin'),
('zhangsan', '660d472a19a6b4a6cf7b0b6e5f74c9a0', 'user');

CREATE TABLE IF NOT EXISTS news (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(200) NOT NULL,
  content TEXT,
  pubdate DATE
);
INSERT INTO news (title, content, pubdate) VALUES
('公司通过 ISO27001 信息安全认证',
 '经过三个月的体系试运行，公司于本月初正式通过 ISO27001:2022 认证，信息安全治理迈上新台阶。', '2026-08-12'),
('新版内部 OA 系统上线公告',
 '新版 OA 已于 8 月 18 日上线，原 OA 老系统(2017版)停止维护，如遇数据迁移问题请联系信息部。', '2026-08-18'),
('关于开展网络安全攻防演练的通知',
 '为检验纵深防御体系有效性，公司定于 9 月中旬组织红蓝对抗演练，各系统负责人请做好数据备份。', '2026-08-25'),
('中秋放假安排',
 '9 月 24 日至 26 日放假调休，值班表见内部通知。', '2026-08-28');

CREATE TABLE IF NOT EXISTS it_assets (
  id INT PRIMARY KEY AUTO_INCREMENT,
  hostname VARCHAR(50) NOT NULL,
  ip VARCHAR(20) NOT NULL,
  service VARCHAR(100) NOT NULL,
  note VARCHAR(200)
);
INSERT INTO it_assets (hostname, ip, service, note) VALUES
('portal-web', '172.26.0.10', 'HTTP(80)', '对外门户，双宿主机'),
('db-cache', '172.27.0.20', 'SSH(22)', '运维账号见后台运维备忘，仅内网可达'),
('db-cache', '172.27.0.20', 'Redis(6379)', '未配置认证(安全组限源)，待整改');

-- 应用账号仅授予 cms 库 DML，无 FILE / 全局权限，防止 into outfile 类利用
CREATE USER IF NOT EXISTS 'appuser'@'localhost' IDENTIFIED BY 'App#2026';
GRANT SELECT, INSERT, UPDATE, DELETE ON cms.* TO 'appuser'@'localhost';
FLUSH PRIVILEGES;
