<div x-data="{ scannedUuid: @entangle('scannedUuid') }"
     x-init="
        // 1. Jalankan sekali saat inisialisasi, kalau-kalau nilainya sudah ada
        if (scannedUuid) {
            $nextTick(() => {
                const el = document.getElementById('exhibitor-' + scannedUuid);
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }

        // 2. Pasang 'pengamat'. Ini akan berjalan jika scannedUuid
        //    berubah nilainya SETELAH halaman dimuat.
        $watch('scannedUuid', (value) => {
            if (value) {
                // $nextTick menunggu DOM di-update oleh Livewire/Alpine
                $nextTick(() => {
                    const el = document.getElementById('exhibitor-' + value);
                    if (el) {
                        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    } else {
                        console.log('Gagal scroll, elemen tidak ditemukan: exhibitor-' + value);
                    }
                });
            }
        });
     ">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Exhibitors') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <input 
                    wire:model.live="search" 
                    type="text" 
                    placeholder="Search by institute name or booth number..."
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    {{-- Jika ada scannedUuid, nonaktifkan dan beri tahu pengguna --}}
                    @if($scannedUuid) 
                        disabled 
                        title="Fitur pencarian dinonaktifkan saat melihat hasil scan"
                    @endif
                >
                @if($scannedUuid)
                    <p class="text-sm text-gray-600 mt-2">
                        Menampilkan hasil scan untuk exhibitor. Kosongkan parameter 'scanned' di URL untuk mencari.
                    </p>
                @endif
            </div>
            
            <div class="mb-8 flex flex-wrap justify-center gap-4">
                <span class="font-semibold text-gray-700 ml-4">Filter by :</span>
                {{-- Tombol Semua --}}
                <button 
                    wire:click="$set('locationFilter', 'all')"
                    {{-- 
                        Logika Class: 
                        Jika $locationFilter adalah 'all', beri style aktif (biru).
                        Jika bukan, beri style non-aktif (abu-abu).
                    --}}
                    class="px-6 py-2 rounded-lg font-semibold transition-colors
                           {{ $locationFilter === 'all' 
                                ? 'bg-blue-600 text-white shadow-md' 
                                : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}"
                    {{-- Nonaktifkan jika sedang melihat hasil scan --}}
                    @if($scannedUuid) disabled @endif
                >
                    All Cities
                </button>
    
                {{-- Tombol Yogyakarta --}}
                <span class="w-3 h-3 rounded-full bg-blue-500"></span>
                <button 
                    wire:click="$set('locationFilter', 'yogya')"
                    class="px-6 py-2 rounded-lg font-semibold transition-colors
                           {{ $locationFilter === 'yogya' 
                                ? 'bg-blue-600 text-white shadow-md' 
                                : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}"
                    @if($scannedUuid) disabled @endif
                >
                    Yogyakarta
                </button>
    
                {{-- Tombol Jakarta --}}
                <button 
                    wire:click="$set('locationFilter', 'jakarta')"
                    class="px-6 py-2 rounded-lg font-semibold transition-colors
                           {{ $locationFilter === 'jakarta' 
                                ? 'bg-blue-600 text-white shadow-md' 
                                : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}"
                    @if($scannedUuid) disabled @endif
                >
                    Jakarta
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
               @forelse ($exhibitors as $exhibitor)
                    {{-- 
                      MODIFIKASI KARTU:
                      1. Tambahkan id unik: id="exhibitor-{{ $exhibitor->uuid }}"
                      2. Modifikasi kelas CSS:
                         - Jika uuid sama dengan $scannedUuid, beri highlight kuning (BARU DI-SCAN)
                         - Jika tidak, cek apakah id ada di $scannedExhibitorIds, beri highlight hijau (PERNAH DI-SCAN)
                         - Jika tidak, beri border abu-abu (default)
                    --}}
                    <div id="exhibitor-{{ $exhibitor->uuid }}"
                         class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col transition-all duration-300 hover:scale-105 border-2 {{ in_array($exhibitor->id, $scannedExhibitorIds) ? 'border-green-500' : 'border-gray-200' }}" 
                         wire:key="exhibitor-{{ $exhibitor->id }}">

                    {{-- ====================================================== --}}
                    {{-- BAGIAN INI DIMODIFIKASI UNTUK MENAMPILKAN LOGO --}}
                    {{-- ====================================================== --}}
                    <a href="#">
                        @if ($exhibitor->logo_path)
                        {{-- Jika logo ada, tampilkan --}}
                        <img src="{{ asset('storage/' . $exhibitor->logo_path) }}" alt="Logo {{ $exhibitor->nama_instansi }}" class="w-full h-48 object-contain p-4 bg-white">
                        @else
                        {{-- Jika tidak ada, tampilkan placeholder --}}
                        <div class="w-full h-48 bg-gray-100 flex items-center">
                            <i class="fas fa-building text-4xl text-gray-400"></i>
                        </div>
                        @endif
                    </a>

                    <div class="p-6 flex flex-col flex-grow">
                        @if ($exhibitor->booth_number)
                        <span class="bg-blue-100 text-blue-800 text-lg text-center font-semibold rounded mb-2 px-3 py-1 inline-block">
                            No. Booth Yogyakarta: {{ $exhibitor->booth_number }}
                        </span>
                        @endif
                        @if ($exhibitor->booth_number_optional)
                        <span class="bg-yellow-100 text-yellow-800 text-lg text-center font-semibold rounded mb-2 px-3 py-1 inline-block">
                            No. Booth Jakarta: {{ $exhibitor->booth_number_optional }}
                        </span>
                        @endif
                        <h3 class="text-lg font-bold text-gray-900 mt-2">{{ $exhibitor->nama_instansi }}</h3>
                        <p class="text-sm text-gray-600 mt-2 flex-grow">
                            {{-- Tampilkan deskripsi, atau pesan default jika kosong --}}
                            {{ Str::limit($exhibitor->description, 100) ?: 'No description available.' }}
                        </p>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <a href="{{ route('exhibitors.show', $exhibitor->uuid) }}" class="text-blue-600 font-semibold hover:text-blue-800">
                                View Profile &rarr;
                            </a>
                        </div>

                        <div>
                            @if (in_array($exhibitor->id, $scannedExhibitorIds))
                            <span class="mt-4 inline-block bg-green-100 text-green-800 text-sm font-semibold px-3 py-1 rounded">
                                Thank you for visiting this booth.
                            </span>
                            <div class="p-2 mt-2 bg-yellow-100 text-yellow-800 border border-yellow-300 rounded-md text-xs font-light">
                                <p>Please give a rating and mark as a favourite below.</p>
                            </div>
                            @else
                            <span class="mt-4 inline-block bg-gray-100 text-gray-800 text-sm font-semibold px-3 py-1 rounded">
                                You have not visited this booth yet.
                            </span>
                            @endif

                            @if(Auth::check() && in_array($exhibitor->id, $scannedExhibitorIds))
                            <div class="mt-4 flex justify-between items-center">
                                {{-- Sistem Rating Bintang --}}
                                <div class="flex space-x-1" x-data="{
                                rating: {{ $favoritesData[$exhibitor->id]['rating'] ?? 0 }},
                                hoverRating: 0,
                                setRating(rate) {
                                    this.rating = rate;
                                    $wire.setRating({{ $exhibitor->id }}, rate);
                                }
                            }">
                                    <template x-for="star in [1, 2, 3, 4, 5]" :key="star">
                                        <button @click="setRating(star)" @mouseover="hoverRating = star" @mouseleave="hoverRating = 0"
                                            class="text-2xl transition-colors">
                                            <i class="fas fa-star" :class="{
                            'text-yellow-400': hoverRating >= star || rating >= star,
                            'text-gray-300': hoverRating < star && rating < star
                        }"></i>
                                        </button>
                                    </template>
                                </div>

                                {{-- Tombol Love --}}
                                <button wire:click="toggleLove({{ $exhibitor->id }})" class="text-2xl transition-transform hover:scale-125">
                                    @if(isset($favoritesData[$exhibitor->id]) && $favoritesData[$exhibitor->id]['is_loved'])
                                    <i class="fas fa-heart text-red-500"></i>
                                    @else
                                    <i class="far fa-heart text-gray-400"></i>
                                    @endif
                                </button>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <p class="col-span-3 text-center text-gray-500">No exhibitors have been listed yet.</p>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $exhibitors->links() }}
            </div>
        </div>
    </div>
</div>
</div>