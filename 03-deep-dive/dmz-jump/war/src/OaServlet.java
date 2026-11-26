import java.io.IOException;
import java.io.PrintWriter;
import org.apache.shiro.SecurityUtils;
import org.apache.shiro.authc.AuthenticationException;
import org.apache.shiro.authc.IncorrectCredentialsException;
import org.apache.shiro.authc.UnknownAccountException;
import org.apache.shiro.authc.UsernamePasswordToken;
import org.apache.shiro.subject.Subject;

import javax.servlet.ServletException;
import javax.servlet.http.HttpServlet;
import javax.servlet.http.HttpServletRequest;
import javax.servlet.http.HttpServletResponse;

/** 离岛 OA 遗留系统（2019 年部署，停止维护待下线） */
public class OaServlet extends HttpServlet {

    private static final String[][] CONTACTS = {
        {"王工", "信息部 · 运维组", "8801"},
        {"李工", "信息部 · 应用组", "8802"},
        {"张主任", "信息部 · 主任", "8800"},
        {"陈工", "安全部 · 蓝队", "8810"},
    };

    protected void doGet(HttpServletRequest req, HttpServletResponse resp)
            throws ServletException, IOException {
        Subject subject = SecurityUtils.getSubject();
        String action = req.getParameter("action");
        resp.setContentType("text/html;charset=utf-8");
        PrintWriter out = resp.getWriter();

        if (action != null && action.equals("logout")) {
            subject.logout();
            resp.sendRedirect(req.getContextPath() + "/app");
            return;
        }

        StringBuilder sb = new StringBuilder();
        sb.append("<!DOCTYPE html><html lang='zh-CN'><head><meta charset='utf-8'><title>离岛 OA 遗留系统</title><style>");
        sb.append("*{margin:0;padding:0;box-sizing:border-box}body{font-family:'Microsoft YaHei';background:#eef2ee;color:#333}");
        sb.append(".hd{background:#5a6e3a;color:#fff;padding:12px 24px;display:flex;justify-content:space-between;align-items:center}");
        sb.append(".hd b{font-size:16px}.hd span{font-size:12px;color:#cdd8b8}");
        sb.append(".menu{background:#748852;padding:0 24px}.menu a{display:inline-block;color:#e6ecd9;padding:9px 16px;font-size:13px;text-decoration:none}");
        sb.append(".menu a.on{background:#fff;color:#5a6e3a;border-radius:5px 5px 0 0}");
        sb.append(".wrap{max-width:900px;margin:20px auto;padding:0 18px}");
        sb.append(".card{background:#fff;border:1px solid #dfe5d5;border-radius:6px;padding:18px 22px;margin-bottom:14px}");
        sb.append(".card h3{border-left:4px solid #748852;padding-left:9px;margin-bottom:12px;font-size:15px}");
        sb.append("table{width:100%;border-collapse:collapse;font-size:13px}th,td{padding:8px 11px;border-bottom:1px solid #e8ecdf;text-align:left}");
        sb.append("th{background:#f2f5ea;color:#5a6e3a}");
        sb.append(".ann{border-left:3px solid #748852;background:#f7f9f2;border-radius:0 5px 5px 0;padding:10px 14px;margin-bottom:8px;font-size:13px}");
        sb.append(".ann b{color:#5a6e3a}.ann .meta{color:#9aa88a;font-size:11px;margin-top:3px}");
        sb.append("ul{margin-left:18px}li{line-height:1.9;font-size:13px;color:#555}");
        sb.append(".pin{display:inline-block;background:#b3552e;color:#fff;font-size:11px;border-radius:3px;padding:1px 6px;margin-right:5px}");
        sb.append(".ft{background:#5a6e3a;color:#c8d3b0;text-align:center;padding:12px;font-size:11px;line-height:1.7}");
        sb.append("input{padding:7px;border:1px solid #c8d0ba;border-radius:3px;font-size:13px;width:100%}");
        sb.append("button{width:100%;padding:9px;background:#5a6e3a;color:#fff;border:0;border-radius:3px;font-size:14px;margin-top:10px;cursor:pointer}");
        sb.append("a{color:#5a6e3a}");
        sb.append("</style></head><body>");

        // 登录表单
        if (!subject.isAuthenticated()) {
            sb.append("<div style='max-width:380px;margin:90px auto'>");
            sb.append("<div class='card' style='padding:28px 30px'>");
            sb.append("<h2 style='color:#5a6e3a;font-size:19px'>离岛 OA 遗留系统</h2>");
            sb.append("<p style='color:#9aa88a;font-size:11px;margin:4px 0 16px'>Legacy OA (2019) · 停止维护，待下线 · 仅内网</p>");
            sb.append("<form method='post'>");
            sb.append("<input name='username' placeholder='账号' required>");
            sb.append("<input name='password' type='password' placeholder='密码' required style='margin-top:8px'>");
            sb.append("<label style='font-size:12px;color:#777;display:block;margin-top:8px'><input type='checkbox' name='rememberme' value='1' checked style='width:auto'> 记住我</label>");
            sb.append("<button type='submit'>登 录</button></form></div></div>");
            sb.append("</body></html>");
            out.println(sb.toString());
            return;
        }

        // 登录后：菜单
        String page = req.getParameter("page");
        sb.append("<div class='hd'><b>离岛 OA 遗留系统 · 工作台</b><span>欢迎, ").append(subject.getPrincipal())
          .append(" <a href='?action=logout' style='color:#ffd479;font-size:12px'>退出</a></span></div>");
        sb.append("<div class='menu'>")
          .append("<a class='").append(page == null ? "on" : "").append("' href='/app'>首页</a>")
          .append("<a class='").append("board".equals(page) ? "on" : "").append("' href='/app?page=board'>公告板</a>")
          .append("<a class='").append("contacts".equals(page) ? "on" : "").append("' href='/app?page=contacts'>通讯录</a>")
          .append("</div><div class='wrap'>");

        if ("contacts".equals(page)) {
            sb.append("<div class='card'><h3>公司通讯录（内线）</h3><table><tr><th>姓名</th><th>部门 / 岗位</th><th>内线</th></tr>");
            for (String[] c : CONTACTS) {
                sb.append("<tr><td><b>").append(c[0]).append("</b></td><td>").append(c[1]).append("</td><td>").append(c[2]).append("</td></tr>");
            }
            sb.append("</table></div>");
        } else if ("board".equals(page)) {
            sb.append("<div class='card'><h3>公告板</h3>");
            sb.append("<div class='ann'><b><span class='pin'>置顶</span>关于遗留系统数据迁移的说明</b><div class='meta'>信息部 · 2026-07-31</div>");
            sb.append("<p style='margin-top:6px;line-height:1.9'>本系统将随新版 OA 上线一并下线，历史数据已迁移至核心区备份服务器 core（10.66.0.20，hosts: core.lidao.local），仅限密钥登录。</p></div>");
            sb.append("<div class='ann'><b>新版 OA 切换期间请假/审批流程</b><div class='meta'>行政部 · 2026-07-20</div>");
            sb.append("<p style='margin-top:6px;line-height:1.9'>切换期间请假审批暂走纸质单 + 邮件，恢复时间另行通知。</p></div>");
            sb.append("</div>");
        } else {
            sb.append("<div class='card'><h3>我的待办</h3><ul>");
            sb.append("<li>【审批】采购申请 · 遗留系统维护合同续签（截止 09-05）</li>");
            sb.append("<li>【工单】打印机 3F 东侧卡纸维修 —— 已指派行政部</li>");
            sb.append("<li>【阅读】《关于遗留系统数据迁移的说明》已发布，请知悉（见公告板）</li>");
            sb.append("</ul></div>");
            sb.append("<div class='card'><h3>系统通知</h3><ul>");
            sb.append("<li>本系统将于新版 OA 上线后停用，请勿再新增数据</li>");
            sb.append("<li>安全部提醒：9 月攻防演练期间本系统将作为观察网段保留</li>");
            sb.append("</ul></div>");
        }
        sb.append("</div><div class='ft'>Lidao Legacy OA · 2019 · Apache Tomcat 8.5 ｜ 系统将下线，数据已迁移</div></body></html>");
        out.println(sb.toString());
    }

    protected void doPost(HttpServletRequest req, HttpServletResponse resp)
            throws ServletException, IOException {
        resp.setContentType("text/html;charset=utf-8");
        PrintWriter out = resp.getWriter();
        String u = req.getParameter("username");
        String p = req.getParameter("password");
        Subject subject = SecurityUtils.getSubject();
        UsernamePasswordToken token = new UsernamePasswordToken(u, p);
        if (req.getParameter("rememberme") != null) {
            token.setRememberMe(true);
        }
        try {
            subject.login(token);
            resp.sendRedirect(req.getContextPath() + "/app");
        } catch (UnknownAccountException | IncorrectCredentialsException e) {
            out.println("<html><body style='font-family:Microsoft YaHei'><h2>登录失败</h2><p>用户名或密码错误。</p><a href='/app'>返回</a></body></html>");
        } catch (AuthenticationException e) {
            out.println("<html><body style='font-family:Microsoft YaHei'><h2>登录失败</h2><p>认证异常。</p><a href='/app'>返回</a></body></html>");
        }
    }
}
