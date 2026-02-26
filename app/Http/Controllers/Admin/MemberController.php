<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Anggota::query();

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('no_hp', 'like', '%' . $request->search . '%');
            });
        }

        $members = $query->orderBy('created_at', 'desc')->paginate(20);

        $counts = [
            'all' => Anggota::count(),
            'pending' => Anggota::pending()->count(),
            'disetujui' => Anggota::disetujui()->count(),
            'ditolak' => Anggota::ditolak()->count(),
        ];

        return view('admin.members.index', compact('members', 'counts'));
    }

    public function show($id)
    {
        $member = Anggota::findOrFail($id);
        return view('admin.members.show', compact('member'));
    }

    public function verify(Request $request, $id)
    {
        $member = Anggota::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:disetujui,ditolak',
            'catatan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $member->update([
            'status' => $request->status,
            'catatan' => $request->catatan
        ]);

        $message = $request->status == 'disetujui'
            ? 'Anggota telah disetujui.'
            : 'Anggota telah ditolak.';

        return redirect()->route('admin.anggota.index')
            ->with('success', $message);
    }

    public function destroy($id)
    {
        $member = Anggota::findOrFail($id);

        // Delete foto
        if ($member->foto && file_exists(public_path($member->foto))) {
            unlink(public_path($member->foto));
        }

        $member->delete();

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil dihapus.');
    }

    public function export()
    {
        $members = Anggota::all();

        $filename = "anggota_oreta_" . date('Y-m-d') . ".csv";

        $handle = fopen(public_path($filename), 'w');

        // Header
        fputcsv($handle, ['Nama', 'Email', 'No HP', 'Alamat', 'Tanggal Lahir', 'Umur', 'Status', 'Tanggal Daftar']);

        // Data
        foreach ($members as $member) {
            fputcsv($handle, [
                $member->nama,
                $member->email,
                $member->no_hp,
                $member->alamat,
                $member->tanggal_lahir->format('d/m/Y'),
                $member->umur,
                $member->status,
                $member->created_at->format('d/m/Y')
            ]);
        }

        fclose($handle);

        return response()->download(public_path($filename))->deleteFileAfterSend(true);
    }
}
