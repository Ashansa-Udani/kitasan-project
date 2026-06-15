@extends('layouts.app')
@section('title', __('messages.estimates'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>{{ __('messages.estimates') }}</h2>
    <div>
        <a href="{{ route('estimates.create') }}" class="btn btn-success">{{ __('messages.add') }}</a>
        <a href="{{ route('estimates.export') }}" class="btn btn-info">{{ __('messages.export_excel') }}</a>
    </div>
</div>

<!-- Staff Availability Card -->
<div class="card mb-4">
    <div class="card-header">{{ __('messages.staff_available') }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('estimates.toggleStaff') }}" class="row g-2">
            @csrf
            @foreach($staff as $s)
            <div class="col-auto">
                <button type="submit" name="staff_id" value="{{ $s->id }}" class="btn btn-sm {{ $s->available ? 'btn-success' : 'btn-danger' }}">
                    {{ $s->name }} : {{ $s->available ? __('messages.acceptable') : __('messages.not_acceptable') }}
                </button>
            </div>
            @endforeach
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr><th>{{ __('messages.estimate_no') }}</th><th>{{ __('messages.client') }}</th><th>{{ __('messages.work_name') }}</th><th>{{ __('messages.amount') }}</th><th>粗利益率</th><th>{{ __('messages.budget_check') }}</th><th>{{ __('messages.status') }}</th><th>{{ __('messages.actions') }}</th></tr>
        </thead>
        <tbody>
        @foreach($estimates as $est)
        @php
            $profitRate = $est->profit_rate;
            $budgetOk = $profitRate >= $minProfitRate;
        @endphp
        <tr>
            <td>{{ $est->estimate_no }}</td>
            <td>{{ $est->client_name }}</td>
            <td>{{ $est->work_name }}</td>
            <td>{{ number_format($est->amount_estimate) }} {{ __('messages.amount') }}</td>
            <td>{{ round($profitRate * 100, 1) }}%</td>
            <td class="{{ $budgetOk ? 'table-success' : 'table-danger' }}">{{ $budgetOk ? __('messages.acceptable') : __('messages.not_acceptable') }}</td>
            <td>{{ __('messages.status_'.$est->status) ?? $est->status }}</td>
            <td>
                <a href="{{ route('estimates.show', $est) }}" class="btn btn-sm btn-info">{{ __('messages.view') }}</a>
                <a href="{{ route('estimates.edit', $est) }}" class="btn btn-sm btn-warning">{{ __('messages.edit') }}</a>
                <form action="{{ route('estimates.destroy', $est) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('削除しますか？')">{{ __('messages.delete') }}</button>
                </form>
                <a href="{{ route('estimates.invoice', $est) }}" class="btn btn-sm btn-secondary">請求書PDF</a>
            </td>
        </tr>
        @endforeach
        </tbody>
        <thead class="table-dark">
    <tr>
        <th>{{ __('messages.estimate_no') }}</th>
        <th>{{ __('messages.client') }}</th>
        <th>{{ __('messages.site_name') }}</th>
        <th>{{ __('messages.work_name') }}</th>
        <th>{{ __('messages.contract_type') }}</th>
        <th>{{ __('messages.amount_estimate') }}</th>
        <th>{{ __('messages.profit_rate') }}</th>
        <th>{{ __('messages.budget_check') }}</th>
        <th>{{ __('messages.status') }}</th>
        <th>{{ __('messages.actions') }}</th>
    </tr>
</thead>
    </table>
</div>
@endsection