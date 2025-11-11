<?php

namespace App\Livewire\Public;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class ExhibitorList extends Component
{
    use WithPagination;
    
    public $search = '';
    
    public $locationFilter = 'all'; // 'all', 'yogya', 'jakarta'

    public $scannedUuid = null;
    
    public $favoritedExhibitorIds = [];
    public $favoritesData = [];
    
    public function updatingSearch()
    {
        $this->resetPage(); // Pindahkan ke halaman 1
    }
    
    public function updatingLocationFilter()
    {
        $this->resetPage();
    }

    /**
     * Fungsi ini berjalan sekali saat komponen pertama kali dimuat
     */
    public function mount()
    {
        // Ambil UUID dari query string, jika ada
        $this->scannedUuid = request()->query('scanned');

        // Langsung muat status favorit pengguna saat halaman dibuka
        $this->loadFavoritedIds();
        $this->loadFavoritesData();

        // LOGIKA BARU: Jika ada UUID yang di-scan, hitung halamannya
        if ($this->scannedUuid) {
            
            $this->search = '';
            $this->locationFilter = 'all';
            
            // Tentukan jumlah item per halaman
            $perPage = 12;

            // Dapatkan SEMUA ID exhibitor dengan urutan yang konsisten (kita pakai 'id')
            // Penting: Urutan ini HARUS sama dengan di method render()
            $allExhibitorUuids = User::role('Exhibitor')
                                    ->orderBy('id', 'asc') // Urutan konsisten
                                    ->pluck('uuid')
                                    ->all();

            // Cari posisi (index) dari UUID yang di-scan
            $index = array_search($this->scannedUuid, $allExhibitorUuids);

            // Jika ditemukan, hitung halamannya
            if ($index !== false) {
                // (index / perPage) akan memberi kita halaman (berbasis 0), 
                // jadi kita tambahkan 1
                $page = floor($index / $perPage) + 1;
                
                // Atur halaman paginator Livewire
                $this->setPage($page);

                // =========================================================
                // PERUBAHAN DI SINI: Kirim event ke browser SETELAH setPage
                // =========================================================
                $this->dispatch('scroll-to-exhibitor', uuid: $this->scannedUuid);
            }
        }
    }

    public function setRating($exhibitorId, $rating)
    {
        if (!Auth::check()) return $this->redirect(route('login'), navigate: true);

        // Gunakan syncWithoutDetaching untuk membuat/memperbarui pivot data
        Auth::user()->favoritedExhibitors()->syncWithoutDetaching([
            $exhibitorId => ['rating' => $rating]
        ]);
        $this->loadFavoritesData();
    }

    public function toggleLove($exhibitorId)
    {
        if (!Auth::check()) return $this->redirect(route('login'), navigate: true);

        $favorite = Auth::user()->favoritedExhibitors()->where('exhibitor_id', $exhibitorId)->first();
        if ($favorite) {
            $isCurrentlyLoved = $favorite->pivot->is_loved;
            Auth::user()->favoritedExhibitors()->updateExistingPivot($exhibitorId, ['is_loved' => !$isCurrentlyLoved]);
            $this->loadFavoritesData();
        }
    }

    /**
     * Fungsi ini akan dipanggil oleh tombol Bintang (⭐)
     */
    public function toggleFavorite($exhibitorId)
    {
        // Pastikan pengguna sudah login sebelum bisa mem-favoritkan
        if (!Auth::check()) {
            return $this->redirect(route('login'), navigate: true);
        }

        // Toggle (tambah/hapus) data di tabel pivot favorite_exhibitors
        Auth::user()->favoritedExhibitors()->toggle($exhibitorId);

        // Muat ulang daftar favorit agar tampilan tombolnya ter-update
        $this->loadFavoritedIds();
    }

    private function loadFavoritesData()
    {
        if (Auth::check()) {
            // Ambil semua data favorit dan ubah menjadi array yang mudah diakses
            $this->favoritesData = Auth::user()->favoritedExhibitors()
                ->get()
                ->keyBy('id') // Jadikan ID exhibitor sebagai key
                ->map(fn($ex) => [
                    'rating' => $ex->pivot->rating,
                    'is_loved' => $ex->pivot->is_loved,
                ])->toArray();
        }
    }

    /**
     * Fungsi bantuan untuk memuat ID favorit dari database
     */
    private function loadFavoritedIds()
    {
        if (Auth::check()) {
            $this->favoritedExhibitorIds = Auth::user()->favoritedExhibitors()->pluck('users.id')->all();
        }
    }

    public function render()
    {
        $this->loadFavoritedIds();

        // ===============================================
        // MODIFIKASI: Query builder untuk pencarian
        // ===============================================
        
        // 1. Mulai query dasar
        $query = User::role('Exhibitor');

        if ($this->locationFilter === 'yogya') {
            
            // Hanya tampilkan yang punya booth_number (Yogyakarta)
            $query->where(function($q) {
                $q->whereNotNull('booth_number')
                  ->where('booth_number', '!=', '');
            });

        } elseif ($this->locationFilter === 'jakarta') {
            
            // Hanya tampilkan yang punya booth_number_optional (Jakarta)
            $query->where(function($q) {
                $q->whereNotNull('booth_number_optional')
                  ->where('booth_number_optional', '!=', '');
            });

        }
        // Jika 'all', kita tidak melakukan apa-apa (tampilkan semua)


        // 2. Terapkan filter pencarian (setelah filter lokasi)
        if (!empty($this->search)) {
            $query->where(function($q) {
                $searchTerm = '%' . $this->search . '%';
                $q->where('nama_instansi', 'like', $searchTerm)
                  ->orWhere('booth_number', 'like', $searchTerm)
                  ->orWhere('booth_number_optional', 'like', $searchTerm);
            });
        }

        // 3. Ambil hasil dengan paginasi
        //    PENTING: orderBy() harus sama dengan di mount()
        $exhibitors = $query->orderBy('id', 'asc')->paginate(12);

        // ... (sisanya sama)
        $scannedExhibitorIds = [];
        if (Auth::check()) {
            $scannedExhibitorIds = Auth::user()
                ->visitedExhibitors()
                ->pluck('users.id')
                ->all();
        }

        return view('livewire.public.exhibitor-list', [
            'exhibitors' => $exhibitors,
            'scannedExhibitorIds' => $scannedExhibitorIds,
        ])->layout('layouts.app');
    }
}
