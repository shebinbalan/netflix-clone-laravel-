@extends('admin-module.app')

@section('content')
<div class="container">
    <h2>User Reports</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User</th>
                <th>Type</th>
                <th>Video</th>
                <th>Reason</th>
                <th>Reported At</th>
                <th>Resolved?</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
            <tr>
                <td>{{ $report->user->name ?? '—' }}</td>
                <td>{{ $report->report_type }}</td>
                <td>
                    @if($report->video)
                        <a href="{{ route('admin.videos.show', $report->video->id) }}">{{ $report->video->title }}</a>
                    @else
                        <em>Deleted Video</em>
                    @endif
                </td>
                <td>{{ $report->reason }}</td>
                <td>{{ $report->created_at->diffForHumans() }}</td>
                <td>
                   <td>
                    @if($report->resolved_at)
                        <span class="badge bg-success">✅ Resolved</span>
                    @else
                        <span class="badge bg-warning text-dark">🕒 Pending</span>
                    @endif
                </td>
                
                <td>
                    @if(!$report->resolved_at)
                        <form action="{{ route('admin.reports.resolve', $report->id) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-success">✅ Resolve</button>
                        </form>
                    @endif

                    <form action="{{ route('admin.reports.destroy', $report->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete report?')">🗑️</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center">No reports yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $reports->links() }}
</div>
@endsection
