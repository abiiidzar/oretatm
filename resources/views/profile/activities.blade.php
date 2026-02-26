@extends('layouts.admin')

@section('title', 'Riwayat Aktivitas')
@section('page-title', 'Riwayat Aktivitas')

@section('content')
<div class="bg-white dark:bg-[#1C1C1C] rounded-xl shadow-sm border border-gray-100 dark:border-gray-800">
    <div class="p-6 border-b border-gray-100 dark:border-gray-800">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Log Aktivitas</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Riwayat aktivitas Anda di sistem</p>
    </div>

    <div class="p-6">
        @if($activities->count() > 0)
            <div class="space-y-4">
                @foreach($activities as $activity)
                <div class="flex items-start space-x-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                    <div class="flex-shrink-0">
                        @if($activity->type == 'info')
                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-info-circle text-blue-600 dark:text-blue-400"></i>
                            </div>
                        @elseif($activity->type == 'warning')
                            <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-900/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-400"></i>
                            </div>
                        @else
                            <div class="w-10 h-10 bg-red-100 dark:bg-red-900/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-times-circle text-red-600 dark:text-red-400"></i>
                            </div>
                        @endif
                    </div>

                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <p class="font-medium text-gray-900 dark:text-white">{{ $activity->description }}</p>
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>

                        <div class="flex items-center space-x-4 text-xs text-gray-500 dark:text-gray-400">
                            <span><i class="fas fa-globe mr-1"></i> {{ $activity->ip_address ?? 'Unknown' }}</span>
                            <span><i class="fas fa-clock mr-1"></i> {{ $activity->created_at->format('d M Y H:i:s') }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $activities->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-history text-5xl text-gray-300 dark:text-gray-700 mb-4"></i>
                <p class="text-gray-500 dark:text-gray-400">Belum ada aktivitas</p>
            </div>
        @endif
    </div>
</div>
@endsection
