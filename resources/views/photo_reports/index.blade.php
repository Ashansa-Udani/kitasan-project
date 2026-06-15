@extends('layouts.app')
@section('title', 'Photo Reports')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Photo Reports</h2>
    <a href="{{ route('photo_reports.create') }}" class="btn btn-success">New</a>
</div>
<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Report No.</th>
                <th>Contract No.</th>
                <th>Project Name</th>
                <th>Description</th>
                <th>Photo Count</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($reports as $report)
        <tr>
            <td>{{ $report->report_no }}</td>
            <td>{{ $report->order->contract_no }}</td>
            <td>{{ $report->order->project_name }}</td>
            <td>{{ Str::limit($report->description, 50) }}</td>
            <td>{{ $report->photos->count() }} photos</td>
            <td>
                <a href="{{ route('photo_reports.show', $report) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('photo_reports.pdf', $report) }}" class="btn btn-sm btn-secondary">PDF</a>
                <form action="{{ route('photo_reports.destroy', $report) }}" method="POST" style="display:inline;">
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
