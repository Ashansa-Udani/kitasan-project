@extends('layouts.app')
@section('title', __('messages.add'))
@section('content')
<div class="card">
    <div class="card-header">{{ __('messages.add') }} {{ __('messages.estimates') }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('estimates.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>見積番号</label>
                    <input type="text" name="estimate_no" class="form-control" required>
                </div>
                <div class="col-md-2 mb-3">
                    <label>枝番</label>
                    <input type="text" name="branch_no" class="form-control">
                </div>
                <div class="col-md-2 mb-3">
                    <label>ランク</label>
                    <input type="text" name="rank_code" class="form-control">
                </div>
                <div class="col-md-2 mb-3">
                    <label>受注月</label>
                    <input type="number" name="order_month" class="form-control">
                </div>
                <div class="col-md-2 mb-3">
                    <label>売上月</label>
                    <input type="number" name="sales_month" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>提出先</label>
                    <input type="text" name="client_name" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>現場名</label>
                    <input type="text" name="site_name" class="form-control">
                </div>
                <div class="col-md-12 mb-3">
                    <label>工事名称</label>
                    <input type="text" name="work_name" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label>契約区分</label>
                    <input type="text" name="contract_type" class="form-control">
                </div>
                <div class="col-md-3 mb-3">
                    <label>見積作成者</label>
                    <input type="text" name="estimator" class="form-control">
                </div>
                <div class="col-md-3 mb-3">
                    <label>見積金額</label>
                    <input type="number" step="1" name="amount_estimate" class="form-control">
                </div>
                <div class="col-md-3 mb-3">
                    <label>原価</label>
                    <input type="number" step="1" name="cost_estimate" class="form-control">
                </div>
                <div class="col-md-3 mb-3">
                    <label>作成日付</label>
                    <input type="date" name="created_date" class="form-control">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
            <a href="{{ route('estimates.index') }}" class="btn btn-secondary">{{ __('messages.cancel') }}</a>
        </form>
    </div>
</div>
@endsection