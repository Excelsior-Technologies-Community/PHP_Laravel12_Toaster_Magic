<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ToastController extends Controller
{
    public function success()
    {
        return redirect('/toaster')
            ->with('toast', [
                'type' => 'success',
                'message' => 'Operation completed successfully!'
            ]);
    }

    public function error()
    {
        return redirect('/toaster')
            ->with('toast', [
                'type' => 'error',
                'message' => 'Something went wrong!'
            ]);
    }

    public function warning()
    {
        return redirect('/toaster')
            ->with('toast', [
                'type' => 'warning',
                'message' => 'This is a warning message!'
            ]);
    }

    public function info()
    {
        return redirect('/toaster')
            ->with('toast', [
                'type' => 'info',
                'message' => 'This is an informational message!'
            ]);
    }
}