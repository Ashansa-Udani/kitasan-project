@extends('layouts.app')
@section('title', 'Work Reports')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Work Reports</h2>
    <div>
        <a href="{{ route('work_reports.create') }}" class="btn btn-success">New</a>
        <a href="{{ route('work_reports.export') }}" class="btn btn-info">Excel Export</a>
    </div>
</div>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Report No.</th>
                <th>Contract No.</th>
                <th>Project Name</th>
                <th>Work Date</th>
                <th>Worker</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($reports as $report)
        <tr>
            <td>{{ $report->report_no }}</td>
            <td>{{ $report->order->contract_no }}</td>
            <td>{{ $report->order->project_name }}</td>
            <td>{{ $report->work_date_start->format('Y/m/d') }} ~ {{ $report->work_date_end->format('Y/m/d') }}</td>
            <td>{{ $report->worker_name }}</td>
            <td>
                <a href="{{ route('work_reports.show', $report) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('work_reports.pdf', $report) }}" class="btn btn-sm btn-secondary">PDF</a>
                <form action="{{ route('work_reports.destroy', $report) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center py-4">No data available</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
