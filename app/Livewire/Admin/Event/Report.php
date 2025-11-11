<?php

namespace App\Livewire\Admin\Event;

use App\Models\Event;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Report extends Component
{
    public Event $event;

    // Properti untuk menyimpan data statistik
    public $totalRegistrations;
    public $uniqueAttendees;
    public $dailyBreakdown = [];
    public $chartSeries = [];
    public $chartCategories = [];

    /**
     * Method mount() dieksekusi saat komponen dimuat.
     * Ia menerima event dari URL dan memanggil kalkulasi statistik.
     */
    public function mount(Event $event)
    {
        // 1. Simpan event yang sedang dilihat
        $this->event = $event;
        
        // 2. Hitung semua data statistik
        $this->calculateStats();
    }

    /**
     * Menghitung semua statistik yang diperlukan untuk laporan.
     */
    public function calculateStats()
    {
        // 1. Total Pendaftar (Kode ini sudah ada)
        $this->totalRegistrations = $this->event->registrations()->count();
    
        // 2. Total Hadir (Unik) (Kode ini sudah ada)
        $this->uniqueAttendees = $this->event->checkinLogs()
                                    ->distinct()
                                    ->count('registration_id');
    
       // 3. Rincian Harian (Kode ini sudah ada)
       $this->dailyBreakdown = $this->event->checkinLogs()
                            ->selectRaw('DATE(checkin_time) as checkin_date, COUNT(*) as count')
                            ->groupByRaw('DATE(checkin_time), registrations.event_id')
                            ->orderBy('checkin_date', 'asc')
                            ->get();
    
       //
       // v-- TAMBAHKAN BLOK KODE INI --v
       //
       // 4. Siapkan data untuk chart
    
       // Ambil semua tanggal dan format (cth: '10 Nov')
       $this->chartCategories = $this->dailyBreakdown->map(function($item) {
           return \Carbon\Carbon::parse($item->checkin_date)->format('d M');
       })->all();
    
       // Ambil semua angka (jumlah)
       $this->chartSeries = $this->dailyBreakdown->map(function($item) {
           return $item->count;
       })->all();
    }
    
    // ... (setelah method calculateStats())

    /**
     * Menghapus semua log check-in untuk event ini pada tanggal tertentu.
     */
    public function deleteLogsForDate($dateString)
    {
        // 1. Validasi tanggal (untuk keamanan)
        try {
            $date = \Carbon\Carbon::parse($dateString)->toDateString();
        } catch (\Exception $e) {
            // Jika tanggal tidak valid, jangan lakukan apa-apa
            return;
        }

        // 2. Hapus log yang sesuai
        // Kita gunakan relasi `checkinLogs()` untuk memastikan
        // kita hanya menghapus log milik event ini.
        $this->event->checkinLogs()
                    ->whereDate('checkin_time', $date)
                    ->delete();

        // 3. Hitung ulang statistik
        // Ini adalah langkah PENTING. Setelah data dihapus,
        // kita panggil lagi calculateStats() agar semua angka
        // (Total Hadir, Rincian Harian) diperbarui.
        $this->calculateStats();

        // 4. [OPSIONAL] Kirim pesan sukses ke tampilan
        session()->flash('message', 'Data check-in untuk tanggal ' . \Carbon\Carbon::parse($date)->format('d M Y') . ' berhasil dihapus.');
    }

    /**
     * Merender tampilan (view) untuk laporan.
     */
     
    public function render()
    {
        // Ini akan mengarahkan ke file view yang akan kita buat di langkah 4
        return view('livewire.admin.event.report')
                    ->layout('layouts.app'); 
    }
}