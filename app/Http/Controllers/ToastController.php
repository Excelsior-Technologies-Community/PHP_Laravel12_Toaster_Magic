<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ToastController extends Controller
{
    public function success()
    {
        return redirect('/toaster')->with('success', 'Operation completed successfully!');
    }

    public function error()
    {
        return redirect('/toaster')->with('error', 'Something went wrong!');
    }

    public function warning()
    {
        return redirect('/toaster')->with('warning', 'This is a warning message!');
    }

    public function info()
    {
        return redirect('/toaster')->with('info', 'This is an informational message!');
    }
}