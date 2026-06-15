<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>御請求書</title>
    <style>
        body { font-family: "Noto Sans JP", "DejaVu Sans", sans-serif; font-size: 11pt; }
        .header { text-align: center; margin-bottom: 30px; }
        .title { font-size: 24pt; font-weight: bold; }
        .company-info { text-align: right; margin-bottom: 20px; }
        .invoice-details { margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .total-row { font-weight: bold; background: #f9f9f9; }
        .bank-info { margin-top: 40px; font-size: 9pt; }
    </style>
</head>
<body>
<div class="header">
    <div class="title">御請求書</div>
    <div>発行日: {{ now()->format('Y年m月d日') }}</div>
</div>
<div class="company-info">
    〒595-0036<br>
    大阪府泉大津市昭和町9番54-10号<br>
    {{ $company }}<br>
    TEL:0725-25-5991<br>
    登録番号: T5-1201-0106-9372
</div>
<div class="invoice-details">
    <div>請求先: {{ $estimate->client_name }} 御中</div>
    <div>見積番号: {{ $estimate->estimate_no }}</div>
    <div>工事名称: {{ $estimate->work_name }}</div>
</div>
<table>
    <thead>
        <tr><th>No.</th><th>品名</th><th>数量</th><th>単位</th><th>単価</th><th>金額</th></tr>
    </thead>
    <tbody>
        <tr><td>1</td><td>{{ $estimate->work_name }}</td><td>1</td><td>式</td><td>{{ number_format($estimate->amount_estimate) }}</td><td>{{ number_format($estimate->amount_estimate) }}</td></tr>
    </tbody>
    <tfoot>
        <tr><td colspan="5" style="text-align:right">小計</td><td>{{ number_format($estimate->amount_estimate) }}</td></tr>
        <tr><td colspan="5" style="text-align:right">消費税(10%)</td><td>{{ number_format($estimate->amount_estimate * 0.1) }}</td></tr>
        <tr class="total-row"><td colspan="5" style="text-align:right">合計</td><td>{{ number_format($estimate->amount_estimate * 1.1) }}</td></tr>
    </tfoot>
</table>
<div class="bank-info">
    <strong>お振込先</strong><br>
    銀 行 名: 住信SBIネット銀行 (0038)<br>
    支 店 名: 法人第一支店 (106)<br>
    口座番号: 普通 2414248<br>
    口座名義: カ）キタサンコウギョウ
</div>
</body>
</html>