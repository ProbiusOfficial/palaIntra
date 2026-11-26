<?php
namespace app\index\controller;

class Report extends Base
{
    public function index()
    {
        $monthly = [
            ['2026-03', 2860000], ['2026-04', 3420000], ['2026-05', 2980000],
            ['2026-06', 4110000], ['2026-07', 3760000], ['2026-08', 4287000],
        ];
        $max  = max(array_column($monthly, 1));
        $bars = '';
        foreach ($monthly as [$m, $v]) {
            $w = (int)round($v / $max * 420);
            $bars .= "<tr><td style=\"width:70px\">{$m}</td><td><span class=\"bar\" style=\"width:{$w}px\"></span>&nbsp;&nbsp;¥ " . number_format($v) . "</td></tr>";
        }
        $depts = [
            ['安全服务部', 1680000, '62%'], ['产品研发部', 1240000, '46%'], ['系统集成部', 967000, '38%'], ['运维服务部', 400000, '21%'],
        ];
        $deptRows = '';
        foreach ($depts as [$d, $v, $kpi]) {
            $deptRows .= "<tr><td>{$d}</td><td>¥ " . number_format($v) . "</td><td>{$kpi}</td><td><span class=\"tag\">达标</span></td></tr>";
        }
        $content = <<<HTML
<div class="card">
  <h3>月度销售额（近 6 个月）</h3>
  <table>{$bars}</table>
</div>
<div class="card">
  <h3>部门 KPI 完成情况（2026-08）</h3>
  <table><tr><th>部门</th><th>销售额</th><th>KPI</th><th>状态</th></tr>{$deptRows}</table>
</div>
<div class="card">
  <h3>报表下载</h3>
  <ul style="font-size:14px;line-height:2.2;color:#555;margin-left:18px">
    <li>2026-08 月度经营分析报告.pdf <span style="color:#aaa;font-size:12px">（经 OA 审批后可下载）</span></li>
    <li>2026 Q2 季度安全服务复盘.xlsx</li>
  </ul>
</div>
HTML;
        return $this->page('报表中心', 'report', $content);
    }
}
