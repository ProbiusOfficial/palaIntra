<?php
namespace app\index\controller;

class Index extends Base
{
    public function index()
    {
        $rows = '';
        foreach ($this->orders() as $o) {
            $cls = ($o[4] === '已回款') ? 'tag' : 'tag warn';
            $rows .= "<tr><td><a href=\"/index.php?s=/index/order/detail?id={$o[0]}\">{$o[0]}</a></td><td>{$o[1]}</td>"
                . "<td>{$o[2]}</td><td>¥ " . number_format($o[3], 2) . "</td><td><span class=\"{$cls}\">{$o[4]}</span></td><td>{$o[5]}</td></tr>";
        }
        $content = <<<HTML
<div class="card">
  <h3>本月经营概览（2026-08）</h3>
  <div class="stats">
    <div><b>4,287,000</b><p>本月销售额(元)</p></div>
    <div><b>6</b><p>新增订单</p></div>
    <div><b>2</b><p>实施中项目</p></div>
    <div><b>98.6%</b><p>回款率</p></div>
  </div>
</div>
<div class="card">
  <h3>最新订单 <a style="float:right;font-size:12px;color:#888" href="/index.php?s=/index/order">全部订单 &raquo;</a></h3>
  <table><tr><th>订单号</th><th>客户</th><th>项目</th><th>金额</th><th>状态</th><th>日期</th></tr>{$rows}</table>
</div>
<div class="card">
  <h3>系统通知</h3>
  <ul style="font-size:14px;line-height:2.2;color:#555;margin-left:18px">
    <li>【维护】运维平台已迁移至容器化部署，日常巡检走新平台（仅运维网段可达）</li>
    <li>【安全】请勿将本系统口令与外部系统共用，安全部将于 9 月开展口令专项审计</li>
    <li>【公告】报表中心已接入 8 月数据，请各部门负责人核对</li>
  </ul>
</div>
HTML;
        return $this->page('系统首页', 'home', $content);
    }
}
