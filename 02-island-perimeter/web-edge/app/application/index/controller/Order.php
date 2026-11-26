<?php
namespace app\index\controller;

class Order extends Base
{
    public function index()
    {
        $rows = '';
        foreach ($this->orders() as $o) {
            $cls = ($o[4] === '已回款') ? 'tag' : 'tag warn';
            $rows .= "<tr><td><a href=\"/index.php?s=/index/order/detail?id={$o[0]}\">{$o[0]}</a></td><td>{$o[1]}</td>"
                . "<td>{$o[2]}</td><td>¥ " . number_format($o[3], 2) . "</td><td><span class=\"{$cls}\">{$o[4]}</span></td><td>{$o[5]}</td></tr>";
        }
        $total = array_sum(array_column($this->orders(), 3));
        $content = <<<HTML
<div class="card">
  <h3>订单列表 <span style="float:right;font-weight:400;font-size:13px;color:#888">合计: ¥ {$total}</span></h3>
  <table><tr><th>订单号</th><th>客户</th><th>项目</th><th>金额</th><th>状态</th><th>日期</th></tr>{$rows}</table>
</div>
HTML;
        return $this->page('订单系统', 'order', $content);
    }

    public function detail()
    {
        $id   = $this->request->param('id', '');
        $find = null;
        foreach ($this->orders() as $o) {
            if ($o[0] === $id) { $find = $o; break; }
        }
        if ($find === null) {
            $content = '<div class="card"><h3>订单详情</h3><p>订单不存在</p></div>';
            return $this->page('订单详情', 'order', $content);
        }
        $steps = [['下单', $find[5]], ['合同签订', date('Y-m-d', strtotime($find[5]) + 3 * 86400)], ['项目实施', date('Y-m-d', strtotime($find[5]) + 10 * 86400)], ['验收回款', ($find[4] === '已回款' ? date('Y-m-d', strtotime($find[5]) + 25 * 86400) : '待定')]];
        $tl = '';
        foreach ($steps as $i => $s) {
            $tl .= "<li><b>{$s[0]}</b> —— {$s[1]}</li>";
        }
        $content = "<div class=\"card\"><h3>订单详情 {$find[0]}</h3>
<table>
<tr><th style=\"width:120px\">客户</th><td>{$find[1]}</td></tr>
<tr><th>项目名称</th><td>{$find[2]}</td></tr>
<tr><th>合同金额</th><td>¥ " . number_format($find[3], 2) . "</td></tr>
<tr><th>当前状态</th><td><span class=\"tag\">{$find[4]}</span></td></tr>
<tr><th>项目里程碑</th><td><ul style=\"margin-left:16px;line-height:2\">{$tl}</ul></td></tr>
</table>
<p style=\"margin-top:14px\"><a href=\"/index.php?s=/index/order\">&laquo; 返回列表</a></p></div>";
        return $this->page('订单详情', 'order', $content);
    }
}
