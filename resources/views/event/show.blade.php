<x-app-layout>
    {{-- HEADER UTAMA DENGAN BANNER DI ATAS --}}
    <div class="bg-white">
        <div class="max-w-7xl mx-auto pt-12 pb-8 px-4 sm:px-6 lg:px-8 text-center">
            @if($event->hasMedia())
            <div class="mb-12">
                <img src="{{ $event->getFirstMediaUrl('default', 'page-banner') }}" alt="{{ $event->name }}" class="w-full h-64 object-cover rounded-lg shadow-xl">
            </div>
            @endif

            <p class="text-base font-semibold text-indigo-600 uppercase tracking-wide">{{ $event->theme }}</p>
            <h1 class="mt-2 text-4xl font-extrabold font-heading text-gray-900 sm:text-5xl md:text-6xl">
                {{ $event->name }}
            </h1>
            <div class="mt-4 text-xl md:text-2xl text-gray-600 font-medium">
                @if($event->start_date->isSameDay($event->end_date))
                {{-- Tampilan untuk event 1 hari --}}
                {{-- Menggunakan app()->getLocale() untuk bahasa dinamis --}}
                <span>{{ $event->start_date->locale(app()->getLocale())->translatedFormat('l, d F Y') }}</span>
                @else
                {{-- Tampilan untuk event lebih dari 1 hari --}}
                @if($event->start_date->isSameMonth($event->end_date))
                {{-- Jika di bulan yang sama (Contoh: 2 - 4 Oktober 2025) --}}
                <span>{{ $event->start_date->format('d') }} - {{ $event->end_date->locale(app()->getLocale())->translatedFormat('d F Y') }}</span>
                @else
                {{-- Jika beda bulan (Contoh: 30 Oktober - 2 November 2025) --}}
                <span>{{ $event->start_date->locale(app()->getLocale())->translatedFormat('d F') }} - {{ $event->end_date->locale(app()->getLocale())->translatedFormat('d F Y') }}</span>
                @endif
                @endif
            </div>
            <div class="mt-6 text-center mb-6">
                @if($event->type === 'offline')
                <span class="inline-block bg-blue-100 text-blue-800 text-sm font-semibold mr-2 px-2.5 py-1 rounded">Offline Event</span>
                @elseif($event->type === 'online')
                <span class="inline-block bg-green-100 text-green-800 text-sm font-semibold mr-2 px-2.5 py-1 rounded">Online Event</span>
                @else
                <span class="inline-block bg-blue-100 text-blue-800 text-sm font-semibold mr-2 px-2.5 py-1 rounded">Offline</span>
                <span class="inline-block bg-green-100 text-green-800 text-sm font-semibold mr-2 px-2.5 py-1 rounded">Online</span>
                @endif
            </div>

            {{-- AGENDA --}}
            @if(!empty($event->daily_schedules))
            <div class="mt-12 lg:mt-0 lg:col-span-2">
                <div class="prose max-w-none mb-12">
                    {!! $event->description !!}
                </div>
            </div>
            @endif

        </div>
    </div>

    {{-- KONTEN UTAMA (Dua Kolom) --}}
    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:space-x-12">

                {{-- KOLOM KIRI: FORM REGISTRASI (DIPERBESAR) --}}
                {{-- KOLOM KIRI: KONTEN DINAMIS (FORM / VIDEO / INFO) --}}
                <div class="w-full lg:w-3/5">
                    <div class="bg-white rounded-lg shadow-lg p-6 lg:p-8">

                        @if ($event->start_date >= now())
                        <h3 class="text-2xl font-bold font-heading mb-4">Register Now</h3>
                        <livewire:event-registration-form :event="$event" />
                        @else
                        {{-- ======================= GANTI BLOK INI ======================= --}}
                        @if (!empty($event->youtube_recordings))
                        <h3 class="text-2xl font-bold font-heading mb-6">Event Recordings</h3>
                        <div class="space-y-8">
                            @foreach($event->youtube_recordings as $recording)
                            @if(!empty($recording['link']))
                            @php
                            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $recording['link'], $match);
                            $videoId = $match[1] ?? null;
                            @endphp

                            @if($videoId)
                            <div>
                                <h4 class="font-semibold text-lg text-gray-800">{{ $recording['title'] ?: 'Watch Recording' }}</h4>
                                <div class="mt-2 aspect-w-16 aspect-h-9 rounded-lg overflow-hidden shadow">
                                    <iframe src="https://www.youtube.com/embed/{{ $videoId }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                </div>
                            </div>
                            @endif
                            @endif
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-10">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="mt-2 text-lg font-medium text-gray-900">This Event Has Concluded</h3>
                            <p class="mt-1 text-sm text-gray-500">Thank you for your interest. This event has already taken place.</p>
                        </div>
                        @endif
                        {{-- ====================================================================== --}}
                        @endif

                    </div>
                </div>

                {{-- KOLOM KANAN: Deskripsi, Agenda, Narasumber Sesi, Link Materi --}}
                <div class="w-full lg:w-2/5 mt-12 lg:mt-0">

                    {{-- Tampilkan Agenda jika ada --}}
                    @foreach($event->daily_schedules as $day)
                    {{-- 1. Inisialisasi komponen Alpine.js, hari pertama terbuka secara default --}}
                    <div class="relative mb-4" x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }">

                        {{-- 2. Tambahkan event klik untuk mengubah status 'open' dan cursor-pointer --}}
                        <div class="flex items-center cursor-pointer" @click="open = !open">
                            <div class="flex-shrink-0 bg-indigo-500 text-white rounded-full h-8 w-8 flex items-center justify-center font-bold">
                                {{ $loop->iteration }}
                            </div>
                            <div class="ml-4 flex-grow">
                                <h4 class="text-xl font-semibold text-gray-800">
                                    {{ \Carbon\Carbon::parse($day['date'])->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
                                </h4>
                            </div>
                            {{-- 3. Ikon panah yang akan berputar --}}
                            <div class="transition-transform duration-300" :class="{ 'rotate-180': open }">
                                <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>

                        {{-- 4. Tampilkan/sembunyikan blok agenda ini berdasarkan status 'open' dengan transisi --}}
                        <div class="mt-4 ml-4 pl-8 border-l-2 border-gray-200 space-y-8" x-show="open" x-transition>
                            @foreach($day['agenda'] as $session)
                            <div class="relative">
                                {{-- Titik di timeline --}}
                                <div class="absolute -left-[41px] top-1 w-4 h-4 bg-white border-2 border-indigo-500 rounded-full"></div>

                                <p class="font-mono text-indigo-600 text-sm">{{ $session['start_time'] }} - {{ $session['end_time'] }}</p>
                                <h5 class="font-bold text-lg text-gray-900 mt-1">{{ $session['title'][app()->getLocale()] ?? $session['title']['en'] }}</h5>

                                {{-- Info Tambahan --}}
                                @if(!empty($session['extra_info']))
                                <div class="mt-2 text-sm text-gray-600 border-l-2 border-gray-200 pl-3">
                                    @foreach($session['extra_info'] as $info)
                                    @if(!empty($info['key']) && !empty($info['value']))
                                    <p><strong class="font-semibold">{{ $info['key'] }}:</strong> {{ $info['value'] }}</p>
                                    @endif
                                    @endforeach
                                </div>
                                @endif

                                {{-- Narasumber & Moderator Sesi --}}
                                <div class="mt-4 space-y-3">
                                    @foreach($session['speaker_ids'] ?? [] as $speakerId)
                                    @if(isset($personnelMap[$speakerId]))
                                    @php $person = $personnelMap[$speakerId]; @endphp
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ $person['photo_url'] ?? '/img/placeholder.png' }}" class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                                        <div>
                                            <div class="font-semibold text-sm text-gray-800">{{ $person['name'] }}</div>
                                            <div class="text-sm text-sm text-gray-800">{{ $person['organization'] }}</div>
                                            <div class="text-xs text-gray-500">Narasumber</div>
                                        </div>
                                    </div>
                                    @endif
                                    @endforeach
                                    @foreach($session['moderator_ids'] ?? [] as $moderatorId)
                                    @if(isset($personnelMap[$moderatorId]))
                                    @php $person = $personnelMap[$moderatorId]; @endphp
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ $person['photo_url'] ?? '/img/placeholder.png' }}" class="w-10 h-10 rounded-full object-cover flex-shrink-0">
                                        <div>
                                            <div class="font-semibold text-sm text-gray-800">{{ $person['name'] }}</div>
                                            <div class="text-sm text-sm text-gray-800">{{ $person['organization'] }}</div>
                                            <div class="text-xs text-gray-500">Moderator</div>
                                        </div>
                                    </div>
                                    @endif
                                    @endforeach
                                </div>

                                {{-- Link Materi Sesi --}}
                                @if(!empty($session['materials_link']))
                                <div class="mt-4">
                                    <a href="{{ $session['materials_link'] }}" target="_blank" class="inline-flex items-center px-3 py-1 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                        </svg>
                                        Unduh Materi
                                    </a>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- SPONSOR --}}
            @if(!empty($event->sponsors))
            {{-- Cek apakah ada sponsor di dalam tier yang relevan --}}
            @php
            $hasSponsors = !empty($event->sponsors['platinum']) || !empty($event->sponsors['gold']) || !empty($event->sponsors['silver']);
            @endphp

            {{-- Hanya tampilkan seluruh blok jika $hasSponsors adalah true --}}
            @if($hasSponsors)
            <div class="mt-20">
                <h3 class="text-3xl font-bold font-heading mb-8 text-center text-gray-800">Our Sponsors</h3>

                @foreach(['platinum', 'gold', 'silver'] as $tier)
                @if(!empty($event->sponsors[$tier]))
                <div class="mb-10">
                    <h4 class="font-semibold text-lg uppercase text-gray-500 text-center mb-6 tracking-widest">{{ $tier }}</h4>
                    <div class="flex justify-center items-center flex-wrap gap-x-12 gap-y-8">
                        @foreach($event->sponsors[$tier] as $sponsor)
                        <a href="{{ $sponsor['link'] }}" target="_blank" class="block">
                            <img src="{{ $sponsor['logo_url'] }}" alt="{{ $sponsor['name'] }}" class="h-12 md:h-16 grayscale hover:grayscale-0 transition-all duration-300">
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
                @endforeach
            </div>
            @endif
            @endif
        </div>
    </div>
</x-app-layout>