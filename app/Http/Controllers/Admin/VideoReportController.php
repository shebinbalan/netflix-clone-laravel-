<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VideoReport;

class VideoReportController extends Controller
{
    public function index()
    {
        $reports = VideoReport::with('user', 'video')->latest()->paginate(20);
        return view('admin.reports.index', compact('reports'));
    }

    public function destroy(VideoReport $report)
    {
        $report->delete();
        return back()->with('success', 'Report deleted.');
    }

    public function resolve(VideoReport $report)
{
    $report->update(['resolved_at' => now()]);
    return back()->with('success', 'Report marked as resolved.');
}
public function markResolved(VideoReport $report)
{
    $report->resolved_at = now();
    $report->save();

    return back()->with('success', 'Marked as resolved.');
}
}
