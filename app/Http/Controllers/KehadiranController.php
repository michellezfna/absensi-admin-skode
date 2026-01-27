<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;

class KehadiranController extends Controller
{
    public function generate()
    {
        Artisan::call('kehadiran:generate');

        return redirect()->back()
            ->with('success', 'Generate kehadiran hari ini berhasil dijalankan.');
    }
}
