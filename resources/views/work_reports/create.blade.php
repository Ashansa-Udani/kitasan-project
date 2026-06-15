@extends('layouts.app')
@section('title', __('messages.add'))
@section('content')
<div class="card">
    <div class="card-header">{{ __('messages.add') }} {{ __('messages.work_reports') }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('work_reports.store') }}">
            @csrf
            <div class="mb-3">
                <label>受注</label>
                <select name="order_id" class="form-control" required>
                    <option value="">選択してください</option>
                    @foreach($orders as $order)
                    <option value="{{ $order->id }}">{{ $order->contract_no }} - {{ $order->project_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3"><label>報告日</label><input type="date" name="report_date" class="form-control" required></div>
                <div class="col-md-4 mb-3"><label>作業開始日</label><input type="date" name="work_date_start" class="form-control" required></div>
                <div class="col-md-4 mb-3"><label>作業終了日</label><input type="date" name="work_date_end" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label>作業担当者</label><input type="text" name="worker_name" class="form-control" required></div>
                <div class="col-md-12 mb-3"><label>作業内容</label><textarea name="work_description" class="form-control" rows="5" required></textarea></div>
                <div class="col-md-12 mb-3"><label>機器情報</label><textarea name="equipment_info" class="form-control" rows="3"></textarea></div>
                <div class="col-md-12 mb-3"><label>特記事項</label><textarea name="remarks" class="form-control" rows="2"></textarea></div>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
            <a href="{{ route('work_reports.index') }}" class="btn btn-secondary">{{ __('messages.cancel') }}</a>
        </form>
    </div>
</div>
@endsection
