<%@ page language="java" contentType="text/html; charset=UTF-8" pageEncoding="UTF-8"
         import="java.sql.*,java.util.*" %>
<%
Properties props = new Properties();
props.load(application.getResourceAsStream("/WEB-INF/db.properties"));
Connection conn = null;
try {
    Class.forName("com.mysql.cj.jdbc.Driver");
    conn = DriverManager.getConnection("jdbc:mysql://" + props.getProperty("db.host") + ":3306/archive?useSSL=false&characterEncoding=utf8",
                                       props.getProperty("db.user"), props.getProperty("db.pass"));
    ResultSet rs = conn.createStatement().executeQuery("SELECT id, title, cate, arcdate, owner FROM files ORDER BY id");
%>
<!DOCTYPE html>
<html lang="zh-CN"><head><meta charset="utf-8"><title>档案目录 - 档案云 Box</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:"Microsoft YaHei";background:#eef3f6;color:#333}
.hd{background:#264653;color:#fff;padding:13px 26px;display:flex;justify-content:space-between;align-items:center}
.hd b{font-size:17px}.hd span{font-size:12px;color:#9cc5c5}
.menu{background:#2a9d8f;padding:0 26px}.menu a{display:inline-block;color:#dff3f0;padding:10px 17px;font-size:14px;text-decoration:none}
.menu a.on{background:#fff;color:#264653;border-radius:6px 6px 0 0}
.wrap{max-width:960px;margin:22px auto;padding:0 20px}
.card{background:#fff;border-radius:8px;padding:20px 24px;box-shadow:0 1px 4px rgba(20,60,60,.1)}
.card h3{border-left:4px solid #2a9d8f;padding-left:10px;margin-bottom:12px;font-size:16px}
table{width:100%;border-collapse:collapse;font-size:13px}th,td{padding:8px 11px;border-bottom:1px solid #e5efe9;text-align:left}
th{background:#f1f8f6;color:#264653}
.tag{display:inline-block;padding:2px 9px;border-radius:9px;font-size:12px;background:#e3f2e7;color:#2a7d4f}
</style></head><body>
<div class="hd"><b>档案云 Box · 文件归档平台</b><span>中建三局档案室 ｜ 内部系统</span></div>
<div class="menu"><a href="/">归档总览</a><a class="on" href="list.jsp">档案目录</a><a href="about.jsp">系统说明</a></div>
<div class="wrap">
<div class="card"><h3>档案目录（全部）</h3>
  <table><tr><th style="width:60px">编号</th><th>标题</th><th style="width:100px">分类</th><th style="width:110px">责任人</th><th style="width:100px">归档日期</th></tr>
  <% while (rs.next()) { %>
  <tr><td><%= rs.getInt("id") %></td><td><%= rs.getString("title") %></td>
      <td><span class="tag"><%= rs.getString("cate") %></span></td><td><%= rs.getString("owner") %></td><td><%= rs.getString("arcdate") %></td></tr>
  <% } %>
  </table>
</div>
</div></body></html>
<%
} catch (Exception e) {
%>
<p>数据库连接失败</p>
<% } finally { if (conn != null) try { conn.close(); } catch (Exception ignore) {} } %>
