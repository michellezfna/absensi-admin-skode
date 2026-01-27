<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Perizinan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PerizinanController extends Controller
{
    /**
     * User mengajukan perizinan
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis'            => ['required', Rule::in(['IZIN', 'CUTI', 'SAKIT'])],
            'tanggal_mulai'    => ['required', 'date'],
            'tanggal_selesai'  => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'keterangan'       => ['nullable', 'string'],
            'lampiran'         => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($request->hasFile('lampiran')) {
            $validated['lampiran'] = $request->file('lampiran')
                ->store('lampiran_perizinan', 'public');
        }

        $validated['user_id'] = $request->user()->id;

        $validated['status'] = 'PENDING';

        $perizinan = Perizinan::create($validated);

        return response()->json([
            'message' => 'Pengajuan perizinan berhasil dikirim',
        ], 201);
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $perizinan = Perizinan::with('admin:id,nama')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'jenis' => $item->jenis,
                    'tanggal_mulai' => $item->tanggal_mulai,
                    'tanggal_selesai' => $item->tanggal_selesai,
                    'keterangan' => $item->keterangan,
                    'lampiran' => $item->lampiran
                        ? asset('storage/' . $item->lampiran)
                        : null,
                    'status' => $item->status,
                    'approved_by' => $item->admin?->nama, // 👈 NAMA ADMIN
                    'approved_at' => $item->approved_at,
                    'created_at' => $item->created_at,
                ];
            });

        return response()->json([
            'data' => $perizinan
        ]);
    }
}
