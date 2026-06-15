@extends('layouts.app')
@section('title', __('messages.dashboard'))
@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold"><i class="fas fa-tachometer-alt me-2 text-primary"></i>{{ __('messages.dashboard') }}</h4>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card h-100 border-start border-primary border-3">
            <div class="card-body d-flex align-items-center">
                <div class="me-3"><i class="fas fa-file-invoice fa-2x text-primary"></i></div>
                <div>
                    <div class="text-muted small">{{ __('messages.estimates') }}</div>
                    <div class="h3 mb-0 fw-bold">{{ $stats['estimates'] }}</div>
                </div>
                <div class="ms-auto"><a href="{{ route('estimates.index') }}" class="btn btn-sm btn-outline-primary">→</a></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-start border-success border-3">
            <div class="card-body d-flex align-items-center">
                <div class="me-3"><i class="fas fa-clipboard-check fa-2x text-success"></i></div>
                <div>
                    <div class="text-muted small">{{ __('messages.orders') }}</div>
                    <div class="h3 mb-0 fw-bold">{{ $stats['orders'] }}</div>
                </div>
                <div class="ms-auto"><a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-success">→</a></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-start border-info border-3">
            <div class="card-body d-flex align-items-center">
                <div class="me-3"><i class="fas fa-hard-hat fa-2x text-info"></i></div>
                <div>
                    <div class="text-muted small">{{ __('messages.work_reports') }}</div>
                    <div class="h3 mb-0 fw-bold">{{ $stats['work_reports'] }}</div>
                </div>
                <div class="ms-auto"><a href="{{ route('work_reports.index') }}" class="btn btn-sm btn-outline-info">→</a></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 border-start border-warning border-3">
            <div class="card-body d-flex align-items-center">
                <div class="me-3"><i class="fas fa-camera fa-2x text-warning"></i></div>
                <div>
                    <div class="text-muted small">{{ __('messages.photo_reports') }}</div>
                    <div class="h3 mb-0 fw-bold">{{ $stats['photo_reports'] }}</div>
                </div>
                <div class="ms-auto"><a href="{{ route('photo_reports.index') }}" class="btn btn-sm btn-outline-warning">→</a></div>
            </div>
        </div>
    </div>
</div>

<!-- Staff Status + Quick Actions -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="fas fa-users me-2"></i>{{ __('messages.staff_available') }}</div>
            <div class="card-body">
                <form method="POST" action="{{ route('estimates.toggleStaff') }}" class="d-flex flex-wrap gap-2">
                    @csrf
                    @foreach($staff as $s)
                    <button type="submit" name="staff_id" value="{{ $s->id }}"
                        class="staff-badge {{ $s->available ? 'staff-ok' : 'staff-ng' }}">
                        <i class="fas {{ $s->available ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                        {{ $s->name }}
                        <span class="ms-1 small">({{ $s->available ? __('messages.available') : __('messages.unavailable') }})</span>
                    </button>
                    @endforeach
                </form>
                <p class="text-muted small mt-2 mb-0">
                    {{ app()->getLocale()=='ja' ? 'クリックで稼働状況を切り替えできます' : 'Click to toggle availability' }}
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-bolt me-2"></i>{{ app()->getLocale()=='ja' ? 'クイックアクション' : 'Quick Actions' }}
            </div>
            <div class="card-body d-flex flex-wrap gap-2">
                <a href="{{ route('estimates.create') }}" class="btn btn-outline-primary">
                    <i class="fas fa-plus me-1"></i>{{ app()->getLocale()=='ja' ? '見積追加' : 'New Estimate' }}
                </a>
                <a href="{{ route('orders.create') }}" class="btn btn-outline-success">
                    <i class="fas fa-plus me-1"></i>{{ app()->getLocale()=='ja' ? '受注追加' : 'New Order' }}
                </a>
                <a href="{{ route('work_reports.create') }}" class="btn btn-outline-info">
                    <i class="fas fa-plus me-1"></i>{{ app()->getLocale()=='ja' ? '作業報告書' : 'New Work Report' }}
                </a>
                <a href="{{ route('photo_reports.create') }}" class="btn btn-outline-warning">
                    <i class="fas fa-camera me-1"></i>{{ app()->getLocale()=='ja' ? '写真報告書' : 'New Photo Report' }}
                </a>
                <a href="{{ route('estimates.export') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-file-excel me-1"></i>Excel
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Reports & Template Downloads -->
<div class="row g-3 mb-4">

    {{-- DB Data Reports --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-file-download me-2"></i>
                {{ app()->getLocale()=='ja' ? 'レポート出力（DBデータ入り）' : 'Export Reports (with DB Data)' }}
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    {{ app()->getLocale()=='ja' ? 'データベースのデータをテンプレートに自動入力して出力します。' : 'Downloads template files filled with current database data.' }}
                </p>

                {{-- Excel ZIP --}}
                <div class="mb-3">
                    <div class="fw-bold mb-2"><i class="fas fa-file-excel text-success me-1"></i>Excel</div>
                    <a href="{{ route('reports.excel_zip') }}" class="btn btn-success me-2">
                        <i class="fas fa-file-archive me-1"></i>
                        {{ app()->getLocale()=='ja' ? 'Excel 3ファイル ZIP' : 'Excel ZIP (3 files)' }}
                    </a>
                    <div class="mt-2 d-flex flex-wrap gap-2">
                        <a href="{{ route('reports.estimates') }}" class="btn btn-sm btn-outline-success">
                            <i class="fas fa-download me-1"></i>{{ app()->getLocale()=='ja' ? '見積一覧' : 'Estimates' }}
                        </a>
                        <a href="{{ route('reports.orders') }}" class="btn btn-sm btn-outline-success">
                            <i class="fas fa-download me-1"></i>{{ app()->getLocale()=='ja' ? '受注一覧' : 'Orders' }}
                        </a>
                        <a href="{{ route('reports.invoice') }}" class="btn btn-sm btn-outline-success">
                            <i class="fas fa-download me-1"></i>{{ app()->getLocale()=='ja' ? '請求書' : 'Invoice' }}
                        </a>
                    </div>
                </div>

                {{-- PDF ZIP --}}
                <div>
                    <div class="fw-bold mb-2"><i class="fas fa-file-pdf text-danger me-1"></i>PDF</div>
                    <a href="{{ route('reports.pdf_zip') }}" class="btn btn-danger me-2">
                        <i class="fas fa-file-archive me-1"></i>
                        {{ app()->getLocale()=='ja' ? 'PDF 3ファイル ZIP' : 'PDF ZIP (3 files)' }}
                    </a>
                    <div class="mt-2 d-flex flex-wrap gap-2">
                        <a href="{{ route('templates.work_report_pdf') }}" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-download me-1"></i>{{ app()->getLocale()=='ja' ? '作業報告書' : 'Work Report' }}
                        </a>
                        <a href="{{ route('templates.photo_report_pdf') }}" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-download me-1"></i>{{ app()->getLocale()=='ja' ? '写真報告書' : 'Photo Report' }}
                        </a>
                        <a href="{{ route('templates.photo_cover_pdf') }}" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-download me-1"></i>{{ app()->getLocale()=='ja' ? '報告書表紙' : 'Cover' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Blank Templates --}}
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-copy me-2"></i>
                {{ app()->getLocale()=='ja' ? 'ブランクテンプレート' : 'Blank Templates' }}
            </div>
            <div class="card-body">
                <p class="text-muted small mb-3">
                    {{ app()->getLocale()=='ja' ? '元のテンプレートファイル（空白）をダウンロードします。' : 'Download original blank template files.' }}
                </p>
                <div class="fw-bold mb-2"><i class="fas fa-file-excel text-success me-1"></i>Excel</div>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('templates.estimates') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-download me-1"></i>{{ app()->getLocale()=='ja' ? '見積一覧表' : 'Estimates' }}
                    </a>
                    <a href="{{ route('templates.orders') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-download me-1"></i>{{ app()->getLocale()=='ja' ? '受注一覧表' : 'Orders' }}
                    </a>
                    <a href="{{ route('templates.invoice') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-download me-1"></i>{{ app()->getLocale()=='ja' ? '請求書' : 'Invoice' }}
                    </a>
                </div>
                <div class="fw-bold mb-2"><i class="fas fa-file-pdf text-danger me-1"></i>PDF</div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('templates.work_report_pdf') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-download me-1"></i>{{ app()->getLocale()=='ja' ? '作業報告書' : 'Work Report' }}
                    </a>
                    <a href="{{ route('templates.photo_report_pdf') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-download me-1"></i>{{ app()->getLocale()=='ja' ? '写真報告書' : 'Photo Report' }}
                    </a>
                    <a href="{{ route('templates.photo_cover_pdf') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-download me-1"></i>{{ app()->getLocale()=='ja' ? '報告書表紙' : 'Cover' }}
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Recent Tables -->
<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-clock me-2"></i>{{ app()->getLocale()=='ja' ? '最新見積' : 'Recent Estimates' }}</span>
                <a href="{{ route('estimates.index') }}" class="btn btn-sm btn-link p-0">
                    {{ app()->getLocale()=='ja' ? 'すべて見る' : 'View All' }}
                </a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <tbody>
                    @forelse($recentEstimates as $est)
                    <tr>
                        <td class="ps-3">{{ $est->estimate_no }}</td>
                        <td>{{ Str::limit($est->work_name, 25) }}</td>
                        <td class="text-end pe-3">{{ $est->amount_estimate ? '¥'.number_format($est->amount_estimate) : '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center text-muted py-3">{{ __('messages.no_data') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-clock me-2"></i>{{ app()->getLocale()=='ja' ? '最新受注' : 'Recent Orders' }}</span>
                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-link p-0">
                    {{ app()->getLocale()=='ja' ? 'すべて見る' : 'View All' }}
                </a>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td class="ps-3">{{ $order->contract_no }}</td>
                        <td>{{ Str::limit($order->project_name, 25) }}</td>
                        <td class="text-end pe-3">¥{{ number_format($order->contract_amount) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center text-muted py-3">{{ __('messages.no_data') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection