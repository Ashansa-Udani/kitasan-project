<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>受注一覧表</title>
    <style>
        body        { font-family: "Noto Sans JP", "DejaVu Sans", sans-serif; font-size: 9pt; margin: 15px; }
        .header     { text-align: center; margin-bottom: 14px; }
        .title      { font-size: 18pt; font-weight: bold; }
        .company    { text-align: right; font-size: 8.5pt; margin-bottom: 10px; }
        .meta       { margin-bottom: 10px; }
        table       { width: 100%; border-collapse: collapse; }
        th, td      { border: 1px solid #555; padding: 4px 6px; }
        th          { background: #D9E1F2; font-weight: bold; text-align: center; white-space: nowrap; }
        td.num      { text-align: right; white-space: nowrap; }
        tfoot td    { font-weight: bold; background: #f0f0f0; }
        .footer     { margin-top: 20px; text-align: right; font-size: 8pt; }
    </style>
</head>
<body>

<div class="company">
    {{ $company }}&nbsp;&nbsp;発行日: {{ now()->format('Y年m月d日') }}
</div>

<div class="header">
    <div class="title">受注一覧表</div>
</div>

<div class="meta">
    件数: <strong>{{ $orders->count() }}件</strong>
    &nbsp;&nbsp;
    契約金額合計: <strong>¥{{ number_format($orders->sum('contract_amount')) }}</strong>
    &nbsp;&nbsp;
    原価合計: <strong>¥{{ number_format($orders->sum('cost_amount')) }}</strong>
</div>

<table>
    <thead>
        <tr>
            <th>契約番号</th>
            <th>顧客名</th>
            <th>工事名称</th>
            <th>現場名</th>
            <th>工事種別</th>
            <th>契約金額</th>
            <th>原価</th>
            <th>利益率</th>
            <th>工事完了日</th>
            <th>ステータス</th>
        </tr>
    </thead>
    <tbody>
        @forelse($orders as $order)
        <tr>
            <td>{{ $order->contract_no }}</td>
            <td>{{ $order->client_name }}</td>
            <td>{{ $order->project_name }}</td>
            <td>{{ $order->site_name }}</td>
            <td>{{ $order->work_type }}</td>
            <td class="num">{{ $order->contract_amount ? '¥'.number_format($order->contract_amount) : '-' }}</td>
            <td class="num">{{ $order->cost_amount ? '¥'.number_format($order->cost_amount) : '-' }}</td>
            <td class="num">{{ $order->profit_rate ? number_format($order->profit_rate * 100, 1).'%' : '-' }}</td>
            <td>{{ $order->work_complete_date ?? '-' }}</td>
            <td>{{ $order->status ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="10" style="text-align:center; padding:16px;">データがありません</td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5" style="text-align:right;">合計</td>
            <td class="num">¥{{ number_format($orders->sum('contract_amount')) }}</td>
            <td class="num">¥{{ number_format($orders->sum('cost_amount')) }}</td>
            <td colspan="3"></td>
        </tr>
    </tfoot>
</table>

<div class="footer">{{ $company }}</div>

</body>
</html>
