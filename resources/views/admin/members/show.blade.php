@extends('layouts.admin')

@section('title', 'Detail Anggota')
@section('page-title', 'Detail Anggota')

@section('content')
<div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
    <div class="p-6 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Informasi Anggota</h3>
        <div class="flex items-center space-x-2">
            @if($member->status == 'pending')
            <button onclick="openVerifyModal({{ $member->id }}, '{{ $member->nama }}')"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-check-circle mr-2"></i>
                Verifikasi
            </button>
            @endif
            <a href="{{ route('admin.anggota.index') }}"
               class="border border-gray-300 dark:border-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800">
                Kembali
            </a>
        </div>
    </div>

    <div class="p-6">
        <div class="grid md:grid-cols-3 gap-6">
            <!-- Foto -->
            <div class="text-center">
                <div class="w-48 h-48 mx-auto rounded-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                    @if($member->foto)
                        <img src="{{ asset($member->foto) }}" alt="{{ $member->nama }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-user text-5xl text-gray-400"></i>
                        </div>
                    @endif
                </div>
                <span class="inline-block mt-3 px-3 py-1 text-sm rounded-full
                    @if($member->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($member->status == 'disetujui') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800 @endif">
                    {{ ucfirst($member->status) }}
                </span>
            </div>

            <!-- Data Diri -->
            <div class="md:col-span-2 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Nama Lengkap</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $member->nama }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $member->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">No HP</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $member->no_hp }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Tanggal Lahir</p>
                        <p class="font-medium text-gray-900 dark:text-white">
                            {{ $member->tanggal_lahir->format('d F Y') }} ({{ $member->umur }} tahun)
                        </p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Alamat</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $member->alamat }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Minat / Bakat</p>
                        <p class="font-medium text-gray-900 dark:text-white">{{ $member->minat_bakat ?: '-' }}</p>
                    </div>
                </div>

                <div class="pt-4 border-t dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tanggal Pendaftaran</p>
                    <p class="font-medium text-gray-900 dark:text-white">{{ $member->created_at->format('d F Y H:i') }}</p>
                </div>

                @if($member->catatan)
                <div class="pt-4 border-t dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Catatan</p>
                    <p class="font-medium text-gray-900 dark:text-white">{{ $member->catatan }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Verify Modal -->
<div id="verifyModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-xl max-w-md w-full mx-4">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Verifikasi Anggota</h3>
        </div>

        <form id="verifyForm" method="POST" class="p-6">
            @csrf
            <input type="hidden" name="status" id="verifyStatus">

            <div class="mb-4">
                <p class="text-gray-600 dark:text-gray-400 mb-4" id="verifyMessage"></p>

                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Catatan (opsional)
                </label>
                <textarea name="catatan"
                          rows="3"
                          class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent"
                          placeholder="Tambahkan catatan jika perlu"></textarea>
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button"
                        onclick="closeVerifyModal()"
                        class="px-4 py-2 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-primary text-black rounded-lg font-semibold hover:bg-primary/90">
                    Konfirmasi
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openVerifyModal(id, name) {
    document.getElementById('verifyModal').classList.remove('hidden');
    document.getElementById('verifyModal').classList.add('flex');
    document.getElementById('verifyMessage').innerText = `Verifikasi pendaftaran untuk ${name}`;
    document.getElementById('verifyForm').action = `/admin/anggota/${id}/verify`;
}

function closeVerifyModal() {
    document.getElementById('verifyModal').classList.add('hidden');
    document.getElementById('verifyModal').classList.remove('flex');
}

function setStatus(status) {
    document.getElementById('verifyStatus').value = status;
}
</script>
@endpush
@endsection
