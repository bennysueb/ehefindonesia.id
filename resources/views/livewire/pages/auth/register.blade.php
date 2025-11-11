<?php

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Mail\UserRegistered;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use PragmaRX\Countries\Package\Countries;

new #[Layout('layouts.guest')] class extends Component
{
    
    protected $messages = [
        'consent_ehef_info.accepted' => 'The consent field must be accepted.',
        'consent_embassy_info.accepted' => 'The consent field must be accepted.',
        'consent_sponsor_info.accepted' => 'The consent field must be accepted.',
    ];
    
    // State untuk mengontrol langkah
    public int $currentStep = 1;

    // STEP 1: Personal Information
    public string $name = '';
    public string $email = '';
    public string $phone_number = '';
    public string $date_of_birth = '';
    public string $gender = '';
    public string $country = '';
    public string $city = '';
    public bool $is_in_indonesia = true;
    public string $last_education = '';

    // STEP 2: Study Plans & Info Source
    public string $study_plan = '';
    public array $study_destination = [];
    public string $info_source = '';
    public string $info_source_other = '';

    // STEP 3: Account Information & Consent
    public string $password = '';
    public string $password_confirmation = '';
    public bool $consent_ehef_info = false;
    public bool $consent_embassy_info = false;
    public bool $consent_sponsor_info = false;


    public function getEuCountries(): array
        {
            return [
                'Austria',
                'Belgium',
                'Bulgaria',
                'Croatia',
                'Cyprus',
                'Czech Republic',
                'Denmark',
                'Estonia',
                'Finland',
                'France',
                'Germany',
                'Greece',
                'Hungary',
                'Ireland',
                'Italy',
                'Latvia',
                'Lithuania',
                'Luxembourg',
                'Malta',
                'Netherlands',
                'Poland',
                'Portugal',
                'Romania',
                'Slovakia',
                'Slovenia',
                'Spain',
                'Sweden'
            ];
        }

    /**
     * Pindah ke langkah berikutnya
     */
    public function nextStep(): void
    {
        $this->validateStep($this->currentStep);
        $this->currentStep++;
    }

    /**
     * Kembali ke langkah sebelumnya
     */
    public function previousStep(): void
    {
        $this->currentStep--;
    }

    /**
     * Validasi data per langkah
     */
    public function validateStep(int $step): void
    {
        $rules = [];
        if ($step === 1) {
            $validCountries = (new \PragmaRX\Countries\Package\Countries)
                ->all()
                ->pluck('name.common')
                ->toArray();
            $rules = [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
                'phone_number' => ['required', 'string', 'max:20'],
                'date_of_birth' => ['required', 'numeric'],
                'gender' => ['required', 'string', Rule::in(['Male', 'Female', 'Prefer not to say'])],
                'country' => ['required', 'string', Rule::in($validCountries)],
                'city' => ['required', 'string', 'max:100'],
                'last_education' => ['required', 'string'],
            ];
        } elseif ($step === 2) {
            $rules = [
                'study_plan' => ['required', 'string'],
                'study_destination' => ['required', 'array', 'min:1'],
                'study_destination.*' => ['string', Rule::in($this->getEuCountries())],
                'info_source' => ['required', 'string'],
                'info_source_other' => ['required_if:info_source,Other', 'string', 'max:255'],
            ];
        }

        $this->validate($rules);
    }

    /**
     * Handle registrasi di langkah terakhir
     */
    public function register(): void
    {
        // Validasi untuk langkah terakhir
        $this->validate([
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'consent_ehef_info' => ['accepted'],
            'consent_embassy_info' => ['accepted'],
            'consent_sponsor_info' => ['accepted'],
        ]);

        // Kumpulkan data profil tambahan
        $profileData = [
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'country' => $this->country,
            'city' => $this->city,
            'is_in_indonesia' => $this->is_in_indonesia,
            'last_education' => $this->last_education,
            // 'institution_name' => $this->institution_name,
            // 'major' => $this->major,
            // 'graduation_year' => $this->graduation_year,
            'study_plan' => $this->study_plan,
            'study_destination' => $this->study_destination,
            'info_source' => $this->info_source,
            'info_source_other' => $this->info_source_other,
            'consents' => [
                'ehef' => $this->consent_ehef_info,
                'embassy' => $this->consent_embassy_info,
                'sponsor' => $this->consent_sponsor_info,
            ],
        ];

        // Buat user dengan data utama dan data profil
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'password' => Hash::make($this->password),
            'profile_data' => $profileData, // Simpan data tambahan di sini
        ]);

        event(new Registered($user));
        Mail::to($user->email)->send(new UserRegistered($user));
        Auth::login($user);

        $this->dispatch('registration-successful', redirectUrl: route('dashboard'));
    }
}; ?>

{{-- GANTI SELURUH KODE DI BAWAH INI --}}

<div>
    {{-- Judul dan Progress Bar --}}
    <div class="flex flex-col items-center mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mt-4 mb-2 text-center uppercase">
            {{ __('auth.register') }}
        </h2>
        <p class="text-gray-600 text-center text-sm mb-2">
            {{ __('auth.One Step Closer to Study in Europe') }} <br>
            {{ __('auth.Let ehef.id help you ‘get ready’ before you fly to Europe!') }}
        </p>
        <p class="text-gray-600 text-center text-sm">
            {{ __('auth.after_completing') }}
        </p>
        <hr class="w-1/2 border-t border-gray-300 my-4">
        <p class="text-gray-600 text-center text-sm mb-4">
            {{ __('auth.Step') }} {{ $currentStep }} {{ __('auth.from') }} 3
        </p>
        <div class="w-full bg-gray-200 rounded-full h-2.5">
            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ ($currentStep / 3) * 100 }}%"></div>
        </div>
    </div>


    <form wire:submit="register">
        {{-- ====================================================== --}}
        {{-- BAGIAN YANG DIPERBAIKI: Menggunakan @if sebagai ganti x-show --}}
        {{-- ====================================================== --}}

        {{-- STEP 1: Personal Information --}}
        @if ($currentStep === 1)
        <div wire:key="step-1">
            <h3 class="text-lg font-semibold mb-4">{{ __('auth.Personal_Information') }}</h3>

            <div>
                <x-input-label for="name" :value="__('auth.full_name')" />
                <x-text-input wire:model="name" id="name" class="block mt-1 w-full" type="text" name="name" required autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="email" :value="__('auth.email')" />
                <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="phone_number" :value="__('auth.phone_number')" />
                <x-text-input wire:model="phone_number" id="phone_number" class="block mt-1 w-full" type="text" name="phone_number" required />
                <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="date_of_birth" value="{{ __('auth.age') }}" />
                <x-text-input wire:model="date_of_birth" id="date_of_birth" class="block mt-1 w-full" type="number" name="date_of_birth" required />
                <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="gender" value="{{ __('auth.Gender') }}" />
                <select wire:model="gender" id="gender" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="">{{ __('auth.Choose') }}</option>
                    <option value="Male">{{ __('auth.Male') }}</option>
                    <option value="Female">{{ __('auth.Female') }}</option>
                    <option value="Prefer not to say">{{ __('auth.Prefer_not_to_say') }}</option>
                </select>
                <x-input-error :messages="$errors->get('gender')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="country" value="{{ __('auth.Country') }}" />
                <select wire:model="country" id="country" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="">{{ __('auth.Choose') }}</option>
                    {{-- Loop untuk menampilkan semua negara dari package --}}
                    @foreach ( (new PragmaRX\Countries\Package\Countries)->all()->sortBy('name.common') as $country)
                    <option value="{{ $country->name->common }}">{{ $country->name->common }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('country')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="city" value="{{ __('auth.City_of_Residence') }}" />
                <x-text-input wire:model="city" id="city" class="block mt-1 w-full" type="text" name="city" required />
                <x-input-error :messages="$errors->get('city')" class="mt-2" />
            </div>
            
            <div class="mt-4">
                <x-input-label for="last_education" value="{{ __('auth.last_education') }}" />
                <select wire:model="last_education" id="last_education" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="">{{ __('auth.Choose') }}</option>
                    <option value="High School / SMA">{{ __('auth.High_School') }}</option>
                    <option value="Diploma">{{ __('auth.Diploma') }}</option>
                    <option value="Undergraduate / S1">{{ __('auth.Undergraduate') }}</option>
                    <option value="Master / S2">{{ __('auth.Master') }}</option>
                    <option value="Doctorate / S3">{{ __('auth.Doctorate') }}</option>
                    <option value="Other">{{ __('auth.Other') }}</option>
                </select>
                <x-input-error :messages="$errors->get('last_education')" class="mt-2" />
            </div>
        </div>
        @endif

        {{-- STEP 2: Study Plans & Info Source --}}
        @if ($currentStep === 2)
        <div wire:key="step-2">
            <h3 class="text-lg font-semibold mb-4">{{ __('auth.Study_Plans_Info_Source') }}</h3>

            <div class="mt-4">
                <x-input-label for="study_plan" value="{{ __('auth.study_plan') }}" />
                <select wire:model="study_plan" id="study_plan" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="">{{ __('auth.Choose') }}</option>
                    <option value="2025">2025</option>
                    <option value="2026">2026</option>
                    <option value="2027">2027</option>
                    <option value=">2027">>2027</option>
                </select>
                <x-input-error :messages="$errors->get('study_plan')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="study_destination" value="{{ __('auth.study_destination') }}" />
                
                {{-- Kotak container dengan scroll jika daftar terlalu panjang --}}
                <div class="mt-2 p-3 border border-gray-300 rounded-md shadow-sm max-h-48 overflow-y-auto">
                    <div class="space-y-2">
                        {{-- Loop untuk setiap negara Uni Eropa --}}
                        @foreach ($this->getEuCountries() as $country)
                            <label for="country_{{ $loop->index }}" class="flex items-center">
                                <input 
                                    wire:model="study_destination" 
                                    type="checkbox" 
                                    value="{{ $country }}" 
                                    id="country_{{ $loop->index }}" 
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                >
                                <span class="ms-2 text-sm text-gray-600">{{ $country }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            
                <x-input-error :messages="$errors->get('study_destination')" class="mt-2" />
                <small class="text-gray-500 text-xs mt-1">
                    {{ __('auth.choose_one_or_more') }}
                </small>
            </div>

            <div class="mt-4" x-data="{ selectedInfoSource: @entangle('info_source') }">
                <x-input-label for="info_source" value="{{ __('auth.info_source') }}" />
                <select wire:model="info_source" id="info_source" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="">{{ __('auth.Choose') }}</option>
                    <option value="Social Media">{{ __('auth.Social_Media') }}</option>
                    <option value="Website">{{ __('auth.Website') }}</option>
                    <option value="Friends/Family">{{ __('auth.Friends_Family') }}</option>
                    <option value="School/University">{{ __('auth.School_University') }}</option>
                    <option value="Other">{{ __('auth.Other') }}</option>
                </select>
                <x-input-error :messages="$errors->get('info_source')" class="mt-2" />

                <div x-show="selectedInfoSource === 'Other'" x-transition class="mt-4">
                    <x-input-label for="info_source_other" value="{{ __('auth.please_specify') }}" />
                    <x-text-input wire:model="info_source_other" id="info_source_other" class="block mt-1 w-full" type="text" name="info_source_other" />
                    <x-input-error :messages="$errors->get('info_source_other')" class="mt-2" />
                </div>
            </div>
        </div>
        @endif


        {{-- STEP 3: Account Information & Consent --}}
        @if ($currentStep === 3)
        <div wire:key="step-3">
            <h3 class="text-lg font-semibold mb-4">{{ __('auth.Account_Information_Consent') }}</h3>

            <div class="mt-4">
                <x-input-label for="password" :value="__('auth.password')" />
                <x-text-input wire:model="password" id="password" class="block mt-1 w-full" type="password" name="password" required />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="password_confirmation" :value="__('auth.password_confirmation')" />
                <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            {{-- Consent Section --}}
            <div class="mt-8 border-t pt-6">
                <h3 class="text-lg font-semibold mb-4">{{ __('auth.Consent') }}</h3>
                <div class="space-y-4">
                    <label for="consent_ehef_info" class="flex items-start">
                        <input id="consent_ehef_info" type="checkbox" wire:model="consent_ehef_info" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ms-2 text-sm text-gray-600">{{ __('auth.consent_ehef_info') }}</span>
                    </label>
                    <x-input-error :messages="$errors->get('consent_ehef_info')" class="mt-1" />

                    <label for="consent_embassy_info" class="flex items-start">
                        <input id="consent_embassy_info" type="checkbox" wire:model="consent_embassy_info" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ms-2 text-sm text-gray-600">{{ __('auth.consent_embassy_info') }}</span>
                    </label>
                    <x-input-error :messages="$errors->get('consent_embassy_info')" class="mt-1" />

                    <label for="consent_sponsor_info" class="flex items-start">
                        <input id="consent_sponsor_info" type="checkbox" wire:model="consent_sponsor_info" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <span class="ms-2 text-sm text-gray-600">{{ __('auth.consent_sponsor_info') }}</span>
                    </label>
                    <x-input-error :messages="$errors->get('consent_sponsor_info')" class="mt-1" />
                </div>
            </div>
        </div>
        @endif

        {{-- Navigation Buttons --}}
        <div class="flex items-center justify-between mt-8">
            {{-- Tombol Login --}}
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}" wire:navigate>
                {{ __('auth.already_registered') }}
            </a>

            <div class="flex items-center space-x-4">
                {{-- Tombol Kembali --}}
                @if ($currentStep > 1)
                <x-secondary-button type="button" wire:click="previousStep">
                    {{ __('auth.Back') }}
                </x-secondary-button>
                @endif

                {{-- Tombol Berikutnya --}}
                @if ($currentStep < 3)
                    <x-primary-button type="button" wire:click="nextStep" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="nextStep">
                        {{ __('auth.Next_Step') }}
                    </span>
                    <span wire:loading wire:target="nextStep">
                        {{ __('auth.Validate') }}...
                    </span>
                    </x-primary-button>
                    @endif

                    {{-- Tombol Register (di langkah terakhir) --}}
                    @if ($currentStep === 3)
                    <x-primary-button class="ms-4" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="register">
                            {{ __('auth.register') }}
                        </span>
                        <span wire:loading wire:target="register">
                            {{ __('auth.loading') }}
                        </span>
                    </x-primary-button>
                    @endif
            </div>
        </div>
    </form>
</div>