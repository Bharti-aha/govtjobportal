<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ErrorReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'post_id' => ['nullable', 'exists:posts,id'],
            'url' => ['nullable', 'string', 'max:500'],
            'issue_type' => ['nullable', 'string', 'max:100'],
            'message' => ['required', 'string', 'max:2000'],
            'reporter_email' => ['nullable', 'email', 'max:255'],
            'reporter_name' => ['nullable', 'string', 'max:120'],
        ]);

        if (! empty($data['reporter_name'])) {
            $data['message'] = 'Name: '.$data['reporter_name']."\n\n".$data['message'];
        }
        unset($data['reporter_name']);

        ErrorReport::query()->create($data + ['status' => 'open']);

        if (($data['issue_type'] ?? null) === 'Feedback') {
            return redirect()->to(url()->previous().'#feedback')->with('report_ok', 'Thanks — your feedback was sent to our team.');
        }

        return back()->with('report_ok', 'Thanks — your report was sent to the editorial desk.');
    }
}
