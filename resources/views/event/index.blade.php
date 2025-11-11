<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- ================= BAGIAN UPCOMING EVENTS ================= --}}
            <h1 class="text-4xl font-bold font-heading mb-8">{{ __('events.upcoming_events') }}</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- Diubah dari $events menjadi $upcomingEvents --}}
                @forelse($upcomingEvents as $event)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col">
                    @if($event->hasMedia())
                    <img src="{{ $event->getFirstMediaUrl('default', 'card-banner') }}" alt="{{ $event->name }}" class="w-full h-48 object-cover">
                    @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">No Image</div>
                    @endif
                    <div class="p-6 text-gray-900 flex-grow">
                        <h2 class="text-2xl font-bold font-heading mb-2">{{ $event->name }}</h2>
                        <p class="text-gray-600 mb-2">
                            @if($event->start_date->isSameDay($event->end_date))
                            <span>{{ $event->start_date->locale(app()->getLocale())->translatedFormat('d F Y') }}</span>
                            @else
                            @if($event->start_date->isSameMonth($event->end_date))
                            <span>{{ $event->start_date->format('d') }} - {{ $event->end_date->locale(app()->getLocale())->translatedFormat('d F Y') }}</span>
                            @else
                            <span>{{ $event->start_date->locale(app()->getLocale())->translatedFormat('d F') }} - {{ $event->end_date->locale(app()->getLocale())->translatedFormat('d F Y') }}</span>
                            @endif
                            @endif
                        </p>
                        <p class="text-gray-500 text-sm">{{ $event->venue }}</p>
                    </div>
                    <div class="px-6 pb-6">
                        <a href="{{ route('events.show', $event) }}" class="inline-block bg-accent text-secondary-dark font-bold py-2 px-4 rounded hover:bg-yellow-400 transition-colors">
                            {{ __('button.view_detail') }}
                        </a>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 col-span-full">There are no upcoming events at the moment.</p>
                @endforelse
            </div>

            {{-- ================= BAGIAN BARU: PAST EVENTS ================= --}}
            <div class="mt-20">
                <h2 class="text-3xl font-bold font-heading mb-8">{{ __('events.Past Events') }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse($pastEvents as $event)
                    {{-- Stuktur card sama persis, hanya sumber datanya yang berbeda --}}
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col">
                        @if($event->hasMedia())
                        <img src="{{ $event->getFirstMediaUrl('default', 'card-banner') }}" alt="{{ $event->name }}" class="w-full h-48 object-cover">
                        @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">No Image</div>
                        @endif
                        <div class="p-6 text-gray-900 flex-grow">
                            <h2 class="text-2xl font-bold font-heading mb-2">{{ $event->name }}</h2>
                            <p class="text-gray-600 mb-2">
                                @if($event->start_date->isSameDay($event->end_date))
                                <span>{{ $event->start_date->locale(app()->getLocale())->translatedFormat('l, d F Y') }}</span>
                                @else
                                @if($event->start_date->isSameMonth($event->end_date))
                                <span>{{ $event->start_date->format('d') }} - {{ $event->end_date->locale(app()->getLocale())->translatedFormat('d F Y') }}</span>
                                @else
                                <span>{{ $event->start_date->locale(app()->getLocale())->translatedFormat('d F') }} - {{ $event->end_date->locale(app()->getLocale())->translatedFormat('d F Y') }}</span>
                                @endif
                                @endif
                            </p>
                            <p class="text-gray-500 text-sm">{{ $event->venue }}</p>
                        </div>
                        <div class="px-6 pb-6">
                            <a href="{{ route('events.show', $event) }}" class="inline-block bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded hover:bg-gray-300 transition-colors">
                                {{ __('button.view_archive') }}
                            </a>
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 col-span-full">There are no past events to show.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>