<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>写真報告書</title>
    <style>
        body { font-family: "Noto Sans JP", "DejaVu Sans", sans-serif; }
        .cover { text-align: center; margin-top: 50px; }
        .photo-page { page-break-before: avoid; }
        .photo-grid { display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-top: 20px; }
        .photo-card { width: 250px; border: 1px solid #ddd; padding: 10px; text-align: center; }
        .photo-card img { max-width: 100%; height: auto; }
        .caption { margin-top: 8px; font-size: 10pt; }
        .footer { text-align: center; margin-top: 30px; font-size: 9pt; }
    </style>
</head>
<body>
<div class="cover">
    <h1>写真報告書</h1>
    <p>報告書No: {{ $photoReport->report_no }}</p>
    <p>現場名: {{ $order->site_name }}</p>
    <p>説明: {{ $photoReport->description }}</p>
</div>
<div class="photo-page">
    <div class="photo-grid">
        @foreach($photos as $photo)
        <div class="photo-card">
            <img src="{{ public_path('storage/' . $photo->filename) }}" alt="photo">
            <div class="caption">{{ $photo->caption }}</div>
        </div>
        @endforeach
    </div>
</div>
<div class="footer">
    {{ $company }}
</div>
</body>
</html>