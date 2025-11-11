<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use PragmaRX\Countries\Package\Countries;

class UpdateDetailedProfileForm extends Component
{
    // Properti untuk menampung semua data dari form
    public $state = [];
    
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
     * Mount method dijalankan saat komponen pertama kali dimuat.
     * Kita akan mengisi $state dengan data profil pengguna.
     */
    public function mount()
    {
        $user = Auth::user();

        // Mengambil data dari kolom profile_data, atau set default jika null
        $this->state = $user->profile_data ?? [
            'date_of_birth' => '',
            'gender' => '',
            'city' => '',
            'last_education' => '',
            'study_plan' => '',
            'study_destination' => '',
            'info_source' => '',
        ];
    }

    /**
     * Method untuk menyimpan perubahan data profil.
     */
    public function updateDetailedProfile()
    {
        $user = Auth::user();
        $validCountries = (new \PragmaRX\Countries\Package\Countries)->all()->pluck('name.common')->toArray();
        $this->validate([
        'state.gender' => ['required', 'string', \Illuminate\Validation\Rule::in(['Male', 'Female', 'Prefer not to say'])],
        'state.country' => ['required', 'string', \Illuminate\Validation\Rule::in($validCountries)],
        'state.city' => ['required', 'string', 'max:100'],
        'state.last_education' => ['required', 'string'],
        'state.study_plan' => ['required', 'string'],
        'state.study_destination' => ['required', 'array', 'min:1'],
        'state.study_destination.*' => ['string', \Illuminate\Validation\Rule::in($this->getEuCountries())], // <-- PERBAIKI BAGIAN INI
        'state.info_source' => ['required', 'string'],
        ]);

        // Update kolom profile_data dengan data baru dari form
        $user->forceFill([
            'profile_data' => $this->state
        ])->save();

        // Kirim event untuk notifikasi bahwa data berhasil disimpan
        $this->dispatch('saved');
    }

    public function render()
    {
        return view('livewire.profile.update-detailed-profile-form');
    }
}
