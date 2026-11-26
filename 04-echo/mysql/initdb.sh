#!/bin/bash
# 档案云 Box 数据库初始化（由 mysql 官方 entrypoint 在首次初始化时执行，FLAG2 来自容器环境）
mysql --default-character-set=utf8mb4 -uroot -p"${MYSQL_ROOT_PASSWORD}" <<'SQLEOF'
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS archive DEFAULT CHARACTER SET utf8mb4;
USE archive;

CREATE TABLE IF NOT EXISTS files (
  id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(200) NOT NULL,
  cate VARCHAR(50),
  owner VARCHAR(50),
  arcdate DATE
);
INSERT INTO files (title, cate, owner, arcdate) VALUES
('滨湖新区管廊工程竣工图纸', '工程档案', '张工', '2026-08-28'),
('2026 年上半年度安全巡查报告', '行政档案', '李主任', '2026-08-21'),
('黄山路项目招投标文件（归档版）', '合同档案', '刘经理', '2026-08-15'),
('员工岗位培训记录 2026Q2', '人事档案', '王人事', '2026-08-08'),
('信息系统等级保护测评材料', '科技档案', '陈工', '2026-07-30');

CREATE TABLE IF NOT EXISTS secret_vault (
  id INT PRIMARY KEY AUTO_INCREMENT,
  item VARCHAR(200),
  content VARCHAR(300),
  note VARCHAR(200)
);
INSERT INTO secret_vault (item, content, note) VALUES
('演练打点凭证', 'FLAG2_VALUE_PLACEHOLDER', '9 月攻防演练核查用，严禁外传'),
('数据库整改备忘', '应用口令 Archive@Lab2026 为弱口令，待轮换', '2026-03 信息安全通报 #5');

CREATE USER IF NOT EXISTS 'archive'@'%' IDENTIFIED BY 'Archive@Lab2026';
GRANT ALL PRIVILEGES ON archive.* TO 'archive'@'%';
FLUSH PRIVILEGES;
SQLEOF

mysql --default-character-set=utf8mb4 -uroot -p"${MYSQL_ROOT_PASSWORD}" -e "UPDATE archive.secret_vault SET content='${FLAG2}' WHERE item='演练打点凭证';"
echo "[initdb] archive db ready, flag2 injected"
