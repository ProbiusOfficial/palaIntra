<?php
namespace app\index\controller;

class About extends Base
{
    public function index()
    {
        $content = <<<HTML
<div class="card">
  <h3>系统关于</h3>
  <table>
    <tr><th style="width:150px">系统名称</th><td>离岛科技内网业务系统（LidaoBiz）</td></tr>
    <tr><th>当前版本</th><td>v2.3 (2026-08 上线)</td></tr>
    <tr><th>开发框架</th><td>ThinkPHP v5.0.23 (build 20180411) <span style="color:#b26a00;font-size:12px">（官方已 EOL，升级迁移排期中）</span></td></tr>
    <tr><th>运行环境</th><td>PHP 7.2 / Apache 2.4 / 容器化部署</td></tr>
    <tr><th>维护单位</th><td>信息部 应用组</td></tr>
    <tr><th>故障申报</th><td>内线 8800 ｜ OA 工单 → 信息部-应用维护</td></tr>
  </table>
</div>
<div class="card">
  <h3>变更记录</h3>
  <ul style="font-size:14px;line-height:2.2;color:#555;margin-left:18px">
    <li>2026-08-18 v2.3 报表中心接入 8 月数据；边界防火墙策略升级 v2（出站收紧）</li>
    <li>2026-06-30 v2.2 订单详情页改版；应用服务器容器化迁移完成</li>
    <li>2026-04-11 v2.1 修复报表导出乱码问题</li>
  </ul>
</div>
HTML;
        return $this->page('系统关于', 'about', $content);
    }
}
