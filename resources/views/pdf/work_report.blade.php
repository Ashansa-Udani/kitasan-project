<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>作業報告書</title>
    <style>
        body { font-family: "Noto Sans JP", "DejaVu Sans", sans-serif; font-size: 11pt; }
        .header { text-align: center; margin-bottom: 30px; }
        .title { font-size: 22pt; font-weight: bold; }
        .info-box { border: 1px solid #000; padding: 15px; margin: 20px 0; }
        .label { font-weight: bold; width: 150px; display: inline-block; }
        .signature { text-align: right; margin-top: 50px; }
    </style>
</head>
<body>
<div class="header">
    <div class="title">作業御報告書</div>
    <div>発行日: {{ $workReport->report_date->format('Y年m月d日') }}</div>
</div>
<div class="info-box">
    <div><span class="label">契約番号</span> {{ $order->contract_no }}</div>
    <div><span class="label">件名</span> {{ $order->project_name }}</div>
    <div><span class="label">現場名</span> {{ $order->site_name }}</div>
    <div><span class="label">作業日時</span> {{ $workReport->work_date_start->format('Y/m/d') }} ～ {{ $workReport->work_date_end->format('Y/m/d') }}</div>
    <div><span class="label">作業担当者</span> {{ $workReport->worker_name }}</div>
    <div><span class="label">作業内容</span> {!! nl2br(e($workReport->work_description)) !!}</div>
    <div><span class="label">機器情報</span> {{ $workReport->equipment_info }}</div>
    <div><span class="label">特記事項</span> {{ $workReport->remarks }}</div>
</div>
<div class="signature">
    {{ $company }}<br>印
</div>
</body>
</html>