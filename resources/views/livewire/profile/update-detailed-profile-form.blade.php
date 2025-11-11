<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('auth.Personal_Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('auth.Update_your_profile') }}
        </p>
    </header>

    <form wire:submit="updateDetailedProfile" class="mt-6 space-y-6">
        {{-- Baris 1: Tanggal Lahir & Jenis Kelamin --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <x-input-label for="date_of_birth" value="{{ __('auth.Date_of_Birth') }}" />
                <x-text-input wire:model="state.date_of_birth" id="date_of_birth" name="date_of_birth" type="date" class="mt-1 block w-full" />
                <x-input-error class="mt-2" :messages="$errors->get('state.date_of_birth')" />
            </div>
            <div>
                <x-input-label for="gender" value="{{ __('auth.Gender') }}" />
                <select wire:model="state.gender" id="gender" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="Male">{{ __('auth.Male') }}</option>
                    <option value="Female">{{ __('auth.Female') }}</option>
                    <option value="Prefer not to say">{{ __('auth.Prefer_not_to_say') }}</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('state.gender')" />
            </div>
        </div>

        {{-- Kota Domisili --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <x-input-label for="country" value="{{ __('auth.Country') }}" />
                <select wire:model="state.country" id="country" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="">{{ __('auth.Choose') }}</option>
                    {{-- Loop untuk menampilkan semua negara dari package --}}
                    @foreach ( (new PragmaRX\Countries\Package\Countries)->all()->sortBy('name.common') as $country)
                        <option value="{{ $country->name->common }}">{{ $country->name->common }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('state.country')" />
            </div>
            <div>
                <x-input-label for="city" value="{{ __('auth.City_of_Residence') }}" />
                <x-text-input wire:model="state.city" id="city" name="city" type="text" class="mt-1 block w-full" />
                <x-input-error class="mt-2" :messages="$errors->get('state.city')" />
            </div>
        </div>

        {{-- Latar Belakang Pendidikan --}}
        <div class="pt-6 border-t">
            <h3 class="text-md font-medium text-gray-800">{{ __('auth.Educational_Background') }}</h3>
            <div class="grid grid-cols-1 sm:grid-cols-1 gap-6 mt-4">
                <div>
                    <x-input-label for="last_education" value="{{ __('auth.last_education') }}" />
                    <select wire:model="state.last_education" id="last_education" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                         <option value="">{{ __('auth.Choose') }}</option>
                        <option value="High School / SMA">{{ __('auth.High_School') }}</option>
                        <option value="Diploma">{{ __('auth.Diploma') }}</option>
                        <option value="Undergraduate / S1">{{ __('auth.Undergraduate') }}</option>
                        <option value="Master / S2">{{ __('auth.Master') }}</option>
                        <option value="Doctorate / S3">{{ __('auth.Doctorate') }}</option>
                        <option value="Other">{{ __('auth.Other') }}</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('state.last_education')" />
                </div>
            </div>
        </div>

        {{-- Rencana Studi & Sumber Informasi --}}
        <div class="pt-6 border-t">
            <h3 class="text-md font-medium text-gray-800">{{ __('auth.Study_Plans_Info_Source') }}</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-4">
                <div>
                    <x-input-label for="study_plan" value="{{ __('auth.study_plan') }}" />
                    <select wire:model="state.study_plan" id="study_plan" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="2025">2025</option>
                        <option value="2026">2026</option>
                        <option value="2027">2027</option>
                        <option value=">2027">>2027</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('state.study_plan')" />
                </div>
                
                <div>
                    <x-input-label for="info_source" value="{{ __('auth.info_source') }}" />
                    <select wire:model="state.info_source" id="info_source" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">{{ __('auth.Choose') }}</option>
                        <option value="Social Media">{{ __('auth.Social_Media') }}</option>
                        <option value="Website">{{ __('auth.Website') }}</option>
                        <option value="Friends/Family">{{ __('auth.Friends_Family') }}</option>
                        <option value="School/University">{{ __('auth.School_University') }}</option>
                        <option value="Other">{{ __('auth.Other') }}</option>
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('state.info_source')" />
                </div>
                
                
                
                <div>
                    <x-input-label for="study_destination" value="{{ __('auth.study_destination') }}" />
                    
                    {{-- Kotak container dengan scroll --}}
                    <div class="mt-2 p-3 border border-gray-300 rounded-md shadow-sm max-h-48 overflow-y-auto">
                        <div class="space-y-2">
                            {{-- Loop untuk setiap negara Uni Eropa --}}
                            @foreach ($this->getEuCountries() as $country)
                                <label for="country_{{ $loop->index }}" class="flex items-center">
                                    <input 
                                        wire:model="state.study_destination" 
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
                
                    <x-input-error class="mt-2" :messages="$errors->get('state.study_destination')" />
                    <small class="text-gray-500 text-xs mt-1">
                        {{ __('auth.choose_one_or_more') }}
                    </small>
                </div>
                
            </div>
        </div>


        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            <x-action-message class="me-3" on="saved">
                {{ __('Saved.') }}
            </x-action-message>
        </div>
    </form>
</section>