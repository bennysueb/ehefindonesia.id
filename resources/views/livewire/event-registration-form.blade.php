<div>
    {{-- Cek: Apakah event ini butuh akun DAN user adalah tamu (belum login)? --}}
    @if($event->requires_account && !auth()->check())

    {{-- JIKA YA: Tampilkan "gerbang" pemberitahuan untuk login/register --}}
    <div class="border-l-4 border-blue-400 bg-blue-50 p-6 rounded-r-lg">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-blue-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-bold text-blue-800">Please Log In to Join Event</h3>
                <div class="mt-2 text-sm text-blue-700 space-y-3">
                    <p>This event requires to create account for Join Event. You can log in to proceed, or create account if you don't have one.</p>
                    <p><strong class="font-semibold">Already have an account?</strong> You can also find this event and register easily through your User Dashboard.</p>
                </div>
                <div class="mt-4 flex space-x-4">
                    <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                       Visitor Registration
                    </a>
                </div>
            </div>
        </div>
    </div>

    @else

    <div x-data="{
    tipe_instansi: @entangle('formData.tipe_instansi').live,
    signaturePad: null,
    initSignaturePad() {
        const canvas = document.querySelector('#signature-canvas');
        if (canvas) {
            this.signaturePad = new SignaturePad(canvas, { backgroundColor: 'rgb(255, 255, 255)' });
            this.signaturePad.addEventListener('endStroke', () => {
                @this.set('formData.tanda_tangan', this.signaturePad.toDataURL());
            });
        }
    },
    clearSignature() {
        if(this.signaturePad) {
            this.signaturePad.clear();
            @this.set('formData.tanda_tangan', '');
        }
    }
}">
        @if(session()->has('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
            <p class="font-bold">Error</p>
            <p>{{ session('error') }}</p>
        </div>
        @elseif($event->quota > 0 && $event->remaining_quota <= 0)
            {{-- Tampilan kuota penuh --}}
            @else
            <form wire:submit.prevent="register" x-init="initSignaturePad()">
            <div class="space-y-6">

                {{-- Pilihan Kehadiran untuk Event Hybrid --}}
                @if ($event->type === 'hybrid')
                <div class="p-4 border rounded-md bg-blue-50">
                    <label class="block font-medium text-sm text-gray-900">Pilih Tipe Kehadiran <span class="text-red-500">*</span></label>
                    <div class="flex items-center space-x-4 mt-2">
                        <label class="flex items-center">
                            <input type="radio" wire:model.live="attendance_type" value="offline" class="rounded-full border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2">Hadir Secara Offline</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" wire:model.live="attendance_type" value="online" class="rounded-full border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2">Gabung Secara Online</span>
                        </label>
                    </div>
                    @error('attendance_type') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                @endif

                {{-- FIELD STANDAR --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" wire:model.defer="name" id="name" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" wire:model.defer="email" id="email" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="phone_number" class="block text-sm font-medium text-gray-700">Phone Number</label>
                    <input type="tel" wire:model.defer="phone_number" id="phone_number" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    @error('phone_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                @if(!empty($combinedFields))
                <hr class="my-4">
                @foreach($combinedFields as $field)
                <div>
                    <label for="{{ $field['name'] }}" class="block text-sm font-medium text-gray-700">
                        {{ $field['label'] }} @if($field['required']) <span class="text-red-500">*</span> @endif
                    </label>

                    @if($field['type'] === 'textarea')
                    <textarea wire:model.defer="formData.{{ $field['name'] }}" id="{{ $field['name'] }}" rows="3" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>

                    @elseif($field['type'] === 'select')
                    <select wire:model.live="formData.{{ $field['name'] }}" id="{{ $field['name'] }}" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                        <option value="">-- select an option --</option>
                        @foreach($field['options'] as $option)
                        <option value="{{ $option }}">{{ $option }}</option>
                        @endforeach
                    </select>

                    {{-- Input 'Others' --}}
                    <div x-show="tipe_instansi === 'Others'" x-transition>
                        <label for="tipe_instansi_other" class="block text-sm font-medium text-gray-700 mt-2">Sebutkan Tipe Instansi Lainnya</label>
                        <input type="text" wire:model.defer="formData.tipe_instansi_other" id="tipe_instansi_other" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                        @error('formData.tipe_instansi_other') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    {{-- ▼▼▼ BLOK BARU UNTUK RADIO BUTTON ▼▼▼ --}}
                    @elseif($field['type'] === 'radio')
                    <div class="mt-2 space-y-2">
                        @foreach($field['options'] as $option)
                        <label class="inline-flex items-center">
                            <input type="radio" wire:model.defer="formData.{{ $field['name'] }}" value="{{ $option }}"
                                class="rounded-full border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm">{{ $option }}</span>
                        </label>
                        @endforeach
                    </div>

                    {{-- ▼▼▼ BLOK BARU UNTUK CHECKBOX ▼▼▼ --}}
                    @elseif($field['type'] === 'checkbox')
                    <div class="mt-2">
                        <label class="inline-flex items-center">
                            <input type="checkbox" wire:model.defer="formData.{{ $field['name'] }}" value="1"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            {{-- Label utama sudah ada di atas, tidak perlu span di sini --}}
                        </label>
                    </div>

                    @elseif($field['type'] === 'signature')
                    <div wire:ignore class="mt-1">
                        <div class="border border-gray-300 rounded-md">
                            <canvas id="signature-canvas" class="w-full h-32"></canvas>
                        </div>
                        <button type="button" @click="clearSignature()" class="text-xs text-gray-600 hover:text-gray-900 mt-1">Clear Signature</button>
                    </div>

                    @else
                    <input type="{{ $field['type'] }}" wire:model.defer="formData.{{ $field['name'] }}" id="{{ $field['name'] }}" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    @endif

                    @error('formData.' . $field['name']) <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                @endforeach
                @endif

                <div class="mt-6">
                    <button type="submit"
                        class="w-full flex justify-center items-center px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-75 disabled:cursor-not-allowed"
                        wire:loading.attr="disabled"
                        wire:loading.class="bg-indigo-400"
                        wire:target="register"> {{-- <<< DIUBAH --}}

                        {{-- Ikon Spinner yang muncul saat loading --}}
                        <svg wire:loading wire:target="register" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"> {{-- <<< DIUBAH --}}
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>

                        {{-- Teks Tombol --}}
                        <span wire:loading.remove wire:target="register"> {{-- <<< DIUBAH --}}
                            Register Now
                        </span>
                        <span wire:loading wire:target="register"> {{-- <<< DIUBAH --}}
                            Processing...
                        </span>
                    </button>
                </div>
            </div>
            </form>
            @endif
    </div>
    @endif
</div>