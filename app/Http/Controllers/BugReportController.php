<?php

namespace App\Http\Controllers;

use App\Models\BugReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BugReportController extends Controller
{
    public function create(Request $request)
    {
        return view('bug-reports.create', array(
            'source' => config('bug_reports.source', 'ARS'),
            'sourceUrl' => $request->query('source_url', url()->previous()),
            'sourceRoute' => $request->query('source_route', $request->route()->getName()),
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate(array(
            'title' => 'required|string|max:180',
            'description' => 'required|string|max:10000',
            'steps' => 'nullable|string|max:10000',
            'priority' => 'required|in:low,normal,high,critical',
            'source_url' => 'nullable|string|max:2000',
            'source_route' => 'nullable|string|max:180',
            'viewport' => 'nullable|string|max:40',
            'screenshot' => 'nullable|file|image|max:5120',
        ));

        $report = new BugReport($data);
        $report->source = config('bug_reports.source', 'ARS');
        $user = $request->user();
        $report->user_id = optional($user)->getAuthIdentifier();
        $report->reporter_name = $user && method_exists($user, 'name') ? substr((string) $user->name(), 0, 180) : null;
        $report->user_agent = substr((string) $request->userAgent(), 0, 2000);

        if ($request->hasFile('screenshot')) {
            $file = $request->file('screenshot');
            $path = $file->store(config('bug_reports.directory', 'bug-reports'), config('bug_reports.disk', 'local'));
            $report->attachment_path = $path;
            $report->attachment_name = $file->getClientOriginalName();
            $report->attachment_mime = $file->getMimeType();
            $report->attachment_size = $file->getSize();
        }

        $report->save();

        return redirect()->route('bug-reports.create')->with('success', 'Problema reportado com sucesso.');
    }

    public function index(Request $request)
    {
        $query = BugReport::where('source', config('bug_reports.source', 'ARS'));
        foreach (array('status', 'priority') as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->input($filter));
            }
        }
        $reports = $query->latest()->paginate(25)->appends($request->query());
        return view('bug-reports.index', compact('reports'));
    }

    public function show($id)
    {
        $report = BugReport::where('source', config('bug_reports.source', 'ARS'))->findOrFail($id);
        return view('bug-reports.show', compact('report'));
    }

    public function update(Request $request, $id)
    {
        $report = BugReport::where('source', config('bug_reports.source', 'ARS'))->findOrFail($id);
        $report->status = $request->validate(array('status' => 'required|in:new,in_review,fixed,closed'))['status'];
        $report->save();
        return back()->with('success', 'Status atualizado.');
    }

    public function attachment($id)
    {
        $report = BugReport::where('source', config('bug_reports.source', 'ARS'))->findOrFail($id);
        abort_unless($report->attachment_path, 404);
        return Storage::disk(config('bug_reports.disk', 'local'))->download($report->attachment_path, $report->attachment_name);
    }
}
