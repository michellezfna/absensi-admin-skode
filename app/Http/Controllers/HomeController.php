<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kehadiran;
use App\Models\Perizinan; // 🔥 tambahin ini
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $tanggal = Carbon::today()->toDateString();

        /*
        |--------------------------------------------------------------------------
        | 🔔 NOTIF PERIZINAN PENDING
        |--------------------------------------------------------------------------
        */
        $jumlahPerizinanPending = Perizinan::where('status', 'PENDING')->count();


        /*
        |--------------------------------------------------------------------------
        | 📋 DATA USER + KEHADIRAN HARI INI
        |--------------------------------------------------------------------------
        */
        $users = User::with('shift')
            ->orderBy('shift_id')
            ->orderBy('name')
            ->get()
            ->map(function ($user) use ($tanggal) {

                $hadir = Kehadiran::where('user_id', $user->id)
                    ->whereDate('tanggal', $tanggal)
                    ->latest('id')
                    ->first();

                $user->jam_masuk = '-';
                $user->jam_keluar = '-';
                $user->status_view = 'ALPA';
                $user->keterangan = '-';

                if ($hadir) {

                    $user->jam_masuk  = $hadir->jam_masuk ?? '-';
                    $user->jam_keluar = $hadir->jam_keluar ?? '-';

                    if (!empty($hadir->jam_keluar)) {
                        $user->status_view = 'PULANG';
                    } elseif (!empty($hadir->jam_masuk)) {
                        $user->status_view = 'HADIR';
                    }

                    if (in_array($hadir->status, ['IZIN','CUTI','SAKIT'])) {
                        $user->status_view = $hadir->status;
                    }

                    $user->keterangan = $hadir->keterlambatan ?? '-';
                }

                return $user;
            })
            ->groupBy(fn ($user) => $user->shift->nama_shift ?? 'Tanpa Shift');

        return view('home', compact(
            'tanggal',
            'users',
            'jumlahPerizinanPending'
        ));
    }
}