<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"
         import="java.sql.*,java.util.*" %>
<%
/* 档案云 Box —— 文件归档平台 v1.0 */
Properties props = new Properties();
props.load(application.getResourceAsStream("/WEB-INF/db.properties"));
String DB_HOST = props.getProperty("db.host");
String DB_USER = props.getProperty("db.user");
String DB_PASS = props.getProperty("db.pass");
%>
<!DOCTYPE html>
<html lang="zh-CN"><head><meta charset="utf-8"><title>档案云 Box - 文件归档平台</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:"Microsoft YaHei";background:#eef3f6;color:#333}
.hd{background:#264653;color:#fff;padding:13px 26px;display:flex;justify-content:space-between;align-items:center}
.hd b{font-size:17px}.hd span{font-size:12px;color:#9cc5c5}
.menu{background:#2a9d8f;padding:0 26px}.menu a{display:inline-block;color:#dff3f0;padding:10px 17px;font-size:14px;text-decoration:none}
.menu a.on{background:#fff;color:#264653;border-radius:6px 6px 0 0}
.wrap{max-width:960px;margin:22px auto;padding:0 20px}
.card{background:#fff;border-radius:8px;padding:20px 24px;margin-bottom:16px;box-shadow:0 1px 4px rgba(20,60,60,.1)}
.card h3{border-left:4px solid #2a9d8f;padding-left:10px;margin-bottom:12px;font-size:16px}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;text-align:center}
.stats div{background:#ecf6f4;border-radius:6px;padding:14px}.stats b{font-size:20px;color:#2a9d8f}.stats p{font-size:12px;color:#889;margin-top:4px}
table{width:100%;border-collapse:collapse;font-size:13px}th,td{padding:8px 11px;border-bottom:1px solid #e5efe9;text-align:left}
th{background:#f1f8f6;color:#264653}
.tag{display:inline-block;padding:2px 9px;border-radius:9px;font-size:12px;background:#e3f2e7;color:#2a7d4f}
.ft{background:#264653;color:#8fadb3;text-align:center;padding:12px;font-size:12px}
</style></head><body>
<div class="hd"><b>档案云 Box · 文件归档平台</b><span>中建三局档案室 ｜ 内部系统</span></div>
<div class="menu"><a class="on" href="/">归档总览</a><a href="list.jsp">档案目录</a><a href="about.jsp">系统说明</a></div>
<div class="wrap">
<div class="card"><h3>归档总览（2026-08）</h3>
  <div class="stats">
    <div><b>12,437</b><p>归档文件</p></div>
    <div><b>286</b><p>本月新增</p></div>
    <div><b>96.2%</b><p>数字化率</p></div>
    <div><b>0</b><p>过期未处置</p></div>
  </div>
</div>
<%
Connection conn = null;
try {
    Class.forName("com.mysql.cj.jdbc.Driver");
    conn = DriverManager.getConnection("jdbc:mysql://" + DB_HOST + ":3306/archive?useSSL=false&characterEncoding=utf8", DB_USER, DB_PASS);
    ResultSet rs = conn.createStatement().executeQuery("SELECT id, title, cate, arcdate FROM files ORDER BY arcdate DESC LIMIT 5");
%>
<div class="card"><h3>最新归档 <a href="list.jsp" style="float:right;font-size:12px;color:#888">更多 &raquo;</a></h3>
  <table><tr><th style="width:60px">编号</th><th>标题</th><th style="width:100px">分类</th><th style="width:100px">归档日期</th></tr>
  <% while (rs.next()) { %>
  <tr><td><%= rs.getInt("id") %></td><td><%= rs.getString("title") %></td>
      <td><span class="tag"><%= rs.getString("cate") %></span></td><td><%= rs.getString("arcdate") %></td></tr>
  <% } %>
  </table>
</div>
<%
} catch (Exception e) {
%>
<div class="card"><h3>最新归档</h3><p style="color:#c0392b;font-size:13px">数据库连接失败，请联系管理员。</p></div>
<% } finally { if (conn != null) try { conn.close(); } catch (Exception ignore) {} } %>
<div class="card"><h3>系统通知</h3>
  <ul style="font-size:13px;line-height:2.1;color:#555;margin-left:18px">
    <li>【安全】档案系统直连数据库口令为弱口令，信息科已列入整改（2026-03 通报 #5）</li>
    <li>【运维】服务器由外包代维，曾出现误配置事故，请各部门留意异常</li>
    <li>【公告】9 月攻防演练期间本系统保留真实数据作为靶标</li>
  </ul>
</div>
</div>
<div class="ft">ArchiveBox v1.0 · Apache Tomcat 8.5 · © 2026 中建三局档案室</div>
</body></html>
