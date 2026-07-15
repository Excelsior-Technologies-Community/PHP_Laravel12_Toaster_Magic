<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ToastLog;

class ToastController extends Controller
{
    private function triggerToast(string $type, string $message)
    {
        ToastLog::create(['type' => $type, 'message' => $message]);
        return redirect('/toaster')->with('toasts', [['type' => $type, 'message' => $message]]);
    }

    public function success()
    {
        return $this->triggerToast('success', 'Operation completed successfully!');
    }

    public function error()
    {
        return $this->triggerToast('error', 'Something went wrong!');
    }

    public function warning()
    {
        return $this->triggerToast('warning', 'This is a warning message!');
    }

    public function info()
    {
        return $this->triggerToast('info', 'This is an informational message!');
    }

    public function showAll()
    {
        $toasts = [
            ['type' => 'success', 'message' => 'Operation completed successfully!'],
            ['type' => 'error',   'message' => 'Something went wrong!'],
            ['type' => 'warning', 'message' => 'This is a warning message!'],
            ['type' => 'info',    'message' => 'This is an informational message!'],
        ];

        foreach ($toasts as $t) {
            ToastLog::create(['type' => $t['type'], 'message' => $t['message']]);
        }

        return redirect('/toaster')->with('toasts', $toasts);
    }

    public function custom(Request $request)
    {
        $request->validate([
            'type'    => 'required|in:success,error,warning,info',
            'message' => 'required|string|max:200',
        ]);

        return $this->triggerToast($request->type, $request->message);
    }

    public function history()
    {
        $logs   = ToastLog::latest()->paginate(20);
        $counts = ToastLog::selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');
        return view('history', compact('logs', 'counts'));
    }

    public function clearHistory()
    {
        ToastLog::truncate();
        return redirect('/history')->with('toasts', [['type' => 'success', 'message' => 'History cleared!']]);
    }
}
