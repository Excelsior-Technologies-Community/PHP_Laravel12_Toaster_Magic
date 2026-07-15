<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToastLog extends Model
{
    protected $fillable = ['type', 'message'];
}
