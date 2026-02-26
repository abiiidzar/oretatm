<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MemberController extends Controller
{
    public function create()
    {
        return view('member.register');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:anggotas,email',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date|before:today',
            'minat_bakat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->except('foto');
        $data['status'] = 'pending';

        // Handle foto upload
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('uploads/anggota'), $filename);
            $data['foto'] = 'uploads/anggota/' . $filename;
        }

        Anggota::create($data);

        return redirect()->route('home')
            ->with('success', 'Pendaftaran berhasil! Data Anda akan diverifikasi oleh admin.');
    }

    public function checkStatus($email)
    {
        $anggota = Anggota::where('email', $email)->first();

        if (!$anggota) {
            return response()->json(['status' => 'not_found']);
        }

        return response()->json([
            'status' => $anggota->status,
            'nama' => $anggota->nama,
            'tanggal_daftar' => $anggota->created_at->format('d M Y')
        ]);
    }
}
