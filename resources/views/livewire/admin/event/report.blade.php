<div>
    {{-- Slot Header untuk Judul Halaman --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Laporan Kehadiran: <span class="font-bold">{{ $event->getTranslation('name', 'en') }}</span>
            </h2>
            <a href="{{ route('admin.events.index') }}" 
               wire:navigate 
               class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-bold text-xs rounded-md uppercase tracking-wider">
                &larr; Kembali ke Daftar Event
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- 1. Kartu Statistik Utama (Total & Unik) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                
                {{-- Kartu Total Pendaftar --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">
                            Total Pendaftar
                        </h3>
                        <p class="mt-1 text-4xl font-semibold text-gray-900">
                            {{ number_format($totalRegistrations) }}
                        </p>
                    </div>
                </div>

                {{-- Kartu Total Hadir (Unik) --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">
                            Total Hadir (Unik)
                        </h3>
                        <p class="mt-1 text-4xl font-semibold text-green-600">
                            {{ number_format($uniqueAttendees) }}
                        </p>
                        @if($totalRegistrations > 0)
                        <span class="text-sm text-gray-500">
                            ({{ round(($uniqueAttendees / $totalRegistrations) * 100, 1) }}% Show-up Rate)
                        </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- 2. Kartu Rincian Harian --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">
                        Rincian Check-in Harian
                    </h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Tanggal
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Jumlah Check-in
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($dailyBreakdown as $day)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{-- Format tanggal agar mudah dibaca (cth: 07 Nov 2025) --}}
                                        {{ \Carbon\Carbon::parse($day->checkin_date)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                        {{ number_format($day->count) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                        Belum ada data check-in untuk event ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>

        </div>
    </div>
</div>