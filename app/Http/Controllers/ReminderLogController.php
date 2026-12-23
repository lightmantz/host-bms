<?php

namespace App\Http\Controllers;

use App\Models\ReminderLog;
use Illuminate\Http\Request;

class ReminderLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ReminderLog::query();

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }
        if ($type = $request->string('reminder_type')->toString()) {
            $query->where('reminder_type', 'like', "{$type}%");
        }

        $logs = $query->orderByDesc('created_at')->paginate(30)->withQueryString();

        $summary = [
            'sent'   => ReminderLog::where('status', 'sent')->count(),
            'failed' => ReminderLog::where('status', 'failed')->count(),
            'today'  => ReminderLog::whereDate('created_at', now())->count(),
        ];

        return view('reminders.index', compact('logs', 'summary'));
    }
}