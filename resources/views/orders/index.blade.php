@extends('layouts.app')
@section('title', 'Orders')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Orders</h2>
    <div>
        <a href="{{ route('orders.create') }}" class="btn btn-success">Add</a>
        <a href="{{ route('orders.export') }}" class="btn btn-info">Excel Export</a>
        <a href="{{ route('orders.export.pdf') }}" class="btn btn-danger">PDF Export</a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>Contract No.</th>
                <th>Client Name</th>
                <th>Project Name</th>
                <th>Site Name</th>
                <th>Work Type</th>
                <th>Contract Amount</th>
                <th>Profit Rate</th>
                <th>Completion Date</th>
                <th>Status</th>
                <th>Actions</th>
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
            <td class="text-end">{{ $order->contract_amount ? '¥'.number_format($order->contract_amount) : '-' }}</td>
            <td class="text-end">{{ $order->profit_rate ? number_format($order->profit_rate * 100, 1).'%' : '-' }}</td>
            <td>{{ $order->work_complete_date ?? '-' }}</td>
            <td>{{ $order->status ?? '-' }}</td>
            <td>
                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="10" class="text-center py-4">No data available</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
