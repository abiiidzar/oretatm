@extends('layouts.admin')

@section('title', 'Anggota')
@section('page-title', 'Manajemen Anggota')

@section('content')
<div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
    <div class="p-6 border-b border-gray-100 dark:border-gray-800">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Anggota</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kelola data anggota ORETA</p>
            </div>
            <div class="flex items-center space-x-3 mt-4 md:mt-0">
                <a href="{{ route('admin.anggota.export') }}"
                   class="bg-green-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-green-700 transition inline-flex items-center">
                    <i class="fas fa-download mr-2"></i>
                    Export Excel
                </a>
            </div>
        </div>

        <!-- Filter Status -->
        <div class="flex flex-wrap gap-2 mt-4">
            <a href="{{ route('admin.anggota.index') }}"
               class="px-3 py-1 rounded-full text-sm {{ !request('status') ? 'bg-primary text-black' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.anggota.index', ['status' => 'pending']) }}"
               class="px-3 py-1 rounded-full text-sm {{ request('status') == 'pending' ? 'bg-yellow-500 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200' }}">
                Pending ({{ $counts['pending'] }})
            </a>
            <a href="{{ route('admin.anggota.index', ['status' => 'disetujui']) }}"
               class="px-3 py-1 rounded-full text-sm {{ request('status') == 'disetujui' ? 'bg-green-500 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200' }}">
                Disetujui ({{ $counts['disetujui'] }})
            </a>
            <a href="{{ route('admin.anggota.index', ['status' => 'ditolak']) }}"
               class="px-3 py-1 rounded-full text-sm {{ request('status') == 'ditolak' ? 'bg-red-500 text-white' : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200' }}">
                Ditolak ({{ $counts['ditolak'] }})
            </a>
        </div>

        <!-- Search -->
        <form action="{{ route('admin.anggota.index') }}" method="GET" class="mt-4">
            <div class="flex gap-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama, email, atau no HP..."
                       class="flex-1 px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary focus:border-transparent">
                <button type="submit" class="bg-primary text-black px-4 py-2 rounded-lg hover:bg-primary/90">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>

    <div class="p-6">
        @if(session('success'))
        <div class="mb-4 bg-green-100 dark:bg-green-900/20 border border-green-400 dark:border-green-800 text-green-700 dark:text-green-300 px-4 py-3 rounded relative">
            {{ session('success') }}
        </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Foto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">No HP</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Tanggal Daftar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($members as $index => $member)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                            {{ $members->firstItem() + $index }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                                @if($member->foto)
                                    <img src="{{ asset($member->foto) }}" alt="{{ $member->nama }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                            {{ $member->nama }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                            {{ $member->email }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                            {{ $member->no_hp }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                            {{ $member->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs rounded-full
                                @if($member->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($member->status == 'disetujui') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucfirst($member->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.anggota.show', $member->id) }}"
                                   class="text-blue-600 hover:text-blue-900 dark:text-blue-400">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($member->status == 'pending')
                                <button onclick="openVerifyModal({{ $member->id }}, '{{ $member->nama }}')"
                                        class="text-green-600 hover:text-green-900 dark:text-green-400">
                                    <i class="fas fa-check-circle"></i>
                                </button>
                                @endif
                                <form action="{{ route('admin.anggota.destroy', $member->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data anggota ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                            <i class="fas fa-users text-4xl mb-3"></i>
                            <p>Tidak ada data anggota</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $members->withQueryString()->links() }}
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
